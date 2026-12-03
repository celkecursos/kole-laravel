<x-guide-page guide="installation" icon="download" summary="Do composer require à primeira tela, em três passos. Funciona com Laravel 12 e 13, com ou sem Vite.">
        <section class="doc-section" id="install">
            <h2 class="doc-section-title">1. Instalar o pacote</h2>
            @php $snippet1 = 'composer require celke/kole-laravel'; @endphp
            <x-kole::code-block language="bash" :code="$snippet1" />
            <p class="doc-p">Requer PHP 8.2+ e Laravel 12 ou 13. Não depende de Alpine nem de outra biblioteca JavaScript (convive com Alpine, Livewire e HTMX). A fonte Inter e os ícones (Lucide) já vêm dentro.</p>
        </section>
        <section class="doc-section" id="assets">
            <h2 class="doc-section-title">2. Importar o CSS e o JS</h2>
            <p class="doc-p">O CSS e o JS ficam no próprio pacote, em <code class="doc-c">vendor/celke/kole-laravel/resources</code>: o app importa de lá, sem copiar, e o <code class="doc-c">composer update</code> traz as correções.</p>
            @php $snippet2 = '/* resources/css/app.css */
@import \'../../vendor/celke/kole-laravel/resources/css/kole.css\';'; @endphp
            <x-kole::code-block language="css" :code="$snippet2" />
            @php $snippet3 = '// resources/js/app.js
import \'../../vendor/celke/kole-laravel/resources/js/kole.js\';'; @endphp
            <x-kole::code-block language="js" :code="$snippet3" />
            <p class="doc-p">Sem Vite: <code class="doc-c">php artisan vendor:publish --tag=kole-assets</code> copia CSS, JS e fontes para <code class="doc-c">public/vendor/kole</code>.</p>
        </section>
        <section class="doc-section" id="first-screen">
            <h2 class="doc-section-title">3. Primeira tela</h2>
            <p class="doc-p">Registre o menu uma vez, num service provider do app, e use a página e a estrutura no layout:</p>
            @php $snippet4 = 'use Celke\\Kole\\Facades\\Kole;

Kole::menu(fn () => [
    [\'items\' => [[\'label\' => \'Painel\', \'icon\' => \'house\', \'route\' => \'dashboard\']]],
]);'; @endphp
            <x-kole::code-block language="php" :code="$snippet4" />
            @php $snippet5 = '{{-- resources/views/components/layouts/app.blade.php --}}
<x-kole::page :title="$title ?? null" :vite="[\'resources/css/app.css\', \'resources/js/app.js\']">
    <x-kole::app-shell>
        {{ $slot }}
    </x-kole::app-shell>
</x-kole::page>'; @endphp
            <x-kole::code-block language="blade" :code="$snippet5" />
        </section>
        <section class="doc-section" id="theme-no-flash">
            <h2 class="doc-section-title">Tema sem piscar ao abrir</h2>
            <p class="doc-p">O <code class="doc-c">&lt;x-kole::page&gt;</code> já põe no <code class="doc-c">&lt;head&gt;</code>, antes do CSS, o script que aplica o tema e a densidade: quem usa o tema escuro não vê a página clara piscar. Se o app já tem o seu <code class="doc-c">&lt;head&gt;</code>, use só:</p>
            @php $snippet6 = '<x-kole::initial-theme />'; @endphp
            <x-kole::code-block language="blade" :code="$snippet6" />
            <p class="doc-p">Com Content-Security-Policy, o script leva o nonce do <code class="doc-c">Vite::useCspNonce()</code>; sem nonce, use <code class="doc-c">KOLE_SCRIPTS=file</code>.</p>
        </section>
        <section class="doc-section" id="tailwind">
            <h2 class="doc-section-title">Com Tailwind 4</h2>
            @php $snippet7 = '@layer theme, base, kole, components, utilities; /* before anything else */
@import \'tailwindcss\';
@import \'../../vendor/celke/kole-laravel/resources/css/kole.css\';
@import \'../../vendor/celke/kole-laravel/resources/css/kole-react/tailwind.css\'; /* optional */'; @endphp
            <x-kole::code-block language="css" :code="$snippet7" />
            <p class="doc-p">A linha <code class="doc-c">@@layer</code> vem antes do Tailwind: assim o kole vence o preflight e os utilitários vencem o kole. Detalhes no guia <a href="/docs/tailwind">Tailwind</a>.</p>
        </section>
</x-guide-page>
