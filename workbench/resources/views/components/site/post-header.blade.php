<x-kole::breadcrumb :items="[['label' => t('pages.site.texts.home'), 'route' => '/site', 'icon' => 'house'], ['label' => t('pages.site.texts.blog'), 'route' => '/site/blog'], ['label' => t('pages.site.texts.guides')]]" />
<x-kole::section-header :level="1" size="page" :title="t('pages.site.texts.featuredPostTitleClear')" :description="t('pages.site.texts.subheadingSumsUpArticle')" />
<div class="demo-site-author">
    <x-kole::avatar :name="tc('Nome do Autor')" size="2.5rem" />
    <span>{{ rich('pages.site.texts.authorName') }}<span>{{ t('pages.site.texts.n110520266') }}</span></span>
</div>
