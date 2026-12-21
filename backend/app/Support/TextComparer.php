<?php

namespace App\Support;

class TextComparer
{
    /**
     * @param  array<int, string>  $linesA
     * @param  array<int, string>  $linesB
     * @return array{rows: array<int, array{type: string, prefix: string, text: string, lineA: int|null, lineB: int|null}>, added: int, removed: int, equal: int}
     */
    public static function diff(array $linesA, array $linesB): array
    {
        $m = count($linesA);
        $n = count($linesB);
        $dp = array_fill(0, $m + 1, array_fill(0, $n + 1, 0));

        for ($i = $m - 1; $i >= 0; $i--) {
            for ($j = $n - 1; $j >= 0; $j--) {
                $dp[$i][$j] = $linesA[$i] === $linesB[$j]
                    ? $dp[$i + 1][$j + 1] + 1
                    : max($dp[$i + 1][$j], $dp[$i][$j + 1]);
            }
        }

        $rows = [];
        $added = 0;
        $removed = 0;
        $equal = 0;
        $i = 0;
        $j = 0;

        while ($i < $m && $j < $n) {
            if ($linesA[$i] === $linesB[$j]) {
                $rows[] = ['type' => 'equal', 'prefix' => ' ', 'text' => $linesA[$i], 'lineA' => $i + 1, 'lineB' => $j + 1];
                $equal++;
                $i++;
                $j++;
            } elseif ($dp[$i + 1][$j] >= $dp[$i][$j + 1]) {
                $rows[] = ['type' => 'removed', 'prefix' => '-', 'text' => $linesA[$i], 'lineA' => $i + 1, 'lineB' => null];
                $removed++;
                $i++;
            } else {
                $rows[] = ['type' => 'added', 'prefix' => '+', 'text' => $linesB[$j], 'lineA' => null, 'lineB' => $j + 1];
                $added++;
                $j++;
            }
        }

        while ($i < $m) {
            $rows[] = ['type' => 'removed', 'prefix' => '-', 'text' => $linesA[$i], 'lineA' => $i + 1, 'lineB' => null];
            $removed++;
            $i++;
        }

        while ($j < $n) {
            $rows[] = ['type' => 'added', 'prefix' => '+', 'text' => $linesB[$j], 'lineA' => null, 'lineB' => $j + 1];
            $added++;
            $j++;
        }

        return [
            'rows' => $rows,
            'added' => $added,
            'removed' => $removed,
            'equal' => $equal,
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function toLines(string $text): array
    {
        if ($text === '') {
            return [];
        }

        return explode("\n", str_replace(["\r\n", "\r"], "\n", $text));
    }
}
