{{-- data-kl-confirm on the form: asks before sending (the <x-kole::confirm> is already in the app-shell) --}}
<div class="demo-line">
    <form method="POST" action="{{ route('examples.echo') }}"
          data-kl-confirm="O cliente recebe a confirmação por e-mail." data-kl-confirm-title="Enviar pedido?" data-kl-confirm-label="Enviar">
        @csrf
        <input type="hidden" name="_message" value="Pedido enviado">
        <x-kole::button type="submit" label="Confirmar" />
    </form>
    <form method="POST" action="{{ route('examples.echo') }}"
          data-kl-confirm="O pedido PED-2026-0042 será removido definitivamente." data-kl-confirm-title="Excluir pedido?"
          data-kl-confirm-label="Excluir" data-kl-confirm-severity="danger">
        @csrf
        <input type="hidden" name="_message" value="Pedido excluído">
        <x-kole::button type="submit" label="Remover" severity="danger" appearance="outline" />
    </form>
</div>
