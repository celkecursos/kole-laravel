{{-- Individual (F) or legal entity (J): <x-kole::person-type-field name="person_type" label="Tipo de pessoa" />. Takes the select-field props. --}}
@props(['clearButton' => false, 'native' => false])
<x-kole::select-field {{ $attributes }} :clear-button="$clearButton" :native="$native" :options="\Celke\Kole\Domain::PERSON_TYPES" />
