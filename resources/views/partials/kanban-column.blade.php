{{-- A column of <x-kole::kanban> (same variables: $c, $menu, $cardAction, $columnDrop, $now). --}}
@php
    $cards = array_values(array_map(fn ($card) => \Celke\Kole\Legacy::keys($card), (array) ($c['cards'] ?? $c['items'] ?? [])));
    $total = count($cards);
    $limit = $c['limit'] ?? null;
    $state = $limit === null ? null : ($total > $limit ? 'acima' : ($total === $limit ? 'cheia' : null));
    $countText = $limit !== null ? $total.'/'.$limit : (string) $total;
    $countDesc = trans_choice('kole::messages.kanban.cardCount', $total, ['n' => $total]).($limit !== null ? ', '.__('kole::messages.kanban.limit', ['n' => $limit]) : '');
    $collapsed = ! empty($c['collapsed']);
    $items = $menu($c);
    $color = $c['color'] ?? null;
@endphp
<x-kole::drag-column :id="$c['id']" :title="$c['title']" :collapsed="$collapsed" :limit="$limit"
                     :class="trim('kl-kanban-column '.($color ? 'kl-kanban-column--color kl-kanban-color--'.$color : ''))"
                     :data-accept="isset($c['accept']) ? implode(',', (array) $c['accept']) : null">
    <x-slot:header>
        @if ($collapsed)
            <div class="kl-kanban-head kl-kanban-head--collapsed">
                <button type="button" class="kl-kanban-expand" data-kl-kanban-expand aria-label="{{ __('kole::messages.kanban.expandColumn', ['name' => $c['title']]) }}" title="{{ __('kole::messages.common.expand') }}">{!! \Celke\Kole\Icons::svg('chevrons-right') !!}</button>
                @if ($columnDrop)
                    <x-kole::drag-handle column />
                @endif
                <h3 class="kl-kanban-title">{{ $c['title'] }}</h3>
                <span class="kl-kanban-count" @if ($state) data-state="{{ $state }}" @endif title="{{ $countDesc }}" data-kl-kanban-count><span aria-hidden="true">{{ $countText }}</span><span class="kl-sr">{{ $countDesc }}</span></span>
            </div>
        @else
            <div class="kl-kanban-head">
                @if ($columnDrop)
                    <x-kole::drag-handle column />
                @endif
                <span class="kl-kanban-dot" aria-hidden="true"></span>
                <h3 class="kl-kanban-title" data-kl-kanban-title>{{ $c['title'] }}</h3>
                <span class="kl-kanban-count" @if ($state) data-state="{{ $state }}" @endif title="{{ $countDesc }}" data-kl-kanban-count><span aria-hidden="true">{{ $countText }}</span><span class="kl-sr">{{ $countDesc }}</span></span>
                @if ($items)
                    <x-kole::dropdown-menu class="kl-kanban-menu" icon="ellipsis" :aria-label="__('kole::messages.kanban.columnActions', ['name' => $c['title']])"
                                           :tooltip="__('kole::messages.kanban.columnActionsShort')" no-arrow appearance="text" severity="secondary" size="small" align="end" :items="$items" />
                @endif
                @if ($items)
                    <div class="kl-kanban-rename" hidden data-kl-kanban-rename>
                        @include('kole::partials.kanban-new-text', ['kind' => 'rename', 'hidden' => false, 'title' => $c['title']])
                    </div>
                @endif
            </div>
        @endif
    </x-slot:header>
    @foreach ($cards as $card)
        @php
            // card['filter'] => data-filter-people="ana,bruno"… (the page's search selects)
            $filterAttrs = new \Illuminate\View\ComponentAttributeBag(collect($card['filter'] ?? [])->mapWithKeys(fn ($v, $k) => ['data-filter-'.$k => implode(',', (array) $v)])->all());
        @endphp
        <x-kole::drag-item :id="$card['id']" :name="$card['title']" :data-filter-text="$card['title'].' '.($card['description'] ?? '')"
                           :data-tags="implode(',', array_column($card['tags'] ?? [], 'label'))" :attributes="$filterAttrs">
            <x-kole::kanban-card :title="$card['title']" :description="$card['description'] ?? null" :cover="$card['cover'] ?? null" :tags="$card['tags'] ?? []"
                                 :priority="$card['priority'] ?? null" :due-date="$card['dueDate'] ?? null" :done="! empty($card['done'])" :subtasks="$card['subtasks'] ?? null"
                                 :attachments="$card['attachments'] ?? 0" :comments="$card['comments'] ?? 0" :assignees="$card['assignees'] ?? []"
                                 :color="$card['color'] ?? null" :href="$card['href'] ?? null" :now="$now" handle>
                @if (! empty($card['extra']))
                    <x-slot:extra>{{ $card['extra'] }}</x-slot:extra>
                @endif
            </x-kole::kanban-card>
        </x-kole::drag-item>
    @endforeach
    @if ($cardAction)
        <x-slot:footer>
            <button type="button" class="kl-kanban-add" data-kl-kanban-add @if ($limit !== null && $total >= $limit) disabled title="{{ __('kole::messages.kanban.atLimit', ['n' => $limit]) }}" @endif>
                {!! \Celke\Kole\Icons::svg('plus') !!}{{ __('kole::messages.kanban.addCard') }}<span class="kl-sr">{{ __('kole::messages.kanban.inColumn', ['name' => $c['title']]) }}</span>
            </button>
            @include('kole::partials.kanban-new-text', ['kind' => 'card', 'hidden' => true, 'title' => $c['title']])
        </x-slot:footer>
    @endif
</x-kole::drag-column>
