@php
    $team = [['name' => 'Ana Souza'], ['name' => 'Bruno Lima'], ['name' => 'Carla Mendes'], ['name' => 'Diego Rocha'], ['name' => 'Elisa Prado']];
@endphp
<div class="demo-line">
    <x-kole::avatar-group :people="$team" />
    <x-kole::avatar-group :people="$team" :max="4" size="2.25rem" label="Membros" />
    <x-kole::avatar-group :people="array_slice($team, 0, 2)" size="1.5rem" />
</div>
