@php
    $day = fn (int $n) => now()->addDays($n)->toDateString();
@endphp
<div class="demo-grid-2">
    <x-kole::kanban-card title="Layout da página inicial" description="Faixa principal, destaques de produto e depoimentos."
                         cover="/workbench-assets/img/kanban-cover.svg" priority="critical" :due-date="$day(-1)"
                         :tags="[['label' => 'Design', 'color' => 'chart-4'], ['label' => 'Urgente', 'color' => 'warning']]"
                         :subtasks="['done' => 2, 'total' => 4]" :attachments="3" :comments="2" href="#"
                         :assignees="[['name' => 'Ana Souza'], ['name' => 'Bruno Lima'], ['name' => 'Carla Mendes'], ['name' => 'Diego Rocha']]">
        <x-slot:actions>
            <x-kole::dropdown-menu icon="ellipsis" aria-label="Ações do cartão" no-arrow appearance="text" severity="secondary" size="small" align="end" :items="[
                ['id' => 'edit', 'label' => 'Editar', 'icon' => 'pencil'],
                ['id' => 'delete', 'label' => 'Excluir', 'icon' => 'trash-2', 'destructive' => true],
            ]" />
        </x-slot:actions>
    </x-kole::kanban-card>
    <x-kole::kanban-card title="Carrinho e checkout" :tags="[['label' => 'Front-end', 'color' => 'primary']]" priority="high" :due-date="$day(0)"
                         :subtasks="['done' => 3, 'total' => 3]" :assignees="[['name' => 'Bruno Lima']]" color="info" />
    <x-kole::kanban-card title="Identidade visual" :due-date="$day(-6)" done :assignees="[['name' => 'Elisa Prado']]" />
    {{-- CRM version: the `extra` slot takes whatever your business needs --}}
    <x-kole::kanban-card title="Integração com o ERP" priority="high" :due-date="$day(3)" :assignees="[['name' => 'Fábio Nunes']]">
        <x-slot:extra>
            <div class="demo-business">
                <span>Distribuidora Litoral</span>
                <strong>R$ 46.000</strong>
                <x-kole::progress :value="75" height="xs" color="success" label="Chance de fechar" />
                <small>75% de chance</small>
            </div>
        </x-slot:extra>
    </x-kole::kanban-card>
</div>
