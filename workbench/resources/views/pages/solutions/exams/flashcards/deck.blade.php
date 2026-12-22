{{-- kole-react demo/pages/solutions/exams/Flashcards.tsx (DeckPage): the study card and the subdecks --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $deck = E::MY_DECKS[0];
    $due = E::due();
    $toast = fn (string $title) => ['data-kl-toast' => json_encode(['severity' => 'info', 'title' => $title], JSON_UNESCAPED_UNICODE)];
@endphp
<x-layouts.demo :title="$x($deck['title'])">
    <div class="demo-stack">
        <x-kole::page-header :title="$x($deck['title'])" icon="layers" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('add')" icon="circle-plus" severity="success" :data-kl-toast="$toast($x('add'))['data-kl-toast']" />
                <x-kole::button :label="$x('subdeck')" icon="folder" severity="success" appearance="outline" :data-kl-toast="$toast($x('subdeck'))['data-kl-toast']" />
                <x-kole::button :label="$x('statistics')" icon="chart-column" severity="info" :href="E::url('/flashcards/statistics')" />
                <x-kole::dropdown-menu :label="$x('more')" align="end" :items="[
                    ['id' => 'edit', 'label' => $x('editCard'), 'icon' => 'pencil', 'attributes' => $toast($x('editCard'))],
                    ['id' => 'settings', 'label' => $x('editDeck'), 'icon' => 'settings', 'attributes' => $toast($x('editDeck'))],
                    ['id' => 'remove', 'label' => $x('removeCard'), 'icon' => 'trash-2', 'destructive' => true, 'attributes' => ['data-exams-remove-card' => true]],
                ]" />
                <x-kole::button :label="$x('back')" icon="arrow-left" appearance="outline" severity="secondary" :href="E::url('/flashcards')" />
            </x-slot:actions>
            {{ E::xp('dueToday', $due, ['total' => $deck['cards']]) }}
        </x-kole::page-header>
        {{-- "Remover flashcard" of the menu: a confirmation, then this form --}}
        <form id="exams-remove-card" method="POST" action="{{ url(E::url('/flashcards/remove')) }}" hidden
              data-kl-confirm="{{ $x('removeCardText') }}" data-kl-confirm-title="{{ $x('removeCardTitle') }}" data-kl-confirm-label="{{ $x('removeCard') }}" data-kl-confirm-severity="danger">@csrf</form>

        @component('pages.solutions.exams._study-card', ['done' => $due === 0, 'doneText' => $x('deckDone')])
            @slot('doneAction')
                <form method="POST" action="{{ url(E::url('/flashcards/restart')) }}">@csrf
                    <x-kole::button type="submit" :label="$x('studyAgain')" icon="rotate-ccw" appearance="outline" severity="secondary" />
                </form>
            @endslot
        @endcomponent

        <x-kole::card :title="$x('subdecks2')" :subtitle="$x('subdecksText')" no-body-padding>
            <x-kole::list variant="no-border" :label="$x('subdecks2')">
                @foreach (E::SUBDECKS as $s)
                    <x-kole::list-item :icon="isset($s['locked']) ? 'lock' : 'layers'" :color="isset($s['locked']) ? 'warning' : null" :title="$x($s['title'])"
                                       :href="E::url(isset($s['locked']) ? '/plan' : '/flashcards/deck')">
                        {{ E::xp('cards', $s['cards']) }}{{ isset($s['locked']) ? ' · '.$x('requiresPlan', ['plan' => $s['locked']]) : ($s['due'] ? ' · '.E::xp('pending', $s['due']) : '') }}
                        <x-slot:end>{!! \Celke\Kole\Icons::svg('chevron-right') !!}</x-slot:end>
                    </x-kole::list-item>
                @endforeach
            </x-kole::list>
        </x-kole::card>
    </div>
</x-layouts.demo>
