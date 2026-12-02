<div class="demo-grid-2">
    {{-- multiple: several open at the same time --}}
    <x-kole::accordion multiple variant="soft" color="primary" separated icon="more">
        <x-kole::accordion-item value="a" title="Dados gerais">Nome, CNPJ e contato.</x-kole::accordion-item>
        <x-kole::accordion-item value="b" title="Endereço">Rua, número e cidade.</x-kole::accordion-item>
    </x-kole::accordion>
    <x-kole::accordion variant="outline" icon-position="start">
        <x-kole::accordion-item value="a" title="Primeira seção">Conteúdo da primeira seção.</x-kole::accordion-item>
        <x-kole::accordion-item value="b" title="Indisponível" disabled>—</x-kole::accordion-item>
    </x-kole::accordion>
</div>
