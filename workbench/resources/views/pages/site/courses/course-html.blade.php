{{-- kole-react demo/pages/site/CourseHtml.tsx (countdown): the course page written in HTML --}}
<x-layouts.site :title="t('pages.siteCourses.texts.c1')">
    @include('partials.course-html', ['countdown' => true])
</x-layouts.site>
