{{--
    Frame of the logged-in app (same as kole-react's AppShell): collapsible
    sidebar with submenu, topbar with menu search, density, theme,
    notifications and profile. Below 64rem the sidebar becomes an overlay;
    below 48rem, a drawer with a hamburger.

    With no props, it uses what was registered with Kole::menu(), Kole::user() and
    Kole::userMenu(), and the brand from config('kole.brand').

    Slots: the page content, `footer`, `sidebarFooter`, `topbarExtras`, `context` (system context
    selector on the left of the bar, e.g. <x-kole::context-switcher>).
--}}
@props([
    'brand' => null,
    'nav' => null,
    'currentRoute' => null,
    'user' => null,
    'userMenu' => null,
    'notifications' => null,
    'devMenu' => [],
    'environment' => null,
    'version' => null,
    'search' => true,
    'searchPlaceholder' => __('kole::messages.appShell.searchPlaceholder'),
    // global search URL (GET ?q=). Without it, the search only filters the menu.
    'searchAction' => null,
    'searchName' => 'q',
    // theme and density controls in the topbar
    'preferences' => true,
    // language picker in the topbar (e.g. ['pt-BR', 'en', 'es']); default: config('kole.languages')
    'languages' => null,
])
@php
    $kole = app(\Celke\Kole\KoleManager::class);
    $brand = $kole->brand(is_array($brand) ? $brand : null);
    $menu = $nav instanceof \Celke\Kole\Navigation\Menu ? $nav : $kole->resolvedMenu($currentRoute, $nav);
    // props in the 0.x format (rotulo, icone…) are read too
    $user = $user === false ? null : (\Celke\Kole\Legacy::keys($user) ?? $kole->currentUser());
    $userMenu = \Celke\Kole\Legacy::keys($userMenu) ?? $kole->userMenuItems();
    $notifications = \Celke\Kole\Legacy::keys($notifications) ?? $kole->notificationList();
    $devMenu = \Celke\Kole\Legacy::keys($devMenu);
    $environment = \Celke\Kole\Legacy::keys($environment ?? config('kole.environment'));
    $version = \Celke\Kole\Version::resolve($version);
    $unread = $notifications ? count(array_filter($notifications, fn ($n) => ! empty($n['unread']))) : 0;
    $hasDev = ! empty($devMenu);
    $contentId = 'kl-content';
    $densities = [
        'compact' => [__('kole::messages.appShell.compact'), 'minus'],
        'comfortable' => [__('kole::messages.appShell.comfortable'), 'equal'],
        'spacious' => [__('kole::messages.appShell.spacious'), 'menu'],
    ];
    $photo = $user ? \Celke\Kole\Url::image($user['photo'] ?? null) : null;
    $environmentSeverity = in_array($environment['severity'] ?? 'warning', ['warning', 'danger', 'info', 'neutral'], true) ? ($environment['severity'] ?? 'warning') : 'warning';
@endphp
<div class="kl-shell">
    <div class="kl-layout kl-sidebar-expanded" data-kl-app-shell>
        {{ \Celke\Kole\Scripts::appShell() }}
        <a class="kl-skip-link" href="#{{ $contentId }}" data-kl-skip>{{ __('kole::messages.appShell.skipContent') }}</a>
        <div class="kl-sidebar-backdrop" aria-hidden="true"></div>

        {{-- ===== SIDEBAR ===== --}}
        <aside class="kl-sidebar">
            @if (! empty($environment['label']))
                <div class="kl-env" data-sev="{{ $environmentSeverity }}" title="{{ $environment['label'] }}">
                    <span class="kl-sr">Ambiente:</span>
                    <span class="kl-env-full">{{ $environment['label'] }}</span>
                    <span class="kl-env-abbr" aria-hidden="true">{{ $environment['abbr'] ?? mb_substr($environment['label'], 0, 3) }}</span>
                </div>
            @endif
            <div class="kl-sidebar-head">
                <a class="kl-brand-logo" href="{{ $brand['href'] }}" aria-label="{{ $brand['name'] }}">
                    @if ($brand['logo'])
                        <img class="kl-brand-img" src="{{ $brand['logo'] }}" alt="">
                    @else
                        {!! \Celke\Kole\Icons::svg('shield') !!}
                    @endif
                </a>
                <span class="kl-brand-name">
                    <b>{{ $brand['name'] }}</b>
                    @if ($brand['subtitle'])
                        <span>{{ $brand['subtitle'] }}</span>
                    @endif
                </span>
                <button type="button" class="kl-ham" data-kl-sidebar-toggle aria-label="{{ __('kole::messages.appShell.collapseMenu') }}" aria-expanded="true" data-kl-tooltip="{{ __('kole::messages.appShell.collapseMenu') }}">
                    {!! \Celke\Kole\Icons::svg('chevrons-left') !!}
                </button>
            </div>

            <div class="kl-sidebar-divline"></div>

            <nav class="kl-sidebar-nav" aria-label="{{ __('kole::messages.common.mainMenu') }}">
                @foreach ($menu->sections() as $si => $section)
                    @if ($section['label'])
                        <div class="kl-sidebar-group">
                            <span>{{ $section['label'] }}</span>
                            <span class="kl-sidebar-group-ln"></span>
                        </div>
                    @endif
                    <div class="kl-sidebar-items">
                        @foreach ($section['items'] as $ii => $item)
                            @if (! $item['children'])
                                @include('kole::partials.nav-link', ['item' => $item, 'level' => 'it'])
                            @else
                                <div @class(['kl-nav-group', 'kl-group-open' => $item['hasActive'], 'kl-has-active' => $item['hasActive']])>
                                    <button type="button" @class(['kl-nav-item', 'kl-nav-parent', 'kl-is-disabled' => $item['disabled']])
                                            @disabled($item['disabled'])
                                            data-kl-group="kl-g-{{ $si }}-{{ $ii }}"
                                            data-kl-label="{{ $item['label'] }}" data-kl-tooltip-position="right" data-kl-tooltip-delay="150"
                                            aria-expanded="{{ $item['hasActive'] ? 'true' : 'false' }}">
                                        <span class="kl-nav-tile">{!! \Celke\Kole\Icons::svg($item['icon'] ?? 'folder') !!}</span>
                                        <span class="kl-nav-text">{{ $item['label'] }}</span>
                                        {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-nav-ch kl-nav-ch--rotate kl-nav-ch--below') !!}
                                        {!! \Celke\Kole\Icons::svg('chevron-right', 'kl-nav-ch kl-nav-ch--side') !!}
                                    </button>
                                    <div class="kl-nav-children" role="group" aria-label="{{ $item['label'] }}">
                                        @include('kole::partials.nav-children', ['items' => $item['children']])
                                    </div>
                                </div>
                            @endif
                        @endforeach
                    </div>
                @endforeach
            </nav>

            @if (isset($sidebarFooter) || $version)
                <div class="kl-sidebar-foot">
                    <div class="kl-sidebar-divline"></div>
                    @isset($sidebarFooter)
                        <div class="kl-sidebar-footer">{{ $sidebarFooter }}</div>
                    @endisset
                    @if ($version)
                        <span class="kl-version"><span class="kl-sr">{{ __('kole::messages.appShell.versionSr') }}</span>{{ $version }}</span>
                    @endif
                </div>
            @endif
        </aside>

        {{-- ===== SUBMENU PANELS (collapsed sidebar) ===== --}}
        @foreach ($menu->sections() as $si => $section)
            @foreach ($section['items'] as $ii => $item)
                @if ($item['children'])
                    <div class="kl-sidebar-aside kl-aside--floating" data-kl-aside="kl-g-{{ $si }}-{{ $ii }}" role="region" aria-label="Submenu {{ $item['label'] }}" hidden>
                        <div class="kl-aside-head">
                            <span class="kl-aside-icon">{!! \Celke\Kole\Icons::svg($item['icon'] ?? 'folder') !!}</span>
                            <span class="kl-aside-title">{{ $item['label'] }}</span>
                            <button type="button" class="kl-aside-x" aria-label="{{ __('kole::messages.appShell.closeSubmenu') }}" title="{{ __('kole::messages.common.close') }}" data-kl-aside-close>
                                {!! \Celke\Kole\Icons::svg('x') !!}
                            </button>
                        </div>
                        <div class="kl-aside-body">
                            @include('kole::partials.nav-children', ['items' => $item['children']])
                        </div>
                    </div>
                @endif
            @endforeach
        @endforeach

        {{-- ===== MAIN ===== --}}
        <div class="kl-main">
            <header class="kl-topbar">
                <button type="button" class="kl-tb-icon kl-mobile-only" data-kl-sidebar-toggle aria-label="{{ __('kole::messages.appShell.openMenu') }}" aria-expanded="false">
                    {!! \Celke\Kole\Icons::svg('menu') !!}
                </button>
                <span class="kl-tb-system">
                    <b>{{ $brand['name'] }}</b>
                    @if ($brand['subtitle'])
                        <span>{{ $brand['subtitle'] }}</span>
                    @endif
                </span>

                @isset($context)
                    <div class="kl-tb-context">{{ $context }}</div>
                @endisset

                @if ($search)
                    @include('kole::partials.search', ['menu' => $menu, 'placeholder' => $searchPlaceholder, 'action' => $searchAction, 'name' => $searchName])
                @endif

                <div class="kl-tb-right">
                    @isset($topbarExtras)
                        <span class="kl-desktop-only">{{ $topbarExtras }}</span>
                    @endisset

                    @if ($preferences)
                        <div class="kl-tb-menu-wrap kl-desktop-only" data-kl-menu>
                            <button type="button" class="kl-tb-icon" data-kl-menu-button data-kl-density-trigger aria-expanded="false" aria-label="{{ __('kole::messages.appShell.currentDensity', ['name' => __('kole::messages.appShell.comfortable')]) }}" data-kl-tooltip="{{ __('kole::messages.appShell.currentDensity', ['name' => __('kole::messages.appShell.comfortable')]) }}">
                                @foreach ($densities as $value => [$label, $icon])
                                    <span data-kl-density-icon="{{ $value }}" @if ($value !== 'comfortable') hidden @endif>{!! \Celke\Kole\Icons::svg($icon) !!}</span>
                                @endforeach
                            </button>
                            <div class="kl-tb-menu" role="group" aria-label="{{ __('kole::messages.appShell.density') }}" data-kl-menu-panel hidden>
                                <div class="kl-tb-menu-title">{{ __('kole::messages.appShell.density') }}</div>
                                @include('kole::partials.densities', ['densities' => $densities])
                            </div>
                        </div>
                    @endif

                    @if ($hasDev)
                        <div class="kl-tb-menu-wrap kl-desktop-only" data-kl-menu>
                            <button type="button" class="kl-tb-icon" data-kl-menu-button aria-expanded="false" aria-label="{{ __('kole::messages.appShell.development') }}" data-kl-tooltip="{{ __('kole::messages.appShell.development') }}">
                                {!! \Celke\Kole\Icons::svg('code') !!}
                            </button>
                            <div class="kl-tb-menu" role="group" aria-label="{{ __('kole::messages.appShell.development') }}" data-kl-menu-panel hidden>
                                @foreach ($devMenu as $item)
                                    @include('kole::partials.menu-item', ['item' => $item])
                                @endforeach
                            </div>
                        </div>
                    @endif

                    @if ($preferences)
                        <button type="button" class="kl-tb-icon kl-desktop-only" data-kl-theme-toggle aria-label="{{ __('kole::messages.common.darkTheme') }}" data-kl-tooltip="{{ __('kole::messages.common.darkTheme') }}">
                            {!! \Celke\Kole\Icons::svg('moon', 'kl-icon-theme-light') !!}
                            {!! \Celke\Kole\Icons::svg('sun', 'kl-icon-theme-dark') !!}
                        </button>
                    @endif

                    {{-- language: only with `languages` (prop or config); also shows on mobile --}}
                    @php $languages ??= config('kole.languages'); @endphp
                    @if (is_array($languages) && count($languages) > 1)
                        <x-kole::language-picker :languages="$languages" />
                    @endif

                    @if ($notifications !== null)
                        <div class="kl-tb-menu-wrap" data-kl-menu>
                            <button type="button" class="kl-tb-icon kl-tb-bell" data-kl-menu-button aria-expanded="false" data-kl-tooltip="{{ __('kole::messages.appShell.notifications') }}"
                                    aria-label="{{ $unread ? "Notificações: {$unread} não lida(s)" : __('kole::messages.appShell.notifications') }}">
                                {!! \Celke\Kole\Icons::svg('bell') !!}
                                @if ($unread)
                                    <span class="kl-bell-dot" aria-hidden="true"></span>
                                @endif
                            </button>
                            <div class="kl-tb-menu kl-tb-menu-notif" role="group" aria-label="{{ __('kole::messages.appShell.notifications') }}" data-kl-menu-panel hidden>
                                <div class="kl-tb-menu-title">
                                    <span>{{ __('kole::messages.appShell.notifications') }}</span>
                                    @if ($unread)
                                        <span class="kl-notif-count">{{ $unread }} não lida(s)</span>
                                    @endif
                                </div>
                                @forelse ($notifications as $n)
                                    <a @class(['kl-tb-menu-item', 'kl-notif-item', 'kl-unread' => ! empty($n['unread'])]) href="{{ \Celke\Kole\Url::link($n['href'] ?? null) }}">
                                        <span class="kl-notif-icon">{!! \Celke\Kole\Icons::svg($n['icon'] ?? 'bell') !!}</span>
                                        <span class="kl-notif-text">
                                            <span class="kl-notif-title">{{ $n['title'] ?? '' }}</span>
                                            @if (! empty($n['description']))
                                                <span class="kl-notif-desc">{{ $n['description'] }}</span>
                                            @endif
                                            @if (! empty($n['time']))
                                                <span class="kl-notif-time">{{ $n['time'] }}</span>
                                            @endif
                                        </span>
                                        @if (! empty($n['unread']))
                                            <span class="kl-notif-dot" aria-hidden="true"></span>
                                        @endif
                                    </a>
                                @empty
                                    <p class="kl-notif-empty">{!! \Celke\Kole\Icons::svg('circle-check') !!} Tudo em dia — sem notificações.</p>
                                @endforelse
                            </div>
                        </div>
                    @endif

                    @if ($user)
                        @php
                            $avatar = view('kole::partials.topbar-avatar', ['user' => $user, 'photo' => $photo])->render();
                            $header = view('kole::partials.user-header', ['user' => $user, 'avatar' => $avatar])->render();
                        @endphp
                        {{-- wide screen: profile with name and user menu --}}
                        <span class="kl-tb-divider kl-desktop-only"></span>
                        <div class="kl-tb-menu-wrap kl-desktop-only" @if ($userMenu) data-kl-menu @endif>
                            <button type="button" @class(['kl-profile', 'kl-no-menu' => ! $userMenu])
                                    @if ($userMenu) data-kl-menu-button aria-expanded="false" @endif
                                    aria-label="Usuário: {{ $user['name'] ?? '' }}">
                                {!! $avatar !!}
                                <div class="kl-profile-info">
                                    <div class="kl-profile-name" title="{{ $user['name'] ?? '' }}">{{ $user['name'] ?? '' }}</div>
                                    @if (! empty($user['role']))
                                        <div class="kl-profile-role" title="{{ $user['role'] }}">{{ $user['role'] }}</div>
                                    @endif
                                </div>
                                @if ($userMenu)
                                    {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-profile-caret') !!}
                                @endif
                            </button>
                            @if ($userMenu)
                                <div class="kl-tb-menu kl-tb-menu-user" role="group" aria-label="{{ __('kole::messages.appShell.userMenu') }}" data-kl-menu-panel hidden>
                                    {!! $header !!}
                                    @foreach ($userMenu as $item)
                                        @include('kole::partials.menu-item', ['item' => $item])
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- mobile: avatar opens account + preferences --}}
                        <div class="kl-tb-menu-wrap kl-mobile-only" data-kl-menu>
                            <button type="button" class="kl-profile" data-kl-menu-button aria-expanded="false" aria-label="Conta e preferências: {{ $user['name'] ?? '' }}">
                                {!! $avatar !!}
                            </button>
                            <div class="kl-tb-menu kl-tb-menu-compact" role="group" aria-label="{{ __('kole::messages.appShell.accountPreferences') }}" data-kl-menu-panel hidden>
                                {!! $header !!}
                                @if ($searchAction)
                                    <form class="kl-cmd-search" role="search" method="GET" action="{{ \Celke\Kole\Url::link($searchAction) }}">
                                        {!! \Celke\Kole\Icons::svg('search') !!}
                                        <input type="search" name="{{ $searchName }}" class="kl-cmd-search-input" placeholder="{{ $searchPlaceholder }}" aria-label="{{ __('kole::messages.appShell.globalSearch') }}">
                                    </form>
                                @endif
                                @if ($preferences)
                                    <div class="kl-tb-menu-title">{{ __('kole::messages.appShell.appearance') }}</div>
                                    <button type="button" class="kl-tb-menu-item" data-kl-theme-toggle aria-label="{{ __('kole::messages.common.darkTheme') }}">
                                        {!! \Celke\Kole\Icons::svg('moon', 'kl-icon-theme-light') !!}
                                        {!! \Celke\Kole\Icons::svg('sun', 'kl-icon-theme-dark') !!}
                                        <span data-kl-theme-label>{{ __('kole::messages.common.darkTheme') }}</span>
                                    </button>
                                @endif
                                @if ($hasDev)
                                    <div class="kl-tb-menu-title">{{ __('kole::messages.appShell.development') }}</div>
                                    @foreach ($devMenu as $item)
                                        @include('kole::partials.menu-item', ['item' => $item])
                                    @endforeach
                                @endif
                                @if ($preferences)
                                    <div class="kl-tb-menu-title">{{ __('kole::messages.appShell.density') }}</div>
                                    @include('kole::partials.densities', ['densities' => $densities])
                                @endif
                                @if ($userMenu)
                                    <div class="kl-tb-menu-ln" aria-hidden="true"></div>
                                    @foreach ($userMenu as $item)
                                        @include('kole::partials.menu-item', ['item' => $item])
                                    @endforeach
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            </header>

            <main class="kl-content" id="{{ $contentId }}" tabindex="-1">
                <div class="kl-content-inner">
                    {{ $slot }}
                </div>
            </main>
            @isset($footer)
                <footer class="kl-footer">{{ $footer }}</footer>
            @endisset
        </div>
    </div>
</div>
<x-kole::toasts />
<x-kole::confirm />
