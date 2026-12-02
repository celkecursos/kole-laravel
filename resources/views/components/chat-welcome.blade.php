{{--
    Opening of a conversation (kole-react's ChatWelcome): icon, title, description and suggestions.

    <x-kole::chat-welcome icon="sparkles" title="Como posso ajudar?" :suggestions="[['title' => 'Resumir as vendas do mês', 'description' => 'Por região', 'icon' => 'chart-line']]" />

    `appearance`: cards · pills. A suggestion with `href` is a link; without it, clicking puts its
    `text` (or title) in the conversation's message field and fires `kl-suggestion`.
--}}
@props(['title' => '', 'description' => null, 'icon' => null, 'suggestions' => [], 'appearance' => 'cards'])
<div {{ $attributes->class(['kl-chat-welcome', 'kl-chat-welcome--'.$appearance]) }}>
    @if ($icon)
        <span class="kl-chat-welcome-icon" aria-hidden="true">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
    @endif
    <h2 class="kl-chat-welcome-title">{{ $title }}</h2>
    @if ($description)
        <p class="kl-chat-welcome-desc">{{ $description }}</p>
    @endif
    @if ($suggestions)
        <ul class="kl-chat-welcome-suggestions" aria-label="{{ __('kole::messages.chat.suggestionsLabel') }}">
            @foreach ($suggestions as $s)
                <li>
                    @if (! empty($s['href']))
                        <a class="kl-chat-welcome-suggestion" href="{{ \Celke\Kole\Url::link($s['href']) }}">
                    @else
                        <button type="button" class="kl-chat-welcome-suggestion" data-kl-suggestion="{{ $s['text'] ?? $s['title'] }}">
                    @endif
                        @if (! empty($s['icon']))
                            <span class="kl-chat-welcome-suggestion-icon" aria-hidden="true">{!! \Celke\Kole\Icons::svg($s['icon']) !!}</span>
                        @endif
                        <span class="kl-chat-welcome-suggestion-text">
                            <span class="kl-chat-welcome-suggestion-title">{{ $s['title'] }}</span>
                            @if (! empty($s['description']) && $appearance === 'cards')
                                <span class="kl-chat-welcome-suggestion-desc">{{ $s['description'] }}</span>
                            @endif
                        </span>
                    @if (! empty($s['href']))
                        </a>
                    @else
                        </button>
                    @endif
                </li>
            @endforeach
        </ul>
    @endif
    {{ $slot }}
</div>
