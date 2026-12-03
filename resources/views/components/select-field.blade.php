{{--
    Native select with kole-react's SelectField frame.

    <x-kole::select-field name="status_id" label="Situação" :options="$status->pluck('name', 'id')" :value="$user->status_id" />

    `options`: [value => label] (array or Collection) or a list of
    ['value' => …, 'label' => …, 'disabled' => bool]. `placeholder`
    becomes the first empty option (default: "Selecione", like kole-react; `false` removes it).
    `multiple`: sends name[] and takes a list as the value.

    With JavaScript the native select becomes kole-react's list (it stays underneath, synced, and
    is what the form sends). `withSearch`: typing filters the options (the matching part is
    underlined); `with-search="panel"`: the field stays closed and a search box opens at the top of
    the list (long lists of codes and descriptions). `clearButton`: × to clear.
    `required` + `data-kl-required-message="Escolha a máquina"`: the text shown when the form is
    sent empty (default: "Campo obrigatório").
    `native`: keeps the browser's own select.
--}}
@props([
    'name' => null,
    'label' => null,
    'options' => [],
    'value' => null,
    'placeholder' => __('kole::messages.common.select'),
    'multiple' => false,
    'withSearch' => false,
    'clearButton' => false,
    'native' => false,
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
    $current = \Celke\Kole\Field::value($name, $value);
    $selected = array_map('strval', array_filter(\Illuminate\Support\Arr::wrap($current instanceof \Illuminate\Support\Collection ? $current->all() : $current), fn ($v) => $v !== null && is_scalar($v)));
    $list = [];
    foreach ($options instanceof \Illuminate\Support\Collection ? $options->all() : (array) $options as $key => $op) {
        $op = \Celke\Kole\Legacy::keys($op);
        $list[] = is_array($op)
            ? ['value' => (string) ($op['value'] ?? ''), 'label' => (string) ($op['label'] ?? ''), 'disabled' => ! empty($op['disabled'])]
            : ['value' => (string) $key, 'label' => (string) $op, 'disabled' => false];
    }
    $inline = $variant === 'inline';
    $disabled = (bool) $attributes->get('disabled');
    $attributeName = \Celke\Kole\Field::attributeName($name);
    $select = $attributes->except(['class'])->class(['kl-input', 'kl-input--bare', 'kl-native-select'])->merge([
        'id' => $id,
        'name' => $attributeName && $multiple ? $attributeName.'[]' : $attributeName,
        'multiple' => $multiple,
        'required' => $required,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => ($error || $warning || $tooltip) ? $messageId : null,
        'data-kl-select' => $native ? null : 'true',
        'data-kl-select-search' => $withSearch === 'panel' ? 'panel' : ($withSearch ? 'true' : null),
        'data-kl-clear' => $clearButton ? 'true' : null,
        'data-kl-placeholder' => $placeholder === false ? __('kole::messages.common.select') : $placeholder,
    ]);
@endphp
<x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$required" :variant="$variant" :class="$attributes->get('class')">
    <div @class(['kl-select', 'kl-ctl-frame' => ! $inline, 'is-invalid' => $error, 'is-disabled' => $disabled])>
        <select {{ $select }}>
            @if ($placeholder !== false && ! $multiple)
                <option value="">{{ $placeholder }}</option>
            @endif
            @foreach ($list as $op)
                <option value="{{ $op['value'] }}" @selected(in_array($op['value'], $selected, true)) @disabled($op['disabled'])>{{ $op['label'] }}</option>
            @endforeach
        </select>
        @unless ($multiple)
            <span class="kl-ctl-suffix kl-select-arrow" aria-hidden="true">{!! \Celke\Kole\Icons::svg('chevron-down') !!}</span>
        @endunless
    </div>
</x-kole::field>
