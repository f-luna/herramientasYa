<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class InterestCalculator extends Component
{
    public string $mode = 'compound';

    public string $principal = '';

    public string $rate = '';

    public string $time = '';

    public string $timeUnit = 'years';

    public string $frequency = '12';

    public function setMode(string $mode): void
    {
        if (in_array($mode, ['simple', 'compound'], true)) {
            $this->mode = $mode;
            $this->resetValidation();
        }
    }

    public function render(): View
    {
        return view('livewire.tools.interest-calculator', [
            'result' => $this->calculate(),
        ]);
    }

    /**
     * @return array{value: string|null, label: string, interest: string|null, description: string, formula: string|null, error: string|null}
     */
    private function calculate(): array
    {
        $principal = $this->parseNumber($this->principal);
        $ratePercent = $this->parseNumber($this->rate);
        $time = $this->parseNumber($this->time);

        if ($this->hasInvalidNumber($this->principal, $principal)
            || $this->hasInvalidNumber($this->rate, $ratePercent)
            || $this->hasInvalidNumber($this->time, $time)) {
            return $this->error('Introduce números válidos.');
        }

        if ($principal === null || $ratePercent === null || $time === null) {
            return $this->emptyResult('Monto final');
        }

        if ($principal < 0) {
            return $this->error('El monto inicial no puede ser negativo.');
        }

        if ($ratePercent < 0) {
            return $this->error('La tasa de interés no puede ser negativa.');
        }

        if ($time < 0) {
            return $this->error('El plazo no puede ser negativo.');
        }

        $years = $this->timeUnit === 'months' ? $time / 12 : $time;
        $rate = $ratePercent / 100;
        $duration = $this->durationLabel($time);

        if ($this->mode === 'simple') {
            $interest = $principal * $rate * $years;
            $final = $principal + $interest;
            $formula = 'C × r × t = '.$this->format($principal).' × '.$this->format($rate, 4).' × '.$this->format($years, 4);

            return $this->result(
                final: $final,
                interest: $interest,
                description: 'Con un capital de '.$this->money($principal).' al '.$this->format($ratePercent).'% anual durante '.$duration.' generas '.$this->money($interest).' de interés simple.',
                formula: $formula,
            );
        }

        $frequency = in_array($this->frequency, ['1', '2', '4', '12', '365'], true)
            ? (int) $this->frequency
            : 12;

        $final = $principal * ((1 + ($rate / $frequency)) ** ($frequency * $years));

        if (! is_finite($final)) {
            return $this->error('Los valores son demasiado grandes para calcular.');
        }

        $interest = $final - $principal;
        $frequencyLabel = match ($frequency) {
            1 => 'anual',
            2 => 'semestral',
            4 => 'trimestral',
            12 => 'mensual',
            default => 'diaria',
        };
        $formula = 'C × (1 + r/n)^(n × t) = '.$this->format($principal).' × (1 + '.$this->format($rate, 4).'/'.$frequency.')^('.$frequency.' × '.$this->format($years, 4).')';

        return $this->result(
            final: $final,
            interest: $interest,
            description: 'Con un capital de '.$this->money($principal).' al '.$this->format($ratePercent).'% anual, con capitalización '.$frequencyLabel.' durante '.$duration.' generas '.$this->money($interest).' de interés compuesto.',
            formula: $formula,
        );
    }

    /**
     * @return array{value: string|null, label: string, interest: string|null, description: string, formula: string|null, error: string|null}
     */
    private function result(float $final, float $interest, string $description, string $formula): array
    {
        return [
            'value' => $this->money($final),
            'label' => 'Monto final',
            'interest' => $this->money($interest),
            'description' => $description,
            'formula' => $formula,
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

    private function durationLabel(float $time): string
    {
        $value = $this->format($time);
        $unit = $this->timeUnit === 'months' ? 'mes' : 'año';

        return $value.' '.($value === '1' ? $unit : $unit.'s');
    }

    /**
     * @return array{value: string|null, label: string, interest: string|null, description: string, formula: string|null, error: string|null}
     */
    private function emptyResult(string $label): array
    {
        return [
            'value' => null,
            'label' => $label,
            'interest' => null,
            'description' => 'Completa los campos para ver el resultado.',
            'formula' => null,
            'error' => null,
        ];
    }

    /**
     * @return array{value: string|null, label: string, interest: string|null, description: string, formula: string|null, error: string|null}
     */
    private function error(string $message): array
    {
        return [
            'value' => null,
            'label' => 'Monto final',
            'interest' => null,
            'description' => '',
            'formula' => null,
            'error' => $message,
        ];
    }

    private function money(float $number): string
    {
        return '$ '.number_format($number, 2, ',', '.');
    }

    private function format(float $number, int $decimals = 2): string
    {
        $formatted = number_format($number, $decimals, ',', '.');
        $formatted = rtrim(rtrim($formatted, '0'), ',');

        return $formatted === '-0' ? '0' : $formatted;
    }
}
