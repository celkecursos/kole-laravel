{{--
    Autocomplete with server-side search (kole-react's SearchField): the way to link a record
    (person, employee, supplier…) too large to load whole into a select.

    <x-kole::search-field name="manager_id" label="Gestor" :url="route('employees.search')"
                          :value="$manager ? ['value' => $manager->id, 'label' => $manager->name] : null" />

    The `url` gets `?q=term` and answers JSON: [{"value": 7, "label": "Ana", "detail": "TI"}]
    ("id"/"name" also work). Waits for typing to stop (`delay` ms) and discards a stale answer.
    The value (hidden input `name`) is the CHOSEN record: typed text without a choice is empty.
    A `change` event fires on the hidden input, with the record in `event.detail`.
--}}
@props([
    'name' => null,
    'label' => null,
    'url' => null,
    'value' => null,
    'min' => 1,
    'delay' => 300,
    'placeholder' => null,
    'emptyText' => null,
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'required' => false,
    'disabled' => false,
    'variant' => 'field',
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $value = \Celke\Kole\Legacy::keys($value);
    $chosen = is_array($value) ? ['value' => (string) ($value['value'] ?? $value['id'] ?? ''), 'label' => (string) ($value['label'] ?? $value['name'] ?? '')] : null;
    // after a validation error the label didn't come back, only the id: shows the id itself
    $old = $name ? old(\Celke\Kole\Field::key($name)) : null;
    if ($old !== null && (string) $old !== ($chosen['value'] ?? null)) {
        $chosen = $old === '' ? null : ['value' => (string) $old, 'label' => (string) $old];
    }
    $inline = $variant === 'inline';
@endphp
<x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$required" :variant="$variant" :class="$attributes->get('class')">
    <div @class(['kl-select', 'kl-ctl-frame' => ! $inline, 'is-invalid' => $error, 'is-disabled' => $disabled])
         data-kl-search-field data-url="{{ $url }}" data-min="{{ (int) $min }}" data-delay="{{ (int) $delay }}"
         data-empty="{{ $emptyText ?? __('kole::messages.search.noResults') }}"
         {{ $attributes->except('class')->filter(fn ($v, $k) => str_starts_with($k, 'data-')) }}>
        {!! \Celke\Kole\Icons::svg('search', 'kl-search-field-icon') !!}
        <input id="{{ $id }}" role="combobox" aria-expanded="false" aria-controls="{{ $id }}-list" aria-autocomplete="list"
               autocomplete="off" class="kl-input kl-input--bare kl-select-input" data-kl-search-input
               placeholder="{{ $placeholder ?? __('kole::messages.common.searchEllipsis') }}" value="{{ $chosen['label'] ?? '' }}"
               @if ($required) aria-required="true" @endif @if ($error) aria-invalid="true" @endif
               @if ($error || $warning || $tooltip) aria-describedby="{{ $messageId }}" @endif @disabled($disabled)>
        <span role="status" class="kl-search-field-loading" data-kl-search-loading hidden>
            {!! \Celke\Kole\Icons::svg('loader-circle', '', true) !!}<span class="kl-sr">{{ __('kole::messages.common.searching') }}</span>
        </span>
        <button type="button" class="kl-ctl-suffix" aria-label="{{ __('kole::messages.common.clearSelection') }}" data-kl-search-clear @if (! $chosen || $disabled) hidden @endif>
            {!! \Celke\Kole\Icons::svg('x') !!}
        </button>
        <input type="hidden" name="{{ \Celke\Kole\Field::attributeName($name) }}" value="{{ $chosen['value'] ?? '' }}"
               data-kl-search-value data-label="{{ $chosen['label'] ?? '' }}" @if ($required) data-kl-required @endif>
    </div>
</x-kole::field>
