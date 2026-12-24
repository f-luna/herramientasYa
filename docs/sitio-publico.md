# Sitio público

Front público de HerramientasYa construido con Blade, Livewire 4, Alpine.js (incluido por Livewire) y Tailwind CSS 4.

## Rutas

- `GET /`: inicio con hero, buscador, herramientas destacadas, categorías y recientes.
- `GET /herramientas`: catálogo con búsqueda `?q=` y paginación.
- `GET /categorias/{slug}`: catálogo filtrado por categoría activa.
- `GET /herramientas/{slug}`: detalle con herramienta funcional, descripción, instrucciones y relacionadas.
- `GET /contacto`: formulario Livewire de contacto.
- `GET /sitemap.xml`: sitemap XML de contenido publicado.
- `GET /robots.txt`: ruta dinámica con enlace al sitemap usando la URL de la app.
- `GET /admin`: panel Filament existente.

Borradores, herramientas sin `published_at`, categorías inactivas y componentes no registrados responden `404` con vista personalizada.

## Controladores

- `backend/app/Http/Controllers/Site/HomeController.php`
- `backend/app/Http/Controllers/Site/ToolController.php`
- `backend/app/Http/Controllers/Site/ContactController.php`
- `backend/app/Http/Controllers/Site/SitemapController.php`

## Herramientas Livewire

| Clave | Componente | Funcionalidad |
| --- | --- | --- |
| `percentage-calculator` | `App\Livewire\Tools\PercentageCalculator` | Porcentaje de un valor, qué porcentaje representa una parte y aumento/disminución |
| `unit-converter` | `App\Livewire\Tools\UnitConverter` | Longitud, masa, temperatura y volumen, con intercambio de unidades |
| `word-counter` | `App\Livewire\Tools\WordCounter` | Palabras, caracteres, sin espacios, oraciones, párrafos y tiempo de lectura |
| `password-generator` | `App\Livewire\Tools\PasswordGenerator` | Contraseñas aleatorias con longitud, conjuntos de caracteres y medidor de fuerza |
| `slug-generator` | `App\Livewire\Tools\SlugGenerator` | Slugs limpios para URLs con minúsculas, sin acentos y con guiones |
| `json-formatter` | `App\Livewire\Tools\JsonFormatter` | Formatea, valida y minifica JSON con sangría de 2/4 espacios o tabulador |
| `basic-calculator` | `App\Livewire\Tools\BasicCalculator` | Calculadora básica con operaciones, porcentaje, ± y teclado; cálculo instantáneo en navegador |
| `scientific-calculator` | `App\Livewire\Tools\ScientificCalculator` | Calculadora científica con trigonometría DEG/RAD, logaritmos, potencias, raíces y factoriales |
| `interest-calculator` | `App\Livewire\Tools\InterestCalculator` | Interés simple y compuesto con monto inicial, tasa anual, plazo y frecuencia de capitalización |
| `image-compressor` | `App\Livewire\Tools\ImageCompressor` | Comprime JPG, PNG y WebP en el navegador con calidad ajustable |
| `image-resizer` | `App\Livewire\Tools\ImageResizer` | Cambia ancho y alto en píxeles manteniendo la proporción |
| `image-converter` | `App\Livewire\Tools\ImageConverter` | Convierte entre JPG, PNG y WebP |
| `image-cropper` | `App\Livewire\Tools\ImageCropper` | Selecciona una zona arrastrando y descarga el recorte |
| `favicon-generator` | `App\Livewire\Tools\FaviconGenerator` | Genera favicon.ico e iconos PNG de 16 a 512 px |
| `text-comparator` | `App\Livewire\Tools\TextComparator` | Compara por líneas y resalta palabras, espacios y caracteres añadidos o eliminados dentro de cada línea |
| `html-validator` | `App\Livewire\Tools\HtmlValidator` | Valida HTML: etiquetas, cierres, ids duplicados, `img` sin `alt` |
| `rule-of-three` | `App\Livewire\Tools\RuleOfThreeCalculator` | Regla de tres directa e inversa con explicación y fórmula |
| `qr-generator` | `App\Livewire\Tools\QrGenerator` | Genera códigos QR PNG en el navegador desde texto o enlace |
| `merge-pdf` | `App\Livewire\Tools\MergePdf` | Une varios PDF en uno con orden configurable |
| `split-pdf` | `App\Livewire\Tools\SplitPdf` | Divide por página o en bloques y descarga ZIP |
| `pdf-to-images` | `App\Livewire\Tools\PdfToImages` | Convierte páginas PDF a JPG o PNG con DPI y rango configurables |
| `images-to-pdf` | `App\Livewire\Tools\ImagesToPdf` | Crea un PDF desde JPG, PNG o WebP con tamaño, orientación y margen |
| `rotate-pdf` | `App\Livewire\Tools\RotatePdf` | Rota todas las páginas o un rango 90°, 180° o 270° |
| `remove-pdf-pages` | `App\Livewire\Tools\RemovePdfPages` | Elimina páginas o rangos y conserva el resto |
| `extract-pdf-pages` | `App\Livewire\Tools\ExtractPdfPages` | Extrae páginas o rangos en un PDF nuevo respetando el orden |
| `stopwatch` | `App\Livewire\Tools\Stopwatch` | Cronómetro con centésimas, pausa, reanudación y vueltas |
| `timer` | `App\Livewire\Tools\Timer` | Temporizador con preajustes, horas/minutos/segundos y aviso al terminar |
| `pomodoro-timer` | `App\Livewire\Tools\PomodoroTimer` | Sesiones Pomodoro con descansos y ciclos configurables |
| `date-calculator` | `App\Livewire\Tools\DateCalculator` | Días entre dos fechas, con semanas y opción de incluir el día final |
| `add-days-to-date` | `App\Livewire\Tools\AddDaysToDate` | Suma días a una fecha y muestra la fecha futura |
| `subtract-days-from-date` | `App\Livewire\Tools\SubtractDaysFromDate` | Resta días a una fecha y muestra la fecha anterior |
| `calendar-generator` | `App\Livewire\Tools\CalendarGenerator` | Calendario mensual navegable con inicio de semana configurable |
| `countdown` | `App\Livewire\Tools\Countdown` | Cuenta regresiva para eventos en días, horas, minutos y segundos |
| `work-hours-calculator` | `App\Livewire\Tools\WorkHoursCalculator` | Suma jornadas laborales, descuenta descansos y detecta cruces de medianoche |
| `regex-tester` | `App\Livewire\Tools\RegexTester` | Prueba expresiones regulares con flags, coincidencias, posiciones y grupos |
| `sql-formatter` | `App\Livewire\Tools\SqlFormatter` | Formatea SQL con dialecto, sangría y estilo de palabras clave |
| `uuid-generator` | `App\Livewire\Tools\UuidGenerator` | Genera UUID v4 en lote con mayúsculas o sin guiones |
| `color-picker` | `App\Livewire\Tools\ColorPicker` | Convierte colores entre HEX, RGB y HSL con vista previa |
| `css-gradient-generator` | `App\Livewire\Tools\CssGradientGenerator` | Genera gradientes CSS lineales, radiales y cónicos |
| `css-shadow-generator` | `App\Livewire\Tools\CssShadowGenerator` | Genera `box-shadow` y `text-shadow` por capas |
| `css-border-generator` | `App\Livewire\Tools\CssBorderGenerator` | Genera `border-radius` y bordes CSS configurables |
| `json-to-csv` | `App\Livewire\Tools\JsonToCsv` | Convierte arrays JSON en CSV con escape y aplanado de objetos |
| `csv-to-json` | `App\Livewire\Tools\CsvToJson` | Convierte CSV en JSON con detección de delimitador y comillas |
| `timestamp-tester` | `App\Livewire\Tools\TimestampTester` | Convierte timestamps Unix, ISO 8601, UTC y hora local |
| `html-generator` | `App\Livewire\Tools\HtmlGenerator` | Genera fragmentos HTML con vista previa segura |
| `json-diff-viewer` | `App\Livewire\Tools\JsonDiffViewer` | Compara estructuras JSON por rutas y tipos de cambio |
| `loan-calculator` | `App\Livewire\Tools\LoanCalculator` | Cuota fija, intereses totales y tabla de amortización |
| `compound-interest-calculator` | `App\Livewire\Tools\CompoundInterestCalculator` | Interés compuesto con aportes mensuales, capitalización y proyección |
| `net-salary-calculator` | `App\Livewire\Tools\NetSalaryCalculator` | Salario neto genérico con deducciones configurables |
| `installment-calculator` | `App\Livewire\Tools\InstallmentCalculator` | Cuotas con pago inicial, interés opcional y calendario |
| `profitability-calculator` | `App\Livewire\Tools\ProfitabilityCalculator` | Ganancia, margen y ROI sobre costo o inversión |
| `savings-calculator` | `App\Livewire\Tools\SavingsCalculator` | Proyección de ahorro y aporte mensual para una meta |
| `tip-calculator` | `App\Livewire\Tools\TipCalculator` | Propina por porcentaje, total y división entre personas |
| `inflation-calculator` | `App\Livewire\Tools\InflationCalculator` | Costo futuro, poder adquisitivo e inflación acumulada |
| `grade-calculator` | `App\Livewire\Tools\GradeCalculator` | Nota necesaria para aprobar según nota actual y peso restante |
| `weighted-average-calculator` | `App\Livewire\Tools\WeightedAverageCalculator` | Promedio ponderado con notas y porcentajes normalizados |
| `study-flashcards` | `App\Livewire\Tools\StudyFlashcards` | Fichas de pregunta y respuesta con modo estudio y exportación |
| `reading-time-calculator` | `App\Livewire\Tools\ReadingTimeCalculator` | Tiempo de lectura, palabras, caracteres, oraciones y párrafos |
| `apa-citation-generator` | `App\Livewire\Tools\ApaCitationGenerator` | Citas APA 7 para libros, artículos y páginas web |
| `periodic-table` | `App\Livewire\Tools\PeriodicTable` | Tabla periódica interactiva de 118 elementos con búsqueda y filtros |
| `roman-numeral-converter` | `App\Livewire\Tools\RomanNumeralConverter` | Conversión estricta entre decimal y romano (1–3999) |
| `scientific-notation-calculator` | `App\Livewire\Tools\ScientificNotationCalculator` | Conversión entre decimal y notación científica |

Las vistas están en `backend/resources/views/livewire/tools/`.

Las herramientas PDF procesan todo en el navegador con `pdf-lib`, `pdf.js` y `JSZip` (`resources/js/pdf-tools.js` y `pdf-utils.js`). No suben archivos, no persisten datos y las librerías pesadas se cargan de forma diferida. Límites: 100 MB por PDF, 30 archivos al unir, 20 MB y hasta 30 imágenes al crear PDF.

Las calculadoras ejecutan la lógica en el navegador con Alpine y un parser matemático propio sin `eval` (`resources/js/calculator.js` y `calculator-ui.js`). Sus pruebas están en `backend/tests/js/calculator.test.mjs` y se ejecutan con `npm test`.

Las herramientas de productividad se ejecutan por completo en el navegador con Alpine (`resources/js/productivity-tools.js`) y lógica pura de fechas, calendarios, cuentas regresivas y jornadas en `resources/js/productivity-utils.js`. Los temporizadores calculan contra la hora real para evitar desfases, usan Web Audio para el aviso opcional y no persisten datos. Sus pruebas están en `backend/tests/js/productivity-utils.test.mjs`.

Las herramientas para desarrolladores usan Alpine (`resources/js/developer-tools.js`) y lógica pura en `resources/js/developer-utils.js`: regex, conversiones de color, CSS, JSON/CSV, timestamps, HTML y diff JSON. El formateador SQL carga `sql-formatter` de forma diferida; el resto no añade dependencias pesadas. Todo se procesa en navegador, sin persistencia, y se prueba en `backend/tests/js/developer-utils.test.mjs`.

Las calculadoras financieras usan Alpine (`resources/js/finance-tools.js`) y lógica pura en `resources/js/finance-utils.js`: préstamos con tabla de amortización, interés compuesto con aportes, salario neto genérico, cuotas, rentabilidad, ahorro, propinas e inflación. Aceptan números en formato español y se ejecutan en navegador sin persistencia. Sus pruebas están en `backend/tests/js/finance-utils.test.mjs`. La calculadora de salario neto es orientativa y no sustituye una nómina o asesoría fiscal.

Las herramientas para estudiantes usan Alpine (`resources/js/student-tools.js`) y lógica pura en `resources/js/student-utils.js`: nota necesaria para aprobar, promedio ponderado, fichas de estudio, tiempo de lectura, citas APA 7, tabla periódica de 118 elementos (`student-periodic-table-data.js`), números romanos y notación científica. Todo se procesa en navegador, sin persistencia, y se prueba en `backend/tests/js/student-utils.test.mjs`. Las citas APA y los cálculos educativos son orientativos y deben revisarse antes de entregar trabajos.

Las entradas de las herramientas no se guardan en base de datos. La contraseña se genera con `random_int` y no se persiste.

## Detalle de herramienta

- El componente se resuelve con `ToolRegistry` a partir de `tools.component_key`.
- Descripción e instrucciones se renderizan con `RichContentRenderer::make(...)->toHtml()`, que sanitiza el HTML antes de mostrarlo.
- Se muestran herramientas relacionadas de la misma categoría.
- SEO: título y descripción con fallback, canonical, Open Graph, JSON-LD `WebApplication` y `BreadcrumbList`.

## Búsqueda y visibilidad

`Tool::scopeVisible()` exige herramienta publicada, `published_at` y categoría activa.

`Tool::scopeSearch()` busca con `ILIKE`/`LIKE` insensible a mayúsculas en `name`, `short_description` y `search_keywords`. Las páginas con `q` llevan `noindex, follow`.

## Contacto

- Componente: `backend/app/Livewire/ContactForm.php`.
- Vista: `backend/resources/views/livewire/contact-form.blade.php`.
- Valida nombre, correo, asunto opcional y mensaje.
- Honeypot oculto `website`; si se completa, simula éxito sin guardar.
- Rate limit: 5 envíos por minuto por correo + IP.
- Guarda en `contact_messages`; el administrador lo ve en Filament.

## Diseño

- Paleta stone + ámbar/naranja; gradientes suaves, tarjetas redondeadas y sombras ligeras.
- Instrument Sans mediante Vite fonts.
- Layout responsive con menú móvil Alpine.
- Iconos SVG propios en `resources/views/components/ui/icon.blade.php`; se usa `<x-ui.icon>` para evitar conflicto con el componente `x-icon` de Blade Icons.
- Estilos y utilidades en `backend/resources/css/app.css`.

## Tests

- `backend/tests/Feature/PublicSiteTest.php`
- `backend/tests/Feature/ToolComponentsTest.php`
- `backend/tests/Feature/ContactFormTest.php`
- `backend/tests/Unit/TextComparerTest.php` (diff por líneas y resaltado inline de palabras, espacios y caracteres)
- `backend/tests/js/calculator.test.mjs` (motor de calculadoras)
- `backend/tests/js/productivity-utils.test.mjs` (cronómetro, fechas, calendarios, cuentas regresivas y jornadas)
- `backend/tests/js/developer-utils.test.mjs` (regex, SQL, UUID, color, CSS, JSON/CSV, timestamps, HTML y diff JSON)
- `backend/tests/js/finance-utils.test.mjs` (préstamos, cuotas, interés compuesto, salario neto, rentabilidad, ahorro, propinas e inflación)
- `backend/tests/js/student-utils.test.mjs` (notas, promedio, fichas, lectura, APA, tabla periódica, romanos y notación científica)
- `backend/tests/js/pdf-utils.test.mjs` (rangos, unión, división, extracción, eliminación y rotación PDF)

```bash
docker compose exec backend php artisan test
cd backend && npm test
```

## Assets

```bash
cd backend
npm run build
```

Los assets se generan en `backend/public/build/` y los sirve Nginx. En desarrollo:

```bash
cd backend
npm run dev
```
