<?php

namespace Celke\Kole\Tests;

/**
 * Code: the CodeBlock, the code inside ArticleContent and the --code-* colors of the
 * syntax highlighting (the behavior in the browser is in resources/js/components.js).
 */
class CodeTest extends TestCase
{
    private function css(): string
    {
        return (string) file_get_contents(__DIR__.'/../resources/css/kole-react/styles.css');
    }

    public function test_code_block_keeps_its_markup_with_the_shared_copy_button(): void
    {
        $html = $this->render('<x-kole::code-block language="php" :code="$snippet" />', ['snippet' => '<?php echo 1;']);

        $this->assertStringContainsString('data-language="php"', $html);
        $this->assertStringContainsString('<span class="kl-code-block-lang">php</span>', $html);
        $this->assertStringContainsString('class="language-php"', $html);
        $this->assertStringContainsString('&lt;?php echo 1;', $html);
        $this->assertStringContainsString('data-kl-copy', $html);
        $this->assertStringContainsString('aria-label="Copiar código"', $html);
        $this->assertStringContainsString('data-kl-copy-idle', $html);
        $this->assertStringContainsString('data-kl-copy-done hidden', $html);
        $this->assertStringContainsString('data-kl-copy-live', $html);
    }

    public function test_code_block_without_copy_has_no_button(): void
    {
        $html = $this->render('<x-kole::code-block language="sql" code="select 1" :copyable="false" />');

        $this->assertStringNotContainsString('data-kl-copy ', $html);
        $this->assertStringContainsString('kl-code-block-lang">sql', $html);
    }

    public function test_article_content_prints_the_bar_for_the_code_of_the_text(): void
    {
        $html = $this->render(
            '<x-kole::article-content class="post">{!! $content !!}</x-kole::article-content>',
            ['content' => '<p>Texto</p><pre class="language-php"><code class="language-php">echo 1;</code></pre>']
        );

        $this->assertMatchesRegularExpression('/^<div [^>]*class="kl-article post"[^>]*>/', trim($html));
        $this->assertMatchesRegularExpression('/^<div [^>]*data-kl-article-code[\s=">]/', trim($html));
        // the saved HTML goes as it is: kole.js mounts the block in the browser
        $this->assertStringContainsString('<pre class="language-php"><code class="language-php">echo 1;</code></pre>', $html);
        // the bar (language + Copy) the JS clones for each pre, with the texts in the app's language
        $this->assertMatchesRegularExpression('/<template data-kl-code-bar><div class="kl-code-block-top"><span class="kl-code-block-lang"><\/span>.*data-kl-copy.*<\/template><\/div>$/s', trim($html));
        $this->assertStringContainsString('aria-label="Copiar código"', $html);
        $this->assertStringContainsString('<span class="kl-sr" aria-live="polite" data-kl-copy-live></span></template>', $html);
    }

    public function test_article_content_without_code_blocks_is_only_the_text(): void
    {
        $html = $this->render('<x-kole::article-content :code-blocks="false"><p>Texto</p></x-kole::article-content>');

        $this->assertSame('<div class="kl-article"><p>Texto</p></div>', trim(preg_replace('/\s+(?=>)/', '', $html)));
    }

    public function test_article_content_bar_follows_the_app_language(): void
    {
        app()->setLocale('en');

        $html = $this->render('<x-kole::article-content><pre><code>x</code></pre></x-kole::article-content>');

        $this->assertStringContainsString('aria-label="Copy code"', $html);
    }

    public function test_css_has_the_code_colors_in_the_light_and_dark_themes(): void
    {
        $css = $this->css();

        foreach (['comment', 'punctuation', 'keyword', 'string', 'number', 'function', 'tag', 'attr', 'class', 'variable', 'regex', 'inserted', 'deleted'] as $token) {
            // :root, [data-theme=dark] and the copy of the dark block for data-theme="system"
            $this->assertGreaterThanOrEqual(3, preg_match_all('/--code-'.$token.':\s*#[0-9a-f]{6}/i', $css), "--code-{$token} in the light and dark themes");
        }
        $this->assertMatchesRegularExpression('/--code-bg:\s*var\(--surf-2\)/', $css);
        $this->assertMatchesRegularExpression('/\.kl-code-block\s*:is\(\.token\.keyword/', $css);
        $this->assertMatchesRegularExpression('/\.kl-code-block-pre\{[^}]*color:var\(--code-ink\)/', $css);
    }

    public function test_code_colors_pass_4_5_to_1_on_the_code_background(): void
    {
        $css = $this->css();
        // light background = --surf-2 of :root; dark = --surf-2 of [data-theme=dark]
        preg_match('/:root\{[^}]*?--surf-2:(#[0-9a-f]{6})/i', $css, $light);
        preg_match('/\[data-theme=["\']?dark["\']?\][^{]*\{[^}]*?--surf-2:(#[0-9a-f]{6})/i', $css, $dark);
        $this->assertNotEmpty($light, 'light --surf-2');
        $this->assertNotEmpty($dark, 'dark --surf-2');

        preg_match('/:root\{[^}]*\}/', $css, $root);
        preg_match('/\[data-theme=["\']?dark["\']?\][^{]*\{[^}]*\}/i', $css, $darkBlock);
        foreach ([[$root[0], $light[1]], [$darkBlock[0], $dark[1]]] as [$block, $background]) {
            preg_match_all('/--code-([a-z]+):\s*(#[0-9a-f]{6})/i', $block, $colors, PREG_SET_ORDER);
            $this->assertNotEmpty($colors);
            foreach ($colors as [, $name, $color]) {
                $this->assertGreaterThanOrEqual(4.5, $this->contrast($color, $background), "--code-{$name} {$color} on {$background}");
            }
        }
    }

    public function test_kole_js_exposes_the_highlighter_and_mounts_the_article_code(): void
    {
        $components = (string) file_get_contents(__DIR__.'/../resources/js/components.js');
        $kole = (string) file_get_contents(__DIR__.'/../resources/js/kole.js');

        $this->assertStringContainsString('export function setCodeHighlighter(fn)', $components);
        $this->assertStringContainsString("all('[data-kl-article-code]').forEach(mountArticleCode)", $components);
        $this->assertStringContainsString('window.Prism', $components);
        $this->assertMatchesRegularExpression('/const Kole = \{.*?\n  setCodeHighlighter,\n.*?\n\};/s', $kole);
    }

    private function contrast(string $a, string $b): float
    {
        $luminance = function (string $hex): float {
            $channels = array_map(fn ($c) => hexdec($c) / 255, str_split(ltrim($hex, '#'), 2));
            $channels = array_map(fn ($c) => $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4, $channels);

            return 0.2126 * $channels[0] + 0.7152 * $channels[1] + 0.0722 * $channels[2];
        };
        [$x, $y] = [$luminance($a), $luminance($b)];

        return (max($x, $y) + 0.05) / (min($x, $y) + 0.05);
    }
}
