<x-doc-page slug="text-field">
    <x-slot:notes>
        <ul class="doc-list">
            <li>O valor vem do <code class="doc-c">old()</code> (depois de um erro de validação) ou de <code class="doc-c">value</code>, e o erro, do <code class="doc-c">$errors</code>: a validação é a do Laravel, no servidor.</li>
            <li><code class="doc-c">name</code> aceita ponto: <code class="doc-c">address.city</code> vira <code class="doc-c">address[city]</code>.</li>
            <li>Máscaras (CPF, placa) ainda não existem no Blade: chegam junto com os campos prontos.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
