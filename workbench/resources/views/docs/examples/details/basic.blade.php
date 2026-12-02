<div class="demo-stack">
    <div class="demo-grid">
        <x-kole::details label="Pedido" value="PED-2026-0042" />
        <x-kole::details label="Cliente" value="Mercado Bom Preço" />
        <x-kole::details label="Entrega" value="15/11/2026" />
        <x-kole::details label="Situação"><x-kole::status label="Pago" severity="success" /></x-kole::details>
    </div>
    {{-- row: label and value side by side --}}
    <div class="demo-stack-p">
        <x-kole::details label="Telefone" value="(41) 3333-4444" layout="row" />
        <x-kole::details label="E-mail" value="compras@bompreco.com.br" layout="row" />
    </div>
</div>
