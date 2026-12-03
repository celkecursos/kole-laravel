{{--
    Listing as a card grid, sibling of <x-kole::table>. Each card in the slot becomes a cell:

    <x-kole::card-list label="Produtos" :paginator="$products" min-width="18rem">
        @foreach ($products as $p)
            <x-kole::card :title="$p->name">…</x-kole::card>
        @endforeach
    </x-kole::card-list>

    With no records (empty paginator or `:empty="true"`), shows the EmptyState (`empty-title`,
    `empty-description`, `empty-icon`, slot `emptyActions`). `error` (true or a message) shows the
    error state, with `reload-href` for "Tentar de novo" (or `reloadable`: the button fires `kl-reload`
    on the list, for the app to handle). `loading`: skeletons (`card-height`, 8.5rem). `refreshing`:
    the cards stay, faded, while new data comes.
--}}
@props([
    'label' => null,
    'paginator' => null,
    'minWidth' => '16rem',
    'cardHeight' => '8.5rem',
    'loading' => false,
    'loadingCount' => 6,
    'error' => null,
    'reloadHref' => null,
    'reloadable' => false,
    'refreshing' => false,
    'empty' => null,
    'emptyTitle' => __('kole::messages.states.emptyTitle'),
    'emptyDescription' => null,
    'emptyIcon' => 'inbox',
    'perPage' => null,
])
@php
    $isEmpty = $empty ?? ($paginator ? $paginator->count() === 0 : $slot->isEmpty());
    $vars = \Celke\Kole\Css::attr(['--kl-cards-min' => $minWidth]);
@endphp
<div {{ $attributes->class(['kl-card-list-list']) }}>
    @if ($loading)
        <div class="kl-card-list" {!! $vars !!} role="status" aria-busy="true" aria-label="{{ __('kole::messages.states.loadingRecords') }}">
            @for ($i = 0; $i < min((int) $loadingCount, 12); $i++)
                <x-kole::skeleton :height="$cardHeight" />
            @endfor
        </div>
    @elseif ($error)
        <x-kole::empty-state icon="triangle-alert" title="{{ __('kole::messages.states.errorTitle') }}" :description="is_string($error) ? $error : __('kole::messages.states.errorDescription')">
            @if ($reloadHref || $reloadable)
                <x-kole::button label="{{ __('kole::messages.common.tryAgain') }}" icon="refresh-cw" severity="secondary" :href="$reloadHref" :data-kl-card-list-reload="! $reloadHref" />
            @endif
        </x-kole::empty-state>
    @elseif ($isEmpty)
        <x-kole::empty-state :icon="$emptyIcon" :title="$emptyTitle" :description="$emptyDescription">{{ $emptyActions ?? '' }}</x-kole::empty-state>
    @else
        <div @class(['kl-card-list', 'kl-card-list--cells', 'is-refreshing' => $refreshing]) {!! $vars !!} @if ($label) role="group" aria-label="{{ $label }}" @endif @if ($refreshing) aria-busy="true" @endif>{{ $slot }}</div>
    @endif
    @if ($paginator && ! $loading && ! $error && ! $isEmpty)
        <x-kole::pagination :paginator="$paginator" :per-page="$perPage" />
    @endif
</div>
