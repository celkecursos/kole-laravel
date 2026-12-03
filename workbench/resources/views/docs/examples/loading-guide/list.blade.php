@php
    $state = in_array(request('table'), ['loading', 'refreshing', 'ready'], true) ? request('table') : 'loading';
    $orders = [['PED-2026-0001', 'Mercado Bom Preço'], ['PED-2026-0002', 'Padaria Pão Quente'], ['PED-2026-0003', 'Mercearia do Bairro']];
@endphp
<div class="demo-stack-p">
    {{-- the table state comes from the server: loading (first load) · refreshing (paging) · ready --}}
    <x-kole::button-group label="Estado da tabela">
        @foreach (['loading' => 'Primeira carga', 'refreshing' => 'Paginando', 'ready' => 'Pronta'] as $value => $label)
            <x-kole::button :label="$label" :href="'?table='.$value.'#lists'" format="rectangle" size="small" :appearance="$state === $value ? 'solid' : 'outline'" :pressed="$state === $value" />
        @endforeach
    </x-kole::button-group>
    <x-kole::table label="Pedidos" :loading="$state === 'loading'" :refreshing="$state === 'refreshing'" :loading-rows="3">
        <x-slot:header><th scope="col">Pedido</th><th scope="col">Cliente</th></x-slot:header>
        @foreach ($orders as [$number, $customer])
            <tr><td class="is-featured">{{ $number }}</td><td>{{ $customer }}</td></tr>
        @endforeach
    </x-kole::table>
</div>
