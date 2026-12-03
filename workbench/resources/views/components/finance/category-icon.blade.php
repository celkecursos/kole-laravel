{{-- Colored square with the category's (or transfer's) icon (kole-react's CategoryIcon). --}}
@props(['category' => null, 'transfer' => false, 'size' => null])
@php $color = $transfer ? 'var(--t3)' : ($category['color'] ?? 'var(--t4)'); @endphp
<span @class(['fin-icon', 'fin-icon--p' => $size === 'small']) {!! \Celke\Kole\Css::attr(['--fin-cor' => $color]) !!} aria-hidden="true">{!! \Celke\Kole\Icons::svg($transfer ? 'arrow-left-right' : ($category['icon'] ?? 'circle')) !!}</span>
