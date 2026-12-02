{{-- The blog's right column: newsletter, most read and banner. --}}
@php $posts = \Workbench\App\Docs\DemoSite::posts(); @endphp
<aside class="demo-site-side" aria-label="{{ t('pages.site.texts.moreBlog') }}">
    <x-kole::newsletter :description="t('pages.site.texts.oneEmailWeekBest')" />
    <x-kole::card :title="t('pages.site.sections.mostRead')">
        <x-kole::numbered-list size="compact" :label="t('pages.site.texts.mostRead')" :items="array_map(fn ($p) => ['title' => tc($p['title']), 'href' => '/site/blog/post'], array_slice($posts, 1, 4))" />
    </x-kole::card>
    <x-site.img :legend="t('pages.site.texts.banner')" ratio="4 / 3" class="demo-site-img--dashed" />
</aside>
