<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class InflationCalculator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.inflation-calculator');
    }
}
