{{--
    Switches the language of the components' texts (and of the app, through the SetLanguage
    middleware). Each language shows with its name in that language and the flag; the current one is
    marked. <x-kole::app-shell :languages="['pt-BR', 'en', 'es']"> already shows it in the topbar.

    <x-kole::language-picker :languages="['pt-BR', 'en', 'es']" appearance="button" />

    `appearance`: icon (just the flag, round button) · button (flag and name: login screen).
    Each option is a link with ?kl-language=<code>; the middleware keeps the choice in the session.
--}}
@props(['languages' => ['pt-BR', 'en', 'es'], 'appearance' => 'icon'])
@php
    $languages = array_values(array_filter(array_map([\Celke\Kole\Language::class, 'normalize'], (array) $languages)));
    $current = \Celke\Kole\Language::current();
    $label = __('kole::messages.language.current', ['name' => \Celke\Kole\Language::name($current)]);
    $icon = $appearance === 'icon';
@endphp
@if (count($languages) > 1)
    <div {{ $attributes->class(['kl-tb-menu-wrap', 'kl-language', "kl-language--{$appearance}"]) }} data-kl-menu>
        <button type="button" @class(['kl-language-trigger', 'kl-tb-icon' => $icon]) data-kl-menu-button aria-expanded="false"
                aria-label="{{ $label }}" @if ($icon) data-kl-tooltip="{{ $label }}" @endif lang="{{ $current }}">
            @include('kole::partials.flag', ['language' => $current])
            @unless ($icon)
                <span class="kl-language-name">{{ \Celke\Kole\Language::name($current) }}</span>
                {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-language-arrow') !!}
            @endunless
        </button>
        <div class="kl-tb-menu" role="group" aria-label="{{ __('kole::messages.language.picker') }}" data-kl-menu-panel hidden>
            <div class="kl-tb-menu-title">{{ __('kole::messages.language.picker') }}</div>
            @foreach ($languages as $language)
                <a href="{{ \Celke\Kole\Language::url($language) }}" @class(['kl-tb-menu-item', 'kl-active' => $language === $current])
                   data-kl-language="{{ $language }}" lang="{{ $language }}" @if ($language === $current) aria-current="true" @endif>
                    @include('kole::partials.flag', ['language' => $language])
                    <span>{{ \Celke\Kole\Language::name($language) }}</span>
                    @if ($language === $current){!! \Celke\Kole\Icons::svg('check', 'kl-tb-menu-check') !!}@endif
                </a>
            @endforeach
        </div>
    </div>
@endif
