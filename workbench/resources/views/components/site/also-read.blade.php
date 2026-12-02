<x-kole::site-section spacing="wide" :label="t('pages.site.texts.readAlso')">
    <x-kole::section-header :title="t('pages.site.texts.readAlso')" />
    <div class="demo-site-grid demo-site-grid--280">
        @foreach (array_slice(\Workbench\App\Docs\DemoSite::posts(), 0, 3) as $p)
            <x-kole::content-card href="/site/blog/post" :title="tc($p['title'])">
                <x-slot:tags><span class="demo-site-cat-text">{{ $p['cat'] }}</span></x-slot:tags>
            </x-kole::content-card>
        @endforeach
    </div>
</x-kole::site-section>
