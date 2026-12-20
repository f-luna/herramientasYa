<?php

use App\Livewire\Tools\BasicCalculator;
use App\Livewire\Tools\InterestCalculator;
use App\Livewire\Tools\JsonFormatter;
use App\Livewire\Tools\PasswordGenerator;
use App\Livewire\Tools\PercentageCalculator;
use App\Livewire\Tools\ScientificCalculator;
use App\Livewire\Tools\SlugGenerator;
use App\Livewire\Tools\UnitConverter;
use App\Livewire\Tools\WordCounter;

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
    ],
];
