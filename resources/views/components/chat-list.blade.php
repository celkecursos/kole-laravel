{{--
    Conversation history (kole-react's ChatList): "New conversation", search and items grouped by
    date (Pinned, Today, Yesterday, Last 7 days, Last 30 days, the month), with rename, pin and delete.

    <x-kole::chat-list :items="$chats" :active="$chat?->id" :new-href="route('chat.new')" search />

    Item: id, title, date, pinned, href. The menu actions fire `kl-chat-rename` {id, title},
    `kl-chat-pin` {id, pinned} and `kl-chat-delete` {id} (and change the list in the page); with
    `action` they also POST {action, id, …}. `newHref` (or the `kl-chat-new` event). `confirmDelete`:
    asks before deleting (the message; `:title` becomes the conversation's title).
--}}
@props(['items' => [], 'active' => null, 'newHref' => null, 'newButton' => true, 'search' => true, 'action' => null, 'label' => null, 'emptyText' => null, 'today' => null, 'confirmDelete' => null])
@php
    $today = ($today ? \Carbon\CarbonImmutable::parse($today) : \Carbon\CarbonImmutable::today())->startOfDay();
    $pinned = __('kole::messages.chat.pinned');
    $groups = [];
    foreach ($items as $item) {
        $item = (array) $item;
        $date = \Carbon\CarbonImmutable::parse($item['date'] ?? 'now')->startOfDay();
        $days = (int) round(($today->getTimestamp() - $date->getTimestamp()) / 86400);
        $g = ! empty($item['pinned']) ? $pinned : match (true) {
            $days <= 0 => __('kole::messages.common.today'),
            $days === 1 => __('kole::messages.common.yesterday'),
            $days < 7 => __('kole::messages.chat.last7Days'),
            $days < 30 => __('kole::messages.chat.last30Days'),
            default => \Illuminate\Support\Str::ucfirst($date->locale(app()->getLocale())->translatedFormat('F Y')),
        };
        $groups[$g][] = $item;
    }
    if (isset($groups[$pinned])) {
        $groups = [$pinned => $groups[$pinned]] + $groups;
    }
@endphp
<nav {{ $attributes->class(['kl-chat-list']) }} aria-label="{{ $label ?? __('kole::messages.chat.list') }}" data-kl-chat-list
     @if ($action) data-action="{{ \Celke\Kole\Url::link($action) }}" @endif
     @if ($confirmDelete) data-confirm-delete="{{ $confirmDelete }}" data-confirm-title="{{ __('kole::messages.confirm.removeTitle') }}" data-confirm-label="{{ __('kole::messages.common.delete') }}" @endif
     data-pin="{{ __('kole::messages.chat.pin') }}" data-unpin="{{ __('kole::messages.chat.unpin') }}" data-pinned-group="{{ $pinned }}">
    @if ($newButton || $search)
        <div class="kl-chat-list-top">
            @if ($newButton)
                <x-kole::button class="kl-chat-list-new" :label="__('kole::messages.chat.newChat')" icon="square-pen" severity="secondary" appearance="outline" :href="$newHref" data-kl-chat-new />
            @endif
            @if ($search)
                <x-kole::text-field class="kl-chat-list-search" icon="search" type="search" :placeholder="__('kole::messages.chat.search')" :aria-label="__('kole::messages.chat.search')" data-kl-chat-search />
            @endif
        </div>
    @endif
    <div class="kl-chat-list-scroll">
        <p class="kl-chat-list-empty" @if ($groups) hidden @endif data-kl-chat-empty data-nothing="{{ __('kole::messages.chat.nothingFound') }}">{{ $emptyText ?? __('kole::messages.chat.emptyList') }}</p>
        @foreach ($groups as $group => $list)
            <section class="kl-chat-list-group" aria-label="{{ $group }}">
                <h3 class="kl-chat-list-group-title">{{ $group }}</h3>
                <ul class="kl-chat-list-items">
                    @foreach ($list as $item)
                        @php $isActive = (string) $item['id'] === (string) $active; @endphp
                        <li @class(['kl-chat-list-item', 'is-active' => $isActive]) data-id="{{ $item['id'] }}" data-title="{{ $item['title'] }}" @if (! empty($item['pinned'])) data-pinned @endif>
                            @if (! empty($item['href']))
                                <a class="kl-chat-list-open" href="{{ \Celke\Kole\Url::link($item['href']) }}" @if ($isActive) aria-current="page" @endif title="{{ $item['title'] }}">
                            @else
                                <button type="button" class="kl-chat-list-open" @if ($isActive) aria-current="page" @endif title="{{ $item['title'] }}" data-kl-chat-open>
                            @endif
                                @if (! empty($item['pinned']))
                                    {!! \Celke\Kole\Icons::svg('pin', 'kl-chat-list-pin') !!}
                                @endif
                                <span class="kl-chat-list-title">{{ $item['title'] }}</span>
                            @if (! empty($item['href']))
                                </a>
                            @else
                                </button>
                            @endif
                            <input class="kl-chat-list-rename" value="{{ $item['title'] }}" aria-label="{{ __('kole::messages.chat.newName', ['name' => $item['title']]) }}" hidden data-kl-chat-rename>
                            <x-kole::dropdown-menu class="kl-chat-list-menu" icon="ellipsis" :aria-label="__('kole::messages.common.optionsFor', ['name' => $item['title']])" :tooltip="__('kole::messages.common.options')"
                                                   severity="secondary" appearance="text" size="small" no-arrow align="end" :items="[
                                ['id' => 'rename', 'label' => __('kole::messages.common.rename'), 'icon' => 'pencil'],
                                ['id' => 'pin', 'label' => ! empty($item['pinned']) ? __('kole::messages.chat.unpin') : __('kole::messages.chat.pin'), 'icon' => 'pin'],
                                ['id' => 'delete', 'label' => __('kole::messages.common.delete'), 'icon' => 'trash-2', 'destructive' => true],
                            ]" />
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>
</nav>
