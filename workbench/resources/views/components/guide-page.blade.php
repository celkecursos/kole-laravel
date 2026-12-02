{{-- Guide page, like kole-react's <GuidePage>: header (title and summary of the kole-react docs) + sections. --}}
@props(['guide', 'icon' => 'file-text', 'summary' => null])
@php
    $texts = \Workbench\App\Docs\Catalog::guide($guide);
@endphp
<x-layouts.demo :title="$texts['title']">
    <article class="doc">
        <x-kole::page-header :title="$texts['title']" :icon="$icon" :category="t('menu.sections.documentation')" breadcrumb>
            {{ $summary ?? $texts['summary'] }}
        </x-kole::page-header>
        {{ $slot }}
    </article>
</x-layouts.demo>
