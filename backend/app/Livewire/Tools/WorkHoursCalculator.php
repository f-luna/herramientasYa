<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class WorkHoursCalculator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.work-hours-calculator');
    }
}
