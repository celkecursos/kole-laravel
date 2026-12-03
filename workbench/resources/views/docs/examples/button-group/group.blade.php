<div class="demo-line">
    {{-- in Blade, set severity, appearance, format and size on each button --}}
    <x-kole::button-group label="Formatação">
        <x-kole::button icon="arrow-left" tooltip="Voltar" appearance="outline" format="rectangle" />
        <x-kole::button label="Hoje" appearance="outline" format="rectangle" />
        <x-kole::button icon="arrow-right" tooltip="Avançar" appearance="outline" format="rectangle" />
    </x-kole::button-group>
    <x-kole::button-group label="Exportar">
        <x-kole::button label="PDF" icon="file-text" severity="secondary" size="small" />
        <x-kole::button label="Planilha" icon="file-spreadsheet" severity="secondary" size="small" />
        <x-kole::button label="Imprimir" icon="printer" severity="secondary" size="small" />
    </x-kole::button-group>
</div>
