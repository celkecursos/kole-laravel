<?php

namespace Celke\Kole;

use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

/**
 * Report period (kole-react's utils/period.ts): month, quarter, year or a custom range, with
 * `Y-m-d` dates. <x-kole::period-navigator> shows it; the controller reads it from the request:
 *
 *     $period = Period::fromRequest($request);          // ?period=month&from=2026-11-01&until=2026-11-30
 *     Order::whereBetween('date', [$period['from'], $period['until']])->get();
 *
 * @phpstan-type PeriodArray array{type: string, from: string, until: string}
 */
class Period
{
    public const TYPES = ['month', 'quarter', 'year', 'custom'];

    /** The month, quarter or year containing `$date` (default: today). */
    public static function of(string $type, CarbonImmutable|string|null $date = null): array
    {
        $d = $date instanceof CarbonImmutable ? $date : CarbonImmutable::parse($date ?? 'today');
        $month = $type === 'year' ? 1 : ($type === 'quarter' ? intdiv($d->month - 1, 3) * 3 + 1 : $d->month);
        $months = $type === 'year' ? 12 : ($type === 'quarter' ? 3 : 1);
        $from = $d->setDate($d->year, $month, 1)->startOfDay();

        return ['type' => $type, 'from' => $from->toDateString(), 'until' => $from->addMonthsNoOverflow($months)->subDay()->toDateString()];
    }

    /** Moves `$steps` periods (a custom one moves by its own size: 10 days → the next 10). */
    public static function shift(array $p, int $steps): array
    {
        $from = CarbonImmutable::parse($p['from']);
        if ($p['type'] === 'custom') {
            $days = $from->diffInDays(CarbonImmutable::parse($p['until'])) + 1;
            $newFrom = $from->addDays((int) ($days * $steps));

            return ['type' => 'custom', 'from' => $newFrom->toDateString(), 'until' => $newFrom->addDays((int) $days - 1)->toDateString()];
        }
        $months = $p['type'] === 'year' ? 12 : ($p['type'] === 'quarter' ? 3 : 1);

        return self::of($p['type'], $from->startOfMonth()->addMonthsNoOverflow($months * $steps));
    }

    /** "November 2026" · "Q3 2026" · "2026" · "Nov 5 – Nov 14, 2026" (in the app's language). `$short` drops this year. */
    public static function label(array $p, bool $short = false, ?CarbonImmutable $now = null): string
    {
        $locale = app()->getLocale();
        $from = CarbonImmutable::parse($p['from'])->locale($locale);
        $until = CarbonImmutable::parse($p['until'])->locale($locale);
        $year = $from->year;
        $sameYear = $short && $year === ($now ?? CarbonImmutable::today())->year;
        $t = fn (string $key, array $v) => (string) __('kole::messages.period.'.$key, $v);
        $dayMonth = fn (CarbonImmutable $d) => str_starts_with($locale, 'en') ? $d->translatedFormat('M j') : $d->translatedFormat('j \d\e M');

        return match ($p['type']) {
            'year' => (string) $year,
            'month' => $sameYear ? $from->translatedFormat('F') : $t('monthYear', ['month' => $from->translatedFormat('F'), 'year' => $year]),
            'quarter' => $t($sameYear ? 'quarterN' : 'quarterYear', ['n' => intdiv($from->month - 1, 3) + 1, 'year' => $year]),
            default => $p['from'] === $p['until']
                ? $t('dayYear', ['day' => $dayMonth($from), 'year' => $year])
                : $t('range', [
                    'from' => $year === $until->year ? $dayMonth($from) : $t('dayYear', ['day' => $dayMonth($from), 'year' => $year]),
                    'until' => $t('dayYear', ['day' => $dayMonth($until), 'year' => $until->year]),
                ]),
        };
    }

    /** The default shortcuts: this month, last month, this quarter, this year, last year. */
    public static function shortcuts(?CarbonImmutable $now = null): array
    {
        $now ??= CarbonImmutable::today();

        return [
            ['label' => __('kole::messages.period.thisMonth'), 'period' => self::of('month', $now)],
            ['label' => __('kole::messages.period.lastMonth'), 'period' => self::shift(self::of('month', $now), -1)],
            ['label' => __('kole::messages.period.thisQuarter'), 'period' => self::of('quarter', $now)],
            ['label' => __('kole::messages.period.thisYear'), 'period' => self::of('year', $now)],
            ['label' => __('kole::messages.period.lastYear'), 'period' => self::shift(self::of('year', $now), -1)],
        ];
    }

    /** The period in the request (`period`, `from`, `until`), or `$default` (this month). */
    public static function fromRequest(Request $request, string $prefix = '', ?array $default = null): array
    {
        $type = (string) $request->query($prefix.'period', '');
        $from = (string) $request->query($prefix.'from', '');
        $until = (string) $request->query($prefix.'until', '');
        $date = fn (string $v) => preg_match('/^\d{4}-\d{2}-\d{2}$/', $v) && checkdate((int) substr($v, 5, 2), (int) substr($v, 8, 2), (int) substr($v, 0, 4));
        if (in_array($type, ['month', 'quarter', 'year'], true) && $date($from)) {
            return self::of($type, $from);
        }
        if ($type === 'custom' && $date($from) && $date($until) && $from <= $until) {
            return ['type' => 'custom', 'from' => $from, 'until' => $until];
        }

        return $default ?? self::of('month');
    }

    /** The query string of a period (to build the links). */
    public static function query(array $p, string $prefix = ''): array
    {
        return [$prefix.'period' => $p['type'], $prefix.'from' => $p['from'], $prefix.'until' => $p['until']];
    }
}
