<div class="demo-grid-2">
    {{-- the form sends the number: price=1250.90 --}}
    <x-kole::currency-field name="price" label="Preço" :value="1250.9" />
    <x-kole::text-field name="stock" label="Estoque" type="number" value="12" min="0" />
    {{-- ISO dates with the native picker: YYYY-MM-DD, HH:MM, YYYY-MM-DDTHH:MM --}}
    <x-kole::text-field name="delivery" label="Entrega" type="date" value="2026-07-01" />
    <x-kole::text-field name="time" label="Horário" type="time" />
    <x-kole::text-field name="schedule" label="Agendamento" type="datetime-local" />
</div>
