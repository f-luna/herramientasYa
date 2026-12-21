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

    public function test_splits_lines_with_different_line_endings(): void
    {
        $this->assertSame(['a', 'b', 'c'], TextComparer::toLines("a\r\nb\rc"));
        $this->assertSame([], TextComparer::toLines(''));
    }
}
