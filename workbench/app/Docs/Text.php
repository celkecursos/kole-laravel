<?php

namespace Workbench\App\Docs;

use Illuminate\Support\Arr;
use Illuminate\Support\HtmlString;

/**
 * kole-react's demo texts (pt-BR) in the workbench pages, the same keys as its `t()`:
 * Text::get('pages.alerts.title'), Text::get('pages.alerts.texts.alert', ['name' => 'x']).
 * In Blade: {{ t('pages.alerts.title') }} and {{ rich('pages.alerts.texts.removesAlertScreen') }}.
 */
class Text
{
    private static ?array $texts = null;

    public static function get(string $key, array $values = []): string
    {
        self::$texts ??= require dirname(__DIR__, 2).'/config/demo-texts.php';
        $lang = \Celke\Kole\Language::LOCALES[\Celke\Kole\Language::current()] ?? 'pt_BR';
        // en/es dictionaries are partial (as in kole-react): what's missing comes in pt-BR
        $text = Arr::get(self::$texts[$lang] ?? [], $key) ?? Arr::get(self::$texts['pt_BR'], $key);
        if (! is_string($text)) {
            return $key;
        }

        return preg_replace_callback('/\{(\w+)\}/', fn ($m) => array_key_exists($m[1], $values) ? (string) $values[$m[1]] : $m[0], $text);
    }

    /**
     * The text with the demo's inline markup (`code`, <strong>, <em>, <kbd>, <br>…) as HTML,
     * the same as kole-react's rich(). Everything else is escaped.
     */
    /** Does the key exist (in any language)? */
    public static function has(string $key): bool
    {
        self::$texts ??= require dirname(__DIR__, 2).'/config/demo-texts.php';

        return is_string(Arr::get(self::$texts['pt_BR'], $key));
    }

    public static function rich(string $key, array $values = []): HtmlString
    {
        return self::markup(self::get($key, $values));
    }

    public static function markup(string $text): HtmlString
    {
        $out = '';
        $end = 0;
        preg_match_all('/`([^`]*)`|<(code|strong|b|em|i|small|kbd|u|s|mark|sub|sup)>(.*?)<\/\2>|<br\s*\/?>/s', $text, $all, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);
        foreach ($all as $m) {
            $out .= e(substr($text, $end, $m[0][1] - $end));
            if (isset($m[1]) && $m[1][1] !== -1) {
                $out .= '<code class="doc-c">'.e($m[1][0]).'</code>';
            } elseif (isset($m[2]) && $m[2][1] !== -1) {
                $out .= "<{$m[2][0]}>".e($m[3][0])."</{$m[2][0]}>";
            } else {
                $out .= '<br>';
            }
            $end = $m[0][1] + strlen($m[0][0]);
        }

        return new HtmlString($out.e(substr($text, $end)));
    }
}
