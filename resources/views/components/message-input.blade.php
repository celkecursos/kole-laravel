{{--
    Message field (kole-react's MessageInput): grows with the text, Enter sends (Shift+Enter breaks
    the line), attachments, extra actions and a counter near the limit.

    <x-kole::message-input :action="route('chat.send', $chat)" name="text" />

    With `action` it's a form (POST, CSRF): Enter submits it. Without it, Enter fires `kl-send`
    with the text in event.detail and clears the field. `attachments`: [['id', 'name', 'size',
    'type', 'progress', 'error']] already in the conversation (× fires `kl-attachment-remove`, or the
    app's `removeHref`). `files` (name of a file input): drag, paste or pick files. `generating`:
    the send button becomes Stop (`kl-stop`). `maxChars`: the counter shows near the limit. Slot
    `extraActions`: buttons beside Send.
--}}
@props([
    'action' => null,
    'name' => 'message',
    'value' => '',
    'placeholder' => null,
    'label' => null,
    'attachments' => [],
    'files' => null,
    'generating' => false,
    'maxChars' => null,
    'disabled' => false,
    'autofocus' => false,
])
@php
    $id = 'kl-mi-'.\Illuminate\Support\Str::random(6);
    $tag = $action ? 'form' : 'div';
@endphp
<{{ $tag }} {{ $attributes->class(['kl-message-input', 'is-disabled' => $disabled]) }} data-kl-message-input
    @if ($action) method="POST" action="{{ \Celke\Kole\Url::link($action) }}" @if ($files) enctype="multipart/form-data" @endif @endif
    @if ($maxChars) data-max="{{ (int) $maxChars }}" @endif>
    @if ($action)
        @csrf
    @endif
    <label class="kl-sr" for="{{ $id }}">{{ $label ?? __('kole::messages.message.label') }}</label>
    <ul class="kl-message-input-attachments" aria-label="{{ __('kole::messages.message.attachments') }}" data-kl-mi-attachments @if (! $attachments) hidden @endif>
        @foreach ($attachments as $a)
            @php $loading = isset($a['progress']) && $a['progress'] < 100 && empty($a['error']); @endphp
            <li @class(['kl-message-input-attachment', 'is-error' => ! empty($a['error']), 'is-loading' => $loading]) title="{{ $a['error'] ?? $a['name'] }}" data-id="{{ $a['id'] ?? $loop->index }}">
                {!! \Celke\Kole\Icons::svg(! empty($a['error']) ? 'triangle-alert' : \Celke\Kole\Attachment::icon($a['type'] ?? '', $a['name']), 'kl-message-input-attachment-icon') !!}
                <span class="kl-message-input-attachment-text">
                    <span class="kl-message-input-attachment-name">{{ $a['name'] }}</span>
                    <span class="kl-message-input-attachment-detail">{{ $a['error'] ?? ($loading ? __('kole::messages.message.sendingProgress', ['n' => round($a['progress'])]) : (isset($a['size']) ? \Celke\Kole\Attachment::bytes((int) $a['size']) : '')) }}</span>
                </span>
                @if ($loading)
                    <span class="kl-message-input-attachment-bar" role="progressbar" aria-label="{{ __('kole::messages.message.sendingName', ['name' => $a['name']]) }}" aria-valuenow="{{ round($a['progress']) }}" aria-valuemin="0" aria-valuemax="100">
                        <span {!! \Celke\Kole\Css::attr(['width' => round($a['progress']).'%']) !!}></span>
                    </span>
                @endif
                <button type="button" class="kl-message-input-attachment-remove" aria-label="{{ __('kole::messages.message.removeName', ['name' => $a['name']]) }}" title="{{ __('kole::messages.common.remove') }}" data-kl-mi-remove>{!! \Celke\Kole\Icons::svg('x') !!}</button>
            </li>
        @endforeach
    </ul>
    <div class="kl-message-input-drop" aria-hidden="true" hidden data-kl-mi-drop>{!! \Celke\Kole\Icons::svg('upload') !!} {{ __('kole::blade.message.drop') }}</div>
    <textarea id="{{ $id }}" rows="1" class="kl-message-input-text" name="{{ $name }}" placeholder="{{ $placeholder ?? __('kole::messages.message.placeholder') }}"
              @if ($maxChars) maxlength="{{ (int) $maxChars }}" @endif @disabled($disabled) @if ($autofocus) autofocus @endif enterkeyhint="send" data-kl-mi-text>{{ $value }}</textarea>
    @if ($files)
        <input type="file" name="{{ $files }}[]" multiple class="kl-sr" tabindex="-1" aria-hidden="true" data-kl-mi-files>
    @endif
    <div class="kl-message-input-bar">
        @isset($extraActions)
            <div class="kl-message-input-extras">{{ $extraActions }}</div>
        @endisset
        @if ($maxChars)
            <span class="kl-message-input-counter" aria-hidden="true" hidden data-kl-mi-counter></span>
        @endif
        {{-- both are printed: Kole.chat.setGenerating(input, …) swaps them while an answer arrives --}}
        <x-kole::button icon="square" :aria-label="__('kole::messages.message.stop')" :tooltip="__('kole::messages.message.stop')" severity="secondary" data-kl-mi-stop :hidden="! $generating" />
        <x-kole::button :type="$action ? 'submit' : 'button'" icon="send" :aria-label="__('kole::messages.message.send')" :tooltip="__('kole::messages.message.send')" data-kl-mi-send
                        :disabled="$disabled || collect($attachments)->contains(fn ($a) => isset($a['progress']) && $a['progress'] < 100 && empty($a['error']))
                            || (trim((string) $value) === '' && ! collect($attachments)->contains(fn ($a) => empty($a['error'])))" :hidden="(bool) $generating" />
    </div>
</{{ $tag }}>
