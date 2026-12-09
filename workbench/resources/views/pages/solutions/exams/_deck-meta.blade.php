{{-- "48 cards · 3 subflashcards · Gerado com IA" (kole-react Flashcards.tsx DeckMeta) --}}
{{ \Workbench\App\Docs\DemoExams::deckMeta($deck) }}
@if (! empty($deck['ai']))
    · <x-kole::badge color="accent" appearance="soft" format="pill" size="small" icon="sparkles" :label="\Workbench\App\Docs\DemoExams::x('aiGenerated')" />
@endif
