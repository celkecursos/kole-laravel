<?php

namespace Celke\Kole;

/**
 * An attachment's metadata (kole-react's Attachment): name, size (bytes), MIME type, URL and
 * thumbnail. Used by file-viewer, attachment-field and photo.
 */
class Attachment
{
    /** @return array{name: string, size: int, type: string, url: ?string, thumbnail: ?string} */
    public static function normalize(mixed $file): array
    {
        if (is_string($file)) {
            $file = ['url' => $file];
        }
        $file = (array) $file;

        return [
            'name' => (string) ($file['name'] ?? ''),
            'size' => (int) ($file['size'] ?? 0),
            'type' => (string) ($file['type'] ?? ''),
            'url' => Url::image($file['url'] ?? null) ?? self::relative($file['url'] ?? null),
            'thumbnail' => Url::image($file['thumbnail'] ?? null),
        ];
    }

    /** `1536` → `1.5 KB` (one decimal below 10), like kole-react's formatBytes. */
    public static function bytes(int $bytes): string
    {
        if ($bytes <= 0) {
            return '0 B';
        }
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $v = $bytes;
        $i = 0;
        while ($v >= 1024 && $i < count($units) - 1) {
            $v /= 1024;
            $i++;
        }
        if ($i === 0) {
            return $v.' B';
        }

        return ($v < 10 ? number_format($v, 1, '.', '') : (string) round($v)).' '.$units[$i];
    }

    /** image · pdf · video · audio · other, by MIME type and, failing that, the extension. */
    public static function kind(string $type, string $name = ''): string
    {
        $t = strtolower($type);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return match (true) {
            str_starts_with($t, 'image/') || preg_match('/^(png|jpe?g|gif|webp|svg|bmp|avif)$/', $ext) => 'image',
            $t === 'application/pdf' || $ext === 'pdf' => 'pdf',
            str_starts_with($t, 'video/') || preg_match('/^(mp4|webm|ogv|mov|mkv|avi)$/', $ext) => 'video',
            str_starts_with($t, 'audio/') || preg_match('/^(mp3|wav|ogg|m4a|aac|flac)$/', $ext) => 'audio',
            default => 'other',
        };
    }

    /** Lucide icon by document family. */
    public static function icon(string $type, string $name = ''): string
    {
        $kind = self::kind($type, $name);
        $t = strtolower($type);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));

        return match (true) {
            $kind === 'image' => 'image',
            $kind === 'pdf' => 'file-text',
            $kind === 'video' => 'video',
            $kind === 'audio' => 'volume-2',
            str_contains($t, 'word') || (bool) preg_match('/^docx?$/', $ext) => 'file-type',
            str_contains($t, 'excel') || str_contains($t, 'spreadsheet') || (bool) preg_match('/^(xlsx?|csv)$/', $ext) => 'file-spreadsheet',
            str_contains($t, 'zip') || str_contains($t, 'compressed') || (bool) preg_match('/^(zip|rar|7z)$/', $ext) => 'package',
            default => 'file',
        };
    }

    /** `#` (no real file yet) or another scheme stays out; a path on the site is fine. */
    private static function relative(?string $url): ?string
    {
        $url = trim((string) $url);

        return $url !== '' && $url !== '#' && str_starts_with($url, '/') && ! str_starts_with($url, '//') ? $url : ($url === '#' ? '#' : null);
    }
}
