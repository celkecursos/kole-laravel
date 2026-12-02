@php
    // in the app: validate the column, then Order::orderBy($column, $direction)->paginate($perPage)
    $customers = ['Mercado Bom Preço', 'Padaria Pão Quente', 'Mercearia do Bairro', 'Supermercado Central', 'Empório Sabor'];
    $orders = collect(range(0, 22))->map(fn ($i) => [
        'id' => $i + 1,
        'number' => 'PED-2026-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
        'customer' => $customers[$i % 5],
        'total' => round(120 + (($i * 37) % 90) * 21.5, 2),
    ]);
    $column = in_array(request('sort'), ['number', 'customer', 'total'], true) ? request('sort') : 'number';
    $direction = request('direction') === 'desc' ? 'desc' : 'asc';
    $perPage = in_array((int) request('per_page'), [5, 10, 20], true) ? (int) request('per_page') : 5;
    $sorted = $direction === 'asc' ? $orders->sortBy($column) : $orders->sortByDesc($column);
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($sorted->forPage($page, $perPage)->values(), $sorted->count(), $perPage, $page, ['path' => request()->url(), 'query' => request()->query()]);
@endphp
<x-kole::table label="Pedidos" :paginator="$paginator" :per-page="[5, 10, 20]">
    <x-slot:header>
        {{-- selection: the checked rows go with the form (name="ids[]"); the table fires kl-selection --}}
        <x-kole::table-select-all />
        <x-kole::table-sort column="number">Pedido</x-kole::table-sort>
        <x-kole::table-sort column="customer">Cliente</x-kole::table-sort>
        <x-kole::table-sort column="total" align="right">Total</x-kole::table-sort>
    </x-slot:header>
    @foreach ($paginator as $o)
        <tr>
            <x-kole::table-select name="ids[]" :value="$o['id']" :n="$loop->iteration" />
            <td class="is-featured">{{ $o['number'] }}</td>
            <td>{{ $o['customer'] }}</td>
            <td class="is-right">{{ number_format($o['total'], 2, '.', '') }}</td>
        </tr>
    @endforeach
</x-kole::table>
