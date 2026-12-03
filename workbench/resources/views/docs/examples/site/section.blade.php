<x-kole::site-section background="surface" spacing="compact" label="Recursos">
    <x-kole::section-header eyebrow="Recursos" title="Tudo o que a loja precisa" align="center" />
    <div class="demo-grid">
        <x-kole::feature-card icon="shopping-cart" title="Pedidos">Do orçamento à entrega, com aviso ao cliente.</x-kole::feature-card>
        <x-kole::feature-card icon="package" title="Estoque">Mínimo por produto e alerta de reposição.</x-kole::feature-card>
        <x-kole::feature-card icon="chart-line" title="Relatórios">Faturamento e ticket médio em tempo real.</x-kole::feature-card>
    </div>
    <x-kole::stats-bar label="Números da plataforma" appearance="cards" :items="[
        ['value' => '12', 'suffix' => 'mil', 'label' => 'lojas ativas'],
        ['value' => '98', 'suffix' => '%', 'label' => 'de clientes satisfeitos'],
        ['value' => '24', 'suffix' => 'h', 'label' => 'de suporte por dia'],
    ]" />
</x-kole::site-section>
