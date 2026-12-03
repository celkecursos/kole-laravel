{{-- selectable: clicking a slice (or Enter) fires kl-slice with the item (here, in the line below) --}}
<div class="demo-stack" data-wb-slice-log="Abrir os lançamentos de">
    <x-kole::donut-chart title="Despesas por categoria" description="Despesas de novembro de 2026" label-key="category" value-key="value"
        format="currency" :max-slices="6" :center="['label' => 'Total do mês']" selectable animation :data="[
            ['category' => 'Moradia', 'value' => 2840],
            ['category' => 'Mercado', 'value' => 1370],
            ['category' => 'Transporte', 'value' => 830],
            ['category' => 'Saúde', 'value' => 490],
            ['category' => 'Lazer', 'value' => 210],
            ['category' => 'Educação', 'value' => 350],
            ['category' => 'Compras', 'value' => 551],
            ['category' => 'Presentes', 'value' => 120],
        ]" />
    <small aria-live="polite" data-wb-log>Clique numa fatia (ou Enter no teclado).</small>
</div>
