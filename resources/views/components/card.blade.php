{{--
    <x-kole::card title="Resumo" subtitle="Últimos 30 dias">
        <x-slot:tools><x-kole::button icon="refresh-cw" appearance="text" tooltip="Atualizar" /></x-slot:tools>
        …
        <x-slot:footer>…</x-slot:footer>
    </x-kole::card>

    Slot `media`: image or video (`media-position`: top · base · left · right · background).
    Slot `actions`: buttons over the corner of the card. `color` (light background) or
    `border` (colored border): primary · accent · success · info · warning · danger · neutral.

    Header buttons: `collapsible` (+ `collapsed` to start closed), `fullScreen` (Esc goes back) and
    `dismissible` (the card leaves the screen; fires `kl-close` on it first). Slot `details`: read
    panel that covers the card on hover/focus. `clickable`: the whole card is a button (Enter/Space)
    that fires `kl-card-click`; with `href` it opens that address.
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'color' => null,
    'border' => null,
    'align' => null,
    'noBodyPadding' => false,
    'mediaPosition' => 'top',
    'collapsible' => false,
    'collapsed' => false,
    'dismissible' => false,
    'fullScreen' => false,
    'clickable' => false,
    'href' => null,
])
@php
    $colors = ['primary', 'accent', 'success', 'info', 'warning', 'danger', 'neutral'];
    $color = in_array($color, $colors, true) ? $color : null;
    $border = in_array($border, $colors, true) ? $border : null;
    $hasTools = isset($tools) && $tools->isNotEmpty();
    $hasMedia = isset($media) && $media->isNotEmpty();
    $hasActions = isset($actions) && $actions->isNotEmpty();
    $hasDetails = isset($details) && $details->isNotEmpty();
    $mediaPosition = in_array($mediaPosition, ['top', 'base', 'left', 'right', 'background'], true) ? $mediaPosition : 'top';
    $wrapContent = $hasMedia && in_array($mediaPosition, ['left', 'right', 'background'], true);
    $mediaFirst = $hasMedia && ! in_array($mediaPosition, ['base', 'right'], true);
    $collapsed = $collapsible && $collapsed;
    $withTools = $hasTools || $collapsible || $dismissible || $fullScreen;
    $interactive = $clickable || $href;
    $bodyId = 'kl-card-'.\Illuminate\Support\Str::random(6);
@endphp
<div {{ $attributes->class([
        'kl-card',
        'kl-card--interactive' => $interactive,
        "kl-card--media-{$mediaPosition}" => $hasMedia,
        'kl-card--color' => $color,
        'kl-card--border' => $border,
        "kl-card--{$align}" => in_array($align, ['center', 'right'], true),
    ]) }} @if ($color ?? $border) data-color="{{ $color ?? $border }}" @endif
    @if ($interactive) role="{{ $href ? 'link' : 'button' }}" tabindex="0" data-kl-card-click @if ($href) data-href="{{ \Celke\Kole\Url::link($href) }}" @endif @endif>
    @if ($hasActions)
        <div class="kl-card-actions">{{ $actions }}</div>
    @endif
    @if ($mediaFirst)
        <div class="kl-card-media">{{ $media }}</div>
    @endif
    @if ($wrapContent)<div class="kl-card-content">@endif
    @if ($title || $subtitle || $withTools)
        <div class="kl-card-head">
            <div class="kl-card-titles">
                @if ($title)
                    <div class="kl-card-title">{{ $title }}</div>
                @endif
                @if ($subtitle)
                    <div class="kl-card-subtitle">{{ $subtitle }}</div>
                @endif
            </div>
            @if ($withTools)
                <div class="kl-card-tools">
                    {{ $tools ?? '' }}
                    @if ($collapsible)
                        @php $toolLabel = $collapsed ? __('kole::messages.common.expand') : __('kole::messages.common.collapse'); @endphp
                        <button type="button" class="kl-card-tool" aria-expanded="{{ $collapsed ? 'false' : 'true' }}" aria-controls="{{ $bodyId }}" aria-label="{{ $toolLabel }}" title="{{ $toolLabel }}"
                                data-kl-card-collapse data-on="{{ __('kole::messages.common.expand') }}" data-off="{{ __('kole::messages.common.collapse') }}">
                            {!! \Celke\Kole\Icons::svg('chevron-up', 'kl-card-tool-off') !!}{!! \Celke\Kole\Icons::svg('chevron-down', 'kl-card-tool-on') !!}
                        </button>
                    @endif
                    @if ($fullScreen)
                        <button type="button" class="kl-card-tool" aria-pressed="false" aria-label="{{ __('kole::messages.card.fullScreen') }}" title="{{ __('kole::messages.card.fullScreen') }}"
                                data-kl-card-full data-on="{{ __('kole::messages.card.exitFullScreen') }}" data-off="{{ __('kole::messages.card.fullScreen') }}">
                            {!! \Celke\Kole\Icons::svg('maximize', 'kl-card-tool-off') !!}{!! \Celke\Kole\Icons::svg('minimize', 'kl-card-tool-on') !!}
                        </button>
                    @endif
                    @if ($dismissible)
                        <button type="button" class="kl-card-tool" aria-label="{{ __('kole::messages.common.close') }}" title="{{ __('kole::messages.common.close') }}" data-kl-card-close>{!! \Celke\Kole\Icons::svg('x') !!}</button>
                    @endif
                </div>
            @endif
        </div>
    @endif
    <div id="{{ $bodyId }}" @class(['kl-card-body', 'kl-card-body--no-spacing' => $noBodyPadding]) @if ($collapsed) hidden @endif>{{ $slot }}</div>
    @isset($footer)
        <div class="kl-card-footer" data-kl-card-footer @if ($collapsed) hidden @endif>{{ $footer }}</div>
    @endisset
    @if ($wrapContent)</div>@endif
    @if ($hasMedia && ! $mediaFirst)
        <div class="kl-card-media">{{ $media }}</div>
    @endif
    @if ($hasDetails)
        <div class="kl-card-details" tabindex="0" role="group" aria-label="{{ __('kole::messages.common.details') }}">{{ $details }}</div>
    @endif
</div>
