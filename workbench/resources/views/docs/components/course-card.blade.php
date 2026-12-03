<x-doc-page slug="course-card">
    <x-slot:notes>
        <ul class="doc-list">
            <li>Com <code class="doc-c">progress</code>, o botão muda sozinho: "Ver aulas" antes de começar, "Continuar" em andamento e "Concluído" no fim (botão secundário).</li>
            <li>Sem <code class="doc-c">image</code>, a capa mostra as iniciais do título.</li>
            <li>O slot <code class="doc-c">actions</code> fica sobre a capa: um <code class="doc-c">dropdown-menu</code> com ícone para arquivar ou desarquivar.</li>
            <li>Sem <code class="doc-c">href</code>, o botão é um <code class="doc-c">&lt;button&gt;</code>: atributos que começam com <code class="doc-c">button-</code> vão para ele (<code class="doc-c">button-data-curso="12"</code>).</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
