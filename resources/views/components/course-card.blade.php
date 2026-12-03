{{--
    A course of the student area (same as kole-react's CourseCard): cover, title, progress of
    the lessons and the button to watch.

    <x-kole::course-card title="Laravel do zero" subtitle="Turma 3" :image="$course->cover"
                         :progress="['done' => 12, 'total' => 40]" :href="route('courses.show', $course)" />

    `badge`: ['label' => 'Gratuito', 'color' => 'success'] over the cover. Without `image`, a tile
    with the title's initials. `actionLabel` replaces "Ver aulas" / "Continuar" / "Concluído".
    `muted`: course no longer available (faded, secondary button). Slot `actions`: small menu over
    the cover (e.g. a dropdown-menu). Without `href` the button is a <button>; attributes that
    start with `button-` go to it (button-data-course="12" → data-course="12").
--}}
@props([
    'title',
    'subtitle' => null,
    'image' => null,
    'badge' => null,
    'progress' => null,
    'href' => null,
    'actionLabel' => null,
    'muted' => false,
])
@php
    $done = $progress ? min((int) ($progress['done'] ?? 0), (int) ($progress['total'] ?? 0)) : 0;
    $total = $progress ? (int) ($progress['total'] ?? 0) : 0;
    $completed = $progress && $total > 0 && $done >= $total;
    $started = $progress && $done > 0;
    $label = $actionLabel ?? __('kole::messages.courseCard.'.($completed ? 'completed' : ($started ? 'continue' : 'open')));
    $progressText = __('kole::messages.courseCard.progress', ['done' => $done, 'total' => $total]);
    $words = array_values(array_filter(preg_split('/\s+/u', trim($title)), fn ($w) => mb_strlen($w) > 2));
    $initials = implode('', array_map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)), array_slice($words, 0, 2))) ?: mb_strtoupper(mb_substr($title, 0, 2));
    $buttonClass = 'kl-btn kl-btn--block '.($muted || $completed ? 'kl-btn--outline kl-btn--secondary' : 'kl-btn--solid');
    $buttonAttributes = new \Illuminate\View\ComponentAttributeBag(
        collect($attributes->whereStartsWith('button-')->getAttributes())->mapWithKeys(fn ($v, $k) => [substr($k, 7) => $v])->all()
    );
    $icon = \Celke\Kole\Icons::svg($completed ? 'circle-check' : 'play');
    $image = \Celke\Kole\Url::image($image);
@endphp
<article {{ $attributes->whereDoesntStartWith('button-')->class(['kl-course-card', 'is-muted' => $muted]) }}>
    <div class="kl-course-card-media">
        @if ($image)
            <img src="{{ $image }}" alt="" loading="lazy">
        @else
            <span class="kl-course-card-tile" aria-hidden="true">{{ $initials }}</span>
        @endif
        @if ($badge)
            <x-kole::badge class="kl-course-card-badge" :color="$badge['color'] ?? 'primary'" appearance="solid" format="pill" :label="$badge['label'] ?? ''" />
        @endif
        @isset($actions)
            <div class="kl-course-card-actions">{{ $actions }}</div>
        @endisset
    </div>
    <div class="kl-course-card-body">
        @if ($subtitle)
            <p class="kl-course-card-subtitle">{{ $subtitle }}</p>
        @endif
        <h3 class="kl-course-card-title">{{ $title }}</h3>
        @if ($progress)
            <div class="kl-course-card-progress">
                <x-kole::progress :value="$total ? ($done / $total) * 100 : 0" height="xs" :color="$completed ? 'success' : 'primary'" :label="$progressText" />
                <span>{{ $progressText }}</span>
            </div>
        @endif
        @if ($href)
            <a class="{{ $buttonClass }}" href="{{ \Celke\Kole\Url::link($href) }}">{!! $icon !!}{{ $label }}</a>
        @else
            <button type="button" class="{{ $buttonClass }}" {{ $buttonAttributes }}>{!! $icon !!}{{ $label }}</button>
        @endif
    </div>
</article>
