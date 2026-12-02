@php
    $bug = ['label' => 'Bug', 'color' => 'danger'];
    $question = ['label' => 'Dúvida', 'color' => 'info'];
    $columns = [
        ['id' => 'new', 'title' => 'Novos', 'cards' => [
            ['id' => '1', 'title' => 'Erro ao emitir boleto', 'tags' => [$bug]],
            ['id' => '2', 'title' => 'Como trocar a senha?', 'tags' => [$question]],
            ['id' => '3', 'title' => 'Relatório em branco', 'tags' => [$bug]],
            ['id' => '4', 'title' => 'Onde vejo as notas?', 'tags' => [$question]],
        ]],
        ['id' => 'support', 'title' => 'Em atendimento', 'cards' => [['id' => '5', 'title' => 'Importar planilha de clientes', 'tags' => [$question]]]],
        // accept: only bugs go to development
        ['id' => 'dev', 'title' => 'Com o desenvolvimento', 'color' => 'danger', 'accept' => ['Bug'], 'cards' => []],
        ['id' => 'resolved', 'title' => 'Resolvidos', 'color' => 'success', 'cards' => []],
    ];
@endphp
<div class="demo-stack">
    {{-- the filter: inputs marked with data-kl-filter inside the element the kanban points to --}}
    <div class="demo-line" id="ex-ticket-filter">
        <x-kole::text-field icon="search" placeholder="Buscar chamado" aria-label="Buscar chamado" data-kl-filter="text" />
        <x-kole::choice-group aria-label="Tipo" value="all" data-kl-filter="tag" :options="['all' => 'Todos', 'Bug' => 'Bugs', 'Dúvida' => 'Dúvidas']" />
    </div>
    {{-- fixed height: each column scrolls inside --}}
    <x-kole::kanban :columns="$columns" filter="ex-ticket-filter" column-width="15rem" height="20rem" reorder-action />
</div>
