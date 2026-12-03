{{--
    Full HTML document with the theme script in the right place.

    <x-kole::page title="Pedidos" :vite="['resources/css/app.css', 'resources/js/app.js']">
        <x-kole::app-shell> … </x-kole::app-shell>
    </x-kole::page>

    Slot `head`: extra metas, links and scripts. Without `vite`, put the CSS/JS in `head`.
--}}
@props([
    'title' => null,
    'vite' => null,
    'theme' => null,
    'density' => null,
    'language' => null,
])
@php
    $appName = (string) config('app.name');
    $finalTitle = $title ? $title.($appName ? ' · '.$appName : '') : $appName;
@endphp
<!DOCTYPE html>
<html lang="{{ $language ?? str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $finalTitle }}</title>
    <x-kole::initial-theme :theme="$theme" :density="$density" />
    @if ($vite)
        @vite($vite)
    @endif
    {{ $head ?? '' }}
</head>
<body {{ $attributes }}>
    {{ $slot }}
</body>
</html>
