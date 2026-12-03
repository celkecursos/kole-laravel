{{-- kole-react demo/pages/solutions/clms/Student.tsx (LessonPage): the lesson list hides and shows in the browser (remembered) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $e = C::enrollment();
    $current = C::state('current');
    $ids = C::lessonIds();
    $i = array_search($current, $ids, true);
    $prev = $ids[$i - 1] ?? null;
    $next = $ids[$i + 1] ?? null;
    $ofLesson = array_values(array_filter(C::state('questions'), fn ($q) => ($q['lesson'] ?? null) === $current));
    $asking = $errors->ask->any();
    $material = C::MATERIALS[$current] ?? [];
@endphp
<x-clms.layout :title="$x($current)">
    <div class="demo-stack">
        <x-kole::page-header :title="$x($current)" icon="play" breadcrumb>
            <x-slot:actions><x-kole::button :label="$x('classForum')" icon="message-square" appearance="outline" severity="secondary" :href="C::url('/student/forum')" /></x-slot:actions>
            {{ C::course($e) }} · {{ $x('lessonOf', ['n' => $i + 1, 'total' => count($ids)]) }} · {{ C::minutesOf($current) }} min
        </x-kole::page-header>

        <div class="clms-lesson-layout" data-wb-lesson-layout>
            <div class="clms-lesson-main">
                <div class="clms-lesson-bar">
                    <x-kole::button :label="$x('previous')" icon="arrow-left" appearance="outline" severity="secondary" size="small" :disabled="! $prev"
                                    :href="$prev ? C::url('/student/lesson/open/'.$prev) : null" />
                    <div class="clms-lesson-bar-mid">
                        <x-kole::button :label="$x('hideLessons')" icon="panel-right" appearance="text" severity="secondary" size="small"
                                        aria-expanded="true" aria-controls="clms-lesson-side" data-wb-lesson-toggle
                                        data-hide="{{ $x('hideLessons') }}" data-show="{{ $x('showLessons') }}" />
                    </div>
                    <x-kole::button :label="$x('next')" icon="arrow-right" icon-position="right" size="small" :disabled="! $next"
                                    :href="$next ? C::url('/student/lesson/open/'.$next) : null" />
                </div>
                @if (in_array($current, C::VIMEO_LESSONS, true))
                    <x-kole::video-player provider="vimeo" :title="$x($current)" src="/workbench-assets/media/vimeo-player.html"
                                          :resume-key="'clms-'.$current" data-wb-video-done="{{ url(C::url('/student/lesson/done')) }}" />
                @else
                    <x-kole::video-player :title="$x($current)" src="/workbench-assets/media/video-sample.mp4" poster="/workbench-assets/media/video-sample.jpg"
                                          :resume-key="'clms-'.$current" data-wb-video-done="{{ url(C::url('/student/lesson/done')) }}" />
                @endif
                @if (! empty($material['source']) || ! empty($material['links']))
                    <section class="clms-materials" aria-labelledby="clms-materials-title">
                        <h2 class="clms-materials-title" id="clms-materials-title">{{ $x('materials') }}</h2>
                        <div class="clms-materials-list">
                            @if (! empty($material['source']))
                                <button type="button" class="clms-material" data-kl-toast="{{ json_encode(['severity' => 'info', 'title' => $x('downloadStarted'), 'detail' => $x($current).'.zip'], JSON_UNESCAPED_UNICODE) }}">
                                    <span class="clms-material-icon" aria-hidden="true"><x-kole::icon name="download" /></span>
                                    <span class="clms-material-text"><strong>{{ $x('sourceCode') }}</strong><small>{{ $x('sourceCodeText') }}</small></span>
                                </button>
                            @endif
                            @foreach ($material['links'] ?? [] as $id)
                                @php $l = C::LINKS[$id]; @endphp
                                <a class="clms-material" href="{{ $l['href'] }}" target="_blank" rel="noopener noreferrer">
                                    <span class="clms-material-icon" aria-hidden="true"><x-kole::icon :name="$l['icon']" /></span>
                                    <span class="clms-material-text">
                                        <strong>{{ $x($l['title']) }}@if (! empty($l['partner']))<x-kole::badge color="accent" appearance="soft" format="pill" :label="$x('partner')" />@endif</strong>
                                        <small>{{ isset($l['text']) ? $x($l['text']) : $l['host'] }}</small>
                                    </span>
                                    <x-kole::icon name="external-link" class="clms-material-out" />
                                    <span class="kl-sr">({{ $x('opensNewTab') }})</span>
                                </a>
                            @endforeach
                        </div>
                    </section>
                @endif
            </div>
            <div class="clms-lesson-side" id="clms-lesson-side">
                <x-kole::lesson-list :modules="C::modules()" :current="$current" />
            </div>
        </div>

        <x-kole::card :title="$x('lessonForum')">
            <x-slot:tools><x-kole::button :label="$x('askQuestion')" icon="plus" size="small" data-kl-open="clms-ask" /></x-slot:tools>
            <x-kole::qa-list :questions="C::qa($ofLesson)" :default-expanded="array_slice(array_column($ofLesson, 'id'), 0, 1)" :answer-action="url(C::url('/student/answer'))">
                <x-slot:emptyAction><x-kole::button :label="$x('askQuestion')" icon="plus" data-kl-open="clms-ask" /></x-slot:emptyAction>
            </x-kole::qa-list>
        </x-kole::card>

        <x-kole::dialog id="clms-ask" :title="$x('askQuestion')" :subtitle="$x($current)" icon="message-square" size="medium" :open="$asking">
            <form id="clms-ask-form" class="clms-form" method="POST" action="{{ url(C::url('/student/ask')) }}" enctype="multipart/form-data" novalidate>
                @csrf
                <input type="hidden" name="lesson" value="{{ $current }}">
                <x-kole::text-field name="title" :label="$x('questionTitle')" required autofocus bag="ask" />
                <x-kole::textarea-field name="text" :label="$x('question')" required rows="4" bag="ask" />
                <x-kole::attachment-field name="attachments" :label="$x('attachFile')" accept="image/*,.pdf,.zip" :max-size="5 * 1024 * 1024" />
            </form>
            <x-slot:footer>
                <x-kole::button :label="$x('cancel')" severity="secondary" appearance="outline" data-kl-close />
                <x-kole::button type="submit" form="clms-ask-form" :label="$x('sendQuestion')" icon="send" />
            </x-slot:footer>
        </x-kole::dialog>
    </div>
</x-clms.layout>
