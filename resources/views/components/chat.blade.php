{{--
    The conversation area (kole-react's Chat): messages that scroll, staying at the end when new
    ones arrive, a "go to the end" button and the field below.

    <x-kole::chat>
        @foreach ($messages as $m)
            <x-kole::message :author="$m->author" :name="$m->name">{{ $m->text }}</x-kole::message>
        @endforeach
        <x-slot:field><x-kole::message-input :action="route('chat.send')" /></x-slot:field>
    </x-kole::chat>

    Slot `empty`: what shows with no messages (e.g. <x-kole::chat-welcome>). `maxWidth`: of the column.
    window.Kole.chat.add(chatEl, {author, name, text, state, avatar, time, copyable, error, retry, footer})
    appends a message (e.g. from Echo) and returns it; Kole.chat.update(messageEl, {text, state, error…})
    changes it (an answer arriving in chunks); Kole.chat.setGenerating(inputEl, true|false) swaps Send/Stop.
--}}
@props(['maxWidth' => null, 'label' => null, 'goToEndLabel' => null])
@php $without = $slot->isEmpty(); @endphp
<div {{ $attributes->class(['kl-chat']) }} data-kl-chat {!! \Celke\Kole\Css::attr(['--chat-width' => $maxWidth]) !!}>
    <div class="kl-chat-area">
        <div class="kl-chat-scroll" tabindex="0" aria-label="{{ $label ?? __('kole::messages.chat.label') }}" data-kl-chat-scroll>
            <div class="kl-chat-messages" role="log" aria-live="polite" data-kl-chat-messages>
                @if ($without)
                    <div class="kl-chat-empty" data-kl-chat-empty>
                        @isset($empty)
                            {{ $empty }}
                        @else
                            <x-kole::empty-state :title="__('kole::messages.chat.emptyTitle')" :description="__('kole::messages.chat.emptyDescription')" icon="message-square" />
                        @endisset
                    </div>
                @else
                    {{ $slot }}
                @endif
            </div>
        </div>
        <x-kole::button class="kl-chat-end" :label="$goToEndLabel ?? __('kole::messages.chat.goToEnd')" icon="arrow-down" severity="secondary" size="small" shadow="medium" hidden data-kl-chat-end />
    </div>
    @isset($field)
        <div class="kl-chat-field">{{ $field }}</div>
    @endisset
    {{-- pieces Kole.chat.add/update copy into messages built in the page (already translated) --}}
    <template data-kl-chat-parts>
        <x-kole::button icon="copy" :aria-label="__('kole::messages.message.copy')" :tooltip="__('kole::messages.message.copy')" severity="secondary" appearance="text" size="small"
                        data-kl-message-copy data-copied="{{ __('kole::messages.message.copied') }}" data-part="copy" />
        <div class="kl-message-error" role="alert" data-part="error">
            {!! \Celke\Kole\Icons::svg('circle-alert', 'kl-message-error-icon') !!}
            <span class="kl-message-error-text">{{ __('kole::messages.message.error') }}</span>
            <x-kole::button :label="__('kole::messages.message.tryAgain')" icon="refresh-cw" severity="danger" appearance="text" size="small" data-kl-message-retry />
        </div>
    </template>
</div>
