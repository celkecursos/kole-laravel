{{--
    Questions and answers of a lesson or a forum (same as kole-react's QaList): question, the
    answers (instructor marked) and the reply box.

    <x-kole::qa-list :questions="$questions" :answer-action="route('forum.answers.store')" />

    `questions`: [['id' => 7, 'title' => '…', 'text' => '…', 'author' => ['name' => 'Ana', 'photo' => null],
        'date' => $q->created_at, 'instructor' => false, 'attachments' => [['name' => 'erro.png', 'href' => '…']],
        'answers' => [[ same keys, without title ]]], …]
    `date`: Carbon/DateTime (shown as "2 days ago") or a ready text. `text` is escaped; for HTML
    already sanitized by the app, pass an Illuminate\Support\HtmlString.
    `answerAction`: shows "Responder"; the box posts `question` (id) and `text` to it. A question's
    own `answerAction` key wins (e.g. a route with the question in the path). `answerField` renames
    `text` (e.g. "content"). `answerFile`: the answer can carry one file, posted as `file` (rename
    with `answerFileName`) in a multipart form; pass the input's `accept` (or true for any file).
    `defaultExpanded`: ids of the questions that start with the answers open.
    `instructorLabel` replaces "Professor". Empty list: `emptyTitle` + slot `emptyAction`.
--}}
@props([
    'questions' => [],
    'answerAction' => null,
    'answerField' => 'text',
    'answerFile' => null,
    'answerFileName' => 'file',
    'defaultExpanded' => [],
    'instructorLabel' => null,
    'emptyTitle' => null,
    'label' => null,
])
@php
    $badge = $instructorLabel ?? __('kole::messages.qaList.instructor');
    $when = function ($date) {
        if ($date instanceof \DateTimeInterface) {
            return '<time datetime="'.e(\Illuminate\Support\Carbon::instance($date)->toIso8601ZuluString('millisecond')).'">'.e(\Celke\Kole\Text::relativeTime($date)).'</time>';
        }

        return '<span>'.e((string) $date).'</span>';
    };
    $expanded = array_map('strval', (array) $defaultExpanded);
@endphp
@if (! count($questions))
    <div {{ $attributes->class(['kl-qa']) }} aria-label="{{ $label ?? __('kole::messages.qaList.label') }}">
        <x-kole::empty-state :title="$emptyTitle ?? __('kole::messages.qaList.empty')" icon="message-circle">{{ $emptyAction ?? '' }}</x-kole::empty-state>
    </div>
@else
<ul {{ $attributes->class(['kl-qa']) }} aria-label="{{ $label ?? __('kole::messages.qaList.label') }}" data-kl-qa>
    @foreach ($questions as $q)
        @php
            $answers = $q['answers'] ?? [];
            $open = in_array((string) $q['id'], $expanded, true);
            $answered = count($answers) > 0;
            $listId = 'kl-qa-'.md5((string) $q['id']).'-answers';
            $action = $q['answerAction'] ?? $answerAction;
        @endphp
        <li class="kl-qa-item" data-kl-qa-item>
            @include('kole::partials.qa-post', ['post' => $q, 'badge' => $badge, 'when' => $when, 'title' => $q['title'] ?? ''])
            <div class="kl-qa-actions">
                <x-kole::badge :color="$answered ? 'success' : 'warning'" appearance="soft" format="pill" size="small" :label="__('kole::messages.qaList.'.($answered ? 'answered' : 'unanswered'))" />
                @if ($answered)
                    <button type="button" class="kl-qa-link" aria-expanded="{{ $open ? 'true' : 'false' }}" aria-controls="{{ $listId }}" data-kl-qa-toggle
                            data-show="{{ trans_choice('kole::messages.qaList.answers', count($answers), ['n' => count($answers)]) }}" data-hide="{{ __('kole::messages.qaList.hideAnswers') }}">
                        <span data-kl-qa-icon="down" @if ($open) hidden @endif>{!! \Celke\Kole\Icons::svg('chevron-down') !!}</span>
                        <span data-kl-qa-icon="up" @unless ($open) hidden @endunless>{!! \Celke\Kole\Icons::svg('chevron-up') !!}</span>
                        <span data-kl-qa-label>{{ $open ? __('kole::messages.qaList.hideAnswers') : trans_choice('kole::messages.qaList.answers', count($answers), ['n' => count($answers)]) }}</span>
                    </button>
                @endif
                @if ($action)
                    <button type="button" class="kl-qa-link" data-kl-qa-reply>
                        {!! \Celke\Kole\Icons::svg('message-circle') !!}{{ __('kole::messages.qaList.answer') }}
                    </button>
                @endif
            </div>
            @if ($answered)
                <ul class="kl-qa-answers" id="{{ $listId }}" @unless ($open) hidden @endunless>
                    @foreach ($answers as $a)
                        <li @class(['kl-qa-answer', 'is-instructor' => ! empty($a['instructor'])])>
                            @include('kole::partials.qa-post', ['post' => $a, 'badge' => $badge, 'when' => $when, 'title' => null])
                        </li>
                    @endforeach
                </ul>
            @endif
            @if ($action)
                <form class="kl-qa-reply" method="POST" action="{{ \Celke\Kole\Url::link($action) }}" hidden data-kl-qa-form @if ($answerFile) enctype="multipart/form-data" @endif>
                    @csrf
                    <input type="hidden" name="question" value="{{ $q['id'] }}">
                    <x-kole::textarea-field :name="$answerField" :id="'kl-qa-'.md5((string) $q['id']).'-text'" :label="__('kole::messages.qaList.yourAnswer')" rows="3" :counter="false" required />
                    @if ($answerFile)
                        <label class="kl-qa-attach">
                            <span>{{ __('kole::messages.qaList.attach') }}</span>
                            <input type="file" class="kl-qa-file" name="{{ $answerFileName }}" @if (is_string($answerFile)) accept="{{ $answerFile }}" @endif>
                        </label>
                    @endif
                    <div class="kl-qa-reply-actions">
                        <x-kole::button :label="__('kole::messages.qaList.cancel')" severity="secondary" appearance="text" size="small" data-kl-qa-cancel />
                        <x-kole::button type="submit" :label="__('kole::messages.qaList.send')" icon="send" size="small" disabled />
                    </div>
                </form>
            @endif
        </li>
    @endforeach
</ul>
@endif
