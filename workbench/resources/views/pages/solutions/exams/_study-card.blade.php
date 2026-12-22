{{-- The study card (kole-react Flashcards.tsx StudyCard): front → "Ver dica" → "Mostrar resposta" (turns, in the
     browser: workbench.js) → Errei/Difícil/Bom/Fácil (the server moves the queue on). Done: $doneText + the slot $doneAction. --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $card = E::card();
@endphp
@if ($done)
    <x-kole::card>
        <x-kole::empty-state :title="$doneText" icon="circle-check">{{ $doneAction }}</x-kole::empty-state>
    </x-kole::card>
@else
    <div class="exams-study" data-exams-study>
        <div class="exams-flip" data-exams-flip>
            <div class="exams-flip-inner">
                <section class="exams-face exams-face--front" aria-label="{{ $x('question') }}" data-exams-front>
                    <small>{{ $x('question') }}</small>
                    <p>{{ $x($card['front']) }}</p>
                    @isset($card['hint'])
                        <p class="exams-hint" data-exams-hint hidden><b>{{ $x('hint') }}</b> {{ $x($card['hint']) }}</p>
                    @endisset
                </section>
                <section class="exams-face exams-face--back" aria-hidden="true" aria-label="{{ $x('answer') }}" data-exams-back>
                    <small>{{ $x('answer') }}</small>
                    <p class="exams-face-q">{{ $x($card['front']) }}</p>
                    <p>{{ $x($card['back']) }}</p>
                </section>
            </div>
        </div>
        <div class="exams-study-actions" data-exams-ask>
            @isset($card['hint'])
                <x-kole::button :label="$x('seeHint')" icon="info" appearance="outline" severity="secondary" data-exams-show-hint />
            @endisset
            <x-kole::button :label="$x('showAnswer')" icon="eye" data-exams-show-answer />
        </div>
        <div class="exams-study-actions" data-exams-rate hidden>
            <form class="exams-ratings" role="group" aria-label="{{ $x('howWasIt') }}" method="POST" action="{{ url(E::url('/flashcards/study')) }}">
                @csrf
                @foreach (E::RATINGS as $r)
                    <button type="submit" name="rating" value="{{ $r['id'] }}" class="exams-rating is-{{ $r['severity'] }}">
                        <span>{{ $x($r['label']) }}</span>
                        <small>{{ $x($r['next']) }}</small>
                    </button>
                @endforeach
            </form>
            <x-kole::button :label="$x('suggestFix')" icon="pencil" appearance="text" severity="secondary" size="small"
                            :data-kl-toast="json_encode(['severity' => 'info', 'title' => $x('suggestFix'), 'detail' => $x($card['front'])], JSON_UNESCAPED_UNICODE)" />
        </div>
    </div>
@endif
