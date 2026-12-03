{{--
    State (UF): <x-kole::state-field name="uf" label="Estado" :value="$address->uf" />
    The value is the abbreviation. `display="abbr"`: only "PR" in the list. `multiple`: several states (name[]).
    Takes the other select-field props (required, tooltip, error…).
--}}
@props(['display' => 'full', 'placeholder' => 'UF', 'withSearch' => false, 'clearButton' => false, 'native' => false])
<x-kole::select-field {{ $attributes }} :with-search="$withSearch" :clear-button="$clearButton" :native="$native" :options="\Celke\Kole\Domain::stateOptions($display)" :placeholder="$placeholder" />
