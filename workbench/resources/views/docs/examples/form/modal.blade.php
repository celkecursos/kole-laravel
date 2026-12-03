<x-kole::button label="Novo cliente" icon="user-plus" data-kl-open="novo-cliente" />

<x-kole::dialog id="novo-cliente" title="Novo cliente" icon="user-plus" :open="$errors->has('customer_name')">
    <form id="form-cliente" method="POST" action="{{ route('examples.echo') }}">
        @csrf
        <input type="hidden" name="_message" value="Cliente salvo">
        {{-- modal: the section look inside a dialog --}}
        <x-kole::form-section legend="Identificação" icon="id-card" modal>
            <x-kole::text-field name="customer_name" label="Nome" required class="kl-col-full" />
            <x-kole::text-field name="customer_email" label="E-mail" type="email" required class="kl-col-full" />
        </x-kole::form-section>
    </form>
    <x-slot:footer>
        <x-kole::button label="Cancelar" severity="secondary" appearance="outline" data-kl-close />
        <x-kole::button type="submit" form="form-cliente" label="Salvar" icon="save" />
    </x-slot:footer>
</x-kole::dialog>
