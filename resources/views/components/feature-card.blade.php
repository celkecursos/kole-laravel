{{-- A feature, step or benefit (kole-react's FeatureCard): icon or number, eyebrow, title, text (slot), slot `action`. `format` vertical · horizontal, `level` (3). --}}
@props(['title' => '', 'icon' => null, 'number' => null, 'eyebrow' => null, 'format' => 'vertical', 'level' => 3])
<article {{ $attributes->class(['kl-feature', 'kl-feature--'.$format]) }}>
    @if ($icon)
        <span class="kl-feature-icon" aria-hidden="true">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
    @elseif ($number)
        <span class="kl-feature-num" aria-hidden="true">{{ $number }}</span>
    @endif
    <div class="kl-feature-text">
        @if ($eyebrow)
            <div class="kl-feature-over">{{ $eyebrow }}</div>
        @endif
        <h{{ $level }} class="kl-feature-title">{{ $title }}</h{{ $level }}>
        @if ($slot->isNotEmpty())
            <div class="kl-feature-desc">{{ $slot }}</div>
        @endif
        @isset($action)
            <div class="kl-feature-action">{{ $action }}</div>
        @endisset
    </div>
</article>
