<?php

namespace Celke\Kole;

/**
 * The languages of the components (the same as kole-react's: pt-BR, en, es) and the link between
 * kole's codes (`pt-BR`) and Laravel's locales (`pt_BR`).
 */
class Language
{
    /** kole code => Laravel locale. */
    public const LOCALES = ['pt-BR' => 'pt_BR', 'en' => 'en', 'es' => 'es'];

    /** Query parameter that switches the language (the picker's links). */
    public const PARAM = 'kl-language';

    /** Session key that keeps the choice. */
    public const SESSION = 'kole.language';

    /** The kole code of the app's current locale (`pt_BR` → `pt-BR`; unknown → `en`). */
    public static function current(): string
    {
        $locale = str_replace('-', '_', app()->getLocale());
        $code = array_search($locale, self::LOCALES, true);
        if ($code === false) {
            $code = array_search(strtolower(substr($locale, 0, 2)), self::LOCALES, true);
        }

        return $code === false ? 'en' : $code;
    }

    /** `pt-BR`, `pt_BR`, `pt` → `pt-BR`; anything else → null. */
    public static function normalize(?string $value): ?string
    {
        if ($value === null || $value === '') {
            return null;
        }
        $value = str_replace('_', '-', $value);
        foreach (array_keys(self::LOCALES) as $code) {
            if (strcasecmp($code, $value) === 0) {
                return $code;
            }
        }
        $short = strtolower(substr($value, 0, 2));
        foreach (array_keys(self::LOCALES) as $code) {
            if (strtolower(substr($code, 0, 2)) === $short) {
                return $code;
            }
        }

        return null;
    }

    /** The language's name in that language ("Português", "English", "Español"). */
    public static function name(string $code): string
    {
        return (string) __('kole::messages.language.name', [], self::LOCALES[$code] ?? 'en');
    }

    /** The current URL with ?kl-language=<code> (the picker's link). */
    public static function url(string $code): string
    {
        $request = request();

        return $request->fullUrlWithQuery([self::PARAM => $code]);
    }
}
