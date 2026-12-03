{{-- Header of an inner page of the template website: breadcrumb + title. --}}
@props(['current', 'title', 'description' => null])
<x-kole::site-section background="surface" :label="$current">
    <x-kole::breadcrumb :items="[['label' => t('pages.site.texts.home'), 'route' => '/site', 'icon' => 'house'], ['label' => $current]]" />
    <x-kole::section-header :level="1" size="page" :title="$title" :description="$description" />
</x-kole::site-section>
