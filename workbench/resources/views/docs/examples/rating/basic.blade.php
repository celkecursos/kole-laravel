<div class="demo-stack-p">
    <x-kole::rating name="delivery" label="Avalie a entrega" :value="4" :messages="['Ruim', 'Fraca', 'Boa', 'Muito boa', 'Excelente']" />
    <x-kole::rating name="half" label="Meias estrelas" :value="3.5" step="0.5" clearable />
    <x-kole::rating name="favorites" label="Favoritos" icon="heart" :value="3" size="small" />
    {{-- read only: accepts fractions and another maximum --}}
    <x-kole::rating label="Nota do fornecedor" :value="7.5" :max="10" read-only />
</div>
