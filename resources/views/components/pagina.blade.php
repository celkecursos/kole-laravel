{{--
    Documento HTML completo com o script de tema no lugar certo.

    <x-kole::pagina titulo="Pedidos" :vite="['resources/css/app.css', 'resources/js/app.js']">
        <x-kole::estrutura> … </x-kole::estrutura>
    </x-kole::pagina>

    Slot `head`: metas, links e scripts extras. Sem `vite`, coloque o CSS/JS no `head`.
--}}
@props([
    'titulo' => null,
    'vite' => null,
    'tema' => null,
    'densidade' => null,
    'idioma' => null,
])
@php
    $nomeApp = (string) config('app.name');
    $tituloFinal = $titulo ? $titulo.($nomeApp ? ' · '.$nomeApp : '') : $nomeApp;
@endphp
<!DOCTYPE html>
<html lang="{{ $idioma ?? str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $tituloFinal }}</title>
    <x-kole::tema-inicial :tema="$tema" :densidade="$densidade" />
    @if ($vite)
        @vite($vite)
    @endif
    {{ $head ?? '' }}
</head>
<body {{ $attributes }}>
    {{ $slot }}
</body>
</html>
