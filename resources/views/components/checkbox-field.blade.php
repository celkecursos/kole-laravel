{{--
    Checkbox (`appearance="switch"` = toggle switch).

    <x-kole::checkbox-field name="ativo" label="Usuário ativo" :value="$user->ativo" appearance="switch" />

    A label with links or emphasis goes in the slot (it takes the place of `label`):
    <x-kole::checkbox-field name="accept_terms" required>I accept the <a href="/terms">Terms of Use</a></x-kole::checkbox-field>

    Unchecked sends `uncheckedValue` ('0' by default) in a hidden input before
    the checkbox, so the controller always gets the field; `:unchecked-value="false"` removes it
    (not null: Blade swaps a null prop for the default). `required`: kole.js checks it when the form
    is sent; `data-kl-required-message` changes the text ("Campo obrigatório").
--}}
@props([
    'name' => null,
    'label' => null,
    'value' => false,
    'checkedValue' => '1',
    'uncheckedValue' => '0',
    'appearance' => 'box',
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'required' => false,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $key = \Celke\Kole\Field::key($name);
    $checked = \Celke\Kole\Field::submitted() && $key
        ? (string) old($key) === (string) $checkedValue
        : (bool) $value;
    $attributeName = \Celke\Kole\Field::attributeName($name);
    $input = $attributes->except(['class'])->class(['kl-check-in'])->merge([
        'id' => $id,
        'type' => 'checkbox',
        'name' => $attributeName,
        'value' => (string) $checkedValue,
        'checked' => $checked,
        'role' => $appearance === 'switch' ? 'switch' : null,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => ($error || $tooltip) ? $messageId : null,
    ]);
@endphp
<div {{ $attributes->only('class')->class(['kl-check-wrap']) }}>
    @if ($attributeName && $uncheckedValue !== null && $uncheckedValue !== false)
        <input type="hidden" name="{{ $attributeName }}" value="{{ $uncheckedValue }}">
    @endif
    <label @class(['kl-check', 'kl-check--switch' => $appearance === 'switch'])>
        <input {{ $input }}>
        <span class="kl-check-visual" aria-hidden="true"></span>
        @if ($slot->isNotEmpty())
            <span class="kl-check-label">{{ $slot }}@if ($required)<span class="kl-field-required" aria-hidden="true">*</span>@endif</span>
        @elseif ($label)
            <span class="kl-check-label">{{ $label }}@if ($required)<span class="kl-field-required" aria-hidden="true">*</span>@endif</span>
        @endif
    </label>
    @if ($error)
        <span class="kl-field-msg kl-field-msg--danger" role="alert" id="{{ $messageId }}">{{ $error }}</span>
    @elseif ($tooltip)
        <span class="kl-field-msg kl-field-msg--tooltip" id="{{ $messageId }}">{{ $tooltip }}</span>
    @endif
</div>
