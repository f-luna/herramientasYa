# Despliegue en producción: EC2 Ubuntu Server

Guía para desplegar HerramientasYa en una instancia EC2 con Ubuntu Server, Docker Compose, Nginx del host con TLS (Let's Encrypt) y PostgreSQL persistente en un volumen Docker.

## Arquitectura de producción

```text
Internet :443 / :80
    |
    v
Nginx del host (TLS + Certbot)
    |
    v  127.0.0.1:8080 (solo loopback)
Nginx contenedor
    |
    v  FastCGI backend:9000
PHP-FPM (backend Laravel)
    |
    v  db:5432 (red interna Docker)
PostgreSQL 17 -> volumen herramientasya-postgres-data
```

- El contenedor `nginx` publica solo en `127.0.0.1:8080` gracias a `APP_BIND_IP=127.0.0.1`.
- El Nginx del host atiende `80/443`, termina TLS y hace proxy al contenedor.
- PostgreSQL y PHP-FPM nunca se publican al host ni a Internet.
- El código Laravel sigue entrando por bind mount desde `/opt/herramientasya/backend`; los cambios se despliegan actualizando el repo y reconstruyendo.

Archivos de producción en el repo:

- `compose.prod.yaml`: overrides de producción (modo producción, logs rotados, `RUN_MIGRATIONS=false`, Composer sin dev).
- `deploy/compose.env.production.example`: plantilla para `.env` raíz.
- `deploy/backend.env.production.example`: plantilla para `backend/.env`.
- `deploy/nginx/herramientasya.conf.example`: Nginx del host (HTTP; Certbot agrega TLS).
- `deploy/deploy.sh`: despliegue/actualización asistida.

## 1. Elegir instancia EC2

Recomendación:

- **AMI**: Ubuntu Server 24.04 LTS, arquitectura `x86_64`.
- **Instancia recomendada**: `t3.medium` (2 vCPU, 4 GB RAM) para compilar assets, Composer y ejecutar PostgreSQL con holgura.
- **Mínimo**: `t3.small` (2 vCPU, 2 GB) con 2 GB de swap; puede quedarse corta al compilar.
- **Disco**: EBS gp3 de 20-30 GB.
- **IP**: asigna una Elastic IP para que no cambie al detener/iniciar la instancia.
- **Dominio**: crea un registro DNS `A` del dominio (y `www` si aplica) apuntando a la Elastic IP.

Security Group (entrada):

- `22` (SSH): solo desde tu IP.
- `80` (HTTP): `0.0.0.0/0` y `::/0` (necesario para Let's Encrypt y redirección a HTTPS).
- `443` (HTTPS): `0.0.0.0/0` y `::/0`.
- No abras `5432`, `9000` ni `8080`.

## 2. Preparar Ubuntu

Conéctate por SSH y actualiza:

```bash
sudo apt update && sudo apt upgrade -y
sudo apt install -y ca-certificates curl gnupg git nginx certbot python3-certbot-nginx
```

Instala Docker Engine y el plugin de Compose desde el repositorio oficial de Docker (no Docker Desktop):

```bash
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
sudo chmod a+r /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo "$VERSION_CODENAME") stable" | sudo tee /etc/apt/sources.list.d/docker.list > /dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker "$USER"
newgrp docker
docker --version && docker compose version
```

Opcional para `t3.small` (2 GB de swap):

```bash
sudo fallocate -l 2G /swapfile
sudo chmod 600 /swapfile
sudo mkswap /swapfile
sudo swapon /swapfile
echo '/swapfile none swap sw 0 0' | sudo tee -a /etc/fstab
```

Opcional, firewall del host:

```bash
sudo ufw allow OpenSSH
sudo ufw allow 'Nginx Full'
sudo ufw enable
```

El puerto `8080` no debe abrirse: queda ligado solo a `127.0.0.1`.

## 3. Clonar el repositorio y crear entornos

```bash
sudo mkdir -p /opt/herramientasya
sudo chown "$USER":"$USER" /opt/herramientasya
git clone https://github.com/f-luna/herramientasYa.git /opt/herramientasya
cd /opt/herramientasya
```

Crea los archivos reales desde las plantillas:

```bash
cp deploy/compose.env.production.example .env
cp deploy/backend.env.production.example backend/.env
chmod 600 .env backend/.env
```

Edita ambos:

```bash
nano .env
nano backend/.env
```

Reglas:

- `DB_PASSWORD` debe ser la misma en `.env` y `backend/.env`, larga y aleatoria.
- `APP_URL=https://TU_DOMINIO` sin barra final.
- `ADMIN_EMAIL` y `ADMIN_PASSWORD`: credenciales reales del administrador.
- `APP_KEY`: genera una clave nueva para producción:

```bash
echo "base64:$(openssl rand -base64 32)"
```

Pega el resultado en `backend/.env` como `APP_KEY=...`.

- Mantén `APP_BIND_IP=127.0.0.1`, `RUN_MIGRATIONS=false` y `SESSION_SECURE_COOKIE=true`.
- `TRUSTED_PROXIES=127.0.0.1,::1,172.16.0.0/12` permite que Laravel reconozca HTTPS y la IP real detrás de los Nginx.
- No subas `.env` ni `backend/.env` a Git.
- El entrypoint ajusta `backend/.env` a grupo `www-data` y permisos `640` para que PHP-FPM pueda leerlo en Linux sin exponerlo a todos los usuarios.

## 4. Configurar Nginx del host y TLS

```bash
sudo cp deploy/nginx/herramientasya.conf.example /etc/nginx/sites-available/herramientasya
sudo nano /etc/nginx/sites-available/herramientasya
```

Reemplaza `TU_DOMINIO` por tu dominio real. Si usas `www`, agrégalo en `server_name`.

```bash
sudo ln -sf /etc/nginx/sites-available/herramientasya /etc/nginx/sites-enabled/herramientasya
sudo rm -f /etc/nginx/sites-enabled/default
sudo nginx -t
sudo systemctl reload nginx
```

Con el DNS ya apuntando a la Elastic IP, emite el certificado:

```bash
sudo certbot --nginx -d TU_DOMINIO -d www.TU_DOMINIO
```

Si no usas `www`, ejecuta solo `-d TU_DOMINIO`. Certbot modifica la configuración para escuchar en `443` y redirigir HTTP a HTTPS. Verifica la renovación automática:

```bash
systemctl list-timers | grep certbot
sudo certbot renew --dry-run
```

Cuando HTTPS funcione, puedes añadir HSTS dentro del bloque `server` de `443`:

```nginx
add_header Strict-Transport-Security "max-age=31536000; includeSubDomains" always;
```

## 5. Primer despliegue

El script `deploy/deploy.sh`:

1. Ejecuta `git pull --ff-only`.
2. Compila assets con `node:24-alpine` (`npm ci && npm run build`).
3. Ejecuta `docker compose -f compose.yaml -f compose.prod.yaml up -d --build`.
4. Espera a que backend responda.
5. Instala dependencias Composer de producción (`--no-dev`).
6. Publica assets de Filament (`filament:assets`).
7. Ejecuta migraciones (`migrate --force`).
8. Opcionalmente ejecuta seeders si `SEED_ON_DEPLOY=1`.
9. Limpia cachés.

Primer despliegue con seeders (crea admin, categorías y herramientas):

```bash
cd /opt/herramientasya
SEED_ON_DEPLOY=1 ./deploy/deploy.sh
```

Despliegues posteriores:

```bash
./deploy/deploy.sh
```

`SEED_ON_DEPLOY=1` reejecuta `AdminUserSeeder` y actualiza el admin con `ADMIN_EMAIL`/`ADMIN_PASSWORD` del `.env`; úsalo solo cuando quieras sembrar o actualizar catálogo inicial.

Validaciones:

```bash
cd /opt/herramientasya
docker compose -f compose.yaml -f compose.prod.yaml ps
curl -sS -o /dev/null -w '%{http_code}\n' http://127.0.0.1:8080/up
curl -sSI https://TU_DOMINIO/ | head
docker compose -f compose.yaml -f compose.prod.yaml logs --tail=100 backend
```

Luego abre `https://TU_DOMINIO` y `https://TU_DOMINIO/admin`.

Si aún no tienes dominio, puedes probar por túnel SSH sin abrir `8080`:

```bash
ssh -L 8080:127.0.0.1:8080 ubuntu@IP_PUBLICA
```

Y abrir `http://localhost:8080` en tu Mac. Para producción real necesitas dominio y TLS.

## 6. Operación diaria

Comandos con el override de producción:

```bash
cd /opt/herramientasya
docker compose -f compose.yaml -f compose.prod.yaml ps
docker compose -f compose.yaml -f compose.prod.yaml logs -f backend
docker compose -f compose.yaml -f compose.prod.yaml logs -f nginx
docker compose -f compose.yaml -f compose.prod.yaml restart backend
docker compose -f compose.yaml -f compose.prod.yaml exec backend php artisan migrate:status
docker compose -f compose.yaml -f compose.prod.yaml exec backend php artisan about
```

Artesanía y Composer siempre dentro del contenedor:

```bash
docker compose -f compose.yaml -f compose.prod.yaml exec backend php artisan optimize:clear
docker compose -f compose.yaml -f compose.prod.yaml exec backend php artisan tinker
```

## 7. Persistencia y respaldos

- PostgreSQL usa el volumen nombrado `herramientasya-postgres-data`.
- `docker compose down` (sin `-v`) conserva el volumen.
- **Nunca uses `down -v` en producción**: borra la base.
- El volumen vive en el disco EBS de la instancia. Detener/iniciar la instancia conserva EBS; terminar la instancia puede destruir el disco si tiene `DeleteOnTermination=true`.
- Respalda también con snapshots EBS y copias fuera de la instancia.

Respaldo manual:

```bash
cd /opt/herramientasya
./scripts/backup-db.sh
ls -lh database/backups/
```

Cron diario (ejemplo 03:00):

```bash
crontab -e
```

```cron
0 3 * * * cd /opt/herramientasya && ./scripts/backup-db.sh >> /var/log/herramientasya-backup.log 2>&1
```

Sube los `.dump` a S3 (instala AWS CLI y configura un rol IAM o credenciales seguras):

```bash
aws s3 sync /opt/herramientasya/database/backups/ s3://TU_BUCKET/herramientasya/
```

Prueba una restauración en una base temporal antes de confiar en el respaldo:

```bash
docker compose -f compose.yaml -f compose.prod.yaml exec -T db sh -c 'createdb -U "$POSTGRES_USER" herramientasya_restore_test'
docker compose -f compose.yaml -f compose.prod.yaml exec -T db sh -c 'pg_restore -U "$POSTGRES_USER" -d herramientasya_restore_test' < database/backups/ARCHIVO.dump
docker compose -f compose.yaml -f compose.prod.yaml exec -T db sh -c 'dropdb -U "$POSTGRES_USER" herramientasya_restore_test'
```

## 8. Seguridad operativa mínima

- Cambia la contraseña inicial del admin y no reutilices la de desarrollo.
- No abras `8080`, `5432` ni `9000` en el Security Group.
- `APP_DEBUG=false`, `APP_ENV=production` (el override de producción los fuerza).
- Mantén HTTPS activo y cookies `Secure`.
- Considera activar MFA de Filament para el admin.
- Instala actualizaciones de seguridad: `sudo apt upgrade -y` y reinicia cuando corresponda.
- Revisa logs y backups periódicamente.
- Rota credenciales si alguna vez se exponen.
- No hagas `git add .env` ni subas respaldos.

## 9. Actualizaciones de código

```bash
cd /opt/herramientasya
./deploy/deploy.sh
```

Si solo cambia configuración del Nginx del host:

```bash
sudo nginx -t && sudo systemctl reload nginx
```

Si cambian variables de `.env` o `backend/.env`:

```bash
docker compose -f compose.yaml -f compose.prod.yaml up -d --force-recreate
```

## 10. Solución de problemas

- **502 Bad Gateway**: backend aún arrancando o error de PHP; revisa logs de `backend` y `nginx`.
- **Mixed content / URLs http**: revisa `APP_URL`, `TRUSTED_PROXIES` y cabeceras `X-Forwarded-Proto` del Nginx del host.
- **No carga CSS/JS**: faltó compilar assets; vuelve a ejecutar `./deploy/deploy.sh`.
- **Assets Filament 404**: ejecuta `php artisan filament:assets` dentro del backend.
- **Certbot falla**: el DNS aún no apunta a la IP o el puerto 80 está bloqueado en el Security Group.
- **Base vacía tras reiniciar**: verifica que no se haya ejecutado `down -v` y que exista el volumen `herramientasya-postgres-data`.
- **Permisos de storage**: revisa logs del entrypoint; el contenedor ajusta `www-data` a `775/664`.
