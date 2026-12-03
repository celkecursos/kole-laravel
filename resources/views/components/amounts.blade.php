{{--
    Area whose amounts (<x-kole::money>) hide and show with <x-kole::hide-amounts-button>
    (kole-react's AmountsProvider). Doesn't add a box: the content keeps its layout.

    <x-kole::amounts storage-key="saldo-oculto">
        <x-kole::money :value="$saldo" size="accent" /> <x-kole::hide-amounts-button />
    </x-kole::amounts>

    `hidden`: starts hidden. `storage-key`: remembers the choice in the browser.
--}}
@props(['hidden' => false, 'storageKey' => null])
<div {{ $attributes->class(['kl-amounts']) }} data-kl-amounts="{{ $storageKey }}" @if ($hidden) data-kl-amounts-hidden @endif>{{ $slot }}</div>
