{{-- the field fires kl-send; the app answers (here a reply after 1.2 s) with Kole.chat.add(chat, {...}) --}}
<div class="wb-chat-box" data-wb-chat-demo data-wb-you="Você" data-wb-assistant="Assistente" data-wb-reply="Recebido! Vou verificar e já respondo.">
    <x-kole::chat>
        <x-kole::message author="user" name="Você">Qual o prazo de entrega para Curitiba?</x-kole::message>
        <x-kole::message author="assistant" name="Assistente" avatar copyable>Pedidos pagos até as 14h saem no mesmo dia. Depois disso, no dia útil seguinte.</x-kole::message>
        <x-slot:field><x-kole::message-input /></x-slot:field>
    </x-kole::chat>
</div>
