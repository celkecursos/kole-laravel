{{--
    Session header of the home page (in place of the page-header): photo, full date, greeting by
    time of day, role · unit and last access. The slot holds the page actions.

    <x-kole::welcome :name="$user->name" role="Gerente comercial" initials="RH" :last-access="$user->last_login_at">
        <x-kole::button label="Novo cadastro" icon="plus" :href="route('people.create')" />
    </x-kole::welcome>
--}}
@props(['name' => '', 'role' => null, 'initials' => null, 'photo' => null, 'lastAccess' => null, 'now' => null])
@php
    $roleLine = implode(' · ', array_filter([$role, $initials]));
    $access = \Celke\Kole\Format::date($lastAccess);
    $firstName = explode(' ', \Celke\Kole\Format::shortName($name))[0] ?? '';
@endphp
<header {{ $attributes->class(['kl-welcome']) }}>
    <x-kole::avatar :name="$name" :photo="$photo" tone="dark" size="3.5rem" />
    <div class="kl-welcome-text">
        <span class="kl-welcome-date">{{ \Celke\Kole\Format::fullDate($now ?? 'now') }}</span>
        <h1 class="kl-welcome-greeting">{{ \Celke\Kole\Format::greeting($now) }}, {{ $firstName }}</h1>
        @if ($roleLine)<span class="kl-welcome-role">{{ $roleLine }}</span>@endif
        @if ($access)
            <span class="kl-welcome-access">{!! \Celke\Kole\Icons::svg('clock') !!}{{ __('kole::messages.welcome.lastAccess', ['date' => $access->isoFormat(['en' => 'M/D/YY', 'es' => 'D/M/YY'][\Celke\Kole\Language::current()] ?? 'L'), 'time' => $access->isoFormat('LT')]) }}</span>
        @endif
    </div>
    @if ($slot->isNotEmpty())<div class="kl-welcome-actions">{{ $slot }}</div>@endif
</header>
