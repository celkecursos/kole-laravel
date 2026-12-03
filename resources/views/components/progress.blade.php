{{--
    Progress bar: <x-kole::progress :value="64" label="Envio do arquivo" show-value="end" />

    `max` (100) · `color` · `appearance`: solid · striped · gradient · `animated` (moving stripes) ·
    `animate-in` (grows from zero) · `height`: xs · sm · md · lg · xl · `show-value`: none · inside ·
    end · popover · pill · `marker` (dot at the tip) · `milestones` ([25, 50, 75]) · `colored-track` ·
    `tag` (badge at the start). `format`: the value's text, ready ("7/10") or a function fn ($value, $max). Several bars on the same track: `:segments="[['value' => 30, 'color' =>
    'success', 'label' => 'Pagos'], …]"`. The value shows as a percentage of `max`.
--}}
@props([
    'value' => 0,
    'max' => 100,
    'segments' => null,
    'color' => 'primary',
    'appearance' => 'solid',
    'animated' => false,
    'animateIn' => false,
    'height' => 'md',
    'showValue' => 'none',
    'marker' => false,
    'milestones' => [],
    'coloredTrack' => false,
    'tag' => null,
    'label' => null,
    'format' => null,
])
@php
    $colors = ['primary', 'secondary', 'success', 'warning', 'danger', 'info', 'accent', 'dark'];
    $color = in_array($color, $colors, true) ? $color : 'primary';
    $max = (float) $max > 0 ? (float) $max : 100;
    $pct = fn ($v) => max(0, min(100, ((float) $v / $max) * 100));
    $fmt = match (true) {
        $format instanceof \Closure => fn ($v) => (string) $format($v, $max),
        is_string($format) && $format !== '' => fn ($v) => $format,
        default => fn ($v) => round($pct($v)).'%',
    };
    $num = fn ($p) => rtrim(rtrim(number_format($p, 4, '.', ''), '0'), '.').'%';
    $barClass = fn ($c) => implode(' ', array_filter([
        'kl-progress-bar',
        'kl-progress--'.(in_array($c, $colors, true) ? $c : $color),
        $appearance !== 'solid' && in_array($appearance, ['striped', 'gradient'], true) ? "kl-progress-bar--{$appearance}" : null,
        $animated ? 'kl-progress-bar--animated' : null,
        $animateIn ? 'kl-progress-bar--income' : null,
    ]));
    $height = in_array($height, ['xs', 'sm', 'md', 'lg', 'xl'], true) ? $height : 'md';
    $segments = is_array($segments) ? \Celke\Kole\Legacy::keys($segments) : null;
    $text = $fmt($value);
@endphp
<div {{ $attributes->class([
    'kl-progress', "kl-progress--{$color}" => $color !== 'primary', "kl-progress--{$height}",
    'kl-progress--breadcrumb-colored' => $coloredTrack, 'kl-progress--with-popover' => $showValue === 'popover',
]) }}>
    @if ($tag)<span class="kl-progress-tag">{{ $tag }}</span>@endif
    @if ($segments)
        <div class="kl-progress-breadcrumb" role="group" @if ($label) aria-label="{{ $label }}" @endif>
            @foreach ($segments as $s)
                <div class="{{ $barClass($s['color'] ?? $color) }}" role="progressbar" @if (! empty($s['label'])) aria-label="{{ $s['label'] }}" @endif
                     aria-valuenow="{{ $s['value'] ?? 0 }}" aria-valuemin="0" aria-valuemax="{{ $max }}" {!! \Celke\Kole\Css::attr(['width' => $num($pct($s['value'] ?? 0))]) !!}>
                    @if ($showValue === 'inside')<span class="kl-progress-text">{{ $fmt($s['value'] ?? 0) }}</span>@endif
                </div>
            @endforeach
        </div>
    @else
        <div class="kl-progress-breadcrumb" role="progressbar" @if ($label ?? $tag) aria-label="{{ $label ?? $tag }}" @endif
             aria-valuenow="{{ $value }}" aria-valuemin="0" aria-valuemax="{{ $max }}" aria-valuetext="{{ $text }}" {!! \Celke\Kole\Css::attr(['--prog-pct' => $num($pct($value))]) !!}>
            <div class="{{ $barClass($color) }}" {!! \Celke\Kole\Css::attr(['width' => $num($pct($value))]) !!}>
                @if ($showValue === 'inside')<span class="kl-progress-text">{{ $text }}</span>@endif
            </div>
            @foreach ((array) $milestones as $m)
                <span @class(['kl-progress-milestone', 'is-reached' => $m <= $value]) {!! \Celke\Kole\Css::attr(['left' => $num($pct($m))]) !!} aria-hidden="true"></span>
            @endforeach
            @if ($marker)<span class="kl-progress-marker" aria-hidden="true"></span>@endif
            @if ($showValue === 'popover')<span class="kl-progress-popover" aria-hidden="true">{{ $text }}</span>@endif
            @if ($showValue === 'pill')<span class="kl-progress-pill" aria-hidden="true">{{ $text }}</span>@endif
        </div>
    @endif
    @if ($showValue === 'end')
        <span class="kl-progress-value" aria-hidden="true">{{ $segments ? $fmt(array_sum(array_column($segments, 'value'))) : $text }}</span>
    @endif
</div>
