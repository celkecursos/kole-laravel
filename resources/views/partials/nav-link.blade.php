{{-- Link de item do menu. $item (do Menu), $nivel: 'it' (raiz) ou 'sub' (dentro de grupo). --}}
@php
    $raiz = $nivel === 'it';
    $classes = \Illuminate\Support\Arr::toCssClasses([
        $raiz ? 'lp-nav-it' : 'lp-nav-sub',
        'lp-active' => $item['ativo'],
        'lp-is-disabled' => $item['desabilitado'],
    ]);
@endphp
<a class="{{ $classes }}"
   @if (! $item['desabilitado']) href="{{ $item['rota'] ?? '#' }}" @endif
   @if ($item['ativo']) aria-current="page" @endif
   @if ($item['desabilitado']) aria-disabled="true" @endif
   @if ($raiz) data-lp-rotulo="{{ $item['rotulo'] }}" data-lp-dica-posicao="direita" data-lp-dica-atraso="150" @endif>
    @if ($raiz)
        <span class="lp-nav-tile">{!! \Celke\Kole\Icones::svg($item['icone'] ?? 'circle') !!}</span>
        <span class="lp-nav-tx">{{ $item['rotulo'] }}</span>
    @else
        <span class="lp-nav-sub-ic">{!! \Celke\Kole\Icones::svg($item['icone'] ?? 'chevron-right') !!}</span>
        <span class="lp-nav-sub-tx">{{ $item['rotulo'] }}</span>
    @endif
</a>
