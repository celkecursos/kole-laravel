<x-kole::button label="Nova categoria" icon="plus" data-kl-open="nova-categoria" />

{{-- :open="$errors->any()": comes back open when the form returns with a validation error --}}
<x-kole::dialog id="nova-categoria" title="Nova categoria" subtitle="Agrupa os produtos no catálogo." icon="tags" size="small">
    <form id="form-categoria" method="POST" action="{{ route('examples.echo') }}">
        @csrf
        <input type="hidden" name="_message" value="Categoria salva">
        <x-kole::text-field name="name" label="Nome" required autofocus />
    </form>
    <x-slot:footer>
        <x-kole::button label="Cancelar" severity="secondary" appearance="outline" data-kl-close />
        <x-kole::button type="submit" form="form-categoria" label="Salvar" />
    </x-slot:footer>
</x-kole::dialog>
