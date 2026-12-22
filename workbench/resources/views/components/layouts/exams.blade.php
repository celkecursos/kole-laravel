{{-- Frame of the public exams website (Site > Concursos): the template's, with its own menu. --}}
@props(['title' => null])
<x-layouts.site :title="$title" :nav="\Workbench\App\Docs\DemoSite::examsNav()" home="/site/exams">
    {{ $slot }}
</x-layouts.site>
