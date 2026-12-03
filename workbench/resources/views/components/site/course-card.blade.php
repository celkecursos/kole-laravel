{{-- A course of the template website's catalog (kole-react demo/pages/site/SiteCourses.tsx CourseCard). --}}
@props(['course'])
@php $x = fn (string $k, array $v = []) => t('pages.siteCourses.texts.'.$k, $v); @endphp
<x-kole::content-card href="/site/courses/course" :title="$x('c'.$course['n'])" :summary="$x('s'.$course['n'])">
    <x-slot:media><x-site.img :legend="$x($course['category'])" ratio="16 / 9" /></x-slot:media>
    <x-slot:tags>
        <x-kole::badge color="primary" appearance="soft" format="pill" :label="$x($course['category'])" />
        @if ($course['popular'])
            <x-kole::badge color="accent" format="pill" :label="$x('mostWantedBadge')" />
        @endif
    </x-slot:tags>
    <x-slot:footer>{{ $x($course['level']) }} · {{ $x('hoursLessons', ['hours' => $course['hours'], 'lessons' => $course['lessons']]) }}</x-slot:footer>
</x-kole::content-card>
