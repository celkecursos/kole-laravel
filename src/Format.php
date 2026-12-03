<?php

namespace Celke\Kole;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

/**
 * Formatting used by the components in the app's language (pt-BR, en, es), the same output as
 * kole-react's `formatCurrency`, `formatPercent` and dates (without depending on ext-intl).
 */
class Format
{
    /** The typographic minus sign (U+2212), as in kole-react. */
    public const MINUS = "\u{2212}";

    /** Non-breaking space between the currency symbol and the value. */
    public const NBSP = "\u{00A0}";

    /** Currency symbols as Intl writes them in pt-BR. */
    public const SYMBOLS = [
        'BRL' => 'R$', 'USD' => 'US$', 'EUR' => '€', 'GBP' => '£', 'JPY' => 'JP¥', 'CAD' => 'CA$', 'AUD' => 'AU$',
        'CNY' => 'CN¥', 'MXN' => 'MX$', 'CHF' => 'CHF', 'ARS' => 'ARS', 'CLP' => 'CLP', 'PYG' => 'PYG', 'UYU' => 'UYU',
    ];

    /** The component language: pt-BR, en or es (from the app's locale). */
    public static function language(): string
    {
        return Language::current();
    }

    /** `1234.5` → `1.234,5` in pt-BR/es, `1,234.5` in en (between `$min` and `$max` decimals). */
    public static function number(float|int $value, int $min = 0, ?int $max = null): string
    {
        $max ??= $min;
        [$dec, $thousands] = self::separators();
        $text = number_format(abs($value), $max, $dec, $thousands);
        if ($max > $min && str_contains($text, $dec)) {
            [$int, $fraction] = explode($dec, $text);
            $fraction = str_pad(rtrim($fraction, '0'), $min, '0');
            $text = $fraction === '' ? $int : $int.$dec.$fraction;
        }

        return ($value < 0 && self::digits($text) !== 0 ? '-' : '').$text;
    }

    /** Currency symbol as in pt-BR: `BRL` → `R$`, `USD` → `US$`, `EUR` → `€`… (unknown: the code). */
    public static function symbol(string $currency): string
    {
        $currency = strtoupper($currency);

        return self::SYMBOLS[$currency] ?? $currency;
    }

    /**
     * `1234.5` → `R$ 1.234,50` · `-80` → `−R$ 80,00` · `sign`: `+R$ 10,00` ·
     * `compact`: `R$ 12,4 mil` · `R$ 1,2 mi`. `currency`: ISO 4217 code (`USD` → `US$ 10,00`).
     * In en: `R$1,234.50`, `$80.00`; in es: `1.234,50 R$`.
     */
    public static function currency(float|int $value, bool $sign = false, bool $compact = false, bool $cents = true, bool $noSymbol = false, string $currency = 'BRL'): string
    {
        $abs = abs($value);
        if ($compact) {
            [$div, $power] = match (true) {
                $abs >= 1e12 => [1e12, 3],
                $abs >= 1e9 => [1e9, 2],
                $abs >= 1e6 => [1e6, 1],
                $abs >= 1e3 => [1e3, 0],
                default => [1, null],
            };
            $number = self::number($abs / $div, 0, 1).($power === null ? '' : self::compactSuffix($power));
        } else {
            $number = self::number($abs, $cents ? 2 : 0);
        }
        $lang = self::language();
        $symbol = self::symbol($currency);
        $text = match (true) {
            $noSymbol => $number,
            $lang === 'en' => (strtoupper($currency) === 'USD' ? '$' : $symbol).$number,
            $lang === 'es' => $number.self::NBSP.$symbol,
            default => $symbol.self::NBSP.$number,
        };
        $zero = self::digits($number) === 0;
        if ($value < 0 && ! $zero) {
            return self::MINUS.$text;
        }

        return $sign && $value > 0 && ! $zero ? '+'.$text : $text;
    }

    /** `12.5` → `12,5%` (en: `12.5%`) · `-3` → `−3,0%`. */
    public static function percent(float|int $value, int $decimals = 1, bool $sign = false): string
    {
        $text = self::number(abs($value), $decimals).'%';
        $zero = self::digits($text) === 0;
        if ($value < 0 && ! $zero) {
            return self::MINUS.$text;
        }

        return $sign && $value > 0 && ! $zero ? '+'.$text : $text;
    }

    /**
     * A money amount typed in a form (`1.234,56`, `1234.56`, `R$ 1.234,56`) as a number, or `null`.
     * The last `,` or `.` followed by 1–2 digits is the decimal separator.
     */
    public static function parseCurrency(mixed $value): ?float
    {
        if (is_int($value) || is_float($value)) {
            return (float) $value;
        }
        $text = preg_replace('/[^\d,.\-]/', '', (string) $value);
        if ($text === '' || $text === '-') {
            return null;
        }
        $negative = str_starts_with($text, '-');
        $text = ltrim($text, '-');
        if (preg_match('/^(.*)[,.](\d{1,2})$/', $text, $m)) {
            $text = preg_replace('/\D/', '', $m[1]).'.'.$m[2];
        } else {
            $text = preg_replace('/\D/', '', $text);
        }
        if ($text === '' || $text === '.') {
            return null;
        }

        return ($negative ? -1 : 1) * (float) $text;
    }

    /** A date (Carbon, DateTime, string or timestamp) in the app's language. `null` when empty or invalid. */
    public static function date(mixed $value): ?CarbonInterface
    {
        if ($value === null || $value === '') {
            return null;
        }
        try {
            return Carbon::parse($value)->locale(app()->getLocale());
        } catch (\Throwable) {
            return null;
        }
    }

    /** `Sábado, 29 de novembro de 2026` · `Saturday, November 29, 2026` · `Sábado, 29 de noviembre de 2026`. */
    public static function fullDate(mixed $value): string
    {
        $date = self::date($value);
        if (! $date) {
            return '';
        }
        $text = $date->isoFormat(self::language() === 'en' ? 'dddd, MMMM D, YYYY' : 'dddd, D [de] MMMM [de] YYYY');

        return mb_strtoupper(mb_substr($text, 0, 1)).mb_substr($text, 1);
    }

    /** Good morning (5h–12h) · good afternoon (12h–18h) · good evening, in the app's language. */
    public static function greeting(mixed $now = null): string
    {
        $h = (int) (self::date($now ?? 'now')?->format('G') ?? 0);
        $key = $h >= 5 && $h < 12 ? 'goodMorning' : ($h >= 12 && $h < 18 ? 'goodAfternoon' : 'goodEvening');

        return (string) __('kole::messages.time.'.$key);
    }

    /** First letter of the first and last words: `Gabrielly Ribeiro da Silva` → `GS`. */
    public static function initials(?string $name): string
    {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        return $parts ? mb_strtoupper(mb_substr($parts[0], 0, 1).(count($parts) > 1 ? mb_substr(end($parts), 0, 1) : '')) : '';
    }

    /** First and last name: `gabrielly ribeiro da silva` → `Gabrielly Silva`. */
    public static function shortName(?string $name): string
    {
        $parts = preg_split('/\s+/u', trim((string) $name), -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $parts = array_map(fn ($p) => mb_convert_case(mb_strtolower($p), MB_CASE_TITLE), $parts);

        return count($parts) > 1 ? $parts[0].' '.end($parts) : ($parts[0] ?? '');
    }

    /** [decimal, thousands] of the language. */
    private static function separators(): array
    {
        return self::language() === 'en' ? ['.', ','] : [',', '.'];
    }

    /** Suffix of the compact form: 0 = thousand, 1 = million, 2 = billion, 3 = trillion. */
    private static function compactSuffix(int $power): string
    {
        return match (self::language()) {
            'en' => ['K', 'M', 'B', 'T'][$power],
            'es' => [' mil', ' M', ' mil M', ' B'][$power],
            default => [' mil', ' mi', ' bi', ' tri'][$power],
        };
    }

    private static function digits(string $text): int
    {
        return (int) preg_replace('/\D/', '', $text);
    }
}
