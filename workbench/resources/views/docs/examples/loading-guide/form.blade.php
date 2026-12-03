<x-kole::button label="Editar categoria" icon="pencil" appearance="outline" data-kl-open="editar-categoria" />

{{-- in Blade the form posts: the Save button gets :loading while the page waits (e.g. Livewire wire:loading) --}}
<x-kole::dialog id="editar-categoria" title="Editar categoria" icon="pencil" size="small">
    <form id="form-categoria" method="POST" action="{{ route('examples.echo') }}">
        @csrf
        <input type="hidden" name="_message" value="Categoria salva">
        <x-kole::form-section legend="Categoria" modal>
            <x-kole::text-field name="name" label="Nome" value="Bebidas" required class="kl-col-full" />
        </x-kole::form-section>
    </form>
    <x-slot:footer>
        <x-kole::button label="Cancelar" severity="secondary" appearance="outline" data-kl-close />
        <x-kole::button type="submit" form="form-categoria" label="Salvar" icon="save" />
    </x-slot:footer>
</x-kole::dialog>
