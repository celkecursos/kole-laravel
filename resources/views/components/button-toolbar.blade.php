{{-- Toolbar: several button groups (and fields) side by side. `distribution="between"` spreads them end to end. --}}
@props(['label' => null, 'distribution' => 'start'])
<div role="toolbar" @if ($label) aria-label="{{ $label }}" @endif {{ $attributes->class(['kl-toolbar-btn', 'kl-toolbar-btn--between' => $distribution === 'between']) }}>{{ $slot }}</div>
