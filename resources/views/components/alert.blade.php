{{--
    <x-kole::alert severity="warning" title="Atenção" message="Prazo termina hoje." dismissible />
    Slots: content (message), `actions`, `media` (avatar or image in place of the icon).
    `severity`: primary · accent · success · info · warning · danger · neutral. `:icon="false"` hides the icon.
--}}
@props([
    'severity' => 'info',
    'appearance' => 'soft',
    'format' => 'default',
    'shadow' => null,
    'title' => null,
    'message' => null,
    'icon' => null,
    'actionsPosition' => null,
    'dismissible' => false,
    'closeButton' => 'simple',
])
@php
    $icons = ['primary' => 'info', 'accent' => 'circle-alert', 'success' => 'circle-check', 'info' => 'info', 'warning' => 'triangle-alert', 'danger' => 'circle-x', 'neutral' => 'info'];
    $severity = array_key_exists($severity, $icons) ? $severity : 'info';
    $appearance = in_array($appearance, ['soft', 'solid', 'outline', 'accent', 'band', 'card'], true) ? $appearance : 'soft';
    $finalIcon = $icon === false ? null : ($icon ?? $icons[$severity]);
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $actionsBelow = ($actionsPosition ?? (($appearance === 'card' || $title) ? 'below' : 'side')) === 'below';
    $hasText = $message || $slot->isNotEmpty();
@endphp
<div {{ $attributes->class([
        'kl-alert',
        "kl-alert--{$appearance}",
        'kl-alert--pill' => $format === 'pill',
        "kl-alert--shadow-{$shadow}" => in_array($shadow, ['small', 'medium', 'large'], true),
        'has-title' => (bool) $title,
        'has-close' => $dismissible,
    ]) }} data-color="{{ $severity }}" role="{{ $severity === 'danger' ? 'alert' : 'status' }}">
    @php
        $close = $dismissible
            ? '<button type="button" class="kl-alert-close'.($closeButton === 'circle' ? ' kl-alert-close--circle' : '').'" aria-label="'.e(__('kole::messages.alert.close')).'" data-kl-alert-close>'.\Celke\Kole\Icons::svg('x').'</button>'
            : '';
    @endphp
    @if ($appearance === 'band')
        <div class="kl-alert-band">
            {!! \Celke\Kole\Icons::svg($finalIcon, 'kl-alert-icon') !!}
            <span class="kl-alert-title">{{ $title }}</span>
            {!! $close !!}
        </div>
        <div class="kl-alert-body">
            @if ($hasText)
                <span class="kl-alert-text">{{ $message }}{{ $slot }}</span>
            @endif
            @if ($hasActions)
                <span @class(['kl-alert-actions', 'kl-alert-actions--below' => $actionsBelow])>{{ $actions }}</span>
            @endif
        </div>
    @else
        <span class="kl-alert-msg">
            @if (isset($media) && $media->isNotEmpty())
                <span class="kl-alert-media">{{ $media }}</span>
            @else
                {!! \Celke\Kole\Icons::svg($finalIcon, 'kl-alert-icon') !!}
            @endif
            <span class="kl-alert-content">
                @if ($title)
                    <span class="kl-alert-title">{{ $title }}</span>
                @endif
                @if ($hasText)
                    <span class="kl-alert-text">{{ $message }}{{ $slot }}</span>
                @endif
                @if ($hasActions && $actionsBelow)
                    <span class="kl-alert-actions kl-alert-actions--below">{{ $actions }}</span>
                @endif
            </span>
        </span>
        @if ($hasActions && ! $actionsBelow)
            <span class="kl-alert-actions">{{ $actions }}</span>
        @endif
        {!! $close !!}
    @endif
</div>
