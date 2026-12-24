<?php

use App\Livewire\Tools\AddDaysToDate;
use App\Livewire\Tools\ApaCitationGenerator;
use App\Livewire\Tools\BasicCalculator;
use App\Livewire\Tools\CalendarGenerator;
use App\Livewire\Tools\ColorPicker;
use App\Livewire\Tools\CompoundInterestCalculator;
use App\Livewire\Tools\Countdown;
use App\Livewire\Tools\CssBorderGenerator;
use App\Livewire\Tools\CssGradientGenerator;
use App\Livewire\Tools\CssShadowGenerator;
use App\Livewire\Tools\CsvToJson;
use App\Livewire\Tools\DateCalculator;
use App\Livewire\Tools\ExtractPdfPages;
use App\Livewire\Tools\FaviconGenerator;
use App\Livewire\Tools\GradeCalculator;
use App\Livewire\Tools\HtmlGenerator;
use App\Livewire\Tools\HtmlValidator;
use App\Livewire\Tools\ImageCompressor;
use App\Livewire\Tools\ImageConverter;
use App\Livewire\Tools\ImageCropper;
use App\Livewire\Tools\ImageResizer;
use App\Livewire\Tools\ImagesToPdf;
use App\Livewire\Tools\InflationCalculator;
use App\Livewire\Tools\InstallmentCalculator;
use App\Livewire\Tools\InterestCalculator;
use App\Livewire\Tools\JsonDiffViewer;
use App\Livewire\Tools\JsonFormatter;
use App\Livewire\Tools\JsonToCsv;
use App\Livewire\Tools\LoanCalculator;
use App\Livewire\Tools\MergePdf;
use App\Livewire\Tools\NetSalaryCalculator;
use App\Livewire\Tools\PasswordGenerator;
use App\Livewire\Tools\PdfToImages;
use App\Livewire\Tools\PercentageCalculator;
use App\Livewire\Tools\PeriodicTable;
use App\Livewire\Tools\PomodoroTimer;
use App\Livewire\Tools\ProfitabilityCalculator;
use App\Livewire\Tools\QrGenerator;
use App\Livewire\Tools\ReadingTimeCalculator;
use App\Livewire\Tools\RegexTester;
use App\Livewire\Tools\RemovePdfPages;
use App\Livewire\Tools\RomanNumeralConverter;
use App\Livewire\Tools\RotatePdf;
use App\Livewire\Tools\RuleOfThreeCalculator;
use App\Livewire\Tools\SavingsCalculator;
use App\Livewire\Tools\ScientificCalculator;
use App\Livewire\Tools\ScientificNotationCalculator;
use App\Livewire\Tools\SlugGenerator;
use App\Livewire\Tools\SplitPdf;
use App\Livewire\Tools\SqlFormatter;
use App\Livewire\Tools\Stopwatch;
use App\Livewire\Tools\StudyFlashcards;
use App\Livewire\Tools\SubtractDaysFromDate;
use App\Livewire\Tools\TextComparator;
use App\Livewire\Tools\Timer;
use App\Livewire\Tools\TimestampTester;
use App\Livewire\Tools\TipCalculator;
use App\Livewire\Tools\UnitConverter;
use App\Livewire\Tools\UuidGenerator;
use App\Livewire\Tools\WeightedAverageCalculator;
use App\Livewire\Tools\WordCounter;
use App\Livewire\Tools\WorkHoursCalculator;

return [
    'admin' => [
        'name' => env('ADMIN_NAME', 'Administrador'),
        'email' => env('ADMIN_EMAIL'),
        'password' => env('ADMIN_PASSWORD'),
    ],

    'tools' => [
        'percentage-calculator' => [
            'label' => 'Calculadora de porcentajes',
            'component' => PercentageCalculator::class,
        ],
        'unit-converter' => [
            'label' => 'Conversor de unidades',
            'component' => UnitConverter::class,
        ],
        'word-counter' => [
            'label' => 'Contador de palabras y caracteres',
            'component' => WordCounter::class,
        ],
        'password-generator' => [
            'label' => 'Generador de contraseñas seguras',
            'component' => PasswordGenerator::class,
        ],
        'slug-generator' => [
            'label' => 'Generador de slugs para URLs',
            'component' => SlugGenerator::class,
        ],
        'json-formatter' => [
            'label' => 'Formateador JSON',
            'component' => JsonFormatter::class,
        ],
        'basic-calculator' => [
            'label' => 'Calculadora',
            'component' => BasicCalculator::class,
        ],
        'scientific-calculator' => [
            'label' => 'Calculadora científica',
            'component' => ScientificCalculator::class,
        ],
        'interest-calculator' => [
            'label' => 'Calculadora de interés',
            'component' => InterestCalculator::class,
        ],
        'image-compressor' => [
            'label' => 'Compresor de imágenes',
            'component' => ImageCompressor::class,
        ],
        'image-resizer' => [
            'label' => 'Redimensionador de imágenes',
            'component' => ImageResizer::class,
        ],
        'image-converter' => [
            'label' => 'Convertidor de imágenes',
            'component' => ImageConverter::class,
        ],
        'image-cropper' => [
            'label' => 'Recortador de imágenes',
            'component' => ImageCropper::class,
        ],
        'favicon-generator' => [
            'label' => 'Generador de favicon',
            'component' => FaviconGenerator::class,
        ],
        'text-comparator' => [
            'label' => 'Comparador de textos',
            'component' => TextComparator::class,
        ],
        'html-validator' => [
            'label' => 'Validador HTML',
            'component' => HtmlValidator::class,
        ],
        'rule-of-three' => [
            'label' => 'Regla de tres',
            'component' => RuleOfThreeCalculator::class,
        ],
        'qr-generator' => [
            'label' => 'Generador de códigos QR',
            'component' => QrGenerator::class,
        ],
        'merge-pdf' => [
            'label' => 'Unir PDF',
            'component' => MergePdf::class,
        ],
        'split-pdf' => [
            'label' => 'Dividir PDF',
            'component' => SplitPdf::class,
        ],
        'pdf-to-images' => [
            'label' => 'PDF a imágenes',
            'component' => PdfToImages::class,
        ],
        'images-to-pdf' => [
            'label' => 'Imágenes a PDF',
            'component' => ImagesToPdf::class,
        ],
        'rotate-pdf' => [
            'label' => 'Rotar PDF',
            'component' => RotatePdf::class,
        ],
        'remove-pdf-pages' => [
            'label' => 'Eliminar páginas PDF',
            'component' => RemovePdfPages::class,
        ],
        'extract-pdf-pages' => [
            'label' => 'Extraer páginas PDF',
            'component' => ExtractPdfPages::class,
        ],
        'stopwatch' => [
            'label' => 'Cronómetro',
            'component' => Stopwatch::class,
        ],
        'timer' => [
            'label' => 'Temporizador',
            'component' => Timer::class,
        ],
        'pomodoro-timer' => [
            'label' => 'Temporizador Pomodoro',
            'component' => PomodoroTimer::class,
        ],
        'date-calculator' => [
            'label' => 'Calculadora de fechas',
            'component' => DateCalculator::class,
        ],
        'add-days-to-date' => [
            'label' => 'Sumar días a una fecha',
            'component' => AddDaysToDate::class,
        ],
        'subtract-days-from-date' => [
            'label' => 'Restar días a una fecha',
            'component' => SubtractDaysFromDate::class,
        ],
        'calendar-generator' => [
            'label' => 'Generador de calendarios',
            'component' => CalendarGenerator::class,
        ],
        'countdown' => [
            'label' => 'Contador regresivo',
            'component' => Countdown::class,
        ],
        'work-hours-calculator' => [
            'label' => 'Calculadora de horas trabajadas',
            'component' => WorkHoursCalculator::class,
        ],
        'regex-tester' => [
            'label' => 'Probador de expresiones Regex',
            'component' => RegexTester::class,
        ],
        'sql-formatter' => [
            'label' => 'Formateador SQL',
            'component' => SqlFormatter::class,
        ],
        'uuid-generator' => [
            'label' => 'Generador de UUID',
            'component' => UuidGenerator::class,
        ],
        'color-picker' => [
            'label' => 'Selector de colores',
            'component' => ColorPicker::class,
        ],
        'css-gradient-generator' => [
            'label' => 'Generador de gradientes CSS',
            'component' => CssGradientGenerator::class,
        ],
        'css-shadow-generator' => [
            'label' => 'Generador de sombras CSS',
            'component' => CssShadowGenerator::class,
        ],
        'css-border-generator' => [
            'label' => 'Generador de bordes CSS',
            'component' => CssBorderGenerator::class,
        ],
        'json-to-csv' => [
            'label' => 'Conversor JSON a CSV',
            'component' => JsonToCsv::class,
        ],
        'csv-to-json' => [
            'label' => 'Conversor CSV a JSON',
            'component' => CsvToJson::class,
        ],
        'timestamp-tester' => [
            'label' => 'Probador de timestamps',
            'component' => TimestampTester::class,
        ],
        'html-generator' => [
            'label' => 'Generador de código HTML',
            'component' => HtmlGenerator::class,
        ],
        'json-diff-viewer' => [
            'label' => 'Visor de diferencias JSON',
            'component' => JsonDiffViewer::class,
        ],
        'loan-calculator' => [
            'label' => 'Calculadora de préstamos',
            'component' => LoanCalculator::class,
        ],
        'compound-interest-calculator' => [
            'label' => 'Calculadora de interés compuesto',
            'component' => CompoundInterestCalculator::class,
        ],
        'net-salary-calculator' => [
            'label' => 'Calculadora de salario neto',
            'component' => NetSalaryCalculator::class,
        ],
        'installment-calculator' => [
            'label' => 'Calculadora de cuotas',
            'component' => InstallmentCalculator::class,
        ],
        'profitability-calculator' => [
            'label' => 'Calculadora de rentabilidad',
            'component' => ProfitabilityCalculator::class,
        ],
        'savings-calculator' => [
            'label' => 'Calculadora de ahorro',
            'component' => SavingsCalculator::class,
        ],
        'tip-calculator' => [
            'label' => 'Calculadora de propinas',
            'component' => TipCalculator::class,
        ],
        'inflation-calculator' => [
            'label' => 'Calculadora de inflación',
            'component' => InflationCalculator::class,
        ],
        'grade-calculator' => [
            'label' => 'Calculadora de notas',
            'component' => GradeCalculator::class,
        ],
        'weighted-average-calculator' => [
            'label' => 'Calculadora de promedio ponderado',
            'component' => WeightedAverageCalculator::class,
        ],
        'study-flashcards' => [
            'label' => 'Generador de fichas de estudio',
            'component' => StudyFlashcards::class,
        ],
        'reading-time-calculator' => [
            'label' => 'Calculadora de tiempo de lectura',
            'component' => ReadingTimeCalculator::class,
        ],
        'apa-citation-generator' => [
            'label' => 'Generador de citas bibliográficas APA',
            'component' => ApaCitationGenerator::class,
        ],
        'periodic-table' => [
            'label' => 'Tabla periódica',
            'component' => PeriodicTable::class,
        ],
        'roman-numeral-converter' => [
            'label' => 'Conversor de números romanos',
            'component' => RomanNumeralConverter::class,
        ],
        'scientific-notation-calculator' => [
            'label' => 'Calculadora de notación científica',
            'component' => ScientificNotationCalculator::class,
        ],
    ],
];
