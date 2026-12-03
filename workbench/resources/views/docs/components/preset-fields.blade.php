<x-doc-page slug="preset-fields" :components="['currency-field']">
    <x-slot:notes>
        <ul class="doc-list">
            <li>No Blade, por enquanto, o campo pronto é o de moeda (<code class="doc-c">x-kole::currency-field</code>). CPF, CNPJ, CEP, telefone e os de veículo chegam num próximo lote.</li>
            <li>Datas e horas usam o seletor nativo: <code class="doc-c">type="date"</code>, <code class="doc-c">type="time"</code> e <code class="doc-c">type="datetime-local"</code> no <code class="doc-c">x-kole::text-field</code>.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
