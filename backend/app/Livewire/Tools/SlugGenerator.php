<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Component;

class SlugGenerator extends Component
{
    public string $text = '';

    public function loadExample(): void
    {
        $this->text = 'Cómo crear un slug perfecto para SEO en 2026';
    }

    public function clear(): void
    {
        $this->text = '';
    }

    public function render(): View
    {
        $slug = Str::slug($this->text);

        return view('livewire.tools.slug-generator', [
            'slug' => $slug,
            'segments' => $slug === '' ? 0 : count(explode('-', $slug)),
        ]);
    }
}
