<?php

namespace Celke\Kole;

/**
 * Video addresses for the video-player (same rules as kole-react's `vimeoPlayerUrl`).
 */
class Video
{
    private const VIMEO_PLAYER = 'https://player.vimeo.com';

    /** Whether `$src` is a vimeo.com address (the player's included). */
    public static function isVimeo(mixed $src): bool
    {
        return is_string($src) && preg_match('~^(https?:)?//([^/]+\.)?vimeo\.com/~i', trim($src)) === 1;
    }

    /**
     * Address of Vimeo's player for `$src`: `https://vimeo.com/123456789` (and `/abc123def` of a
     * private link), `https://vimeo.com/channels/x/123456789`, the number alone, or the player's
     * own address (kept as it is). Another http(s) or relative address is kept as it is too (a
     * page that speaks the player's messages, e.g. a stand-in in tests). `null` when there's
     * nothing to play or the address isn't safe.
     */
    public static function vimeoPlayerUrl(?string $src): ?string
    {
        $text = trim((string) $src);
        if ($text === '') {
            return null;
        }
        if (preg_match('/^\d+$/', $text)) {
            return self::VIMEO_PLAYER.'/video/'.$text.'?dnt=1';
        }
        $url = Url::image($text); // http(s) or relative only
        if ($url === null) {
            return null;
        }
        $host = strtolower((string) parse_url(str_starts_with($url, '//') ? 'https:'.$url : $url, PHP_URL_HOST));
        if ($host === 'player.vimeo.com' || ! preg_match('/(^|\.)vimeo\.com$/', $host)) {
            return $url;
        }
        $parts = array_values(array_filter(explode('/', (string) parse_url($url, PHP_URL_PATH)), 'strlen'));
        $at = null;
        foreach ($parts as $i => $part) {
            if (preg_match('/^\d+$/', $part)) {
                $at = $i;
                break;
            }
        }
        if ($at === null) {
            return null;
        }
        parse_str((string) parse_url($url, PHP_URL_QUERY), $query);
        $next = $parts[$at + 1] ?? '';
        $hash = is_string($query['h'] ?? null) ? $query['h'] : (preg_match('/^[0-9a-f]{6,}$/i', $next) ? $next : null);
        $params = $hash !== null ? ['h' => $hash, 'dnt' => 1] : ['dnt' => 1];

        return self::VIMEO_PLAYER.'/video/'.$parts[$at].'?'.http_build_query($params);
    }
}
