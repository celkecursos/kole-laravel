{{-- Short tag: <x-kole::badge color="success" appearance="soft" label="Novo" /> --}}
@props([
    'color' => 'primary',
    'appearance' => 'solid',
    'format' => 'default',
    'size' => 'small',
    'icon' => null,
    'label' => null,
])
@php
    $color = in_array($color, ['primary', 'accent', 'success', 'info', 'warning', 'danger', 'neutral'], true) ? $color : 'primary';
    $appearance = in_array($appearance, ['solid', 'soft', 'outline', 'gradient', 'inverse'], true) ? $appearance : 'solid';
    $size = in_array($size, ['small', 'medium', 'inherit'], true) ? $size : 'small';
@endphp
<span {{ $attributes->class(['kl-badge', "kl-badge--{$appearance}", 'kl-badge--pill' => $format === 'pill', "kl-badge--{$size}"]) }} data-color="{{ $color }}">{!! \Celke\Kole\Icons::svg($icon) !!}{{ $label }}{{ $slot }}</span>
