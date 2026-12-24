# AGENTS.md — Contexto de HerramientasYa

Este archivo resume el contexto del proyecto para continuar trabajo en sesiones futuras. Leerlo antes de modificar código. Comandos y documentación están en español; identificadores de código en inglés.

## Resumen del producto

HerramientasYa es una plataforma de **herramientas digitales gratuitas y online**: calculadoras, conversores, generadores de texto y utilidades para estudiantes, profesionales y desarrolladores.

- No es marketplace, ni venta, ni alquiler, ni plataforma de pagos.
- Administración centralizada: solo el administrador publica y gestiona contenido desde Filament.
- Visitantes anónimos: usan las herramientas y leen contenido sin registro ni cuenta.
- No hay registro público, login de usuarios, comentarios, ratings ni favoritos.
- Idioma de la interfaz: español.

## Stack actual

- Laravel `13.48.0` (esqueleto `laravel/laravel` v13.11.0), PHP `8.4.29` FPM, Composer 2.
- Livewire `4.4.13`, Filament `5.12.6`, Blade, Tailwind CSS 4, Vite 8.4.4.
- Alpine.js viene incluido con Livewire; no se instaló paquete Alpine separado.
- PostgreSQL 17 (`postgres:17-alpine`), Nginx `stable-alpine`, Docker Compose.
- Node.js LTS en macOS solo para Vite: probado con Node `26.14.0` y npm `11.21.3`.
- PHP, Composer y PostgreSQL corren en contenedores. No instalar PHP, Composer ni PostgreSQL en macOS.

## Repositorio y ramas

- GitHub público: `https://github.com/f-luna/herramientasYa`
- Rama actual: `main`, sincronizada con `origin/main`.
- Estrategia futura de ramas: `develop` (desarrollo), `stage` (preproducción), `main` (producción).
- No crear ramas automáticamente. Producción activa en `https://herramientasya.online` (y `www`) con TLS de Let's Encrypt/Certbot, instancia EC2 `3.141.93.20`, repo en `/opt/herramientasya/herramientasYa`.
- No hacer commit ni push sin que el usuario lo pida explícitamente.
- No reescribir historial ni forzar push.

## Estructura y arquitectura

```text
/
├── backend/          Laravel 13 + PHP-FPM + Livewire + Filament + Vite
│   ├── app/
│   │   ├── Enums/ToolStatus.php
│   │   ├── Filament/Resources/... y Widgets/CatalogStatsOverview.php
│   │   ├── Http/Controllers/Site/...
│   │   ├── Livewire/ContactForm.php y Livewire/Tools/...
│   │   ├── Models/...
│   │   ├── Policies/...
│   │   └── Support/ToolRegistry.php
│   ├── config/herramientasya.php
│   ├── database/{migrations,factories,seeders}
│   ├── docker/php/{php.ini,entrypoint.sh}
│   ├── resources/{css,js,views}
│   ├── routes/web.php
│   ├── Dockerfile, .dockerignore, .env, .env.example
├── nginx/Dockerfile y nginx/conf.d/default.conf
├── deploy/
│   ├── backend.env.production.example
│   ├── compose.env.production.example
│   ├── deploy.sh
│   └── nginx/herramientasya-ip.conf, herramientasya.conf.example
├── database/backups/
├── docs/
├── scripts/backup-db.sh
├── compose.yaml, compose.prod.yaml
├── .env, .env.example, .gitignore, README.md
```

Servicios Compose:

- `nginx` (`herramientasya-nginx`): publica `${APP_BIND_IP:-127.0.0.1}:${APP_PORT:-8080}` -> `80`. Monta `./backend:/var/www/html:ro`.
- `backend` (`herramientasya-backend`): PHP-FPM en `9000`, sin puerto publicado. Monta `./backend:/var/www/html`.
- `db` (`herramientasya-db`): PostgreSQL 17, sin puerto publicado, volumen `herramientasya-postgres-data`, healthcheck `pg_isready`.
- Red bridge `herramientasya`. Solo Nginx publica puerto.
- Producción local: `http://localhost:8080`. Admin: `http://localhost:8080/admin`.

## Estado funcional actual

### Infraestructura

- `docker compose up -d --build` levanta todo.
- Entrypoint: crea directorios, instala Composer si falta `vendor/autoload.php` (con `--no-dev` si `COMPOSER_NO_DEV=1`), ajusta permisos `www-data` (`775`/`664`, nunca `777`), crea `public/storage` con `storage:link`, ejecuta migraciones si `RUN_MIGRATIONS=true` y arranca `php-fpm`.
- `compose.prod.yaml` (usar con `-f compose.yaml -f compose.prod.yaml`): fuerza `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL`/`SESSION_SECURE_COOKIE` desde entorno/`.env`, `RUN_MIGRATIONS=false` por defecto, `COMPOSER_NO_DEV=1` y logs rotados. En producción el Nginx del host hace proxy a `127.0.0.1:8080`.
- `deploy/deploy.sh` automatiza el despliegue: detecta IP pública de EC2, exporta `APP_URL=http://IP` y `SESSION_SECURE_COOKIE=false`, compila assets, levanta contenedores, migra y configura `/etc/nginx/sites-available/herramientasya` con `deploy/nginx/herramientasya-ip.conf` si aún no existe (sudo no interactivo). Con dominio se cambia a `herramientasya.conf.example` + Certbot y se define `APP_URL=https://...`/`SESSION_SECURE_COOKIE=true` en `.env` raíz.
- `config/trustedproxy.php` lee `TRUSTED_PROXIES` para que Laravel reconozca HTTPS/IP real detrás de los Nginx. En local va vacío; en producción `127.0.0.1,::1,172.16.0.0/12`.
- Nginx sirve estáticos y envía solo `/index.php` a `backend:9000`; otras rutas `.php` devuelven `404`.
- Assets Filament publicados en `backend/public/{css,js,fonts}/filament`, ignorados por Git; regenerar con `php artisan filament:assets`.
- Backups con `./scripts/backup-db.sh` hacia `database/backups/` (ignorado por Git salvo `.gitkeep`).

### Dominio

Tablas:

- `users`: campos Laravel + `is_admin` boolean (`false` por defecto). Admin se crea/actualiza con `AdminUserSeeder` usando `ADMIN_NAME`, `ADMIN_EMAIL`, `ADMIN_PASSWORD`.
- `categories`: `name`, `slug` único, `description`, `icon`, `sort_order`, `is_active`, `meta_title`, `meta_description`.
- `tools`: `category_id` (restrict), `name`, `slug` único, `short_description`, `description`, `how_to_use`, `component_key`, `status` (`draft|published`), `is_featured`, `sort_order`, `published_at`, `search_keywords`, `meta_title`, `meta_description`.
- `tool_images`: `tool_id` (cascade), `path`, `alt_text`, `is_cover`, `sort_order`. Una sola portada por herramienta, garantizada en `ToolImage::booted()`; archivos en disco `public`, carpeta `tools`, y se borran al eliminar imagen/herramienta.
- `contact_messages`: `name`, `email`, `subject` nullable, `message`, `is_read`, `read_at`. `markAsRead()` disponible.

Reglas relevantes:

- `Tool::scopeVisible()`: publicada, `published_at` no nulo y categoría activa.
- `Tool::scopeSearch()`: `whereLike` case-insensitive sobre `name`, `short_description`, `search_keywords`. Sin Scout/Meilisearch.
- `Tool::booted()`: al guardar como publicada asigna `published_at` si está vacío; al borrar elimina imágenes.
- `CategoryPolicy::delete()`: bloquea borrar categoría con herramientas.
- `Tool::renderedDescription()` y `renderedHowToUse()` usan `RichContentRenderer::make(...)->toHtml()` (sanitiza HTML). Nunca renderizar `{!! $tool->description !!}` sin sanitizar.
- `User::canAccessPanel()` exige `is_admin`. Policies autorizan solo a admin. No se instaló Spatie; migrar cuando existan editor/redactor u otros roles.

Seeders (`DatabaseSeeder`): `AdminUserSeeder`, `CategorySeeder` (10 categorías), `ToolSeeder` (62 herramientas publicadas, 4 destacadas). El seed es idempotente por slug.

### Registro de herramientas

`config/herramientasya.php` define `tools` y `App\Support\ToolRegistry` expone opciones/componentes. Claves actuales:

- `percentage-calculator` -> `App\Livewire\Tools\PercentageCalculator`
- `unit-converter` -> `App\Livewire\Tools\UnitConverter`
- `word-counter` -> `App\Livewire\Tools\WordCounter`
- `password-generator` -> `App\Livewire\Tools\PasswordGenerator`
- `slug-generator` -> `App\Livewire\Tools\SlugGenerator`
- `json-formatter` -> `App\Livewire\Tools\JsonFormatter`
- `basic-calculator` -> `App\Livewire\Tools\BasicCalculator`
- `scientific-calculator` -> `App\Livewire\Tools\ScientificCalculator`
- `interest-calculator` -> `App\Livewire\Tools\InterestCalculator`
- `image-compressor` -> `App\Livewire\Tools\ImageCompressor`
- `image-resizer` -> `App\Livewire\Tools\ImageResizer`
- `image-converter` -> `App\Livewire\Tools\ImageConverter`
- `image-cropper` -> `App\Livewire\Tools\ImageCropper`
- `favicon-generator` -> `App\Livewire\Tools\FaviconGenerator`
- `text-comparator` -> `App\Livewire\Tools\TextComparator`
- `html-validator` -> `App\Livewire\Tools\HtmlValidator`
- `rule-of-three` -> `App\Livewire\Tools\RuleOfThreeCalculator`
- `qr-generator` -> `App\Livewire\Tools\QrGenerator`
- `merge-pdf` -> `App\Livewire\Tools\MergePdf`
- `split-pdf` -> `App\Livewire\Tools\SplitPdf`
- `pdf-to-images` -> `App\Livewire\Tools\PdfToImages`
- `images-to-pdf` -> `App\Livewire\Tools\ImagesToPdf`
- `rotate-pdf` -> `App\Livewire\Tools\RotatePdf`
- `remove-pdf-pages` -> `App\Livewire\Tools\RemovePdfPages`
- `extract-pdf-pages` -> `App\Livewire\Tools\ExtractPdfPages`
- `stopwatch` -> `App\Livewire\Tools\Stopwatch`
- `timer` -> `App\Livewire\Tools\Timer`
- `pomodoro-timer` -> `App\Livewire\Tools\PomodoroTimer`
- `date-calculator` -> `App\Livewire\Tools\DateCalculator`
- `add-days-to-date` -> `App\Livewire\Tools\AddDaysToDate`
- `subtract-days-from-date` -> `App\Livewire\Tools\SubtractDaysFromDate`
- `calendar-generator` -> `App\Livewire\Tools\CalendarGenerator`
- `countdown` -> `App\Livewire\Tools\Countdown`
- `work-hours-calculator` -> `App\Livewire\Tools\WorkHoursCalculator`
- `regex-tester` -> `App\Livewire\Tools\RegexTester`
- `sql-formatter` -> `App\Livewire\Tools\SqlFormatter`
- `uuid-generator` -> `App\Livewire\Tools\UuidGenerator`
- `color-picker` -> `App\Livewire\Tools\ColorPicker`
- `css-gradient-generator` -> `App\Livewire\Tools\CssGradientGenerator`
- `css-shadow-generator` -> `App\Livewire\Tools\CssShadowGenerator`
- `css-border-generator` -> `App\Livewire\Tools\CssBorderGenerator`
- `json-to-csv` -> `App\Livewire\Tools\JsonToCsv`
- `csv-to-json` -> `App\Livewire\Tools\CsvToJson`
- `timestamp-tester` -> `App\Livewire\Tools\TimestampTester`
- `html-generator` -> `App\Livewire\Tools\HtmlGenerator`
- `json-diff-viewer` -> `App\Livewire\Tools\JsonDiffViewer`
- `loan-calculator` -> `App\Livewire\Tools\LoanCalculator`
- `compound-interest-calculator` -> `App\Livewire\Tools\CompoundInterestCalculator`
- `net-salary-calculator` -> `App\Livewire\Tools\NetSalaryCalculator`
- `installment-calculator` -> `App\Livewire\Tools\InstallmentCalculator`
- `profitability-calculator` -> `App\Livewire\Tools\ProfitabilityCalculator`
- `savings-calculator` -> `App\Livewire\Tools\SavingsCalculator`
- `tip-calculator` -> `App\Livewire\Tools\TipCalculator`
- `inflation-calculator` -> `App\Livewire\Tools\InflationCalculator`
- `grade-calculator` -> `App\Livewire\Tools\GradeCalculator`
- `weighted-average-calculator` -> `App\Livewire\Tools\WeightedAverageCalculator`
- `study-flashcards` -> `App\Livewire\Tools\StudyFlashcards`
- `reading-time-calculator` -> `App\Livewire\Tools\ReadingTimeCalculator`
- `apa-citation-generator` -> `App\Livewire\Tools\ApaCitationGenerator`
- `periodic-table` -> `App\Livewire\Tools\PeriodicTable`
- `roman-numeral-converter` -> `App\Livewire\Tools\RomanNumeralConverter`
- `scientific-notation-calculator` -> `App\Livewire\Tools\ScientificNotationCalculator`

El admin elige una clave registrada; no escribe código. Para añadir una herramienta: crear componente Livewire, vista en `resources/views/livewire/tools/`, registrarla en `config/herramientasya.php`, añadir metadatos en seeder/Filament y pruebas.

### Panel Filament (`/admin`)

- `CategoryResource`: CRUD, slug automático, SEO, activa/inactiva, orden manual, conteo de herramientas, borrado bloqueado si tiene herramientas.
- `ToolResource`: CRUD, categoría, `component_key` desde `ToolRegistry`, estado, destacada, orden, RichEditor para descripción y cómo usarla, SEO, `published_at` automático.
- `ImagesRelationManager` dentro de `ToolResource`: pestaña Imágenes; FileUpload disco `public`/`tools`, JPG/PNG/WebP hasta 2 MB, `alt_text`, `is_cover`, `sort_order`; acciones crear/editar/borrar/reordenar.
- `ContactMessageResource`: solo listar/ver (no crear ni editar); filtro leídos/sin leer; acción marcar como leído; badge de no leídos; eliminar.
- `CatalogStatsOverview`: widget dashboard con herramientas, publicadas, borradores, categorías activas y mensajes sin leer.
- Navegación: grupo **Catálogo** (Categorías, Herramientas) y grupo **Comunicación** (Mensajes).
- `AdminPanelProvider` registra `AccountWidget` y `CatalogStatsOverview`.

### Sitio público

Rutas en `backend/routes/web.php`:

- `GET /` -> `HomeController`: hero con buscador, destacadas, categorías y recientes.
- `GET /herramientas` -> `ToolController@index`: catálogo, búsqueda `?q=`, paginación 9.
- `GET /categorias/{category:slug}` -> `ToolController@category`: catálogo filtrado; categoría inactiva `404`.
- `GET /herramientas/{tool:slug}` -> `ToolController@show`: detalle, componente Livewire, descripción sanitizada, cómo usarla, relacionadas.
- `GET /contacto` -> `ContactController`: página con `<livewire:contact-form />`.
- `GET /sitemap.xml` -> `SitemapController`: solo contenido visible; declaración XML generada en controlador.
- `GET /robots.txt` dinámico con enlace al sitemap según `APP_URL`.
- `404` personalizado en `resources/views/errors/404.blade.php`.

Diseño:

- Layout `resources/views/layouts/public.blade.php`; paleta stone + ámbar/naranja; tarjetas redondeadas, gradientes suaves, responsive; menú móvil Alpine.
- Estilos en `resources/css/app.css` (Tailwind 4, clases de componentes `.site-container`, `.btn-dark`, `.btn-accent`, `.field-input`, `.prose-tool`, etc.).
- Componentes Blade: `x-brand`, `x-tool-card`, `x-ui.icon`.
- Importante: usar `<x-ui.icon name="...">`; `<x-icon>` choca con Blade Icons y falla con nombres como `sparkles`.
- Fuentes Instrument Sans vía plugin de Vite. Si no existe `public/build/manifest.json` ni `public/hot`, el layout omite Vite; para ver estilos compilar con `npm run build`.

Herramientas Livewire:

- Porcentajes: modos `percent_of`, `what_percent`, `change`; validación de números y división por cero.
- Conversor: longitud, masa, temperatura, volumen; swap de unidades.
- Contador: palabras (regex Unicode), caracteres, sin espacios, oraciones, párrafos, tiempo de lectura.
- Contraseñas: longitud 8-64, conjuntos configurables, `random_int`, medidor de entropía, copiar con Alpine; no persiste.
- Slugs: `Str::slug`, copiar con Alpine; no persiste.
- JSON: formatea/minifica con `json_decode`/`json_encode`, `JSON_THROW_ON_ERROR`, conserva Unicode/slashes, sangría 2/4/tab, límite 100.000 caracteres, errores de sintaxis y copiar con Alpine; no persiste.
- Calculadora básica: cálculo 100% en navegador con Alpine + parser JS seguro (`resources/js/calculator.js`, `calculator-ui.js`), sin `eval`; operadores, decimales, porcentaje, ±, teclado y resultado en vivo.
- Calculadora científica: mismo motor JS; trigonometría DEG/RAD, ln/log, raíces, potencias, 1/x, factorial, π/e, paréntesis y multiplicación implícita.
- Interés: modos `simple` y `compound`; monto inicial, tasa anual, plazo en años o meses, capitalización anual/semestral/trimestral/mensual/diaria; validación de negativos y desbordamiento; no persiste.
- Herramientas de imagen (`resources/js/image-tools.js`): compresor, redimensionador, convertidor, recortador y generador de favicon; todo el procesamiento es en navegador con Canvas, sin subir archivos ni persistir. Favicon genera PNG 16/32/48/64/180/192/512 e `favicon.ico`.
- Comparador de textos: diff por líneas con LCS y resaltado inline por tokens/caracteres (`App\Support\TextComparer`), marca palabras, espacios y caracteres exactos añadidos/eliminados; máximo 400 líneas y 100.000 caracteres; no persiste.
- Validador HTML: revisa etiquetas sin cerrar, cierres incorrectos, etiquetas vacías mal cerradas, ids duplicados, `img` sin `alt`, comentarios y etiquetas sin cerrar (`App\Support\HtmlInspector`); no persiste.
- Regla de tres: modos directo e inverso, validación de ceros/negativos y explicación de fórmulas; no persiste.
- Generador QR (`resources/js/qr-generator.js`, paquete `qrcode`): genera PNG en navegador con tamaño y corrección de errores configurables; hasta 1000 caracteres; no persiste.
- Herramientas PDF (`resources/js/pdf-tools.js` y `pdf-utils.js`; paquetes `pdf-lib`, `pdfjs-dist`, `jszip`): unir, dividir, PDF a imágenes, imágenes a PDF, rotar, eliminar páginas y extraer páginas; todo en navegador con carga diferida de librerías; sin subir archivos ni persistir. Comprimir, proteger y desbloquear PDF quedaron pendientes (requieren `qpdf`/Ghostscript o WASM).
- Herramientas de productividad (`resources/js/productivity-tools.js` y `productivity-utils.js`): cronómetro con centésimas/vueltas, temporizador con preajustes, Pomodoro con descansos configurables, calculadora de días entre fechas, sumar/restar días, generador de calendarios mensuales, contador regresivo y calculadora de horas trabajadas con cruces de medianoche; todo en navegador, sin persistencia. Temporizadores calculan contra reloj real y usan Web Audio para aviso opcional.
- Herramientas para desarrolladores (`resources/js/developer-tools.js` y `developer-utils.js`): probador Regex con flags/grupos, formateador SQL con dialectos (carga diferida de `sql-formatter`), generador UUID v4, selector HEX/RGB/HSL, generadores de gradientes/sombras/bordes CSS, conversores JSON↔CSV, probador de timestamps, generador de fragmentos HTML con preview en iframe sandbox y visor de diferencias JSON por rutas; todo en navegador y sin persistencia.
- Calculadoras financieras (`resources/js/finance-tools.js` y `finance-utils.js`): préstamos con amortización francesa, interés compuesto con aportes y capitalización, salario neto genérico configurable (no fiscal por país), cuotas con pago inicial e interés, rentabilidad/margen/ROI, ahorro y aporte mensual para meta, propinas con división y inflación/poder adquisitivo; todo en navegador, sin persistencia, con parsing de números en formato español. La calculadora de salario neto es orientativa.
- Herramientas para estudiantes (`resources/js/student-tools.js`, `student-utils.js` y `student-periodic-table-data.js`): calculadora de nota para aprobar, promedio ponderado, fichas de estudio con modo práctica, tiempo de lectura, citas APA 7 (libro, artículo, web), tabla periódica interactiva de 118 elementos, números romanos y notación científica; todo en navegador y sin persistencia. Citas y cálculos son orientativos.
- Las calculadoras usan componentes Livewire solo como contenedor de vista; los botones no hacen peticiones al servidor. Pruebas JS con `npm test` (Node test runner).

Contacto (`App\Livewire\ContactForm`):

- Campos `name`, `email`, `subject`, `message`, honeypot `website`, estado `sent`.
- Valida con reglas propias y mensajes en español.
- Honeypot lleno: simula éxito sin guardar.
- Rate limit: 5 envíos/minuto por hash de correo + IP.
- Guarda en `contact_messages`; sin envío de correo real. El admin lo ve en Filament.

SEO:

- Títulos/descripciones con fallback (`Tool::metaTitle()`, `metaDescription()`).
- Canonical, Open Graph, Twitter card, JSON-LD (`WebSite` en inicio; `WebApplication` + `BreadcrumbList` en detalle; `ContactPage` en contacto).
- Búsquedas `?q=` llevan `noindex, follow`.
- `tools` usa slug como route key (`getRouteKeyName()`), igual que `categories`.

### Imágenes: estado real

- Portada y galería se administran en Filament y se almacenan en `storage/app/public/tools` vía symlink `public/storage`.
- Hoy la portada solo se refleja en `<meta property="og:image">` del detalle. **No se muestra visualmente** en tarjetas ni en el detalle; la galería aún no tiene render público.
- El usuario decidió dejar esa integración visual para después. No asumir que las imágenes ya se ven en el front.

## Decisiones y restricciones del MVP

- No marketplace, pagos, cuentas públicas ni registro.
- Una sola categoría por herramienta; sin tags ni multicategoría.
- Búsqueda simple en base de datos; sin Redis, Scout, Meilisearch ni microservicios.
- Sin Apache; Nginx + PHP-FPM.
- Sin Spatie hasta que haga falta; `is_admin` booleano.
- Producción en EC2 Ubuntu 24.04 LTS: `compose.prod.yaml`, `deploy.sh` y Nginx host. Dominio `herramientasya.online` con DNS en Hostinger (`A @` y CNAME `www` a la Elastic IP `3.141.93.20`), TLS activo con Certbot y `APP_URL=https://herramientasya.online`/`SESSION_SECURE_COOKIE=true` en el `.env` raíz de EC2. Guía en `docs/despliegue-ec2.md`.
- No usar `chmod 777`.
- No ejecutar operaciones destructivas (`migrate:fresh`, `down -v`, borrar volumen/backups) sin confirmación explícita.
- No exponer `5432` ni `9000` al host.
- No commitear `.env`, `backend/.env`, backups, `vendor`, `node_modules`, `public/build`, `public/hot`, `public/storage`.
- El contenido de contacto se guarda en DB; no hay envío de email real.
- Las entradas de las herramientas no se persisten.
- No implementar Filament Boost ni instalar PHP/Postgres locales; instrucciones antiguas del esqueleto fueron eliminadas.

## Comandos habituales

Todo comando PHP/Composer/Artisan va por Docker:

```bash
docker compose up -d --build
docker compose ps
docker compose logs -f backend
docker compose exec backend php artisan test
docker compose exec backend ./vendor/bin/pint --test
docker compose exec backend composer validate --strict
docker compose exec backend php artisan migrate
docker compose exec backend php artisan db:seed --force
docker compose exec backend php artisan optimize:clear
docker compose exec backend php artisan tinker
cd backend && npm run build
cd backend && npm test
cd backend && npm run dev
```

Frontend/backend URL: `http://localhost:8080`. Admin: `http://localhost:8080/admin`.

Credenciales locales del admin: están en `backend/.env` (`ADMIN_EMAIL`, `ADMIN_PASSWORD`). No copiarlas a documentación ni a archivos versionados.

## Flujo recomendado antes de terminar un cambio

1. Si se tocó PHP: `php artisan test`, `./vendor/bin/pint --test`, `composer validate --strict`.
2. Si se tocó frontend/CSS/Blade: `npm run build` y verificar rutas con `curl` o navegador.
3. Verificar HTTP real de páginas afectadas y revisar logs si hay 500.
4. Actualizar docs/README si cambió comportamiento.
5. No commit ni push salvo petición explícita.

## Errores ya resueltos / trampas conocidas

- **Livewire JS 404**: la location de estáticos de Nginx debe usar `try_files $uri /index.php?$query_string;` para que `/livewire-*/livewire.js` llegue a Laravel. No volver a `=404`.
- **Conflicto `x-icon`**: Blade Icons registra `x-icon`; usar `x-ui.icon`.
- **Sitemap**: no poner `<?xml ...>` literal en Blade; se antepone en `SitemapController`. El archivo Blade empieza directo en `<urlset>`.
- **Xdebug no instalado**: no hace falta.
- **`pdo_sqlite`/`sqlite3`**: ya vienen en la imagen base PHP; no añadirlos al Dockerfile (falla el build).
- **Tests**: usan SQLite en memoria; producción/local usan PostgreSQL. Cualquier test que visite páginas con BD debe usar `RefreshDatabase`.
- **Vite**: `public/build` está ignorado; en clon nuevo ejecutar `npm install && npm run build` o `npm run dev`.
- **`node_modules` en Mac**: si ejecutas `npm ci` dentro de un contenedor Linux montando `backend/`, `node_modules` queda con binarios Linux; vuelve a ejecutar `npm ci` en el host antes de `npm run build` local.
- **Admin local**: `ADMIN_PASSWORD` en `backend/.env` debe existir para `AdminUserSeeder`; si falta, el seeder se omite con aviso.
- **`.env` en Linux**: debe ser legible por PHP-FPM. El entrypoint ejecuta `chgrp www-data .env` y `chmod 640 .env`; no dejarlo en `600` en EC2.
- **Proxies confiables**: no llamar `config()` dentro de `withMiddleware()` en `bootstrap/app.php` (se ejecuta antes de cargar configuración y rompe Artisan). La configuración vive en `config/trustedproxy.php` y la lee `TrustProxies` en tiempo de petición.
- **Nginx loopback**: el puerto del contenedor Nginx se publica en `127.0.0.1` por defecto; no cambiarlo a `0.0.0.0` en producción.

## Documentación existente

- `README.md`: instalación, operación, comandos, troubleshooting.
- `docs/arquitectura.md`: decisiones de infraestructura, red, volúmenes, permisos.
- `docs/modelo-datos.md`: tablas, relaciones, visibilidad, seeders, policies, ToolRegistry.
- `docs/panel-filament.md`: recursos, imágenes, mensajes, dashboard, pruebas del panel.
- `docs/sitio-publico.md`: rutas, herramientas, contacto, diseño, SEO, pruebas.
- `docs/vite.md`, `docs/postgresql.md`.
- `docs/despliegue-ec2.md`: guía de despliegue en EC2 Ubuntu, TLS, backups y operación.
- `deploy/`: plantillas de entorno de producción, Nginx del host y `deploy.sh`.

## Pendientes / backlog sugerido

- Mostrar portada/galería en front público (tarjetas, cabecera de detalle, galería). Aplazado por el usuario.
- Traducir etiqueta `Crear tool image` del relation manager a español (ej. `Crear imagen`) con `$modelLabel`/`$pluralModelLabel`.
- Crear ramas `develop` y `stage` cuando el usuario lo pida.
- Añadir más herramientas siguiendo `ToolRegistry` + componente Livewire + vista + seeder + tests.
- Roles/permisos (Spatie) si aparecen editores u otros perfiles.
- Alta del sitio en Google Search Console con `https://herramientasya.online/sitemap.xml`.
- Configurar cron de backups y snapshot EBS en EC2.
- Rotar `DB_PASSWORD` de producción (quedó expuesta en chat) y contraseña del admin.

## Estado de validación de referencia

Última validación local: `91 passed` / `675 assertions` en PHPUnit, `68 passed` en `npm test` (calculadoras, imágenes, QR, PDF, productividad, desarrollo, finanzas y estudiantes), Pint OK, Composer válido, enlaces internos sin errores, assets y Livewire JS `200`, sitemap XML válido, sin secretos en archivos versionados.
