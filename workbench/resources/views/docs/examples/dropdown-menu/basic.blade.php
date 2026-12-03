@php
    $items = [
        ['type' => 'title', 'label' => 'Pedido'],
        ['id' => 'duplicate', 'label' => 'Duplicar', 'icon' => 'copy'],
        ['id' => 'print', 'label' => 'Imprimir', 'icon' => 'printer', 'extra' => 'Ctrl P'],
        ['type' => 'divider'],
        ['id' => 'delete', 'label' => 'Excluir', 'icon' => 'trash-2'],
    ];
@endphp
{{-- picking an item fires kl-select (the id in event.detail); here a toast shows it --}}
<div class="demo-line" data-wb-select-toast="Escolheu:">
    <x-kole::dropdown-menu label="Ações" :items="$items" />
    <x-kole::dropdown-menu label="Opções" appearance="outline" severity="secondary" :items="$items" />
    {{-- icon only: give it a name with aria-label --}}
    <x-kole::dropdown-menu icon="ellipsis-vertical" aria-label="Mais ações" appearance="text" no-arrow :items="$items" />
</div>
