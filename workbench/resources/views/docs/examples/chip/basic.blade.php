{{-- remove-href: the × is a link to the page without that filter --}}
<div class="demo-line">
    <x-kole::chip field="Cliente" label="Mercado Bom Preço" :remove-href="request()->fullUrlWithoutQuery('customer')" />
    <x-kole::chip field="Situação" label="Pago" :remove-href="request()->fullUrlWithoutQuery('status')" />
    <x-kole::chip field="UF" label="PR" :remove-href="request()->fullUrlWithoutQuery('uf')" />
    <x-kole::chip label="Só leitura" />
</div>
