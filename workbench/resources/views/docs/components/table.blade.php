<x-doc-page slug="table" :components="['table', 'table-sort']">
    <x-slot:notes>
        <ul class="doc-list">
            <li>As linhas são suas (<code class="doc-c">@@foreach</code>): o componente cuida do cabeçalho, da paginação e do estado vazio.</li>
            <li><code class="doc-c">table-sort</code> só monta o link (<code class="doc-c">?sort=coluna&amp;direction=asc</code>): o controller valida a coluna antes de usar no <code class="doc-c">orderBy</code>.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
