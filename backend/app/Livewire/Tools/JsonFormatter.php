<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use JsonException;
use Livewire\Component;

class JsonFormatter extends Component
{
    public string $input = '';

    public string $output = '';

    public string $indent = '2';

    public ?string $error = null;

    public function format(): void
    {
        $this->process(pretty: true);
    }

    public function minify(): void
    {
        $this->process(pretty: false);
    }

    public function loadExample(): void
    {
        $this->input = $this->exampleJson();
        $this->indent = '2';
        $this->process(pretty: true);
    }

    public function clear(): void
    {
        $this->reset('input', 'output', 'error');
        $this->resetValidation();
    }

    public function updatedIndent(): void
    {
        if (trim($this->input) !== '') {
            $this->process(pretty: true);
        }
    }

    public function render(): View
    {
        return view('livewire.tools.json-formatter', [
            'lines' => $this->output === '' ? 0 : substr_count($this->output, "\n") + 1,
            'characters' => mb_strlen($this->output),
        ]);
    }

    private function process(bool $pretty): void
    {
        $this->error = null;

        if (trim($this->input) === '') {
            $this->output = '';
            $this->error = 'Pega un JSON para comenzar.';

            return;
        }

        if (mb_strlen($this->input) > 100000) {
            $this->output = '';
            $this->error = 'El JSON es demasiado grande. El máximo es de 100.000 caracteres.';

            return;
        }

        try {
            $decoded = json_decode($this->input, false, 512, JSON_THROW_ON_ERROR | JSON_BIGINT_AS_STRING);

            $flags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR;

            if ($pretty) {
                $flags |= JSON_PRETTY_PRINT;
            }

            $encoded = json_encode($decoded, $flags);

            $this->output = $pretty ? $this->applyIndent($encoded) : $encoded;
        } catch (JsonException) {
            $this->output = '';
            $this->error = 'JSON inválido. Revisa comas, comillas, llaves y corchetes.';
        }
    }

    private function applyIndent(string $json): string
    {
        $unit = match ($this->indent) {
            '4' => '    ',
            'tab' => "\t",
            default => '  ',
        };

        if ($unit === '    ') {
            return $json;
        }

        return preg_replace_callback(
            '/^( +)/m',
            fn (array $matches): string => str_repeat($unit, intdiv(strlen($matches[1]), 4)),
            $json,
        ) ?? $json;
    }

    private function exampleJson(): string
    {
        return <<<'JSON'
{
  "herramienta": "Formateador JSON",
  "gratis": true,
  "categorias": ["desarrollo", "utilidades"],
  "version": 1,
  "detalles": {
    "rapido": true,
    "sinRegistro": true,
    "descripcion": "Formatea y valida JSON al instante"
  }
}
JSON;
    }
}
