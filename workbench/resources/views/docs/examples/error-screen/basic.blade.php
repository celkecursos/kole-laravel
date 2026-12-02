{{-- full-screen="contained": inside an area; the default (full) takes the window --}}
<x-kole::error-screen full-screen="contained" code="404" title="Página não encontrada" icon="search">
    O endereço pode ter mudado ou a página foi removida.
    <x-slot:actions>
        <x-kole::button label="Voltar" icon="arrow-left" severity="secondary" appearance="outline" />
        <x-kole::button label="Ir para o painel" icon="house" href="/" />
    </x-slot:actions>
</x-kole::error-screen>
