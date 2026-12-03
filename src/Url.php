<?php

namespace Celke\Kole;

/**
 * URL filter for an `href`/`src` that comes from data (menu, profile, database).
 * Blade escapes the HTML, but doesn't stop `javascript:alert(1)` in an href: this
 * filter only lets through relative paths, anchors and the safe schemes.
 */
class Url
{
    private const LINK_SCHEMES = ['http', 'https', 'mailto', 'tel'];

    private const IMAGE_SCHEMES = ['http', 'https'];

    /** Safe URL for a link, or `$fallback` (`#` by default) if refused. */
    public static function link(?string $url, string $fallback = '#'): string
    {
        return self::filter($url, self::LINK_SCHEMES) ?? $fallback;
    }

    /** Safe URL for an image (`src`), or `null` if refused. */
    public static function image(?string $url): ?string
    {
        return self::filter($url, self::IMAGE_SCHEMES);
    }

    /** The URL's path (no domain, query or anchor), starting with `/`. */
    public static function path(?string $url): ?string
    {
        if ($url === null || $url === '' || str_starts_with($url, '#')) {
            return null;
        }
        $path = parse_url($url, PHP_URL_PATH);
        if (! is_string($path) || $path === '') {
            return '/';
        }

        return '/'.trim($path, '/');
    }

    /** @param  list<string>  $schemes */
    private static function filter(?string $url, array $schemes): ?string
    {
        if ($url === null) {
            return null;
        }
        $url = trim($url);
        if ($url === '') {
            return null;
        }

        // the browser ignores control characters and spaces in the scheme ("java\tscript:")
        $compact = preg_replace('/[\x00-\x20\x7F]+/', '', $url) ?? '';
        if (preg_match('/^([a-z][a-z0-9+.\-]*):/i', $compact, $m)) {
            return in_array(strtolower($m[1]), $schemes, true) ? $url : null;
        }

        // no scheme: relative (/x, x, ?q, #a) or "//host" (same scheme as the page)
        return $url;
    }

    /** 0.x method names (`imagem`, `caminho`): same methods, until 2.0. */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        return static::{Legacy::method(static::class, $name)}(...$arguments);
    }
}
