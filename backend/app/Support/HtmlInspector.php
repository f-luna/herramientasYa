<?php

namespace App\Support;

class HtmlInspector
{
    public const VOID_ELEMENTS = [
        'area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input',
        'link', 'meta', 'param', 'source', 'track', 'wbr',
    ];

    public const RAW_TEXT_ELEMENTS = ['script', 'style', 'textarea', 'title'];

    /**
     * @return array{issues: array<int, array{line: int, message: string}>, tags: int}
     */
    public static function validate(string $html): array
    {
        $length = strlen($html);
        $index = 0;
        $line = 1;
        $stack = [];
        $issues = [];
        $ids = [];
        $tags = 0;

        while ($index < $length) {
            $lt = strpos($html, '<', $index);

            if ($lt === false) {
                break;
            }

            $line += substr_count($html, "\n", $index, $lt - $index);
            $index = $lt;

            if (substr($html, $index, 4) === '<!--') {
                $end = strpos($html, '-->', $index + 4);

                if ($end === false) {
                    $issues[] = ['line' => $line, 'message' => 'Comentario HTML sin cerrar (falta -->).'];
                    break;
                }

                $line += substr_count($html, "\n", $index, $end - $index);
                $index = $end + 3;

                continue;
            }

            if (substr($html, $index, 2) === '<!' || substr($html, $index, 2) === '<?') {
                $end = strpos($html, '>', $index + 2);

                if ($end === false) {
                    $issues[] = ['line' => $line, 'message' => 'Declaración HTML sin cerrar (falta >).'];
                    break;
                }

                $line += substr_count($html, "\n", $index, $end - $index);
                $index = $end + 1;

                continue;
            }

            $cursor = $index + 1;
            $quote = null;
            $closed = false;

            while ($cursor < $length) {
                $char = $html[$cursor];

                if ($quote !== null) {
                    if ($char === $quote) {
                        $quote = null;
                    }
                } elseif ($char === '"' || $char === "'") {
                    $quote = $char;
                } elseif ($char === '>') {
                    $closed = true;
                    break;
                }

                $cursor++;
            }

            if (! $closed) {
                $issues[] = ['line' => $line, 'message' => 'Etiqueta HTML sin cerrar (falta >).'];
                break;
            }

            $tagContent = substr($html, $index + 1, $cursor - $index - 1);
            $tagLine = $line;
            $line += substr_count($tagContent, "\n");
            $index = $cursor + 1;
            $trimmed = trim($tagContent);

            if ($trimmed === '') {
                $issues[] = ['line' => $tagLine, 'message' => 'Etiqueta HTML vacía (< >).'];

                continue;
            }

            if (str_starts_with($trimmed, '/')) {
                $name = strtolower(trim(preg_replace('/\s+.*/s', '', substr($trimmed, 1)) ?? ''));

                if ($name === '') {
                    $issues[] = ['line' => $tagLine, 'message' => 'Etiqueta de cierre inválida.'];

                    continue;
                }

                if (in_array($name, self::VOID_ELEMENTS, true)) {
                    $issues[] = ['line' => $tagLine, 'message' => "La etiqueta <{$name}> es vacía y no debe cerrarse con </{$name}>."];

                    continue;
                }

                if ($stack === []) {
                    $issues[] = ['line' => $tagLine, 'message' => "Etiqueta de cierre </{$name}> sin etiqueta de apertura."];

                    continue;
                }

                $top = $stack[count($stack) - 1];

                if ($top['name'] !== $name) {
                    $issues[] = ['line' => $tagLine, 'message' => "La etiqueta de cierre </{$name}> no coincide con <{$top['name']}> abierta en la línea {$top['line']}."];
                    $match = null;

                    for ($k = count($stack) - 1; $k >= 0; $k--) {
                        if ($stack[$k]['name'] === $name) {
                            $match = $k;
                            break;
                        }
                    }

                    if ($match !== null) {
                        array_splice($stack, $match);
                    }

                    continue;
                }

                array_pop($stack);

                continue;
            }

            if (preg_match('/^([a-zA-Z][a-zA-Z0-9:-]*)(.*)$/s', $trimmed, $matches) !== 1) {
                $issues[] = ['line' => $tagLine, 'message' => 'Etiqueta HTML inválida.'];

                continue;
            }

            $name = strtolower($matches[1]);
            $attributesRaw = $matches[2];
            $tags++;
            $selfClosing = str_ends_with(rtrim($attributesRaw), '/');
            $attributesText = $selfClosing ? substr(rtrim($attributesRaw), 0, -1) : $attributesRaw;

            preg_match_all(
                '/([a-zA-Z_:][-a-zA-Z0-9_:.]*)(?:\s*=\s*(?:"([^"]*)"|\'([^\']*)\'|([^\s"\'=<>`]+)))?/',
                $attributesText,
                $attributeMatches,
                PREG_SET_ORDER,
            );

            $attributes = [];

            foreach ($attributeMatches as $attributeMatch) {
                $attributeName = strtolower($attributeMatch[1]);
                $attributeValue = $attributeMatch[2] ?? ($attributeMatch[3] ?? ($attributeMatch[4] ?? ''));
                $attributes[$attributeName] = $attributeValue;
            }

            if (isset($attributes['id']) && $attributes['id'] !== '') {
                $id = $attributes['id'];

                if (isset($ids[$id])) {
                    $issues[] = ['line' => $tagLine, 'message' => "El id \"{$id}\" está duplicado (ya se usó en la línea {$ids[$id]})."];
                } else {
                    $ids[$id] = $tagLine;
                }
            }

            if ($name === 'img' && ! array_key_exists('alt', $attributes)) {
                $issues[] = ['line' => $tagLine, 'message' => 'La etiqueta <img> necesita un atributo alt.'];
            }

            if ($selfClosing || in_array($name, self::VOID_ELEMENTS, true)) {
                continue;
            }

            $stack[] = ['name' => $name, 'line' => $tagLine];

            if (in_array($name, self::RAW_TEXT_ELEMENTS, true)) {
                if (preg_match('/<\/'.preg_quote($name, '/').'\s*>/i', $html, $closeMatch, PREG_OFFSET_CAPTURE, $index) === 1) {
                    $closeStart = $closeMatch[0][1];
                    $line += substr_count($html, "\n", $index, $closeStart - $index);
                    $index = $closeStart;
                }
            }
        }

        foreach ($stack as $openTag) {
            $issues[] = ['line' => $openTag['line'], 'message' => "La etiqueta <{$openTag['name']}> abierta en la línea {$openTag['line']} no se cerró."];
        }

        usort($issues, fn (array $a, array $b): int => $a['line'] <=> $b['line']);

        return [
            'issues' => $issues,
            'tags' => $tags,
        ];
    }
}
