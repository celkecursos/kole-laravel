{{-- Legal pages template: table of contents on the side, sample-text notice and numbered sections ($sections: [id, title, html]). --}}
@props(['current', 'title', 'update', 'sections' => []])
@php $numbered = array_map(fn ($s, $i) => ['id' => $s[0], 'label' => ($i + 1).'. '.tc($s[1]), 'html' => $s[2]], $sections, array_keys($sections)); @endphp
<x-site.page-header :current="$current" :title="$title" :description="t('pages.site.texts.lastUpdatedEffect', ['update' => $update, 'update2' => $update])" />
<x-kole::site-section spacing="wide" :label="t('pages.site.texts.text', ['title' => $title])">
    <div class="demo-site-terms">
        <aside class="demo-site-terms-toc"><x-kole::table-of-contents :items="$numbered" /></aside>
        <x-kole::article-content class="demo-site-terms-text">
            <x-kole::alert severity="warning" :title="t('pages.site.texts.sampleText')" :message="t('pages.site.texts.templateShowPageReplace')" />
            {{ $intro ?? '' }}
            @foreach ($numbered as $s)
                <section class="demo-site-legal-section" aria-labelledby="{{ $s['id'] }}">
                    <h2 id="{{ $s['id'] }}">{{ $s['label'] }}</h2>
                    {{ $s['html'] }}
                </section>
            @endforeach
        </x-kole::article-content>
    </div>
</x-kole::site-section>
