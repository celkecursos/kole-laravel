@php
    // in the app: Order::paginate(6) — any paginator works
    $customers = ['Mercado Bom Preço', 'Padaria Pão Quente', 'Mercearia do Bairro', 'Supermercado Central', 'Empório Sabor'];
    $statuses = ['Pago', 'Em aberto', 'Pago', 'Cancelado', 'Pago'];
    $orders = collect(range(0, 22))->map(fn ($i) => [
        'number' => 'PED-2026-'.str_pad($i + 1, 4, '0', STR_PAD_LEFT),
        'customer' => $customers[$i % 5],
        'total' => round(120 + (($i * 37) % 90) * 21.5, 2),
        'status' => $statuses[($i * 3) % 5],
    ]);
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($orders->forPage($page, 6), $orders->count(), 6, $page, ['path' => request()->url()]);
@endphp
<x-kole::card-list label="Pedidos" :paginator="$paginator" min-width="14rem">
    @foreach ($paginator as $p)
        <x-kole::card :title="$p['number']" :subtitle="$p['customer']">
            <x-slot:tools><x-kole::badge :label="$p['status']" :color="$p['status'] === 'Pago' ? 'success' : 'warning'" appearance="soft" /></x-slot:tools>
            <strong>R$&nbsp;{{ number_format($p['total'], 2, ',', '.') }}</strong>
        </x-kole::card>
    @endforeach
</x-kole::card-list>
