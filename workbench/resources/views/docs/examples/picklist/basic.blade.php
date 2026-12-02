@php
    $permissions = ['Cadastrar pedido', 'Editar pedido', 'Excluir pedido', 'Aprovar desconto', 'Emitir nota fiscal', 'Ver relatórios'];
@endphp
<x-kole::picklist name="permissions" label="Permissões do perfil" source-label="Disponíveis" target-label="Concedidas" filter
                  :options="array_combine($permissions, $permissions)" :value="array_slice($permissions, 0, 2)" />
