{{-- distribution="between": the first group on the left, the rest on the right --}}
<x-kole::button-toolbar label="Ações do pedido" distribution="between">
    <x-kole::button label="Excluir" icon="trash-2" severity="danger" appearance="text" />
    <div class="demo-line">
        <x-kole::button label="Cancelar" severity="secondary" appearance="outline" />
        <x-kole::button label="Salvar" icon="save" />
    </div>
</x-kole::button-toolbar>
