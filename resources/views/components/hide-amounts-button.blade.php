{{-- Eye that hides and shows the amounts of the surrounding <x-kole::amounts>. Takes the button props (label, size…). --}}
@props(['label' => null, 'appearance' => 'text', 'severity' => 'secondary'])
<x-kole::button {{ $attributes->class(['kl-btn--icon' => ! $label]) }} :appearance="$appearance" :severity="$severity" :tooltip="$label ? null : __('kole::messages.money.hide')"
                :aria-label="$label ? null : __('kole::messages.money.hide')" aria-pressed="false" data-kl-amounts-toggle>
    <span class="kl-amounts-eye">{!! \Celke\Kole\Icons::svg('eye') !!}</span><span class="kl-amounts-eye-off">{!! \Celke\Kole\Icons::svg('eye-off') !!}</span>{{ $label }}
</x-kole::button>
