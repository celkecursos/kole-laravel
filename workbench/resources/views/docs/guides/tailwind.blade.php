<x-guide-page guide="tailwind" icon="code">
        <section class="doc-section" id="layers">
            <h2 class="doc-section-title">Ordem das camadas</h2>
            @php $snippet10 = '/* resources/css/app.css: this line comes before Tailwind\'s @import */
@layer theme, base, kole, components, utilities;
@import \'tailwindcss\';
@import \'../../vendor/celke/kole-laravel/resources/css/kole.css\';'; @endphp
            <x-kole::code-block language="css" :code="$snippet10" />
            <p class="doc-p">Com a camada <code class="doc-c">kole</code> entre <code class="doc-c">base</code> e <code class="doc-c">components</code>, o kole vence o preflight (botões e campos mantêm o estilo) e os utilitários vencem o kole: <code class="doc-c">&lt;x-kole::alert class="mt-4"&gt;</code> funciona.</p>
        </section>
        <section class="doc-section" id="bridge">
            <h2 class="doc-section-title">A ponte tailwind.css</h2>
            @php $snippet11 = '@import \'../../vendor/celke/kole-laravel/resources/css/kole-react/tailwind.css\'; /* optional: the bridge below */'; @endphp
            <x-kole::code-block language="css" :code="$snippet11" />
            <p class="doc-p">Faz o <code class="doc-c">dark:</code> do Tailwind seguir o tema do kole e transforma os tokens em utilitários: <code class="doc-c">bg-surface</code>, <code class="doc-c">text-ink</code>, <code class="doc-c">text-t3</code>, <code class="doc-c">border-border</code>, <code class="doc-c">bg-primary</code>, <code class="doc-c">rounded-card</code>…</p>
        </section>
        <section class="doc-section" id="limits">
            <h2 class="doc-section-title">O que não muda</h2>
            <p class="doc-p">Os componentes não usam classes do Tailwind por dentro: o visual vem dos tokens e do CSS do kole. Regras de elemento do app (<code class="doc-c">a { color }</code>, <code class="doc-c">h1 { … }</code>) atingem os componentes, porque CSS fora de camada vence a camada <code class="doc-c">kole</code>: escope essas regras.</p>
        </section>
</x-guide-page>
