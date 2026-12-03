{{--
    Inline activity indicator. To wait on a whole section, use <x-kole::loading>.
    <x-kole::spinner type="dots" color="success" size="small" label="Salvando" show-label />
    `type`: ring · pulse · dots. `size`: small · medium · large or any CSS measure.
--}}
@props(['type' => 'ring', 'color' => 'primary', 'size' => 'medium', 'label' => __('kole::messages.common.loadingEllipsis'), 'showLabel' => false])
@php
    $type = in_array($type, ['ring', 'pulse', 'dots'], true) ? $type : 'ring';
    $color = in_array($color, ['primary', 'secondary', 'success', 'warning', 'danger', 'info', 'accent', 'dark', 'current'], true) ? $color : 'primary';
    $scale = ['small' => '1rem', 'medium' => '1.75rem', 'large' => '2.75rem'];
@endphp
<span role="status" {{ $attributes->class(['kl-spinner', "kl-spinner--{$type}", "kl-spinner--{$color}" => $color !== 'primary']) }} {!! \Celke\Kole\Css::attr(['--gir-tam' => $scale[$size] ?? $size]) !!}>
    <span class="kl-spinner-shape" aria-hidden="true">@if ($type === 'dots')<span></span><span></span><span></span>@endif</span>
    <span class="{{ $showLabel ? 'kl-spinner-label' : 'kl-sr' }}">{{ $label }}</span>
</span>
