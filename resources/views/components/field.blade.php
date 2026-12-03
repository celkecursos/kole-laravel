{{--
    Field frame: label, required asterisk and error/warning/tooltip.
    The ready fields (text-field, select-field…) already use it; use it directly
    to wrap a control of your own:

    <x-kole::field label="Cor" for="cor" :error="$errors->first('cor')">
        <input id="cor" name="cor" type="color" class="kl-input">
    </x-kole::field>
--}}
@props([
    'label' => null,
    'for' => null,
    'messageId' => null,
    'tooltip' => null,
    'error' => null,
    'warning' => null,
    'required' => false,
    'variant' => 'field',
])
@php
    $inline = $variant === 'inline';
    $messageId ??= $for ? $for.'-msg' : null;
@endphp
<div {{ $attributes->class(['kl-field', 'kl-field--inline' => $inline, 'is-invalid' => $inline && $error]) }}
     @if ($inline && ($error || $warning)) title="{{ $error ?: $warning }}" @endif>
    @if ($label)
        @if ($inline)
            <label class="kl-field-label-inline" @if ($for) for="{{ $for }}" @endif>{{ $label }}@if ($required)<span class="kl-field-required" aria-hidden="true">*</span>@endif:</label>
        @else
            {{-- no whitespace between the text and the asterisk (it would become a space, React has none) --}}
            <label class="kl-field-label" @if ($for) for="{{ $for }}" @endif><span class="kl-field-label-text">{{ $label }}</span>@if ($required)<span class="kl-field-required" aria-hidden="true">*</span>@endif</label>
        @endif
    @endif

    <div class="kl-field-ctl">{{ $slot }}</div>

    @if ($inline)
        @if ($error)
            {!! \Celke\Kole\Icons::svg('circle-alert', 'kl-field-icon-danger') !!}
            <span class="kl-sr" role="alert" id="{{ $messageId }}">{{ $error }}</span>
        @elseif ($warning)
            {!! \Celke\Kole\Icons::svg('triangle-alert', 'kl-field-icon-warning') !!}
            <span class="kl-sr" id="{{ $messageId }}">{{ $warning }}</span>
        @elseif ($tooltip)
            <span class="kl-sr" id="{{ $messageId }}">{{ $tooltip }}</span>
        @endif
    @elseif ($error)
        <span class="kl-field-msg kl-field-msg--danger" role="alert" id="{{ $messageId }}">{{ $error }}</span>
    @elseif ($warning)
        <span class="kl-field-msg kl-field-msg--warning" id="{{ $messageId }}">{!! \Celke\Kole\Icons::svg('triangle-alert') !!}<span>{{ $warning }}</span></span>
    @elseif ($tooltip)
        <span class="kl-field-msg kl-field-msg--tooltip" id="{{ $messageId }}">{{ $tooltip }}</span>
    @endif
    {{ $after ?? '' }}
</div>
