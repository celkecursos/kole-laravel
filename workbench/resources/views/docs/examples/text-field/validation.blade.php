{{-- the validation is Laravel's: the controller validates and the field shows $errors->first('email') --}}
<form method="POST" action="{{ route('examples.validate') }}" class="demo-stack-p" novalidate>
    @csrf
    <div class="demo-grid-2">
        <x-kole::text-field name="email" label="E-mail" type="email" required />
        <x-kole::text-field name="code" label="Código do produto" warning="Código já usado em outro produto." />
        <x-kole::text-field name="server" label="Erro vindo do servidor" value="ABC" error="Este código não existe." />
        <x-kole::text-field name="locked" label="Desabilitado" value="Não editável" disabled />
    </div>
    <div><x-kole::button type="submit" label="Validar no servidor" icon="check" appearance="outline" /></div>
</form>
