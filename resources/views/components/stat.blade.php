{{--
    KPI card for dashboards:
    <x-kole::stat label="Pedidos" :value="1284" icon="shopping-cart" :change="12.5" href="{{ route('orders.index') }}" />

    `value`: a number (formatted 1.284), text or HTML (Htmlable). `change`: % next to the value, with an arrow;
    `good-change="low"` when going down is good (expenses). `color`: accent color (a token, e.g.
    `var(--success-solid)`). `description`: small line below. `loading`: skeleton in place of the value.
    Slot: footer. `href`: the whole card becomes a link. `trend`: list of numbers drawn as a small
    line below the value (sparkline, decorative), in the `color`; `animation` draws it on arrival.
--}}
@props([
    'label' => '',
    'value' => null,
    'icon' => null,
    'color' => null,
    'href' => null,
    'loading' => false,
    'change' => null,
    'goodChange' => 'high',
    'description' => null,
    'trend' => null,
    'animation' => false,
])
@php
    // HTML (e.g. an amount with its hidden version) goes as is; the link's name gets only its text
    $text = $value instanceof \Illuminate\Contracts\Support\Htmlable ? $value : (is_int($value) || is_float($value) ? \Celke\Kole\Format::number($value, 0, 2) : (string) $value);
    $plain = $text instanceof \Illuminate\Contracts\Support\Htmlable ? trim(html_entity_decode(strip_tags(preg_replace('#<(\w+)[^>]*aria-hidden="true"[^>]*>.*?</\1>#s', '', $text->toHtml())))) : $text;
    $wentUp = ($change ?? 0) >= 0;
    $good = $wentUp === ($goodChange !== 'low');
@endphp
<div {{ $attributes->class(['kl-stat', 'kl-stat--color' => (bool) $color, 'kl-stat--link' => (bool) $href]) }} {!! \Celke\Kole\Css::attr(['--ind-cor' => $color]) !!}>
    @if ($href)
        <a class="kl-stat-link" href="{{ \Celke\Kole\Url::link($href) }}" aria-label="{{ $label }}: {{ $plain }}"></a>
    @endif
    <div class="kl-stat-top">
        <span class="kl-stat-label">{{ $label }}</span>
        @if ($icon)
            <span class="kl-stat-tile">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
        @endif
    </div>
    @if ($loading)
        <x-kole::skeleton width="4.5rem" height="1.8rem" />
    @elseif ($change === null)
        <div class="kl-stat-value">{{ $text }}</div>
    @else
        <div class="kl-stat-row">
            <span class="kl-stat-value">{{ $text }}</span>
            <span @class(['kl-stat-var', $good ? 'is-good' : 'is-bad'])>{!! \Celke\Kole\Icons::svg($wentUp ? 'arrow-up' : 'arrow-down') !!}{{ \Celke\Kole\Format::number(abs((float) $change), 2) }}%<span class="kl-sr">{{ $wentUp ? __('kole::messages.chart.up') : __('kole::messages.chart.down') }}</span></span>
        </div>
    @endif
    @if ($trend && ! $loading)
        <x-kole::sparkline :values="$trend" :animation="$animation" />
    @endif
    @if ($description)
        <div class="kl-stat-desc">{{ $description }}</div>
    @endif
    @if ($slot->isNotEmpty())
        <div class="kl-stat-footer">{{ $slot }}</div>
    @endif
</div>
