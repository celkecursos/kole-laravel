{{-- breadcrumb: the path comes from the menu (Kole::menu); a list adds steps at the end --}}
<x-kole::page-header title="Pedidos" icon="shopping-cart" category="Vendas" :breadcrumb="[['label' => 'PED-2026-0042']]">
    <x-slot:actions>
        <x-kole::button label="Exportar" icon="download" severity="secondary" appearance="outline" />
        <x-kole::button label="Novo pedido" icon="plus" />
    </x-slot:actions>
    Pedidos dos últimos 30 dias. Use os filtros para ver períodos anteriores.
</x-kole::page-header>
