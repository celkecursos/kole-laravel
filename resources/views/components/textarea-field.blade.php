{{-- Long text. With `maxlength`, shows the counter (updated by kole.js). --}}
@props([
    'name' => null,
    'label' => null,
    'value' => null,
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'required' => false,
    'rows' => 3,
    'counter' => true,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $finalValue = (string) \Celke\Kole\Field::value($name, $value);
    $max = (int) $attributes->get('maxlength');
    $withCounter = $counter && $max > 0;
    $size = mb_strlen($finalValue);
    $pct = $max ? $size / $max : 0;
    $textarea = $attributes->except(['class'])->class(['kl-input', 'kl-textarea--counter' => $withCounter])->merge([
        'id' => $id,
        'name' => \Celke\Kole\Field::attributeName($name),
        'rows' => (int) $rows,
        'required' => $required,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => ($error || $warning || $tooltip) ? $messageId : null,
        'data-kl-counter' => $withCounter,
    ]);
@endphp
<x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :warning="$warning"
               :required="$required" :class="$attributes->get('class')">
    <div class="kl-textarea">
        <textarea {{ $textarea }}>{{ $finalValue }}</textarea>
        @if ($withCounter)
            <span @class(['kl-textarea-counter', 'is-danger' => $pct >= 1, 'is-warning' => $pct >= 0.9 && $pct < 1]) aria-hidden="true">{{ $size }}/{{ $max }}</span>
        @endif
    </div>
</x-kole::field>
