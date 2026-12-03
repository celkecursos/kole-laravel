<div class="wb-chat-box wb-chat-box--tall">
    <x-kole::chat>
        <x-slot:empty>
            {{-- clicking a suggestion puts its text in the field (or a link, with href) --}}
            <x-kole::chat-welcome icon="sparkles" title="Como posso ajudar?" description="Pergunte sobre vendas, pedidos e clientes." :suggestions="[
                ['title' => 'Resumir as vendas do mês', 'description' => 'Faturamento por região', 'icon' => 'chart-line'],
                ['title' => 'Listar pedidos atrasados', 'description' => 'Com dias de atraso', 'icon' => 'truck'],
            ]" />
        </x-slot:empty>
        <x-slot:field><x-kole::message-input /></x-slot:field>
    </x-kole::chat>
</div>
