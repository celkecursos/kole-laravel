{{-- the button stays fixed in the page corner: look at the bottom right --}}
<p>O botão "Fale com a gente" aparece no canto da tela enquanto esta página está aberta.</p>
<x-kole::chat-widget title="Fale com a gente" subtitle="Respondemos em poucos minutos" :unread="1" data-wb-chat-demo data-wb-echo>
        <x-kole::chat>
            <x-slot:empty>
                <x-kole::chat-welcome appearance="pills" icon="message-circle" title="Olá! Como podemos ajudar?"
                                      :suggestions="[['title' => 'Quais são os planos?'], ['title' => 'Vocês emitem nota fiscal?']]" />
            </x-slot:empty>
            <x-slot:field><x-kole::message-input /></x-slot:field>
        </x-kole::chat>
</x-kole::chat-widget>
