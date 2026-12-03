<div class="demo-stack">
    <x-kole::progress label="Envio dos arquivos" :value="42" show-value="end" />
    <x-kole::progress label="Meta do mês" :value="78" color="success" height="lg" show-value="inside" :milestones="[50, 100]" />
    <x-kole::progress label="Importação" :value="65" color="accent" appearance="striped" animated show-value="popover" />
    {{-- segments: several parts in the same bar --}}
    <x-kole::progress label="Espaço usado" :segments="[
        ['value' => 35, 'color' => 'primary', 'label' => 'Documentos'],
        ['value' => 20, 'color' => 'success', 'label' => 'Imagens'],
        ['value' => 10, 'color' => 'warning', 'label' => 'Outros'],
    ]" />
</div>
