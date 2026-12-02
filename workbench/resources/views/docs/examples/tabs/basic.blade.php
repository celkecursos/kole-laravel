{{-- pendingCount: amber chip with the number of pending items --}}
<x-kole::tabs label="Dados do cliente" :tabs="[
    ['value' => 'general', 'label' => 'Geral', 'icon' => 'user'],
    ['value' => 'addresses', 'label' => 'Endereços', 'icon' => 'map-pin'],
    ['value' => 'documents', 'label' => 'Documentos', 'icon' => 'paperclip', 'pendingCount' => 2],
    ['value' => 'history', 'label' => 'Histórico', 'icon' => 'history', 'disabled' => true],
]">
    <x-kole::tab value="general">
        <div class="demo-grid">
            <x-kole::details label="Nome" value="Mercado Bom Preço" />
            <x-kole::details label="CNPJ" value="12.345.678/0001-95" />
        </div>
    </x-kole::tab>
    <x-kole::tab value="addresses">Rua das Flores, 120 — Curitiba/PR</x-kole::tab>
    <x-kole::tab value="documents">Dois documentos aguardam envio.</x-kole::tab>
    <x-kole::tab value="history">—</x-kole::tab>
</x-kole::tabs>
