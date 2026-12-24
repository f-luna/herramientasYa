<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class LoanCalculator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.loan-calculator');
    }
}
