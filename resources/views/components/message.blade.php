{{--
    A chat message (kole-react's Message): user, assistant or system.

    <x-kole::message author="assistant" name="Assistente" avatar copyable>Pedidos pagos até as 14h saem no mesmo dia.</x-kole::message>

    `avatar`: true (initials), a photo URL or a slot (your own element). `time`: text or a date. `state`: done · sending ·
    generating (typing dots while empty, cursor after the text) · error (`error` text and, with
    `retryHref`, a "Try again" link; without it the button fires `kl-retry`). `copyable` (+ `copyText`).
    Slots: `actions` (beside the copy button) and `footer` (inside the bubble, e.g. <x-kole::sources>).
--}}
@props([
    'author' => 'assistant',
    'name' => null,
    'avatar' => null,
    'time' => null,
    'state' => 'done',
    'error' => null,
    'retryHref' => null,
    'retry' => false,
    'copyable' => false,
    'copyText' => null,
])
@php
    $empty = $slot->isEmpty();
    $generating = $state === 'generating';
    // like kole-react: the hour in the language (9:22 AM · 09:22); another day also shows the date
    $timeText = $time instanceof \DateTimeInterface
        ? \Carbon\Carbon::instance($time)->locale(app()->getLocale())->isoFormat(\Carbon\Carbon::instance($time)->isToday() ? 'LT' : 'L LT')
        : $time;
    // plain text keeps its line breaks (kole-react's kl-message-content--text); HTML (Markdown already rendered) doesn't
    $plainText = ! $empty && ! str_contains((string) $slot, '<');
    $hasActions = ($copyable && ! $empty && ! $generating) || isset($actions);
@endphp
@if ($author === 'system')
    <div {{ $attributes->class(['kl-message', 'kl-message--system']) }}>
        <div class="kl-message-content">{{ $slot }}</div>
    </div>
@else
    <div {{ $attributes->class(['kl-message', 'kl-message--'.$author, 'is-'.$state]) }} @if ($generating) aria-busy="true" @endif data-kl-message>
        @if ($avatar)
            <div class="kl-message-avatar">
                @if ($avatar instanceof \Illuminate\View\ComponentSlot)
                    {{-- slot `avatar`: your own element (e.g. an icon for the AI) --}}
                    {{ $avatar }}
                @elseif (is_string($avatar))
                    <x-kole::avatar :photo="$avatar" :name="$name" />
                @else
                    <x-kole::avatar :name="$name" :tone="$author === 'user' ? 'dark' : 'light'" />
                @endif
            </div>
        @endif
        <div class="kl-message-column">
            @if ($name || $timeText)
                <div class="kl-message-meta">
                    @if ($name)
                        <span class="kl-message-name">{{ $name }}</span>
                    @endif
                    @if ($timeText)
                        <time @if ($time instanceof \DateTimeInterface) datetime="{{ $time->format(DATE_ATOM) }}" @endif>{{ $timeText }}</time>
                    @endif
                </div>
            @endif
            @if (! $empty || $generating || isset($footer))
                <div class="kl-message-bubble">
                    @if ($generating && $empty)
                        <span class="kl-message-typing"><span class="kl-sr">{{ __('kole::messages.message.generating') }}</span><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span></span>
                    @else
                        <div @class(['kl-message-content', 'kl-message-content--text' => $plainText]) data-kl-message-content @if ($copyText) data-copy-text="{{ $copyText }}" @endif>{{ $slot }}@if ($generating)<span class="kl-message-cursor" aria-hidden="true"></span>@endif</div>
                    @endif
                    @isset($footer)
                        <div class="kl-message-footer">{{ $footer }}</div>
                    @endisset
                </div>
            @endif
            @if ($state === 'sending')
                <div class="kl-message-status">{{ __('kole::messages.message.sending') }}…</div>
            @endif
            @if ($state === 'error')
                <div class="kl-message-error" role="alert">
                    {!! \Celke\Kole\Icons::svg('circle-alert', 'kl-message-error-icon') !!}
                    <span class="kl-message-error-text">{{ $error ?? __('kole::messages.message.error') }}</span>
                    @if ($retryHref || $retry)
                        <x-kole::button :label="__('kole::messages.message.tryAgain')" icon="refresh-cw" severity="danger" appearance="text" size="small" :href="$retryHref" data-kl-message-retry />
                    @endif
                </div>
            @endif
            @if ($hasActions)
                <div class="kl-message-actions">
                    @if ($copyable && ! $empty && ! $generating)
                        <x-kole::button icon="copy" :aria-label="__('kole::messages.message.copy')" :tooltip="__('kole::messages.message.copy')" severity="secondary" appearance="text" size="small"
                                        data-kl-message-copy data-copied="{{ __('kole::messages.message.copied') }}" />
                    @endif
                    {{ $actions ?? '' }}
                </div>
            @endif
        </div>
    </div>
@endif
