{{-- the Laravel way: the form posts and the page comes back with a session message (toast) --}}
<form method="POST" action="{{ route('examples.echo') }}">
    @csrf
    <input type="hidden" name="_message" value="Salvo">
    <x-kole::button type="submit" label="Salvar" />
</form>
