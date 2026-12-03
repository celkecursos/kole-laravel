<x-doc-page slug="password-field">
    <x-slot:notes>
        <ul class="doc-list">
            <li>A senha nunca volta preenchida depois de um erro de validação.</li>
            <li>Com Caps Lock ligado, aparece o aviso embaixo do campo.</li>
            <li>Com <code>requirements</code>, a lista das regras da <code>policy</code> aparece embaixo do campo e cada item acende conforme a pessoa digita. <code>max</code> limita o tamanho e <code>symbols</code> diz quais símbolos o servidor aceita (aí entra o item "Apenas alfabeto latino"). Use a mesma regra do backend.</li>
        </ul>
    </x-slot:notes>
</x-doc-page>
