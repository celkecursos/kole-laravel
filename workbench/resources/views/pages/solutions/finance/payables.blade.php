{{-- kole-react demo/pages/solutions/finance/Payables.tsx — the side and the due window are GET (?side=pay|receive, ?window=…) --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $y = fn (string $k, array $v = []) => t('pages.finPayables.texts.'.$k, $v);
    $space = F::space();
    $side = request('side') === 'receive' ? 'receive' : 'pay';
    $windows = [
        'overdue' => ['label' => 'Atrasados', 'until' => -1],
        'today' => ['label' => 'Hoje', 'from' => 0, 'until' => 0],
        'week' => ['label' => 'Próximos 7 dias', 'until' => 7],
        'month' => ['label' => 'Próximos 30 dias', 'until' => 30],
        'all' => ['label' => 'Todos'],
    ];
    $window = array_key_exists(request('window'), $windows) ? request('window') : 'month';
    $today = F::day(0);
    $days = fn ($l) => F::daysBetween($today, $l['date']);
    $inWindow = fn (string $j, int $d) => (! isset($windows[$j]['from']) || $d >= $windows[$j]['from']) && (! isset($windows[$j]['until']) || $d <= $windows[$j]['until']);
    $pending = array_values(array_filter(F::ofSpace(F::entries(), $space), fn ($l) => ! $l['paid'] && F::paysItself($l)));
    $ofSide = array_values(array_filter($pending, fn ($l) => $side === 'receive' ? $l['type'] === 'income' : $l['type'] !== 'income'));
    $sum = fn (array $list) => F::sum(array_column($list, 'value'));
    $count = fn (string $j) => array_values(array_filter($ofSide, fn ($l) => $inWindow($j, $days($l))));
    $ahead = fn (string $j) => array_values(array_filter($count($j), fn ($l) => $days($l) >= 0));
    $visible = $count($window);

    // groups: one per date (overdue ones together at the top)
    $groups = [];
    foreach ($visible as $l) {
        $d = $days($l);
        $key = $d < 0 ? 'overdue' : $l['date'];
        if (! isset($groups[$key])) {
            $name = $d < 0 ? tc('Atrasados') : ($d === 0 ? tc('Hoje') : ($d === 1 ? tc('Amanhã') : F::weekDay($l['date'])));
            $groups[$key] = ['key' => $key, 'title' => \Illuminate\Support\Str::ucfirst($name), 'items' => [], 'overdue' => $d < 0];
        }
        $groups[$key]['items'][] = $l;
    }
    $payTotal = $sum(array_filter($pending, fn ($l) => $l['type'] !== 'income' && $days($l) <= 30));
    $receiveTotal = $sum(array_filter($pending, fn ($l) => $l['type'] === 'income' && $days($l) <= 30));
    $link = fn (array $q) => url('/solutions/finance/payables').'?'.http_build_query($q + ['side' => $side, 'window' => $window]);
@endphp
<x-finance.layout :title="t('pages.finPayables.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finPayables.title')" icon="calendar-range" without-period />

        <form method="GET" action="{{ url('/solutions/finance/payables') }}" data-wb-autosubmit class="wb-contents">
            <input type="hidden" name="window" value="{{ $window }}">
            <x-kole::choice-group name="side" :aria-label="tc('Mostrar')" class="fin-side" :value="$side" :options="[
                ['value' => 'pay', 'label' => $y('payable', ['value' => Format::currency($payTotal, cents: false)])],
                ['value' => 'receive', 'label' => $y('receivable', ['value' => Format::currency($receiveTotal, cents: false)])],
            ]" />
        </form>

        <x-kole::stat-group>
            <x-kole::stat :label="$y('overdue')" icon="circle-alert" color="var(--danger-solid)" :value="F::cur($sum($count('overdue')))" :description="F::count(count($count('overdue')))" :href="$link(['window' => 'overdue'])" />
            <x-kole::stat :label="$y('dueToday')" icon="clock" color="var(--warning-solid)" :value="F::cur($sum($count('today')))" :description="F::count(count($count('today')))" :href="$link(['window' => 'today'])" />
            <x-kole::stat :label="$y('next7Days')" icon="calendar" color="var(--info-solid)" :value="F::cur($sum($ahead('week')))" :description="F::count(count($ahead('week')))" :href="$link(['window' => 'week'])" />
            <x-kole::stat :label="$y('next30Days')" icon="calendar-range" color="var(--chart-1)" :value="F::cur($sum($ahead('month')))" :description="F::count(count($ahead('month')))" :href="$link(['window' => 'month'])" />
        </x-kole::stat-group>

        <x-kole::pill-filter :label="$y('dueDate')" layout="scroll" :value="$window"
                             :options="array_map(fn ($k, $j) => ['value' => $k, 'label' => tc($j['label']).' ('.count($count($k)).')', 'href' => $link(['window' => $k])], array_keys($windows), $windows)" />

        <x-kole::card no-body-padding>
            @if (! $groups)
                <x-kole::empty-state :title="$side === 'pay' ? $y('nothingPayHere') : $y('nothingReceiveHere')" :description="$y('noPendingTransactionsDue')" icon="circle-check">
                    <x-kole::button :label="$side === 'pay' ? $y('newExpense') : $y('newIncome')" icon="plus" :href="F::url(['new' => $side === 'pay' ? 'expense' : 'income', 'paid' => 0])" />
                </x-kole::empty-state>
            @else
                @foreach ($groups as $g)
                    <section class="fin-group" aria-labelledby="fin-g-{{ $g['key'] }}">
                        <header @class(['fin-group-head', 'is-atrasado' => $g['overdue']])>
                            <h3 id="fin-g-{{ $g['key'] }}">{{ tc($g['title']) }}</h3>
                            <span>{{ count($g['items']) }} · <x-kole::money :value="$sum($g['items'])" strong /></span>
                        </header>
                        <ul class="fin-rows">
                            @foreach ($g['items'] as $l)
                                @php
                                    $s = F::STATUSES[F::status($l)];
                                    $d = $days($l);
                                    $info = array_filter([$l['type'] === 'transfer' ? tc('Pagamento de fatura') : (F::category($l['category'] ?? null)['name'] ?? null), F::contact($l['contact'] ?? null)['name'] ?? null, F::account($l['account'])['name'] ?? null]);
                                @endphp
                                <li class="fin-line">
                                    <x-finance.category-icon :category="F::category($l['category'] ?? null)" :transfer="$l['type'] === 'transfer'" />
                                    <a class="fin-line-text" href="{{ F::url(['edit' => $l['id']]) }}">
                                        <strong>{{ tc($l['description']) }}</strong>
                                        <small>{{ implode(' · ', $info) }}@if (! empty($l['installment'])) · {{ $y('installment', ['number' => $l['installment']['number'], 'total' => $l['installment']['total']]) }}@endif</small>
                                    </a>
                                    @if ($d < 0)
                                        <x-kole::status class="fin-line-status" :label="$y('for', ['label' => $s['label'], 'v' => -$d, 'v2' => $d === -1 ? 'dia' : 'dias'])" :severity="$s['severity']" :icon="$s['icon']" />
                                    @endif
                                    <x-kole::money :value="$l['value']" :type="$side === 'receive' ? 'income' : 'expense'" strong />
                                    <form method="POST" action="{{ route('demo.finance.paid') }}" class="wb-contents">
                                        @csrf
                                        <input type="hidden" name="ids[]" value="{{ $l['id'] }}">
                                        <x-kole::button type="submit" :label="$side === 'receive' ? $y('receive') : $y('pay')" icon="check" size="small" appearance="soft" severity="success"
                                                        :aria-label="($side === 'receive' ? tc('Receber') : tc('Pagar')).' '.tc($l['description'])" />
                                    </form>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            @endif
        </x-kole::card>
    </div>
</x-finance.layout>
