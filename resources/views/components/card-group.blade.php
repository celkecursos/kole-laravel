{{-- Cards joined in a single strip, with a shared border: <x-kole::card-group> <x-kole::card …/> … </x-kole::card-group> --}}
<div {{ $attributes->class(['kl-group-cards']) }}>{{ $slot }}</div>
