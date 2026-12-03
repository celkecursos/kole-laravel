<?php

namespace Workbench\App\Docs;

/**
 * The AI assistant of /advanced/assistant (kole-react's demo/pages/advanced/Assistant.tsx). Everything is
 * simulated: in a real app the answer comes from the model's API (streaming), the history is saved in the
 * database and the answer's Markdown is rendered by the app. Here the conversations live in the session
 * and the "blocks" below play the role of that Markdown.
 */
class DemoAssistant
{
    public const SALES_SOURCES = [
        ['id' => 'v1', 'title' => 'Relatório de vendas · outubro', 'detail' => 'Módulo Vendas', 'excerpt' => 'Faturamento consolidado por região, com pedidos faturados entre 01/10 e 31/10.'],
        ['id' => 'v2', 'title' => 'Metas comerciais 2026.xlsx', 'detail' => 'Aba "Regiões"'],
    ];

    public static function answers(): array
    {
        return [
            'sales' => ['references' => true, 'blocks' => [
                ['type' => 'p', 'text' => 'O faturamento de outubro foi de <strong>R$ 1,28 milhão</strong>, 8% acima de setembro e 3% acima da meta.'],
                ['type' => 'table', 'columns' => ['Região', 'Faturamento', 'Pedidos', 'Meta'], 'numeric' => [1, 2, 3], 'rows' => [
                    ['Sudeste', 'R$ 612.400', '1.284', '104%'], ['Sul', 'R$ 318.900', '702', '109%'], ['Nordeste', 'R$ 201.300', '455', '96%'],
                    ['Centro-Oeste', 'R$ 98.700', '214', '91%'], ['Norte', 'R$ 48.200', '118', '88%'],
                ]],
                ['type' => 'list', 'items' => [
                    'O <strong>Sul</strong> teve o melhor resultado sobre a meta, puxado pela promoção de Pix.',
                    'Norte e Centro-Oeste ficaram abaixo da meta; o frete subiu 12% nessas regiões.',
                    'O ticket médio ficou em <code>R$ 459,90</code>.',
                ]],
            ]],
            'sql' => ['blocks' => [
                ['type' => 'p', 'text' => 'Esta é a consulta que soma o faturamento por região no mês:'],
                ['type' => 'code', 'language' => 'sql', 'code' => "SELECT c.regiao,\n       SUM(p.valor_total)   AS faturamento,\n       COUNT(*)             AS pedidos\n  FROM pedidos p\n  JOIN clientes c ON c.id = p.cliente_id\n WHERE p.situacao = 'faturado'\n   AND p.faturado_em >= DATE '2026-10-01'\n   AND p.faturado_em <  DATE '2026-11-01'\n GROUP BY c.regiao\n ORDER BY faturamento DESC;"],
                ['type' => 'p', 'text' => 'Para comparar com a meta, junte a tabela metas_regiao pelo campo regiao.'],
            ]],
            'overdue' => ['blocks' => [
                ['type' => 'p', 'text' => 'Há 4 pedidos com a entrega atrasada:'],
                ['type' => 'table', 'columns' => ['Pedido', 'Cliente', 'Previsto', 'Atraso'], 'numeric' => [3], 'rows' => [
                    ['#10482', 'Mercado Bom Preço', '05/11', '7 dias'], ['#10511', 'Farmácia Vida Plena', '07/11', '5 dias'],
                    ['#10530', 'Padaria Pão Dourado', '09/11', '3 dias'], ['#10544', 'Loja Casa & Cia', '10/11', '2 dias'],
                ]],
                ['type' => 'p', 'text' => 'Três deles estão com a mesma transportadora. Quer que eu escreva o aviso para os clientes?'],
            ]],
            'email' => ['blocks' => [
                ['type' => 'title', 'text' => 'Assunto: boleto em aberto'],
                ['type' => 'p', 'text' => 'Olá, tudo bem? Notamos que o boleto do pedido #10482, vencido em 05/11, ainda está em aberto.'],
                ['type' => 'p', 'text' => 'Se o pagamento já foi feito, desconsidere esta mensagem. Se precisar de uma segunda via, é só responder este e-mail.'],
                ['type' => 'p', 'text' => 'Obrigado!'],
            ]],
            'generic' => ['blocks' => [
                ['type' => 'p', 'text' => 'Posso ajudar com os dados do sistema. Por exemplo:'],
                ['type' => 'list', 'sorted' => true, 'items' => ['Resumir vendas, pedidos e estoque de um período.', 'Gerar consultas e relatórios.', 'Escrever e-mails e avisos para clientes.']],
            ]],
        ];
    }

    /** The prepared answer for a question (or for attached files). */
    public static function answerTo(string $text, array $files): array
    {
        if ($files) {
            return ['blocks' => [
                ['type' => 'p', 'raw' => true, 'text' => count($files) === 1
                    ? t('pages.assistant.texts.iReadFileKey', ['name' => $files[0]['name']])
                    : t('pages.assistant.texts.iReadFilesKey', ['n' => count($files)])],
                ['type' => 'list', 'items' => ['O documento trata de prazos e condições de entrega.', 'Há uma tabela de valores por região na página 2.', 'Nenhuma cláusula conflita com a política atual.']],
            ]];
        }
        $t = mb_strtolower($text);
        $key = match (true) {
            str_contains($t, 'sql') || str_contains($t, 'consulta') => 'sql',
            str_contains($t, 'atras') || str_contains($t, 'overdue') || str_contains($t, 'late') => 'overdue',
            str_contains($t, 'venda') || str_contains($t, 'sale') => 'sales',
            str_contains($t, 'mail') || str_contains($t, 'cobran') => 'email',
            default => 'generic',
        };

        return self::answers()[$key];
    }

    public static function chats(): array
    {
        return session('demo.assistant', self::initial());
    }

    public static function save(array $chats): void
    {
        session()->put('demo.assistant', array_values($chats));
    }

    private static function initial(): array
    {
        $a = self::answers();
        $now = now();
        $hours = fn (float $h) => $now->copy()->subMinutes((int) round($h * 60))->toIso8601String();
        $days = fn (int $d, int $h = 10) => $now->copy()->startOfDay()->subDays($d)->setTime($h, 0)->toIso8601String();
        $short = fn (string $q, array $answer, string $when, int $id) => [
            ['id' => $id, 'author' => 'user', 'text' => $q, 'time' => $when],
            ['id' => $id + 1, 'author' => 'assistant', 'answer' => $answer, 'time' => $when],
        ];

        return [
            ['id' => 'c1', 'title' => 'Vendas de outubro por região', 'date' => $hours(0.5), 'messages' => [
                ...$short('Resuma as vendas de outubro por região.', $a['sales'], $hours(0.6), 1),
                ...$short('Qual consulta você usou?', $a['sql'], $hours(0.5), 3),
            ]],
            ['id' => 'c2', 'title' => 'Pedidos atrasados da semana', 'date' => $hours(3), 'messages' => $short('Liste os pedidos atrasados.', $a['overdue'], $hours(3), 10)],
            ['id' => 'c3', 'title' => 'E-mail de cobrança', 'date' => $days(1), 'messages' => $short('Escreva um e-mail de cobrança educado.', $a['email'], $days(1), 20)],
            ['id' => 'c4', 'title' => 'Fretes do Sul e do Nordeste', 'date' => $days(3), 'messages' => $short('Compare os fretes do Sul e do Nordeste.', $a['generic'], $days(3), 30)],
            ['id' => 'c5', 'title' => 'Metas do trimestre', 'date' => $days(12), 'pinned' => true, 'messages' => $short('Quais são as metas do trimestre?', $a['generic'], $days(12), 40)],
            ['id' => 'c6', 'title' => 'Política de devolução', 'date' => $days(20), 'messages' => $short('Resuma a política de devolução.', $a['generic'], $days(20), 50)],
            ['id' => 'c7', 'title' => 'Planejamento de estoque', 'date' => $days(48), 'messages' => $short('Como planejar o estoque de dezembro?', $a['generic'], $days(48), 60)],
        ];
    }

    /** Plain text of an answer, for the copy button. */
    public static function textOf(array $answer): string
    {
        $tx = fn ($s) => strip_tags(tc($s));

        return implode("\n\n", array_map(fn ($b) => match ($b['type']) {
            'code' => $b['code'],
            'table' => implode("\n", array_map(fn ($l) => implode(' | ', array_map($tx, $l)), [$b['columns'], ...$b['rows']])),
            'list' => implode("\n", array_map(fn ($i, $n) => (! empty($b['sorted']) ? ($n + 1).'.' : '-').' '.$tx($i), $b['items'], array_keys($b['items']))),
            default => ! empty($b['raw']) ? strip_tags($b['text']) : $tx($b['text']),
        }, $answer['blocks']));
    }
}
