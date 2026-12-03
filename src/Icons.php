<?php

namespace Celke\Kole;

/**
 * Lucide SVG icons by name (https://lucide.dev/icons), the same as
 * kole-react. Only registered ones are drawn: an unknown name renders
 * no HTML at all.
 */
class Icons
{
    /** @var array<string, string>|null name => inner content of the <svg> */
    private static ?array $icons = null;

    /**
     * Adds or replaces icons: `Icons::register(['rocket' => '<path d="…"/>'])`.
     * The value is the content inside the <svg> (viewBox 0 0 24 24) and is printed
     * unescaped: register only SVG from your own code, never user text.
     *
     * @param  array<string, string>  $icons
     */
    public static function register(array $icons): void
    {
        self::load();
        foreach ($icons as $name => $svg) {
            self::$icons[self::normalize((string) $name)] = (string) $svg;
        }
    }

    public static function exists(?string $name): bool
    {
        return $name !== null && isset(self::load()[self::normalize($name)]);
    }

    /** @return list<string> */
    public static function names(): array
    {
        return array_keys(self::load());
    }

    /**
     * The ready <svg>, or `''` if the name isn't registered.
     */
    public static function svg(?string $name, string $cls = '', bool $rotate = false): string
    {
        if ($name === null || $name === '') {
            return '';
        }

        $content = self::load()[self::normalize($name)] ?? null;
        if ($content === null) {
            return '';
        }

        $classes = trim('kl-ic '.($rotate ? 'kl-ic--rotate ' : '').$cls);

        return '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none"'
            .' stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"'
            .' class="'.e($classes).'" aria-hidden="true" focusable="false">'.$content.'</svg>';
    }

    /** Back to the original set (useful in tests). */
    public static function reset(): void
    {
        self::$icons = null;
    }

    /** @return array<string, string> */
    private static function load(): array
    {
        return self::$icons ??= require __DIR__.'/../resources/icons/lucide.php';
    }

    private static function normalize(string $name): string
    {
        return strtolower(trim($name));
    }

    /** 0.x method names (`registrar`, `existe`…): same methods, until 2.0. */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        return static::{Legacy::method(static::class, $name)}(...$arguments);
    }
}
