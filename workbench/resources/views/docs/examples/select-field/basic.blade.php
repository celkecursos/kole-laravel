<div class="demo-grid-2">
    <x-kole::select-field name="payment" label="Forma de pagamento" value="pix" clear-button :options="[
        ['value' => 'pix', 'label' => 'Pix'],
        ['value' => 'boleto', 'label' => 'Boleto'],
        ['value' => 'cartao', 'label' => 'Cartão de crédito'],
        ['value' => 'dinheiro', 'label' => 'Dinheiro', 'disabled' => true],
    ]" />
    {{-- multiple: sends categories[]; with-search: typing filters --}}
    <x-kole::select-field name="categories" label="Categorias" multiple with-search placeholder="Todas" :value="['bebidas']"
        :options="['bebidas' => 'Bebidas', 'limpeza' => 'Limpeza', 'hortifruti' => 'Hortifrúti', 'padaria' => 'Padaria', 'acougue' => 'Açougue', 'frios' => 'Frios']" />
</div>
