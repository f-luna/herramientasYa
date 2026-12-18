# Arquitectura

## Vista general

El monorepo separa aplicación, servidor web e infraestructura:

```text
.
├── backend/          Aplicación Laravel 13 y runtime PHP-FPM
├── nginx/            Imagen y configuración del proxy inverso
├── compose.yaml      Orquestación de nginx, backend y db
├── database/backups/ Respaldos locales de PostgreSQL
├── docs/             Documentación técnica
└── scripts/          Automatización operativa
```

## Servicios

| Servicio | Imagen / build | Contenedor | Puerto en macOS |
| --- | --- | --- | --- |
| `nginx` | `./nginx/Dockerfile` desde `nginx:stable-alpine` | `herramientasya-nginx` | `${APP_PORT:-8080}` -> `80` |
| `backend` | `./backend/Dockerfile` desde `php:8.4-fpm-bookworm` | `herramientasya-backend` | Ninguno |
| `db` | `postgres:17-alpine` | `herramientasya-db` | Ninguno |

Dependencias:

- `nginx` inicia después de `backend`.
- `backend` inicia después de que `db` esté `healthy`.
- `db` usa `pg_isready` contra el usuario y la base definidos en el entorno.

## Flujo de una petición

1. El navegador solicita `http://localhost:8080`.
2. Docker publica el puerto en `nginx:80`.
3. Nginx busca el archivo en `/var/www/html/public` mediante `try_files`.
4. Si el archivo existe y es estático, Nginx lo responde directamente.
5. Si no existe, Nginx reescribe internamente a `/index.php?$query_string`.
6. La location exacta `/index.php` envía la solicitud a `backend:9000` mediante FastCGI.
7. `SCRIPT_FILENAME` se construye con `$realpath_root$fastcgi_script_name`, que resuelve a `/var/www/html/public/index.php`.
8. PHP-FPM ejecuta Laravel usando el bind mount `./backend:/var/www/html`.
9. Laravel se conecta a PostgreSQL con `DB_HOST=db` por la red interna de Compose.

Nginx solo ejecuta `/index.php`. Cualquier otra ruta `.php` devuelve `404`, lo que reduce la superficie de ejecución de archivos no previstos.

## Red

Se define una red bridge propia llamada `herramientasya` en Compose. Los nombres de servicio (`backend`, `db`) funcionan como DNS interno.

Solo `nginx` publica un puerto hacia macOS. `backend:9000` y `db:5432` quedan expuestos únicamente dentro de la red de contenedores.

## Volúmenes y bind mounts

| Recurso | Tipo | Uso |
| --- | --- | --- |
| `herramientasya-postgres-data` | Volumen nombrado | Datos persistentes de PostgreSQL en `/var/lib/postgresql/data` |
| `./backend:/var/www/html` | Bind mount lectura/escritura | Código Laravel compartido con PHP-FPM; cambios de macOS visibles sin reconstruir |
| `./backend:/var/www/html:ro` | Bind mount solo lectura | Nginx lee `public/` y assets sin poder modificar el código |
| `database/backups/` | Directorio del host | Salida de `scripts/backup-db.sh` |

El volumen de PostgreSQL tiene nombre explícito para sobrevivir a `docker compose down` y a cambios de nombre de proyecto.

## Imagen PHP-FPM

`backend/Dockerfile`:

- Parte de `php:8.4-fpm-bookworm`.
- Instala dependencias del sistema y extensiones: `pdo_pgsql`, `pgsql`, `gd` con JPEG/FreeType/WebP, `zip`, `intl`, `bcmath`, `mbstring`, `curl` y `opcache`.
- La imagen base ya incluye `pdo_sqlite` y `sqlite3`, usados por la suite de tests con SQLite en memoria.
- Copia Composer 2 desde la imagen oficial `composer:2`.
- Copia `docker/php/php.ini` a `/usr/local/etc/php/conf.d/99-herramientasya.ini`.
- No instala Apache. El servidor es PHP-FPM.
- No copia el código de la aplicación dentro de la imagen: el código entra por bind mount.

Configuración relevante de PHP:

- `expose_php=Off`, `display_errors=Off`, `log_errors=On`, errores a stderr.
- `memory_limit=512M` para desarrollo y Composer.
- OPcache activo en FPM, con `validate_timestamps=1` y `revalidate_freq=0` para reflejar cambios locales.
- Límites de subida de 32 MB en PHP y 25 MB en Nginx.

## Entrypoint y permisos

`backend/docker/php/entrypoint.sh` se ejecuta como root antes de lanzar `php-fpm`:

1. Crea los directorios necesarios de `storage/` y `bootstrap/cache/`.
2. Si falta `vendor/autoload.php`, ejecuta `composer install`.
3. Asigna `www-data:www-data` a `storage/` y `bootstrap/cache/`.
4. Aplica `775` a directorios y `664` a archivos. No usa `777`.
5. Si `RUN_MIGRATIONS=true` y existe `.env`, ejecuta `php artisan migrate --force` como `www-data`.
6. Ejecuta `php-fpm` como proceso principal.

En Docker Desktop para macOS el bind mount traduce la propiedad de forma compatible con el usuario del host, por lo que el código sigue siendo editable desde VS Code.

## Nginx

`nginx/Dockerfile` copia `nginx/conf.d/default.conf` sobre la configuración por defecto de la imagen oficial.

Puntos clave de `default.conf`:

- `root /var/www/html/public`.
- `try_files $uri $uri/ /index.php?$query_string`.
- Location exacta para `/index.php` con `fastcgi_pass backend:9000`.
- Bloqueo de otras rutas `.php`.
- Archivado de estáticos con `expires 7d`.
- Bloqueo de archivos ocultos salvo `.well-known`.
- Cabeceras `X-Frame-Options`, `X-Content-Type-Options` y `Referrer-Policy`.
- `server_tokens off`.

No se usa `nginx -t` durante el build porque el nombre `backend` solo existe en la red de Compose en tiempo de ejecución. La validación se hace con el contenedor iniciado: `docker compose exec nginx nginx -t`.

## Variables de entorno

| Archivo | Propósito | Versionado |
| --- | --- | --- |
| `.env` | `APP_PORT`, credenciales PostgreSQL y `RUN_MIGRATIONS` para Compose | No |
| `.env.example` | Plantilla de infraestructura | Sí |
| `backend/.env` | Configuración Laravel, `APP_KEY`, conexión `pgsql` | No |
| `backend/.env.example` | Plantilla Laravel | Sí |

Las credenciales de PostgreSQL se mantienen duplicadas por separación de responsabilidades. Deben coincidir manualmente.

## Filament

Filament `v5.12.6` está instalado sobre Livewire `v4.4.13`. El panel `admin` se registra en `backend/app/Providers/Filament/AdminPanelProvider.php` y se sirve en `/admin`.

Los assets publicados de Filament se generan en `backend/public/css/filament`, `backend/public/js/filament` y `backend/public/fonts/filament`. Están ignorados por Git y se regeneran con `php artisan filament:assets`.

`App\Models\User` implementa `FilamentUser`. `canAccessPanel()` exige `is_admin = true`. Las policies de categorías, herramientas, imágenes y mensajes autorizan solo a administradores.

El panel incluye recursos para categorías, herramientas con gestor de imágenes y bandeja de mensajes, además de un widget de estadísticas. Los componentes de herramientas se registran en `config/herramientasya.php` y se resuelven con `App\Support\ToolRegistry`. El entrypoint crea el enlace `public/storage` para servir imágenes del disco `public`.

El detalle del panel está en [panel-filament.md](panel-filament.md). El modelo de datos se documenta en [modelo-datos.md](modelo-datos.md): `categories`, `tools`, `tool_images`, `contact_messages` y `users.is_admin`.

## Decisiones y límites

- Sin servicio Node en Compose: Vite se ejecuta con Node del host y no es necesario para servir la aplicación en producción local.
- Sin Apache: Nginx y PHP-FPM están separados.
- Sin puertos de base de datos en macOS: se usa `docker compose exec db psql`.
- Sin Redis ni microservicios: la caché, sesiones y colas usan la base de datos PostgreSQL mediante las migraciones base de Laravel.
- Sin despliegues: la configuración está orientada a desarrollo local. Para producción habría que revisar usuarios no root, imágenes fijadas por digest, secretos externos, OPcache sin validación de timestamps y estrategia de assets.
