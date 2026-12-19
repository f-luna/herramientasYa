<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class ScientificCalculator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.scientific-calculator');
    }
}
