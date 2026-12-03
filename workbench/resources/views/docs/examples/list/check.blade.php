{{-- selection items are form fields: they go with the form --}}
<div class="demo-grid-2">
    <x-kole::list label="Tarefas">
        <x-kole::list-item checkbox="box" name="tasks[]" value="estoque" :checked="true">Conferir estoque</x-kole::list-item>
        <x-kole::list-item checkbox="box" name="tasks[]" value="notas">Emitir notas do dia</x-kole::list-item>
        <x-kole::list-item checkbox="box" name="tasks[]" value="clientes">Responder clientes</x-kole::list-item>
    </x-kole::list>
    <x-kole::list label="Envio">
        <x-kole::list-item checkbox="radio" name="shipping" value="retirar">Retirar na loja</x-kole::list-item>
        <x-kole::list-item checkbox="radio" name="shipping" value="motoboy" :checked="true">Motoboy</x-kole::list-item>
        <x-kole::list-item checkbox="radio" name="shipping" value="correio">Correio</x-kole::list-item>
    </x-kole::list>
</div>
