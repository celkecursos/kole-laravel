{{-- kole-react demo/pages/site/Site.tsx (FullPost): header, cover and text in one centered reading column --}}
<x-layouts.site :title="t('pages.site.texts.featuredPostTitleClear')">
    <article>
        <x-kole::site-section spacing="compact" :label="t('pages.site.texts.postHeader')" class="demo-site-post">
            <x-site.post-header />
        </x-kole::site-section>
        <div class="demo-site-cover"><x-site.img :legend="t('pages.site.texts.coverImage')" ratio="21 / 9" /></div>
        <x-kole::site-section :label="t('pages.site.texts.postText')">
            <x-site.post-text />
        </x-kole::site-section>
        <x-site.also-read />
    </article>
</x-layouts.site>
