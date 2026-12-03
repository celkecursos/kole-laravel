{{-- Component index, like kole-react's /docs/components: every category, with what already exists in Blade. --}}
@php
    $categories = \Workbench\App\Docs\Catalog::categories();
    $total = array_sum(array_map(fn ($c) => count($c['items']), $categories));
    $ready = array_sum(array_map(fn ($c) => count(array_filter($c['items'], fn ($i) => $i['ready'])), $categories));
@endphp
<x-layouts.demo title="Componentes">
    <article class="doc">
        <x-kole::page-header title="Componentes" icon="layers" category="Documentação" breadcrumb>
            {{ $ready }} de {{ $total }} páginas do kole-react já estão no kole-laravel. As outras chegam nos próximos lotes.
        </x-kole::page-header>
        <x-kole::progress :value="$ready" :max="$total" label="Componentes no kole-laravel" show-value="end" />

        @foreach ($categories as $c)
            <section class="doc-section">
                <h2 class="doc-section-title">{{ $c['label'] }}</h2>
                <div class="doc-index">
                    @foreach ($c['items'] as $item)
                        @if ($item['ready'])
                            <a class="doc-index-item" href="/docs/components/{{ $item['slug'] }}">
                                <strong>{{ $item['label'] }}</strong>
                                <span class="doc-index-desc">{{ $item['desc'] }}</span>
                            </a>
                        @else
                            <div class="doc-index-item" aria-disabled="true">
                                <strong>{{ $item['label'] }} <x-kole::badge label="Em breve" color="neutral" appearance="soft" /></strong>
                                <span class="doc-index-desc">{{ $item['desc'] }}</span>
                            </div>
                        @endif
                    @endforeach
                </div>
            </section>
        @endforeach
    </article>
</x-layouts.demo>
