@php
    $orders = [['PED-2026-0001', 'Mercado Bom Preço'], ['PED-2026-0002', 'Padaria Pão Quente'], ['PED-2026-0003', 'Mercearia do Bairro']];
@endphp
{{-- in the app the state comes from the request: :loading, :error (true or a message) and :empty --}}
<div class="demo-stack-p" data-wb-states>
    <x-kole::choice-group name="table_state" aria-label="Estado da tabela" value="empty"
        :options="[['value' => 'loading', 'label' => 'Carregando'], ['value' => 'empty', 'label' => 'Vazia'], ['value' => 'error', 'label' => 'Erro']]" />
    @foreach (['loading', 'empty', 'error'] as $state)
        <div data-wb-state="{{ $state }}" @if ($state !== 'empty') hidden @endif>
            <x-kole::table label="Pedidos" :loading="$state === 'loading'" :empty="$state === 'empty'"
                :error="$state === 'error' ? 'Não foi possível carregar os pedidos.' : null" reloadable data-wb-reload-to="empty"
                empty-title="Nenhum pedido encontrado" empty-description="Ajuste os filtros ou cadastre um pedido novo.">
                <x-slot:header>
                    <th scope="col">Pedido</th>
                    <th scope="col">Cliente</th>
                </x-slot:header>
                @foreach ($orders as [$number, $customer])
                    <tr><td class="is-featured">{{ $number }}</td><td>{{ $customer }}</td></tr>
                @endforeach
                <x-slot:emptyActions><x-kole::button label="Novo pedido" icon="plus" size="small" /></x-slot:emptyActions>
            </x-kole::table>
        </div>
    @endforeach
</div>
