<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class SubtractDaysFromDate extends Component
{
    public function render(): View
    {
        return view('livewire.tools.subtract-days-from-date');
    }
}
