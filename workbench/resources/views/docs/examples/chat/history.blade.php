@php $days = fn (int $n) => now()->startOfDay()->subDays($n)->setTime(10, 0); @endphp
<div class="wb-chat-box wb-chat-box--list">
    <x-kole::chat-list active="1" :items="[
        ['id' => 1, 'title' => 'Vendas de outubro por região', 'date' => $days(0)],
        ['id' => 2, 'title' => 'Pedidos atrasados da semana', 'date' => $days(0)],
        ['id' => 3, 'title' => 'E-mail de cobrança', 'date' => $days(1)],
        ['id' => 4, 'title' => 'Metas do trimestre', 'date' => $days(12), 'pinned' => true],
        ['id' => 5, 'title' => 'Política de devolução', 'date' => $days(20)],
    ]" />
</div>
