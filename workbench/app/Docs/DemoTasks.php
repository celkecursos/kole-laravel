<?php

namespace Workbench\App\Docs;

use Illuminate\Support\Carbon;

/** The tasks of /apps/tasks (kole-react's demo/pages/apps/data.ts initialTasks), kept in the session. */
class DemoTasks
{
    public const LISTS = ['site' => ['Lançamento do site', 'primary'], 'financeiro' => ['Financeiro', 'chart-5'], 'pessoal' => ['Pessoal', 'chart-3']];

    public static function all(): array
    {
        return session('demo.tasks', self::initial());
    }

    public static function save(array $tasks): void
    {
        session()->put('demo.tasks', array_values($tasks));
    }

    private static function initial(): array
    {
        $d = fn (int $n) => DemoKanban::day($n);
        $t = fn (array $x) => $x + ['tagIds' => [], 'createdAt' => now()->subHours(48)->toIso8601String(), 'list' => null, 'myDay' => false, 'ownerId' => null, 'description' => null, 'priority' => null];

        return [
            $t(['id' => 't1', 'title' => 'Revisar o layout da página inicial', 'status' => 'in-progress', 'priority' => 'high', 'dueDate' => $d(0), 'list' => 'site', 'myDay' => true, 'tagIds' => ['design'], 'ownerId' => 'ana', 'subtasks' => ['done' => 2, 'total' => 4]]),
            $t(['id' => 't2', 'title' => 'Pagar a fatura da hospedagem', 'status' => 'open', 'priority' => 'high', 'dueDate' => $d(-1), 'list' => 'financeiro', 'myDay' => true, 'tagIds' => ['financeiro', 'urgente'], 'ownerId' => 'ana']),
            $t(['id' => 't3', 'title' => 'Responder o orçamento da Loja Casa & Cia', 'status' => 'open', 'priority' => 'medium', 'dueDate' => $d(1), 'myDay' => true, 'tagIds' => ['cliente'], 'ownerId' => 'fabio', 'description' => 'Mandar a proposta revisada com o desconto de 5%.']),
            $t(['id' => 't4', 'title' => 'Configurar o certificado do domínio', 'status' => 'locked', 'priority' => 'high', 'dueDate' => $d(2), 'list' => 'site', 'tagIds' => ['back'], 'ownerId' => 'diego', 'description' => 'Esperando o acesso ao painel do registro.']),
            $t(['id' => 't5', 'title' => 'Conferir as notas fiscais do mês', 'status' => 'open', 'priority' => 'medium', 'dueDate' => $d(4), 'list' => 'financeiro', 'tagIds' => ['financeiro'], 'ownerId' => 'ana']),
            $t(['id' => 't6', 'title' => 'Agendar a revisão do carro', 'status' => 'open', 'priority' => 'low', 'dueDate' => $d(9), 'list' => 'pessoal']),
            $t(['id' => 't7', 'title' => 'Escrever os textos da página Sobre', 'status' => 'open', 'priority' => 'medium', 'dueDate' => $d(5), 'list' => 'site', 'tagIds' => ['conteudo'], 'ownerId' => 'carla']),
            $t(['id' => 't8', 'title' => 'Enviar o relatório semanal', 'status' => 'done', 'priority' => 'medium', 'dueDate' => $d(-2), 'ownerId' => 'ana']),
            $t(['id' => 't9', 'title' => 'Escolher a hospedagem', 'status' => 'done', 'list' => 'site', 'dueDate' => $d(-10), 'tagIds' => ['back'], 'ownerId' => 'diego']),
        ];
    }

    /** The task is in the view ("meu-dia", "todas", "concluidas", "list:site", "tag:design"). */
    public static function inView(string $view, array $t): bool
    {
        $done = $t['status'] === 'done';
        [$kind, $id] = array_pad(explode(':', $view, 2), 2, null);

        return match ($kind) {
            'meu-dia' => ! empty($t['myDay']),
            'todas' => ! $done,
            'concluidas' => $done,
            'list' => ($t['list'] ?? null) === $id,
            'tag' => in_array($id, $t['tagIds'], true),
            default => false,
        };
    }

    /** Within the deadline filter: all · overdue · today · week. */
    public static function withinDue(string $due, array $t): bool
    {
        if ($due === 'all') {
            return true;
        }
        if (empty($t['dueDate']) || $t['status'] === 'done') {
            return false;
        }
        $d = (int) now()->startOfDay()->diffInDays(Carbon::parse($t['dueDate'])->startOfDay(), false);

        return match ($due) {
            'overdue' => $d < 0,
            'today' => $d === 0,
            default => $d >= 0 && $d <= 6,
        };
    }
}
