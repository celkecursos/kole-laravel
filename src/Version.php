<?php

namespace Celke\Kole;

/**
 * The system version shown at the foot of the sidebar and on the login screen, without
 * editing pages on every release. `config('kole.version')`:
 *
 * - `'auto'` (default): the `version` field of the app's composer.json, then of its
 *   package.json, then the newest git tag (read from .git, no command is run);
 * - any other text: that text (e.g. `KOLE_VERSION=2.3.1` in the .env, set by the deploy);
 * - `null` or `false`: no version.
 *
 * A version starting with a digit gets a `v` (`1.4.0` → `v1.4.0`). The automatic lookup
 * runs once per process.
 */
class Version
{
    private static ?string $auto = null;

    private static bool $resolved = false;

    /** The version to show, or `null`. `$explicit` (a component prop) wins over the config. */
    public static function resolve(mixed $explicit = null): ?string
    {
        $value = $explicit ?? config('kole.version', 'auto');
        if ($value === null || $value === false || $value === '') {
            return null;
        }
        $value = (string) $value;

        return self::format($value === 'auto' ? self::auto() : $value);
    }

    /** Forgets the automatic lookup (tests, or a long-running worker after a deploy). */
    public static function reset(): void
    {
        self::$auto = null;
        self::$resolved = false;
    }

    private static function auto(): ?string
    {
        if (! self::$resolved) {
            self::$auto = self::fromJson(base_path('composer.json'))
                ?? self::fromJson(base_path('package.json'))
                ?? self::fromGit(base_path('.git'));
            self::$resolved = true;
        }

        return self::$auto;
    }

    private static function fromJson(string $file): ?string
    {
        if (! is_file($file)) {
            return null;
        }
        $data = json_decode((string) file_get_contents($file), true);
        $version = is_array($data) ? ($data['version'] ?? null) : null;

        return is_string($version) && $version !== '' ? $version : null;
    }

    /** Newest tag that looks like a version (v1.2.3, 1.2.3), from refs/tags and packed-refs. */
    private static function fromGit(string $dir): ?string
    {
        if (is_file($dir)) {
            // worktree or submodule: ".git" is a file pointing to the real folder
            $pointer = trim((string) file_get_contents($dir));
            if (! str_starts_with($pointer, 'gitdir:')) {
                return null;
            }
            $dir = trim(substr($pointer, 7));
            if (! is_dir($dir)) {
                return null;
            }
            $common = $dir.'/commondir';
            if (is_file($common)) {
                $dir = $dir.'/'.trim((string) file_get_contents($common));
            }
        }
        if (! is_dir($dir)) {
            return null;
        }
        $tags = [];
        if (is_dir($dir.'/refs/tags')) {
            $tags = array_map('basename', glob($dir.'/refs/tags/*') ?: []);
        }
        if (is_file($dir.'/packed-refs')) {
            preg_match_all('#refs/tags/([^\s^]+)$#m', (string) file_get_contents($dir.'/packed-refs'), $m);
            $tags = array_merge($tags, $m[1]);
        }
        $versions = array_values(array_filter(array_unique($tags), fn ($t) => preg_match('/^v?\d+(\.\d+)*([-+].*)?$/', $t)));
        if (! $versions) {
            return null;
        }
        usort($versions, fn ($a, $b) => version_compare(ltrim($b, 'v'), ltrim($a, 'v')));

        return $versions[0];
    }

    private static function format(?string $version): ?string
    {
        $version = trim((string) $version);
        if ($version === '') {
            return null;
        }

        return ctype_digit($version[0]) ? 'v'.$version : $version;
    }
}
