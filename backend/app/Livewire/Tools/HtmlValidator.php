<?php

namespace App\Livewire\Tools;

use App\Support\HtmlInspector;
use Illuminate\Contracts\View\View;
use Livewire\Component;

class HtmlValidator extends Component
{
    public string $html = '';

    public ?array $issues = null;

    public int $tagCount = 0;

    public ?string $error = null;

    public function validateHtml(): void
    {
        $this->error = null;
        $this->issues = null;

        if (trim($this->html) === '') {
            $this->error = 'Pega tu código HTML para comenzar.';

            return;
        }

        if (mb_strlen($this->html) > 100000) {
            $this->error = 'El HTML es demasiado grande. El máximo es de 100.000 caracteres.';

            return;
        }

        $result = HtmlInspector::validate($this->html);
        $this->issues = $result['issues'];
        $this->tagCount = $result['tags'];
    }

    public function loadExample(): void
    {
        $this->html = <<<'HTML'
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi página</title>
</head>
<body>
    <main>
        <h1>Hola mundo</h1>
        <img src="logo.png" alt="Logotipo">
        <p>Página de ejemplo.</p>
    </main>
</body>
</html>
HTML;
        $this->validateHtml();
    }

    public function clear(): void
    {
        $this->reset('html', 'issues', 'tagCount', 'error');
    }

    public function render(): View
    {
        return view('livewire.tools.html-validator');
    }
}
