{{-- the language goes to the session (?kl-language=en): the whole page comes back in it --}}
@php
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator(range(11, 20), 87, 10, 2, ['path' => request()->url()]);
@endphp
<div class="demo-stack">
    <x-kole::language-picker appearance="button" />
    <div class="demo-util">
        <code>Format::currency(1234.5)</code>
        <div class="demo-util-result">{{ \Celke\Kole\Format::currency(1234.5) }}</div>
        <code>Format::date(now()->subDays(3))->diffForHumans()</code>
        <div class="demo-util-result">{{ \Celke\Kole\Format::date(now()->subDays(3))->diffForHumans() }}</div>
    </div>
    <x-kole::period-navigator />
    <x-kole::pagination :paginator="$paginator" />
    <x-kole::table label="Nome" :empty="true">
        <x-slot:header><th scope="col">Nome</th></x-slot:header>
    </x-kole::table>
</div>
