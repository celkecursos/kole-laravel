{{-- Menu item link. $item (from the Menu), $level: 'it' (root) or 'sub' (inside a group). --}}
@php
    $root = $level === 'it';
    $classes = \Illuminate\Support\Arr::toCssClasses([
        $root ? 'kl-nav-item' : 'kl-nav-sub',
        'kl-active' => $item['active'],
        'kl-is-disabled' => $item['disabled'],
    ]);
@endphp
<a class="{{ $classes }}"
   @if (! $item['disabled']) href="{{ $item['route'] ?? '#' }}" @endif
   @if ($item['active']) aria-current="page" @endif
   @if ($item['disabled']) aria-disabled="true" @endif
   @if ($root) data-kl-label="{{ $item['label'] }}" data-kl-tooltip-position="right" data-kl-tooltip-delay="150" @endif>
    @if ($root)
        <span class="kl-nav-tile">{!! \Celke\Kole\Icons::svg($item['icon'] ?? 'circle') !!}</span>
        <span class="kl-nav-text">{{ $item['label'] }}</span>
    @else
        <span class="kl-nav-sub-icon">{!! \Celke\Kole\Icons::svg($item['icon'] ?? 'chevron-right') !!}</span>
        <span class="kl-nav-sub-text">{{ $item['label'] }}</span>
    @endif
</a>
