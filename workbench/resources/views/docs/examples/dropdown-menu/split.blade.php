{{-- split: the main action is separate from the arrow that opens the menu --}}
<div data-wb-select-toast="" data-wb-main-toast="Salvo">
    <x-kole::dropdown-menu label="Salvar" icon="save" split :items="[
        ['id' => 'save-new', 'label' => 'Salvar e criar outro'],
        ['id' => 'save-close', 'label' => 'Salvar e fechar'],
    ]" />
</div>
