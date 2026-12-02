{{-- :shortcut="false": on this page Ctrl K already belongs to the top search --}}
<x-kole::command-search :shortcut="false" placeholder="Buscar páginas…" :items="[
    ['label' => 'Pedidos', 'route' => '/orders', 'icon' => 'shopping-cart', 'breadcrumb' => 'Vendas'],
    ['label' => 'Novo pedido', 'route' => '/orders/new', 'icon' => 'circle-plus', 'breadcrumb' => 'Vendas'],
    ['label' => 'Clientes', 'route' => '/customers', 'icon' => 'users', 'breadcrumb' => 'Cadastros'],
    ['label' => 'Categorias', 'route' => '/categories', 'icon' => 'tags', 'breadcrumb' => 'Cadastros'],
]" />
