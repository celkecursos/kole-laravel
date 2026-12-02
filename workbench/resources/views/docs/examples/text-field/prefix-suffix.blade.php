<div class="demo-grid-2">
    <x-kole::text-field name="value" label="Valor" prefix="R$" value="150,00" inputmode="decimal" />
    <x-kole::text-field name="site" label="Site" prefix="https://" placeholder="minhaloja">
        <x-slot:suffix><span class="kl-field-prefix">.com.br</span></x-slot:suffix>
    </x-kole::text-field>
    <x-kole::text-field name="q" label="Buscar pedido" icon="search">
        <x-slot:suffix><x-kole::button icon="x" appearance="text" size="small" tooltip="Limpar" /></x-slot:suffix>
    </x-kole::text-field>
</div>
