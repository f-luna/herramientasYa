<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class ScientificNotationCalculator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.scientific-notation-calculator');
    }
}
