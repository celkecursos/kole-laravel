{{--
    Text field with a Brazilian type's mask, placeholder and validation (the base of
    cpf-field, cnpj-field, cpf-cnpj-field, cep-field, email-field, phone-field,
    license-plate-field, renavam-field, chassis-field, cnh-field, imei-field).

    <x-kole::typed-field kind="cpf" name="cpf" label="CPF" :value="$person->cpf" required />

    The mask is applied while typing (fields.js); the message shows after the person leaves
    the field. A value that came invalid from the database shows as a warning ("will be kept"),
    not as an error. Takes every text-field prop.
--}}
@props([
    'kind',
    // phone only: fixed (10 digits) · mobile (11) · null = both
    'phone' => null,
    'name' => null,
    'value' => null,
    'warning' => null,
])
@php
    $meta = $kind === 'phone' ? \Celke\Kole\FieldTypes::phone($phone) : \Celke\Kole\FieldTypes::meta($kind);
    $current = \Celke\Kole\Field::value($name, $value);
    $current = is_scalar($current) ? (string) $current : '';
    if ($current !== '' && isset($meta['mask'])) {
        $current = \Celke\Kole\FieldTypes::applyMask($current, $meta['mask']);
    }
    if (! empty($meta['uppercase'])) {
        $current = mb_strtoupper($current);
    }
    // came from the database (or old()) already invalid: warn, don't block
    $format = \Celke\Kole\FieldTypes::validate($kind, $current, $phone);
    $warning ??= $format !== '' ? __('kole::messages.validation.kept', ['message' => $format]) : null;
@endphp
<x-kole::text-field
    :name="$name"
    :value="$current"
    :warning="$warning"
    :type="$meta['type'] ?? 'text'"
    :icon="$attributes->get('icon', $meta['icon'] ?? null)"
    :attributes="$attributes->except('icon')->merge([
        'placeholder' => $meta['placeholder'],
        'inputmode' => $meta['inputmode'] ?? null,
        'autocomplete' => $meta['autocomplete'] ?? 'off',
        'data-kl-type' => $kind,
        'data-kl-phone' => $phone,
        'data-kl-mask' => isset($meta['mask']) ? json_encode((array) $meta['mask']) : null,
        'data-kl-uppercase' => ! empty($meta['uppercase']) ? 'true' : null,
    ])"
/>
