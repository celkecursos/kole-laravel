{{--
    Listing filter bar (kole-react's FilterBar): fields + Search + Clear + chips of the applied
    filters. It's a GET form: Search reloads the page with the filters in the query string.

    <x-kole::filter-bar :clear-href="route('orders.index')" :applied="array_filter([
        request('customer') ? ['field' => 'Cliente', 'label' => request('customer'), 'removeHref' => request()->fullUrlWithoutQuery('customer')] : null,
    ])">
        <x-kole::text-field name="customer" variant="inline" label="Cliente" :value="request('customer')" />
        <x-kole::select-field name="status" variant="inline" label="Situação" :options="$statuses" :value="request('status')" />
    </x-kole::filter-bar>

    The slot: the filter fields (preferably `variant="inline"`). Changing a field without
    searching shows the amber dot and the notice. `action` (default: the current page),
    `clearHref` (the Clear button; without it, no button), `appearance`: bar · section.
--}}
@props([
    'action' => null,
    'applied' => [],
    'clearHref' => null,
    'appearance' => 'bar',
])
@php
    $applied = array_values(array_map(fn ($a) => \Celke\Kole\Legacy::keys($a), (array) $applied));
@endphp
<div {{ $attributes->class(['kl-filters']) }} data-kl-filter-bar>
    <form method="GET" action="{{ $action ?? request()->url() }}" novalidate>
        <fieldset @class(['kl-filter-field', 'kl-filter-field--section' => $appearance === 'section'])>
            @if ($appearance === 'section')
                <legend class="kl-filter-field-legend">{!! \Celke\Kole\Icons::svg('funnel') !!}{{ __('kole::blade.filterBar.legend') }}</legend>
            @endif
            <div @class(['kl-filter-bar', 'kl-filter-bar--section' => $appearance === 'section'])>
                <div class="kl-filter-bar-fields">{{ $slot }}</div>
                <div class="kl-filter-bar-actions">
                    <span class="kl-filter-bar-search">
                        <x-kole::button type="submit" :label="__('kole::messages.filterBar.search')" icon="search" :aria-label="__('kole::messages.filterBar.search')"
                                        data-kl-filter-search data-changed-label="{{ __('kole::messages.filterBar.searchChanged') }}" />
                        <span class="kl-filter-bar-dot" aria-hidden="true" hidden data-kl-filter-dot></span>
                    </span>
                    @if ($clearHref)
                        <x-kole::button icon="funnel-x" severity="secondary" :href="$clearHref" :aria-label="__('kole::messages.filterBar.clear')" :tooltip="__('kole::messages.filterBar.clear')" />
                    @endif
                </div>
            </div>
        </fieldset>
    </form>
    <div class="kl-filter-bar-warnings" hidden data-kl-filter-changed>
        <x-kole::alert severity="warning" :message="__('kole::messages.filterBar.changed')" />
    </div>
    @if ($applied)
        <div class="kl-filter-bar-chips" role="list" aria-label="{{ __('kole::messages.filterBar.applied') }}">
            @foreach ($applied as $f)
                <span role="listitem"><x-kole::chip :field="$f['field'] ?? null" :label="$f['label'] ?? ''" :remove-href="$f['removeHref'] ?? null" /></span>
            @endforeach
        </div>
    @endif
</div>
