{{-- kole-react demo/pages/site/SiteExams.tsx (ExamsFlashcards): the tab is GET (?tab=); the hero card flips in workbench.js --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v);
    $tab = in_array(request('tab'), ['complete', 'previews'], true) ? request('tab') : 'all';
    $decks = array_filter(DemoSite::EXAM_DECKS, fn ($d) => $tab === 'all' || ($tab === 'previews') === $d['preview']);
@endphp
<x-layouts.exams :title="$x('flashcards')">
    <x-kole::hero-section :eyebrow="$x('flashcards')" :title="$x('flashTitle')" :description="$x('flashText')">
        <x-slot:aside>
            <div class="demo-exam-flash">
                <button type="button" class="demo-exam-flash-card" aria-pressed="false" data-wb-flashcard
                        aria-label="{{ $x('sampleCard') }} · {{ $x('question') }}"
                        data-label-question="{{ $x('sampleCard') }} · {{ $x('question') }}" data-label-answer="{{ $x('sampleCard') }} · {{ $x('answer') }}">
                    <span class="demo-exam-flash-top">
                        <span><span data-side="question">{{ $x('question') }}</span><span data-side="answer" hidden>{{ $x('answer') }}</span></span>
                        <span>{{ $x('constitutional') }} · 12/86</span>
                    </span>
                    <span class="demo-exam-flash-text"><span data-side="question">{{ $x('cardQuestion') }}</span><span data-side="answer" hidden>{{ $x('cardAnswer') }}</span></span>
                    <span class="demo-exam-flash-foot">
                        <span>{{ $x('tapToFlip') }}</span>
                        <span class="demo-exam-flash-bar" aria-hidden="true"><span style="width: 14%"></span></span>
                    </span>
                </button>
            </div>
        </x-slot:aside>
    </x-kole::hero-section>
    <x-kole::site-section spacing="wide" :label="$x('flashcards')">
        <div class="demo-stack">
            <div class="demo-exam-toolbar">
                <x-kole::pill-filter :label="$x('filterDecks')" :value="$tab" :options="[
                    ['value' => 'all', 'label' => $x('all'), 'href' => '/site/exams/flashcards'],
                    ['value' => 'complete', 'label' => $x('complete'), 'href' => '/site/exams/flashcards?tab=complete'],
                    ['value' => 'previews', 'label' => $x('previews'), 'href' => '/site/exams/flashcards?tab=previews'],
                ]" />
                <span>{{ $x('decksN', ['n' => count($decks)]) }}</span>
            </div>
            <div class="demo-site-grid demo-site-grid--260">
                @foreach ($decks as $d)
                    <x-kole::content-card class="demo-exam-deck" :title="$x('d'.$d['n'])" :summary="$x('byAuthor', ['name' => $d['author'] ?? $x('team').' '.tc('Sua Marca')])">
                        <x-slot:tags>
                            <span>{{ $x($d['module']) }}</span>
                            @if ($d['ai'])
                                <x-kole::badge color="primary" appearance="soft" format="pill" :label="$x('ai')" />
                            @endif
                            <x-kole::badge :color="$d['preview'] ? 'warning' : 'success'" appearance="soft" format="pill" :label="$x($d['preview'] ? 'previewBadge' : 'completeBadge')" />
                        </x-slot:tags>
                        <x-slot:footer>
                            <span>{{ $x('cardsN', ['n' => $d['cards']]) }}</span>
                            <x-kole::button :label="$x('study')" size="small" href="/login" />
                        </x-slot:footer>
                    </x-kole::content-card>
                @endforeach
            </div>
        </div>
    </x-kole::site-section>
</x-layouts.exams>
