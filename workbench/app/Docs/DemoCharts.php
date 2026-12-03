<?php

namespace Workbench\App\Docs;

/**
 * The FICTITIOUS, fixed data of /advanced/charts (kole-react's demo/pages/advanced/Charts.tsx): a
 * draw with a fixed seed (mulberry32, the same numbers as the JavaScript), so the page and the
 * visual test always give the same result.
 */
class DemoCharts
{
    private const SEASONAL = [0.86, 0.8, 0.95, 0.93, 1.02, 0.97, 0.99, 1.01, 0.96, 1.04, 1.22, 1.38];

    /** JavaScript's Math.imul: 32-bit multiplication. */
    private static function imul(int $a, int $b): int
    {
        $a &= 0xFFFFFFFF;
        $b &= 0xFFFFFFFF;
        $lo = (($a & 0xFFFF) * $b) & 0xFFFFFFFF;
        $hi = ((($a >> 16) & 0xFFFF) * $b) & 0xFFFF;

        return ($lo + ($hi << 16)) & 0xFFFFFFFF;
    }

    /** A number generator from 0 to 1 with a fixed seed (mulberry32). */
    public static function draw(int $seed): \Closure
    {
        $s = $seed & 0xFFFFFFFF;

        return function () use (&$s) {
            $s = ($s + 0x6D2B79F5) & 0xFFFFFFFF;
            $t = $s;
            $t = self::imul($t ^ ($t >> 15), $t | 1);
            $t = ($t ^ (($t + self::imul($t ^ ($t >> 7), $t | 61)) & 0xFFFFFFFF)) & 0xFFFFFFFF;

            return (($t ^ ($t >> 14)) & 0xFFFFFFFF) / 4294967296;
        };
    }

    /** Like Number(v.toFixed(d)). */
    private static function rounded(float $v, int $decimals = 0): float
    {
        return round($v, $decimals);
    }

    /** Like Math.round (halves go up, also below zero). */
    private static function jsRound(float $v): int
    {
        return (int) floor($v + 0.5);
    }

    public static function monthly(): array
    {
        static $rows;
        if ($rows) {
            return $rows;
        }
        $s1 = self::draw(11);
        $rows = [];
        for ($i = 0; $i < 24; $i++) {
            $year = 2024 + intdiv($i + 6, 12);
            $m = ($i + 6) % 12;
            $orders = self::jsRound((1180 + $i * 22) * self::SEASONAL[$m] * (0.93 + $s1() * 0.14));
            $ticket = self::rounded(168 + $i * 1.6 + ($s1() - 0.5) * 18, 2);
            $rows[] = ['month' => sprintf('%d-%02d', $year, $m + 1), 'orders' => $orders, 'ticket' => $ticket,
                'revenue' => self::jsRound($orders * $ticket), 'goal' => self::jsRound((205000 + $i * 4200) * self::SEASONAL[$m])];
        }

        return $rows;
    }

    public static function revenue(): array
    {
        return array_map(fn ($d) => ['month' => $d['month'], 'revenue' => $d['month'] === '2025-04' ? null : $d['revenue'], 'goal' => $d['goal']], self::monthly());
    }

    public static function monthlyAverage(): int
    {
        $m = self::monthly();

        return self::jsRound(array_sum(array_column($m, 'revenue')) / count($m));
    }

    public static function goalDeviation(): array
    {
        return array_map(fn ($d) => ['month' => $d['month'], 'deviation' => self::jsRound(($d['revenue'] - $d['goal']) / 1000)], array_slice(self::monthly(), -18));
    }

    public static function combo(): array
    {
        return array_map(fn ($d) => ['month' => $d['month'], 'orders' => $d['orders'], 'ticket' => $d['ticket']], array_slice(self::monthly(), -12));
    }

    public static function regression(array $points): ?array
    {
        $n = count($points);
        if ($n < 3) {
            return null;
        }
        $mx = array_sum(array_column($points, 'x')) / $n;
        $my = array_sum(array_column($points, 'y')) / $n;
        $sxx = $syy = $sxy = 0;
        foreach ($points as $p) {
            $sxx += ($p['x'] - $mx) ** 2;
            $syy += ($p['y'] - $my) ** 2;
            $sxy += ($p['x'] - $mx) * ($p['y'] - $my);
        }
        if (! $sxx || ! $syy) {
            return null;
        }
        $slope = $sxy / $sxx;

        return ['slope' => $slope, 'intercept' => $my - $slope * $mx];
    }

    /** Orders by payment method, with the Pix trend. */
    public static function perPayment(): array
    {
        $s2 = self::draw(3);
        $rows = [];
        foreach (self::monthly() as $i => $d) {
            $pix = self::jsRound($d['orders'] * (0.3 + $i * 0.008) * (0.95 + $s2() * 0.1));
            $credit = self::jsRound($d['orders'] * (0.38 - $i * 0.002) * (0.95 + $s2() * 0.1));
            // as in the JavaScript, the draw only happens when the value exists
            $boleto = $d['month'] === '2025-09' ? null : self::jsRound($d['orders'] * (0.2 - $i * 0.004) * (0.9 + $s2() * 0.2));
            $rows[] = ['month' => $d['month'], 'pix' => $pix, 'credit' => $credit, 'boleto' => $boleto];
        }
        $trend = self::regression(array_map(fn ($d, $i) => ['x' => $i, 'y' => $d['pix']], $rows, array_keys($rows)));

        return array_map(fn ($d, $i) => $d + ['trend' => self::jsRound($trend['intercept'] + $trend['slope'] * $i)], $rows, array_keys($rows));
    }

    /** Orders per day: 120 days from January 2026 (Sunday sells less). */
    public static function perDay(): array
    {
        $s3 = self::draw(5);
        $rows = [];
        for ($i = 0; $i < 120; $i++) {
            $d = \Carbon\CarbonImmutable::create(2026, 1, 1)->addDays($i);
            $factor = $d->dayOfWeek === 0 ? 0.45 : ($d->dayOfWeek === 6 ? 0.8 : 1);
            $rows[] = ['day' => $d->toDateString(), 'orders' => self::jsRound((38 + $i * 0.12) * $factor * (0.75 + $s3() * 0.5))];
        }

        return $rows;
    }

    /** Sales by category: the six active categories with the most products. */
    public static function perCategory(): array
    {
        $s4 = self::draw(8);
        $cats = array_values(array_filter(DemoData::categories(), fn ($c) => $c['active']));
        usort($cats, fn ($a, $b) => $b['products'] <=> $a['products']);
        $rows = [];
        foreach (array_slice($cats, 0, 6) as $i => $c) {
            $y25 = $c['name'] === 'Utilidades' ? null : self::rounded($c['products'] * 0.62 * (0.85 + $s4() * 0.3), 1);
            $y26 = self::rounded($c['products'] * 0.62 * (1.02 + $s4() * 0.3) + $i, 1);
            $rows[] = ['category' => $c['name'], 'year2025' => $y25, 'year2026' => $y26];
        }

        return $rows;
    }

    /** Top customers: summed from the orders on the Orders page. */
    public static function ranking(): array
    {
        $totals = [];
        foreach (DemoData::orders() as $p) {
            if ($p['status'] !== 'Cancelado') {
                $totals[$p['customer']] = ($totals[$p['customer']] ?? 0) + $p['total'];
            }
        }
        arsort($totals);

        return array_map(fn ($c, $t) => ['customer' => $c, 'total' => self::jsRound($t)], array_keys(array_slice($totals, 0, 7, true)), array_slice($totals, 0, 7, true));
    }

    /** Products: price × units sold in the month (the pricier, the fewer sold). */
    public static function scatter(): array
    {
        $products = [
            ['Arroz tipo 1 — 5 kg', 27.9], ['Feijão carioca — 1 kg', 8.49], ['Café torrado — 500 g', 18.9], ['Detergente neutro — 500 ml', 2.79],
            ['Papel A4 — resma 500 fls', 32.5], ['Caneta esferográfica — cx 50', 44], ['Açúcar refinado — 1 kg', 4.99], ['Óleo de soja — 900 ml', 7.29],
            ['Leite integral — 1 l', 5.49], ['Sabão em pó — 1,6 kg', 21.9], ['Papel higiênico — 12 rolos', 19.9], ['Água mineral — fardo 12', 16.9],
            ['Refrigerante — 2 l', 9.99], ['Biscoito recheado — 140 g', 3.49], ['Macarrão espaguete — 500 g', 4.79], ['Molho de tomate — 340 g', 3.99],
            ['Desinfetante — 2 l', 12.9], ['Shampoo — 400 ml', 17.5], ['Creme dental — 90 g', 4.29], ['Ração para cães — 3 kg', 39.9],
            ['Caderno universitário', 24.9], ['Fita adesiva larga', 11.5],
        ];
        $s6 = self::draw(17);

        return array_map(function ($p, $i) use ($s6) {
            $promo = $i % 5 === 2;
            $units = self::jsRound(max(40, (980 - $p[1] * 19) * (0.7 + $s6() * 0.6) * ($promo ? 1.35 : 1)));

            return ['product' => $p[0], 'price' => $p[1], 'units' => $units, 'promo' => $promo];
        }, $products, array_keys($products));
    }

    /** Orders by hour and weekday; the system was under maintenance one Sunday before dawn. */
    public static function heat(): array
    {
        $days = ['seg', 'ter', 'qua', 'qui', 'sex', 'sáb', 'dom'];
        $perHour = [2, 1, 1, 1, 1, 3, 8, 18, 34, 46, 52, 60, 66, 58, 50, 52, 58, 64, 70, 62, 44, 30, 16, 7];
        $s7 = self::draw(19);
        $cells = [];
        for ($h = 0; $h < 24; $h++) {
            foreach ($days as $d => $day) {
                $weekend = $d === 6 ? 0.5 : ($d === 5 ? 0.8 : 1);
                $value = $d === 6 && $h >= 3 && $h <= 4 ? null : self::jsRound($perHour[$h] * 4 * $weekend * (0.8 + $s7() * 0.4));
                $cells[] = ['row' => sprintf('%02dh', $h), 'column' => $day, 'value' => $value];
            }
        }

        return $cells;
    }
}
