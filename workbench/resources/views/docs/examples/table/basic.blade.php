@php
    // in the app: Order::query()->paginate()
    $customers = ['Mercado Bom Preço', 'Padaria Pão Quente', 'Mercearia do Bairro', 'Supermercado Central', 'Empório Sabor'];
    $statuses = ['Pago', 'Em aberto', 'Pago', 'Cancelado', 'Pago'];
    $orders = collect(range(0, 22))->map(fn ($i) => [
        'id' => $i + 1,
        'number' => 'PED-2026-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
        'customer' => $customers[$i % 5],
        'total' => round(120 + (($i * 37) % 90) * 21.5, 2),
        'status' => $statuses[($i * 3) % 5],
    ]);
@endphp
<x-kole::table label="Pedidos">
    <x-slot:header>
        <th scope="col">Pedido</th>
        <th scope="col">Cliente</th>
        <th scope="col" class="is-right">Total</th>
        <th scope="col">Situação</th>
        <th class="kl-table-col-actions" scope="col">Ações</th>
    </x-slot:header>
    @foreach ($orders->take(5) as $o)
        <tr>
            <td class="is-featured">{{ $o['number'] }}</td>
            <td>{{ $o['customer'] }}</td>
            <td class="is-right">R$&nbsp;{{ number_format($o['total'], 2, ',', '.') }}</td>
            {{-- the status badge --}}
            <td><x-kole::status :label="$o['status']" :severity="$o['status'] === 'Pago' ? 'success' : ($o['status'] === 'Cancelado' ? 'danger' : 'warning')" /></td>
            <td class="kl-table-col-actions">
                <div class="kl-table-actions">
                    <x-kole::row-action icon="eye" label="Visualizar" severity="primary" href="#" />
                    <x-kole::row-action icon="trash-2" label="Excluir" severity="danger" method="delete"
                        :href="route('examples.echo')" :confirm="'Excluir '.$o['number'].'?'" />
                </div>
            </td>
        </tr>
    @endforeach
</x-kole::table>
