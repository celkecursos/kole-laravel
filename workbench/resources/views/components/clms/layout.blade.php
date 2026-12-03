{{--
    The CLMS solution's frame (kole-react's Clms.tsx): the system switcher (student area, admin,
    email, import, videos) in the bar, each system a link; "Site" opens the template website.
--}}
@props(['title'])
@php
    use Workbench\App\Docs\DemoClms as C;
@endphp
<x-layouts.demo :title="$title">
    <x-slot:context>
        <x-kole::context-switcher :label="C::x('switchSystem')" :value="C::systemOf(request()->path())"
                                  :options="array_map(fn ($s) => ['id' => $s['id'], 'name' => C::x($s['key']), 'description' => $s['desc'], 'icon' => $s['icon'], 'color' => $s['color'], 'href' => url(C::url($s['route']))], C::SYSTEMS)"
                                  :actions="[['id' => 'site', 'label' => C::x('sysSite'), 'icon' => 'globe', 'href' => url('/site')]]" />
    </x-slot:context>
    {{ $slot }}
</x-layouts.demo>
