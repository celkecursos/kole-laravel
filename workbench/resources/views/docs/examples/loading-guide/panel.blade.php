<div class="demo-stack">
    {{-- each card loads on its own: the panel appears little by little --}}
    <x-kole::stat-group>
        <x-kole::stat label="Vendas do mês" value="R$ 184,2 mil" icon="chart-line" color="var(--info-solid)" />
        <x-kole::stat label="Ticket médio" icon="wallet" loading />
    </x-kole::stat-group>
    {{-- spinner: a small piece, when the shape can't be predicted --}}
    <div class="demo-line demo-align-center">
        <x-kole::spinner size="small" label="Sincronizando com o estoque" show-label />
    </div>
</div>
