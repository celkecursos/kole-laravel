<div class="demo-stack">
    {{-- the section builds the grid: :columns and the kl-col-2, kl-col-3 and kl-col-full classes --}}
    <x-kole::form-section legend="Produto" icon="package">
        <x-kole::text-field name="name" label="Nome" required class="kl-col-2" />
        <x-kole::select-field name="category" label="Categoria" :options="['bebidas' => 'Bebidas', 'limpeza' => 'Limpeza']" />
    </x-kole::form-section>
    <x-kole::form-section legend="Endereço do depósito" icon="map-pin">
        <x-kole::text-field name="cep" label="CEP" inputmode="numeric" />
        <x-kole::state-field name="uf" label="UF" />
        <x-kole::text-field name="city" label="Cidade" />
    </x-kole::form-section>
</div>
