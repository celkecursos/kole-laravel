<?php

namespace Workbench\App\Http;

use Celke\Kole\Language;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * The examples and demo pages are written with pt-BR sample texts ("Salvar", "Novo pedido"), as in
 * kole-react's demo. In English or Spanish, this middleware swaps them in the HTML for the ones in
 * kole-react's content table (workbench/config/demo-content.php) — the server-side twin of the
 * demo's preview translation. Text in <pre>, <code>, <script> and <style> stays as is (the code
 * blocks translate their strings on their own, see translateSource).
 */
class TranslateSamples
{
    private static ?array $tables = null;

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);
        $lang = Language::current();
        $type = (string) $response->headers->get('Content-Type');
        if ($lang === 'pt-BR' || ! str_contains($type, 'text/html') || ! method_exists($response, 'getContent')) {
            return $response;
        }
        $response->setContent(self::translateHtml((string) $response->getContent(), $lang));

        return $response;
    }

    private static function table(string $lang): array
    {
        if (self::$tables === null) {
            // kole-react's table + the labels only the Blade examples have
            $react = require dirname(__DIR__, 2).'/config/demo-content.php';
            $extra = require dirname(__DIR__, 2).'/config/demo-content-extra.php';
            self::$tables = array_map(fn ($lang) => ($extra[$lang] ?? []) + ($react[$lang] ?? []), ['en' => 'en', 'es' => 'es']);
        }

        return self::$tables[$lang] ?? [];
    }

    /**
     * The text in the language, when it is whole in the table. Only whole texts: piece by piece would
     * also change English words that are pt-BR keys ("Show code" → "Concert code").
     */
    public static function text(string $text, string $lang): string
    {
        if ($text === '') {
            return $text;
        }
        $table = self::table($lang);
        // an inline field's label comes with its colon ("Cliente:")
        if (! isset($table[$text]) && str_ends_with($text, ':') && isset($table[rtrim($text, ':')])) {
            return $table[rtrim($text, ':')].':';
        }

        // a label followed by a number or code ("Pedido 1042", "Mesa 4")
        if (! isset($table[$text]) && preg_match('/^(.*\S)\s+(#?\d[\w.\-\/]*)$/u', $text, $m) && isset($table[$m[1]])) {
            return $table[$m[1]].' '.$m[2];
        }

        // pieces joined by " · " ("Visita · Mercado Bom Preço"): each known piece is translated
        if (! isset($table[$text]) && str_contains($text, ' · ')) {
            $parts = array_map(fn ($p) => $table[$p] ?? $p, explode(' · ', $text));

            return implode(' · ', $parts);
        }

        // a label with a note in parentheses, already in the language ("Pedidos (left axis)")
        if (! isset($table[$text]) && preg_match('/^(.*\S)\s+(\([^()]*\))$/u', $text, $m) && isset($table[$m[1]])) {
            return $table[$m[1]].' '.$m[2];
        }

        return $table[$text] ?? self::loose($text, $lang, $table);
    }

    /**
     * kole-react's translateLoose (the demo's preview translation): when the whole text isn't in the
     * table, the known pieces of a short composed label are translated ("Social media management:
     * Escola Primeiros Passos", "Card Roxo") — only when no pt-BR word is left between them.
     */
    private static function loose(string $text, string $lang, array $table): string
    {
        static $patterns = [];
        if (! array_key_exists($lang, $patterns)) {
            $keys = array_filter(array_keys($table), fn ($k) => mb_strlen((string) $k) > 2);
            usort($keys, fn ($a, $b) => mb_strlen($b) <=> mb_strlen($a));
            $patterns[$lang] = $keys ? '/(?<![\p{L}\p{N}])('.implode('|', array_map(fn ($k) => preg_quote((string) $k, '/'), $keys)).')(?![\p{L}\p{N}])/u' : null;
        }
        $pattern = $patterns[$lang];
        if (! $pattern || self::isDemoText($text, $lang)) {
            return $text;
        }
        $changed = false;
        $out = preg_replace_callback($pattern, function ($m) use ($table, &$changed) {
            $changed = true;

            return $table[$m[1]] ?? $m[1];
        }, $text);
        if (! $changed || $out === null) {
            return $text;
        }
        $leftover = (string) preg_replace($pattern, ' ', $text);
        // only short composed labels: a sentence that isn't whole in the table may be English already
        if (preg_match_all('/\p{L}+/u', $leftover) > 5) {
            return $text;
        }
        $leftover = (string) preg_replace('/[A-ZÀ-Ý][\p{L}]*(\s+[A-ZÀ-Ý][\p{L}]*)*/u', ' ', $leftover);

        return preg_match('/(^|[^\p{L}])(de|da|do|das|dos|em|no|na|nos|nas|para|pra|com|sem|por|pelo|pela|que|não|um|uma|os|as|ao|aos|à|às|e|ou|se|mais|seu|sua)(?=$|[^\p{L}])|[ãõçáéíóúâêôà]/iu', $leftover) ? $text : $out;
    }

    /**
     * A text of the demo's dictionary in this language (t() already translated it): no word of it is
     * swapped ("Publicar el proyecto en un servidor" would become "…en un empleado").
     */
    private static function isDemoText(string $text, string $lang): bool
    {
        static $known = [];
        if (! array_key_exists($lang, $known)) {
            $texts = require dirname(__DIR__, 2).'/config/demo-texts.php';
            $known[$lang] = [];
            $list = $texts[\Celke\Kole\Language::LOCALES[$lang] ?? $lang] ?? [];
            array_walk_recursive($list, function ($v) use (&$known, $lang) {
                if (is_string($v)) {
                    $known[$lang][$v] = true;
                }
            });
        }

        return isset($known[$lang][$text]);
    }

    /** The strings inside a chart's JSON config (series, categories, labels), translated like the text. */
    private static function translateJson(string $json, string $lang): string
    {
        $data = json_decode($json, true);
        if (! is_array($data)) {
            return $json;
        }
        array_walk_recursive($data, function (&$v, $k) use ($lang) {
            if (is_string($v) && ! in_array($k, ['key', 'kind', 'format', 'type', 'color'], true)) {
                $v = self::text($v, $lang);
            }
        });

        return json_encode($data, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE);
    }

    /** Text between tags and the aria-label, title, placeholder, alt and data-kl-tooltip attributes. */
    public static function translateHtml(string $html, string $lang): string
    {
        $parts = preg_split('#(<(pre|code|script|style|textarea)\b.*?</\2>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE);
        $out = '';
        for ($i = 0; $i < count($parts); $i++) {
            $part = $parts[$i];
            if (preg_match('#^<(pre|code|script|style|textarea)\b#i', $part)) {
                // a chart's data (JSON) is translated; the other scripts and code stay as they are
                if (preg_match('#^(<script type="application/json" data-kl-(?:chart|calendar)-config>)(.*)(</script>)$#s', $part, $m)) {
                    $part = $m[1].self::translateJson($m[2], $lang).$m[3];
                }
                $out .= $part;
                $i++; // skip the captured tag name

                continue;
            }
            // the text next to an inline <code> sits at the start or the end of the piece (no > or <)
            $part = preg_replace_callback('/(^|>)([^<>]*\p{L}[^<>]*)(?=<|$)/u', function ($m) use ($lang) {
                $raw = $m[2];
                $plain = html_entity_decode(trim($raw), ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $new = self::text($plain, $lang);

                return $new === $plain ? $m[0] : $m[1].str_replace(trim($raw), e($new), $raw);
            }, $part);
            $part = preg_replace_callback('/(\s(?:aria-label|title|placeholder|alt|data-kl-tooltip|data-title|data-name|data-detail|data-wb-[a-z-]+|data-kl-match-message|data-kl-placeholder|data-empty|data-kl-suggestion)=")([^"]*)"/u', function ($m) use ($lang) {
                $plain = html_entity_decode($m[2], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                $new = self::text($plain, $lang);

                return $new === $plain ? $m[0] : $m[1].e($new).'"';
            }, $part);
            $out .= $part;
        }

        return $out;
    }

    /** The example's Blade code with its quoted strings and texts translated (it matches the preview). */
    public static function translateSource(string $code, string $lang): string
    {
        if ($lang === 'pt-BR') {
            return $code;
        }
        $code = preg_replace_callback('/>(\s*)([^<>{}@\n]+?)(\s*)</u', fn ($m) => '>'.$m[1].self::text($m[2], $lang).$m[3].'<', $code);
        $code = preg_replace_callback('/"([^"\n]+)"/u', fn ($m) => '"'.str_replace('"', '&quot;', self::text($m[1], $lang)).'"', $code);

        return preg_replace_callback("/'([^'\\n]+)'/u", fn ($m) => "'".str_replace("'", "\\'", self::text($m[1], $lang))."'", $code);
    }
}
