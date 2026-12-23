<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class AddDaysToDate extends Component
{
    public function render(): View
    {
        return view('livewire.tools.add-days-to-date');
    }
}
