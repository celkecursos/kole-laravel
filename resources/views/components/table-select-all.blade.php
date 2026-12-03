{{--
    Header cell of a selectable table (kole-react's Table `selection`): the checkbox that selects
    every row of the page, or, with `single`, only the column's name for screen readers.
    Pair it with <x-kole::table-select> in each row; the table fires `kl-selection` (the checked
    values in event.detail). Clicking a row (outside buttons/links) toggles its checkbox.
--}}
@props(['single' => false])
<th {{ $attributes->class(['kl-table-col-select']) }} scope="col">
    @if ($single)
        <span class="kl-sr">{{ __('kole::messages.table.selection') }}</span>
    @else
        <label class="kl-table-select">
            <input class="kl-table-select-in" type="checkbox" aria-label="{{ __('kole::messages.table.selectAll') }}" data-kl-table-select-all>
            <span class="kl-table-select-visual" aria-hidden="true"></span>
        </label>
    @endif
</th>
