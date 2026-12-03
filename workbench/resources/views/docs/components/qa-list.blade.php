<x-doc-page slug="qa-list">
    <x-slot:notes>
        <ul class="doc-list">
            <li>A resposta com <code class="doc-c">'instructor' => true</code> ganha o selo "Professor" (troque o texto com <code class="doc-c">instructor-label</code>) e o fundo destacado.</li>
            <li><code class="doc-c">answer-action</code> mostra "Responder": a caixa envia <code class="doc-c">question</code> e <code class="doc-c">text</code> por POST; o botão só libera com texto.</li>
            <li><code class="doc-c">date</code> como Carbon sai relativa ("há 2 dias"); como texto, sai como está. O <code class="doc-c">text</code> é escapado: para HTML já sanitizado, passe um <code class="doc-c">HtmlString</code>.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
