<?php

namespace Workbench\App\Docs;

use Carbon\CarbonImmutable;
use Celke\Kole\Period;

/**
 * The finance solution (kole-react's demo/pages/solutions/finance: data.ts + state.ts).
 * The sample transactions are generated from "today" with a fixed seed (mulberry32, the same
 * numbers as the JavaScript); what the person changes (space, period, saved/deleted/settled
 * transactions, budgets and goals) lives in the session, as a real app would keep it in the database.
 */
class DemoFinance
{
    /** The browser's day: the demo is in Brazil (the server can be in UTC). */
    public const TZ = 'America/Sao_Paulo';

    public const SPACES = [
        ['id' => 'personal', 'name' => 'Minhas finanças', 'description' => 'Pessoal', 'icon' => 'wallet', 'color' => 'primary'],
        ['id' => 'business', 'name' => 'Estúdio Aurora', 'description' => 'Empresa · CNPJ 12.345.678/0001-90', 'icon' => 'building-2', 'color' => 'chart-3'],
    ];

    public const ACCOUNTS = [
        ['id' => 'p-corrente', 'space' => 'personal', 'name' => 'Conta corrente', 'type' => 'checking', 'institution' => 'Banco Azul', 'color' => 'var(--chart-1)', 'initialBalance' => 3200],
        ['id' => 'p-poupanca', 'space' => 'personal', 'name' => 'Poupança', 'type' => 'savings', 'institution' => 'Banco Azul', 'color' => 'var(--chart-2)', 'initialBalance' => 9600],
        ['id' => 'p-invest', 'space' => 'personal', 'name' => 'Investimentos', 'type' => 'investment', 'institution' => 'Corretora Norte', 'color' => 'var(--chart-3)', 'initialBalance' => 24500],
        ['id' => 'p-carteira', 'space' => 'personal', 'name' => 'Carteira', 'type' => 'wallet', 'institution' => 'Dinheiro', 'color' => 'var(--chart-4)', 'initialBalance' => 180],
        ['id' => 'p-cartao', 'space' => 'personal', 'name' => 'Cartão Roxo', 'type' => 'card', 'institution' => 'Banco Roxo', 'color' => '#7c3aed', 'initialBalance' => 0, 'limit' => 9000, 'closing' => 3, 'due' => 10, 'final' => '4821'],
        ['id' => 'e-azul', 'space' => 'business', 'name' => 'Conta PJ', 'type' => 'checking', 'institution' => 'Banco Azul', 'color' => 'var(--chart-1)', 'initialBalance' => 38000],
        ['id' => 'e-verde', 'space' => 'business', 'name' => 'Recebimentos', 'type' => 'checking', 'institution' => 'Banco Verde', 'color' => 'var(--chart-2)', 'initialBalance' => 12500],
        ['id' => 'e-reserva', 'space' => 'business', 'name' => 'Reserva de caixa', 'type' => 'investment', 'institution' => 'Banco Azul', 'color' => 'var(--chart-3)', 'initialBalance' => 64000],
        ['id' => 'e-cartao', 'space' => 'business', 'name' => 'Cartão empresarial', 'type' => 'card', 'institution' => 'Banco Azul', 'color' => '#0f766e', 'initialBalance' => 0, 'limit' => 20000, 'closing' => 25, 'due' => 5, 'final' => '0937'],
    ];

    public const CATEGORIES = [
        ['id' => 'p-salario', 'space' => 'personal', 'name' => 'Salário', 'type' => 'income', 'icon' => 'briefcase', 'color' => 'var(--chart-1)'],
        ['id' => 'p-freela', 'space' => 'personal', 'name' => 'Freelance', 'type' => 'income', 'icon' => 'banknote', 'color' => 'var(--chart-2)'],
        ['id' => 'p-rendimentos', 'space' => 'personal', 'name' => 'Rendimentos', 'type' => 'income', 'icon' => 'trending-up', 'color' => 'var(--chart-3)'],
        ['id' => 'p-moradia', 'space' => 'personal', 'name' => 'Moradia', 'type' => 'expense', 'icon' => 'house', 'color' => 'var(--chart-1)', 'budget' => 2900],
        ['id' => 'p-mercado', 'space' => 'personal', 'name' => 'Mercado', 'type' => 'expense', 'icon' => 'shopping-basket', 'color' => 'var(--chart-2)', 'budget' => 1400],
        ['id' => 'p-restaurantes', 'space' => 'personal', 'name' => 'Restaurantes', 'type' => 'expense', 'icon' => 'utensils', 'color' => 'var(--chart-3)', 'budget' => 450],
        ['id' => 'p-transporte', 'space' => 'personal', 'name' => 'Transporte', 'type' => 'expense', 'icon' => 'car', 'color' => 'var(--chart-4)', 'budget' => 650],
        ['id' => 'p-saude', 'space' => 'personal', 'name' => 'Saúde', 'type' => 'expense', 'icon' => 'heart-pulse', 'color' => 'var(--chart-5)', 'budget' => 600],
        ['id' => 'p-casa', 'space' => 'personal', 'name' => 'Contas da casa', 'type' => 'expense', 'icon' => 'zap', 'color' => 'var(--chart-6)', 'budget' => 450],
        ['id' => 'p-educacao', 'space' => 'personal', 'name' => 'Educação', 'type' => 'expense', 'icon' => 'graduation-cap', 'color' => '#0891b2', 'budget' => 400],
        ['id' => 'p-lazer', 'space' => 'personal', 'name' => 'Lazer e assinaturas', 'type' => 'expense', 'icon' => 'gamepad-2', 'color' => '#db2777', 'budget' => 400],
        ['id' => 'p-compras', 'space' => 'personal', 'name' => 'Compras', 'type' => 'expense', 'icon' => 'shirt', 'color' => '#65a30d', 'budget' => 700],
        ['id' => 'e-servicos', 'space' => 'business', 'name' => 'Venda de serviços', 'type' => 'income', 'icon' => 'briefcase', 'color' => 'var(--chart-1)', 'dre' => 'income'],
        ['id' => 'e-produtos', 'space' => 'business', 'name' => 'Venda de produtos', 'type' => 'income', 'icon' => 'package', 'color' => 'var(--chart-2)', 'dre' => 'income'],
        ['id' => 'e-financeiras', 'space' => 'business', 'name' => 'Receitas financeiras', 'type' => 'income', 'icon' => 'trending-up', 'color' => 'var(--chart-3)', 'dre' => 'financial'],
        ['id' => 'e-impostos', 'space' => 'business', 'name' => 'Impostos sobre vendas', 'type' => 'expense', 'icon' => 'receipt', 'color' => 'var(--chart-5)', 'dre' => 'deduction', 'budget' => 3600],
        ['id' => 'e-fornecedores', 'space' => 'business', 'name' => 'Fornecedores', 'type' => 'expense', 'icon' => 'truck', 'color' => 'var(--chart-2)', 'dre' => 'cost', 'budget' => 6500],
        ['id' => 'e-folha', 'space' => 'business', 'name' => 'Folha de pagamento', 'type' => 'expense', 'icon' => 'users', 'color' => 'var(--chart-1)', 'dre' => 'expense', 'budget' => 18500],
        ['id' => 'e-prolabore', 'space' => 'business', 'name' => 'Pró-labore', 'type' => 'expense', 'icon' => 'user', 'color' => 'var(--chart-4)', 'dre' => 'expense', 'budget' => 7000],
        ['id' => 'e-aluguel', 'space' => 'business', 'name' => 'Aluguel e condomínio', 'type' => 'expense', 'icon' => 'building-2', 'color' => 'var(--chart-6)', 'dre' => 'expense', 'budget' => 5600],
        ['id' => 'e-marketing', 'space' => 'business', 'name' => 'Marketing', 'type' => 'expense', 'icon' => 'megaphone', 'color' => 'var(--chart-3)', 'dre' => 'expense', 'budget' => 2500],
        ['id' => 'e-software', 'space' => 'business', 'name' => 'Software e ferramentas', 'type' => 'expense', 'icon' => 'code', 'color' => '#0891b2', 'dre' => 'expense', 'budget' => 600],
        ['id' => 'e-contabilidade', 'space' => 'business', 'name' => 'Contabilidade', 'type' => 'expense', 'icon' => 'calculator', 'color' => '#db2777', 'dre' => 'expense', 'budget' => 950],
        ['id' => 'e-tarifas', 'space' => 'business', 'name' => 'Tarifas bancárias', 'type' => 'expense', 'icon' => 'landmark', 'color' => '#65a30d', 'dre' => 'financial', 'budget' => 120],
    ];

    public const COST_CENTERS = [
        ['id' => 'projetos', 'name' => 'Projetos'],
        ['id' => 'loja', 'name' => 'Loja on-line'],
        ['id' => 'adm', 'name' => 'Administrativo'],
    ];

    public const CONTACTS = [
        ['id' => 'c-padaria', 'name' => 'Padaria Pão Dourado', 'type' => 'cliente'],
        ['id' => 'c-clinica', 'name' => 'Clínica Bem Viver', 'type' => 'cliente'],
        ['id' => 'c-mercado', 'name' => 'Mercado Sol Nascente', 'type' => 'cliente'],
        ['id' => 'c-escola', 'name' => 'Escola Primeiros Passos', 'type' => 'cliente'],
        ['id' => 'c-hotel', 'name' => 'Pousada Mar Azul', 'type' => 'cliente'],
        ['id' => 'c-academia', 'name' => 'Academia Movimento', 'type' => 'cliente'],
        ['id' => 'f-grafica', 'name' => 'Gráfica Rápida', 'type' => 'fornecedor'],
        ['id' => 'f-papelaria', 'name' => 'Papelaria Central', 'type' => 'fornecedor'],
        ['id' => 'f-embalagens', 'name' => 'Embalagens Brasil', 'type' => 'fornecedor'],
        ['id' => 'f-foto', 'name' => 'Estúdio de Foto Luz', 'type' => 'fornecedor'],
    ];

    public const ACCOUNT_ICON = ['checking' => 'landmark', 'savings' => 'piggy-bank', 'investment' => 'trending-up', 'wallet' => 'wallet', 'card' => 'credit-card'];

    public const ACCOUNT_TYPE = ['checking' => 'Conta corrente', 'savings' => 'Poupança', 'investment' => 'Investimento', 'wallet' => 'Dinheiro', 'card' => 'Cartão de crédito'];

    public const STATUSES = [
        'paid' => ['label' => 'Pago', 'severity' => 'success', 'icon' => 'circle-check'],
        'received' => ['label' => 'Recebido', 'severity' => 'success', 'icon' => 'circle-check'],
        'overdue' => ['label' => 'Atrasado', 'severity' => 'danger', 'icon' => 'circle-alert'],
        'today' => ['label' => 'Vence hoje', 'severity' => 'warning', 'icon' => 'clock'],
        'pending' => ['label' => 'Pendente', 'severity' => 'info', 'icon' => 'clock'],
    ];

    /** Months of data: 12 back, the current one and 3 ahead (covers the 90-day projection). */
    private const FIRST_MONTH = -12;

    private const LAST_MONTH = 3;

    // ---------- dates ----------

    public static function today(): CarbonImmutable
    {
        return CarbonImmutable::now(self::TZ)->startOfDay();
    }

    /** Today + `n` days, `Y-m-d`. */
    public static function day(int $n): string
    {
        return self::today()->addDays($n)->toDateString();
    }

    /** Day `d` of the month `offset` months from the current one (a day past the end → last day). */
    public static function inMonth(int $offset, int $d): string
    {
        $m = self::today()->startOfMonth()->addMonthsNoOverflow($offset);

        return $m->setDay(min($d, $m->daysInMonth))->toDateString();
    }

    public static function date(string $iso): CarbonImmutable
    {
        return CarbonImmutable::createFromFormat('Y-m-d', $iso, self::TZ)->startOfDay();
    }

    /** Calendar days from `$from` to `$until` (negative if `$until` is before). */
    public static function daysBetween(string $from, string $until): int
    {
        return (int) round((strtotime($until.' 12:00 UTC') - strtotime($from.' 12:00 UTC')) / 86400);
    }

    // ---------- money ----------

    /** Like Math.round (halves go up, also below zero). */
    public static function jsRound(float $v): float
    {
        return floor($v + 0.5);
    }

    /** Sum without the floating-point error, rounding to cents (kole-react's sumCurrency). */
    public static function sum(array $values): float
    {
        $cents = 0.0;
        foreach ($values as $v) {
            $cents += self::jsRound($v * 100);
        }

        return $cents / 100;
    }

    /** `total` in `n` installments with exact cents: the difference goes to the first one. */
    public static function splitInstallments(float $total, int $n): array
    {
        $cents = (int) self::jsRound($total * 100);
        $base = intdiv($cents, $n);
        $rest = $cents - $base * $n;

        return array_map(fn ($i) => ($base + ($i === 0 ? $rest : 0)) / 100, range(0, $n - 1));
    }

    public static function percentChange(float $current, float $previous): ?float
    {
        return $previous ? (($current - $previous) / abs($previous)) * 100 : null;
    }

    // ---------- the sample data ----------

    /** The generated transactions (the same for the whole day). */
    public static function base(): array
    {
        static $cache = [];
        $key = self::day(0);

        return $cache[$key] ??= self::generate();
    }

    private static function generate(): array
    {
        $next = DemoCharts::draw(20261113);
        $between = fn (float $min, float $max) => self::jsRound(($min + $next() * ($max - $min)) * 100) / 100;
        $whole = fn (int $min, int $max) => (int) floor($min + $next() * ($max - $min + 1));
        $chance = fn (float $p) => $next() < $p;
        $one = fn (array $list) => $list[(int) floor($next() * count($list))];
        $list = [];
        $seq = 0;
        $today = self::day(0);
        $add = function (array $l) use (&$list, &$seq, $today) {
            // in the future only what's already known exists: the fixed ones, the installment and the issued invoice
            if ($l['date'] > $today && ! array_key_exists('paid', $l) && empty($l['recurring']) && empty($l['installment']) && empty($l['contact'])) {
                return;
            }
            $list[] = ['id' => 'l'.(++$seq)] + $l + ['paid' => $l['date'] <= $today];
        };
        $clients = array_values(array_filter(self::CONTACTS, fn ($c) => $c['type'] === 'cliente'));
        $suppliers = array_values(array_filter(self::CONTACTS, fn ($c) => $c['type'] === 'fornecedor'));
        $P = 'personal';
        $E = 'business';

        for ($m = self::FIRST_MONTH; $m <= self::LAST_MONTH; $m++) {
            // ---------- personal ----------
            $add(['space' => $P, 'type' => 'income', 'description' => 'Salário', 'value' => $m >= -5 ? 8900 : 8500, 'date' => self::inMonth($m, 5), 'account' => 'p-corrente', 'category' => 'p-salario', 'recurring' => true]);
            if ($chance(0.45)) {
                $d = $one(['Freelance: site institucional', 'Freelance: identidade visual', 'Freelance: manutenção de loja']);
                $v = $between(900, 2600);
                $add(['space' => $P, 'type' => 'income', 'description' => $d, 'value' => $v, 'date' => self::inMonth($m, $whole(14, 24)), 'account' => 'p-corrente', 'category' => 'p-freela']);
            }
            $add(['space' => $P, 'type' => 'income', 'description' => 'Rendimento do CDB', 'value' => $between(160, 230), 'date' => self::inMonth($m, 31), 'account' => 'p-invest', 'category' => 'p-rendimentos', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Aluguel', 'value' => 2200, 'date' => self::inMonth($m, 5), 'account' => 'p-corrente', 'category' => 'p-moradia', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Condomínio', 'value' => 640, 'date' => self::inMonth($m, 10), 'account' => 'p-corrente', 'category' => 'p-moradia', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Conta de luz', 'value' => $between(150, 260), 'date' => self::inMonth($m, 12), 'account' => 'p-corrente', 'category' => 'p-casa', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Conta de água', 'value' => $between(70, 110), 'date' => self::inMonth($m, 15), 'account' => 'p-corrente', 'category' => 'p-casa', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Internet e celular', 'value' => 159.9, 'date' => self::inMonth($m, 20), 'account' => 'p-corrente', 'category' => 'p-casa', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Plano de saúde', 'value' => 489.5, 'date' => self::inMonth($m, 8), 'account' => 'p-corrente', 'category' => 'p-saude', 'recurring' => true]);
            if ($chance(0.35)) {
                $d = $one(['Farmácia', 'Consulta', 'Exames']);
                $v = $between(40, 260);
                $add(['space' => $P, 'type' => 'expense', 'description' => $d, 'value' => $v, 'date' => self::inMonth($m, $whole(2, 27)), 'account' => 'p-cartao', 'category' => 'p-saude']);
            }
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Curso de inglês', 'value' => 350, 'date' => self::inMonth($m, 10), 'account' => 'p-corrente', 'category' => 'p-educacao', 'recurring' => true]);
            foreach ([3, 10, 17, 24] as $dd) {
                $d = $one(['Supermercado Bom Preço', 'Atacadão da Esquina', 'Hortifruti']);
                $v = $between(230, 420);
                $add(['space' => $P, 'type' => 'expense', 'description' => $d, 'value' => $v, 'date' => self::inMonth($m, $dd + $whole(0, 2)), 'account' => 'p-cartao', 'category' => 'p-mercado']);
            }
            for ($i = 0, $n = $whole(2, 5); $i < $n; $i++) {
                $d = $one(['Pizzaria', 'Almoço', 'Cafeteria', 'Hamburgueria', 'Restaurante japonês']);
                $v = $between(38, 170);
                $add(['space' => $P, 'type' => 'expense', 'description' => $d, 'value' => $v, 'date' => self::inMonth($m, $whole(1, 28)), 'account' => 'p-cartao', 'category' => 'p-restaurantes']);
            }
            for ($i = 0; $i < 2; $i++) {
                $add(['space' => $P, 'type' => 'expense', 'description' => 'Combustível', 'value' => $between(170, 260), 'date' => self::inMonth($m, 6 + $i * 13), 'account' => 'p-cartao', 'category' => 'p-transporte']);
            }
            for ($i = 0, $n = $whole(1, 4); $i < $n; $i++) {
                $v = $between(16, 48);
                $add(['space' => $P, 'type' => 'expense', 'description' => 'Corrida por aplicativo', 'value' => $v, 'date' => self::inMonth($m, $whole(1, 28)), 'account' => 'p-cartao', 'category' => 'p-transporte']);
            }
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Streaming de vídeo', 'value' => 55.9, 'date' => self::inMonth($m, 14), 'account' => 'p-cartao', 'category' => 'p-lazer', 'recurring' => true]);
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Streaming de música', 'value' => 21.9, 'date' => self::inMonth($m, 14), 'account' => 'p-cartao', 'category' => 'p-lazer', 'recurring' => true]);
            if ($chance(0.6)) {
                $d = $one(['Cinema', 'Ingresso de show', 'Passeio no parque', 'Livraria']);
                $v = $between(60, 240);
                $add(['space' => $P, 'type' => 'expense', 'description' => $d, 'value' => $v, 'date' => self::inMonth($m, $whole(1, 28)), 'account' => 'p-cartao', 'category' => 'p-lazer']);
            }
            if ($chance(0.7)) {
                $d = $one(['Roupas', 'Tênis', 'Presente de aniversário', 'Utensílios de cozinha']);
                $v = $between(80, 460);
                $add(['space' => $P, 'type' => 'expense', 'description' => $d, 'value' => $v, 'date' => self::inMonth($m, $whole(1, 28)), 'account' => 'p-cartao', 'category' => 'p-compras']);
            }
            if ($chance(0.5)) {
                $v = $between(40, 90);
                $add(['space' => $P, 'type' => 'expense', 'description' => 'Feira', 'value' => $v, 'date' => self::inMonth($m, $whole(1, 28)), 'account' => 'p-carteira', 'category' => 'p-mercado']);
            }
            $add(['space' => $P, 'type' => 'transfer', 'description' => 'Guardar na poupança', 'value' => 800, 'date' => self::inMonth($m, 6), 'account' => 'p-corrente', 'targetAccount' => 'p-poupanca', 'recurring' => true]);
            if ($m % 2 === 0) {
                $add(['space' => $P, 'type' => 'transfer', 'description' => 'Saque', 'value' => 200, 'date' => self::inMonth($m, 9), 'account' => 'p-corrente', 'targetAccount' => 'p-carteira']);
            }

            // ---------- business ----------
            for ($i = 0, $n = $whole(5, 8); $i < $n; $i++) {
                $c = $one($clients);
                $d = $one(['Projeto de site', 'Identidade visual', 'Gestão de redes', 'Campanha', 'Manutenção mensal']).': '.$c['name'];
                $v = $between(1800, 8600);
                $date = self::inMonth($m, $whole(1, 28));
                $acc = $chance(0.6) ? 'e-azul' : 'e-verde';
                $add(['space' => $E, 'type' => 'income', 'description' => $d, 'value' => $v, 'date' => $date, 'account' => $acc, 'category' => 'e-servicos', 'contact' => $c['id'], 'costCenter' => 'projetos']);
            }
            foreach ([7, 14, 21, 28] as $dd) {
                $add(['space' => $E, 'type' => 'income', 'description' => 'Vendas da loja on-line', 'value' => $between(1600, 4200), 'date' => self::inMonth($m, $dd), 'account' => 'e-verde', 'category' => 'e-produtos', 'costCenter' => 'loja']);
            }
            $add(['space' => $E, 'type' => 'income', 'description' => 'Rendimento da reserva', 'value' => $between(480, 620), 'date' => self::inMonth($m, 31), 'account' => 'e-reserva', 'category' => 'e-financeiras', 'costCenter' => 'adm', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Folha de pagamento', 'value' => $m >= -3 ? 19800 : 18400, 'date' => self::inMonth($m, 5), 'account' => 'e-azul', 'category' => 'e-folha', 'costCenter' => 'adm', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Pró-labore', 'value' => 7000, 'date' => self::inMonth($m, 5), 'account' => 'e-azul', 'category' => 'e-prolabore', 'costCenter' => 'adm', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Aluguel do escritório', 'value' => 4800, 'date' => self::inMonth($m, 10), 'account' => 'e-azul', 'category' => 'e-aluguel', 'costCenter' => 'adm', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Condomínio', 'value' => 760, 'date' => self::inMonth($m, 10), 'account' => 'e-azul', 'category' => 'e-aluguel', 'costCenter' => 'adm', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Honorários contábeis', 'value' => 950, 'date' => self::inMonth($m, 10), 'account' => 'e-azul', 'category' => 'e-contabilidade', 'costCenter' => 'adm', 'recurring' => true]);
            for ($i = 0, $n = $whole(2, 3); $i < $n; $i++) {
                $f = $one($suppliers);
                $v = $between(700, 3200);
                $add(['space' => $E, 'type' => 'expense', 'description' => 'Compra: '.$f['name'], 'value' => $v, 'date' => self::inMonth($m, $whole(3, 26)), 'account' => 'e-azul', 'category' => 'e-fornecedores', 'contact' => $f['id'], 'costCenter' => $f['id'] === 'f-embalagens' ? 'loja' : 'projetos']);
            }
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Anúncios on-line', 'value' => $between(1100, 2900), 'date' => self::inMonth($m, 15), 'account' => 'e-cartao', 'category' => 'e-marketing', 'costCenter' => 'loja']);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Editor de design', 'value' => 249, 'date' => self::inMonth($m, 2), 'account' => 'e-cartao', 'category' => 'e-software', 'costCenter' => 'projetos', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Hospedagem dos sites', 'value' => 159, 'date' => self::inMonth($m, 8), 'account' => 'e-cartao', 'category' => 'e-software', 'costCenter' => 'projetos', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'E-mail e documentos', 'value' => 89, 'date' => self::inMonth($m, 12), 'account' => 'e-cartao', 'category' => 'e-software', 'costCenter' => 'adm', 'recurring' => true]);
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Tarifas do mês', 'value' => $between(45, 95), 'date' => self::inMonth($m, 31), 'account' => 'e-azul', 'category' => 'e-tarifas', 'costCenter' => 'adm']);
        }

        // installment purchase: a notebook in 10x, started 4 months ago
        for ($i = 0; $i < 10; $i++) {
            $add(['space' => $P, 'type' => 'expense', 'description' => 'Notebook', 'value' => 389.9, 'date' => self::inMonth(-4 + $i, 12), 'account' => 'p-cartao', 'category' => 'p-compras', 'installment' => ['number' => $i + 1, 'total' => 10]]);
        }

        // taxes: 6% of the previous month's revenue, on the 20th
        for ($m = self::FIRST_MONTH + 1; $m <= self::LAST_MONTH; $m++) {
            [$from, $until] = [self::inMonth($m - 1, 1), self::inMonth($m - 1, 31)];
            $fat = self::sum(array_map(fn ($l) => $l['value'], array_filter($list, fn ($l) => $l['space'] === $E && $l['type'] === 'income' && ($l['category'] ?? null) !== 'e-financeiras' && $l['date'] >= $from && $l['date'] <= $until)));
            $add(['space' => $E, 'type' => 'expense', 'description' => 'Simples Nacional (DAS)', 'value' => self::jsRound($fat * 6) / 100, 'date' => self::inMonth($m, 20), 'account' => 'e-azul', 'category' => 'e-impostos', 'costCenter' => 'adm', 'recurring' => true]);
        }

        // card statements: the previous month's purchases, paid from the checking account
        foreach (array_filter(self::ACCOUNTS, fn ($c) => $c['type'] === 'card') as $card) {
            $origin = $card['space'] === $P ? 'p-corrente' : 'e-azul';
            for ($m = self::FIRST_MONTH + 1; $m <= self::LAST_MONTH; $m++) {
                [$from, $until] = [self::inMonth($m - 1, 1), self::inMonth($m - 1, 31)];
                $total = self::sum(array_map(fn ($l) => $l['value'], array_filter($list, fn ($l) => $l['account'] === $card['id'] && $l['type'] === 'expense' && $l['date'] >= $from && $l['date'] <= $until)));
                $add(['space' => $card['space'], 'type' => 'transfer', 'description' => 'Fatura '.$card['name'], 'value' => $total, 'date' => self::inMonth($m, $card['due'] ?? 10), 'account' => $origin, 'targetAccount' => $card['id'], 'recurring' => true]);
            }
        }

        // what needs attention today: overdue, due soon and receivable
        $add(['space' => $P, 'type' => 'expense', 'description' => 'IPVA (3ª parcela)', 'value' => 412.3, 'date' => self::day(-3), 'paid' => false, 'account' => 'p-corrente', 'category' => 'p-transporte', 'installment' => ['number' => 3, 'total' => 3]]);
        $add(['space' => $P, 'type' => 'expense', 'description' => 'Seguro do carro', 'value' => 189, 'date' => self::day(0), 'paid' => false, 'account' => 'p-corrente', 'category' => 'p-transporte', 'recurring' => true]);
        $add(['space' => $P, 'type' => 'income', 'description' => 'Freelance: loja da padaria', 'value' => 1800, 'date' => self::day(4), 'paid' => false, 'account' => 'p-corrente', 'category' => 'p-freela']);
        $add(['space' => $E, 'type' => 'income', 'description' => 'Identidade visual: Mercado Sol Nascente', 'value' => 4200, 'date' => self::day(-6), 'paid' => false, 'account' => 'e-azul', 'category' => 'e-servicos', 'contact' => 'c-mercado', 'costCenter' => 'projetos', 'installment' => ['number' => 2, 'total' => 2]]);
        $add(['space' => $E, 'type' => 'income', 'description' => 'Campanha: Clínica Bem Viver', 'value' => 3600, 'date' => self::day(-1), 'paid' => false, 'account' => 'e-azul', 'category' => 'e-servicos', 'contact' => 'c-clinica', 'costCenter' => 'projetos']);
        $add(['space' => $E, 'type' => 'expense', 'description' => 'Compra: Gráfica Rápida', 'value' => 1280, 'date' => self::day(0), 'paid' => false, 'account' => 'e-azul', 'category' => 'e-fornecedores', 'contact' => 'f-grafica', 'costCenter' => 'projetos']);

        return self::byDate($list);
    }

    /** Stable sort by date (like the JavaScript's sort). */
    private static function byDate(array $list): array
    {
        usort($list, fn ($a, $b) => strcmp($a['date'], $b['date']));

        return $list;
    }

    public static function goalsDefault(): array
    {
        return [
            ['id' => 'm-reserva', 'space' => 'personal', 'name' => 'Reserva de emergência', 'icon' => 'shield-check', 'color' => 'ok', 'target' => 30000, 'saved' => 18400, 'due' => self::day(240)],
            ['id' => 'm-viagem', 'space' => 'personal', 'name' => 'Viagem de férias', 'icon' => 'plane', 'color' => 'info', 'target' => 15000, 'saved' => 6200, 'due' => self::day(420)],
            ['id' => 'm-carro', 'space' => 'personal', 'name' => 'Troca do carro', 'icon' => 'car', 'color' => 'destaque', 'target' => 40000, 'saved' => 9000, 'due' => self::day(900)],
            ['id' => 'm-caixa', 'space' => 'business', 'name' => 'Reserva de 3 meses de custos', 'icon' => 'piggy-bank', 'color' => 'ok', 'target' => 120000, 'saved' => 74000, 'due' => self::day(300)],
            ['id' => 'm-equip', 'space' => 'business', 'name' => 'Equipamento de fotografia', 'icon' => 'camera', 'color' => 'info', 'target' => 25000, 'saved' => 11000, 'due' => self::day(150)],
        ];
    }

    // ---------- state (session) ----------

    private static function get(string $key, mixed $default = null): mixed
    {
        return session('fin.'.$key, $default);
    }

    private static function put(string $key, mixed $value): void
    {
        session()->put('fin.'.$key, $value);
    }

    public static function space(): string
    {
        return self::get('space', 'personal');
    }

    public static function setSpace(string $space): void
    {
        if (in_array($space, ['personal', 'business'], true)) {
            self::put('space', $space);
        }
    }

    /** The period: the one in the request (the navigator's links) becomes the current one. */
    public static function period(): array
    {
        $request = request();
        if ($request->query('period')) {
            $p = Period::fromRequest($request, '', self::get('period'));
            self::put('period', $p);

            return $p;
        }

        return self::get('period') ?? Period::of('month', self::today());
    }

    /** All the transactions: the generated ones with what the person changed. */
    public static function entries(): array
    {
        $saved = self::get('saved', []);
        $removed = self::get('removed', []);
        $paid = self::get('paid', []);
        $list = [];
        foreach (self::base() as $l) {
            if (isset($saved[$l['id']]) || isset($removed[$l['id']])) {
                continue;
            }
            $list[] = isset($paid[$l['id']]) ? ['paid' => $paid[$l['id']]] + $l : $l;
        }
        foreach ($saved as $l) {
            if (! isset($removed[$l['id']])) {
                $list[] = isset($paid[$l['id']]) ? ['paid' => $paid[$l['id']]] + $l : $l;
            }
        }

        return self::byDate($list);
    }

    public static function find(?string $id): ?array
    {
        foreach (self::entries() as $l) {
            if ($l['id'] === $id) {
                return $l;
            }
        }

        return null;
    }

    /** Saves new or changed transactions (they go to the end of their day, as in the React demo). */
    public static function save(array $updated): void
    {
        $saved = self::get('saved', []);
        $paid = self::get('paid', []);
        foreach ($updated as $l) {
            unset($saved[$l['id']], $paid[$l['id']]);
            $saved[$l['id']] = $l;
        }
        self::put('saved', $saved);
        self::put('paid', $paid);
    }

    public static function remove(array $ids): void
    {
        self::put('removed', self::get('removed', []) + array_fill_keys($ids, true));
    }

    public static function checkPaid(array $ids, bool $paid = true): void
    {
        self::put('paid', array_merge(self::get('paid', []), array_fill_keys($ids, $paid)));
    }

    public static function budgets(): array
    {
        return self::get('budgets', []);
    }

    public static function setBudget(string $category, float $value): void
    {
        self::put('budgets', [$category => $value] + self::budgets());
    }

    public static function goals(): array
    {
        return self::get('goals') ?? self::goalsDefault();
    }

    public static function saveGoal(array $goal): void
    {
        $goals = self::goals();
        $exists = false;
        foreach ($goals as $i => $g) {
            if ($g['id'] === $goal['id']) {
                $goals[$i] = $goal;
                $exists = true;
            }
        }
        if (! $exists) {
            $goals[] = $goal;
        }
        self::put('goals', $goals);
    }

    public static function deleteGoal(string $id): void
    {
        self::put('goals', array_values(array_filter(self::goals(), fn ($g) => $g['id'] !== $id)));
    }

    public static function newId(): string
    {
        $n = (int) self::get('seq', 0) + 1;
        self::put('seq', $n);

        return 'n-'.base_convert((string) (int) (microtime(true) * 1000), 10, 36).'-'.base_convert((string) $n, 10, 36);
    }

    // ---------- queries ----------

    public static function account(?string $id): ?array
    {
        return $id ? collect(self::ACCOUNTS)->firstWhere('id', $id) : null;
    }

    public static function category(?string $id): ?array
    {
        return $id ? collect(self::CATEGORIES)->firstWhere('id', $id) : null;
    }

    public static function contact(?string $id): ?array
    {
        return $id ? collect(self::CONTACTS)->firstWhere('id', $id) : null;
    }

    public static function accountsOf(string $space): array
    {
        return array_values(array_filter(self::ACCOUNTS, fn ($c) => $c['space'] === $space));
    }

    public static function categoriesOf(string $space, ?string $type = null): array
    {
        return array_values(array_filter(self::CATEGORIES, fn ($c) => $c['space'] === $space && (! $type || $c['type'] === $type)));
    }

    public static function budgetOf(array $c, array $budgets): float
    {
        return (float) ($budgets[$c['id']] ?? $c['budget'] ?? 0);
    }

    /** How much the transaction moves the account balance (0 if it doesn't touch it). */
    public static function effect(array $l, string $accountId): float
    {
        if ($l['type'] === 'transfer') {
            return $l['account'] === $accountId ? -$l['value'] : (($l['targetAccount'] ?? null) === $accountId ? $l['value'] : 0);
        }
        if ($l['account'] !== $accountId) {
            return 0;
        }

        return $l['type'] === 'income' ? $l['value'] : -$l['value'];
    }

    /** Account balance at the end of day `$until` (default: today), counting only what was paid. */
    public static function accountBalance(array $c, array $entries, ?string $until = null): float
    {
        $until ??= self::day(0);
        $values = [$c['initialBalance']];
        foreach ($entries as $l) {
            if ($l['paid'] && $l['date'] <= $until) {
                $values[] = self::effect($l, $c['id']);
            }
        }

        return self::sum($values);
    }

    public static function status(array $l): string
    {
        if ($l['paid']) {
            return $l['type'] === 'income' ? 'received' : 'paid';
        }
        $days = self::daysBetween(self::day(0), $l['date']);

        return $days < 0 ? 'overdue' : ($days === 0 ? 'today' : 'pending');
    }

    /** A card purchase isn't paid on its own: it goes into the statement (which is what falls due). */
    public static function paysItself(array $l): bool
    {
        return ! ($l['type'] === 'expense' && (self::account($l['account'])['type'] ?? null) === 'card');
    }

    public static function ofSpace(array $entries, string $space): array
    {
        return array_values(array_filter($entries, fn ($l) => $l['space'] === $space));
    }

    public static function inRange(array $entries, array $p): array
    {
        return array_values(array_filter($entries, fn ($l) => $l['date'] >= $p['from'] && $l['date'] <= $p['until']));
    }

    public static function totals(array $entries): array
    {
        $income = self::sum(array_map(fn ($l) => $l['value'], array_filter($entries, fn ($l) => $l['type'] === 'income')));
        $expenses = self::sum(array_map(fn ($l) => $l['value'], array_filter($entries, fn ($l) => $l['type'] === 'expense')));

        return ['income' => $income, 'expenses' => $expenses, 'balance' => self::sum([$income, -$expenses])];
    }

    /** The months (`Y-m-01`) inside the period. */
    public static function monthsInPeriod(array $p): array
    {
        $list = [];
        for ($d = self::date($p['from'])->startOfMonth(); $d->toDateString() <= $p['until']; $d = $d->addMonthNoOverflow()) {
            $list[] = $d->toDateString();
        }

        return $list;
    }

    /** Same range as the period, shifted by `$months` (to compare with the previous one). */
    public static function shiftedRange(array $p, int $months): array
    {
        $from = self::date($p['from']);
        $until = self::date($p['until']);
        $newFrom = $from->day(1)->addMonthsNoOverflow($months);
        $newFrom = $newFrom->setDay(min($from->day, $newFrom->daysInMonth));
        // end of month stays end of month (31/03 − 1 month = 28/02)
        $monthEnd = $until->day === $until->daysInMonth;
        $u = $until->day(1)->addMonthsNoOverflow($months);
        $newUntil = $monthEnd ? $u->endOfMonth()->startOfDay() : $u->setDay(min($until->day, $u->daysInMonth));

        return ['from' => $newFrom->toDateString(), 'until' => $newUntil->toDateString()];
    }

    /** Amounts summed by category, from largest to smallest. */
    public static function byCategory(array $entries, string $type): array
    {
        $map = [];
        foreach ($entries as $l) {
            if ($l['type'] === $type && ! empty($l['category'])) {
                $map[$l['category']] = ($map[$l['category']] ?? 0) + $l['value'];
            }
        }
        $rows = [];
        foreach ($map as $id => $value) {
            $rows[] = ['category' => self::category($id), 'value' => self::jsRound($value * 100) / 100];
        }
        usort($rows, fn ($a, $b) => $b['value'] <=> $a['value']);

        return $rows;
    }

    /** `3 lançamentos` in the page's language. */
    public static function count(int $n): string
    {
        return $n.' '.($n === 1 ? tc('lançamento') : tc('lançamentos'));
    }

    /** `01/12/2026` (en: `12/01/2026`). */
    public static function dateBr(string $iso): string
    {
        $d = self::date($iso);

        return str_starts_with(app()->getLocale(), 'en') ? $d->format('m/d/Y') : $d->format('d/m/Y');
    }

    /** Amount as text that obeys "hide amounts" (kole-react's useCurrency): stats, descriptions. */
    public static function cur(float $v, bool $sign = false, bool $cents = true): \Illuminate\Support\HtmlString
    {
        return new \Illuminate\Support\HtmlString('<span class="wb-fin-cur">'.e(\Celke\Kole\Format::currency($v, sign: $sign, cents: $cents)).'</span><span class="wb-fin-cur-off" aria-hidden="true">R$ ••••</span>');
    }

    /** The current address with these query parameters (null removes one); the editor's ones always leave. */
    public static function url(array $set = [], ?string $path = null): string
    {
        $query = array_filter($set + request()->except(['edit', 'new', 'account_id', 'target', 'value', 'description', 'paid']), fn ($v) => $v !== null && $v !== '');

        return url($path ?? request()->path()).($query ? '?'.http_build_query($query) : '');
    }

    /** The month's short name as the browser writes it (Intl `{month: 'short'}`): dez. · Dec · dic. `$year`: "dez. de 26". */
    public static function shortMonth(string $iso, bool $year = false): string
    {
        $d = self::date($iso);
        $lang = substr(app()->getLocale(), 0, 2);
        $names = [
            'pt' => ['jan.', 'fev.', 'mar.', 'abr.', 'mai.', 'jun.', 'jul.', 'ago.', 'set.', 'out.', 'nov.', 'dez.'],
            'en' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
            'es' => ['ene', 'feb', 'mar', 'abr', 'may', 'jun', 'jul', 'ago', 'sept', 'oct', 'nov', 'dic'],
        ][$lang] ?? [];
        $month = $names[$d->month - 1] ?? $d->format('M');
        if (! $year) {
            return $month;
        }
        $yy = $d->format('y');

        return match ($lang) {
            'en' => $month.' '.$yy,
            'es' => $month.' '.$yy,
            default => $month.' de '.$yy,
        };
    }

    /** "sexta-feira, 4 de dezembro" · "Friday, December 4" (Intl `{weekday: 'long', day: 'numeric', month: 'long'}`). */
    public static function weekDay(string $iso): string
    {
        $locale = app()->getLocale();
        $d = self::date($iso)->locale($locale);

        return str_starts_with($locale, 'en') ? $d->translatedFormat('l, F j') : $d->translatedFormat('l, j \d\e F');
    }

    /**
     * The report (kole-react's Reports.tsx): the months in columns (the period's, or the 6 ending in it
     * when it's a single month) and the rows — the company's P&L or the person's summary by category.
     * Accrual basis: the transaction date counts, paid or not; transfers stay out.
     */
    public static function report(string $space, array $period): array
    {
        $months = self::monthsInPeriod($period);
        if (count($months) <= 1) {
            $d = self::date($period['from'])->startOfMonth();
            $months = array_map(fn ($i) => $d->addMonthsNoOverflow(-5 + $i)->toDateString(), range(0, 5));
        }
        $n = count($months);
        $all = self::ofSpace(self::entries(), $space);
        $byMonth = array_map(fn ($m) => self::inRange($all, ['from' => $m, 'until' => self::date($m)->endOfMonth()->toDateString()]), $months);
        $sum = fn (array $rows) => array_map(fn ($i) => self::sum(array_map(fn ($r) => $r['values'][$i], $rows)), range(0, $n - 1));
        $less = fn (array $a, array $b) => array_map(fn ($v, $i) => self::sum([$v, -$b[$i]]), $a, array_keys($a));
        $items = fn (callable $filter, string $type) => array_values(array_map(fn ($c) => [
            'id' => $c['id'], 'label' => tc($c['name']), 'type' => 'item',
            'values' => array_map(fn ($ls) => self::sum(array_column(array_filter($ls, fn ($l) => ($l['category'] ?? null) === $c['id']), 'value')), $byMonth),
        ], array_filter(self::categoriesOf($space, $type), $filter)));
        $group = fn (string $id, string $label, array $children, ?string $sign = null) => ['id' => $id, 'label' => $label, 'sign' => $sign, 'type' => 'grupo', 'children' => $children, 'values' => $sum($children)];
        $r = fn (string $k) => t('pages.finReports.texts.'.$k);

        if ($space === 'business') {
            $income = $group('receita', tc('Receita bruta'), $items(fn ($c) => ($c['dre'] ?? null) === 'income', 'income'));
            $deductions = $group('deducoes', tc('Deduções e impostos'), $items(fn ($c) => ($c['dre'] ?? null) === 'deduction', 'expense'), '(−)');
            $net = ['id' => 'liquida', 'label' => $r('netRevenue'), 'sign' => '(=)', 'type' => 'subtotal', 'values' => $less($income['values'], $deductions['values'])];
            $costs = $group('custos', tc('Custos dos serviços e produtos'), $items(fn ($c) => ($c['dre'] ?? null) === 'cost', 'expense'), '(−)');
            $gross = ['id' => 'bruto', 'label' => $r('grossProfit'), 'sign' => '(=)', 'type' => 'subtotal', 'values' => $less($net['values'], $costs['values'])];
            $expenses = $group('despesas', tc('Despesas operacionais'), $items(fn ($c) => ($c['dre'] ?? null) === 'expense', 'expense'), '(−)');
            $operating = ['id' => 'operacional', 'label' => $r('operatingResult'), 'sign' => '(=)', 'type' => 'subtotal', 'values' => $less($gross['values'], $expenses['values'])];
            $finExpense = array_map(fn ($l) => ['values' => array_map(fn ($v) => -$v, $l['values'])] + $l, $items(fn ($c) => ($c['dre'] ?? null) === 'financial', 'expense'));
            $financial = $group('financeiro', tc('Resultado financeiro'), [...$items(fn ($c) => ($c['dre'] ?? null) === 'financial', 'income'), ...$finExpense], '(±)');
            $result = ['id' => 'liquido', 'label' => $r('netResult'), 'sign' => '(=)', 'type' => 'total', 'values' => $sum([$operating, $financial])];
            $margin = ['id' => 'margem', 'label' => $r('netMargin'), 'type' => 'percentual', 'values' => array_map(fn ($v, $i) => $income['values'][$i] ? $v / $income['values'][$i] * 100 : 0, $result['values'], array_keys($result['values']))];
            $rows = [$income, $deductions, $net, $costs, $gross, $expenses, $operating, $financial, $result, $margin];
        } else {
            $income = $group('receitas', tc('Receitas'), $items(fn () => true, 'income'));
            $expenses = $group('despesas', tc('Despesas'), $items(fn () => true, 'expense'), '(−)');
            $result = ['id' => 'resultado', 'label' => $r('leftOverMonth'), 'sign' => '(=)', 'type' => 'total', 'values' => $less($income['values'], $expenses['values'])];
            $fee = ['id' => 'taxa', 'label' => $r('savingsRate'), 'type' => 'percentual', 'values' => array_map(fn ($v, $i) => $income['values'][$i] ? $v / $income['values'][$i] * 100 : 0, $result['values'], array_keys($result['values']))];
            $rows = [$income, $expenses, $result, $fee];
        }
        $totalBase = self::sum($rows[0]['values']);
        $final = collect($rows)->firstWhere('type', 'total');
        $total = fn ($l) => $l['type'] === 'percentual' ? ($totalBase ? self::sum($final['values']) / $totalBase * 100 : 0) : self::sum($l['values']);

        return ['months' => $months, 'rows' => $rows, 'totalBase' => $totalBase, 'final' => $final, 'total' => $total];
    }
}
