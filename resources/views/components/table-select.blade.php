{{--
    Row checkbox of a selectable table: <x-kole::table-select name="ids[]" :value="$order->id" :n="$loop->iteration" />.
    With `name`, the checked rows go with the form around the table. `checked`: starts selected.
    `single`: only one row at a time (pair with <x-kole::table-select-all single />).
--}}
@props(['value', 'name' => null, 'n' => null, 'checked' => false, 'label' => null, 'single' => false])
<td {{ $attributes->class(['kl-table-col-select']) }}>
    <label class="kl-table-select">
        <input class="kl-table-select-in" type="checkbox" value="{{ $value }}" @if ($name) name="{{ $name }}" @endif @checked($checked)
               aria-label="{{ $label ?? __('kole::messages.table.selectRow', ['n' => $n ?? $value]) }}" data-kl-table-select="{{ $single ? 'single' : 'multiple' }}">
        <span class="kl-table-select-visual" aria-hidden="true"></span>
    </label>
</td>
