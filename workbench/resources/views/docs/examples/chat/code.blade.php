{{-- the Markdown answer is rendered by the app; code-block takes the place of `code` --}}
<x-kole::message author="assistant" name="Assistente" avatar copyable copy-text="Faturamento por região">
    <p>O faturamento de outubro foi de <strong>R$ 1,28 milhão</strong>:</p>
    <table>
        <thead><tr><th>Região</th><th class="is-num">Faturamento</th></tr></thead>
        <tbody>
            <tr><td>Sudeste</td><td class="is-num">R$ 612.400</td></tr>
            <tr><td>Sul</td><td class="is-num">R$ 318.900</td></tr>
        </tbody>
    </table>
    <ul>
        <li>O Sul ficou 9% acima da meta.</li>
        <li>Ticket médio: <code>R$ 459,90</code>.</li>
    </ul>
    <x-kole::code-block language="sql" :code="implode(PHP_EOL, ['SELECT regiao, SUM(valor_total)', '  FROM pedidos', ' GROUP BY regiao;'])" />
</x-kole::message>
