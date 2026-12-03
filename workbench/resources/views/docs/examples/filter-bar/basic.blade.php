@php
    // it's a GET form: Search reloads the page with the filters in the query string
    $statuses = ['open' => 'Em aberto', 'paid' => 'Pago', 'canceled' => 'Cancelado'];
    $applied = [];
    if (request('customer')) {
        $applied[] = ['field' => 'Cliente', 'label' => request('customer'), 'removeHref' => request()->fullUrlWithoutQuery('customer')];
    }
    if (isset($statuses[request('status')])) {
        $applied[] = ['field' => 'Situação', 'label' => $statuses[request('status')], 'removeHref' => request()->fullUrlWithoutQuery('status')];
    }
@endphp
<x-kole::filter-bar :applied="$applied" :clear-href="request()->url()">
    <x-kole::text-field name="customer" variant="inline" label="Cliente" placeholder="Nome ou nº do pedido" :value="request('customer')" />
    <x-kole::select-field name="status" variant="inline" label="Situação" placeholder="Todas" :options="$statuses" :value="request('status')" clear-button />
</x-kole::filter-bar>
