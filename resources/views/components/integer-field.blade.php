{{--
    Whole number (digits only) — kole-react's IntegerField. Same props as <x-kole::text-field>.

    <x-kole::integer-field name="quantity" label="Quantidade" :value="old('quantity', 1)" />
--}}
<x-kole::text-field inputmode="numeric" autocomplete="off" data-kl-digits {{ $attributes }}>{{ $slot }}</x-kole::text-field>
