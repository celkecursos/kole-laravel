{{-- Call to action (kole-react's CtaBanner): title, description, slot `actions`, `color` (primary), `level` (2). --}}
@props(['title' => '', 'description' => null, 'color' => 'primary', 'level' => 2])
<div {{ $attributes->class(['kl-cta-banner', 'kl-cta-banner--'.$color]) }}>
    <div class="kl-cta-banner-text">
        <h{{ $level }} class="kl-cta-banner-title">{{ $title }}</h{{ $level }}>
        @if ($description)
            <p class="kl-cta-banner-desc">{{ $description }}</p>
        @endif
    </div>
    @isset($actions)
        <div class="kl-cta-banner-actions">{{ $actions }}</div>
    @endisset
</div>
