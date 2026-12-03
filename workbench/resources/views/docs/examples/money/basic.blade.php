{{-- everything inside <x-kole::amounts> obeys the eye --}}
<x-kole::amounts>
    <div class="demo-stack">
        <div class="demo-line">
            <x-kole::money :value="48110.91" size="accent" />
            <x-kole::hide-amounts-button />
        </div>
        <div class="demo-line">
            <x-kole::money :value="8900" type="income" strong />
            <x-kole::money :value="2200" type="expense" strong />
            <x-kole::money :value="800" type="neutral" />
            <x-kole::money :value="-312.4" colorize />
            <x-kole::money :value="1250000" compact />
            <x-kole::money :value="189" strikethrough />
        </div>
    </div>
</x-kole::amounts>
