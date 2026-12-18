<?php

namespace Tests\Feature;

use App\Livewire\Tools\PasswordGenerator;
use App\Livewire\Tools\PercentageCalculator;
use App\Livewire\Tools\SlugGenerator;
use App\Livewire\Tools\UnitConverter;
use App\Livewire\Tools\WordCounter;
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
}
