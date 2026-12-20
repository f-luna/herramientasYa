<?php

namespace App\Support;

class NumberInput
{
    public static function parse(string $raw): ?float
    {
        $value = preg_replace('/[\s\x{00A0}\x{202F}]+/u', '', trim($raw)) ?? '';

        if ($value === '') {
            return null;
        }

        $negative = str_starts_with($value, '-');

        if ($negative || str_starts_with($value, '+')) {
            $value = substr($value, 1);
        }

        if ($value === '' || preg_match('/[^0-9.,]/', $value) === 1) {
            return null;
        }

        $normalized = self::normalizeSeparators($value);

        if ($normalized === null || ! is_numeric($normalized)) {
            return null;
        }

        return ($negative ? -1 : 1) * (float) $normalized;
    }

    private static function normalizeSeparators(string $value): ?string
    {
        $lastDot = strrpos($value, '.');
        $lastComma = strrpos($value, ',');

        if ($lastDot !== false && $lastComma !== false) {
            if ($lastComma > $lastDot) {
                return str_replace(['.', ','], ['', '.'], $value);
            }

            return str_replace(',', '', $value);
        }

        if ($lastDot !== false) {
            if (substr_count($value, '.') > 1) {
                return preg_match('/^(?!0)\d{1,3}(\.\d{3})+$/', $value) === 1
                    ? str_replace('.', '', $value)
                    : null;
            }

            if (preg_match('/^(?!0)\d{1,3}(\.\d{3})$/', $value) === 1) {
                return str_replace('.', '', $value);
            }

            return $value;
        }

        if ($lastComma !== false) {
            if (preg_match('/^\d{1,3}(,\d{3}){2,}$/', $value) === 1) {
                return str_replace(',', '', $value);
            }

            return str_replace(',', '.', $value);
        }

        return $value;
    }
}
