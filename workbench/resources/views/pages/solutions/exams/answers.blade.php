{{-- kole-react demo/pages/solutions/exams/Candidate.tsx (Answers, evolucao's create + edit-answer): the side menu is in the address (?tab=info), the bubbles are radios sent with the form --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $tab = request('tab') === 'info' ? 'info' : 'sheet';
    $answers = E::state('answers');
    $modules = E::state('modules');
    $total = E::questionsTotal($modules);
    $filled = count(array_filter($answers));
    $start = 1;
@endphp
<x-layouts.demo :title="$x('answerSheet')">
    <x-kole::form :title="$x('answerSheet')" icon="list-checks" breadcrumb :action="url(E::url('/answers'))" :back="E::url('/ranking')" :save-label="$x('save')"
                  :menu="[
                      ['id' => 'info', 'label' => $x('basicInfo'), 'icon' => 'pencil', 'href' => E::url('/answers').'?tab=info'],
                      ['id' => 'sheet', 'label' => $x('sheetOf', ['exam' => $x('examMorning')]), 'icon' => 'list-checks', 'href' => E::url('/answers')],
                  ]"
                  :menu-title="$x('roleAnalyst')" :active-menu="$tab">
        <x-slot:actions>
            <x-kole::button :label="$x('ranking')" icon="eye" appearance="outline" severity="secondary" :href="E::url('/ranking')" />
        </x-slot:actions>
        <input type="hidden" name="section" value="{{ $tab }}">
        @if ($tab === 'info')
            <x-kole::form-section :legend="$x('basicInfo')" icon="pencil">
                <x-kole::text-field class="kl-col-2" name="tender" :label="$x('publicTender')" required :value="E::TENDER" readonly />
                <x-kole::text-field class="kl-col-2" name="role" :label="$x('role')" required :value="$x('roleAnalyst')" readonly />
                <x-kole::select-field name="stage" :label="$x('stage')" required :placeholder="$x('select')" value="s1" :options="['s1' => $x('stageObjective')]" />
                <x-kole::select-field name="competition" :label="$x('competition')" required :placeholder="$x('selectStageFirst')" value="ac"
                                      :options="array_column(array_map(fn ($c) => ['id' => $c['id'], 'label' => $x($c['name'])], E::COMPETITIONS), 'label', 'id')" />
                <x-kole::select-field name="exam" :label="$x('exam')" required :placeholder="$x('selectStageFirst')" value="e1" :options="['e1' => $x('examMorning')]" />
                <x-kole::select-field name="booklet" :label="$x('bookletType')" required :placeholder="$x('selectExamFirst')" value="b1"
                                      :options="['b1' => $x('bookletWhite'), 'b2' => $x('bookletYellow')]" />
                <x-kole::text-field class="kl-col-2" name="registration" :label="$x('registration')" required :placeholder="$x('registrationPh')" value="20260004571" />
            </x-kole::form-section>
        @else
            <x-kole::form-section :legend="$x('answerSheet')" icon="list-checks">
                <x-kole::alert class="kl-col-full" severity="info" :title="$x('sheetType')" :message="$x('sheetTypeText')" />
                <div class="kl-col-full exams-sheet-head" data-exams-sheet-head data-total="{{ $total }}" data-text="{{ $x('answeredOf', ['n' => '{n}', 'total' => $total]) }}">
                    <span data-exams-answered>{{ $x('answeredOf', ['n' => $filled, 'total' => $total]) }}</span>
                    <x-kole::progress :value="$filled / $total * 100" height="xs" :color="$filled === $total ? 'success' : 'primary'" :label="$x('answeredOf', ['n' => $filled, 'total' => $total])" />
                </div>
                @foreach ($modules as $m)
                    @php $first = $start; $start += $m['questions']; @endphp
                    <fieldset class="kl-col-full exams-sheet">
                        <legend>{{ E::label($m['name'], 'mod') }} <small>({{ $m['acronym'] }} · {{ $x('questionsRange', ['from' => $first, 'to' => $first + $m['questions'] - 1]) }})</small></legend>
                        <div class="exams-sheet-grid">
                            @for ($n = $first; $n < $first + $m['questions']; $n++)
                                <div class="exams-sheet-q" role="radiogroup" aria-label="{{ $x('questionN', ['n' => $n]) }}">
                                    <span class="exams-sheet-n">{{ $n }}</span>
                                    @foreach (['A', 'B', 'C', 'D', 'E'] as $l)
                                        <label class="exams-bubble">
                                            <input type="radio" name="q[{{ $n }}]" value="{{ $l }}" @checked(($answers[$n] ?? '') === $l)>
                                            <span>{{ $l }}</span>
                                        </label>
                                    @endforeach
                                    <button type="button" class="exams-sheet-clear" aria-label="{{ $x('clearQuestion', ['n' => $n]) }}" title="{{ $x('clearQuestion', ['n' => $n]) }}"
                                            data-exams-clear @disabled(empty($answers[$n]))>{!! \Celke\Kole\Icons::svg('x') !!}</button>
                                </div>
                            @endfor
                        </div>
                    </fieldset>
                @endforeach
            </x-kole::form-section>
        @endif
    </x-kole::form>
</x-layouts.demo>
