{{--
    Small line without axes (kole-react's Sparkline), in the surrounding `--ind-cor` color or
    `--chart-1`. Decorative: the value as text is up to whoever uses it.

    <x-kole::sparkline :values="$balances" />

    `values`: the numbers (fewer than 2 draw nothing). `animation`: draws from left to right on
    arrival (never with "reduce motion").
--}}
@props(['values' => [], 'animation' => false])
@php
    $points = array_values(array_filter(array_map(fn ($v) => is_numeric($v) && is_finite((float) $v) ? (float) $v : null, (array) $values), fn ($v) => $v !== null));
@endphp
@if (count($points) >= 2)
    @php
        $sparkId = 'kl-chart-mini-'.\Illuminate\Support\Str::random(6);
        $min = min($points);
        $band = (max($points) - $min) ?: 1;
        $last = count($points) - 1;
        $line = implode(' ', array_map(fn ($v, $i) => number_format($i / $last * 100, 2, '.', '').','.number_format(28 - ($v - $min) / $band * 24, 2, '.', ''), $points, array_keys($points)));
    @endphp
    <svg {{ $attributes->class(['kl-chart-mini', 'kl-chart-mini--animated' => $animation]) }} viewBox="0 0 100 32" preserveAspectRatio="none" aria-hidden="true">
        @if ($animation)
            <defs><clipPath id="{{ $sparkId }}"><rect class="kl-chart-mini-reveal" x="-2" y="-4" width="104" height="40" /></clipPath></defs>
        @endif
        <polyline points="{{ $line }}" vector-effect="non-scaling-stroke" @if ($animation) clip-path="url(#{{ $sparkId }})" @endif />
    </svg>
@endif
