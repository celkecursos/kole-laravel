{{--
    Botão do kole. Com `href` vira link (<a>) com o mesmo visual.

    <x-kole::botao rotulo="Salvar" icone="save" type="submit" />
    <x-kole::botao href="{{ route('users.create') }}" icone="plus">Novo usuário</x-kole::botao>
    <x-kole::botao icone="trash-2" severidade="err" aparencia="texto" dica="Remover" />
--}}
@props([
    'rotulo' => null,
    'icone' => null,
    'posicaoIcone' => 'esquerda',
    'severidade' => 'pri',
    'aparencia' => 'solido',
    'carregando' => false,
    'bloco' => false,
    'formato' => 'pilula',
    'tamanho' => 'medio',
    'sombra' => null,
    'iconeDestacado' => false,
    'pressionado' => null,
    'dica' => null,
    'href' => null,
    'type' => 'button',
])
@php
    $texto = $slot->isNotEmpty() ? $slot : $rotulo;
    $soIcone = ($texto === null || $texto === '') && $icone;
    $severidade = in_array($severidade, ['pri', 'secundario', 'ok', 'warn', 'err', 'info', 'destaque', 'escuro'], true) ? $severidade : 'pri';
    $aparencia = in_array($aparencia, ['solido', 'contorno', 'texto', 'suave', 'gradiente', 'fantasma'], true) ? $aparencia : 'solido';
    $classes = [
        'lp-btn',
        "lp-btn--{$aparencia}",
        "lp-btn--{$severidade}" => $severidade !== 'pri',
        'lp-btn--icone' => $soIcone,
        'lp-btn--icone-dir' => $posicaoIcone === 'direita',
        'lp-btn--bloco' => $bloco,
        'lp-btn--retangulo' => $formato === 'retangulo',
        "lp-btn--{$tamanho}" => in_array($tamanho, ['pequeno', 'grande'], true),
        "lp-btn--sombra-{$sombra}" => in_array($sombra, ['pequena', 'media', 'grande', 'elevado'], true),
        'lp-btn--icone-destacado' => $iconeDestacado && ! $soIcone,
        'is-pressionado' => $pressionado,
    ];
    $iconeHtml = $carregando ? \Celke\Kole\Icones::svg('loader-circle', '', true) : \Celke\Kole\Icones::svg($icone);
    $comuns = [
        'aria-label' => $soIcone ? ($attributes->get('aria-label') ?? $dica) : $attributes->get('aria-label'),
        'data-lp-dica' => $dica,
        'aria-busy' => $carregando ? 'true' : null,
        'aria-disabled' => $carregando ? 'true' : null,
        'aria-pressed' => $pressionado === null ? null : ($pressionado ? 'true' : 'false'),
    ];
@endphp
@if ($href !== null)
    @php $novaAba = $attributes->get('target') === '_blank'; @endphp
    <a {{ $attributes->class($classes)->merge(array_filter($comuns, fn ($v) => $v !== null))->merge(['href' => \Celke\Kole\Url::link($href)]) }}
       @if ($novaAba && ! $attributes->has('rel')) rel="noopener noreferrer" @endif>
@else
    <button {{ $attributes->class($classes)->merge(array_filter($comuns, fn ($v) => $v !== null))->merge(['type' => $type]) }}>
@endif
    @if ($iconeDestacado && ! $soIcone && $iconeHtml !== '')
        <span class="lp-btn-segmento">{!! $iconeHtml !!}</span>
    @else
        {!! $iconeHtml !!}
    @endif
    @if (! $soIcone && $texto !== null && $texto !== '')
        <span class="lp-btn-rotulo">{{ $texto }}</span>
    @endif
@if ($href !== null)
    </a>
@else
    </button>
@endif
