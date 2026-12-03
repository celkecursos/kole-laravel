@php
    $columns = [
        ['id' => 'todo', 'title' => 'A fazer', 'color' => 'neutral', 'cards' => [
            ['id' => '1', 'title' => 'Conferir o estoque', 'priority' => 'medium'],
            ['id' => '2', 'title' => 'Emitir as notas do dia', 'priority' => 'high'],
        ]],
        ['id' => 'in-progress', 'title' => 'Em andamento', 'color' => 'info', 'limit' => 2, 'cards' => [['id' => '3', 'title' => 'Responder os clientes']]],
        ['id' => 'done', 'title' => 'Concluído', 'color' => 'success', 'cards' => []],
    ];
@endphp
{{-- with URLs the actions POST to the server; with `true` they stay in the page (here a toast shows the events) --}}
<div data-wb-kanban-toast data-wb-position="posição" data-wb-column="Coluna">
    <x-kole::kanban :columns="$columns" reorder-action :card-action="true" :column-action="true" column-drop />
</div>
