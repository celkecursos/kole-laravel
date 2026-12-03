{{-- search and filter are GET (?q= and ?theme=): the server filters the posts --}}
<div class="demo-stack">
    <x-kole::search-input placeholder="Pesquisar no blog" />
    <x-kole::pill-filter label="Tema" :value="request('theme', 'all')" :options="[
        ['value' => 'all', 'label' => 'Todos', 'href' => '?theme=all'],
        ['value' => 'sales', 'label' => 'Vendas', 'href' => '?theme=sales'],
        ['value' => 'stock', 'label' => 'Estoque', 'href' => '?theme=stock'],
    ]" />
    <div class="demo-grid-2">
        <x-kole::content-card title="Como reduzir a ruptura de estoque" summary="Cinco passos simples para não perder venda." href="#">
            <x-slot:tags><x-kole::badge label="Estoque" appearance="soft" /></x-slot:tags>
        </x-kole::content-card>
        <x-kole::content-card format="horizontal" title="Pix na loja física" summary="O que muda no caixa." href="#" />
    </div>
    {{-- without action, kl-subscribe carries the email (with action, POST) --}}
    <x-kole::newsletter description="Uma dica de gestão por semana." />
</div>
