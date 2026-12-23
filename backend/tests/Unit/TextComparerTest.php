<?php

namespace Tests\Unit;

use App\Support\TextComparer;
use PHPUnit\Framework\TestCase;

class TextComparerTest extends TestCase
{
    public function test_detects_added_removed_and_equal_lines(): void
    {
        $result = TextComparer::diff(
            ['Hola', 'Precio: 100', 'Final'],
            ['Hola', 'Precio: 120', 'Final', 'Nueva'],
        );

        $this->assertSame(2, $result['equal']);
        $this->assertSame(1, $result['removed']);
        $this->assertSame(2, $result['added']);

        $rows = collect($result['rows']);
        $this->assertTrue($rows->contains(fn (array $row): bool => $row['type'] === 'equal' && $row['text'] === 'Hola'));
        $this->assertTrue($rows->contains(fn (array $row): bool => $row['type'] === 'removed' && $row['text'] === 'Precio: 100'));
        $this->assertTrue($rows->contains(fn (array $row): bool => $row['type'] === 'added' && $row['text'] === 'Precio: 120'));
        $this->assertTrue($rows->contains(fn (array $row): bool => $row['type'] === 'added' && $row['text'] === 'Nueva'));
    }

    public function test_identical_texts_have_no_differences(): void
    {
        $result = TextComparer::diff(['uno', 'dos'], ['uno', 'dos']);

        $this->assertSame(2, $result['equal']);
        $this->assertSame(0, $result['added']);
        $this->assertSame(0, $result['removed']);
    }

    public function test_inline_diff_marks_exact_added_and_removed_words_spaces_and_characters(): void
    {
        $added = TextComparer::inlineDiff('Hola mundo', 'Hola  mundo extra');

        $this->assertSame([['type' => 'equal', 'text' => 'Hola mundo']], $added['removed']);
        $this->assertSame([
            ['type' => 'equal', 'text' => 'Hola '],
            ['type' => 'added', 'text' => ' '],
            ['type' => 'equal', 'text' => 'mundo'],
            ['type' => 'added', 'text' => ' extra'],
        ], $added['added']);

        $removed = TextComparer::inlineDiff('Hola  mundo', 'Hola mundo');

        $this->assertSame([
            ['type' => 'equal', 'text' => 'Hola '],
            ['type' => 'removed', 'text' => ' '],
            ['type' => 'equal', 'text' => 'mundo'],
        ], $removed['removed']);
        $this->assertSame([['type' => 'equal', 'text' => 'Hola mundo']], $removed['added']);

        $number = TextComparer::inlineDiff('Precio: 100 €', 'Precio: 120 €');

        $this->assertSame([
            ['type' => 'equal', 'text' => 'Precio: 1'],
            ['type' => 'removed', 'text' => '0'],
            ['type' => 'equal', 'text' => '0 €'],
        ], $number['removed']);
        $this->assertSame([
            ['type' => 'equal', 'text' => 'Precio: 1'],
            ['type' => 'added', 'text' => '2'],
            ['type' => 'equal', 'text' => '0 €'],
        ], $number['added']);
    }

    public function test_inline_diff_keeps_whole_changed_word_when_words_are_unrelated(): void
    {
        $result = TextComparer::inlineDiff('versión original.', 'versión actualizada.');

        $this->assertSame([
            ['type' => 'equal', 'text' => 'versión '],
            ['type' => 'removed', 'text' => 'original'],
            ['type' => 'equal', 'text' => '.'],
        ], $result['removed']);
        $this->assertSame([
            ['type' => 'equal', 'text' => 'versión '],
            ['type' => 'added', 'text' => 'actualizada'],
            ['type' => 'equal', 'text' => '.'],
        ], $result['added']);
    }

    public function test_line_diff_attaches_inline_segments_to_modified_lines(): void
    {
        $result = TextComparer::diff(['Hola mundo'], ['Hola mundo!']);
        $rows = $result['rows'];

        $this->assertSame('removed', $rows[0]['type']);
        $this->assertSame([['type' => 'equal', 'text' => 'Hola mundo']], $rows[0]['segments']);
        $this->assertSame('added', $rows[1]['type']);
        $this->assertSame([
            ['type' => 'equal', 'text' => 'Hola mundo'],
            ['type' => 'added', 'text' => '!'],
        ], $rows[1]['segments']);
    }

    public function test_splits_lines_with_different_line_endings(): void
    {
        $this->assertSame(['a', 'b', 'c'], TextComparer::toLines("a\r\nb\rc"));
        $this->assertSame([], TextComparer::toLines(''));
    }
}
