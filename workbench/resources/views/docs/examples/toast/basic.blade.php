{{-- the Laravel way: the action redirects back()->with('sucesso', […]) and <x-kole::toasts> shows it --}}
<div class="demo-line">
    @foreach ([['success', 'Sucesso', 'Pedido salvo', 'PED-2026-0042'], ['info', 'Informação', 'Importação agendada', 'Começa às 22h.'], ['warning', 'Atenção', 'Estoque baixo', '3 produtos abaixo do mínimo.'], ['danger', 'Erro', 'Falha ao enviar', 'Tente de novo em instantes.']] as [$severity, $label, $title, $detail])
        <form method="POST" action="{{ route('examples.echo') }}">
            @csrf
            <input type="hidden" name="_severity" value="{{ $severity }}">
            <input type="hidden" name="_message" value="{{ $title }}">
            <input type="hidden" name="_detail" value="{{ $detail }}">
            <x-kole::button type="submit" :label="$label" :severity="$severity" />
        </form>
    @endforeach
</div>
