{{--
    Text field tied to the Laravel form: the value comes from old() (after a
    validation error) or from `value`, and the error from $errors.

    <x-kole::text-field name="email" label="E-mail" type="email" :value="$user->email" required class="kl-col-2" />

    `name` takes a dot (address.city → address[city]). `class` goes on the
    frame (widths kl-col-2, kl-col-3, kl-col-full); the other attributes
    (placeholder, maxlength, autocomplete, disabled…) go on the <input>.
    Slot `suffix`: content after the value (e.g. a button).
--}}
@props([
    'name' => null,
    'label' => null,
    'value' => null,
    'type' => 'text',
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'required' => false,
    'icon' => null,
    'prefix' => null,
    'variant' => 'field',
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    // a password never comes back filled
    $finalValue = $type === 'password' ? null : \Celke\Kole\Field::value($name, $value);
    $inline = $variant === 'inline';
    $hasSuffix = isset($suffix) && $suffix->isNotEmpty();
    $framed = ! $inline && ($prefix !== null || $hasSuffix);
    $disabled = (bool) $attributes->get('disabled');
    $input = $attributes->except(['class'])->class(['kl-input', 'kl-input--bare' => $inline || $framed])->merge([
        'id' => $id,
        'type' => $type,
        'name' => \Celke\Kole\Field::attributeName($name),
        'value' => is_scalar($finalValue) ? (string) $finalValue : null,
        'required' => $required,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => ($error || $warning || $tooltip) ? $messageId : null,
    ]);
@endphp
<x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$required" :variant="$variant" :class="$attributes->get('class')">
    @if ($framed)
        <div @class(['kl-ctl-frame', 'kl-field-frame', 'is-invalid' => $error, 'is-disabled' => $disabled])>
            {!! \Celke\Kole\Icons::svg($icon, 'kl-field-frame-icon') !!}
            @if ($prefix !== null)
                <span class="kl-field-prefix">{{ $prefix }}</span>
            @endif
            <input {{ $input }}>
            {{ $suffix ?? '' }}
        </div>
    @else
        <div @class(['kl-field-text', 'kl-field-text--inline' => $inline, 'has-icon' => (bool) $icon])>
            {!! \Celke\Kole\Icons::svg($icon, 'kl-field-text-icon') !!}
            <input {{ $input }}>
        </div>
    @endif
</x-kole::field>
