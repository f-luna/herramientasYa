<?php

namespace Tests\Unit;

use App\Support\NumberInput;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

class NumberInputTest extends TestCase
{
    #[DataProvider('validInputs')]
    public function test_parses_numbers_with_thousands_and_decimal_separators(string $input, float $expected): void
    {
        $this->assertSame($expected, NumberInput::parse($input));
    }

    /**
     * @return array<string, array{string, float}>
     */
    public static function validInputs(): array
    {
        return [
            'plain integer' => ['2000000', 2000000.0],
            'dot thousands' => ['2.000.000', 2000000.0],
            'dot thousands with comma decimal' => ['2.000.000,50', 2000000.5],
            'dot thousands with decimal' => ['1.234,56', 1234.56],
            'comma decimal' => ['1234,56', 1234.56],
            'dot decimal' => ['1234.56', 1234.56],
            'single dot thousands' => ['1.500', 1500.0],
            'comma thousands with dot decimal' => ['1,234.56', 1234.56],
            'comma thousands' => ['2,000,000', 2000000.0],
            'negative with thousands' => ['-2.000,5', -2000.5],
            'leading zero decimal' => ['0.500', 0.5],
            'spaces' => [' 2 000 000 ', 2000000.0],
        ];
    }

    #[DataProvider('invalidInputs')]
    public function test_rejects_invalid_numbers(string $input): void
    {
        $this->assertNull(NumberInput::parse($input));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function invalidInputs(): array
    {
        return [
            'empty' => [''],
            'letters' => ['abc'],
            'mixed letters' => ['12a3'],
            'two decimals with dots' => ['1.2.3'],
            'two commas' => ['1,2,3'],
            'only separator' => ['.'],
            'only sign' => ['-'],
        ];
    }
}
