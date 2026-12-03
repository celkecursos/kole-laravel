{{-- kole-react demo/pages/site/SiteCourses.tsx (FreeMaterial): the form POSTs; Laravel validates and comes back with the download --}}
@php
    use Workbench\App\Docs\DemoSite;
    $x = fn (string $k, array $v = []) => t('pages.siteCourses.texts.'.$k, $v);
    $sent = session('demo.material.sent');
@endphp
<x-layouts.site :title="$x('freeMaterial')">
    <x-kole::site-section spacing="wide" background="surface" :label="$x('freeMaterial')">
        <div class="demo-site-split">
            <div class="demo-site-text">
                <x-kole::badge color="accent" format="pill" :label="$x('freeMaterial')" />
                <h1>{{ $x('freeMaterialTitle') }}</h1>
                <p>{{ $x('freeMaterialDescription') }}</p>
                <h2>{{ $x('whatsInside') }}</h2>
                <ul class="demo-site-checklist">
                    @foreach ([1, 2, 3, 4] as $n)
                        <li><x-kole::icon name="check" />{{ $x('inside'.$n) }}</li>
                    @endforeach
                </ul>
            </div>
            <x-kole::card class="demo-site-form">
                @if ($sent)
                    <x-kole::empty-state :title="$x('materialReady')" :description="$x('materialReadyText')" icon="circle-check">
                        <x-kole::button :label="$x('downloadMaterial')" icon="download" size="large" />
                    </x-kole::empty-state>
                @else
                    <form class="demo-site-material-form" method="POST" action="{{ route('demo.site.material') }}" novalidate>
                        @csrf
                        <x-site.img :legend="$x('ebookCover')" ratio="16 / 9" />
                        <x-kole::text-field name="name" :label="$x('fullName')" autocomplete="name" required />
                        <x-kole::email-field name="email" :label="$x('email')" autocomplete="email" required />
                        <x-kole::checkbox-field name="consent" :label="$x('consent')" required :unchecked-value="false" :data-kl-required-message="$x('consentRequired')" />
                        <x-kole::button type="submit" :label="$x('getMaterial')" icon="download" size="large" block />
                    </form>
                @endif
            </x-kole::card>
        </div>
    </x-kole::site-section>
    @if ($sent)
        <x-kole::site-section spacing="wide" :label="$x('featuredCourses')">
            <x-kole::section-header :title="$x('featuredCourses')" />
            <div class="demo-site-grid demo-site-grid--300">
                @foreach (array_filter(DemoSite::COURSES, fn ($c) => $c['popular']) as $c)
                    <x-site.course-card :course="$c" />
                @endforeach
            </div>
        </x-kole::site-section>
    @endif
</x-layouts.site>
