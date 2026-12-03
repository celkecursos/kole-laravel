<x-doc-page slug="lesson-list">
    <x-slot:notes>
        <ul class="doc-list">
            <li>O módulo da aula atual (<code class="doc-c">current</code>) já abre; os outros abrem e fecham no navegador. <code class="doc-c">default-open="all"</code> abre todos.</li>
            <li>Aula com <code class="doc-c">href</code> vira link; sem ele, um botão com <code class="doc-c">data-lesson</code> para o seu script.</li>
            <li><code class="doc-c">toggle-action</code> mostra o botão de marcar como assistida: ele envia <code class="doc-c">lesson</code> e <code class="doc-c">watched</code> (1 ou 0) por POST.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
