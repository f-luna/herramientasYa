<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class QrGenerator extends Component
{
    public function render(): View
    {
        return view('livewire.tools.qr-generator');
    }
}
