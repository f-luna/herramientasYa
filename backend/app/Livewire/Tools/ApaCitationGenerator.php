<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class ApaCitationGenerator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.apa-citation-generator');
    }
}
