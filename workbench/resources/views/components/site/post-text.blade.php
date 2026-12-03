<x-kole::article-content {{ $attributes }}>
    <p>{{ t('pages.site.texts.firstParagraphArticleReading') }}</p>
    <h2>{{ t('pages.site.texts.subheadingOrganizeContent') }}</h2>
    <p>{{ t('pages.site.texts.runningText') }}<a href="/site/blog">{{ t('pages.site.texts.links') }}</a>{{ rich('pages.site.texts.boldListsSameStyle') }}</p>
    <ul>
        <li>{{ t('pages.site.texts.listItemImportantPoint') }}</li>
        <li>{{ t('pages.site.texts.anotherShortItem') }}</li>
        <li>{{ t('pages.site.texts.thirdItemClose') }}</li>
    </ul>
    <blockquote>{{ t('pages.site.texts.quoteHighlightWorthStressing') }}</blockquote>
    <p>{{ t('pages.site.texts.closingParagraphCallReaders') }}</p>
    <div class="demo-site-tags">
        @foreach (['guia', 'iniciantes', 'produtividade'] as $tag)
            <x-kole::badge color="neutral" appearance="soft" format="pill" :label="'#'.tc($tag)" />
        @endforeach
    </div>
</x-kole::article-content>
