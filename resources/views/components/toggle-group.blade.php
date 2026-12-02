{{--
    Buttons that stay pressed (kole-react's ToggleGroup): one choice (like radios) or several
    (`multiple`, like checkboxes). The pressed ones are solid.

    <x-kole::toggle-group name="period" label="Período" format="rectangle" value="month"
        :options="[['value' => 'day', 'label' => 'Hoje'], ['value' => 'month', 'label' => 'Mês']]" />

    Option: value, label, icon, tooltip, disabled. With `name` the value goes in hidden inputs
    (name / name[]). Pressing fires `kl-toggle` with the value (or the list). `appearance` of the
    unpressed ones (outline), plus severity, format, size and orientation like button-group.
--}}
@props(['options' => [], 'value' => null, 'multiple' => false, 'name' => null, 'label' => null, 'appearance' => 'outline', 'severity' => null, 'format' => null, 'size' => null, 'orientation' => 'horizontal'])
@php
    $checked = array_map('strval', $multiple ? (array) $value : ($value === null ? [] : [$value]));
@endphp
<x-kole::button-group :label="$label" :severity="$severity" :format="$format" :size="$size" :orientation="$orientation"
                      {{ $attributes }} data-kl-toggle-group="{{ $multiple ? 'multiple' : 'single' }}" data-appearance="{{ $appearance }}" data-name="{{ $name }}">
    @foreach ($options as $o)
        @php $on = in_array((string) $o['value'], $checked, true); @endphp
        <x-kole::button :label="$o['label'] ?? null" :icon="$o['icon'] ?? null" :tooltip="$o['tooltip'] ?? null" :aria-label="empty($o['label']) ? ($o['tooltip'] ?? null) : null"
                        :disabled="! empty($o['disabled'])" :appearance="$on ? 'solid' : $appearance" :pressed="$on" data-value="{{ $o['value'] }}" />
    @endforeach
    @if ($name)
        <span hidden data-kl-toggle-inputs>
            @foreach ($checked as $v)
                <input type="hidden" name="{{ $name }}{{ $multiple ? '[]' : '' }}" value="{{ $v }}">
            @endforeach
        </span>
    @endif
</x-kole::button-group>
