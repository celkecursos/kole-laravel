<x-doc-page slug="permission-matrix">
    <x-slot:notes>
        <ul class="doc-list">
            <li>A linha do grupo marca ou desmarca todas as permissões dele para o papel, e fica parcial quando só algumas estão marcadas.</li>
            <li>Papel com <code class="doc-c">'locked' => true</code> (o super admin) aparece todo marcado e travado, e não é enviado.</li>
            <li>Vai dentro de um <code class="doc-c">&lt;form&gt;</code>: cada papel chega como <code class="doc-c">permissions[papel][]</code> (com um item vazio, para o papel sem nada marcado também chegar: filtre com <code class="doc-c">array_filter</code>). Cada mudança dispara <code class="doc-c">kl-permission-change</code> com o papel, as permissões e se foram dadas.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
