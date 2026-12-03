{{--
    Opening strip of a page (kole-react's HeroSection): badge, eyebrow, title with a highlighted
    piece, description and actions (slot). `appearance`: dark (navy) · light. Slots: `top`, `aside`
    (a column beside it, dark only), `media` (below, light only). `level` (1): h1 or h2.
    <x-kole::hero-section eyebrow="Gestão" title="Venda mais com menos planilha" highlight="menos planilha">…buttons…</x-kole::hero-section>
--}}
@props(['title' => '', 'highlight' => null, 'eyebrow' => null, 'eyebrowBadge' => null, 'description' => null, 'appearance' => 'dark', 'level' => 1])
@php
    $light = $appearance === 'light';
    $tag = $level === 1 ? 'h1' : 'h2';
    $i = $highlight ? mb_strpos($title, $highlight) : false;
@endphp
<section {{ $attributes->class(['kl-hero', 'kl-hero--light' => $light]) }}>
    <div class="kl-hero-glow" aria-hidden="true"></div>
    <div @class(['kl-hero-in', 'kl-hero-in--side' => ! $light && isset($aside)])>
        <div class="kl-hero-text">
            {{ $top ?? '' }}
            @if ($eyebrowBadge)
                <div class="kl-hero-badge"><span class="kl-hero-badge-dot" aria-hidden="true"></span>{{ $eyebrowBadge }}</div>
            @endif
            @if ($eyebrow)
                <div class="kl-hero-over">{{ $eyebrow }}</div>
            @endif
            <{{ $tag }} class="kl-hero-title">@if ($i !== false){{ mb_substr($title, 0, $i) }}<span class="kl-hero-highlight">{{ $highlight }}</span>{{ mb_substr($title, $i + mb_strlen($highlight)) }}@else{{ $title }}@endif</{{ $tag }}>
            @if ($description)
                <p class="kl-hero-desc">{{ $description }}</p>
            @endif
            {{ $slot }}
        </div>
        @if (! $light && isset($aside))
            <div class="kl-hero-side">{{ $aside }}</div>
        @endif
    </div>
    @if ($light && isset($media))
        <div class="kl-hero-media">{{ $media }}</div>
    @endif
</section>
