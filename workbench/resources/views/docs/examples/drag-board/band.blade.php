@php
    $columns = [
        ['id' => 'inbox', 'title' => 'Entrada', 'items' => [['id' => 'a', 'name' => 'Pedido 1042'], ['id' => 'b', 'name' => 'Pedido 1043'], ['id' => 'c', 'name' => 'Pedido 1044']]],
        ['id' => 'picking', 'title' => 'Separação', 'items' => [['id' => 'd', 'name' => 'Pedido 1040']]],
        ['id' => 'shipping', 'title' => 'Envio', 'items' => []],
        ['id' => 'delivered', 'title' => 'Entregue', 'items' => [['id' => 'e', 'name' => 'Pedido 1031']]],
    ];
@endphp
{{-- on drop: kl-drop / kl-column-drop with what the server needs to save (here, in the line below) --}}
<div class="demo-stack" data-wb-board-log>
    <x-kole::drag-board layout="band" column-width="13rem" draggable-columns>
        @foreach ($columns as $c)
            {{-- keep: what was delivered doesn't come back --}}
            <x-kole::drag-column :id="$c['id']" :title="$c['title']" :keep="$c['id'] === 'delivered'">
                <x-slot:header>
                    <strong class="demo-line"><x-kole::drag-handle column /><span><span>{{ $c['title'] }}</span> ({{ count($c['items']) }})</span></strong>
                </x-slot:header>
                @foreach ($c['items'] as $i)
                    <x-kole::drag-item :id="$i['id']" :name="$i['name']">
                        <x-kole::card :title="$i['name']">
                            <x-slot:tools><x-kole::drag-handle /></x-slot:tools>
                            Cliente final
                        </x-kole::card>
                    </x-kole::drag-item>
                @endforeach
            </x-kole::drag-column>
        @endforeach
    </x-kole::drag-board>
    <small aria-live="polite" data-wb-log data-wb-position="posição" data-wb-column="Coluna">Arraste um pedido ou uma coluna.</small>
</div>
