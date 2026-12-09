{{-- kole-react demo/pages/solutions/exams/Flashcards.tsx (Decks): the search of the public decks is in the address (?q= &page=), the favorites go to the session --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $favorites = E::state('favorites');
    $q = trim((string) request('q', ''));
    $publicList = collect(E::PUBLIC_DECKS)->filter(fn ($d) => E::matches($x($d['title']), $q))->values();
    $favoriteList = array_filter(E::PUBLIC_DECKS, fn ($d) => in_array($d['id'], $favorites, true));
    $page = max(1, (int) request('page', 1));
    $paginator = new \Illuminate\Pagination\LengthAwarePaginator($publicList->forPage($page, 5)->values(), $publicList->count(), 5, $page, ['path' => request()->url(), 'query' => request()->query()]);
    $toast = fn (string $title) => json_encode(['severity' => 'info', 'title' => $title], JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="$x('myFlashcards')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('myFlashcards')" icon="layers" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('review')" icon="rotate-ccw" :href="E::url('/flashcards/study')" />
                <x-kole::button :label="$x('newFlashcards')" icon="circle-plus" severity="success" :data-kl-toast="$toast($x('newFlashcards'))" />
                <x-kole::button :label="$x('importJson')" icon="upload" appearance="outline" severity="secondary" :data-kl-toast="$toast($x('importJson'))" />
            </x-slot:actions>
            {{ $x('remainingCards') }} <strong>180</strong>
        </x-kole::page-header>

        <x-kole::card :title="$x('myFlashcards')" no-body-padding>
            <x-kole::list variant="no-border" :label="$x('myFlashcards')">
                @foreach (E::MY_DECKS as $d)
                    <x-kole::list-item icon="layers" :title="$x($d['title'])" :href="E::url('/flashcards/deck')">
                        @include('pages.solutions.exams._deck-meta', ['deck' => $d])
                        <x-slot:end>{!! \Celke\Kole\Icons::svg('chevron-right') !!}</x-slot:end>
                    </x-kole::list-item>
                @endforeach
            </x-kole::list>
        </x-kole::card>

        <x-kole::card :title="$x('favoriteDecks')" no-body-padding>
            @if ($favoriteList)
                <x-kole::list variant="no-border" :label="$x('favoriteDecks')">
                    @foreach ($favoriteList as $d)
                        <x-kole::list-item icon="heart">
                            <x-slot:title><a class="exams-link" href="{{ url(E::url('/flashcards/deck')) }}">{{ $x($d['title']) }}</a></x-slot:title>
                            @include('pages.solutions.exams._deck-meta', ['deck' => $d])
                            <x-slot:end>@include('pages.solutions.exams._heart', ['deck' => $d, 'on' => true])</x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            @else
                <x-kole::empty-state :title="$x('noFavorites')" icon="heart" />
            @endif
        </x-kole::card>

        <x-kole::card :title="$x('publicDecks')" no-body-padding>
            <form class="exams-filter exams-filter--one" method="GET" action="{{ url(E::url('/flashcards')) }}">
                <x-kole::text-field name="q" :aria-label="$x('searchTitle')" :placeholder="$x('searchTitle')" :value="$q" />
                <div class="exams-filter-actions">
                    <x-kole::button type="submit" :label="$x('filter')" icon="search" />
                    <x-kole::button :label="$x('clear')" icon="x" appearance="outline" severity="secondary" :href="E::url('/flashcards')" />
                </div>
            </form>
            @if ($publicList->isNotEmpty())
                <x-kole::list variant="no-border" :label="$x('publicDecks')">
                    @foreach ($paginator as $d)
                        <x-kole::list-item icon="layers">
                            <x-slot:title><a class="exams-link" href="{{ url(E::url('/flashcards/deck')) }}">{{ $x($d['title']) }}</a></x-slot:title>
                            @include('pages.solutions.exams._deck-meta', ['deck' => $d])
                            <x-slot:end>@include('pages.solutions.exams._heart', ['deck' => $d, 'on' => in_array($d['id'], $favorites, true)])</x-slot:end>
                        </x-kole::list-item>
                    @endforeach
                </x-kole::list>
            @else
                <x-kole::empty-state :title="$x('noPublicDecks')" icon="layers" />
            @endif
            @if ($publicList->count() > 5)
                <x-kole::pagination :paginator="$paginator" embedded />
            @endif
        </x-kole::card>
    </div>
</x-layouts.demo>
