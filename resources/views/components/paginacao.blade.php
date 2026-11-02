{{--
    Paginação do Laravel com o visual do kole: <x-kole::paginacao :paginador="$users" />
    Aceita paginate() (com total) e simplePaginate() (só anterior/próxima).
    `:por-pagina="[10, 20, 50]"` mostra o seletor (?por_pagina=N); o controller
    limita o valor (ex.: in_array) antes de usar.
--}}
@props([
    'paginador',
    'porPagina' => null,
    'parametroPorPagina' => 'por_pagina',
    'embutida' => false,
])
@php
    $comTotal = $paginador instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $atual = $paginador->currentPage();
    $tamanho = $paginador->perPage();
    $total = $comTotal ? $paginador->total() : null;
    $ultima = $comTotal ? max(1, $paginador->lastPage()) : null;
    $ini = $paginador->count() ? $paginador->firstItem() : 0;
    $fim = $paginador->count() ? $paginador->lastItem() : 0;

    $paginas = [];
    if ($comTotal) {
        if ($ultima <= 7) {
            $paginas = range(1, $ultima);
        } elseif ($atual <= 4) {
            $paginas = [1, 2, 3, 4, 5, '…', $ultima];
        } elseif ($atual >= $ultima - 3) {
            $paginas = [1, '…', $ultima - 4, $ultima - 3, $ultima - 2, $ultima - 1, $ultima];
        } else {
            $paginas = [1, '…', $atual - 1, $atual, $atual + 1, '…', $ultima];
        }
    }
@endphp
<nav {{ $attributes->class(['lp-pag', 'lp-pag--embutida' => $embutida]) }} aria-label="Paginação">
    <span class="lp-pag-exibindo">
        Exibindo <strong>{{ $ini ? "{$ini}–{$fim}" : '0' }}</strong>@if ($comTotal) de {{ $total }}@endif
    </span>
    <div class="lp-pag-dir">
        @if ($porPagina)
            <form class="lp-form-inline" method="GET" action="{{ $paginador->path() }}">
                @foreach (request()->except([$parametroPorPagina, $paginador->getPageName()]) as $chave => $valor)
                    @if (is_scalar($valor))
                        <input type="hidden" name="{{ $chave }}" value="{{ $valor }}">
                    @endif
                @endforeach
                <label class="lp-pag-por">
                    Por página:
                    <select class="lp-pag-sel" name="{{ $parametroPorPagina }}" data-lp-enviar-ao-mudar>
                        @foreach ($porPagina as $n)
                            <option value="{{ (int) $n }}" @selected((int) $n === (int) $tamanho)>{{ (int) $n }}</option>
                        @endforeach
                    </select>
                </label>
                <noscript><button type="submit">Aplicar</button></noscript>
            </form>
        @endif
        <div class="lp-pag-paginas">
            @if ($paginador->onFirstPage())
                <span class="lp-pag-bt is-desabilitado" aria-disabled="true" aria-label="Página anterior">{!! \Celke\Kole\Icones::svg('chevron-left') !!}</span>
            @else
                <a class="lp-pag-bt" href="{{ $paginador->previousPageUrl() }}" rel="prev" aria-label="Página anterior">{!! \Celke\Kole\Icones::svg('chevron-left') !!}</a>
            @endif

            @foreach ($paginas as $i => $p)
                @if ($p === '…')
                    <span class="lp-pag-bt lp-pag-gap" aria-hidden="true">…</span>
                @elseif ($p === $atual)
                    <span class="lp-pag-bt is-on" aria-current="page">{{ $p }}</span>
                @else
                    <a class="lp-pag-bt" href="{{ $paginador->url($p) }}">{{ $p }}</a>
                @endif
            @endforeach
            @if (! $comTotal)
                <span class="lp-pag-bt is-on" aria-current="page">{{ $atual }}</span>
            @endif

            @if ($paginador->hasMorePages())
                <a class="lp-pag-bt" href="{{ $paginador->nextPageUrl() }}" rel="next" aria-label="Próxima página">{!! \Celke\Kole\Icones::svg('chevron-right') !!}</a>
            @else
                <span class="lp-pag-bt is-desabilitado" aria-disabled="true" aria-label="Próxima página">{!! \Celke\Kole\Icones::svg('chevron-right') !!}</span>
            @endif
        </div>
    </div>
</nav>
