<?php

namespace Celke\Kole;

use Carbon\CarbonImmutable;

/**
 * Deadlines (kole-react's utils/time.ts dueStatus/shortDate): overdue, today, soon or on time,
 * with the short label and the description for screen readers, in the app's language.
 */
class Due
{
    /** @return array{status: string, days: int, label: string, description: string} */
    public static function status(mixed $due, mixed $now = null, int $soonDays = 2): array
    {
        $d = CarbonImmutable::parse($due)->startOfDay();
        $today = ($now ? CarbonImmutable::parse($now) : CarbonImmutable::today())->startOfDay();
        $days = (int) round(($d->getTimestamp() - $today->getTimestamp()) / 86400);
        $date = self::numeric($d);
        $t = fn (string $key, array $v = []) => (string) __('kole::messages.time.'.$key, $v);
        $amount = fn (int $n) => trans_choice('kole::messages.time.days', $n, ['n' => $n]);
        if ($days < 0) {
            $when = $days === -1 ? $t('yesterday') : $t('past', ['amount' => $amount(-$days)]);

            return ['status' => 'overdue', 'days' => $days, 'label' => $t('overdue'), 'description' => $t('wasDue', ['when' => $when, 'date' => $date])];
        }
        if ($days === 0) {
            return ['status' => 'today', 'days' => 0, 'label' => $t('today'), 'description' => $t('dueToday', ['date' => $date])];
        }
        $label = $days === 1 ? $t('tomorrowLabel') : self::short($d, $today);
        $when = $days === 1 ? $t('tomorrow') : $t('future', ['amount' => $amount($days)]);

        return ['status' => $days <= $soonDays ? 'soon' : 'on-time', 'days' => $days, 'label' => $label, 'description' => $t('due', ['when' => $when, 'date' => $date])];
    }

    /** `13/11` in the same year as `$now`; `13/11/2025` in another (`11/13` in English). */
    public static function short(mixed $value, mixed $now = null): string
    {
        $d = CarbonImmutable::parse($value);
        $sameYear = $d->year === ($now ? CarbonImmutable::parse($now) : CarbonImmutable::today())->year;
        $en = Format::language() === 'en';

        return $d->format(($en ? 'm/d' : 'd/m').($sameYear ? '' : '/Y'));
    }

    /** `13/11/2026` · `11/13/2026` (en). */
    public static function numeric(mixed $value): string
    {
        return CarbonImmutable::parse($value)->format(Format::language() === 'en' ? 'm/d/Y' : 'd/m/Y');
    }
}
