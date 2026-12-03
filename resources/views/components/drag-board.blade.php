{{--
    Board of columns whose items move by dragging (mouse, touch and keyboard) — kole-react's DragBoard.

    <x-kole::drag-board label="Etapas" :action="route('tasks.reorder')">
        <x-kole::drag-column id="todo" title="A fazer">
            @foreach ($todo as $task)
                <x-kole::drag-item :id="$task->id" :name="$task->title">
                    <div class="card"><x-kole::drag-handle /> {{ $task->title }}</div>
                </x-kole::drag-item>
            @endforeach
        </x-kole::drag-column>
        <x-kole::drag-column id="done" title="Feito">…</x-kole::drag-column>
    </x-kole::drag-board>

    On drop the board fires `kl-drop` with {item, from: {column, index}, to: {column, index}, columns:
    [{id, items: [ids]}]} in event.detail; with `action`, the same JSON goes by POST (with CSRF).
    `name`: hidden inputs name[column][] with the order, for a normal form. `layout`: grid (columns
    split the width) · band (fixed-width columns side by side, horizontal scroll). `columnWidth`.
    `draggableColumns`: the columns also reorder (fires `kl-column-drop`). Keyboard: Space/Enter
    on the handle picks up, arrows move, Space drops, Esc cancels. Slot `end`: after the columns.
--}}
@props([
    'label' => null,
    'layout' => 'grid',
    'columnWidth' => null,
    'draggableColumns' => false,
    'action' => null,
    'name' => null,
])
<div {{ $attributes->class(['kl-board', 'kl-board--'.$layout]) }} data-kl-board @if ($label) role="region" aria-label="{{ $label }}" @endif
     @if ($action) data-action="{{ \Celke\Kole\Url::link($action) }}" @endif @if ($name) data-name="{{ $name }}" @endif
     @if ($draggableColumns) data-draggable-columns @endif {!! \Celke\Kole\Css::attr(['--qd-coluna' => $columnWidth]) !!}>
    {{ $slot }}
    @isset($end)
        <div class="kl-board-end">{{ $end }}</div>
    @endisset
    <div class="kl-sr" aria-live="assertive" data-kl-board-live></div>
    @if ($name)
        <div hidden data-kl-board-inputs></div>
    @endif
</div>
