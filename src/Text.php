<?php

namespace Celke\Kole;

use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Support\Str;

/**
 * Text helpers for documents and screens — the same rules as kole-react's utils (text.ts,
 * dates.ts, time.ts, entity.ts): lists, amounts in words, names, Brazilian dates, relative
 * time and screen titles. Numbers and amounts in words follow Portuguese rules (Brazilian
 * documents) and don't change with the language.
 */
class Text
{
    private const UNITS = ['', 'um', 'dois', 'três', 'quatro', 'cinco', 'seis', 'sete', 'oito', 'nove'];

    private const TEENS = ['dez', 'onze', 'doze', 'treze', 'quatorze', 'quinze', 'dezesseis', 'dezessete', 'dezoito', 'dezenove'];

    private const TENS = ['', '', 'vinte', 'trinta', 'quarenta', 'cinquenta', 'sessenta', 'setenta', 'oitenta', 'noventa'];

    private const HUNDREDS = ['', 'cento', 'duzentos', 'trezentos', 'quatrocentos', 'quinhentos', 'seiscentos', 'setecentos', 'oitocentos', 'novecentos'];

    private const SCALES = [['', ''], ['mil', 'mil'], ['milhão', 'milhões'], ['bilhão', 'bilhões'], ['trilhão', 'trilhões']];

    /** `['A','B','C']` → `A, B e C` (en: `A, B, and C` · es: `A, B y C`). */
    public static function joinList(array $items, ?string $language = null): string
    {
        $l = array_values(array_filter(array_map(fn ($i) => trim((string) $i), $items), fn ($i) => $i !== ''));
        if (count($l) <= 1) {
            return $l[0] ?? '';
        }
        $language ??= Language::current();
        $last = array_pop($l);
        if ($language === 'en') {
            return count($l) === 1 ? "{$l[0]} and {$last}" : implode(', ', $l).", and {$last}";
        }

        return implode(', ', $l).($language === 'es' ? ' y ' : ' e ').$last;
    }

    /** Whole number in words (decimals dropped): `1500` → `mil e quinhentos`. */
    public static function numberToWords(int|float $number): string
    {
        $n = (int) $number;
        if ($n === 0) {
            return 'zero';
        }
        if ($n < 0) {
            return 'menos '.self::numberToWords(-$n);
        }
        $groups = [];
        while ($n > 0) {
            $groups[] = $n % 1000;
            $n = intdiv($n, 1000);
        }
        $lastIndex = null;
        foreach ($groups as $i => $g) {
            if ($g > 0) {
                $lastIndex = $i;
                break;
            }
        }
        $parts = [];
        for ($i = count($groups) - 1; $i >= 0; $i--) {
            $g = $groups[$i];
            if (! $g) {
                continue;
            }
            $text = self::group($g);
            // "mil", not "um mil"; "um milhão" / "dois milhões"
            if ($i === 1) {
                $text = $g === 1 ? 'mil' : "{$text} mil";
            } elseif ($i > 1) {
                $text = $text.' '.($g === 1 ? self::SCALES[$i][0] : self::SCALES[$i][1]);
            }
            $withAnd = $parts && $i === $lastIndex && ($g < 100 || $g % 100 === 0);
            $parts[] = $withAnd ? "e {$text}" : $text;
        }

        return implode(' ', $parts);
    }

    /** Amount in reais in words: `1500.5` → `mil e quinhentos reais e cinquenta centavos`. */
    public static function currencyToWords(int|float $value): string
    {
        $total = (int) round(abs($value) * 100);
        $whole = intdiv($total, 100);
        $cents = $total % 100;
        if (! $whole && ! $cents) {
            return 'zero reais';
        }
        $parts = [];
        if ($whole) {
            // "dois milhões de reais", but "quinhentos mil reais"
            $de = $whole >= 1_000_000 && $whole % 1_000_000 === 0 ? ' de' : '';
            $parts[] = self::numberToWords($whole).$de.' '.($whole === 1 ? 'real' : 'reais');
        }
        if ($cents) {
            $parts[] = self::numberToWords($cents).' '.($cents === 1 ? 'centavo' : 'centavos');
        }
        $text = implode(' e ', $parts);

        return $value < 0 ? "menos {$text}" : $text;
    }

    /** Name in title case: `GABRIELLY RIBEIRO` → `Gabrielly Ribeiro`. */
    public static function properName(?string $value): string
    {
        $words = preg_split('/\s+/u', mb_strtolower(trim((string) $value)), -1, PREG_SPLIT_NO_EMPTY);

        return implode(' ', array_map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)).mb_substr($w, 1), $words));
    }

    /** Without accents and lowercase — the comparison behind every search: `Educação` → `educacao`. */
    public static function normalize(?string $value): string
    {
        return mb_strtolower(Str::ascii((string) $value));
    }

    /** `dd/mm/yyyy` → date, or null when the date doesn't exist (`31/02/2026`). */
    public static function parseBrDate(?string $value): ?CarbonImmutable
    {
        if (! preg_match('#^(\d{2})/(\d{2})/(\d{4})$#', trim((string) $value), $m) || ! checkdate((int) $m[2], (int) $m[1], (int) $m[3])) {
            return null;
        }

        return CarbonImmutable::create((int) $m[3], (int) $m[2], (int) $m[1]);
    }

    /** "just now", "5 min ago", "yesterday", "3 days ago", "in 10 min", "tomorrow"… in the app's language. */
    public static function relativeTime(mixed $value, mixed $now = null): string
    {
        $d = Format::date($value);
        $now = Format::date($now) ?? now();
        if (! $d) {
            return '';
        }
        $seconds = $now->getTimestamp() - $d->getTimestamp();
        $past = $seconds >= 0;
        $abs = abs($seconds);
        $t = fn (string $k, array $r = []) => __('kole::messages.time.'.$k, $r);
        $fmt = fn (string $amount) => $t($past ? 'past' : 'future', ['amount' => $amount]);
        if ($abs < 60) {
            return $t('now');
        }
        if ($abs < 3600) {
            return $fmt(intdiv($abs, 60).' '.$t('minutes'));
        }
        if ($abs < 86400) {
            return $fmt(intdiv($abs, 3600).' '.$t('hours'));
        }
        $days = (int) abs($d->copy()->startOfDay()->diffInDays($now->copy()->startOfDay(), false));
        if ($days <= 1) {
            return $t($past ? 'yesterday' : 'tomorrow');
        }
        $choice = fn (string $k, int $n) => trans_choice('kole::messages.time.'.$k, $n, ['n' => $n]);
        if ($days < 30) {
            return $fmt($choice('days', $days));
        }
        $months = intdiv($days, 30);

        return $fmt($months < 12 ? $choice('months', $months) : $choice('years', intdiv($days, 365)));
    }

    /**
     * Screen title, verb + noun without an article: `entityTitle('veículo', 'create')` → `Novo veículo`
     * (the verb in the app's language). An entity array may declare the whole phrase of a mode:
     * `['name' => 'contrato', 'create' => 'Firmar contrato']`. Modes: create · edit · view.
     */
    public static function entityTitle(string|array $entity, string $mode): string
    {
        $e = is_string($entity) ? ['name' => $entity] : $entity;
        $declared = trim((string) ($e[$mode] ?? ''));

        return $declared !== '' ? $declared : trim(__('kole::messages.entity.'.$mode).' '.($e['name'] ?? ''));
    }

    /** Replaces `\ / : * ? " < > |` with `-` and collapses spaces — a safe name for a download. */
    public static function fileName(?string $text): string
    {
        return trim(preg_replace('/\s+/u', ' ', preg_replace('#[\\\\/:*?"<>|]#', '-', (string) $text)));
    }

    /** 1 to 999 in words. */
    private static function group(int $n): string
    {
        if ($n === 100) {
            return 'cem';
        }
        $c = intdiv($n, 100);
        $rest = $n % 100;
        $parts = [];
        if ($c) {
            $parts[] = self::HUNDREDS[$c];
        }
        if ($rest >= 10 && $rest < 20) {
            $parts[] = self::TEENS[$rest - 10];
        } else {
            $d = intdiv($rest, 10);
            $u = $rest % 10;
            if ($d) {
                $parts[] = self::TENS[$d];
            }
            if ($u) {
                $parts[] = self::UNITS[$u];
            }
        }

        return implode(' e ', $parts);
    }
}
