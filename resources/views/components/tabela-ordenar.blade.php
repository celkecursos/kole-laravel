{{--
    Cabeçalho de coluna ordenável: link com ?ordenar=coluna&direcao=asc|desc,
    mantendo os outros filtros da URL. O controller valida a coluna (lista
    permitida) antes de usar no orderBy — nunca passe o valor direto.
--}}
@props(['coluna', 'parametro' => 'ordenar', 'parametroDirecao' => 'direcao', 'alinhamento' => null])
@php
    $atual = request()->query($parametro);
    $direcao = request()->query($parametroDirecao) === 'desc' ? 'desc' : 'asc';
    $ativa = $atual === $coluna;
    $proxima = $ativa && $direcao === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery([$parametro => $coluna, $parametroDirecao => $proxima, 'page' => null]);
    $icone = $ativa ? ($direcao === 'asc' ? 'arrow-up-narrow-wide' : 'arrow-down-wide-narrow') : 'arrow-up-down';
@endphp
<th {{ $attributes->class(['is-centro' => $alinhamento === 'centro', 'is-direita' => $alinhamento === 'direita']) }} scope="col"
    @if ($ativa) aria-sort="{{ $direcao === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a class="lp-tbl-ordenar" href="{{ $url }}">
        {{ $slot }}
        {!! \Celke\Kole\Icones::svg($icone, $ativa ? 'is-on' : '') !!}
    </a>
</th>
