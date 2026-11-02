{{--
    Tabela de registros com paginação do Laravel embutida e estado vazio.

    <x-kole::tabela rotulo="Usuários" :paginador="$users">
        <x-slot:cabecalho>
            <x-kole::tabela-ordenar coluna="name">Nome</x-kole::tabela-ordenar>
            <th>E-mail</th>
            <th class="lp-tbl-col-acoes"><span class="lp-sr">Ações</span></th>
        </x-slot:cabecalho>
        @foreach ($users as $user)
            <tr>
                <td class="is-destaque">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="lp-tbl-col-acoes"><div class="lp-tbl-acoes">…</div></td>
            </tr>
        @endforeach
    </x-kole::tabela>

    Sem registros (paginador vazio ou `:vazio="true"`), mostra o Vazio.
    Células: `is-centro`, `is-direita`, `is-destaque`, `is-maiuscula`.
--}}
@props([
    'rotulo' => 'Registros',
    'paginador' => null,
    'vazio' => null,
    'vazioTitulo' => 'Nenhum registro encontrado',
    'vazioDescricao' => null,
    'vazioIcone' => 'inbox',
    'aparencia' => 'linhas',
    'porPagina' => null,
])
@php
    $semRegistros = $vazio ?? ($paginador instanceof \Illuminate\Contracts\Pagination\Paginator && $paginador->isEmpty());
@endphp
<div {{ $attributes->class(['lp-tbl-card']) }}>
    @if ($semRegistros)
        <div class="lp-tbl-vazio">
            <x-kole::vazio :icone="$vazioIcone" :titulo="$vazioTitulo" :descricao="$vazioDescricao">{{ $vazioAcoes ?? '' }}</x-kole::vazio>
        </div>
    @else
        <div class="lp-tbl-scroll" tabindex="0" role="region" aria-label="{{ $rotulo }}">
            <table @class(['lp-tbl', 'lp-tbl--grade' => $aparencia === 'grade'])>
                @isset($cabecalho)
                    <thead><tr>{{ $cabecalho }}</tr></thead>
                @endisset
                <tbody>{{ $slot }}</tbody>
            </table>
        </div>
        @if ($paginador instanceof \Illuminate\Contracts\Pagination\Paginator)
            <x-kole::paginacao :paginador="$paginador" :por-pagina="$porPagina" embutida />
        @endif
    @endif
</div>
