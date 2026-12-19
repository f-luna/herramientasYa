#!/usr/bin/env bash
set -euo pipefail

REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$REPO_DIR"

COMPOSE=(docker compose -f compose.yaml -f compose.prod.yaml)
HOST_NGINX_SITE="/etc/nginx/sites-available/herramientasya"

for file in .env backend/.env; do
    if [ ! -f "$file" ]; then
        echo "[deploy] Falta $file. Copia las plantillas de deploy/ y completa los valores." >&2
        exit 1
    fi
done

read_env_value() {
    local key="$1"
    [ -f .env ] || return 0
    sed -n "s/^${key}=//p" .env | tail -n 1 | tr -d '"' | tr -d "'" | tr -d '\r'
}

detect_public_ip() {
    local token ip

    token="$(curl -fsS --max-time 2 -X PUT \
        http://169.254.169.254/latest/api/token \
        -H 'X-aws-ec2-metadata-token-ttl-seconds: 60' 2>/dev/null || true)"

    if [ -n "$token" ]; then
        ip="$(curl -fsS --max-time 2 \
            -H "X-aws-ec2-metadata-token: $token" \
            http://169.254.169.254/latest/meta-data/public-ipv4 2>/dev/null || true)"
    else
        ip="$(curl -fsS --max-time 2 \
            http://169.254.169.254/latest/meta-data/public-ipv4 2>/dev/null || true)"
    fi

    if [ -z "$ip" ]; then
        ip="$(curl -fsS --max-time 4 https://checkip.amazonaws.com 2>/dev/null | tr -d '\r\n' || true)"
    fi

    printf '%s' "$ip"
}

app_url="${APP_URL:-$(read_env_value APP_URL)}"
case "$app_url" in
    ""|*TU_IP_PUBLICA*|*TU_DOMINIO*|*localhost*)
        app_url=""
        ;;
esac

public_ip="${PUBLIC_IP:-$(read_env_value PUBLIC_IP)}"
case "$public_ip" in
    ""|AUTO|*TU_IP_PUBLICA*)
        public_ip=""
        ;;
esac

if [ -z "$app_url" ]; then
    if [ -z "$public_ip" ]; then
        echo "[deploy] Detectando IP pública de EC2..."
        public_ip="$(detect_public_ip)"
    fi

    if [ -z "$public_ip" ]; then
        echo "[deploy] No se pudo detectar la IP pública. Exporta PUBLIC_IP=tu.ip.publica y reintenta." >&2
        exit 1
    fi

    app_url="http://${public_ip}"
fi

export APP_URL="$app_url"
secure_cookie="${SESSION_SECURE_COOKIE:-$(read_env_value SESSION_SECURE_COOKIE)}"
export SESSION_SECURE_COOKIE="${secure_cookie:-false}"

echo "[deploy] APP_URL=${APP_URL}"

if [ "${SKIP_PULL:-0}" != "1" ]; then
    echo "[deploy] Actualizando código..."
    git pull --ff-only
fi

echo "[deploy] Compilando assets con Node 24..."
docker run --rm -v "$REPO_DIR/backend:/app" -w /app node:24-alpine sh -c "npm ci --no-audit --no-fund && npm run build"

echo "[deploy] Construyendo y levantando contenedores..."
"${COMPOSE[@]}" up -d --build

echo "[deploy] Esperando que backend esté listo..."
ready=0
for attempt in $(seq 1 60); do
    if "${COMPOSE[@]}" exec -T backend php artisan about >/dev/null 2>&1; then
        ready=1
        break
    fi
    sleep 2
done

if [ "$ready" != "1" ]; then
    echo "[deploy] Backend no estuvo listo a tiempo." >&2
    exit 1
fi

echo "[deploy] Instalando dependencias de producción..."
"${COMPOSE[@]}" exec -T backend composer install --no-dev --optimize-autoloader --no-interaction --prefer-dist --no-progress

echo "[deploy] Publicando assets de Filament..."
"${COMPOSE[@]}" exec -T backend php artisan filament:assets

echo "[deploy] Ejecutando migraciones..."
"${COMPOSE[@]}" exec -T backend php artisan migrate --force --no-interaction

if [ "${SEED_ON_DEPLOY:-0}" = "1" ]; then
    echo "[deploy] Ejecutando seeders..."
    "${COMPOSE[@]}" exec -T backend php artisan db:seed --force --no-interaction
fi

echo "[deploy] Limpiando cachés..."
"${COMPOSE[@]}" exec -T backend php artisan optimize:clear

if command -v nginx >/dev/null 2>&1 && [ -d /etc/nginx/sites-available ] && [ "${MANAGE_HOST_NGINX:-1}" = "1" ]; then
    if [ ! -f "$HOST_NGINX_SITE" ] || grep -q 'TU_DOMINIO' "$HOST_NGINX_SITE" 2>/dev/null; then
        echo "[deploy] Configurando Nginx del host para acceso por IP (HTTP)..."
        if sudo -n true 2>/dev/null; then
            sudo -n cp "$REPO_DIR/deploy/nginx/herramientasya-ip.conf" "$HOST_NGINX_SITE"
            sudo -n ln -sf "$HOST_NGINX_SITE" /etc/nginx/sites-enabled/herramientasya
            sudo -n rm -f /etc/nginx/sites-enabled/default
            sudo -n nginx -t
            sudo -n systemctl reload nginx
        else
            echo "[deploy] Aviso: sudo no disponible sin contraseña. Instala manualmente deploy/nginx/herramientasya-ip.conf." >&2
        fi
    else
        echo "[deploy] Nginx del host ya configurado; no se modifica."
    fi
fi

echo "[deploy] Despliegue completado."
"${COMPOSE[@]}" ps
