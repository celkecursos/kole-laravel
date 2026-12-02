{{-- kole-react demo/pages/site/Site.tsx (PostWithSidebar): the text in the left column, the blog's column on the right --}}
<x-layouts.site :title="t('pages.site.texts.featuredPostTitleClear')">
    <x-kole::site-section spacing="wide" :label="t('pages.site.texts.post')">
        <div class="demo-site-list-side">
            <article class="demo-site-post-column">
                <x-site.post-header />
                <x-site.img :legend="t('pages.site.texts.coverImage')" ratio="16 / 9" />
                <x-site.post-text class="demo-site-post-text" />
            </article>
            <x-site.blog-sidebar />
        </div>
    </x-kole::site-section>
    <x-site.also-read />
</x-layouts.site>
