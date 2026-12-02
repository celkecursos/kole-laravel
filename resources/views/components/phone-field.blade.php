{{-- Phone with area code: <x-kole::phone-field name="phone" label="Telefone" />. `type`: fixed (landline, 10 digits) · mobile (11) · empty = both. --}}
@props(['type' => null])
<x-kole::typed-field kind="phone" :phone="$type" {{ $attributes }} />
