{{-- Estado vazio. O conteúdo do slot vira os botões de ação. --}}
@props(['titulo' => '', 'descricao' => null, 'icone' => 'inbox'])
<div {{ $attributes->class(['lp-vazio']) }}>
    <div class="lp-vazio-ic">{!! \Celke\Kole\Icones::svg($icone) !!}</div>
    <div class="lp-vazio-titulo">{{ $titulo }}</div>
    @if ($descricao)
        <div class="lp-vazio-desc">{{ $descricao }}</div>
    @endif
    @if ($slot->isNotEmpty())
        <div class="lp-vazio-acoes">{{ $slot }}</div>
    @endif
</div>
