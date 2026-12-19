#!/usr/bin/env bash
set -euo pipefail

REPO_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$REPO_DIR"

COMPOSE=(docker compose -f compose.yaml -f compose.prod.yaml)

for file in .env backend/.env; do
    if [ ! -f "$file" ]; then
        echo "[deploy] Falta $file. Copia las plantillas de deploy/ y completa los valores." >&2
        exit 1
    fi
done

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

echo "[deploy] Despliegue completado."
"${COMPOSE[@]}" ps
