<div class="demo-grid-2">
    {{-- with maxlength, the counter shows how much is used --}}
    <x-kole::textarea-field name="notes" label="Observações" maxlength="200" :rows="4" value="Entregar no período da manhã."
        tooltip="Aparece na nota de entrega." />
    <x-kole::textarea-field name="reason" label="Motivo do cancelamento" required :rows="4" error="Informe o motivo." />
</div>
