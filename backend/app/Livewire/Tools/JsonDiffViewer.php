<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class JsonDiffViewer extends Component
{
    public function render(): View
    {
        return view('livewire.tools.json-diff-viewer');
    }
}
