{{--
    The workbench layout: the package's CSS and JS served straight from resources/ (no build),
    plus kole-react's demo.css/docs.css (layout of the examples and docs pages).
--}}
@props(['title' => null])
@php
    // the package's version under the menu, as kole-react's demo shows its own (first heading of the CHANGELOG)
    $packageVersion = once(fn () => preg_match('/^## (\S+)/m', (string) @file_get_contents(\Workbench\App\Docs\Catalog::packagePath('CHANGELOG.md')), $m) ? $m[1] : null);
@endphp
<x-kole::page :title="$title ? $title.' · kole-laravel' : 'kole-laravel'">
    <x-slot:head>
        <link rel="icon" href="/workbench-assets/favicon.ico">
        <link rel="stylesheet" href="/kole/css/kole.css">
        <link rel="stylesheet" href="/workbench-assets/demo.css">
        <link rel="stylesheet" href="/workbench-assets/docs.css">
        <link rel="stylesheet" href="/workbench-assets/apps.css">
        <link rel="stylesheet" href="/workbench-assets/finance.css">
        <link rel="stylesheet" href="/workbench-assets/clms.css">
        <link rel="stylesheet" href="/workbench-assets/exams.css">
        <link rel="stylesheet" href="/workbench-assets/workbench.css">
        <script type="module" src="/kole/js/kole.js"></script>
        <script type="module" src="/workbench-assets/workbench.js"></script>
    </x-slot:head>
    <x-kole::app-shell :version="$packageVersion">
        {{ $slot }}
        @isset($context)
            <x-slot:context>{{ $context }}</x-slot:context>
        @endisset
        <x-slot:sidebarFooter><span class="kl-hide-collapsed">Celke Kole</span></x-slot:sidebarFooter>
        <x-slot:footer>
            <span>© 2026 Celke · MIT License</span>
            <span>Created by <strong>Cesar Szpak</strong></span>
        </x-slot:footer>
    </x-kole::app-shell>
</x-kole::page>
