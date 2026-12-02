<div class="demo-line">
    <x-kole::row-action icon="eye" label="Visualizar" severity="primary" href="#" />
    <x-kole::row-action icon="pencil" label="Editar" severity="accent" href="#" />
    {{-- method="delete": a <form> with CSRF; confirm asks before sending --}}
    <x-kole::row-action icon="trash-2" label="Excluir" severity="danger" method="delete"
        :href="route('examples.echo')" confirm="O pedido será excluído." />
    <x-kole::row-action icon="download" label="Baixando" :loading="true" />
</div>
