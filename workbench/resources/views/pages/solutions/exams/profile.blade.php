{{-- kole-react demo/pages/solutions/exams/Account.tsx (Profile): the candidate's card, latest exams and decks --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $c = E::CANDIDATE;
    $myExams = E::state('myExams');
    $toast = fn (string $title) => json_encode(['severity' => 'info', 'title' => $title], JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="$x('myProfile')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('myProfile')" icon="user" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('edit')" icon="pencil" severity="warning" :data-kl-toast="$toast($x('edit'))" />
            </x-slot:actions>
        </x-kole::page-header>
        <div class="exams-profile">
            <x-kole::card class="exams-profile-card">
                <div class="exams-photo">
                    <x-kole::avatar :name="$c['name']" size="6rem" />
                    <button type="button" class="exams-photo-edit" aria-label="{{ $x('editPhoto') }}" title="{{ $x('editPhoto') }}" data-kl-toast="{{ $toast($x('editPhoto')) }}">{!! \Celke\Kole\Icons::svg('camera') !!}</button>
                </div>
                <h2>{{ $c['name'] }} <x-kole::badge color="success" appearance="soft" format="pill" size="small" icon="circle-check" :label="$x('verified')" /></h2>
                <p class="exams-reviews"><strong>{{ E::number($c['reviews']) }}</strong> {{ E::xp('cardReviews', $c['reviews']) }}</p>
                <h3>{{ $x('aboutMe') }}</h3>
                <div class="exams-about">
                    <x-kole::details :label="$x('alias')" :value="$c['alias']" layout="row" />
                    <x-kole::details :label="$x('email')" :value="$c['email']" layout="row" />
                    <x-kole::details label="CPF" :value="$x('notInformed')" layout="row" />
                </div>
            </x-kole::card>
            <div class="demo-stack">
                <x-kole::card :title="$x('myLatestExams')" no-body-padding>
                    <x-kole::list variant="no-border" :label="$x('myLatestExams')">
                        @foreach (array_slice($myExams, 0, 2) as $p)
                            <x-kole::list-item icon="file-text" :title="E::label($p['role'], 'role')" :href="E::url('/ranking')">{{ $p['exam'] }}</x-kole::list-item>
                        @endforeach
                    </x-kole::list>
                    @if (count($myExams) > 2)
                        <div class="exams-card-actions">
                            <x-kole::button :label="$x('seeMyExams', ['n' => count($myExams)])" icon="list" appearance="outline" severity="secondary" size="small" :href="E::url('/my-exams')" />
                        </div>
                    @endif
                </x-kole::card>
                <x-kole::card :title="$x('myLatestDecks')" no-body-padding>
                    <x-kole::list variant="no-border" :label="$x('myLatestDecks')">
                        @foreach (array_slice(E::MY_DECKS, 0, 2) as $d)
                            <x-kole::list-item icon="layers" :title="$x($d['title'])" :href="E::url('/flashcards/deck')">{{ E::xp('cards', $d['cards']) }}</x-kole::list-item>
                        @endforeach
                    </x-kole::list>
                    <div class="exams-card-actions">
                        <x-kole::button :label="$x('seeMyDecks', ['n' => count(E::MY_DECKS)])" icon="list" appearance="outline" severity="secondary" size="small" :href="E::url('/flashcards')" />
                    </div>
                </x-kole::card>
            </div>
        </div>
    </div>
</x-layouts.demo>
