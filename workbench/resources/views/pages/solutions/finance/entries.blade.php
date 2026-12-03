{{--
    kole-react demo/pages/solutions/finance/Entries.tsx — the filters are a GET form (?q, type, account,
    category, status, center, contact, sort, direction, page); the selection marks as paid or deletes.
--}}
@php
    use Celke\Kole\Text;
    use Workbench\App\Docs\DemoFinance as F;

    $e = fn (string $k, array $v = []) => t('pages.finEntries.texts.'.$k, $v);
    $space = F::space();
    $company = $space === 'business';
    $period = F::period();
    $accounts = F::accountsOf($space);
    $pick = fn (string $key, array $allowed) => in_array(request($key), $allowed, true) ? request($key) : null;
    $f = [
        'q' => trim((string) request('q')),
        'type' => $pick('type', ['income', 'expense', 'transfer']) ?? 'all',
        'account' => $pick('account', array_column($accounts, 'id')),
        'category' => $pick('category', array_column(F::categoriesOf($space), 'id')),
        'status' => $pick('status', ['paid', 'pending', 'overdue']),
        'center' => $company ? $pick('center', array_column(F::COST_CENTERS, 'id')) : null,
        'contact' => $company ? $pick('contact', array_column(F::CONTACTS, 'id')) : null,
    ];
    if ($f['type'] === 'transfer') {
        $f['category'] = null;
    }
    $filtering = $f['q'] !== '' || $f['type'] !== 'all' || array_filter([$f['account'], $f['category'], $f['status'], $f['center'], $f['contact']]);
    $inStatus = fn (string $fs, string $s) => $fs === 'paid' ? in_array($s, ['paid', 'received'], true) : ($fs === 'overdue' ? $s === 'overdue' : in_array($s, ['pending', 'today', 'overdue'], true));
    $term = Text::normalize($f['q']);
    $filtered = array_values(array_filter(F::inRange(F::ofSpace(F::entries(), $space), $period), fn ($x) => ($f['type'] === 'all' || $x['type'] === $f['type'])
        && (! $f['account'] || $x['account'] === $f['account'] || ($x['targetAccount'] ?? null) === $f['account'])
        && (! $f['category'] || ($x['category'] ?? null) === $f['category'])
        && (! $f['status'] || $inStatus($f['status'], F::status($x)))
        && (! $f['center'] || ($x['costCenter'] ?? null) === $f['center'])
        && (! $f['contact'] || ($x['contact'] ?? null) === $f['contact'])
        && ($term === '' || str_contains(Text::normalize(tc($x['description']).' '.tc(F::category($x['category'] ?? null)['name'] ?? '').' '.($x['note'] ?? '')), $term))));
    // order: date (newest first) by default; amount and description on the header
    $sort = in_array(request('sort'), ['date', 'description', 'value'], true) ? request('sort') : 'date';
    $direction = request('sort') ? (request('direction') === 'asc' ? 'asc' : 'desc') : 'desc';
    request()->query->add(['sort' => $sort, 'direction' => $direction]);
    $key = fn ($x) => $sort === 'value' ? ($x['type'] === 'expense' ? -$x['value'] : $x['value']) : ($sort === 'description' ? Text::normalize($x['description']) : $x['date']);
    usort($filtered, fn ($a, $b) => ($key($a) > $key($b) ? 1 : ($key($a) < $key($b) ? -1 : 0)) * ($direction === 'asc' ? 1 : -1));

    $sum = F::totals($filtered);
    $pending = count(array_filter($filtered, fn ($x) => ! $x['paid']));
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(array_slice($filtered, ($page - 1) * 15, 15), count($filtered), 15, $page, ['path' => request()->url(), 'query' => request()->except('page')]);
    $categories = F::categoriesOf($space, in_array($f['type'], ['income', 'expense'], true) ? $f['type'] : null);
    $periodText = \Celke\Kole\Period::label($period);
    $clear = url('/solutions/finance/entries');
    $typeLink = fn (string $type) => url('/solutions/finance/entries').'?'.http_build_query(array_filter(['type' => $type === 'all' ? null : $type, 'q' => $f['q'] ?: null, 'account' => $f['account'], 'status' => $f['status'], 'center' => $f['center'], 'contact' => $f['contact']]));
@endphp
<x-finance.layout :title="t('pages.finEntries.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finEntries.title')" icon="list" />

        <div class="fin-summary" aria-label="{{ $e('summary', ['value' => $periodText]) }}">
            <div>{{ rich('pages.finEntries.texts.income') }}<x-kole::money :value="$sum['income']" type="income" size="large" /></div>
            <div>{{ rich('pages.finEntries.texts.expenses') }}<x-kole::money :value="$sum['expenses']" type="expense" size="large" /></div>
            <div>{{ rich('pages.finEntries.texts.result') }}<x-kole::money :value="$sum['balance']" colorize sign size="large" /></div>
            <div>{{ rich('pages.finEntries.texts.pending') }}<strong class="fin-summary-n">{{ $pending }}</strong></div>
        </div>

        <div class="fin-filters">
            <x-kole::pill-filter :label="$e('type')" :value="$f['type']" :options="[
                ['value' => 'all', 'label' => $e('all'), 'href' => $typeLink('all')],
                ['value' => 'income', 'label' => $e('income2'), 'href' => $typeLink('income')],
                ['value' => 'expense', 'label' => $e('expenses2'), 'href' => $typeLink('expense')],
                ['value' => 'transfer', 'label' => $e('transfers'), 'href' => $typeLink('transfer')],
            ]" />
            <form class="fin-filters-fields" method="GET" action="{{ $clear }}" data-wb-autosubmit>
                @if ($f['type'] !== 'all')
                    <input type="hidden" name="type" value="{{ $f['type'] }}">
                @endif
                <x-kole::text-field name="q" icon="search" :aria-label="$e('searchTransactions')" :placeholder="$e('searchDescription')" :value="$f['q']" />
                <x-kole::select-field name="account" :aria-label="$e('account')" :placeholder="$e('allAccounts')" clear-button :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], $accounts)" :value="$f['account']" />
                @if ($f['type'] !== 'transfer')
                    <x-kole::select-field name="category" :aria-label="$e('category')" :placeholder="$e('allCategories')" clear-button with-search :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], $categories)" :value="$f['category']" />
                @endif
                <x-kole::select-field name="status" :aria-label="$e('status')" :placeholder="$e('anyStatus')" clear-button :value="$f['status']"
                                      :options="[['value' => 'paid', 'label' => $e('paidReceived')], ['value' => 'pending', 'label' => $e('pending2')], ['value' => 'overdue', 'label' => $e('overdue')]]" />
                @if ($company)
                    <x-kole::select-field name="center" :aria-label="$e('costCenter')" :placeholder="$e('allCenters')" clear-button :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], F::COST_CENTERS)" :value="$f['center']" />
                    <x-kole::select-field name="contact" :aria-label="$e('customerSupplier')" :placeholder="$e('customersSuppliers')" clear-button with-search :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], F::CONTACTS)" :value="$f['contact']" />
                @endif
                @if ($filtering)
                    <x-kole::button :label="$e('clear')" icon="funnel-x" appearance="text" severity="secondary" :href="$clear" />
                @endif
            </form>
        </div>

        {{-- the selection's actions (workbench.js shows it, counts and fills the ids) --}}
        <div class="fin-selection" role="region" aria-label="{{ $e('actionsSelected') }}" data-wb-fin-selection hidden>
            <span><strong data-wb-fin-count>0</strong>{{ $e('selected') }}<x-kole::money :value="0" colorize sign strong data-wb-fin-total /></span>
            <form method="POST" action="{{ route('demo.finance.paid') }}" data-wb-fin-ids>
                @csrf
                <input type="hidden" name="bulk" value="1">
                <x-kole::button type="submit" :label="$e('markPaid')" icon="check" severity="success" size="small" data-wb-fin-pay />
            </form>
            <form method="POST" action="{{ route('demo.finance.delete') }}" data-wb-fin-ids data-wb-fin-delete
                  data-kl-confirm="{{ $e('theyLeaveBalancesReports') }}" data-kl-confirm-label="{{ tc('Excluir') }}" data-kl-confirm-severity="danger"
                  data-wb-one="{{ $e('delete', ['n' => 1, 'v' => tc('lançamento')]) }}" data-wb-many="{{ $e('delete', ['n' => '__n__', 'v' => tc('lançamentos')]) }}">
                @csrf
                <x-kole::button type="submit" :label="$e('delete2')" icon="trash-2" severity="danger" appearance="outline" size="small" />
            </form>
            <x-kole::button :label="$e('deselect')" appearance="text" severity="secondary" size="small" data-wb-fin-deselect />
        </div>

        <x-kole::table :label="$e('transactions', ['value' => $periodText])" class="fin-table" :paginator="count($filtered) > 15 ? $paginator : null" :empty="! $filtered" data-wb-fin-table
                       :empty-title="$filtering ? $e('nothingMatchesTheseFilters') : $e('noTransactionsPeriod')" :empty-description="$filtering ? $e('changeFiltersPeriod') : $e('recordIncomeExpenseGet')" empty-icon="receipt">
            <x-slot:header>
                <x-kole::table-select-all />
                <x-kole::table-sort column="date" first-direction="desc" data-kl-vars="width:7rem">{{ $e('date') }}</x-kole::table-sort>
                <x-kole::table-sort column="description">{{ $e('description') }}</x-kole::table-sort>
                <th scope="col">{{ $e('account') }}</th>
                <th scope="col">{{ $e('status') }}</th>
                <x-kole::table-sort column="value" align="right" first-direction="desc">{{ $e('amount') }}</x-kole::table-sort>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            <x-slot:emptyActions>
                @if ($filtering)
                    <x-kole::button :label="$e('clearFilters')" severity="secondary" :href="$clear" />
                @else
                    <x-kole::button :label="$e('newExpense')" icon="plus" :href="F::url(['new' => 'expense'])" />
                @endif
            </x-slot:emptyActions>
            @foreach ($paginator as $i => $l)
                @php
                    $cat = F::category($l['category'] ?? null);
                    $contact = F::contact($l['contact'] ?? null);
                    $s = F::STATUSES[F::status($l)];
                @endphp
                <tr data-kl-row data-wb-fin-value="{{ $l['type'] === 'income' ? $l['value'] : ($l['type'] === 'expense' ? -$l['value'] : 0) }}" data-wb-fin-paid="{{ $l['paid'] ? 1 : 0 }}">
                    <x-kole::table-select :value="$l['id']" :n="$i + 1" />
                    <td>{{ F::dateBr($l['date']) }}</td>
                    <td>
                        <span class="fin-cell-desc">
                            <x-finance.category-icon :category="$cat" :transfer="$l['type'] === 'transfer'" />
                            <span>
                                <strong>{{ tc($l['description']) }}</strong>
                                <small>
                                    {{ $l['type'] === 'transfer' ? tc(F::account($l['account'])['name']).' → '.tc(F::account($l['targetAccount'] ?? null)['name'] ?? '') : tc($cat['name'] ?? '') }}@if ($contact) · {{ tc($contact['name']) }}@endif
                                    @if (! empty($l['installment']))
                                        <x-kole::badge color="neutral" appearance="soft">{{ $l['installment']['number'] }}/{{ $l['installment']['total'] }}</x-kole::badge>
                                    @endif
                                    @if (! empty($l['recurring']))
                                        {!! \Celke\Kole\Icons::svg('repeat', 'fin-recurring') !!}
                                    @endif
                                </small>
                            </span>
                        </span>
                    </td>
                    <td>{{ $l['type'] === 'transfer' ? '—' : tc(F::account($l['account'])['name']) }}</td>
                    <td><x-kole::status :label="tc($s['label'])" :severity="$s['severity']" :icon="$s['icon']" /></td>
                    <td class="is-right"><x-kole::money :value="$l['value']" :type="$l['type'] === 'transfer' ? 'neutral' : $l['type']" strong /></td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            @if (! $l['paid'])
                                <x-kole::row-action icon="check" :label="$l['type'] === 'income' ? $e('markReceived') : $e('markPaid')" severity="primary" method="post" :href="route('demo.finance.paid', ['ids' => [$l['id']]])" />
                            @else
                                <x-kole::row-action icon="pencil" :label="$e('edit')" severity="primary" :href="F::url(['edit' => $l['id']])" />
                            @endif
                        </div>
                    </td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-finance.layout>
