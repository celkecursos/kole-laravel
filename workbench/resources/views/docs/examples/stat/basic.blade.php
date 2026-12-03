{{-- stat-group = the grid of dashboard cards --}}
<x-kole::stat-group>
    <x-kole::stat label="Vendas do mês" value="R$ 184,2 mil" icon="chart-line" color="var(--info-solid)" :change="12"
                  :trend="[120, 132, 128, 150, 162, 158, 184]" />
    <x-kole::stat label="Pedidos abertos" :value="37" icon="shopping-cart" color="var(--success-solid)" href="/docs/components/table" />
    {{-- good-change="low": going down is good (cancellations, lead time) --}}
    <x-kole::stat label="Cancelamentos" value="2,1%" icon="circle-x" color="var(--danger-solid)" :change="-0.4" good-change="low" />
    <x-kole::stat label="Ticket médio" icon="wallet" loading />
</x-kole::stat-group>
