{{-- kole-react demo/pages/solutions/finance/Budget.tsx — the pencil opens a small form that saves the monthly budget --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $g = fn (string $k, array $v = []) => t('pages.finBudget.texts.'.$k, $v);
    $space = F::space();
    $period = F::period();
    $budgets = F::budgets();
    $months = count(F::monthsInPeriod($period));
    $inPeriod = F::inRange(F::ofSpace(F::entries(), $space), $period);
    $rows = array_map(function ($c) use ($inPeriod, $budgets, $months) {
        $spent = F::sum(array_column(array_filter($inPeriod, fn ($l) => $l['type'] === 'expense' && ($l['category'] ?? null) === $c['id']), 'value'));
        $monthly = F::budgetOf($c, $budgets);
        $limit = $monthly * $months;

        return ['c' => $c, 'spent' => $spent, 'monthly' => $monthly, 'limit' => $limit, 'share' => $limit ? $spent / $limit : 0];
    }, F::categoriesOf($space, 'expense'));
    $budgeted = F::sum(array_column($rows, 'limit'));
    $spent = F::sum(array_column($rows, 'spent'));
    $passed = array_values(array_filter($rows, fn ($r) => $r['limit'] && $r['spent'] > $r['limit']));

    // the expected pace: how much of the period has gone by
    $today = F::day(0);
    $inProgress = $today >= $period['from'] && $today <= $period['until'];
    $total = F::daysBetween($period['from'], $period['until']) + 1;
    $past = $inProgress ? F::daysBetween($period['from'], $today) + 1 : ($period['until'] < $today ? $total : 0);
    $pace = $past / $total * 100;
@endphp
<x-finance.layout :title="t('pages.finBudget.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finBudget.title')" icon="target" />

        <x-kole::stat-group>
            <x-kole::stat :label="$g('budgeted')" icon="target" color="var(--chart-1)" :value="F::cur($budgeted, cents: false)" :description="$months === 1 ? $g('month') : $g('months', ['months' => $months])" />
            <x-kole::stat :label="$g('spent')" icon="trending-down" color="var(--danger-solid)" :value="F::cur($spent)" :description="$g('budgetIncludingWhatAlready', ['value' => Format::percent($budgeted ? $spent / $budgeted * 100 : 0, 0)])" />
            <x-kole::stat :label="$g('available')" icon="wallet" color="var(--success-solid)" :value="F::cur(max(0, $budgeted - $spent))" :description="$inProgress ? $g('daysUntilEndPeriod', ['v' => $total - $past]) : \Celke\Kole\Period::label($period)" />
            <x-kole::stat :label="$g('overLimit')" icon="circle-alert" :color="$passed ? 'var(--danger-solid)' : 'var(--success-solid)'" :value="(string) count($passed)"
                          :description="$passed ? implode(', ', array_map(fn ($r) => tc($r['c']['name']), $passed)) : $g('noCategoryWentOver')" />
        </x-kole::stat-group>

        <x-kole::card :title="t('pages.finBudget.sections.category')" :subtitle="$inProgress ? $g('markBarExpectedPace', ['value' => Format::percent($pace, 0)]) : null">
            <ul class="fin-budget-table">
                @foreach ($rows as ['c' => $c, 'spent' => $s, 'monthly' => $monthly, 'limit' => $limit, 'share' => $share])
                    @php $remaining = F::sum([$limit, -$s]); @endphp
                    <li class="fin-budget-line">
                        <x-finance.category-icon :category="$c" />
                        <div class="fin-budget-body">
                            <div class="fin-budget-top">
                                <a class="fin-link" href="{{ url('/solutions/finance/entries?category='.$c['id']) }}">{{ tc($c['name']) }}</a>
                                <small><x-kole::money :value="$s" strong />{{ $g('of') }}<x-kole::money :value="$limit" :cents="false" /></small>
                            </div>
                            {{-- fixed bills go out at the start of the month: the pace is only a reference, the color follows the limit --}}
                            <x-kole::progress :value="min(100, $share * 100)" height="sm" :color="$share > 1 ? 'danger' : ($share >= 0.9 ? 'warning' : 'success')" :milestones="$inProgress ? [$pace] : []"
                                              :label="$g('budget', ['name' => $c['name'], 'value' => Format::percent($share * 100, 0)])" />
                            <small @class(['fin-budget-remaining', 'is-passou' => $remaining < 0])>
                                @if ($limit == 0)
                                    {{ tc('Sem orçamento') }}
                                @elseif ($remaining >= 0)
                                    {{ $g('left') }}<x-kole::money :value="$remaining" />
                                @else
                                    {{ $g('over') }}<x-kole::money :value="-$remaining" />
                                @endif
                            </small>
                        </div>
                        <x-kole::dropdown-menu icon="pencil" :aria-label="$g('changeBudget', ['name' => $c['name']])" :tooltip="$g('changeBudget2')" no-arrow appearance="text" severity="secondary" size="small" align="end" close-on="outside">
                            <form class="fin-budget-edit" method="POST" action="{{ route('demo.finance.budget') }}">
                                @csrf
                                <input type="hidden" name="category" value="{{ $c['id'] }}">
                                <x-kole::currency-field name="value" :label="$g('perMonth2', ['name' => $c['name']])" :value="$monthly" />
                                <x-kole::button type="submit" :label="$g('save')" size="small" />
                            </form>
                        </x-kole::dropdown-menu>
                    </li>
                @endforeach
            </ul>
        </x-kole::card>

        <x-kole::card>
            <x-kole::bar-chart :title="$g('spendingBudgetCategory')" orientation="horizontal" :height="max(260, count($rows) * 44)"
                               :data="array_map(fn ($r) => ['category' => tc($r['c']['name']), 'budgeted' => $r['limit'], 'spent' => $r['spent']], $rows)"
                               :x-axis="['key' => 'category', 'type' => 'category', 'label' => $g('category')]" :y-axis="['format' => 'currencyCompact']"
                               :series="[['key' => 'budgeted', 'label' => $g('budgeted'), 'color' => 'var(--t5)'], ['key' => 'spent', 'label' => $g('spent'), 'color' => 'var(--chart-1)']]" />
        </x-kole::card>
    </div>
</x-finance.layout>
