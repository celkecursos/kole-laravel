{{-- A news item of the public exams listing (kole-react SiteExams.tsx NewsRow): region, city and date above, openings on the right. --}}
@props(['news'])
@php $x = fn (string $k, array $v = []) => t('pages.siteExams.texts.'.$k, $v); @endphp
<x-kole::content-card format="row" :level="2" href="/site/exams/article" :title="$x('n'.$news['n'])" :summary="$x('s'.$news['n'])">
    <x-slot:tags>
        <x-kole::badge color="primary" appearance="soft" format="pill" :label="$x($news['region'])" />
        @if ($news['city'])
            <x-kole::badge color="neutral" appearance="soft" format="pill" :label="$news['city']" />
        @endif
        <span>{{ $news['date'] }}</span>
    </x-slot:tags>
    @if ($news['vacancies'] > 0)
        <x-slot:aside>
            <b class="demo-exam-n">{{ number_format($news['vacancies'], 0, ',', '.') }}</b>
            <span class="demo-exam-n-label">{{ $x('vacancies') }}</span>
        </x-slot:aside>
    @endif
</x-kole::content-card>
