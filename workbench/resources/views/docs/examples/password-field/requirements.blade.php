{{-- the same rule the server checks: 8 to 50 characters, one of each and only these symbols --}}
@php
    $policy = ['min' => 8, 'max' => 50, 'requireLowercase' => true, 'requireUppercase' => true, 'requireDigit' => true, 'requireSymbol' => true, 'symbols' => '#%+:$@&'];
@endphp
<div class="demo-grid-2">
    <x-kole::password-field name="password" label="Senha" autocomplete="new-password" requirements :policy="$policy" required />
    <x-kole::password-field name="password_confirmation" label="Confirmar senha" autocomplete="new-password" match="campo-password" required />
</div>
