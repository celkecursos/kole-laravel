{{--
    Frame of a public website (kole-react's SiteShell): top bar with brand, menu, theme and
    actions, a side drawer on phones and the content. Use inside <x-kole::page>.

    <x-kole::site-shell :brand="['name' => 'Celke', 'subtitle' => 'Cursos', 'href' => '/']" :nav="[['label' => 'Início', 'route' => '/'], ['label' => 'Blog', 'route' => '/blog']]">
        …
        <x-slot:footer><x-kole::site-footer name="Celke" /></x-slot:footer>
    </x-kole::site-shell>

    `currentRoute`: the active menu item (default: the current URL path; the longest match wins).
    `toggleTheme` (default: yes). Slots: `actions` (top right; also in the drawer), `warning`
    (strip above the top, with `sidebarNotice` beside it), `footer`.
--}}
@props(['brand' => [], 'nav' => [], 'currentRoute' => null, 'toggleTheme' => true])
@php
    $brand = (array) $brand + ['name' => config('kole.name', 'App'), 'href' => '/', 'logo' => null, 'subtitle' => null];
    $current = $currentRoute ?? '/'.ltrim(request()->path(), '/');
    $active = null;
    foreach ($nav as $item) {
        $r = $item['route'];
        $matches = $current === $r || ($r !== ($brand['href'] ?? '/') && str_starts_with($current, rtrim($r, '/').'/'));
        if ($matches && ($active === null || strlen($r) > strlen($active))) {
            $active = $r;
        }
    }
    $drawer = 'kl-site-drawer-'.\Illuminate\Support\Str::random(6);
@endphp
<div {{ $attributes->class(['kl-site']) }}>
    <a class="kl-site-skip" href="#kl-site-content">{{ __('kole::messages.appShell.skipContent') }}</a>
    @isset($warning)
        <div class="kl-site-warning">
            <div class="kl-site-warning-in">
                <div class="kl-site-warning-text">{{ $warning }}</div>
                @isset($sidebarNotice)
                    <div class="kl-site-warning-side">{{ $sidebarNotice }}</div>
                @endisset
            </div>
        </div>
    @endisset
    <header class="kl-site-top">
        <div class="kl-site-top-in">
            <a class="kl-site-brand" href="{{ \Celke\Kole\Url::link($brand['href'] ?? '/') }}" aria-label="{{ __('kole::messages.site.homePage', ['name' => $brand['name']]) }}">
                @if ($brand['logo'])
                    <img class="kl-site-logo" src="{{ \Celke\Kole\Url::image($brand['logo']) }}" alt="">
                @else
                    <span class="kl-site-logo kl-site-logo--letter" aria-hidden="true">{{ mb_substr($brand['name'], 0, 1) }}</span>
                @endif
                <span class="kl-site-brand-text">
                    <span class="kl-site-brand-name">{{ $brand['name'] }}<span class="kl-site-brand-dot">.</span></span>
                    @if ($brand['subtitle'])
                        <span class="kl-site-brand-sub">{{ $brand['subtitle'] }}</span>
                    @endif
                </span>
            </a>
            <nav class="kl-site-nav" aria-label="{{ __('kole::messages.common.mainMenu') }}">
                <ul>
                    @foreach ($nav as $item)
                        <li><a @class(['kl-site-nav-item', 'is-active' => $item['route'] === $active]) href="{{ \Celke\Kole\Url::link($item['route']) }}" @if ($item['route'] === $active) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
            <div class="kl-site-actions">
                @if ($toggleTheme)
                    <button type="button" class="kl-site-theme" data-kl-theme-toggle aria-label="{{ __('kole::messages.common.useDarkTheme') }}" title="{{ __('kole::messages.common.darkTheme') }}">
                        {!! \Celke\Kole\Icons::svg('moon', 'kl-icon-theme-light') !!}{!! \Celke\Kole\Icons::svg('sun', 'kl-icon-theme-dark') !!}
                    </button>
                @endif
                @isset($actions)
                    <div class="kl-site-actions-extra">{{ $actions }}</div>
                @endisset
                <button type="button" class="kl-site-menu" aria-label="{{ __('kole::messages.site.openMenu') }}" aria-expanded="false" data-kl-open="{{ $drawer }}">{!! \Celke\Kole\Icons::svg('menu') !!}</button>
            </div>
        </div>
    </header>
    <x-kole::dialog :id="$drawer" :title="$brand['name']" appearance="side" size="small">
        <nav aria-label="{{ __('kole::messages.common.mainMenu') }}">
            <ul class="kl-site-drawer">
                @foreach ($nav as $item)
                    <li><a @class(['kl-site-drawer-item', 'is-active' => $item['route'] === $active]) href="{{ \Celke\Kole\Url::link($item['route']) }}" @if ($item['route'] === $active) aria-current="page" @endif>{{ $item['label'] }}</a></li>
                @endforeach
            </ul>
        </nav>
        @isset($actions)
            <div class="kl-site-drawer-actions">{{ $actions }}</div>
        @endisset
    </x-kole::dialog>
    <main class="kl-site-main" id="kl-site-content" tabindex="-1">{{ $slot }}</main>
    {{ $footer ?? '' }}
</div>
