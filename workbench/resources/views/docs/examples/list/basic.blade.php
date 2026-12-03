<div class="demo-grid-2">
    <x-kole::list label="Configurações">
        <x-kole::list-item icon="settings" href="#geral" active>Geral</x-kole::list-item>
        <x-kole::list-item icon="bell" href="#notificacoes">Notificações
            <x-slot:end><x-kole::badge label="3" color="danger" /></x-slot:end>
        </x-kole::list-item>
        <x-kole::list-item icon="shield" href="#seguranca">Segurança</x-kole::list-item>
        <x-kole::list-item icon="lock" disabled>Integrações (em breve)</x-kole::list-item>
    </x-kole::list>
    <x-kole::list label="Contatos" variant="no-border">
        <x-kole::list-item icon="mail" title="Ana Trindade">ana@exemplo.com</x-kole::list-item>
        <x-kole::list-item icon="phone" title="Alexandre Russo">(21) 97546-1234</x-kole::list-item>
    </x-kole::list>
</div>
