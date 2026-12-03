<x-kole::button label="Ver detalhes" icon="panel-right" appearance="outline" data-kl-open="detalhes-pedido" />

<x-kole::dialog id="detalhes-pedido" title="Pedido PED-2026-0042" appearance="side">
    <p class="demo-p-reset">Painel encostado à direita, com a altura da tela. Bom para detalhes e filtros sem sair da listagem.</p>
    <x-slot:footer>
        <x-kole::button label="Fechar" data-kl-close />
    </x-slot:footer>
</x-kole::dialog>
