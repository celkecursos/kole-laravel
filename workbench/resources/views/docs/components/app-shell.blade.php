@php
    $usage = <<<'BLADE'
{{-- AppServiceProvider::boot(): the menu, the user and the user menu, once --}}
Kole::menu([
    ['items' => [['label' => 'Painel', 'icon' => 'house', 'route' => 'dashboard']]],
    ['label' => 'Cadastros', 'items' => [
        ['label' => 'Clientes', 'icon' => 'users', 'route' => 'customers.index'],
        ['label' => 'Produtos', 'icon' => 'package', 'children' => [
            ['label' => 'Catálogo', 'route' => 'products.index'],
            ['label' => 'Categorias', 'route' => 'categories.index'],
        ]],
    ]],
]);
Kole::user(fn () => ['name' => auth()->user()?->name, 'role' => 'Gerente']);

{{-- resources/views/layouts/app.blade.php --}}
<x-kole::page :title="$title ?? null" :vite="['resources/css/app.css', 'resources/js/app.js']">
    <x-kole::app-shell :environment="['label' => 'Homologação', 'severity' => 'warning']">
        {{ $slot }}
        <x-slot:footer>© 2026 Celke</x-slot:footer>
    </x-kole::app-shell>
</x-kole::page>
BLADE;
@endphp
<x-doc-page slug="app-shell">
    <p class="doc-p">{{ tc('Esta documentação roda dentro de um app-shell: o menu à esquerda, a barra do topo e o rodapé são ele. Por isso os exemplos abaixo são só código.') }}</p>
    <h3 class="doc-example-title">{{ t('docs.appShell.texts.basicUsage') }}</h3>
    <x-kole::code-block language="blade" :code="$usage" />
    <x-slot:notes>
        <ul class="doc-list">
            <li>{{ tc('Sem props, o app-shell usa o que foi registrado com Kole::menu(), Kole::user() e Kole::userMenu(), e marca o item da rota atual sozinho.') }}</li>
            <li>{{ tc('A busca do topo (Ctrl K) já procura nos itens do menu. Passe search-action para buscar também no servidor, ou :search="false" para tirá-la.') }}</li>
            <li>{{ tc('O page-header com breadcrumb monta o caminho a partir do menu: a página não precisa saber onde está.') }}</li>
            <li>{{ t('docs.appShell.texts.phonesMenuBecomesPanel') }}</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
