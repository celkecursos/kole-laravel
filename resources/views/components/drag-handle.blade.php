{{-- The drag button of a drag-item (or of a column, with `column`). --}}
@aware(['name' => '', 'title' => null])
@props(['column' => false])
@php
    $label = $column ? __('kole::messages.dragBoard.moveColumn', ['name' => $title ?? $name]) : __('kole::messages.dragBoard.move', ['name' => $name]);
@endphp
<button type="button" {{ $attributes->class(['kl-board-handle', 'kl-board-handle--column' => $column]) }} aria-label="{{ $label }}" aria-pressed="false"
        title="{{ $column ? __('kole::messages.dragBoard.dragColumn') : __('kole::messages.dragBoard.drag') }}" data-kl-board-handle="{{ $column ? 'column' : 'item' }}">
    {!! \Celke\Kole\Icons::svg('grip-vertical') !!}
</button>
