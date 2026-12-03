{{--
    Floating chat button in a corner of the screen, opening a panel (kole-react's ChatWidget).

    <x-kole::chat-widget title="Fale com a gente" subtitle="Respondemos em poucos minutos" :unread="1">
        <x-kole::chat>…</x-kole::chat>
    </x-kole::chat-widget>

    `side`: right · left. `icon` (message-circle), `avatar` (photo URL), `buttonLabel`, `open`.
    Slot `actions`: buttons in the panel's header. Esc closes.
--}}
@props(['title' => null, 'subtitle' => null, 'icon' => 'message-circle', 'avatar' => null, 'buttonLabel' => null, 'unread' => 0, 'side' => 'right', 'open' => false])
@php
    $title ??= __('kole::messages.chatWidget.title');
    $id = 'kl-cw-'.\Illuminate\Support\Str::random(6);
    $label = $buttonLabel ?? $title;
@endphp
<div {{ $attributes->class(['kl-chat-widget', 'kl-chat-widget--'.$side, 'is-open' => $open]) }} data-kl-chat-widget
     data-label="{{ $label }}{{ $unread ? ', '.trans_choice('kole::messages.chatWidget.newMessages', $unread, ['n' => $unread]) : '' }}" data-close="{{ __('kole::messages.chatWidget.close') }}">
    <div class="kl-chat-widget-panel" role="dialog" aria-labelledby="{{ $id }}-title" tabindex="-1" @unless ($open) hidden @endunless data-kl-chat-widget-panel>
        <div class="kl-chat-widget-top">
            @if ($avatar)
                <x-kole::avatar :name="$title" :photo="$avatar" size="2.25rem" />
            @else
                <span class="kl-chat-widget-avatar" aria-hidden="true">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
            @endif
            <div class="kl-chat-widget-top-text">
                <span id="{{ $id }}-title" class="kl-chat-widget-title">{{ $title }}</span>
                @if ($subtitle)
                    <span class="kl-chat-widget-subtitle">{{ $subtitle }}</span>
                @endif
            </div>
            {{ $actions ?? '' }}
            <x-kole::button icon="x" :aria-label="__('kole::messages.chatWidget.close')" :tooltip="__('kole::messages.common.close')" severity="secondary" appearance="text" size="small" data-kl-chat-widget-toggle />
        </div>
        <div class="kl-chat-widget-body">{{ $slot }}</div>
    </div>
    <button type="button" @class(['kl-chat-widget-button', 'is-open' => $open]) aria-expanded="{{ $open ? 'true' : 'false' }}"
            aria-label="{{ $open ? __('kole::messages.chatWidget.close') : $label.($unread ? ', '.trans_choice('kole::messages.chatWidget.newMessages', $unread, ['n' => $unread]) : '') }}" data-kl-chat-widget-toggle>
        <span data-kl-cw-icon="closed" @if ($open) hidden @endif>{!! \Celke\Kole\Icons::svg($icon, 'kl-chat-widget-button-icon') !!}</span>
        <span data-kl-cw-icon="open" @unless ($open) hidden @endunless>{!! \Celke\Kole\Icons::svg('x', 'kl-chat-widget-button-icon') !!}</span>
        <span class="kl-chat-widget-button-text" @if ($open) hidden @endif>{{ $label }}</span>
        @if ($unread)
            <span class="kl-chat-widget-badge" aria-hidden="true" @if ($open) hidden @endif>{{ $unread > 9 ? '9+' : $unread }}</span>
        @endif
    </button>
</div>
