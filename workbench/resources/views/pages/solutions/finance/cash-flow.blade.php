{{-- kole-react demo/pages/solutions/finance/CashFlow.tsx — ?horizon=30|60|90 days of projection --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $x = fn (string $k, array $v = []) => t('pages.finCashFlow.texts.'.$k, $v);
    $past = 30;
    $horizon = in_array(request('horizon'), ['30', '60', '90'], true) ? request('horizon') : '60';
    $future = (int) $horizon;
    $space = F::space();
    $all = F::ofSpace(F::entries(), $space);
    // cash = liquid accounts (no investments nor cards: the statement counts when paid)
    $cash = array_values(array_filter(F::accountsOf($space), fn ($c) => $c['type'] !== 'card' && $c['type'] !== 'investment'));
    $ids = array_column($cash, 'id');
    $netEffect = fn ($l) => F::sum(array_map(fn ($c) => F::effect($l, $c['id']), $cash));
    $touches = fn ($l) => in_array($l['account'], $ids, true) || (! empty($l['targetAccount']) && in_array($l['targetAccount'], $ids, true));
    $today = F::day(0);

    $todayBalance = F::sum(array_map(fn ($c) => F::accountBalance($c, $all), $cash));
    // forecast: everything pending; overdue counts as if it went out today
    $planned = array_values(array_filter($all, fn ($l) => ! $l['paid'] && $touches($l) && $l['date'] <= F::day($future)));
    $when = fn ($l) => $l['date'] < $today ? $today : $l['date'];
    $byDay = [];
    foreach ($planned as $l) {
        $byDay[$when($l)][] = $l;
    }
    $points = [];
    for ($i = -$past; $i < 0; $i++) {
        $points[] = ['day' => F::day($i), 'actual' => F::sum(array_map(fn ($c) => F::accountBalance($c, $all, F::day($i)), $cash)), 'projected' => null];
    }
    $cumulative = $todayBalance;
    $projection = [];
    for ($i = 0; $i <= $future; $i++) {
        $d = F::day($i);
        $cumulative = F::sum([$cumulative, ...array_map($netEffect, $byDay[$d] ?? [])]);
        $projection[$d] = $cumulative;
        // today shows on both lines: one continues the other
        $points[] = ['day' => $d, 'actual' => $i === 0 ? $todayBalance : null, 'projected' => $cumulative];
    }
    $effects = array_map($netEffect, $planned);
    $inflows = F::sum(array_filter($effects, fn ($v) => $v > 0));
    $outflows = F::sum(array_map(fn ($v) => -$v, array_filter($effects, fn ($v) => $v < 0)));
    $smallestDay = $today;
    foreach ($projection as $d => $b) {
        if ($b < $projection[$smallestDay]) {
            $smallestDay = $d;
        }
    }
    $smallest = $projection[$smallestDay];
    $final = end($projection);

    $weeks = [];
    for ($i = 0; $i <= $future; $i += 7) {
        $from = F::day($i);
        $until = F::day(min($future, $i + 6));
        $values = array_map($netEffect, array_filter($planned, fn ($l) => $when($l) >= $from && $when($l) <= $until));
        $weeks[] = ['from' => $from, 'until' => $until, 'in' => F::sum(array_filter($values, fn ($v) => $v > 0)), 'out' => F::sum(array_map(fn ($v) => -$v, array_filter($values, fn ($v) => $v < 0))), 'balance' => $projection[$until]];
    }
    $short = fn (string $iso) => str_starts_with(app()->getLocale(), 'en') ? F::date($iso)->format('m/d') : F::date($iso)->format('d/m');
@endphp
<x-finance.layout :title="t('pages.finCashFlow.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finCashFlow.title')" icon="chart-line" without-period>
            <x-slot:extras>
                <form method="GET" action="{{ url('/solutions/finance/cash-flow') }}" data-wb-autosubmit class="wb-contents">
                    <x-kole::choice-group name="horizon" :aria-label="tc('Projetar')" :value="$horizon" :options="[['value' => '30', 'label' => $x('n30Days')], ['value' => '60', 'label' => $x('n60Days')], ['value' => '90', 'label' => $x('n90Days')]]" />
                </form>
            </x-slot:extras>
            {{ $x('balanceLiquidAccounts') }}{{ implode(', ', array_map(fn ($c) => tc($c['name']), $cash)) }}{{ $x('overLastDaysProjection', ['PAST' => $past]) }}
        </x-finance.header>

        @if ($smallest < 0)
            <x-kole::alert severity="danger" :title="$x('cashGoesNegative', ['value' => F::dateBr($smallestDay)])">{{ $x('projectionReaches') }}{{ F::cur($smallest) }}{{ $x('bringReceiptsForwardPostpone') }}</x-kole::alert>
        @endif

        <x-kole::stat-group>
            <x-kole::stat :label="$x('balanceToday')" icon="wallet" color="var(--chart-1)" :value="F::cur($todayBalance)" />
            <x-kole::stat :label="$x('expectedInflows')" icon="trending-up" color="var(--success-solid)" :value="F::cur($inflows)" :description="$x('nextDays', ['future' => $future])" />
            <x-kole::stat :label="$x('expectedOutflows')" icon="trending-down" color="var(--danger-solid)" :value="F::cur($outflows)" :description="$x('nextDays', ['future' => $future])" />
            <x-kole::stat :label="$x('lowestExpectedBalance')" :icon="$smallest < 0 ? 'circle-alert' : 'shield-check'" :color="$smallest < 0 ? 'var(--danger-solid)' : 'var(--chart-3)'" :value="F::cur($smallest)"
                          :description="$x('ends', ['value' => F::dateBr($smallestDay), 'value2' => Format::currency($final, cents: false)])" />
        </x-kole::stat-group>

        <x-kole::card>
            <x-kole::line-chart :title="$x('dailyBalanceActualProjected')" :description="$x('balanceTodayLowestExpected', ['value' => Format::currency($todayBalance), 'value2' => Format::currency($smallest), 'value3' => F::dateBr($smallestDay)])"
                                :data="$points" :x-axis="['key' => 'day', 'type' => 'date', 'label' => $x('day')]" :y-axis="['format' => 'currencyCompact']"
                                :series="[['key' => 'actual', 'label' => $x('actual'), 'color' => 'var(--chart-1)'], ['key' => 'projected', 'label' => $x('projected'), 'color' => 'var(--chart-1)', 'dashed' => true]]"
                                :bands="[['from' => $today, 'until' => F::day($future), 'label' => $x('projection')]]" :references="$smallest < 0 ? [['value' => 0, 'label' => $x('zeroLine')]] : []"
                                :points="false" area :height="300" />
        </x-kole::card>

        <x-kole::card :title="t('pages.finCashFlow.sections.weekWeek')" no-body-padding>
            <x-kole::table :label="$x('projectionWeek')">
                <x-slot:header>
                    <th scope="col">{{ $x('week') }}</th>
                    <th scope="col" class="is-right">{{ $x('inflows') }}</th>
                    <th scope="col" class="is-right">{{ $x('outflows') }}</th>
                    <th scope="col" class="is-right">{{ $x('endingBalance') }}</th>
                </x-slot:header>
                @foreach ($weeks as $w)
                    <tr>
                        <td class="is-featured">{{ $short($w['from']) }} a {{ $short($w['until']) }}</td>
                        <td class="is-right"><x-kole::money :value="$w['in']" :type="$w['in'] ? 'income' : 'neutral'" /></td>
                        <td class="is-right"><x-kole::money :value="$w['out']" :type="$w['out'] ? 'expense' : 'neutral'" /></td>
                        <td class="is-right"><x-kole::money :value="$w['balance']" :colorize="$w['balance'] < 0" strong /></td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>
    </div>
</x-finance.layout>
