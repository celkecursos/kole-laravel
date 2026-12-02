{{-- variant="inline": a pill with the label inside, for filter bars --}}
<x-kole::select-field variant="inline" name="status" label="Situação" placeholder="Todas"
    :options="['aberto' => 'Em aberto', 'pago' => 'Pago', 'cancelado' => 'Cancelado']" />
