@php
    $items = [
        ['label' => 'Início', 'route' => '/', 'icon' => 'house'],
        ['label' => 'Cadastros', 'route' => '/docs'],
        ['label' => 'Clientes', 'route' => '/docs/components'],
        ['label' => 'Mercado Bom Preço'],
    ];
@endphp
<div class="demo-stack-p">
    <x-kole::breadcrumb :items="$items" />
    <x-kole::breadcrumb :items="$items" separator="bar" icons="none" />
    <x-kole::breadcrumb :items="$items" separator="arrow" appearance="background" />
</div>
