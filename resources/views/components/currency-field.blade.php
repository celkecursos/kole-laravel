{{--
    Money amount typed from the right (cents first), like at a cash register — kole-react's
    CurrencyField. The visible field shows "1.234,56" with the currency symbol; the form sends
    the number in `name` ("1234.56", or empty), ready for a `numeric` rule and a decimal column.

    <x-kole::currency-field name="price" label="Preço" :value="$product->price" />
    <x-kole::currency-field name="price_usd" label="Preço em dólar" currency="USD" />
    <x-kole::currency-field name="price_eur" label="Preço em euro" currency="EUR" />

    `currency`: ISO 4217 code (BRL, USD, EUR…); the symbol follows pt-BR (R$, US$, €).
    `value`: a number or a typed text ("1.234,56"); after a validation error, old() wins.
--}}
@props([
    'name' => null,
    'label' => null,
    'value' => null,
    'currency' => 'BRL',
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'required' => false,
    'variant' => 'field',
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $number = \Celke\Kole\Format::parseCurrency(\Celke\Kole\Field::value($name, $value));
    $shown = $number === null ? '' : \Celke\Kole\Format::currency(abs($number), noSymbol: true);
    $disabled = (bool) $attributes->get('disabled');
    $input = $attributes->except(['class'])->class(['kl-input', 'kl-input--bare'])->merge([
        'id' => $id,
        'type' => 'text',
        'inputmode' => 'numeric',
        'autocomplete' => 'off',
        'placeholder' => \Celke\Kole\Format::currency(0, noSymbol: true),
        'value' => $shown,
        'required' => $required,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => ($error || $warning || $tooltip) ? $messageId : null,
        'data-kl-currency-field' => true,
    ]);
@endphp
<x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$required" :variant="$variant" :class="$attributes->get('class')">
    <div @class(['kl-ctl-frame', 'kl-field-frame', 'is-invalid' => $error, 'is-disabled' => $disabled])>
        <span class="kl-field-prefix">{{ \Celke\Kole\Format::symbol((string) $currency) }}</span>
        <input {{ $input }}>
        <input type="hidden" name="{{ \Celke\Kole\Field::attributeName($name) }}" value="{{ $number === null ? '' : number_format(abs($number), 2, '.', '') }}" data-kl-currency-value @disabled($disabled)>
    </div>
</x-kole::field>
