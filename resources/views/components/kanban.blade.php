{{--
    Kanban board (kole-react's Kanban): columns with a header (color, count, WIP limit, menu to
    rename, collapse and delete), cards that drag between columns (mouse, touch and keyboard),
    "Add card", "Add column" and horizontal scrolling.

    <x-kole::kanban :columns="$columns" :reorder-action="route('board.move')" :column-action="route('board.columns')" :card-action="route('board.cards')" />

    Column: id, title, color, limit, collapsed, accept (tag labels it accepts), cards, actions (extra
    items of its menu: [['id', 'label', 'icon']] → `kl-column-action` {column, action}, POSTed as
    {action, column} with a `columnAction` URL). Card: the <x-kole::kanban-card> props (id, title,
    priority, dueDate, tags, assignees, href…), `extra` (HTML below the title) and `filter`
    (['people' => ['ana'], 'priority' => 'high'] → data-filter-people…, for the search below).
    Each action turns its feature on; with a URL it POSTs JSON (CSRF from <meta name="csrf-token">)
    and reloads the page; with `true` the change stays in the page (prototypes) and the event is
    the hook: `kl-drop`, `kl-column-drop`, `kl-card-add` {column, title}, `kl-column-add` {title},
    `kl-column-rename` {column, title}, `kl-column-collapse` {column, collapsed}, `kl-column-delete` {column}.
    `reorderAction` (cards), `columnDrop` (columns drag too), `cardAction` (add card), `columnAction`
    (add · rename · collapse · delete). `filter`: id of the element holding the search inputs
    (data-kl-filter="text" / data-kl-filter="tag"; value "all" = no filter; data-kl-filter="any:people"
    on a multiple select: cards with any of the chosen values in their `filter.people`). `height`: each column
    scrolls inside. `columnWidth` (18rem).
--}}
@props([
    'columns' => [],
    'reorderAction' => null,
    'columnDrop' => false,
    'cardAction' => null,
    'columnAction' => null,
    'filter' => null,
    'columnWidth' => '18rem',
    'height' => null,
    'emptyTitle' => null,
    'emptyDescription' => null,
    'label' => null,
    'now' => null,
])
@php
    $columns = array_values(array_map(fn ($c) => \Celke\Kole\Legacy::keys($c), $columns instanceof \Illuminate\Support\Collection ? $columns->all() : (array) $columns));
    $label ??= __('kole::messages.kanban.board');
    $url = fn ($a) => is_string($a) ? \Celke\Kole\Url::link($a) : ($a ? 'local' : null);
    $menu = function (array $c) use ($columnAction) {
        if (! $columnAction) {
            return [];
        }

        return [
            ['id' => 'rename', 'label' => __('kole::messages.common.rename'), 'icon' => 'pencil'],
            ['id' => 'collapse', 'label' => __('kole::messages.common.collapse'), 'icon' => 'chevrons-left'],
            ...array_values((array) ($c['actions'] ?? [])),
            ['type' => 'divider'],
            ['id' => 'delete', 'label' => __('kole::messages.kanban.deleteColumn'), 'icon' => 'trash-2', 'destructive' => true],
        ];
    };
@endphp
<div {{ $attributes->class(['kl-kanban', 'kl-kanban--height' => $height, 'kl-kanban--empty' => ! $columns]) }} data-kl-kanban
     @if ($url($cardAction)) data-card-action="{{ $url($cardAction) }}" @endif
     @if ($url($columnAction)) data-column-action="{{ $url($columnAction) }}" @endif
     @if ($filter) data-filter="{{ $filter }}" @endif
     data-delete-confirm="{{ __('kole::blade.kanban.deleteConfirm') }}" data-delete-label="{{ __('kole::messages.common.delete') }}"
     data-visible-count="{{ __('kole::messages.kanban.visibleCount') }}" data-counter="{{ __('kole::messages.attachment.counter') }}"
     {!! \Celke\Kole\Css::attr(['--kb-altura' => $height]) !!}>
    @if (! $columns)
        <x-kole::empty-state :title="$emptyTitle ?? __('kole::messages.kanban.emptyTitle')" :description="$emptyDescription ?? __('kole::messages.kanban.emptyDescription')" icon="square-kanban">
            @if ($columnAction)
                <x-kole::button :label="__('kole::messages.kanban.addColumn')" icon="plus" class="kl-kanban-new-column" data-kl-kanban-new-column />
                @include('kole::partials.kanban-new-text', ['kind' => 'column', 'hidden' => true])
            @endif
        </x-kole::empty-state>
    @else
        <x-kole::drag-board layout="band" :column-width="$columnWidth" :label="$label" :draggable-columns="$columnDrop" :action="$url($reorderAction) === 'local' ? null : $url($reorderAction)">
            @foreach ($columns as $c)
                @include('kole::partials.kanban-column', ['c' => $c])
            @endforeach
            @if ($columnAction)
                <x-slot:end>
                    <div class="kl-kanban-end">
                        <button type="button" class="kl-kanban-new-column" data-kl-kanban-new-column>{!! \Celke\Kole\Icons::svg('plus') !!}{{ __('kole::messages.kanban.addColumn') }}</button>
                        @include('kole::partials.kanban-new-text', ['kind' => 'column', 'hidden' => true])
                    </div>
                </x-slot:end>
            @endif
        </x-kole::drag-board>
    @endif
    {{-- what the page clones when a card or a column is added without a server --}}
    @if ($cardAction)
        <template data-kl-kanban-card-template>
            <x-kole::drag-item id="__id__" name="__title__" data-filter-text="__title__">
                <x-kole::kanban-card title="__title__" handle />
            </x-kole::drag-item>
        </template>
    @endif
    @if ($columnAction)
        <template data-kl-kanban-column-template>
            @include('kole::partials.kanban-column', ['c' => ['id' => '__id__', 'title' => '__title__', 'cards' => []]])
        </template>
    @endif
</div>
