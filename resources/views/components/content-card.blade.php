{{-- Article/post card (kole-react's ContentCard): title, summary, href, `format` vertical · horizontal · row, `level` (3). Slots: `tags`, `media`, `footer`, `aside` (row only). --}}
@props(['title' => '', 'summary' => null, 'href' => null, 'format' => 'vertical', 'level' => 3])
<article {{ $attributes->class(['kl-content-card', 'kl-content-card--'.$format, 'kl-content-card--actionable' => $href]) }}>
    @isset($media)
        <div class="kl-content-card-media">{{ $media }}</div>
    @endisset
    <div class="kl-content-card-body">
        @isset($tags)
            <div class="kl-content-card-tags">{{ $tags }}</div>
        @endisset
        <h{{ $level }} class="kl-content-card-title">@if ($href)<a class="kl-content-card-link" href="{{ \Celke\Kole\Url::link($href) }}">{{ $title }}</a>@else{{ $title }}@endif</h{{ $level }}>
        @if ($summary)
            <p class="kl-content-card-summary">{{ $summary }}</p>
        @endif
        @isset($footer)
            <div class="kl-content-card-footer">{{ $footer }}</div>
        @endisset
    </div>
    @if (isset($aside) && $format === 'row')
        <div class="kl-content-card-side">{{ $aside }}</div>
    @endif
</article>
