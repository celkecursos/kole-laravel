{{-- each option is a link: the server switches the workspace and comes back (here, ?workspace=) --}}
@php $workspace = request('workspace', 'personal'); @endphp
<x-kole::context-switcher :value="$workspace" :options="[
    ['id' => 'personal', 'name' => 'Minhas finanças', 'description' => 'Pessoal', 'icon' => 'wallet', 'href' => '?workspace=personal'],
    ['id' => 'aurora', 'name' => 'Estúdio Aurora', 'description' => 'CNPJ 12.345.678/0001-90', 'icon' => 'building-2', 'color' => 'chart-3', 'href' => '?workspace=aurora'],
    ['id' => 'branch', 'name' => 'Aurora Filial Sul', 'description' => 'CNPJ 12.345.678/0002-71', 'color' => 'success', 'href' => '?workspace=branch'],
]" :actions="[['id' => 'manage', 'label' => 'Gerenciar empresas', 'icon' => 'settings']]" />
