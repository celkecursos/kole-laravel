{{-- Title of a website section (kole-react's SectionHeader): eyebrow, title, description, slot `action`. `level` (2), `size` section · page, `align` start · center. --}}
@props(['title' => '', 'eyebrow' => null, 'description' => null, 'level' => 2, 'size' => 'section', 'align' => 'start'])
<div {{ $attributes->class(['kl-header-section', 'kl-header-section--'.$size, 'kl-header-section--center' => $align === 'center']) }}>
    <div class="kl-header-section-text">
        @if ($eyebrow)
            <div class="kl-header-section-over">{{ $eyebrow }}</div>
        @endif
        <h{{ $level }} class="kl-header-section-title">{{ $title }}</h{{ $level }}>
        @if ($description)
            <p class="kl-header-section-desc">{{ $description }}</p>
        @endif
    </div>
    @isset($action)
        <div class="kl-header-section-action">{{ $action }}</div>
    @endisset
</div>
