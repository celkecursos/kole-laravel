<?php

namespace Celke\Kole;

use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;

/**
 * Ties the fields to the Laravel form: `name="address.city"` becomes the
 * `address[city]` attribute, the value comes from `old()` (after a validation
 * error) or from the default, and the error from the session's `$errors`.
 */
class Field
{
    /** `address.city` → `address[city]` (also takes the bracket format). */
    public static function attributeName(?string $name): ?string
    {
        if ($name === null || $name === '' || ! str_contains($name, '.')) {
            return $name;
        }
        $parts = explode('.', $name);

        return array_shift($parts).implode('', array_map(fn ($p) => '['.$p.']', $parts));
    }

    /** `address[city]` or `items[]` → `address.city` / `items` (key of old() and $errors). */
    public static function key(?string $name): ?string
    {
        if ($name === null) {
            return null;
        }

        return trim(str_replace(['[]', '[', ']'], ['', '.', ''], $name), '.');
    }

    public static function id(?string $id, ?string $name): string
    {
        if ($id) {
            return $id;
        }
        if ($name) {
            return 'campo-'.Str::slug(str_replace(['.', '[', ']'], '-', $name));
        }

        return 'campo-'.Str::random(8);
    }

    /** Field value: the submitted one (old) beats the default. */
    public static function value(?string $name, mixed $fallback = null): mixed
    {
        $key = self::key($name);
        if ($key === null || $key === '' || ! app()->bound('session.store')) {
            return $fallback;
        }

        return old($key, $fallback);
    }

    /** First validation error of the field (or `null`). */
    public static function error(?string $name, string $bag = 'default'): ?string
    {
        $key = self::key($name);
        if (! $key || ! app()->bound('session.store')) {
            return null;
        }
        $errorList = session('errors');
        if (! $errorList instanceof ViewErrorBag) {
            return null;
        }

        return $errorList->getBag($bag)->first($key) ?: null;
    }

    /** Was there a submit with errors (old exists)? Tells "unchecked" from "never sent" on a checkbox. */
    public static function submitted(): bool
    {
        return app()->bound('session.store') && session()->hasOldInput();
    }

    /** 0.x method names (`valor`, `erro`…): same methods, until 2.0. */
    public static function __callStatic(string $name, array $arguments): mixed
    {
        return static::{Legacy::method(static::class, $name)}(...$arguments);
    }
}
