<?php

namespace App\Livewire\Tools;

use App\Support\NumberInput;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class RuleOfThreeCalculator extends Component
{
    public string $mode = 'direct';

    public string $a = '';

    public string $b = '';

    public string $c = '';

    public function setMode(string $mode): void
    {
        if (in_array($mode, ['direct', 'inverse'], true)) {
            $this->mode = $mode;
            $this->resetValidation();
        }
    }

    public function render(): View
    {
        return view('livewire.tools.rule-of-three-calculator', [
            'result' => $this->calculate(),
        ]);
    }

    /**
     * @return array{value: string|null, description: string, formula: string|null, error: string|null}
     */
    private function calculate(): array
    {
        $rawA = $this->a;
        $rawB = $this->b;
        $rawC = $this->c;
        $a = NumberInput::parse($rawA);
        $b = NumberInput::parse($rawB);
        $c = NumberInput::parse($rawC);

        if ($this->hasInvalidNumber($rawA, $a) || $this->hasInvalidNumber($rawB, $b) || $this->hasInvalidNumber($rawC, $c)) {
            return $this->error('Introduce números válidos.');
        }

        if ($a === null || $b === null || $c === null) {
            return $this->emptyResult();
        }

        if ($a < 0 || $b < 0 || $c < 0) {
            return $this->error('Los valores no pueden ser negativos.');
        }

        if ($this->mode === 'inverse') {
            if ($c === 0.0) {
                return $this->error('El tercer valor no puede ser cero.');
            }

            $result = ($a * $b) / $c;
            $formula = 'X = (A × B) ÷ C = ('.$this->format($a).' × '.$this->format($b).') ÷ '.$this->format($c).' = '.$this->format($result);
            $description = 'Al ser una magnitud inversamente proporcional, multiplicas A por B y divides entre C.';

            return [
                'value' => $this->format($result),
                'description' => $description,
                'formula' => $formula,
                'error' => null,
            ];
        }

        if ($a === 0.0) {
            return $this->error('El primer valor no puede ser cero.');
        }

        $result = ($b * $c) / $a;
        $formula = 'X = (B × C) ÷ A = ('.$this->format($b).' × '.$this->format($c).') ÷ '.$this->format($a).' = '.$this->format($result);
        $description = 'Si A corresponde a B, entonces C corresponde a X. Multiplicas B por C y divides entre A.';

        return [
            'value' => $this->format($result),
            'description' => $description,
            'formula' => $formula,
            'error' => null,
        ];
    }

    private function hasInvalidNumber(string $raw, ?float $parsed): bool
    {
        return trim($raw) !== '' && $parsed === null;
    }

    /**
     * @return array{value: string|null, description: string, formula: string|null, error: string|null}
     */
    private function emptyResult(): array
    {
        return [
            'value' => null,
            'description' => 'Completa los tres valores para ver el resultado.',
            'formula' => null,
            'error' => null,
        ];
    }

    /**
     * @return array{value: string|null, description: string, formula: string|null, error: string|null}
     */
    private function error(string $message): array
    {
        return [
            'value' => null,
            'description' => '',
            'formula' => null,
            'error' => $message,
        ];
    }

    private function format(float $number, int $decimals = 4): string
    {
        $formatted = number_format($number, $decimals, ',', '.');
        $formatted = rtrim(rtrim($formatted, '0'), ',');

        return $formatted === '-0' ? '0' : $formatted;
    }
}
