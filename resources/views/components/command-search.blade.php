{{--
    Command search (kole-react's CommandSearch): the same search as the app-shell's topbar,
    on its own. Filters `items` in the browser; with `action`, Enter with no item chosen runs
    the app's search (GET ?{name}=term).

    <x-kole::command-search :items="[
        ['label' => 'Clientes', 'route' => route('customers.index'), 'icon' => 'users', 'breadcrumb' => 'Cadastros'],
        ['label' => 'Novo pedido', 'route' => route('orders.create'), 'icon' => 'plus'],
    ]" :action="route('search')" />

    `shortcut`: Ctrl+K / ⌘K focuses it (default: yes; only the first one on the page).
--}}
@props([
    'items' => [],
    'placeholder' => null,
    'action' => null,
    'name' => 'q',
    'shortcut' => true,
])
@php
    $placeholder ??= __('kole::messages.search.placeholder');
    $tag = $action ? 'form' : 'div';
    $items = array_map(fn ($i) => \Celke\Kole\Legacy::keys($i), $items instanceof \Illuminate\Support\Collection ? $items->all() : (array) $items);
@endphp
<{{ $tag }} {{ $attributes->class(['kl-search']) }} data-kl-search @if ($shortcut) data-kl-shortcut @endif
    @if ($action) method="GET" action="{{ \Celke\Kole\Url::link($action) }}" @endif>
    <div class="kl-cmd-palette" role="search">
        {!! \Celke\Kole\Icons::svg('search', 'kl-cmd-palette-icon') !!}
        <input type="search" class="kl-cmd-palette-input" role="combobox" autocomplete="off" aria-expanded="false" aria-autocomplete="list"
               aria-label="{{ $placeholder }}" placeholder="{{ $placeholder }}"
               @if ($action) name="{{ $name }}" value="{{ request()->query($name) }}" @endif>
        @if ($shortcut)
            <kbd class="kl-cmd-palette-kbd" aria-hidden="true">Ctrl K</kbd>
        @endif
    </div>
    <span class="kl-sr" role="status" aria-live="polite" data-kl-search-status></span>
    <div class="kl-cmd-palette-panel" hidden>
        <div class="kl-cmd-palette-menu" data-kl-search-results></div>
    </div>
    <template data-kl-search-empty>
        <p class="kl-cmd-palette-hint">{{ __('kole::blade.search.hintBefore') }}<kbd class="kl-cmd-palette-kbd">Esc</kbd>{{ __('kole::blade.search.hintAfter') }}</p>
    </template>
    <template data-kl-search-items>
        @foreach ($items as $item)
            <a class="kl-cmd-palette-item" href="{{ \Celke\Kole\Url::link($item['route'] ?? '#') }}" data-kl-text="{{ ($item['label'] ?? '').' '.($item['breadcrumb'] ?? '') }}">
                {!! \Celke\Kole\Icons::svg($item['icon'] ?? 'chevron-right') !!}
                <span>{{ $item['label'] ?? '' }}</span>
                @if (! empty($item['breadcrumb']))
                    <span class="kl-cmd-palette-breadcrumb">{{ $item['breadcrumb'] }}</span>
                @endif
            </a>
        @endforeach
    </template>
</{{ $tag }}>
