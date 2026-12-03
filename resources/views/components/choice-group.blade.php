{{--
    Single choice among a few options (radiogroup), like kole-react's ChoiceGroup.

    <x-kole::choice-group name="period" label="Período" :options="['day' => 'Dia', 'week' => 'Semana', 'month' => 'Mês']" value="month" />
    <x-kole::choice-group name="kind" label="Tipo" appearance="radio" :options="$kinds" />

    `options`: [value => label] or a list of ['value', 'label', 'disabled']. `appearance`: segmented
    (joined buttons) · radio (list of dots). The value goes in a hidden input `name` (a `change`
    event fires on it). Arrows move between the options.
--}}
@props([
    'name' => null,
    'label' => null,
    'options' => [],
    'value' => null,
    'appearance' => 'segmented',
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'required' => false,
    'disabled' => false,
    'ariaLabel' => null,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $current = \Celke\Kole\Field::value($name, $value);
    $list = [];
    foreach ($options instanceof \Illuminate\Support\Collection ? $options->all() : (array) $options as $k => $o) {
        $list[] = is_array($o) ? ['value' => (string) $o['value'], 'label' => $o['label'], 'disabled' => ! empty($o['disabled'])] : ['value' => (string) $k, 'label' => $o, 'disabled' => false];
    }
    $selected = array_search((string) $current, array_column($list, 'value'), true);
    $focus = $selected === false ? 0 : $selected;
@endphp
<x-kole::field :label="$label" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :required="$required"
               :class="trim('kl-choice-field '.$attributes->get('class'))">
    <div id="{{ $id }}" role="radiogroup" @class(['kl-choice', 'kl-choice--radio' => $appearance === 'radio'])
         aria-label="{{ $label ?? $ariaLabel }}" data-kl-choice
         @if ($required) aria-required="true" @endif @if ($error) aria-invalid="true" @endif
         @if ($error || $tooltip) aria-describedby="{{ $messageId }}" @endif
         {{ $attributes->except('class') }}>
        @foreach ($list as $i => $o)
            <button type="button" role="radio" aria-checked="{{ $i === $selected ? 'true' : 'false' }}"
                    @class(['kl-choice-option', 'is-on' => $i === $selected]) tabindex="{{ $i === $focus ? 0 : -1 }}"
                    data-value="{{ $o['value'] }}" @disabled($disabled || $o['disabled'])>
                @if ($appearance === 'radio')
                    <span class="kl-choice-dot" aria-hidden="true"></span>
                @endif
                {{ $o['label'] }}
            </button>
        @endforeach
        @if ($name)
            <input type="hidden" name="{{ \Celke\Kole\Field::attributeName($name) }}" value="{{ $selected === false ? '' : $list[$selected]['value'] }}" data-kl-choice-value>
        @endif
    </div>
</x-kole::field>
