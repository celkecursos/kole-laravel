{{-- kole-react demo/pages/solutions/finance/Overview.tsx --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $o = fn (string $k, array $v = []) => t('pages.finOverview.texts.'.$k, $v);
    $space = F::space();
    $company = $space === 'business';
    $period = F::period();
    $all = F::ofSpace(F::entries(), $space);
    $inPeriod = F::inRange($all, $period);
    $months = count(F::monthsInPeriod($period));
    $sum = F::totals($inPeriod);
    $ta = F::totals(F::inRange($all, F::shiftedRange($period, -$months)));

    $accounts = F::accountsOf($space);
    $bank = array_values(array_filter($accounts, fn ($c) => $c['type'] !== 'card'));
    $balanceAt = fn (string $until) => F::sum(array_map(fn ($c) => F::accountBalance($c, $all, $until), $bank));
    $totalBalance = $balanceAt(F::day(0));
    // end of each of the last 6 months (the current one stops at today)
    $today = F::today();
    $ends = array_map(fn ($i) => min($today->startOfMonth()->addMonthsNoOverflow(-(5 - $i))->endOfMonth()->toDateString(), F::day(0)), range(0, 5));

    // the 6 months ending at the end of the period
    $end = F::date($period['until']);
    $series = array_map(function ($i) use ($end, $all) {
        $start = $end->startOfMonth()->addMonthsNoOverflow(-5 + $i);
        $x = F::totals(F::inRange($all, ['from' => $start->toDateString(), 'until' => $start->endOfMonth()->toDateString()]));

        return ['month' => $start->format('Y-m'), 'income' => $x['income'], 'expenses' => $x['expenses'], 'result' => $x['balance']];
    }, range(0, 5));

    $catExpenses = F::byCategory($inPeriod, 'expense');
    $pending = array_filter($all, fn ($l) => ! $l['paid'] && F::paysItself($l) && $l['date'] <= F::day(15));
    usort($pending, fn ($a, $b) => $a['date'] < $b['date'] ? -1 : 1);
    $pending = array_slice($pending, 0, 6);
    $budgets = F::budgets();
    $budgeted = [];
    foreach (F::categoriesOf($space, 'expense') as $c) {
        if (F::budgetOf($c, $budgets) > 0) {
            $spent = F::sum(array_map(fn ($l) => $l['value'], array_filter($inPeriod, fn ($l) => $l['type'] === 'expense' && ($l['category'] ?? null) === $c['id'])));
            $limit = F::budgetOf($c, $budgets) * $months;
            $budgeted[] = ['c' => $c, 'spent' => $spent, 'limit' => $limit, 'share' => $spent / $limit];
        }
    }
    usort($budgeted, fn ($a, $b) => $b['share'] <=> $a['share']);
    $budgeted = array_slice($budgeted, 0, 5);
    $latest = array_reverse(array_slice(array_values(array_filter($all, fn ($l) => $l['paid'] && $l['date'] <= F::day(0))), -6));

    $margin = $sum['income'] ? $sum['balance'] / $sum['income'] * 100 : 0;
    $varRec = F::percentChange($sum['income'], $ta['income']);
    $varDesp = F::percentChange($sum['expenses'], $ta['expenses']);
@endphp
<x-finance.layout :title="t('pages.finOverview.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finOverview.title')" icon="house" />

        <x-kole::stat-group>
            <x-kole::stat :label="$o('balanceAccounts')" icon="landmark" color="var(--chart-1)" :value="F::cur($totalBalance)" :trend="array_map($balanceAt, $ends)"
                          :description="$o('todayAcrossAccounts', ['n' => count($bank)])" href="/solutions/finance/accounts" />
            <x-kole::stat :label="$company ? $o('revenue') : $o('income')" icon="trending-up" color="var(--success-solid)" :value="F::cur($sum['income'])" :change="$varRec" :description="$o('comparedPreviousPeriod')" />
            <x-kole::stat :label="$o('expenses')" icon="trending-down" color="var(--danger-solid)" :value="F::cur($sum['expenses'])" :change="$varDesp" good-change="low" :description="$o('comparedPreviousPeriod')" />
            <x-kole::stat :label="$company ? $o('result') : $o('savings')" :icon="$company ? 'chart-column' : 'piggy-bank'" :color="$sum['balance'] >= 0 ? 'var(--chart-3)' : 'var(--danger-solid)'"
                          :value="F::cur($sum['balance'], sign: true)" :description="$sum['income'] ? Format::percent($margin).' '.($company ? tc('de margem') : tc('das receitas')) : $o('noIncomePeriod')" />
        </x-kole::stat-group>

        <div class="fin-grid fin-grid--charts">
            <x-kole::card>
                <x-kole::combo-chart :title="$o('moneyOutOverLast')" :description="$o('incomeExpensesResultEach', ['value' => F::shortMonth($period['until'])])" :data="$series"
                                     :x-axis="['key' => 'month', 'type' => 'date', 'label' => $o('month')]" :y-axis="['format' => 'currencyCompact']"
                                     :bars="[['key' => 'income', 'label' => $o('income'), 'color' => 'var(--chart-pos)'], ['key' => 'expenses', 'label' => $o('expenses'), 'color' => 'var(--chart-neg)']]"
                                     :rows="[['key' => 'result', 'label' => $o('result'), 'color' => 'var(--chart-1)', 'axis' => 'left']]" :height="260" />
            </x-kole::card>
            <x-kole::card>
                <x-kole::donut-chart :title="$o('expensesCategory')" :description="$o('clickSliceSeeTransactions')" data-wb-fin-slices="{{ url('/solutions/finance/entries') }}"
                                     :data="array_map(fn ($d) => ['label' => tc($d['category']['name']), 'value' => $d['value'], 'color' => $d['category']['color'], 'id' => $d['category']['id']], $catExpenses)"
                                     label-key="label" value-key="value" color-key="color" :max-slices="7" format="currency" selectable
                                     :center="['label' => $o('totalSpent'), 'value' => Format::currency($sum['expenses'])]" :empty-text="$o('noExpensesPeriod')" legend-position="below" :height="210" />
            </x-kole::card>
        </div>

        <div class="fin-grid fin-grid--2">
            <x-kole::card :title="t('pages.finOverview.sections.upcomingDueDates')" :subtitle="$o('overdueDueNext15')" no-body-padding>
                @if (! $pending)
                    <x-kole::empty-state :title="$o('allUpDate')" :description="$o('nothingDueNext15')" icon="circle-check" />
                @else
                    <ul class="fin-rows">
                        @foreach ($pending as $l)
                            <li class="fin-line">
                                <x-finance.category-icon :category="F::category($l['category'] ?? null)" :transfer="$l['type'] === 'transfer'" />
                                <a class="fin-line-text" href="{{ F::url(['edit' => $l['id']]) }}">
                                    <strong>{{ tc($l['description']) }}</strong>
                                    <x-kole::due-badge :due="$l['date']" :now="F::today()" :soon-days="3" />
                                </a>
                                <x-kole::money :value="$l['value']" :type="$l['type'] === 'transfer' ? 'expense' : $l['type']" strong />
                                <x-kole::row-action icon="check" :label="$l['type'] === 'income' ? $o('markReceived') : $o('markPaid')" severity="primary" method="post" :href="route('demo.finance.paid', ['ids' => [$l['id']]])" />
                            </li>
                        @endforeach
                    </ul>
                @endif
                <x-slot:footer><x-kole::button :label="$o('seePayablesReceivables')" appearance="text" icon="arrow-right" icon-position="right" href="/solutions/finance/payables" /></x-slot:footer>
            </x-kole::card>

            <x-kole::card :title="t('pages.finOverview.sections.accounts')" :subtitle="$o('balanceToday')" no-body-padding>
                <ul class="fin-rows">
                    @foreach ($accounts as $c)
                        @php $balance = F::accountBalance($c, $all); @endphp
                        <li class="fin-line">
                            <x-finance.account-icon :account="$c" />
                            <a class="fin-line-text" href="{{ url('/solutions/finance/entries?account='.$c['id']) }}">
                                <strong>{{ tc($c['name']) }}</strong>
                                <small>{{ tc($c['institution']) }} · {{ tc(F::ACCOUNT_TYPE[$c['type']]) }}</small>
                            </a>
                            @if ($c['type'] === 'card')
                                <span class="fin-line-value">{{ rich('pages.finOverview.texts.statement') }}<x-kole::money :value="max(0, -$balance)" strong /></span>
                            @else
                                <x-kole::money :value="$balance" :colorize="$balance < 0" strong />
                            @endif
                        </li>
                    @endforeach
                </ul>
                <x-slot:footer>
                    <div class="fin-footer-total"><span>{{ $o('totalAvailable') }}</span><x-kole::money :value="$totalBalance" strong /></div>
                </x-slot:footer>
            </x-kole::card>

            <x-kole::card :title="$months === 1 ? t('pages.finOverview.sections.monthlyBudget') : t('pages.finOverview.sections.budgetPeriod')" :subtitle="$o('categoriesClosestLimit')">
                <div class="fin-budget-list">
                    @foreach ($budgeted as ['c' => $c, 'spent' => $spent, 'limit' => $limit, 'share' => $share])
                        <div class="fin-budget-item">
                            <div class="fin-budget-top">
                                <x-finance.category-icon :category="$c" size="small" />
                                <span>{{ tc($c['name']) }}</span>
                                <small><x-kole::money :value="$spent" />{{ $o('of') }}<x-kole::money :value="$limit" :cents="false" /></small>
                            </div>
                            <x-kole::progress :value="min(100, $share * 100)" height="sm" :color="$share > 1 ? 'danger' : ($share > 0.85 ? 'warning' : 'success')"
                                              :label="$o('budget', ['name' => $c['name'], 'value' => Format::percent($share * 100, 0)])" />
                        </div>
                    @endforeach
                </div>
                <x-slot:footer><x-kole::button :label="$o('seeBudget')" appearance="text" icon="arrow-right" icon-position="right" href="/solutions/finance/budget" /></x-slot:footer>
            </x-kole::card>

            <x-kole::card :title="t('pages.finOverview.sections.latestTransactions')" no-body-padding>
                <ul class="fin-rows">
                    @foreach ($latest as $l)
                        <li class="fin-line">
                            <x-finance.category-icon :category="F::category($l['category'] ?? null)" :transfer="$l['type'] === 'transfer'" />
                            <a class="fin-line-text" href="{{ F::url(['edit' => $l['id']]) }}">
                                <strong>{{ tc($l['description']) }}</strong>
                                <small>{{ F::dateBr($l['date']) }} · {{ $l['type'] === 'transfer' ? tc('Transferência') : tc(F::category($l['category'] ?? null)['name'] ?? '') }}</small>
                            </a>
                            <x-kole::money :value="$l['value']" :type="$l['type'] === 'transfer' ? 'neutral' : $l['type']" strong />
                        </li>
                    @endforeach
                </ul>
                <x-slot:footer><x-kole::button :label="$o('seeAll')" appearance="text" icon="arrow-right" icon-position="right" href="/solutions/finance/entries" /></x-slot:footer>
            </x-kole::card>
        </div>
    </div>
</x-finance.layout>
