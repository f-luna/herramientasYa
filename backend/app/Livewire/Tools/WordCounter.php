<?php

namespace App\Livewire\Tools;

use Illuminate\Contracts\View\View;
use Livewire\Component;

class WordCounter extends Component
{
    public string $text = '';

    public function loadExample(): void
    {
        $this->text = 'HerramientasYa reúne utilidades gratuitas para estudiantes, profesionales y desarrolladores. Escribe o pega tu texto aquí para analizarlo al instante.';
    }

    public function clear(): void
    {
        $this->text = '';
    }

    public function render(): View
    {
        return view('livewire.tools.word-counter', [
            'stats' => $this->calculate(),
        ]);
    }

    /**
     * @return array{characters: int, characters_without_spaces: int, words: int, sentences: int, paragraphs: int, reading_time: int}
     */
    private function calculate(): array
    {
        $trimmed = trim($this->text);

        if ($trimmed === '') {
            return [
                'characters' => 0,
                'characters_without_spaces' => 0,
                'words' => 0,
                'sentences' => 0,
                'paragraphs' => 0,
                'reading_time' => 0,
            ];
        }

        preg_match_all("/[\\p{L}\\p{N}]+(?:['’\\-][\\p{L}\\p{N}]+)*/u", $this->text, $matches);
        $words = count($matches[0] ?? []);

        $sentences = count(array_filter(
            preg_split('/[.!?]+/u', $trimmed) ?: [],
            fn (string $sentence): bool => trim($sentence) !== '',
        ));

        $paragraphs = count(array_filter(
            preg_split('/\R+/u', $trimmed) ?: [],
            fn (string $paragraph): bool => trim($paragraph) !== '',
        ));

        return [
            'characters' => mb_strlen($this->text),
            'characters_without_spaces' => mb_strlen(preg_replace('/\s+/u', '', $this->text) ?? ''),
            'words' => $words,
            'sentences' => $sentences,
            'paragraphs' => $paragraphs,
            'reading_time' => $words > 0 ? max(1, (int) ceil($words / 200)) : 0,
        ];
    }
}
