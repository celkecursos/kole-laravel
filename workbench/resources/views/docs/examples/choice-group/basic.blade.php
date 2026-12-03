<div class="demo-grid-2">
    <x-kole::choice-group name="period" label="Período" value="month" :options="['day' => 'Dia', 'week' => 'Semana', 'month' => 'Mês']" />
    <x-kole::choice-group name="delivery" label="Entrega" appearance="radio" required :options="[
        ['value' => 'pickup', 'label' => 'Retirar na loja'],
        ['value' => 'courier', 'label' => 'Motoboy (mesmo dia)'],
        ['value' => 'mail', 'label' => 'Correio', 'disabled' => true],
    ]" />
</div>
