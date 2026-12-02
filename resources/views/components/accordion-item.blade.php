{{-- Section of an <x-kole::accordion>. `icon`: before the title. `color`: this item only. `open`: starts open (or list it in the accordion's default-open-items). --}}
@aware(['defaultOpenItems' => [], 'open' => null])
@props(['value' => null, 'title' => '', 'icon' => null, 'color' => null, 'disabled' => false, 'expanded' => null])
@php
    $list = (array) ($open ?? $defaultOpenItems);
    $isOpen = $expanded ?? ($value !== null && in_array((string) $value, array_map('strval', $list), true));
    $id = 'kl-acc-'.\Illuminate\Support\Str::random(6);
@endphp
<div {{ $attributes->class(['kl-accordion-item', 'kl-accordion--'.$color => $color, 'is-open' => $isOpen, 'is-disabled' => $disabled]) }} data-value="{{ $value }}">
    <h3 class="kl-accordion-head">
        <button type="button" id="{{ $id }}-head" class="kl-accordion-button" aria-expanded="{{ $isOpen ? 'true' : 'false' }}"
                aria-controls="{{ $id }}-panel" data-kl-accordion-toggle @disabled($disabled)>
            {!! \Celke\Kole\Icons::svg($icon, 'kl-accordion-icon-title') !!}
            <span class="kl-accordion-title">{{ $title }}</span>
            {{-- the accordion's `icon` picks which one shows (blade.css) --}}
            <span class="kl-accordion-indicator kl-accordion-indicator--arrow" data-kl-ind="arrow" aria-hidden="true">{!! \Celke\Kole\Icons::svg('chevron-down') !!}</span>
            <span class="kl-accordion-indicator" data-kl-ind="more" aria-hidden="true">
                <span data-kl-ind-closed>{!! \Celke\Kole\Icons::svg('plus') !!}</span><span data-kl-ind-open>{!! \Celke\Kole\Icons::svg('minus') !!}</span>
            </span>
        </button>
    </h3>
    <x-kole::collapsible :id="$id.'-collapse'" :open="$isOpen">
        <div id="{{ $id }}-panel" role="region" aria-labelledby="{{ $id }}-head" class="kl-accordion-body">{{ $slot }}</div>
    </x-kole::collapsible>
</div>
