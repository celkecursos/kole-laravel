{{--
    City filtered by state, with the state → city cascade built in (kole-react's CityField):
    changing the state clears the city chosen under the previous one.

    <x-kole::state-field name="uf" id="uf" label="Estado" :value="$address->uf" />
    <x-kole::city-field name="city_id" label="Cidade" state="uf" :url="route('cities')"
                        :value="$address->city ? ['value' => $address->city->id, 'label' => $address->city->name] : null" />

    `state`: id of the state field. `url` gets `?uf=PR` and answers the state's cities as JSON
    ([{"value": 1, "label": "Curitiba"}] or id/name); typing filters that list. Without `url` the
    field is plain free text (still usable, it just doesn't suggest).
--}}
@props([
    'state' => null,
    'url' => null,
    'value' => null,
    'placeholder' => null,
])
@if ($url)
    <x-kole::search-field {{ $attributes }} :url="null" :value="$value" :delay="0"
                          :placeholder="$placeholder ?? __('kole::messages.cityField.label')"
                          data-kl-city-url="{{ $url }}" data-kl-city-state="{{ $state }}"
                          data-kl-city-placeholder="{{ $placeholder ?? __('kole::messages.cityField.label') }}"
                          data-kl-city-choose="{{ __('kole::messages.cityField.chooseStateFirst') }}" />
@else
    <x-kole::text-field {{ $attributes }} :value="is_array($value) ? ($value['label'] ?? $value['name'] ?? '') : $value"
                        :placeholder="$placeholder ?? __('kole::messages.cityField.label')" data-kl-city-state="{{ $state }}" />
@endif
