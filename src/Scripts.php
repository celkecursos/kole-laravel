<?php

namespace Celke\Kole;

use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;

/**
 * The scripts that must run before the first paint (theme and sidebar
 * state). Two modes, in `config('kole.scripts')`:
 *
 * - `inline` (default): the content goes inside the <script>, with the
 *   `Vite::useCspNonce()` nonce when the app uses a CSP with a nonce;
 * - `file`: <script src> to public/vendor/kole/js (after
 *   `vendor:publish --tag=kole-assets`), for a CSP `script-src 'self'` without a nonce.
 *
 * The content is always the package's files, never user data.
 */
class Scripts
{
    private const THEMES = ['system', 'light', 'dark'];

    private const DENSITIES = ['compact', 'comfortable', 'spacious'];

    /** @var array<string, string> */
    private static array $cache = [];

    public static function theme(?string $theme = null, ?string $density = null): HtmlString
    {
        $theme = in_array($theme, self::THEMES, true) ? $theme : self::fallback('kole.theme', self::THEMES, 'system');
        $density = in_array($density, self::DENSITIES, true)
            ? $density
            : self::fallback('kole.density', self::DENSITIES, 'comfortable');

        return self::script('initial-theme.js', ['data-theme' => $theme, 'data-density' => $density]);
    }

    public static function appShell(): HtmlString
    {
        return self::script('app-shell-init.js');
    }

    /** @param  array<string, string>  $data */
    private static function script(string $file, array $data = []): HtmlString
    {
        $attributes = '';
        foreach ($data as $name => $value) {
            $attributes .= ' '.$name.'="'.e($value).'"';
        }

        if (in_array(config('kole.scripts', 'inline'), ['file', 'arquivo'], true)) {
            return new HtmlString('<script src="'.e(asset('vendor/kole/js/'.$file)).'"'.$attributes.'></script>');
        }

        $nonce = Vite::cspNonce();
        if ($nonce) {
            $attributes .= ' nonce="'.e($nonce).'"';
        }
        // without the top comment: it doesn't need to go to every page
        $content = self::$cache[$file] ??= trim((string) preg_replace('#^\s*/\*.*?\*/\s*#s', '', (string) file_get_contents(__DIR__.'/../resources/js/'.$file)));

        return new HtmlString('<script'.$attributes.'>'.$content.'</script>');
    }

    /** @param  list<string>  $valid */
    private static function fallback(string $key, array $valid, string $fallback): string
    {
        $value = config($key);

        return in_array($value, $valid, true) ? $value : $fallback;
    }

    /** 0.x method names (`tema`, `estrutura`): same methods, until 2.0. */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        return static::{Legacy::method(static::class, $name)}(...$arguments);
    }
}
