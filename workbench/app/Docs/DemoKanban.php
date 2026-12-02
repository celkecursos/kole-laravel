<?php

namespace Workbench\App\Docs;

use Illuminate\Support\Carbon;

/**
 * Boards of /apps/kanban (kole-react's demo/pages/apps/data.ts): people, labels and the boards, kept in
 * the session while the demo is open. Dates come from "today".
 */
class DemoKanban
{
    public const PEOPLE = [
        'ana' => ['name' => 'Ana Souza', 'photo' => ['#1f5fe0', 'AS']], 'bruno' => ['name' => 'Bruno Lima'],
        'carla' => ['name' => 'Carla Mendes', 'photo' => ['#13795b', 'CM']], 'diego' => ['name' => 'Diego Rocha'],
        'elisa' => ['name' => 'Elisa Prado', 'photo' => ['#7c3aed', 'EP']], 'fabio' => ['name' => 'Fábio Nunes'],
    ];

    public const TAGS = [
        'design' => ['Design', 'chart-4'], 'front' => ['Front-end', 'primary'], 'back' => ['Back-end', 'chart-6'], 'conteudo' => ['Conteúdo', 'chart-3'],
        'bug' => ['Bug', 'danger'], 'urgente' => ['Urgente', 'warning'], 'cliente' => ['Cliente', 'chart-2'], 'financeiro' => ['Financeiro', 'chart-5'],
    ];

    public static function person(string $id): array
    {
        $p = self::PEOPLE[$id];

        return ['name' => tc($p['name'])] + (isset($p['photo']) ? ['photo' => portrait(...$p['photo'])] : []);
    }

    public static function people(array $ids): array
    {
        return array_map(fn ($id) => self::person($id), $ids);
    }

    public static function tags(array $ids): array
    {
        return array_map(fn ($id) => ['label' => tc(self::TAGS[$id][0]), 'color' => self::TAGS[$id][1]], $ids);
    }

    public static function day(int $days): string
    {
        return now()->startOfDay()->addDays($days)->toDateString();
    }

    public static function boards(): array
    {
        return session('demo.kanban', self::initial());
    }

    public static function save(array $boards): void
    {
        session()->put('demo.kanban', array_values($boards));
    }

    public static function find(string $id): ?array
    {
        return collect(self::boards())->firstWhere('id', $id);
    }

    /** Changes one board (and marks it updated now). */
    public static function update(string $id, callable $change): void
    {
        self::save(array_map(fn ($b) => $b['id'] === $id ? ['updated' => now()->toIso8601String()] + $change($b) : $b, self::boards()));
    }

    public static function newId(string $prefix): string
    {
        return $prefix.'-'.base_convert((string) (int) (microtime(true) * 1000), 10, 36).'-'.substr(bin2hex(random_bytes(2)), 0, 4);
    }

    private static function initial(): array
    {
        $ago = fn (int $h) => now()->subHours($h)->toIso8601String();
        $seq = 0;
        $sub = function (string $text, bool $done = false) use (&$seq) {
            return ['id' => 's'.(++$seq), 'text' => $text, 'done' => $done];
        };
        $card = fn (array $c) => $c + ['tags' => [], 'assignees' => [], 'subtasks' => [], 'comments' => []];
        $d = fn (int $n) => self::day($n);

        return [
            ['id' => 'site-launch', 'name' => 'Lançamento do site', 'description' => 'Novo site institucional com loja e blog.', 'color' => 'primary', 'favorite' => true,
                'updated' => $ago(2), 'members' => ['ana', 'bruno', 'carla', 'diego', 'elisa'], 'doneColumn' => 'feito', 'columns' => [
                    ['id' => 'fazer', 'title' => 'A fazer', 'color' => 'neutral', 'items' => [
                        $card(['id' => 'c1', 'title' => 'Escrever os textos da página Sobre', 'description' => 'História da empresa, missão e equipe, em até 600 palavras.', 'tags' => ['conteudo'],
                            'priority' => 'medium', 'due' => $d(5), 'assignees' => ['carla'], 'subtasks' => [$sub('Rascunho'), $sub('Revisão'), $sub('Fotos da equipe')]]),
                        $card(['id' => 'c2', 'title' => 'Configurar o domínio e o certificado', 'tags' => ['back'], 'priority' => 'high', 'due' => $d(1), 'assignees' => ['diego'],
                            'comments' => [['author' => 'diego', 'text' => 'O registro do domínio já foi renovado.', 'when' => $ago(20)]]]),
                        $card(['id' => 'c3', 'title' => 'Política de privacidade', 'tags' => ['conteudo'], 'priority' => 'low', 'assignees' => ['ana']]),
                    ]],
                    ['id' => 'andamento', 'title' => 'Em andamento', 'color' => 'info', 'limit' => 3, 'items' => [
                        $card(['id' => 'c4', 'title' => 'Layout da página inicial', 'description' => 'Faixa principal, destaques de produto e depoimentos.', 'cover' => ['#4fb3e8', '#15803d'],
                            'tags' => ['design', 'urgente'], 'priority' => 'critical', 'due' => $d(-1), 'assignees' => ['elisa', 'ana', 'bruno', 'carla'],
                            'subtasks' => [$sub('Desktop', true), $sub('Celular', true), $sub('Modo escuro'), $sub('Aprovação do cliente')], 'attachments' => 3,
                            'comments' => [['author' => 'ana', 'text' => 'O cliente pediu mais destaque para a loja.', 'when' => $ago(30)], ['author' => 'elisa', 'text' => 'Ajustei a faixa principal, podem revisar?', 'when' => $ago(3)]]]),
                        $card(['id' => 'c5', 'title' => 'Carrinho e checkout', 'tags' => ['front', 'back'], 'priority' => 'high', 'due' => $d(0), 'assignees' => ['bruno', 'diego'],
                            'subtasks' => [$sub('Carrinho', true), $sub('Frete', true), $sub('Pagamento com Pix')], 'attachments' => 1]),
                    ]],
                    ['id' => 'revisao', 'title' => 'Revisão', 'color' => 'warning', 'items' => [
                        $card(['id' => 'c6', 'title' => 'Corrigir o menu no celular', 'description' => 'O menu não fecha ao tocar fora dele no Safari.', 'tags' => ['bug', 'front'],
                            'priority' => 'high', 'due' => $d(2), 'assignees' => ['bruno'], 'comments' => [['author' => 'carla', 'text' => 'Reproduzi no iPhone 13.', 'when' => $ago(5)]]]),
                    ]],
                    ['id' => 'feito', 'title' => 'Concluído', 'color' => 'success', 'items' => [
                        $card(['id' => 'c7', 'title' => 'Identidade visual', 'tags' => ['design'], 'due' => $d(-6), 'assignees' => ['elisa'],
                            'subtasks' => [$sub('Logo', true), $sub('Cores', true), $sub('Tipografia', true)], 'attachments' => 5]),
                        $card(['id' => 'c8', 'title' => 'Escolher a hospedagem', 'tags' => ['back'], 'due' => $d(-10), 'assignees' => ['diego']]),
                    ]],
                ]],
            ['id' => 'sales', 'name' => 'Funil de vendas', 'description' => 'Negócios do trimestre, da prospecção ao fechamento.', 'color' => 'chart-2', 'favorite' => true,
                'updated' => $ago(26), 'members' => ['ana', 'fabio'], 'doneColumn' => 'fechado', 'columns' => [
                    ['id' => 'prospeccao', 'title' => 'Prospecção', 'color' => 'neutral', 'items' => [
                        $card(['id' => 'v1', 'title' => 'Plano anual de manutenção', 'assignees' => ['fabio'], 'business' => ['company' => 'Padaria Pão Dourado', 'value' => 4800, 'chance' => 20]]),
                        $card(['id' => 'v2', 'title' => 'Sistema de pedidos', 'assignees' => ['ana'], 'business' => ['company' => 'Restaurante Sabor Caseiro', 'value' => 12500, 'chance' => 30]]),
                    ]],
                    ['id' => 'proposta', 'title' => 'Proposta enviada', 'color' => 'info', 'items' => [
                        $card(['id' => 'v3', 'title' => 'Loja virtual', 'tags' => ['cliente'], 'due' => $d(3), 'assignees' => ['fabio'], 'business' => ['company' => 'Loja Casa & Cia', 'value' => 28000, 'chance' => 60]]),
                    ]],
                    ['id' => 'negociacao', 'title' => 'Negociação', 'color' => 'warning', 'items' => [
                        $card(['id' => 'v4', 'title' => 'Integração com o ERP', 'tags' => ['urgente'], 'priority' => 'high', 'due' => $d(-2), 'assignees' => ['ana', 'fabio'],
                            'business' => ['company' => 'Distribuidora Litoral', 'value' => 46000, 'chance' => 75]]),
                    ]],
                    ['id' => 'fechado', 'title' => 'Fechado', 'color' => 'success', 'items' => [
                        $card(['id' => 'v5', 'title' => 'Site institucional', 'assignees' => ['ana'], 'business' => ['company' => 'Clínica Bem-Estar', 'value' => 9600, 'chance' => 100]]),
                    ]],
                ]],
            ['id' => 'suporte', 'name' => 'Atendimento e suporte', 'description' => 'Chamados dos clientes, do pedido à solução.', 'color' => 'chart-6', 'favorite' => false,
                'updated' => $ago(4), 'members' => ['carla', 'diego', 'bruno'], 'doneColumn' => 'resolvidos', 'columns' => [
                    ['id' => 'novos', 'title' => 'Novos', 'items' => [
                        $card(['id' => 's1', 'title' => 'Erro ao emitir boleto', 'tags' => ['bug', 'financeiro'], 'priority' => 'critical', 'due' => $d(0), 'assignees' => ['diego']]),
                        $card(['id' => 's2', 'title' => 'Trocar o e-mail de acesso', 'priority' => 'low', 'assignees' => ['carla']]),
                    ]],
                    ['id' => 'atendimento', 'title' => 'Em atendimento', 'limit' => 4, 'items' => [
                        $card(['id' => 's3', 'title' => 'Relatório de vendas em branco', 'tags' => ['bug'], 'priority' => 'medium', 'assignees' => ['bruno']]),
                    ]],
                    ['id' => 'aguardando', 'title' => 'Aguardando cliente', 'items' => []],
                    ['id' => 'resolvidos', 'title' => 'Resolvidos', 'items' => [$card(['id' => 's4', 'title' => 'Importar planilha de clientes', 'assignees' => ['carla']])]],
                ]],
            ['id' => 'black-friday', 'name' => 'Campanha de Black Friday', 'description' => 'Peças, e-mails e posts da campanha de novembro.', 'color' => 'chart-5', 'favorite' => false,
                'updated' => $ago(72), 'members' => ['elisa', 'ana'], 'doneColumn' => 'publicado', 'columns' => [
                    ['id' => 'ideias', 'title' => 'Ideias', 'items' => [$card(['id' => 'b1', 'title' => 'Contagem regressiva no site', 'tags' => ['design'], 'assignees' => ['elisa']])]],
                    ['id' => 'producao', 'title' => 'Produção', 'items' => [$card(['id' => 'b2', 'title' => 'E-mail de pré-venda', 'tags' => ['conteudo'], 'due' => $d(4), 'assignees' => ['ana']])]],
                    ['id' => 'publicado', 'title' => 'Publicado', 'items' => []],
                ]],
            ['id' => 'planejamento', 'name' => 'Planejamento do próximo ano', 'description' => 'Metas e projetos ainda por definir.', 'color' => 'chart-3', 'favorite' => false,
                'updated' => $ago(240), 'members' => ['ana'], 'doneColumn' => null, 'columns' => []],
        ];
    }

    public static function count(array $b): int
    {
        return array_sum(array_map(fn ($c) => count($c['items']), $b['columns']));
    }

    public static function done(array $b): int
    {
        return count(collect($b['columns'])->firstWhere('id', $b['doneColumn'] ?? null)['items'] ?? []);
    }

    public static function relative(string $iso): string
    {
        return \Celke\Kole\Text::relativeTime(Carbon::parse($iso));
    }
}
