<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class UnitConverter extends Component
{
    public string $category = 'length';

    public string $value = '1';

    public string $from = 'm';

    public string $to = 'km';

    public function setCategory(string $category): void
    {
        if (! array_key_exists($category, $this->definitions())) {
            return;
        }

        $this->category = $category;
        $this->setDefaultUnits();
    }

    public function updatedCategory(): void
    {
        $this->setDefaultUnits();
    }

    public function swapUnits(): void
    {
        [$this->from, $this->to] = [$this->to, $this->from];
    }

    public function render(): View
    {
        return view('livewire.tools.unit-converter', [
            'categories' => collect($this->definitions())
                ->map(fn (array $category): string => $category['label'])
                ->all(),
            'units' => $this->definitions()[$this->category]['units'],
            'result' => $this->calculate(),
        ]);
    }

    /**
     * @return array<string, array{label: string, default_from: string, default_to: string, units: array<string, string>, factors: array<string, float>}>
     */
    private function definitions(): array
    {
        return [
            'length' => [
                'label' => 'Longitud',
                'default_from' => 'm',
                'default_to' => 'km',
                'units' => [
                    'mm' => 'Milímetros (mm)',
                    'cm' => 'Centímetros (cm)',
                    'm' => 'Metros (m)',
                    'km' => 'Kilómetros (km)',
                    'in' => 'Pulgadas (in)',
                    'ft' => 'Pies (ft)',
                    'mi' => 'Millas (mi)',
                ],
                'factors' => [
                    'mm' => 0.001,
                    'cm' => 0.01,
                    'm' => 1.0,
                    'km' => 1000.0,
                    'in' => 0.0254,
                    'ft' => 0.3048,
                    'mi' => 1609.344,
                ],
            ],
            'mass' => [
                'label' => 'Masa',
                'default_from' => 'kg',
                'default_to' => 'lb',
                'units' => [
                    'mg' => 'Miligramos (mg)',
                    'g' => 'Gramos (g)',
                    'kg' => 'Kilogramos (kg)',
                    't' => 'Toneladas (t)',
                    'oz' => 'Onzas (oz)',
                    'lb' => 'Libras (lb)',
                ],
                'factors' => [
                    'mg' => 0.000001,
                    'g' => 0.001,
                    'kg' => 1.0,
                    't' => 1000.0,
                    'oz' => 0.028349523125,
                    'lb' => 0.45359237,
                ],
            ],
            'temperature' => [
                'label' => 'Temperatura',
                'default_from' => 'c',
                'default_to' => 'f',
                'units' => [
                    'c' => 'Celsius (°C)',
                    'f' => 'Fahrenheit (°F)',
                    'k' => 'Kelvin (K)',
                ],
                'factors' => [],
            ],
            'volume' => [
                'label' => 'Volumen',
                'default_from' => 'l',
                'default_to' => 'ml',
                'units' => [
                    'ml' => 'Mililitros (ml)',
                    'l' => 'Litros (l)',
                    'm3' => 'Metros cúbicos (m³)',
                    'gal' => 'Galones EE. UU. (gal)',
                    'cup' => 'Tazas (cup)',
                ],
                'factors' => [
                    'ml' => 0.001,
                    'l' => 1.0,
                    'm3' => 1000.0,
                    'gal' => 3.785411784,
                    'cup' => 0.2365882365,
                ],
            ],
        ];
    }

    private function setDefaultUnits(): void
    {
        $category = $this->definitions()[$this->category];

        $this->from = $category['default_from'];
        $this->to = $category['default_to'];
        $this->resetValidation();
    }

    /**
     * @return array{value: string|null, description: string, error: string|null}
     */
    private function calculate(): array
    {
        $raw = str_replace([' ', ','], ['', '.'], trim($this->value));

        if ($raw === '') {
            return [
                'value' => null,
                'description' => 'Escribe un valor para convertirlo.',
                'error' => null,
            ];
        }

        if (! is_numeric($raw)) {
            return [
                'value' => null,
                'description' => '',
                'error' => 'Introduce un número válido.',
            ];
        }

        $value = (float) $raw;
        $result = $this->convert($value, $this->from, $this->to);

        if ($result === null) {
            return [
                'value' => null,
                'description' => '',
                'error' => 'No se pudo realizar la conversión.',
            ];
        }

        $units = $this->definitions()[$this->category]['units'];

        return [
            'value' => $this->format($result),
            'description' => $this->format($value).' '.($units[$this->from] ?? $this->from).' = '.$this->format($result).' '.($units[$this->to] ?? $this->to),
            'error' => null,
        ];
    }

    private function convert(float $value, string $from, string $to): ?float
    {
        $definition = $this->definitions()[$this->category];

        if ($this->category === 'temperature') {
            $celsius = match ($from) {
                'c' => $value,
                'f' => ($value - 32) * 5 / 9,
                'k' => $value - 273.15,
                default => null,
            };

            if ($celsius === null) {
                return null;
            }

            return match ($to) {
                'c' => $celsius,
                'f' => $celsius * 9 / 5 + 32,
                'k' => $celsius + 273.15,
                default => null,
            };
        }

        $fromFactor = $definition['factors'][$from] ?? null;
        $toFactor = $definition['factors'][$to] ?? null;

        if ($fromFactor === null || $toFactor === null) {
            return null;
        }

        return $value * $fromFactor / $toFactor;
    }

    private function format(float $number): string
    {
        $formatted = number_format($number, 6, ',', '.');
        $formatted = rtrim(rtrim($formatted, '0'), ',');

        return $formatted === '-0' ? '0' : $formatted;
    }
}
