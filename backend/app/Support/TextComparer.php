<?php

namespace App\Support;

class TextComparer
{
    private const INLINE_DIFF_BUDGET = 200000;

    /**
     * @param  array<int, string>  $linesA
     * @param  array<int, string>  $linesB
     * @return array{rows: array<int, array{type: string, prefix: string, text: string, lineA: int|null, lineB: int|null, segments: array<int, array{type: string, text: string}>}>, added: int, removed: int, equal: int}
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
                $rows[] = self::row('equal', ' ', $linesA[$i], $i + 1, $j + 1);
                $equal++;
                $i++;
                $j++;
            } elseif ($dp[$i + 1][$j] >= $dp[$i][$j + 1]) {
                $rows[] = self::row('removed', '-', $linesA[$i], $i + 1, null);
                $removed++;
                $i++;
            } else {
                $rows[] = self::row('added', '+', $linesB[$j], null, $j + 1);
                $added++;
                $j++;
            }
        }

        while ($i < $m) {
            $rows[] = self::row('removed', '-', $linesA[$i], $i + 1, null);
            $removed++;
            $i++;
        }

        while ($j < $n) {
            $rows[] = self::row('added', '+', $linesB[$j], null, $j + 1);
            $added++;
            $j++;
        }

        $rows = self::refineRows($rows);

        return [
            'rows' => $rows,
            'added' => $added,
            'removed' => $removed,
            'equal' => $equal,
        ];
    }

    /**
     * @return array{removed: array<int, array{type: string, text: string}>, added: array<int, array{type: string, text: string}>}
     */
    public static function inlineDiff(string $old, string $new): array
    {
        $budget = self::INLINE_DIFF_BUDGET;
        [$removedSegments, $addedSegments] = self::inlineSegments($old, $new, $budget);

        return [
            'removed' => $removedSegments,
            'added' => $addedSegments,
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

    /**
     * @return array{type: string, prefix: string, text: string, lineA: int|null, lineB: int|null, segments: array<int, array{type: string, text: string}>}
     */
    private static function row(string $type, string $prefix, string $text, ?int $lineA, ?int $lineB): array
    {
        $segmentType = match ($type) {
            'removed' => 'removed',
            'added' => 'added',
            default => 'equal',
        };

        return [
            'type' => $type,
            'prefix' => $prefix,
            'text' => $text,
            'lineA' => $lineA,
            'lineB' => $lineB,
            'segments' => [['type' => $segmentType, 'text' => $text]],
        ];
    }

    /**
     * @param  array<int, array{type: string, prefix: string, text: string, lineA: int|null, lineB: int|null, segments: array<int, array{type: string, text: string}>}>  $rows
     * @return array<int, array{type: string, prefix: string, text: string, lineA: int|null, lineB: int|null, segments: array<int, array{type: string, text: string}>}>
     */
    private static function refineRows(array $rows): array
    {
        $refined = [];
        $budget = self::INLINE_DIFF_BUDGET;
        $total = count($rows);
        $index = 0;

        while ($index < $total) {
            if ($rows[$index]['type'] === 'equal') {
                $refined[] = $rows[$index];
                $index++;

                continue;
            }

            $removedRows = [];
            $addedRows = [];

            while ($index < $total && $rows[$index]['type'] !== 'equal') {
                if ($rows[$index]['type'] === 'removed') {
                    $removedRows[] = $rows[$index];
                } else {
                    $addedRows[] = $rows[$index];
                }

                $index++;
            }

            $pairs = min(count($removedRows), count($addedRows));

            for ($pair = 0; $pair < $pairs; $pair++) {
                [$oldSegments, $newSegments] = self::inlineSegments(
                    $removedRows[$pair]['text'],
                    $addedRows[$pair]['text'],
                    $budget,
                );

                $removedRows[$pair]['segments'] = $oldSegments;
                $addedRows[$pair]['segments'] = $newSegments;
            }

            foreach ($removedRows as $row) {
                $refined[] = $row;
            }

            foreach ($addedRows as $row) {
                $refined[] = $row;
            }
        }

        return $refined;
    }

    /**
     * @return array{0: array<int, array{type: string, text: string}>, 1: array<int, array{type: string, text: string}>}
     */
    private static function inlineSegments(string $old, string $new, int &$budget): array
    {
        if ($old === $new) {
            if ($old === '') {
                return [[], []];
            }

            $equal = [['type' => 'equal', 'text' => $old]];

            return [$equal, $equal];
        }

        $oldTokens = self::tokenize($old);
        $newTokens = self::tokenize($new);
        $oldCount = count($oldTokens);
        $newCount = count($newTokens);
        $maxPrefix = min($oldCount, $newCount);
        $prefixCount = 0;

        while ($prefixCount < $maxPrefix && $oldTokens[$prefixCount] === $newTokens[$prefixCount]) {
            $prefixCount++;
        }

        $maxSuffix = $maxPrefix - $prefixCount;
        $suffixCount = 0;

        while (
            $suffixCount < $maxSuffix
            && $oldTokens[$oldCount - 1 - $suffixCount] === $newTokens[$newCount - 1 - $suffixCount]
        ) {
            $suffixCount++;
        }

        $prefixText = implode('', array_slice($oldTokens, 0, $prefixCount));
        $suffixText = $suffixCount > 0
            ? implode('', array_slice($oldTokens, $oldCount - $suffixCount, $suffixCount))
            : '';
        $oldMiddle = array_slice($oldTokens, $prefixCount, $oldCount - $prefixCount - $suffixCount);
        $newMiddle = array_slice($newTokens, $prefixCount, $newCount - $prefixCount - $suffixCount);

        $oldSegments = [];
        $newSegments = [];

        if ($prefixText !== '') {
            self::appendSegment($oldSegments, 'equal', $prefixText);
            self::appendSegment($newSegments, 'equal', $prefixText);
        }

        if ($oldMiddle !== [] && $newMiddle !== []) {
            $cells = count($oldMiddle) * count($newMiddle);

            if ($cells <= $budget) {
                $budget -= $cells;
                [$middleOldSegments, $middleNewSegments] = self::diffTokenBlocks($oldMiddle, $newMiddle, $budget);
                self::mergeSegments($oldSegments, $middleOldSegments);
                self::mergeSegments($newSegments, $middleNewSegments);
            } else {
                self::appendSegment($oldSegments, 'removed', implode('', $oldMiddle));
                self::appendSegment($newSegments, 'added', implode('', $newMiddle));
            }
        } elseif ($oldMiddle !== []) {
            self::appendSegment($oldSegments, 'removed', implode('', $oldMiddle));
        } elseif ($newMiddle !== []) {
            self::appendSegment($newSegments, 'added', implode('', $newMiddle));
        }

        if ($suffixText !== '') {
            self::appendSegment($oldSegments, 'equal', $suffixText);
            self::appendSegment($newSegments, 'equal', $suffixText);
        }

        return [self::normalizeSegments($oldSegments), self::normalizeSegments($newSegments)];
    }

    /**
     * @param  array<int, string>  $oldTokens
     * @param  array<int, string>  $newTokens
     * @return array{0: array<int, array{type: string, text: string}>, 1: array<int, array{type: string, text: string}>}
     */
    private static function diffTokenBlocks(array $oldTokens, array $newTokens, int &$budget): array
    {
        $m = count($oldTokens);
        $n = count($newTokens);
        $dp = array_fill(0, $m + 1, array_fill(0, $n + 1, 0));

        for ($i = $m - 1; $i >= 0; $i--) {
            for ($j = $n - 1; $j >= 0; $j--) {
                $dp[$i][$j] = $oldTokens[$i] === $newTokens[$j]
                    ? $dp[$i + 1][$j + 1] + 1
                    : max($dp[$i + 1][$j], $dp[$i][$j + 1]);
            }
        }

        $rows = [];
        $i = 0;
        $j = 0;

        while ($i < $m && $j < $n) {
            if ($oldTokens[$i] === $newTokens[$j]) {
                $rows[] = ['type' => 'equal', 'text' => $oldTokens[$i]];
                $i++;
                $j++;
            } elseif ($dp[$i + 1][$j] >= $dp[$i][$j + 1]) {
                $rows[] = ['type' => 'removed', 'text' => $oldTokens[$i]];
                $i++;
            } else {
                $rows[] = ['type' => 'added', 'text' => $newTokens[$j]];
                $j++;
            }
        }

        while ($i < $m) {
            $rows[] = ['type' => 'removed', 'text' => $oldTokens[$i]];
            $i++;
        }

        while ($j < $n) {
            $rows[] = ['type' => 'added', 'text' => $newTokens[$j]];
            $j++;
        }

        $oldSegments = [];
        $newSegments = [];
        $total = count($rows);
        $index = 0;

        while ($index < $total) {
            if ($rows[$index]['type'] === 'equal') {
                self::appendSegment($oldSegments, 'equal', $rows[$index]['text']);
                self::appendSegment($newSegments, 'equal', $rows[$index]['text']);
                $index++;

                continue;
            }

            $removedTokens = [];
            $addedTokens = [];

            while ($index < $total && $rows[$index]['type'] !== 'equal') {
                if ($rows[$index]['type'] === 'removed') {
                    $removedTokens[] = $rows[$index]['text'];
                } else {
                    $addedTokens[] = $rows[$index]['text'];
                }

                $index++;
            }

            $pairs = min(count($removedTokens), count($addedTokens));

            for ($pair = 0; $pair < $pairs; $pair++) {
                [$removedSegments, $addedSegments] = self::refineTokenPair(
                    $removedTokens[$pair],
                    $addedTokens[$pair],
                    $budget,
                );

                self::mergeSegments($oldSegments, $removedSegments);
                self::mergeSegments($newSegments, $addedSegments);
            }

            for ($pair = $pairs; $pair < count($removedTokens); $pair++) {
                self::appendSegment($oldSegments, 'removed', $removedTokens[$pair]);
            }

            for ($pair = $pairs; $pair < count($addedTokens); $pair++) {
                self::appendSegment($newSegments, 'added', $addedTokens[$pair]);
            }
        }

        return [self::normalizeSegments($oldSegments), self::normalizeSegments($newSegments)];
    }

    /**
     * @return array{0: array<int, array{type: string, text: string}>, 1: array<int, array{type: string, text: string}>}
     */
    private static function refineTokenPair(string $oldToken, string $newToken, int &$budget): array
    {
        if (! self::shouldRefineToken($oldToken, $newToken)) {
            return [
                [['type' => 'removed', 'text' => $oldToken]],
                [['type' => 'added', 'text' => $newToken]],
            ];
        }

        $oldChars = mb_str_split($oldToken);
        $newChars = mb_str_split($newToken);
        $oldLength = count($oldChars);
        $newLength = count($newChars);
        $maxPrefix = min($oldLength, $newLength);
        $prefixLength = 0;

        while ($prefixLength < $maxPrefix && $oldChars[$prefixLength] === $newChars[$prefixLength]) {
            $prefixLength++;
        }

        $maxSuffix = $maxPrefix - $prefixLength;
        $suffixLength = 0;

        while (
            $suffixLength < $maxSuffix
            && $oldChars[$oldLength - 1 - $suffixLength] === $newChars[$newLength - 1 - $suffixLength]
        ) {
            $suffixLength++;
        }

        $oldMiddle = array_slice($oldChars, $prefixLength, $oldLength - $prefixLength - $suffixLength);
        $newMiddle = array_slice($newChars, $prefixLength, $newLength - $prefixLength - $suffixLength);
        $prefixText = $prefixLength > 0 ? implode('', array_slice($oldChars, 0, $prefixLength)) : '';
        $suffixText = $suffixLength > 0
            ? implode('', array_slice($oldChars, $oldLength - $suffixLength, $suffixLength))
            : '';
        $oldSegments = [];
        $newSegments = [];

        if ($prefixText !== '') {
            self::appendSegment($oldSegments, 'equal', $prefixText);
            self::appendSegment($newSegments, 'equal', $prefixText);
        }

        if ($oldMiddle !== [] && $newMiddle !== []) {
            $cells = count($oldMiddle) * count($newMiddle);

            if ($cells <= $budget) {
                $budget -= $cells;
                [$removedMiddle, $addedMiddle] = self::diffTokens($oldMiddle, $newMiddle);
                self::mergeSegments($oldSegments, $removedMiddle);
                self::mergeSegments($newSegments, $addedMiddle);
            } else {
                self::appendSegment($oldSegments, 'removed', implode('', $oldMiddle));
                self::appendSegment($newSegments, 'added', implode('', $newMiddle));
            }
        } elseif ($oldMiddle !== []) {
            self::appendSegment($oldSegments, 'removed', implode('', $oldMiddle));
        } elseif ($newMiddle !== []) {
            self::appendSegment($newSegments, 'added', implode('', $newMiddle));
        }

        if ($suffixText !== '') {
            self::appendSegment($oldSegments, 'equal', $suffixText);
            self::appendSegment($newSegments, 'equal', $suffixText);
        }

        return [self::normalizeSegments($oldSegments), self::normalizeSegments($newSegments)];
    }

    private static function shouldRefineToken(string $oldToken, string $newToken): bool
    {
        $oldChars = mb_str_split($oldToken);
        $newChars = mb_str_split($newToken);
        $oldLength = count($oldChars);
        $newLength = count($newChars);
        $maxLength = max($oldLength, $newLength);

        if ($maxLength === 0) {
            return false;
        }

        $maxPrefix = min($oldLength, $newLength);
        $prefixLength = 0;

        while ($prefixLength < $maxPrefix && $oldChars[$prefixLength] === $newChars[$prefixLength]) {
            $prefixLength++;
        }

        $maxSuffix = $maxPrefix - $prefixLength;
        $suffixLength = 0;

        while (
            $suffixLength < $maxSuffix
            && $oldChars[$oldLength - 1 - $suffixLength] === $newChars[$newLength - 1 - $suffixLength]
        ) {
            $suffixLength++;
        }

        return (($prefixLength + $suffixLength) / $maxLength) >= 0.5;
    }

    /**
     * @param  array<int, string>  $oldTokens
     * @param  array<int, string>  $newTokens
     * @return array{0: array<int, array{type: string, text: string}>, 1: array<int, array{type: string, text: string}>}
     */
    private static function diffTokens(array $oldTokens, array $newTokens): array
    {
        $m = count($oldTokens);
        $n = count($newTokens);
        $dp = array_fill(0, $m + 1, array_fill(0, $n + 1, 0));

        for ($i = $m - 1; $i >= 0; $i--) {
            for ($j = $n - 1; $j >= 0; $j--) {
                $dp[$i][$j] = $oldTokens[$i] === $newTokens[$j]
                    ? $dp[$i + 1][$j + 1] + 1
                    : max($dp[$i + 1][$j], $dp[$i][$j + 1]);
            }
        }

        $oldSegments = [];
        $newSegments = [];
        $i = 0;
        $j = 0;

        while ($i < $m && $j < $n) {
            if ($oldTokens[$i] === $newTokens[$j]) {
                self::appendSegment($oldSegments, 'equal', $oldTokens[$i]);
                self::appendSegment($newSegments, 'equal', $newTokens[$j]);
                $i++;
                $j++;
            } elseif ($dp[$i + 1][$j] >= $dp[$i][$j + 1]) {
                self::appendSegment($oldSegments, 'removed', $oldTokens[$i]);
                $i++;
            } else {
                self::appendSegment($newSegments, 'added', $newTokens[$j]);
                $j++;
            }
        }

        while ($i < $m) {
            self::appendSegment($oldSegments, 'removed', $oldTokens[$i]);
            $i++;
        }

        while ($j < $n) {
            self::appendSegment($newSegments, 'added', $newTokens[$j]);
            $j++;
        }

        return [self::normalizeSegments($oldSegments), self::normalizeSegments($newSegments)];
    }

    /**
     * @return array<int, string>
     */
    private static function tokenize(string $text): array
    {
        if ($text === '') {
            return [];
        }

        $matched = preg_match_all('/[\p{L}\p{N}_]+|\s+|[^\p{L}\p{N}_\s]+/u', $text, $matches);

        return $matched ? $matches[0] : mb_str_split($text);
    }

    /**
     * @param  array<int, array{type: string, text: string}>  $segments
     */
    private static function appendSegment(array &$segments, string $type, string $text): void
    {
        if ($text === '') {
            return;
        }

        $last = count($segments) - 1;

        if ($last >= 0 && $segments[$last]['type'] === $type) {
            $segments[$last]['text'] .= $text;

            return;
        }

        $segments[] = ['type' => $type, 'text' => $text];
    }

    /**
     * @param  array<int, array{type: string, text: string}>  $target
     * @param  array<int, array{type: string, text: string}>  $source
     */
    private static function mergeSegments(array &$target, array $source): void
    {
        foreach ($source as $segment) {
            self::appendSegment($target, $segment['type'], $segment['text']);
        }
    }

    /**
     * @param  array<int, array{type: string, text: string}>  $segments
     * @return array<int, array{type: string, text: string}>
     */
    private static function normalizeSegments(array $segments): array
    {
        $normalized = [];

        foreach ($segments as $segment) {
            self::appendSegment($normalized, $segment['type'], $segment['text']);
        }

        return $normalized;
    }
}
