{{--
    Form section: card with a title and a grid of fields (4 columns on a
    page, 3 in a dialog). Widths: class="kl-col-2", "kl-col-3" or
    "kl-col-full" on the field. `:columns="2"` changes the grid (1 to 6). `modal`:
    section look inside <x-kole::dialog>. Slot `actions`: buttons in the header.
--}}
@props(['legend' => '', 'icon' => null, 'columns' => null, 'modal' => false])
@php
    $id = 'kl-sec-'.\Illuminate\Support\Str::random(6);
    $columns = $columns !== null ? max(1, min(6, (int) $columns)) : null;
    $grid = \Illuminate\Support\Arr::toCssClasses(['kl-form-section-grid', 'has-columns' => $columns, "kl-columns-{$columns}" => $columns]);
@endphp
@if ($modal)
    <fieldset {{ $attributes->class(['kl-form-section', 'kl-form-section--modal', 'has-actions' => isset($actions)])->merge(['id' => $id]) }}>
        <legend class="kl-form-section-legend-up">{!! \Celke\Kole\Icons::svg($icon) !!}{{ $legend }}</legend>
        @isset($actions)
            <div class="kl-form-section-actions kl-form-section-actions--border">{{ $actions }}</div>
        @endisset
        <div class="{{ $grid }}">{{ $slot }}</div>
    </fieldset>
@else
    <section {{ $attributes->class(['kl-form-section', 'kl-form-section--page'])->merge(['id' => $id]) }} aria-labelledby="{{ $id }}-t">
        <div class="kl-form-section-legend">
            {!! \Celke\Kole\Icons::svg($icon) !!}
            <span class="kl-form-section-legend-text" id="{{ $id }}-t">{{ $legend }}</span>
            @isset($actions)
                <span class="kl-form-section-actions">{{ $actions }}</span>
            @endisset
        </div>
        <div class="{{ $grid }}">{{ $slot }}</div>
    </section>
@endif
