{{-- Item of an <x-kole::drag-column>. `name`: read by screen readers when it moves. Put <x-kole::drag-handle /> where it should be grabbed. --}}
@props(['id', 'name' => ''])
<div {{ $attributes->class(['kl-board-item']) }} data-board-item="{{ $id }}" data-name="{{ $name }}">{{ $slot }}</div>
