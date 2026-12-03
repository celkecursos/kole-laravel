{{-- Status badge: <x-kole::status label="Ativo" severity="success" /> --}}
@props(['label' => '', 'severity' => 'neutral', 'icon' => null])
@php $severity = in_array($severity, ['success', 'info', 'warning', 'danger', 'neutral'], true) ? $severity : 'neutral'; @endphp
<span {{ $attributes->class(['kl-status']) }} data-sev="{{ $severity }}">{!! \Celke\Kole\Icons::svg($icon) !!}<span>{{ $label }}</span></span>
