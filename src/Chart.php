<?php

namespace Celke\Kole;

use Carbon\CarbonImmutable;

/**
 * What the charts' Blade side needs (the drawing is resources/js/charts.js): the values of the
 * "view data" table and the X-axis labels, formatted like kole-react's scales.ts.
 */
class Chart
{
    private const MONTHS_PT = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];

    /** `1.234,5 mm` · "no data". `$axis['format']`: currency · currencyWhole · currencyCompact · percent · integer. */
    public static function value(mixed $v, ?array $axis = null, bool $withUnit = true): string
    {
        if (! is_int($v) && ! is_float($v)) {
            return (string) __('kole::messages.chart.noValue');
        }
        $text = match ($axis['format'] ?? null) {
            'currency' => Format::currency($v),
            'currencyWhole' => Format::currency($v, cents: false),
            'currencyCompact' => Format::currency($v, compact: true),
            'percent' => Format::number($v, 0, 1).'%',
            'integer' => Format::number($v, 0),
            default => Format::number($v, 0, 2),
        };

        return $withUnit && ! empty($axis['unit']) ? $text.' '.$axis['unit'] : $text;
    }

    /** The full label of each X value (the table's first column and the details box). */
    public static function xLabels(array $values, array $xAxis): array
    {
        if (($xAxis['type'] ?? 'category') !== 'date') {
            return array_map(fn ($v) => is_float($v) || is_int($v) ? Format::number($v, 0, 2) : (string) $v, $values);
        }
        $dates = array_map(fn ($v) => $v === null || $v === '' ? null : CarbonImmutable::parse(strlen((string) $v) === 7 ? $v.'-01' : $v), $values);
        $valid = array_values(array_filter($dates));
        $smallest = PHP_INT_MAX;
        $ts = array_map(fn ($d) => $d->getTimestamp(), $valid);
        sort($ts);
        for ($i = 1; $i < count($ts); $i++) {
            if ($ts[$i] > $ts[$i - 1]) {
                $smallest = min($smallest, $ts[$i] - $ts[$i - 1]);
            }
        }
        $days = $smallest / 86400;
        $g = $smallest === PHP_INT_MAX ? 'day' : ($days >= 360 ? 'year' : ($days >= 28 ? 'month' : 'day'));
        $language = Format::language();

        return array_map(function ($d) use ($g, $language) {
            if (! $d) {
                return '';
            }
            if ($g === 'year') {
                return (string) $d->year;
            }
            if ($g === 'month') {
                $month = $language === 'pt-BR' ? self::MONTHS_PT[$d->month - 1] : str_replace('.', '', $d->locale(app()->getLocale())->translatedFormat('M'));

                return $month.'/'.$d->year;
            }

            return Due::numeric($d);
        }, $dates);
    }

    /** Series color by position: `--chart-1`… (or the series' own). */
    public static function color(int $i, ?string $color = null): string
    {
        return $color ?? 'var(--chart-'.(($i % 6) + 1).')';
    }

    /** The legend swatch (line, bar or point). */
    public static function swatch(string $color, string $shape, bool $dashed = false): string
    {
        $c = e($color);
        $inner = match ($shape) {
            'line' => '<line x1="1" y1="5" x2="15" y2="5" stroke="'.$c.'" stroke-width="2.5" stroke-linecap="round"'.($dashed ? ' stroke-dasharray="3 3"' : '').'/>',
            'point' => '<circle cx="8" cy="5" r="4" fill="'.$c.'"/>',
            default => '<rect x="3" y="0" width="10" height="10" rx="2" fill="'.$c.'"/>',
        };

        return '<svg class="kl-chart-swatch" width="16" height="10" viewBox="0 0 16 10" aria-hidden="true">'.$inner.'</svg>';
    }

    /** The texts charts.js shows (in the app's language). */
    public static function messages(): array
    {
        return (array) __('kole::messages.chart');
    }
}
