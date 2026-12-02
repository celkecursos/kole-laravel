{{--
    Error page (401, 404, 500…) with a prominent code and ways out. Good for resources/views/errors/404.blade.php:

    <x-kole::page title="Página não encontrada" :vite="['resources/css/app.css', 'resources/js/app.js']">
        <x-kole::error-screen code="404" title="Página não encontrada" icon="map" brand>
            O endereço pode ter mudado ou não existe mais.
            <x-slot:actions><x-kole::button label="Voltar ao início" icon="house" href="/" /></x-slot:actions>
        </x-kole::error-screen>
    </x-kole::page>

    `color`: primary · warning · danger. `brand`: true = config('kole.brand'), or an array. Slot
    `detail`: small technical information (incident code). `full-screen="contained"`: fits inside the app shell.
--}}
@props(['code' => '', 'title' => '', 'icon' => null, 'color' => 'primary', 'brand' => null, 'fullScreen' => 'full'])
@php
    $screen = $fullScreen === 'contained' ? 'contained' : 'full';
    $color = in_array($color, ['warning', 'danger'], true) ? $color : 'primary';
    $brand = $brand ? app(\Celke\Kole\KoleManager::class)->brand(is_array($brand) ? $brand : null) : null;
    $logo = $brand ? \Celke\Kole\Url::image($brand['logo'] ?? null) : null;
@endphp
<div {{ $attributes->class(['kl-error-screen', "kl-error-screen--{$screen}", "kl-error-screen--{$color}" => $color !== 'primary']) }}>
    <div class="kl-error-screen-background" aria-hidden="true">
        <span class="kl-error-screen-blob kl-error-screen-blob--1"></span>
        <span class="kl-error-screen-blob kl-error-screen-blob--2"></span>
        <span class="kl-error-screen-grid"></span>
    </div>

    @if ($brand && $screen === 'full')
        <header class="kl-error-screen-head">
            @if ($logo)
                <img class="kl-error-screen-logo" src="{{ $logo }}" alt="">
            @else
                <span class="kl-error-screen-shield" aria-hidden="true">{!! \Celke\Kole\Icons::svg('shield') !!}</span>
            @endif
            <span class="kl-error-screen-brand">
                <strong>{{ $brand['name'] }}</strong>
                @if (! empty($brand['subtitle']))<span>{{ $brand['subtitle'] }}</span>@endif
            </span>
        </header>
    @endif

    <main class="kl-error-screen-main">
        @if ($icon)<span class="kl-error-screen-badge" aria-hidden="true">{!! \Celke\Kole\Icons::svg($icon) !!}</span>@endif
        <p class="kl-error-screen-code" aria-hidden="true">{{ $code }}</p>
        <h1 class="kl-error-screen-title"><span class="kl-sr">{{ __('kole::blade.errorScreen.code', ['code' => $code]) }} </span>{{ $title }}</h1>
        @if ($slot->isNotEmpty())<div class="kl-error-screen-desc">{{ $slot }}</div>@endif
        @isset($actions)<div class="kl-error-screen-actions">{{ $actions }}</div>@endisset
        @isset($detail)<div class="kl-error-screen-detail">{{ $detail }}</div>@endisset
    </main>
</div>
