{{--
    The lessons of a course by module (same as kole-react's LessonList): watched, current and
    pending, with each module's progress. The modules open and close in the browser.

    <x-kole::lesson-list :modules="$modules" :current="$lesson->id" />

    `modules`: [['id' => 'm1', 'title' => 'Introdução', 'lessons' => [
        ['id' => 'a1', 'title' => 'Apresentação', 'duration' => '4 min', 'watched' => true, 'href' => '/aula/a1', 'tag' => 'Grátis'], …]], …]
    `current`: id of the lesson being watched (highlighted; its module opens).
    `defaultOpen`: current (default), all or none.
    `toggleAction`: URL that receives POST `lesson` + `watched` (1/0) from the "mark as watched"
    button of each lesson; without it, there's no button.
    `action` of a lesson: a button of its own at the end of the line (e.g. reset its views):
    ['label' => 'Zerar visualizações', 'icon' => 'rotate-ccw', 'destructive' => true,
     'attributes' => ['data-kl-confirm' => '…', …]] — the label is the tooltip and accessible name.
--}}
@props([
    'modules' => [],
    'current' => null,
    'defaultOpen' => 'current',
    'toggleAction' => null,
    'label' => null,
])
@php
    $base = 'kl-lessons-'.substr(md5(json_encode(array_column($modules, 'id')).$current), 0, 8);
    $currentModule = null;
    foreach ($modules as $m) {
        foreach ($m['lessons'] ?? [] as $l) {
            if ($current !== null && (string) ($l['id'] ?? '') === (string) $current) {
                $currentModule = $m['id'];
            }
        }
    }
    $openIds = match ($defaultOpen) {
        'all' => array_column($modules, 'id'),
        'none' => [],
        default => [$currentModule ?? ($modules[0]['id'] ?? null)],
    };
    $number = 0;
@endphp
<nav {{ $attributes->class(['kl-lessons']) }} aria-label="{{ $label ?? __('kole::messages.lessonList.label') }}">
    @foreach ($modules as $m)
        @php
            $lessons = $m['lessons'] ?? [];
            $done = count(array_filter($lessons, fn ($l) => ! empty($l['watched'])));
            $isOpen = in_array($m['id'], $openIds, true);
            $panelId = $base.'-'.$m['id'];
        @endphp
        <section @class(['kl-lessons-module', 'is-open' => $isOpen])>
            <h3 class="kl-lessons-module-head">
                <button type="button" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" aria-controls="{{ $panelId }}" data-kl-lessons-toggle>
                    <span class="kl-lessons-module-text">
                        <span class="kl-lessons-module-title">{{ $m['title'] }}</span>
                        <span class="kl-lessons-module-progress">{{ __('kole::messages.lessonList.moduleProgress', ['done' => $done, 'total' => count($lessons)]) }}</span>
                    </span>
                    {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-lessons-chevron') !!}
                </button>
            </h3>
            <ol class="kl-lessons-list" id="{{ $panelId }}" @unless ($isOpen) hidden @endunless>
                @foreach ($lessons as $l)
                    @php
                        $number++;
                        $isCurrent = $current !== null && (string) ($l['id'] ?? '') === (string) $current;
                        $watched = ! empty($l['watched']);
                    @endphp
                    <li @class(['kl-lessons-item', 'is-current' => $isCurrent])>
                        @if (! empty($l['href']))
                            <a class="kl-lessons-link" href="{{ \Celke\Kole\Url::link($l['href']) }}" @if ($isCurrent) aria-current="step" @endif>
                        @else
                            <button type="button" class="kl-lessons-link" data-lesson="{{ $l['id'] ?? '' }}" @if ($isCurrent) aria-current="step" @endif>
                        @endif
                            <span @class(['kl-lessons-mark', 'is-watched' => $watched, 'is-current' => $isCurrent]) aria-hidden="true">@if ($isCurrent){!! \Celke\Kole\Icons::svg('play') !!}@elseif ($watched){!! \Celke\Kole\Icons::svg('check') !!}@else{{ $number }}@endif</span>
                            <span class="kl-lessons-text">
                                <span class="kl-lessons-title">{{ $l['title'] }}</span>
                                @if ($isCurrent)
                                    <span class="kl-lessons-now">{{ __('kole::messages.lessonList.current') }}</span>
                                @elseif ($watched)
                                    <span class="kl-sr">{{ __('kole::messages.lessonList.watched') }}</span>
                                @endif
                            </span>
                            @if (! empty($l['tag']))
                                <span class="kl-lessons-tag">{{ $l['tag'] }}</span>
                            @endif
                            @if (! empty($l['duration']))
                                <span class="kl-lessons-duration">{{ $l['duration'] }}</span>
                            @endif
                        @if (! empty($l['href']))
                            </a>
                        @else
                            </button>
                        @endif
                        @if ($toggleAction)
                            <form method="POST" action="{{ \Celke\Kole\Url::link($toggleAction) }}" class="kl-lessons-toggle-form">
                                @csrf
                                <input type="hidden" name="lesson" value="{{ $l['id'] ?? '' }}">
                                <input type="hidden" name="watched" value="{{ $watched ? 0 : 1 }}">
                                <button type="submit" @class(['kl-lessons-toggle', 'is-on' => $watched]) aria-pressed="{{ $watched ? 'true' : 'false' }}"
                                        aria-label="{{ __('kole::messages.lessonList.'.($watched ? 'markNotWatched' : 'markWatched'), ['title' => $l['title']]) }}">
                                    {!! \Celke\Kole\Icons::svg('circle-check') !!}
                                </button>
                            </form>
                        @endif
                        @if (! empty($l['action']['label']))
                            @php $action = $l['action']; @endphp
                            <button type="button" {{ \Celke\Kole\Attributes::bag((array) ($action['attributes'] ?? []))->class(['kl-lessons-toggle', 'kl-lessons-action', 'is-destructive' => ! empty($action['destructive'])]) }}
                                    aria-label="{{ $action['label'] }}" data-kl-tooltip="{{ $action['label'] }}">
                                {!! \Celke\Kole\Icons::svg($action['icon'] ?? 'ellipsis') !!}
                            </button>
                        @endif
                    </li>
                @endforeach
            </ol>
        </section>
    @endforeach
</nav>
