<?php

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
    ],
];
