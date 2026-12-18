<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class PasswordGenerator extends Component
{
    public int $length = 16;

    public bool $useUppercase = true;

    public bool $useLowercase = true;

    public bool $useNumbers = true;

    public bool $useSymbols = true;

    public string $password = '';

    public function mount(): void
    {
        $this->generate();
    }

    public function updatedLength(): void
    {
        $this->length = max(8, min(64, $this->length));
        $this->generate();
    }

    public function updatedUseUppercase(): void
    {
        $this->generate();
    }

    public function updatedUseLowercase(): void
    {
        $this->generate();
    }

    public function updatedUseNumbers(): void
    {
        $this->generate();
    }

    public function updatedUseSymbols(): void
    {
        $this->generate();
    }

    public function generate(): void
    {
        $this->resetErrorBag('settings');
        $this->length = max(8, min(64, $this->length));

        $sets = array_values(array_filter([
            $this->useUppercase ? 'ABCDEFGHJKLMNPQRSTUVWXYZ' : null,
            $this->useLowercase ? 'abcdefghijkmnopqrstuvwxyz' : null,
            $this->useNumbers ? '23456789' : null,
            $this->useSymbols ? '!@#$%^&*()-_=+[]{}?' : null,
        ]));

        if ($sets === []) {
            $this->password = '';
            $this->addError('settings', 'Selecciona al menos un tipo de carácter.');

            return;
        }

        $pool = implode('', $sets);
        $characters = [];

        foreach ($sets as $set) {
            $characters[] = $set[random_int(0, strlen($set) - 1)];
        }

        while (count($characters) < $this->length) {
            $characters[] = $pool[random_int(0, strlen($pool) - 1)];
        }

        for ($i = count($characters) - 1; $i > 0; $i--) {
            $j = random_int(0, $i);
            [$characters[$i], $characters[$j]] = [$characters[$j], $characters[$i]];
        }

        $this->password = implode('', array_slice($characters, 0, $this->length));
    }

    public function render(): View
    {
        return view('livewire.tools.password-generator', [
            'strength' => $this->strength(),
        ]);
    }

    /**
     * @return array{label: string, score: int, entropy: int, bar_class: string}
     */
    private function strength(): array
    {
        $poolSize = 0;

        if ($this->useUppercase) {
            $poolSize += 24;
        }

        if ($this->useLowercase) {
            $poolSize += 25;
        }

        if ($this->useNumbers) {
            $poolSize += 8;
        }

        if ($this->useSymbols) {
            $poolSize += 21;
        }

        $entropy = $poolSize > 0 ? $this->length * log($poolSize, 2) : 0.0;

        if ($entropy >= 90) {
            return ['label' => 'Muy fuerte', 'score' => 4, 'entropy' => (int) round($entropy), 'bar_class' => 'bg-emerald-400'];
        }

        if ($entropy >= 65) {
            return ['label' => 'Fuerte', 'score' => 3, 'entropy' => (int) round($entropy), 'bar_class' => 'bg-lime-400'];
        }

        if ($entropy >= 45) {
            return ['label' => 'Aceptable', 'score' => 2, 'entropy' => (int) round($entropy), 'bar_class' => 'bg-amber-400'];
        }

        return ['label' => 'Débil', 'score' => $entropy > 0 ? 1 : 0, 'entropy' => (int) round($entropy), 'bar_class' => 'bg-rose-400'];
    }
}
