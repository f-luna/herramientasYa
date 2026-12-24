# HerramientasYa

Monorepo de desarrollo local para HerramientasYa. La aplicación Laravel 13 vive en `backend/`, la configuración de Nginx vive en `nginx/` y `compose.yaml` coordina los servicios desde la raíz.

La infraestructura usa PHP 8.4-FPM, Nginx, PostgreSQL 17, Livewire 4, Filament 5, Blade, Tailwind CSS 4, Vite 8 y Docker Compose. Incluye panel Filament, sitio público, 62 herramientas funcionales, catálogo, búsqueda, contacto, SEO y despliegue local/producción en EC2.

## Estructura

```text
herramientasYa/
├── backend/
│   ├── app/
│   ├── bootstrap/
│   ├── config/
│   ├── database/
│   ├── docker/
│   │   └── php/
│   │       ├── entrypoint.sh
│   │       └── php.ini
│   ├── public/
│   ├── resources/
│   ├── routes/
│   ├── storage/
│   ├── tests/
│   ├── Dockerfile
│   ├── .dockerignore
│   ├── .env
│   ├── .env.example
│   ├── artisan
│   ├── composer.json
│   ├── composer.lock
│   ├── package.json
│   ├── package-lock.json
│   └── vite.config.js
├── nginx/
│   ├── Dockerfile
│   └── conf.d/
│       └── default.conf
├── database/
│   └── backups/
├── docs/
├── scripts/
│   └── backup-db.sh
├── .env
├── .env.example
├── .gitignore
├── compose.yaml
└── README.md
```

## Arquitectura

```text
macOS :8080
    |
    v
[nginx] --- FastCGI backend:9000 ---> [backend PHP-FPM] ---> [db PostgreSQL 17]
    |                                        |
    +--- /var/www/html/public                +--- /var/www/html (bind mount)
                                             |
                                      volumen postgres_data
```

- `nginx`: único servicio con puerto publicado. Sirve archivos estáticos de `backend/public` y envía el front controller a `backend:9000`.
- `backend`: PHP 8.4-FPM con Composer 2 y extensiones para Laravel. Monta `./backend:/var/www/html` para editar desde macOS con VS Code.
- `db`: PostgreSQL 17 Alpine. Solo es accesible dentro de la red de Compose. No publica `5432` en macOS.
- Red: red bridge propia de Docker Compose. Los servicios se resuelven por nombre (`backend`, `db`).
- Volúmenes: `herramientasya-postgres-data` persiste la base de datos. `./backend` se comparte entre Nginx y PHP-FPM.

El flujo de una petición es: navegador, Nginx, FastCGI, PHP-FPM, Laravel, PostgreSQL. Los detalles están en [docs/arquitectura.md](docs/arquitectura.md).

## Requisitos en macOS

- macOS con Docker Desktop instalado y en ejecución.
- Git.
- Node.js LTS y npm solo para desarrollo de assets con Vite. Versión probada: Node.js `26.14.0` y npm `11.21.3`.
- No instales PHP, Composer ni PostgreSQL en macOS. Todo el runtime PHP y la base de datos viven en contenedores.

Verifica las herramientas:

```bash
docker version
docker compose version
git --version
node --version
npm --version
```

## Instalación de Docker Desktop

1. Descarga Docker Desktop para Mac desde <https://www.docker.com/products/docker-desktop/> o instálalo con Homebrew:

   ```bash
   brew install --cask docker
   ```

2. Abre Docker Desktop y espera a que el motor esté activo.
3. Comprueba la instalación:

   ```bash
   docker version
   docker compose version
   ```

Docker Desktop incluye Docker Compose v2. No se necesita Docker Toolbox ni una instalación separada de Compose.

## Configuración inicial

El repositorio local ya tiene `.env` en la raíz y `backend/.env`. Ambos están ignorados por Git. Para un clon nuevo:

```bash
cp .env.example .env
cp backend/.env.example backend/.env
```

Edita los dos archivos y asigna la misma contraseña en `DB_PASSWORD`:

- `.env`: variables de infraestructura y Compose.
- `backend/.env`: variables de Laravel.

Valores relevantes de Laravel:

```dotenv
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8080

DB_CONNECTION=pgsql
DB_HOST=db
DB_PORT=5432
DB_DATABASE=herramientasya
DB_USERNAME=herramientasya
DB_PASSWORD=la_misma_clave_que_en_la_raiz
```

Genera `APP_KEY` y construye la imagen antes de levantar el stack. Este comando instala dependencias Composer si `vendor/` no existe y omite migraciones porque la base aún no está iniciada:

```bash
docker compose build
docker compose run --rm --no-deps -e RUN_MIGRATIONS=false backend php artisan key:generate
```

Si cambias `APP_PORT`, actualiza también `APP_URL` en `backend/.env` con el nuevo puerto.

`AdminUserSeeder` usa `ADMIN_NAME`, `ADMIN_EMAIL` y `ADMIN_PASSWORD` de `backend/.env`. No versiones credenciales reales; `.env.example` solo contiene marcadores.

## Construcción de imágenes

```bash
docker compose build
```

Reconstrucción sin caché, solo si hace falta:

```bash
docker compose build --no-cache
```

La imagen `backend` parte de `php:8.4-fpm-bookworm`, instala Composer 2 y compila las extensiones necesarias. La imagen `nginx` parte de `nginx:stable-alpine`.

## Inicio y detención

Inicio principal:

```bash
docker compose up -d --build
```

La aplicación responde en:

```text
http://localhost:8080
```

Otros comandos:

```bash
docker compose up -d          # iniciar con las imágenes actuales
docker compose ps             # estado de servicios
docker compose stop           # detener sin eliminar contenedores
docker compose start          # reanudar contenedores detenidos
docker compose restart        # reiniciar servicios
docker compose down           # eliminar contenedores y red; conserva el volumen
```

Advertencia: `docker compose down -v` elimina el volumen de PostgreSQL y borra los datos. No lo uses si necesitas conservar la base.

El arranque de `backend` ejecuta `php artisan migrate --force` cuando `RUN_MIGRATIONS=true`. Para desactivarlo, cambia `RUN_MIGRATIONS=false` en `.env` y recrea el servicio:

```bash
docker compose up -d --force-recreate backend
```

## Logs

```bash
docker compose logs -f
docker compose logs -f nginx
docker compose logs -f backend
docker compose logs -f db
docker compose logs --tail=200 backend
```

Log de Laravel dentro del contenedor:

```bash
docker compose exec backend tail -f storage/logs/laravel.log
```

## Artisan

Todos los comandos se ejecutan dentro de `backend`:

```bash
docker compose exec backend php artisan about
docker compose exec backend php artisan route:list
docker compose exec backend php artisan migrate:status
docker compose exec backend php artisan optimize:clear
docker compose exec backend php artisan tinker
```

Ejemplo de comando de aplicación:

```bash
docker compose exec backend php artisan make:model Ejemplo -m
```

## Composer

Composer está instalado dentro del contenedor `backend`:

```bash
docker compose exec backend composer install
docker compose exec backend composer require vendor/paquete
docker compose exec backend composer remove vendor/paquete
docker compose exec backend composer dump-autoload -o
docker compose exec backend composer validate --strict
```

El entrypoint ejecuta `composer install` automáticamente si falta `vendor/autoload.php`. Si cambias `composer.json` o `composer.lock`, ejecuta `composer install` de forma explícita.

## Migraciones

Al iniciar, el entrypoint ejecuta las migraciones pendientes. Comandos manuales:

```bash
docker compose exec backend php artisan migrate
docker compose exec backend php artisan migrate:status
docker compose exec backend php artisan migrate --pretend
```

Reiniciar la base desde cero es destructivo y elimina los datos:

```bash
docker compose exec backend php artisan migrate:fresh
```

## PostgreSQL

- Servicio: `db`.
- Contenedor: `herramientasya-db`.
- Imagen: `postgres:17-alpine`.
- Base: `herramientasya`.
- Usuario: `herramientasya`.
- Contraseña: `DB_PASSWORD` del `.env` raíz.
- Healthcheck: `pg_isready`.
- Puerto `5432`: solo dentro de la red de Docker. No se publica en macOS.

Acceso interactivo con `psql`:

```bash
docker compose exec db psql -U herramientasya -d herramientasya
```

Comandos útiles dentro de `psql`:

```sql
\dt
SELECT version();
SELECT * FROM migrations;
\q
```

Si prefieres ejecutar una consulta sin abrir sesión:

```bash
docker compose exec -T db psql -U herramientasya -d herramientasya -c "SELECT version();"
```

Las credenciales de `.env` y `backend/.env` deben coincidir. Si cambias `DB_PASSWORD` después de crear el volumen, PostgreSQL conserva la contraseña anterior. Actualízala dentro de la base o recrea el volumen de forma explícita, sabiendo que esto último borra datos.

Respaldo rápido:

```bash
./scripts/backup-db.sh
```

Los respaldos se escriben en `database/backups/`, que está ignorado por Git salvo `.gitkeep`. Más detalle en [docs/postgresql.md](docs/postgresql.md).

## Modelo de datos

Tablas iniciales: `categories`, `tools`, `tool_images`, `contact_messages` y `users.is_admin`.

Incluye migraciones, modelos Eloquent, enum `ToolStatus`, factories, seeders y policies. El detalle está en [docs/modelo-datos.md](docs/modelo-datos.md).

```bash
docker compose exec backend php artisan migrate
docker compose exec backend php artisan db:seed --force
```

El seed crea 10 categorías y 62 herramientas publicadas con sus componentes funcionales.

## Sitio público

Rutas principales:

- `http://localhost:8080/`: inicio con buscador, destacadas, categorías y recientes.
- `/herramientas`: catálogo con búsqueda y paginación.
- `/categorias/{slug}`: catálogo por categoría.
- `/herramientas/{slug}`: detalle con herramienta funcional, descripción, instrucciones y relacionadas.
- `/contacto`: formulario Livewire con honeypot, validación y rate limit.
- `/sitemap.xml` y `/robots.txt`: SEO técnico.

Herramientas funcionales implementadas:

- Calculadora de porcentajes (`percentage-calculator`).
- Conversor de unidades (`unit-converter`).
- Contador de palabras y caracteres (`word-counter`).
- Generador de contraseñas seguras (`password-generator`).
- Generador de slugs para URLs (`slug-generator`).
- Formateador JSON (`json-formatter`): formatea, valida y minifica con sangría configurable.
- Calculadora (`basic-calculator`): operaciones básicas, porcentajes y teclado, con cálculo instantáneo en el navegador.
- Calculadora científica (`scientific-calculator`): trigonometría DEG/RAD, logaritmos, potencias, raíces, factoriales y paréntesis.
- Calculadora de interés (`interest-calculator`): interés simple y compuesto con tasa anual, plazo y frecuencia de capitalización.
- Calculadora de préstamos (`loan-calculator`): cuota fija, intereses totales y tabla de amortización.
- Calculadora de interés compuesto (`compound-interest-calculator`): capital inicial, aportes mensuales, capitalización y proyección anual.
- Calculadora de salario neto (`net-salary-calculator`): salario bruto a neto con deducciones configurables.
- Calculadora de cuotas (`installment-calculator`): distribución en cuotas con pago inicial e interés opcional.
- Calculadora de rentabilidad (`profitability-calculator`): ganancia, margen y ROI.
- Calculadora de ahorro (`savings-calculator`): proyección de ahorro y aporte mensual necesario para una meta.
- Calculadora de propinas (`tip-calculator`): propina, total y división de cuenta entre personas.
- Calculadora de inflación (`inflation-calculator`): costo futuro, poder adquisitivo e inflación acumulada.
- Compresor de imágenes (`image-compressor`): reduce el peso de JPG, PNG y WebP en el navegador.
- Redimensionador de imágenes (`image-resizer`): cambia ancho y alto manteniendo la proporción.
- Convertidor de imágenes (`image-converter`): convierte entre JPG, PNG y WebP.
- Recortador de imágenes (`image-cropper`): selecciona una zona y descarga el recorte.
- Generador de favicon (`favicon-generator`): genera `favicon.ico` e iconos PNG de 16 a 512 px.
- Comparador de textos (`text-comparator`): compara línea por línea y resalta palabras, espacios y caracteres exactos que cambian.
- Validador HTML (`html-validator`): detecta etiquetas sin cerrar, cierres incorrectos, ids duplicados e imágenes sin alt.
- Regla de tres (`rule-of-three`): calcula proporciones directas e inversas con explicación y fórmula.
- Generador de códigos QR (`qr-generator`): crea QR PNG desde textos o enlaces en el navegador.
- Unir PDF (`merge-pdf`): combina varios PDF en uno y permite ordenar los archivos.
- Dividir PDF (`split-pdf`): separa páginas en archivos individuales o bloques y descarga un ZIP.
- PDF a imágenes (`pdf-to-images`): convierte páginas a JPG o PNG con resolución configurable.
- Imágenes a PDF (`images-to-pdf`): crea un PDF desde imágenes JPG, PNG o WebP.
- Rotar PDF (`rotate-pdf`): gira todas las páginas o un rango seleccionado.
- Eliminar páginas PDF (`remove-pdf-pages`): quita páginas concretas del documento.
- Extraer páginas PDF (`extract-pdf-pages`): crea un PDF nuevo con las páginas elegidas.
- Cronómetro (`stopwatch`): mide tiempos con centésimas, pausa y vueltas.
- Temporizador (`timer`): cuenta regresiva con preajustes, pausa y aviso al terminar.
- Temporizador Pomodoro (`pomodoro-timer`): sesiones de trabajo con descansos cortos y largos configurables.
- Calculadora de fechas (`date-calculator`): días entre dos fechas con desglose semanal y opción de incluir el día final.
- Sumar días a una fecha (`add-days-to-date`): obtiene la fecha futura a partir de una fecha y días.
- Restar días a una fecha (`subtract-days-from-date`): obtiene la fecha anterior a partir de una fecha y días.
- Generador de calendarios (`calendar-generator`): calendario mensual con navegación y semana iniciando en lunes o domingo.
- Contador regresivo (`countdown`): cuenta regresiva para eventos en días, horas, minutos y segundos.
- Calculadora de horas trabajadas (`work-hours-calculator`): suma jornadas, descuenta descansos y detecta cruces de medianoche.
- Probador de expresiones Regex (`regex-tester`): prueba patrones, flags, coincidencias y grupos de captura.
- Formateador SQL (`sql-formatter`): organiza consultas con dialecto, sangría y palabras clave configurables.
- Generador de UUID (`uuid-generator`): crea UUID v4 en lote con mayúsculas o sin guiones.
- Selector de colores (`color-picker`): convierte entre HEX, RGB y HSL con vista previa.
- Generador de gradientes CSS (`css-gradient-generator`): crea gradientes lineales, radiales y cónicos.
- Generador de sombras CSS (`css-shadow-generator`): diseña `box-shadow` y `text-shadow` por capas.
- Generador de bordes CSS (`css-border-generator`): ajusta `border-radius` y bordes con estilo y color.
- Conversor JSON a CSV (`json-to-csv`): transforma arrays de objetos con escape y objetos anidados.
- Conversor CSV a JSON (`csv-to-json`): convierte CSV con comillas, saltos y detección de delimitador.
- Probador de timestamps (`timestamp-tester`): convierte Unix, ISO 8601, UTC y hora local.
- Generador de código HTML (`html-generator`): crea fragmentos HTML con vista previa segura.
- Visor de diferencias JSON (`json-diff-viewer`): compara estructuras JSON por rutas.
- Calculadora de notas (`grade-calculator`): calcula la nota necesaria para aprobar según el peso restante.
- Calculadora de promedio ponderado (`weighted-average-calculator`): promedio con notas y porcentajes.
- Generador de fichas de estudio (`study-flashcards`): tarjetas de pregunta y respuesta con modo estudio.
- Calculadora de tiempo de lectura (`reading-time-calculator`): tiempo estimado, palabras, caracteres, oraciones y párrafos.
- Generador de citas bibliográficas APA (`apa-citation-generator`): referencias APA 7 para libros, artículos y páginas web.
- Tabla periódica (`periodic-table`): 118 elementos con búsqueda, filtros y detalle.
- Conversor de números romanos (`roman-numeral-converter`): decimal ↔ romano del 1 al 3999.
- Calculadora de notación científica (`scientific-notation-calculator`): decimal ↔ notación científica.

El detalle técnico está en [docs/sitio-publico.md](docs/sitio-publico.md).

## Filament

Panel administrativo:

```text
http://localhost:8080/admin
```

Paquetes instalados: `filament/filament` `v5.12.6` con Livewire `v4.4.13`.

Recursos disponibles:

- **Categorías**: CRUD, slug automático, SEO, activar/desactivar, orden manual y conteo de herramientas.
- **Herramientas**: CRUD, categoría, componente registrado, estado, destacada, RichEditor, SEO e imágenes con portada única.
- **Mensajes**: bandeja de solo lectura, filtro leídos/sin leer, marcar como leído y eliminar. No permite crear mensajes.
- **Dashboard**: estadísticas de herramientas, categorías y mensajes sin leer.

El registro de componentes vive en `backend/config/herramientasya.php` y `backend/app/Support/ToolRegistry.php`. Las claves actuales son `percentage-calculator`, `unit-converter`, `word-counter`, `password-generator`, `slug-generator`, `json-formatter`, `basic-calculator`, `scientific-calculator`, `interest-calculator`, `image-compressor`, `image-resizer`, `image-converter`, `image-cropper`, `favicon-generator`, `text-comparator`, `html-validator`, `rule-of-three`, `qr-generator`, `merge-pdf`, `split-pdf`, `pdf-to-images`, `images-to-pdf`, `rotate-pdf`, `remove-pdf-pages` y `extract-pdf-pages`.

Las imágenes se guardan en el disco `public`, carpeta `tools`, en JPG/PNG/WebP hasta 2 MB. El entrypoint crea el enlace `public/storage` si falta.

Archivos principales:

- `backend/app/Providers/Filament/AdminPanelProvider.php`: panel `admin`, login, dashboard y widget de estadísticas.
- `backend/app/Filament/Resources`: recursos de categorías, herramientas y mensajes.
- `backend/app/Filament/Widgets/CatalogStatsOverview.php`: estadísticas del dashboard.
- `backend/app/Models/User.php`: implementa `FilamentUser`; `canAccessPanel()` exige `is_admin = true`.
- `backend/app/Policies`: autorización solo para administradores.
- `backend/tests/Feature/Admin*.php`: pruebas del panel y acciones.

Detalle completo en [docs/panel-filament.md](docs/panel-filament.md).

Crear un usuario administrador:

```bash
docker compose exec backend php artisan make:filament-user
```

Los assets publicados de Filament viven en `backend/public/css/filament`, `backend/public/js/filament` y `backend/public/fonts/filament`. Están ignorados por Git. Para regenerarlos:

```bash
docker compose exec backend php artisan filament:assets
docker compose exec backend php artisan optimize:clear
```

El acceso se controla con `users.is_admin`. Cuando existan roles editor o redactor, migra a un sistema de roles y permisos.

## Vite

Vite se ejecuta en macOS con Node.js LTS. No se añadió un servicio Node a Compose porque solo hace falta durante el desarrollo de assets y el host ya dispone de Node; así se evita un contenedor innecesario.

```bash
cd backend
npm install
npm run dev
```

Con `npm run dev`, Laravel lee `backend/public/hot` y carga CSS y JavaScript desde `http://localhost:5173`. La aplicación sigue respondiendo en `http://localhost:8080`.

Compilación de assets para servirlos desde Nginx:

```bash
cd backend
npm run build
```

`public/build`, `public/hot` y `node_modules` están ignorados por Git. Si Vite se cierra de forma anormal y queda `public/hot`, elimínalo antes de usar assets compilados. Más detalle en [docs/vite.md](docs/vite.md).

## Persistencia

- PostgreSQL: volumen Docker `herramientasya-postgres-data` montado en `/var/lib/postgresql/data`.
- Código Laravel: bind mount `./backend:/var/www/html` en `backend` y `./backend:/var/www/html:ro` en `nginx`.
- Assets compilados y `vendor/`: viven en el bind mount de macOS.
- Logs, caché de vistas y sesiones de archivo: viven bajo `backend/storage/`.
- Respaldos: `database/backups/` en macOS.

`docker compose down` conserva el volumen. Solo `docker compose down -v` lo elimina.

## Despliegue en producción

Dos ambientes:

- **Local**: `compose.yaml` + `.env` y `backend/.env` locales; `docker compose up -d --build`.
- **Producción**: `compose.yaml` + `compose.prod.yaml`; `./deploy/deploy.sh`; EC2 Ubuntu 24.04 con Docker Engine, Nginx del host y PostgreSQL persistente.

Producción funciona primero por **IP pública + HTTP** sin editar Nginx a mano: `deploy.sh` detecta la IP de EC2, configura `APP_URL=http://IP`, cookies no seguras y instala `deploy/nginx/herramientasya-ip.conf` en el Nginx del host. Con dominio después se cambia a HTTPS con Certbot y `deploy/nginx/herramientasya.conf.example`.

- `compose.prod.yaml`: overrides de producción (`APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`/`SESSION_SECURE_COOKIE` desde entorno, Composer sin dev, logs rotados, migraciones automáticas desactivadas).
- `deploy/compose.env.production.example`: plantilla de `.env` raíz.
- `deploy/backend.env.production.example`: plantilla de `backend/.env` de producción.
- `deploy/nginx/herramientasya-ip.conf`: Nginx del host para acceso por IP pública (HTTP).
- `deploy/nginx/herramientasya.conf.example`: Nginx del host para dominio con TLS.
- `deploy/deploy.sh`: detecta IP, compila assets, reconstruye contenedores, publica Filament, migra, limpia cachés y configura Nginx del host si falta.
- `deploy/` no contiene secretos reales.

El contenedor Nginx publica por defecto en `127.0.0.1:${APP_PORT:-8080}`. En producción solo el Nginx del host queda expuesto en `80` (y `443` cuando uses dominio).

Guía completa paso a paso en [docs/despliegue-ec2.md](docs/despliegue-ec2.md).

## Solución de errores comunes

### El puerto 8080 está ocupado

Síntoma: `Bind for 0.0.0.0:8080 failed: port is already allocated`.

```bash
lsof -nP -iTCP:8080 -sTCP:LISTEN
```

Detén el proceso que usa el puerto o cambia `APP_PORT` en `.env` y `APP_URL` en `backend/.env`. Luego:

```bash
docker compose up -d --force-recreate nginx
```

### Error 502 Bad Gateway en Nginx

Comprueba que `backend` esté iniciado y que PHP-FPM escuche en `9000`:

```bash
docker compose ps
docker compose logs backend
docker compose exec backend php-fpm -t
```

### Error de conexión a PostgreSQL

Verifica el healthcheck y la conectividad:

```bash
docker compose ps
docker compose exec backend php artisan migrate:status
docker compose exec backend php artisan tinker --execute="echo DB::selectOne('select version() as version')->version;"
```

Revisa que `DB_HOST=db`, `DB_PORT=5432` y que la contraseña coincida en ambos `.env`.

### Permisos en storage o bootstrap/cache

El entrypoint ajusta propietario a `www-data` y permisos `775`/`664`. Si persiste un error, revisa el log de arranque:

```bash
docker compose logs backend
```

No uses `chmod 777`.

### `Vite manifest not found`

Genera los assets:

```bash
cd backend
npm install
npm run build
```

O inicia Vite en desarrollo con `npm run dev`.

### `public/hot` apunta a un servidor Vite apagado

Si Vite no se cerró limpiamente, elimina `backend/public/hot` y ejecuta `npm run build` o reinicia `npm run dev`.

### Falta `APP_KEY`

```bash
docker compose exec backend php artisan key:generate
docker compose exec backend php artisan optimize:clear
```

### El login de Filament no avanza

Comprueba que `livewire.js` responda `200` y no `404`:

```bash
docker compose logs --tail=50 nginx
docker compose up -d --build nginx
```

Nginx debe reenviar a Laravel los `.js` inexistentes mediante `try_files $uri /index.php?$query_string;`. Después del arreglo, haz recarga forzada en el navegador (`Cmd+Shift+R`) o abre una ventana privada.

### Panel `/admin` sin estilos o con error 404 en assets

Regenera los assets publicados de Filament:

```bash
docker compose exec backend php artisan filament:assets
docker compose exec backend php artisan optimize:clear
```

### Docker daemon no responde

Abre Docker Desktop y espera a que el motor esté activo. Verifica con `docker info`.

## Alcance

- MVP funcional: panel Filament, catálogo público, 62 herramientas, contacto y SEO.
- Sin Redis.
- Sin Apache.
- Sin PHP ni PostgreSQL instalados en macOS.
- Sin microservicios.
- Sin despliegues ni ramas creadas automáticamente.
- Sin secretos versionados: `.env` y `backend/.env` están ignorados.

## Documentación adicional

- [docs/arquitectura.md](docs/arquitectura.md): decisiones técnicas, redes, volúmenes, permisos y flujo de petición.
- [docs/modelo-datos.md](docs/modelo-datos.md): tablas, relaciones, visibilidad, seeders y políticas.
- [docs/panel-filament.md](docs/panel-filament.md): recursos, imágenes, mensajes, dashboard y pruebas del panel.
- [docs/sitio-publico.md](docs/sitio-publico.md): rutas, herramientas Livewire, contacto, diseño, SEO y pruebas del front.
- [docs/despliegue-ec2.md](docs/despliegue-ec2.md): guía de despliegue en EC2 Ubuntu con Docker Compose, Nginx, TLS y respaldos.
- [docs/vite.md](docs/vite.md): evaluación de Node/Vite y flujo de trabajo frontend.
- [docs/postgresql.md](docs/postgresql.md): acceso, respaldo, restauración y persistencia.
