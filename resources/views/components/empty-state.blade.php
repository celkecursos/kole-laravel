{{-- Empty state. The slot content becomes the action buttons. --}}
@props(['title' => '', 'description' => null, 'icon' => 'inbox'])
<div {{ $attributes->class(['kl-empty']) }}>
    <div class="kl-empty-icon">{!! \Celke\Kole\Icons::svg($icon) !!}</div>
    <div class="kl-empty-title">{{ $title }}</div>
    @if ($description)
        <div class="kl-empty-desc">{{ $description }}</div>
    @endif
    @if ($slot->isNotEmpty())
        <div class="kl-empty-actions">{{ $slot }}</div>
    @endif
</div>
