<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class CssGradientGenerator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.css-gradient-generator');
    }
}
