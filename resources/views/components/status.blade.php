{{-- Selo de situação: <x-kole::status rotulo="Ativo" severidade="ok" /> --}}
@props(['rotulo' => '', 'severidade' => 'neutral', 'icone' => null])
@php $severidade = in_array($severidade, ['ok', 'info', 'warn', 'err', 'neutral'], true) ? $severidade : 'neutral'; @endphp
<span {{ $attributes->class(['lp-status']) }} data-sev="{{ $severidade }}">{!! \Celke\Kole\Icones::svg($icone) !!}<span>{{ $rotulo }}</span></span>
