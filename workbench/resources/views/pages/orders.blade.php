{{-- kole-react demo/pages/Listing.tsx — here the filters, sorting and paging are in the query string --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoData;

    $o = fn (string $k, array $v = []) => t('pages.orders.texts.'.$k, $v);
    $criteria = ['customer' => trim((string) request('customer')), 'payment' => request('payment'), 'status' => request('status')];
    $criteria['payment'] = in_array($criteria['payment'], DemoData::PAYMENTS, true) ? $criteria['payment'] : null;
    $criteria['status'] = in_array($criteria['status'], DemoData::STATUSES, true) ? $criteria['status'] : null;

    $deleted = session('demo.orders.deleted', []);
    $rows = collect(DemoData::orders())
        ->reject(fn ($r) => in_array($r['id'], $deleted, true))
        ->filter(fn ($r) => (! $criteria['customer'] || str_contains(mb_strtolower($r['customer'].' '.$r['number']), mb_strtolower($criteria['customer'])))
            && (! $criteria['payment'] || $r['payment'] === $criteria['payment'])
            && (! $criteria['status'] || $r['status'] === $criteria['status']));

    // sorting: only the allowed columns (in the app: validate before orderBy)
    if (! request()->has('sort')) {
        request()->query->add(['sort' => 'number', 'direction' => 'desc']);
    }
    $sort = in_array(request('sort'), ['number', 'customer', 'items', 'total', 'delivery'], true) ? request('sort') : 'number';
    $direction = request('direction') === 'asc' ? 'asc' : 'desc';
    $rows = $direction === 'asc' ? $rows->sortBy($sort) : $rows->sortByDesc($sort);

    $perPage = in_array((int) request('per_page'), [10, 20, 50, 100], true) ? (int) request('per_page') : 10;
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($rows->forPage($page, $perPage)->values(), $rows->count(), $perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);

    $date = fn (string $iso) => \Illuminate\Support\Carbon::parse($iso)->format(\Celke\Kole\Language::current() === 'en' ? 'n/j/Y' : 'd/m/Y');
    $applied = array_values(array_filter([
        $criteria['customer'] ? ['field' => $o('customer'), 'label' => $criteria['customer'], 'removeHref' => request()->fullUrlWithoutQuery(['customer', 'page'])] : null,
        $criteria['payment'] ? ['field' => $o('payment'), 'label' => tc($criteria['payment']), 'removeHref' => request()->fullUrlWithoutQuery(['payment', 'page'])] : null,
        $criteria['status'] ? ['field' => $o('status'), 'label' => tc($criteria['status']), 'removeHref' => request()->fullUrlWithoutQuery(['status', 'page'])] : null,
    ]));
    $translated = fn (array $values) => array_combine($values, array_map('tc', $values));
    $json = fn (array $v) => json_encode($v, JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="t('pages.orders.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.orders.title')" breadcrumb icon="shopping-cart">
            <x-slot:actions>
                <x-kole::button :label="$o('export', ['n' => '{n}'])" icon="download" severity="secondary" hidden data-wb-export
                                :data-kl-toast="$json(['severity' => 'info', 'title' => $o('exportStarted')])" />
                <x-kole::button :label="$o('newOrder')" icon="plus" href="/orders/new" />
            </x-slot:actions>
        </x-kole::page-header>

        <x-kole::filter-bar :applied="$applied" :clear-href="request()->url()">
            <x-kole::text-field name="customer" variant="inline" :label="$o('customer')" :placeholder="$o('nameOrderNo')" :value="$criteria['customer']" />
            <x-kole::select-field name="payment" variant="inline" :label="$o('payment')" :placeholder="$o('all')" :options="$translated(DemoData::PAYMENTS)" :value="$criteria['payment']" clear-button />
            <x-kole::select-field name="status" variant="inline" :label="$o('status')" :placeholder="$o('all2')" :options="$translated(DemoData::STATUSES)" :value="$criteria['status']" clear-button />
        </x-kole::filter-bar>

        <x-kole::table :label="$o('orders')" :paginator="$paginator" :per-page="[10, 20, 50, 100]" :empty-description="$o('adjustFiltersSearchAgain')" data-wb-selection>
            <x-slot:header>
                <x-kole::table-select-all />
                <x-kole::table-sort column="number" :attributes="new \Illuminate\View\ComponentAttributeBag(['data-kl-vars' => \Celke\Kole\Css::vars(['width' => '9.5rem'])])">{{ $o('order') }}</x-kole::table-sort>
                <x-kole::table-sort column="customer">{{ $o('customer') }}</x-kole::table-sort>
                <th scope="col" class="is-center">{{ $o('state') }}</th>
                <x-kole::table-sort column="items" align="right">{{ $o('items') }}</x-kole::table-sort>
                <x-kole::table-sort column="total" align="right">{{ $o('total') }}</x-kole::table-sort>
                <th scope="col">{{ $o('payment') }}</th>
                <x-kole::table-sort column="delivery">{{ $o('delivery') }}</x-kole::table-sort>
                <th scope="col">{{ $o('status') }}</th>
                <th class="kl-table-col-actions" scope="col">{{ __('kole::messages.table.actions') }}</th>
            </x-slot:header>
            @foreach ($paginator as $r)
                <tr>
                    <x-kole::table-select :value="$r['id']" :n="$loop->iteration" />
                    <td class="is-featured">{{ $r['number'] }}</td>
                    <td>{{ $r['customer'] }}</td>
                    <td class="is-center">{{ $r['uf'] }}</td>
                    <td class="is-right">{{ $r['items'] }}</td>
                    <td class="is-right">{{ Format::currency($r['total']) }}</td>
                    <td>{{ tc($r['payment']) }}</td>
                    <td>{{ $date($r['delivery']) }}</td>
                    <td><x-kole::status :label="tc($r['status'])" :severity="DemoData::SEVERITY[$r['status']]" /></td>
                    <td class="kl-table-col-actions">
                        <div class="kl-table-actions">
                            <x-kole::row-action icon="eye" :label="$o('view')" severity="primary" :data-kl-toast="$json(['severity' => 'info', 'title' => $r['number'], 'detail' => $r['customer']])" />
                            <x-kole::row-action icon="pencil" :label="$o('edit')" severity="accent" href="/orders/new" />
                            <x-kole::row-action icon="trash-2" :label="$o('delete')" severity="danger" method="delete" :href="route('demo.orders.destroy', $r['id'])"
                                                :confirm="$o('orderWillPermanentlyRemoved', ['number' => $r['number'], 'customer' => $r['customer']])"
                                                :confirm-title="$o('deleteOrder')" :confirm-label="tc('Excluir')" />
                        </div>
                    </td>
                </tr>
            @endforeach
            <x-slot:emptyActions>
                <x-kole::button :label="$o('clearFilters')" severity="secondary" :href="request()->url()" />
            </x-slot:emptyActions>
        </x-kole::table>
    </div>
</x-layouts.demo>
