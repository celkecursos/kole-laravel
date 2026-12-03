<div class="demo-line">
    <x-kole::button label="Novo pedido" icon="plus" />
    <x-kole::button label="Próximo" icon="arrow-right" icon-position="right" appearance="outline" />
    <x-kole::button label="Baixar" icon="download" highlighted-icon severity="success" />
    {{-- icon only: the tooltip also gives the accessible name --}}
    <x-kole::button icon="pencil" tooltip="Editar" appearance="soft" />
    <x-kole::button icon="trash-2" tooltip="Excluir" severity="danger" appearance="soft" />
</div>
