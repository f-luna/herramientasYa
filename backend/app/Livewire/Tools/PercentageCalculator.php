<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class PercentageCalculator extends Component
{
    public string $mode = 'percent_of';

    public string $percentage = '';

    public string $value = '';

    public string $part = '';

    public string $total = '';

    public string $direction = 'increase';

    public function setMode(string $mode): void
    {
        if (in_array($mode, ['percent_of', 'what_percent', 'change'], true)) {
            $this->mode = $mode;
            $this->resetValidation();
        }
    }

    public function render(): View
    {
        return view('livewire.tools.percentage-calculator', [
            'result' => $this->calculate(),
        ]);
    }

    /**
     * @return array{value: string|null, label: string, description: string, formula: string|null, error: string|null}
     */
    private function calculate(): array
    {
        return match ($this->mode) {
            'what_percent' => $this->whatPercent(),
            'change' => $this->percentageChange(),
            default => $this->percentOf(),
        };
    }

    /**
     * @return array{value: string|null, label: string, description: string, formula: string|null, error: string|null}
     */
    private function percentOf(): array
    {
        $percentage = $this->parseNumber($this->percentage);
        $value = $this->parseNumber($this->value);

        if ($this->hasInvalidNumber($this->percentage, $percentage) || $this->hasInvalidNumber($this->value, $value)) {
            return $this->error('Introduce números válidos.');
        }

        if ($percentage === null || $value === null) {
            return $this->emptyResult('Resultado');
        }

        $result = $value * $percentage / 100;

        return [
            'value' => $this->format($result),
            'label' => 'Resultado',
            'description' => $this->format($percentage).'% de '.$this->format($value).' es '.$this->format($result).'.',
            'formula' => '('.$this->format($percentage).' ÷ 100) × '.$this->format($value),
            'error' => null,
        ];
    }

    /**
     * @return array{value: string|null, label: string, description: string, formula: string|null, error: string|null}
     */
    private function whatPercent(): array
    {
        $part = $this->parseNumber($this->part);
        $total = $this->parseNumber($this->total);

        if ($this->hasInvalidNumber($this->part, $part) || $this->hasInvalidNumber($this->total, $total)) {
            return $this->error('Introduce números válidos.');
        }

        if ($part === null || $total === null) {
            return $this->emptyResult('Porcentaje');
        }

        if ($total === 0.0) {
            return $this->error('El total no puede ser cero.');
        }

        $result = ($part / $total) * 100;

        return [
            'value' => $this->format($result).' %',
            'label' => 'Porcentaje',
            'description' => $this->format($part).' representa el '.$this->format($result).'% de '.$this->format($total).'.',
            'formula' => '('.$this->format($part).' ÷ '.$this->format($total).') × 100',
            'error' => null,
        ];
    }

    /**
     * @return array{value: string|null, label: string, description: string, formula: string|null, error: string|null}
     */
    private function percentageChange(): array
    {
        $value = $this->parseNumber($this->value);
        $percentage = $this->parseNumber($this->percentage);

        if ($this->hasInvalidNumber($this->value, $value) || $this->hasInvalidNumber($this->percentage, $percentage)) {
            return $this->error('Introduce números válidos.');
        }

        if ($value === null || $percentage === null) {
            return $this->emptyResult('Resultado final');
        }

        $isIncrease = $this->direction === 'increase';
        $factor = $isIncrease ? 1 + ($percentage / 100) : 1 - ($percentage / 100);
        $result = $value * $factor;
        $verb = $isIncrease ? 'aumentas' : 'disminuyes';

        return [
            'value' => $this->format($result),
            'label' => 'Resultado final',
            'description' => 'Si '.$verb.' '.$this->format($value).' en '.$this->format($percentage).'%, obtienes '.$this->format($result).'.',
            'formula' => $this->format($value).' × '.$this->format($factor),
            'error' => null,
        ];
    }

    private function parseNumber(string $raw): ?float
    {
        $normalized = str_replace([' ', ','], ['', '.'], trim($raw));

        if ($normalized === '' || ! is_numeric($normalized)) {
            return null;
        }

        return (float) $normalized;
    }

    private function hasInvalidNumber(string $raw, ?float $parsed): bool
    {
        return trim($raw) !== '' && $parsed === null;
    }

    /**
     * @return array{value: string|null, label: string, description: string, formula: string|null, error: string|null}
     */
    private function emptyResult(string $label): array
    {
        return [
            'value' => null,
            'label' => $label,
            'description' => 'Completa los campos para ver el resultado.',
            'formula' => null,
            'error' => null,
        ];
    }

    /**
     * @return array{value: string|null, label: string, description: string, formula: string|null, error: string|null}
     */
    private function error(string $message): array
    {
        return [
            'value' => null,
            'label' => 'Resultado',
            'description' => '',
            'formula' => null,
            'error' => $message,
        ];
    }

    private function format(float $number, int $decimals = 2): string
    {
        $formatted = number_format($number, $decimals, ',', '.');
        $formatted = rtrim(rtrim($formatted, '0'), ',');

        return $formatted === '-0' ? '0' : $formatted;
    }
}
