{{-- kole-react demo/pages/solutions/finance/Accounts.tsx --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $a = fn (string $k, array $v = []) => t('pages.finAccounts.texts.'.$k, $v);
    $space = F::space();
    $all = F::ofSpace(F::entries(), $space);
    $accounts = F::accountsOf($space);
    $bank = array_values(array_filter($accounts, fn ($c) => $c['type'] !== 'card'));
    $cards = array_values(array_filter($accounts, fn ($c) => $c['type'] === 'card'));
    $balances = [];
    foreach ($accounts as $c) {
        $balances[$c['id']] = F::accountBalance($c, $all);
    }
    $available = F::sum(array_map(fn ($c) => $balances[$c['id']], array_filter($bank, fn ($c) => $c['type'] !== 'investment')));
    $invested = F::sum(array_map(fn ($c) => $balances[$c['id']], array_filter($bank, fn ($c) => $c['type'] === 'investment')));
    $invoices = F::sum(array_map(fn ($c) => max(0, -$balances[$c['id']]), $cards));
    $limit = F::sum(array_map(fn ($c) => $c['limit'] ?? 0, $cards));
    $holder = $space === 'business' ? 'ESTÚDIO AURORA' : 'GABRIELLY R. SILVA';
    // next date with day `d` (today counts)
    $nextDay = function (int $d) {
        $h = F::today();
        $thisMonth = $h->setDay(1)->addDays($d - 1);
        $target = $thisMonth >= $h ? $thisMonth : $h->setDay(1)->addMonthNoOverflow()->addDays($d - 1);

        return $target->toDateString();
    };
@endphp
<x-finance.layout :title="t('pages.finAccounts.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finAccounts.title')" icon="landmark" without-period>
            <x-slot:extras>
                <x-kole::button :label="$a('newAccount')" icon="plus" data-wb-info="{{ $a('newAccount') }}" data-wb-info-detail="{{ $a('accountCardRegistrationWould') }}" />
            </x-slot:extras>
        </x-finance.header>

        <x-kole::stat-group>
            <x-kole::stat :label="$a('available')" icon="wallet" color="var(--chart-1)" :value="F::cur($available)" :description="$a('accountsSavingsCash')" />
            <x-kole::stat :label="$a('invested')" icon="trending-up" color="var(--chart-3)" :value="F::cur($invested)" :description="$a('liquidInvestments')" />
            <x-kole::stat :label="$a('openStatements')" icon="credit-card" color="var(--warning-solid)" :value="F::cur($invoices)" :description="count($cards).' '.(count($cards) === 1 ? tc('cartão') : tc('cartões'))" />
            <x-kole::stat :label="$a('availableLimit')" icon="shield-check" color="var(--success-solid)" :value="F::cur(max(0, $limit - $invoices))" :description="$a('of', ['value' => Format::currency($limit, cents: false)])" />
        </x-kole::stat-group>

        <h2 class="fin-title-section">{{ $a('accounts') }}</h2>
        <div class="fin-grid fin-grid--accounts">
            @foreach ($bank as $c)
                @php
                    // balance of each of the last 30 days: the shape of the trend
                    $series = array_map(fn ($i) => F::accountBalance($c, $all, F::day($i - 29)), range(0, 29));
                    $balance = $balances[$c['id']];
                    $month = $series[0] ? ($balance - $series[0]) / abs($series[0]) * 100 : 0;
                @endphp
                <x-kole::card class="fin-account">
                    <div class="fin-account-top">
                        <x-finance.account-icon :account="$c" />
                        <div>
                            <strong>{{ tc($c['name']) }}</strong>
                            <small>{{ tc($c['institution']) }} · {{ tc(F::ACCOUNT_TYPE[$c['type']]) }}</small>
                        </div>
                    </div>
                    <x-kole::money :value="$balance" size="accent" :colorize="$balance < 0" />
                    <small class="fin-account-var">{{ Format::percent($month, sign: true) }}{{ $a('n30Days') }}</small>
                    <x-kole::sparkline :values="$series" class="fin-account-mini" />
                    <div class="fin-account-actions">
                        <x-kole::button :label="$a('statement')" icon="list" size="small" appearance="outline" severity="secondary" :href="url('/solutions/finance/entries?account='.$c['id'])" />
                        <x-kole::button :label="$a('transfer')" icon="arrow-left-right" size="small" appearance="text" severity="secondary"
                                        :href="F::url(['new' => 'transfer', 'account_id' => $c['id'], 'paid' => 1, 'description' => $a('transfer2')])" />
                    </div>
                </x-kole::card>
            @endforeach
        </div>

        <h2 class="fin-title-section">{{ $a('creditCards') }}</h2>
        <div class="fin-grid fin-grid--cards">
            @foreach ($cards as $c)
                @php
                    $invoice = max(0, -$balances[$c['id']]);
                    $used = ! empty($c['limit']) ? $invoice / $c['limit'] : 0;
                    $pending = collect($all)->first(fn ($l) => $l['type'] === 'transfer' && ($l['targetAccount'] ?? null) === $c['id'] && ! $l['paid']);
                @endphp
                <x-kole::card class="fin-card-card">
                    {{-- the drawn card: decorative (the information is next to it, as text) --}}
                    <div class="fin-card" {!! \Celke\Kole\Css::attr(['--fin-cor' => $c['color']]) !!} aria-hidden="true">
                        <div class="fin-card-top"><strong>{{ tc($c['institution']) }}</strong><span class="fin-card-chip"></span></div>
                        <div class="fin-card-number">•••• •••• •••• {{ $c['final'] }}</div>
                        <div class="fin-card-base"><span>{{ $holder }}</span><span class="fin-card-flag"><i></i><i></i></span></div>
                    </div>
                    <div class="fin-card-info">
                        <div>{{ rich('pages.finAccounts.texts.currentStatement') }}<x-kole::money :value="$invoice" size="accent" /></div>
                        <x-kole::progress :value="min(100, $used * 100)" height="sm" :color="$used > 0.9 ? 'danger' : ($used > 0.7 ? 'warning' : 'primary')" :label="$a('limitUsed', ['value' => Format::percent($used * 100, 0)])" />
                        <div class="fin-card-limit">
                            <span>{{ $a('used') }}<x-kole::money :value="$invoice" /></span>
                            <span>{{ $a('limit') }}<x-kole::money :value="$c['limit'] ?? 0" :cents="false" /></span>
                        </div>
                        <dl class="fin-card-dates">
                            <div><dt>{{ $a('closes') }}</dt><dd>{{ F::dateBr($nextDay($c['closing'] ?? 1)) }}</dd></div>
                            <div><dt>{{ $a('due') }}</dt><dd>{{ F::dateBr($pending['date'] ?? $nextDay($c['due'] ?? 10)) }}</dd></div>
                        </dl>
                        <div class="fin-account-actions">
                            @if ($pending)
                                <form method="POST" action="{{ route('demo.finance.paid') }}" class="wb-contents">
                                    @csrf
                                    <input type="hidden" name="ids[]" value="{{ $pending['id'] }}">
                                    <input type="hidden" name="card" value="{{ $c['id'] }}">
                                    <x-kole::button type="submit" :label="$a('payStatement', ['value' => Format::currency($pending['value'])])" icon="check" size="small" />
                                </form>
                            @elseif ($invoice > 0)
                                <x-kole::button :label="$a('payStatement2')" icon="check" size="small"
                                                :href="F::url(['new' => 'transfer', 'account_id' => $bank[0]['id'], 'target' => $c['id'], 'value' => $invoice, 'paid' => 1, 'description' => $a('statement2', ['name' => $c['name']])])" />
                            @else
                                <x-kole::button :label="$a('payStatement2')" icon="check" size="small" disabled />
                            @endif
                            <x-kole::button :label="$a('purchases')" icon="list" size="small" appearance="outline" severity="secondary" :href="url('/solutions/finance/entries?account='.$c['id'])" />
                        </div>
                    </div>
                </x-kole::card>
            @endforeach
        </div>
    </div>
</x-finance.layout>
