{{--
    Column of an <x-kole::drag-board>. Slot `header` replaces the title (put <x-kole::drag-handle column />
    in it when the board has draggable-columns); slot `footer` goes below the items.
    `collapsed`: the items disappear (dropping on it puts the item at the end). `limit`: the column
    accepts no more than N items. `keep`: what is in this column can't leave it. `class` takes the column's own classes (e.g. its color).
--}}
@aware(['draggableColumns' => false])
@props(['id', 'title' => null, 'collapsed' => false, 'limit' => null, 'keep' => false])
<div {{ $attributes->class(['kl-board-column', 'is-collapsed' => $collapsed]) }} data-board-column="{{ $id }}"
     @if ($title) role="group" aria-label="{{ $title }}" data-title="{{ $title }}" @endif @if ($limit) data-limit="{{ (int) $limit }}" @endif @if ($keep) data-keep @endif>
    @if (isset($header))
        <div class="kl-board-column-head">{{ $header }}</div>
    @elseif ($draggableColumns)
        <div class="kl-board-column-head"><span class="kl-board-column-title"><x-kole::drag-handle column />{{ $title }}</span></div>
    @endif
    @unless ($collapsed)
        <div class="kl-board-items">{{ $slot }}</div>
        @isset($footer)
            <div class="kl-board-column-foot">{{ $footer }}</div>
        @endisset
    @endunless
</div>
