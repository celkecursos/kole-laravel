{{-- the greeting (bom dia, boa tarde, boa noite) follows the time of day --}}
<x-kole::welcome name="Gabrielly Ribeiro da Silva" role="Gerente comercial" initials="Comercial" :last-access="now()->subHours(26)">
    <x-kole::button label="Novo pedido" icon="plus" />
</x-kole::welcome>
