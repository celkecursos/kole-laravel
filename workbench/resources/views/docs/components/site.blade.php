@php
    $frame = <<<'BLADE'
<x-kole::page title="Minha Loja" :vite="['resources/css/app.css', 'resources/js/app.js']">
    <x-kole::site-shell
        :brand="['name' => 'Minha Loja', 'href' => '/', 'logo' => '/logo.svg']"
        :nav="[
            ['label' => 'Início', 'route' => '/'],
            ['label' => 'Planos', 'route' => '/planos'],
            ['label' => 'Blog', 'route' => '/blog'],
        ]"
    >
        <x-slot:actions><x-kole::button label="Entrar" appearance="outline" :href="route('login')" /></x-slot:actions>

        {{-- the page's sections --}}

        <x-slot:footer>
            <x-kole::site-footer name="Minha Loja" description="Gestão comercial para o pequeno varejo."
                :columns="[['title' => 'Empresa', 'links' => [['label' => 'Sobre', 'route' => '/sobre']]]]"
                copyright="© 2026 Minha Loja" />
        </x-slot:footer>
    </x-kole::site-shell>
</x-kole::page>
BLADE;
@endphp
<x-doc-page slug="site" :components="['site-shell', 'site-footer', 'site-section', 'hero-section', 'section-header', 'feature-card', 'pricing-card', 'content-card', 'stats-bar', 'cta-banner', 'testimonial-card', 'search-input', 'pill-filter', 'newsletter', 'numbered-list', 'table-of-contents', 'article-content']">
    <x-slot:intro>
        <p class="doc-p">{{ tc('O frame (site-shell e site-footer) ocupa a janela inteira; veja o modelo de site completo.') }}</p>
        <div class="demo-line">
            <x-kole::button :label="t('docs.site.texts.openTemplateWebsite')" icon="external-link" href="/site" />
        </div>
        <h3 class="doc-example-title">{{ t('docs.site.texts.frame') }}</h3>
        <x-kole::code-block language="blade" :code="$frame" />
    </x-slot:intro>
</x-doc-page>
