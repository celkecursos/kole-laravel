{{--
    Topbar search: filters the menu (in the browser) and, with `searchAction`, runs
    the global search (GET ?{name}=term) on Enter with no item chosen.
--}}
@php $tag = $action ? 'form' : 'div'; @endphp
<{{ $tag }} class="kl-search kl-desktop-only" data-kl-search data-kl-shortcut
    @if ($action) method="GET" action="{{ \Celke\Kole\Url::link($action) }}" @endif>
    <div class="kl-cmd-palette" role="search">
        {!! \Celke\Kole\Icons::svg('search', 'kl-cmd-palette-icon') !!}
        <input type="search" class="kl-cmd-palette-input" role="combobox" autocomplete="off" aria-expanded="false" aria-autocomplete="list"
               aria-label="{{ $placeholder }}" placeholder="{{ $placeholder }}"
               @if ($action) name="{{ $name }}" value="{{ request()->query($name) }}" @endif>
        <kbd class="kl-cmd-palette-kbd" aria-hidden="true">Ctrl K</kbd>
    </div>
    <span class="kl-sr" role="status" aria-live="polite" data-kl-search-status></span>
    <div class="kl-cmd-palette-panel" hidden>
        <div class="kl-cmd-palette-menu" data-kl-search-results></div>
    </div>
    <template data-kl-search-empty>
        <p class="kl-cmd-palette-hint">{{ __('kole::blade.search.hintBefore') }}<kbd class="kl-cmd-palette-kbd">Esc</kbd>{{ __('kole::blade.search.hintAfter') }}</p>
    </template>
    <template data-kl-search-items>
        @foreach ($menu->leaves() as $leaf)
            <a class="kl-cmd-palette-item" href="{{ $leaf['route'] }}" data-kl-text="{{ $leaf['label'].' '.$leaf['breadcrumb'] }}">
                {!! \Celke\Kole\Icons::svg($leaf['icon'] ?? 'chevron-right') !!}
                <span>{{ $leaf['label'] }}</span>
                @if ($leaf['breadcrumb'] !== '')
                    <span class="kl-cmd-palette-breadcrumb">{{ $leaf['breadcrumb'] }}</span>
                @endif
            </a>
        @endforeach
    </template>
</{{ $tag }}>
