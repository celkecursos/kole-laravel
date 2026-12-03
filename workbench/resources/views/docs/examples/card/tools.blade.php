<div class="demo-grid-2">
    {{-- collapsible and full-screen: buttons in the header --}}
    <x-kole::card title="Vendas por vendedor" collapsible full-screen>
        Ana: R$ 12,4 mil · Carlos: R$ 9,8 mil · Beatriz: R$ 7,1 mil
    </x-kole::card>
    {{-- dismissible: the × takes the card away (and fires kl-close on it) --}}
    <x-kole::card title="Dica do sistema" color="info" dismissible>
        Use Ctrl K para buscar qualquer página.
    </x-kole::card>
</div>
