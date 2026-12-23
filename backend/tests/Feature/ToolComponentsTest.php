<?php

namespace Tests\Feature;

use App\Livewire\Tools\AddDaysToDate;
use App\Livewire\Tools\BasicCalculator;
use App\Livewire\Tools\CalendarGenerator;
use App\Livewire\Tools\Countdown;
use App\Livewire\Tools\DateCalculator;
use App\Livewire\Tools\ExtractPdfPages;
use App\Livewire\Tools\FaviconGenerator;
use App\Livewire\Tools\HtmlValidator;
use App\Livewire\Tools\ImageCompressor;
use App\Livewire\Tools\ImageConverter;
use App\Livewire\Tools\ImageCropper;
use App\Livewire\Tools\ImageResizer;
use App\Livewire\Tools\ImagesToPdf;
use App\Livewire\Tools\InterestCalculator;
use App\Livewire\Tools\JsonFormatter;
use App\Livewire\Tools\MergePdf;
use App\Livewire\Tools\PasswordGenerator;
use App\Livewire\Tools\PdfToImages;
use App\Livewire\Tools\PercentageCalculator;
use App\Livewire\Tools\PomodoroTimer;
use App\Livewire\Tools\QrGenerator;
use App\Livewire\Tools\RemovePdfPages;
use App\Livewire\Tools\RotatePdf;
use App\Livewire\Tools\RuleOfThreeCalculator;
use App\Livewire\Tools\ScientificCalculator;
use App\Livewire\Tools\SlugGenerator;
use App\Livewire\Tools\SplitPdf;
use App\Livewire\Tools\Stopwatch;
use App\Livewire\Tools\SubtractDaysFromDate;
use App\Livewire\Tools\TextComparator;
use App\Livewire\Tools\Timer;
use App\Livewire\Tools\UnitConverter;
use App\Livewire\Tools\WordCounter;
use App\Livewire\Tools\WorkHoursCalculator;
use Livewire\Livewire;
use Tests\TestCase;

class ToolComponentsTest extends TestCase
{
    public function test_percentage_calculator_handles_all_modes(): void
    {
        Livewire::test(PercentageCalculator::class)
            ->set('mode', 'percent_of')
            ->set('percentage', '25')
            ->set('value', '200')
            ->assertSeeHtml('>50</p>')
            ->set('value', '2.000')
            ->assertSeeHtml('>500</p>')
            ->set('percentage', '25')
            ->set('value', '2.000.000')
            ->assertSeeHtml('>500.000</p>')
            ->set('mode', 'what_percent')
            ->set('part', '50')
            ->set('total', '200')
            ->assertSeeHtml('>25 %</p>')
            ->set('mode', 'change')
            ->set('value', '100')
            ->set('percentage', '20')
            ->set('direction', 'increase')
            ->assertSee('120')
            ->set('direction', 'decrease')
            ->assertSee('80');
    }

    public function test_percentage_calculator_rejects_division_by_zero(): void
    {
        Livewire::test(PercentageCalculator::class)
            ->set('mode', 'what_percent')
            ->set('part', '10')
            ->set('total', '0')
            ->assertSee('El total no puede ser cero.');
    }

    public function test_unit_converter_converts_linear_and_temperature_units(): void
    {
        Livewire::test(UnitConverter::class)
            ->set('from', 'cm')
            ->set('to', 'm')
            ->set('value', '250')
            ->assertSee('2,5')
            ->call('setCategory', 'temperature')
            ->assertSet('from', 'c')
            ->assertSet('to', 'f')
            ->set('value', '100')
            ->assertSee('212');

        Livewire::test(UnitConverter::class)
            ->set('from', 'm')
            ->set('to', 'km')
            ->set('value', '1.500')
            ->assertSee('1,5')
            ->call('swapUnits')
            ->assertSet('from', 'km')
            ->assertSet('to', 'm');
    }

    public function test_word_counter_counts_text_metrics(): void
    {
        Livewire::test(WordCounter::class)
            ->set('text', 'Hola mundo. Esto es una prueba.')
            ->assertSeeInOrder(['6', 'Palabras', '2', 'Oraciones'])
            ->call('clear')
            ->assertSet('text', '')
            ->call('loadExample')
            ->assertSet('text', fn (string $text): bool => $text !== '');
    }

    public function test_password_generator_creates_secure_passwords_with_selected_options(): void
    {
        $component = Livewire::test(PasswordGenerator::class)
            ->set('length', 24);

        $password = $component->get('password');

        $this->assertIsString($password);
        $this->assertSame(24, strlen($password));
        $this->assertMatchesRegularExpression('/[A-Z]/', $password);
        $this->assertMatchesRegularExpression('/[a-z]/', $password);
        $this->assertMatchesRegularExpression('/[0-9]/', $password);
        $this->assertMatchesRegularExpression('/[^A-Za-z0-9]/', $password);

        $component
            ->set('useUppercase', false)
            ->set('useNumbers', false)
            ->set('useSymbols', false)
            ->set('useLowercase', true)
            ->assertSet('password', fn (string $value): bool => strlen($value) === 24 && ctype_lower($value));

        $component
            ->set('useLowercase', false)
            ->assertHasErrors('settings')
            ->assertSet('password', '');
    }

    public function test_slug_generator_normalizes_text(): void
    {
        Livewire::test(SlugGenerator::class)
            ->set('text', '¡Hola Mundo! Acentos y Ñ')
            ->assertSee('hola-mundo-acentos-y-n')
            ->call('loadExample')
            ->assertSee('como-crear-un-slug-perfecto-para-seo-en-2026')
            ->call('clear')
            ->assertSee('tu-slug-aqui');
    }

    public function test_json_formatter_formats_minifies_and_preserves_unicode(): void
    {
        $input = '{"nombre":"HerramientasYa","activo":true,"saludo":"Hola 👋 ñandú","url":"https://example.com/a/b","etiquetas":["uno","dos"],"detalle":{"nivel":2}}';
        $minified = '{"nombre":"HerramientasYa","activo":true,"saludo":"Hola 👋 ñandú","url":"https://example.com/a/b","etiquetas":["uno","dos"],"detalle":{"nivel":2}}';

        $component = Livewire::test(JsonFormatter::class)
            ->set('input', $input)
            ->call('format')
            ->assertSet('error', null)
            ->assertSee('"nombre": "HerramientasYa"')
            ->assertSee('"saludo": "Hola 👋 ñandú"')
            ->assertSee('https://example.com/a/b')
            ->call('minify')
            ->assertSet('output', $minified);

        $formatted = $component->call('format')->get('output');

        $this->assertStringContainsString("\n  \"nombre\": \"HerramientasYa\",", $formatted);

        $component->set('indent', '4')->call('format');
        $this->assertStringContainsString("\n    \"nombre\": \"HerramientasYa\",", $component->get('output'));

        $component->set('indent', 'tab')->call('format');
        $this->assertStringContainsString("\n\t\"nombre\": \"HerramientasYa\",", $component->get('output'));
    }

    public function test_json_formatter_reports_invalid_empty_and_large_inputs(): void
    {
        Livewire::test(JsonFormatter::class)
            ->set('input', '{"invalido": }')
            ->call('format')
            ->assertSet('output', '')
            ->assertSee('JSON inválido');

        Livewire::test(JsonFormatter::class)
            ->set('input', '   ')
            ->call('format')
            ->assertSet('output', '')
            ->assertSee('Pega un JSON para comenzar.');

        Livewire::test(JsonFormatter::class)
            ->set('input', '"'.str_repeat('a', 100000).'"')
            ->call('format')
            ->assertSet('output', '')
            ->assertSee('demasiado grande');
    }

    public function test_json_formatter_loads_example_and_clears(): void
    {
        Livewire::test(JsonFormatter::class)
            ->call('loadExample')
            ->assertSet('output', fn (string $output): bool => str_contains($output, '"herramienta": "Formateador JSON"'))
            ->call('clear')
            ->assertSet('input', '')
            ->assertSet('output', '')
            ->assertSet('error', null);
    }

    public function test_interest_calculator_calculates_simple_and_compound_interest(): void
    {
        Livewire::test(InterestCalculator::class)
            ->set('mode', 'simple')
            ->set('principal', '1000')
            ->set('rate', '5')
            ->set('time', '2')
            ->assertSee('$ 1.100,00')
            ->assertSee('$ 100,00')
            ->set('principal', '2.000.000')
            ->set('rate', '5')
            ->set('time', '1')
            ->assertSee('$ 2.100.000,00')
            ->assertSee('$ 100.000,00')
            ->set('mode', 'compound')
            ->set('principal', '1000')
            ->set('rate', '12')
            ->set('time', '1')
            ->set('frequency', '12')
            ->assertSee('$ 1.126,83')
            ->assertSee('$ 126,83')
            ->set('time', '6')
            ->set('timeUnit', 'months')
            ->assertSee('$ 1.061,52');
    }

    public function test_interest_calculator_validates_inputs(): void
    {
        Livewire::test(InterestCalculator::class)
            ->set('principal', 'abc')
            ->set('rate', '5')
            ->set('time', '1')
            ->assertSee('Introduce números válidos.');

        Livewire::test(InterestCalculator::class)
            ->set('principal', '-100')
            ->set('rate', '5')
            ->set('time', '1')
            ->assertSee('El monto inicial no puede ser negativo.');

        Livewire::test(InterestCalculator::class)
            ->set('principal', '100')
            ->set('rate', '-5')
            ->set('time', '1')
            ->assertSee('La tasa de interés no puede ser negativa.');

        Livewire::test(InterestCalculator::class)
            ->set('principal', '100')
            ->set('rate', '5')
            ->set('time', '-1')
            ->assertSee('El plazo no puede ser negativo.');
    }

    public function test_image_tool_views_render(): void
    {
        Livewire::test(ImageCompressor::class)
            ->assertSee('Comprime imágenes')
            ->assertSee('imageCompressor()', false)
            ->assertSee('no se sube a ningún servidor');

        Livewire::test(ImageResizer::class)
            ->assertSee('Redimensiona imágenes')
            ->assertSee('imageResizer()', false)
            ->assertSee('Mantener proporción');

        Livewire::test(ImageConverter::class)
            ->assertSee('Convierte imágenes')
            ->assertSee('imageConverter()', false)
            ->assertSee('WebP');

        Livewire::test(ImageCropper::class)
            ->assertSee('Recorta imágenes')
            ->assertSee('imageCropper()', false)
            ->assertSee('Arrastra sobre la imagen');

        Livewire::test(FaviconGenerator::class)
            ->assertSee('Genera tu favicon')
            ->assertSee('faviconGenerator()', false)
            ->assertSee('favicon.ico', false);
    }

    public function test_text_comparator_highlights_differences_and_escapes_html(): void
    {
        Livewire::test(TextComparator::class)
            ->set('textA', "Hola\nPrecio: 100")
            ->set('textB', "Hola\nPrecio: 120\n<script>alert(1)</script>\nNueva")
            ->assertSee('añadidas')
            ->assertSee('eliminadas')
            ->assertSee('Precio: 1')
            ->assertSee('Nueva')
            ->assertSee('alert(1)')
            ->assertSee('bg-rose-400/35', false)
            ->assertSee('bg-emerald-400/35', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->call('swap')
            ->assertSet('textA', "Hola\nPrecio: 120\n<script>alert(1)</script>\nNueva")
            ->call('clear')
            ->assertSet('textA', '')
            ->assertSet('textB', '');
    }

    public function test_html_validator_reports_issues_and_accepts_valid_markup(): void
    {
        Livewire::test(HtmlValidator::class)
            ->set('html', '<div><img src="x.png"></div>')
            ->call('validateHtml')
            ->assertSee('error encontrado')
            ->assertSee('<img> necesita un atributo alt')
            ->assertSee('Línea 1')
            ->call('loadExample')
            ->assertSee('HTML válido')
            ->call('clear')
            ->assertSet('html', '')
            ->assertSet('issues', null);
    }

    public function test_rule_of_three_solves_direct_and_inverse_proportions(): void
    {
        Livewire::test(RuleOfThreeCalculator::class)
            ->set('mode', 'direct')
            ->set('a', '2')
            ->set('b', '6')
            ->set('c', '5')
            ->assertSee('15')
            ->assertSee('X = (B × C) ÷ A')
            ->set('mode', 'inverse')
            ->set('a', '4')
            ->set('b', '6')
            ->set('c', '8')
            ->assertSee('3')
            ->assertSee('X = (A × B) ÷ C');

        Livewire::test(RuleOfThreeCalculator::class)
            ->set('a', '0')
            ->set('b', '6')
            ->set('c', '5')
            ->assertSee('El primer valor no puede ser cero.');

        Livewire::test(RuleOfThreeCalculator::class)
            ->set('mode', 'inverse')
            ->set('a', '4')
            ->set('b', '6')
            ->set('c', '0')
            ->assertSee('El tercer valor no puede ser cero.');

        Livewire::test(RuleOfThreeCalculator::class)
            ->set('a', '-2')
            ->set('b', '6')
            ->set('c', '5')
            ->assertSee('Los valores no pueden ser negativos.');
    }

    public function test_qr_generator_view_renders(): void
    {
        Livewire::test(QrGenerator::class)
            ->assertSee('Genera un código QR')
            ->assertSee('qrGenerator()', false)
            ->assertSee('Descargar PNG')
            ->assertSee('no se envía a ningún servidor');
    }

    public function test_basic_and_scientific_calculator_views_render(): void
    {
        Livewire::test(BasicCalculator::class)
            ->assertSee('Calculadora básica')
            ->assertSee('basicCalculator()', false)
            ->assertSee('AC')
            ->assertSee('=');

        Livewire::test(ScientificCalculator::class)
            ->assertSee('Calculadora científica')
            ->assertSee('scientificCalculator()', false)
            ->assertSee('DEG')
            ->assertSee('sin')
            ->assertSee('log');
    }

    public function test_pdf_tool_views_render(): void
    {
        Livewire::test(MergePdf::class)
            ->assertSee('Une varios PDF')
            ->assertSee('mergePdf()', false)
            ->assertSee('no se suben a ningún servidor');

        Livewire::test(SplitPdf::class)
            ->assertSee('Divide un PDF')
            ->assertSee('splitPdf()', false)
            ->assertSee('Un archivo por página');

        Livewire::test(PdfToImages::class)
            ->assertSee('Convierte un PDF en imágenes')
            ->assertSee('pdfToImages()', false)
            ->assertSee('Descargar ZIP');

        Livewire::test(ImagesToPdf::class)
            ->assertSee('Crea un PDF con imágenes')
            ->assertSee('imagesToPdf()', false)
            ->assertSee('Ajustar a la imagen');

        Livewire::test(RotatePdf::class)
            ->assertSee('Rota las páginas de un PDF')
            ->assertSee('rotatePdf()', false)
            ->assertSee('90° a la derecha');

        Livewire::test(RemovePdfPages::class)
            ->assertSee('Elimina páginas de un PDF')
            ->assertSee('removePdfPages()', false)
            ->assertSee('Páginas a eliminar');

        Livewire::test(ExtractPdfPages::class)
            ->assertSee('Extrae páginas de un PDF')
            ->assertSee('extractPdfPages()', false)
            ->assertSee('Páginas a extraer');
    }

    public function test_productivity_tool_views_render(): void
    {
        Livewire::test(Stopwatch::class)
            ->assertSee('Cronómetro')
            ->assertSee('stopwatch()', false)
            ->assertSee('Vuelta');

        Livewire::test(Timer::class)
            ->assertSee('Crea cuentas regresivas')
            ->assertSee('timer()', false)
            ->assertSee('Preajustes');

        Livewire::test(PomodoroTimer::class)
            ->assertSee('Temporizador Pomodoro')
            ->assertSee('pomodoroTimer()', false)
            ->assertSee('Sesiones por ciclo');

        Livewire::test(DateCalculator::class)
            ->assertSee('Calculadora de fechas')
            ->assertSee('dateCalculator()', false)
            ->assertSee('Días entre fechas');

        Livewire::test(AddDaysToDate::class)
            ->assertSee('Suma días a una fecha')
            ->assertSee('addDaysToDate()', false)
            ->assertSee('Días a sumar');

        Livewire::test(SubtractDaysFromDate::class)
            ->assertSee('Resta días a una fecha')
            ->assertSee('subtractDaysFromDate()', false)
            ->assertSee('Días a restar');

        Livewire::test(CalendarGenerator::class)
            ->assertSee('Generador de calendarios')
            ->assertSee('calendarGenerator()', false)
            ->assertSee('Semana empieza en');

        Livewire::test(Countdown::class)
            ->assertSee('Contador regresivo')
            ->assertSee('countdown()', false)
            ->assertSee('Días')
            ->assertSee('Segundos');

        Livewire::test(WorkHoursCalculator::class)
            ->assertSee('Calculadora de horas trabajadas')
            ->assertSee('workHoursCalculator()', false)
            ->assertSee('Agregar jornada')
            ->assertSee('Total trabajado');
    }
}
