@php
    $columns = [
        ['id' => 'todo', 'title' => 'A fazer', 'items' => [['id' => '1', 'name' => 'Conferir estoque', 'assignee' => 'Ana'], ['id' => '2', 'name' => 'Emitir notas do dia', 'assignee' => 'Carlos']]],
        ['id' => 'in-progress', 'title' => 'Em andamento', 'items' => [['id' => '3', 'name' => 'Responder clientes', 'assignee' => 'Beatriz']]],
        ['id' => 'done', 'title' => 'Feito', 'items' => []],
    ];
@endphp
<x-kole::drag-board>
    @foreach ($columns as $c)
        <x-kole::drag-column :id="$c['id']" :title="$c['title']">
            @foreach ($c['items'] as $t)
                <x-kole::drag-item :id="$t['id']" :name="$t['name']">
                    {{-- the handle (drag button) goes wherever you want in the item --}}
                    <x-kole::card :title="$t['name']">
                        <x-slot:tools><x-kole::drag-handle /></x-slot:tools>
                        {{ $t['assignee'] }}
                    </x-kole::card>
                </x-kole::drag-item>
            @endforeach
        </x-kole::drag-column>
    @endforeach
</x-kole::drag-board>
