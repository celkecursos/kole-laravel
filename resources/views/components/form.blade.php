{{--
    Record form on a page (same as kole-react's Form): header, sections,
    optional side menu and footer with Cancel/Save. Already includes
    @csrf and @method.

    <x-kole::form title="Editar usuário" icon="user" :action="route('users.update', $user)" method="put"
                  :back="route('users.index')" brand="#{{ $user->id }}" breadcrumb>
        <x-kole::form-section legend="Dados" icon="user">
            <x-kole::text-field name="name" label="Nome" :value="$user->name" required class="kl-col-2" />
        </x-kole::form-section>
    </x-kole::form>

    `readOnly`: disabled fields and no Save. `files`: sends uploads
    (multipart). Slot `actions`: extra buttons before Cancel/Save.
    `menu`: [['id', 'label', 'icon', 'href', 'pendingCount', 'disabled']] + `activeMenu`.

    `plain`: the same frame (header, side menu, sections) without the <form>, CSRF and the
    Cancel/Save footer — for a view screen, or a page of the menu that holds several forms of its
    own (or rows with a remove button, which can't sit inside another form). Slot `headerActions`:
    buttons on the right of the header (e.g. Edit and Remove on a view screen).
--}}
@props([
    'title' => '',
    'icon' => null,
    'brand' => null,
    'breadcrumb' => false,
    'action' => null,
    'method' => 'post',
    'back' => null,
    'readOnly' => false,
    'files' => false,
    'saveLabel' => __('kole::messages.common.save'),
    'defaultActions' => true,
    'actionsPosition' => 'section',
    'menu' => [],
    'menuTitle' => __('kole::messages.form.forms'),
    'activeMenu' => null,
    'pendingCount' => null,
    'id' => null,
    'bag' => 'default',
    'plain' => false,
])
@php
    $formId = $id ?? 'kl-form-'.\Illuminate\Support\Str::random(6);
    $method = strtoupper((string) $method);
    $formMethod = $method === 'GET' ? 'GET' : 'POST';
    $back = $back ? \Celke\Kole\Url::link($back) : null;
    $errorList = session('errors');
    $pendingCount ??= $errorList instanceof \Illuminate\Support\ViewErrorBag && $errorList->getBag($bag)->any() ? $errorList->getBag($bag)->count() : null;
    $hasExtraActions = isset($actions) && $actions->isNotEmpty();
    $hasActions = ! $plain && ($defaultActions || $hasExtraActions);
    $hasHeaderActions = isset($headerActions) && $headerActions->isNotEmpty();
    $menu = \Celke\Kole\Legacy::keys($menu);
    $withMenu = ! empty($menu);
@endphp
@php
    $footerData = ['pendingCount' => $pendingCount, 'actions' => $actions ?? null, 'defaultActions' => $defaultActions, 'back' => $back, 'readOnly' => $readOnly, 'saveLabel' => $saveLabel, 'formId' => $formId];
@endphp
<div {{ $attributes->class(['kl-form-page']) }}>
    {{-- same card as the PageHeader (listing pages), like kole-react 1.0: every page opens with the same header --}}
    <div class="kl-form-head">
        <header class="kl-header">
            <div class="kl-header-top">
                @if ($back)
                    <a class="kl-back" href="{{ $back }}" aria-label="{{ __('kole::messages.common.back') }}" title="{{ __('kole::messages.common.back') }}">{!! \Celke\Kole\Icons::svg('arrow-left') !!}</a>
                @endif
                @if ($icon)
                    <span class="kl-header-tile">{!! \Celke\Kole\Icons::svg($icon) !!}</span>
                @endif
                <div class="kl-header-titles">
                    <div class="kl-form-titles">
                        <h1 class="kl-header-title">{{ $title }}</h1>
                        @if ($brand)
                            <span class="kl-form-ident">{{ $brand }}</span>
                        @endif
                    </div>
                    @if ($breadcrumb)
                        <x-kole::breadcrumb class="kl-header-breadcrumb" :extras="is_array($breadcrumb) ? $breadcrumb : []" />
                    @endif
                </div>
                @if ($hasHeaderActions)
                    <div class="kl-header-actions">{{ $headerActions }}</div>
                @endif
            </div>
        </header>
    </div>

    <div @class(['kl-form-body', 'no-menu' => ! $withMenu])>
        @if ($withMenu)
            <aside class="kl-form-menu">
                <div class="kl-form-menu-head"><h3 class="kl-form-menu-title">{{ $menuTitle }}</h3></div>
                <nav class="kl-form-menu-nav" aria-label="{{ $menuTitle }}">
                    @foreach ($menu as $item)
                        @php $on = ($item['id'] ?? null) === $activeMenu; @endphp
                        @if (! empty($item['href']) && empty($item['disabled']))
                            <a @class(['kl-form-menu-item', 'is-on' => $on]) href="{{ \Celke\Kole\Url::link($item['href']) }}" @if ($on) aria-current="page" @endif>
                        @else
                            <button type="button" @class(['kl-form-menu-item', 'is-on' => $on]) @disabled(! empty($item['disabled'])) @if ($on) aria-current="page" @endif>
                        @endif
                            {!! \Celke\Kole\Icons::svg($item['icon'] ?? null) !!}
                            <span class="kl-form-menu-label">{{ $item['label'] ?? '' }}</span>
                            @if (! empty($item['pendingCount']))
                                <span class="kl-form-pending-chip">{{ (int) $item['pendingCount'] }}</span>
                            @endif
                        @if (! empty($item['href']) && empty($item['disabled']))
                            </a>
                        @else
                            </button>
                        @endif
                    @endforeach
                </nav>
            </aside>
        @endif
        <div class="kl-form-col">
            @if ($plain)
                <div id="{{ $formId }}" class="kl-form-sections">{{ $slot }}</div>
            @else
            <form id="{{ $formId }}" class="kl-form-sections" method="{{ $formMethod }}" @if ($action) action="{{ \Celke\Kole\Url::link($action) }}" @endif
                  @if ($files) enctype="multipart/form-data" @endif novalidate>
                @if ($formMethod === 'POST')
                    @csrf
                @endif
                @if (! in_array($method, ['GET', 'POST'], true))
                    @method($method)
                @endif
                @if ($readOnly)
                    <fieldset class="kl-form-read" disabled>{{ $slot }}</fieldset>
                @else
                    {{ $slot }}
                @endif
            </form>
            @endif
            @if ($hasActions && $actionsPosition !== 'fixed')
                <div class="kl-form-section kl-form-actions">@include('kole::partials.form-footer', $footerData)</div>
            @endif
        </div>
    </div>

    @if ($hasActions && $actionsPosition === 'fixed')
        <footer class="kl-form-foot"><div class="kl-form-foot-col">@include('kole::partials.form-footer', $footerData)</div></footer>
    @endif
</div>
