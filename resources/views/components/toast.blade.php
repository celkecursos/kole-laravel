{{--
    A notice drawn in place (kole-react's Toast): the same look as the corner notices, for a page
    section or a preview. The ones in the corner come from <x-kole::toasts> / Kole.toast().

    <x-kole::toast variant="header" icon="bell" title="Celke Kole" time="há 11 min" detail="Olá, mundo!" closable />

    `severity` (success · info · warning · danger, with its icon) or `color` (primary, secondary, accent…),
    `appearance` soft · solid · default · translucent, `variant` compact · header, `time` (header),
    `closable` (× removes it). Slots: the default one (more content) and `actions` (buttons).
--}}
@props(['severity' => null, 'color' => null, 'appearance' => 'soft', 'title' => null, 'detail' => null, 'icon' => null, 'variant' => 'compact', 'time' => null, 'closable' => false])
@php
    $tone = $color ?? $severity ?? 'primary';
    $icons = ['success' => 'circle-check', 'info' => 'info', 'warning' => 'triangle-alert', 'danger' => 'circle-x'];
    $ic = $icon === false ? null : ($icon ?? ($severity ? $icons[$severity] ?? null : null));
    $close = $closable ? '<button type="button" class="kl-toast-close" aria-label="'.e(__('kole::messages.toast.close')).'" data-kl-toast-close>'.\Celke\Kole\Icons::svg('x').'</button>' : '';
@endphp
<div {{ $attributes->class(['kl-toast', 'kl-toast--'.$tone, 'kl-toast--'.$appearance, 'kl-toast--header' => $variant === 'header']) }} @if ($severity === 'danger') role="alert" @endif>
    @if ($variant === 'header')
        <div class="kl-toast-head">
            {!! \Celke\Kole\Icons::svg($ic, 'kl-toast-icon') !!}
            <strong class="kl-toast-title">{{ $title }}</strong>
            @if ($time)
                <small class="kl-toast-time">{{ $time }}</small>
            @endif
            {!! $close !!}
        </div>
        <div class="kl-toast-body">
            @if ($detail)<span class="kl-toast-detail">{{ $detail }}</span>@endif
            {{ $slot }}
            @isset($actions)<div class="kl-toast-actions">{{ $actions }}</div>@endisset
        </div>
    @else
        {!! \Celke\Kole\Icons::svg($ic, 'kl-toast-icon') !!}
        <div class="kl-toast-body">
            @if ($title)<strong class="kl-toast-title">{{ $title }}</strong>@endif
            @if ($detail)<span class="kl-toast-detail">{{ $detail }}</span>@endif
            {{ $slot }}
            @isset($actions)<div class="kl-toast-actions">{{ $actions }}</div>@endisset
        </div>
        {!! $close !!}
    @endif
</div>
