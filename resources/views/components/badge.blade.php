{{-- Etiqueta curta: <x-kole::badge cor="ok" aparencia="suave" rotulo="Novo" /> --}}
@props([
    'cor' => 'pri',
    'aparencia' => 'solido',
    'formato' => 'padrao',
    'tamanho' => 'pequeno',
    'icone' => null,
    'rotulo' => null,
])
@php
    $cor = in_array($cor, ['pri', 'destaque', 'ok', 'info', 'warn', 'err', 'neutral'], true) ? $cor : 'pri';
    $aparencia = in_array($aparencia, ['solido', 'suave', 'contorno', 'gradiente', 'inverso'], true) ? $aparencia : 'solido';
    $tamanho = in_array($tamanho, ['pequeno', 'medio', 'herdar'], true) ? $tamanho : 'pequeno';
@endphp
<span {{ $attributes->class(['lp-badge', "lp-badge--{$aparencia}", 'lp-badge--pilula' => $formato === 'pilula', "lp-badge--{$tamanho}"]) }} data-cor="{{ $cor }}">{!! \Celke\Kole\Icones::svg($icone) !!}{{ $rotulo }}{{ $slot }}</span>
