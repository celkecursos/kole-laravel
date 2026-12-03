{{-- the url answers JSON: [{"id": 1, "name": "Mercado Bom Preço", "detail": "Curitiba"}] --}}
<div class="demo-grid-2">
    <x-kole::search-field name="customer_id" id="ex-customer" label="Cliente" placeholder="Digite o nome" :url="route('examples.customers')" />
    <code class="demo-util-result">valor: <span data-wb-value-of="ex-customer">null</span></code>
</div>
