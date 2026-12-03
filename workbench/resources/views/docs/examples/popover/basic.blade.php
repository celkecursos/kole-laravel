<div class="demo-line">
    <x-kole::popover title="Frete grátis" content="Pedidos acima de R$ 300 em Curitiba e região metropolitana.">
        <x-kole::button label="Sobre o frete" appearance="outline" />
    </x-kole::popover>
    <x-kole::popover appearance="header" color="accent" position="bottom" title="Novidade" content="Agora dá para exportar os pedidos em planilha.">
        <x-kole::button label="Cabeçalho colorido" severity="accent" appearance="outline" />
    </x-kole::popover>
    {{-- trigger="hover": opens on hover and focus, like a rich tooltip --}}
    <x-kole::popover trigger="hover" position="right" content="Abre no hover e no foco.">
        <x-kole::button label="Passe o mouse" appearance="text" />
    </x-kole::popover>
</div>
