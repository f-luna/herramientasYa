<?php

namespace Tests\Unit;

use App\Support\HtmlInspector;
use PHPUnit\Framework\TestCase;

class HtmlInspectorTest extends TestCase
{
    public function test_valid_html_has_no_issues(): void
    {
        $html = <<<'HTML'
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mi página</title>
</head>
<body>
    <!-- comentario -->
    <main>
        <h1>Hola</h1>
        <img src="logo.png" alt="Logotipo">
        <br>
        <p id="intro">Texto introductorio</p>
        <script>const html = "<div>";</script>
    </main>
</body>
</html>
HTML;

        $result = HtmlInspector::validate($html);

        $this->assertSame([], $result['issues']);
        $this->assertGreaterThan(5, $result['tags']);
    }

    public function test_reports_unclosed_tags(): void
    {
        $result = HtmlInspector::validate('<div><p>Hola</p>');

        $this->assertCount(1, $result['issues']);
        $this->assertStringContainsString('<div>', $result['issues'][0]['message']);
        $this->assertStringContainsString('no se cerró', $result['issues'][0]['message']);
        $this->assertSame(1, $result['issues'][0]['line']);
    }

    public function test_reports_mismatched_closing_tags_with_line_number(): void
    {
        $result = HtmlInspector::validate("<div>\n<span>\n</div>");

        $this->assertCount(1, $result['issues']);
        $this->assertStringContainsString('no coincide', $result['issues'][0]['message']);
        $this->assertSame(3, $result['issues'][0]['line']);
    }

    public function test_reports_closing_tag_without_opening(): void
    {
        $result = HtmlInspector::validate('</section>');

        $this->assertCount(1, $result['issues']);
        $this->assertStringContainsString('sin etiqueta de apertura', $result['issues'][0]['message']);
    }

    public function test_reports_duplicate_ids_and_missing_alt(): void
    {
        $result = HtmlInspector::validate('<p id="a"></p><p id="a"></p><img src="foto.png">');

        $messages = array_column($result['issues'], 'message');

        $this->assertTrue(collect($messages)->contains(fn (string $message): bool => str_contains($message, 'duplicado')));
        $this->assertTrue(collect($messages)->contains(fn (string $message): bool => str_contains($message, '<img> necesita un atributo alt')));
    }

    public function test_reports_unterminated_comment_and_tag(): void
    {
        $comment = HtmlInspector::validate('<!-- pendiente');
        $this->assertStringContainsString('Comentario HTML sin cerrar', $comment['issues'][0]['message']);

        $tag = HtmlInspector::validate('<div class="x"');
        $this->assertStringContainsString('sin cerrar', $tag['issues'][0]['message']);

        $unclosedQuote = HtmlInspector::validate('<div class="x></div>');
        $this->assertStringContainsString('sin cerrar', $unclosedQuote['issues'][0]['message']);
    }

    public function test_reports_closing_void_element(): void
    {
        $result = HtmlInspector::validate('</br>');
        $this->assertStringContainsString('es vacía', $result['issues'][0]['message']);
    }
}
