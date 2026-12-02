{{--
    Several states (UF); the value is the list of abbreviations (sends name[]).
    <x-kole::multi-state-field name="states" label="Estados atendidos" display="abbr" :value="['PR', 'SC']" clear-button />
    Takes the other select-field props.
--}}
@props(['display' => 'full', 'placeholder' => 'UFs', 'withSearch' => true, 'clearButton' => false])
<x-kole::select-field {{ $attributes }} multiple :with-search="$withSearch" :clear-button="$clearButton" :options="\Celke\Kole\Domain::stateOptions($display)" :placeholder="$placeholder" />
