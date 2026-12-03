<x-doc-page slug="money" :components="['money', 'amounts', 'hide-amounts-button', 'currency-field']">
    <x-slot:notes>
        <ul class="doc-list">
            <li>Guarde os valores sempre positivos e diga o sentido com <code class="doc-c">type</code>: <code class="doc-c">income</code> sai em verde com +, <code class="doc-c">expense</code> em vermelho com −, <code class="doc-c">neutral</code> sem cor.</li>
            <li>Todo <code class="doc-c">x-kole::money</code> dentro de um <code class="doc-c">x-kole::amounts</code> obedece ao olho do <code class="doc-c">x-kole::hide-amounts-button</code>; com <code class="doc-c">storage-key</code>, a escolha fica lembrada no navegador.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
