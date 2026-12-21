<?php

namespace App\Livewire\Tools;

use App\Support\TextComparer;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class TextComparator extends Component
{
    public const MAX_CHARS = 100000;

    public const MAX_LINES = 400;

    public string $textA = '';

    public string $textB = '';

    public function swap(): void
    {
        [$this->textA, $this->textB] = [$this->textB, $this->textA];
    }

    public function clear(): void
    {
        $this->reset('textA', 'textB');
    }

    public function loadExample(): void
    {
        $this->textA = "Hola mundo\nEsta es la versión original.\nPrecio: 100 €\nGracias por venir.";
        $this->textB = "Hola mundo\nEsta es la versión actualizada.\nPrecio: 120 €\nGracias por venir.\nNueva línea final.";
    }

    public function render(): View
    {
        $error = null;
        $diff = ['rows' => [], 'added' => 0, 'removed' => 0, 'equal' => 0];
        $hasContent = trim($this->textA) !== '' || trim($this->textB) !== '';

        if (mb_strlen($this->textA) > self::MAX_CHARS || mb_strlen($this->textB) > self::MAX_CHARS) {
            $error = 'Cada texto puede tener como máximo 100.000 caracteres.';
        } elseif ($hasContent) {
            $linesA = TextComparer::toLines($this->textA);
            $linesB = TextComparer::toLines($this->textB);

            if (count($linesA) > self::MAX_LINES || count($linesB) > self::MAX_LINES) {
                $error = 'Cada texto puede tener como máximo '.self::MAX_LINES.' líneas.';
            } else {
                $diff = TextComparer::diff($linesA, $linesB);
            }
        }

        return view('livewire.tools.text-comparator', [
            'error' => $error,
            'rows' => $diff['rows'],
            'added' => $diff['added'],
            'removed' => $diff['removed'],
            'equal' => $diff['equal'],
            'hasContent' => $hasContent,
        ]);
    }
}
