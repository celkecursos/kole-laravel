<div class="demo-stack">
    {{-- typed from the right (cents first); the form sends the number (1250.90) --}}
    <div class="demo-grid">
        <x-kole::currency-field name="real" label="Valor em real" :value="1250.9" />
        <x-kole::currency-field name="dolar" label="Valor em dólar" currency="USD" :value="320" />
        <x-kole::currency-field name="euro" label="Valor em euro" currency="EUR" :value="89.5" />
    </div>
    {{-- the same amounts as income (green, +) and expense (red, −) --}}
    <div class="demo-line">
        <x-kole::money :value="1250.9" type="income" strong />
        <x-kole::money :value="320" currency="USD" type="income" strong />
        <x-kole::money :value="89.5" currency="EUR" type="income" strong />
    </div>
    <div class="demo-line">
        <x-kole::money :value="1250.9" type="expense" strong />
        <x-kole::money :value="320" currency="USD" type="expense" strong />
        <x-kole::money :value="89.5" currency="EUR" type="expense" strong />
    </div>
</div>
