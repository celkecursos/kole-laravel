{{--
    Records table with Laravel pagination built in and an empty state.

    <x-kole::table label="Usuários" :paginator="$users">
        <x-slot:header>
            <x-kole::table-sort column="name">Nome</x-kole::table-sort>
            <th>E-mail</th>
            <th class="kl-table-col-actions"><span class="kl-sr">Ações</span></th>
        </x-slot:header>
        @foreach ($users as $user)
            <tr>
                <td class="is-featured">{{ $user->name }}</td>
                <td>{{ $user->email }}</td>
                <td class="kl-table-col-actions"><div class="kl-table-actions">…</div></td>
            </tr>
        @endforeach
    </x-kole::table>

    With no records (empty paginator or `:empty="true"`), shows the EmptyState. `error` (true or a
    message) shows the error state, with `reload-href` for "Tentar de novo" (or `reloadable`: the
    button fires `kl-reload` on the table). Selection: <x-kole::table-select-all /> + <x-kole::table-select>.
    Clickable row: <tr data-kl-row="{{ $id }}"> fires `kl-row-click` (the value in event.detail), or
    <tr data-kl-row data-href="…"> opens the address.
    Cells: `is-center`, `is-right`, `is-featured`, `is-uppercase`.
--}}
@props([
    'label' => __('kole::blade.table.records'),
    'paginator' => null,
    'empty' => null,
    'emptyTitle' => __('kole::messages.states.emptyTitle'),
    'emptyDescription' => null,
    'emptyIcon' => 'inbox',
    'appearance' => 'striped',
    'perPage' => null,
    // first load: skeleton rows in place of the table (`loading-rows`, default 5)
    'loading' => false,
    'loadingRows' => 5,
    // reload (paging, sorting): keeps the rows, faded, with aria-busy
    'refreshing' => false,
    'error' => null,
    'reloadHref' => null,
    'reloadable' => false,
])
@php
    $noRecords = $empty ?? ($paginator instanceof \Illuminate\Contracts\Pagination\Paginator && $paginator->isEmpty());
@endphp
<div {{ $attributes->class(['kl-table-card']) }}>
    @if ($loading)
        <div class="kl-table-loading" role="status" aria-busy="true" aria-label="{{ __('kole::messages.states.loadingRecords') }}">
            <div class="kl-table-loading-head"></div>
            @for ($i = 0; $i < min((int) $loadingRows, 8); $i++)
                <div class="kl-table-loading-row"><x-kole::skeleton :width="['70%', '55%', '82%', '64%', '48%'][$i % 5]" height="0.6875rem" /></div>
            @endfor
        </div>
    @elseif ($error)
        <div class="kl-table-empty">
            <x-kole::empty-state icon="triangle-alert" :title="__('kole::messages.states.errorTitle')" :description="is_string($error) ? $error : __('kole::messages.states.errorDescription')">
                @if ($reloadHref || $reloadable)
                    <x-kole::button label="{{ __('kole::messages.common.tryAgain') }}" icon="refresh-cw" severity="secondary" :href="$reloadHref" :data-kl-table-reload="! $reloadHref" />
                @endif
            </x-kole::empty-state>
        </div>
    @elseif ($noRecords)
        <div class="kl-table-empty">
            <x-kole::empty-state :icon="$emptyIcon" :title="$emptyTitle" :description="$emptyDescription">{{ $emptyActions ?? '' }}</x-kole::empty-state>
        </div>
    @else
        <div @class(['kl-table-scroll', 'is-refreshing' => $refreshing]) tabindex="0" role="region" aria-label="{{ $label }}" @if ($refreshing) aria-busy="true" @endif>
            <table @class(['kl-table', 'kl-table--grid' => $appearance === 'grid'])>
                @isset($header)
                    <thead><tr>{{ $header }}</tr></thead>
                @endisset
                <tbody>{{ $slot }}</tbody>
            </table>
        </div>
        @if ($paginator instanceof \Illuminate\Contracts\Pagination\Paginator)
            <x-kole::pagination :paginator="$paginator" :per-page="$perPage" embedded />
        @endif
    @endif
</div>
