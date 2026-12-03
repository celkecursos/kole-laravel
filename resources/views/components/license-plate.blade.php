{{-- Vehicle license plate art (BRASIL/state strip + number): <x-kole::license-plate number="QBX-7H42" uf="SC" /> --}}
@props(['number' => '', 'uf' => 'PR'])
@php
    $n = mb_strtoupper((string) $number);
    $u = mb_strtoupper((string) $uf);
@endphp
<span {{ $attributes->class(['kl-plate']) }} role="img" aria-label="Placa {{ $n }}{{ $u ? ', '.$u : '' }}">
    <span class="kl-plate-band" aria-hidden="true"><span>BRASIL</span>@if ($u)<span class="kl-plate-uf">{{ $u }}</span>@endif</span>
    <span class="kl-plate-number" aria-hidden="true">{{ $n }}</span>
</span>
