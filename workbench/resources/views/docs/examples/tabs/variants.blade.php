<div class="demo-stack">
    <x-kole::tabs label="Período" variant="pills" active="month" :tabs="[
        ['value' => 'day', 'label' => 'Hoje'],
        ['value' => 'week', 'label' => 'Semana'],
        ['value' => 'month', 'label' => 'Mês'],
    ]">
        <x-kole::tab value="day">Pedidos de hoje.</x-kole::tab>
        <x-kole::tab value="week">Pedidos da semana.</x-kole::tab>
        <x-kole::tab value="month">Pedidos do mês.</x-kole::tab>
    </x-kole::tabs>
    <x-kole::tabs label="Etapas do cadastro" variant="segmented" panel="box" :tabs="[
        ['value' => 'details', 'label' => 'Dados'],
        ['value' => 'address', 'label' => 'Endereço'],
        ['value' => 'review', 'label' => 'Revisão'],
    ]">
        <x-kole::tab value="details">Primeira etapa.</x-kole::tab>
        <x-kole::tab value="address">Segunda etapa.</x-kole::tab>
        <x-kole::tab value="review">Terceira etapa.</x-kole::tab>
    </x-kole::tabs>
</div>
