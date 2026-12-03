<div class="demo-cards">
    <x-kole::card title="Resumo do dia" subtitle="Atualizado às 10h">
        <x-slot:tools><x-kole::badge label="Novo" color="accent" /></x-slot:tools>
        37 pedidos, R$ 8.420 em vendas.
    </x-kole::card>
    <x-kole::card title="Campanha de inverno">
        <x-slot:media><x-kole::image src="/workbench-assets/img/card-scene.svg" alt="Paisagem com morros" /></x-slot:media>
        <x-slot:actions><x-kole::button label="Ver campanha" size="small" /></x-slot:actions>
        Descontos de até 20% em bebidas quentes.
    </x-kole::card>
    <x-kole::card title="Estoque crítico" border="danger">
        Café, açúcar e leite em pó.
        <x-slot:footer>3 produtos abaixo do mínimo</x-slot:footer>
    </x-kole::card>
</div>
