@php
    $day = fn (int $n) => now()->addDays($n)->toDateString();
    $tasks = [
        ['id' => '1', 'title' => 'Revisar o layout da página inicial', 'status' => 'in-progress', 'priority' => 'high', 'dueDate' => $day(0), 'tags' => [['label' => 'Design', 'color' => 'chart-4']], 'assignees' => [['name' => 'Ana Souza']], 'subtasks' => ['done' => 2, 'total' => 4]],
        ['id' => '2', 'title' => 'Pagar a fatura da hospedagem', 'priority' => 'high', 'dueDate' => $day(-1), 'tags' => [['label' => 'Financeiro', 'color' => 'chart-5']]],
        ['id' => '3', 'title' => 'Configurar o certificado do domínio', 'status' => 'locked', 'priority' => 'medium', 'dueDate' => $day(2), 'assignees' => [['name' => 'Diego Rocha']]],
        ['id' => '4', 'title' => 'Agendar a revisão do carro', 'priority' => 'low', 'dueDate' => $day(9)],
        ['id' => '5', 'title' => 'Enviar o relatório semanal', 'done' => true, 'dueDate' => $day(-2), 'assignees' => [['name' => 'Ana Souza']]],
    ];
    // the view is a query parameter: the server filters (here, in the view itself)
    $view = request('view', 'all');
    $visible = array_values(array_filter($tasks, fn ($t) => $view === 'all'
        || (empty($t['done']) && ($view === 'pending' || \Celke\Kole\Due::status($t['dueDate'])['status'] === 'overdue'))));
@endphp
<div class="demo-stack">
    <x-kole::pill-filter label="Visão" :value="$view" :options="[
        ['value' => 'all', 'label' => 'Todas', 'href' => '?view=all'],
        ['value' => 'pending', 'label' => 'Pendentes', 'href' => '?view=pending'],
        ['value' => 'overdue', 'label' => 'Atrasadas', 'href' => '?view=overdue'],
    ]" />
    {{-- complete: the circle (kl-complete / complete-action); reorder: dragging (kl-drop / reorder-action) --}}
    <x-kole::task-list :tasks="$visible" complete reorder empty-title="Nada por aqui" empty-description="Nenhuma tarefa nesta visão." />
</div>
