{{-- favorite / unfavorite a public deck (kole-react Flashcards.tsx heart): the session keeps it --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $name = E::x($deck['title']);
@endphp
<form method="POST" action="{{ url(E::url('/flashcards/favorite')) }}">
    @csrf
    <input type="hidden" name="deck" value="{{ $deck['id'] }}">
    <x-kole::button type="submit" icon="heart" size="small" :appearance="$on ? 'soft' : 'text'" :severity="$on ? 'danger' : 'secondary'" :pressed="$on"
                    :aria-label="$on ? E::x('unfavoriteOf', ['name' => $name]) : E::x('favoriteOf', ['name' => $name])" :tooltip="$on ? E::x('unfavorite') : E::x('favorite')" />
</form>
