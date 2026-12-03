{{--
    Component page, like kole-react's <ComponentPage>: header (title and summary of the
    kole-react docs), usage, examples, props (read from the component's @props) and notes.

    <x-doc-page slug="button" />                        examples: the ones kole-react has for the slug
    <x-doc-page slug="button-group" :components="['button-group', 'button-toolbar']" />
    Slot: extra examples/sections after the default ones. Slot `notes`: best practices.
--}}
@props(['slug', 'components' => null])
@php
    $page = \Workbench\App\Docs\Catalog::page($slug) ?? ['title' => $slug, 'summary' => '', 'icon' => 'box', 'examples' => []];
    $components = $components ?? [$slug];
    $examples = array_values(array_filter($page['examples'], fn ($e) => view()->exists(\Workbench\App\Docs\Catalog::exampleView($e['id']))));
@endphp
<x-layouts.demo :title="$page['title']">
    <article class="doc">
        <x-kole::page-header :title="$page['title']" :icon="$page['icon']" :category="t('menu.docs.components')" breadcrumb>
            {{ $page['summary'] }}
        </x-kole::page-header>

        <section class="doc-section" id="usage">
            <h2 class="doc-section-title">{{ t('docs.common.sections.import') }}</h2>
            @foreach ($components as $c)
                @php $usage = \Workbench\App\Docs\Catalog::usage($c); @endphp
                @if ($usage !== '')
                    <x-kole::code-block language="blade" :code="$usage" />
                @else
                    <x-kole::code-block language="blade" :code="'<x-kole::'.$c.' />'" />
                @endif
            @endforeach
        </section>

        <section class="doc-section" id="examples">
            <h2 class="doc-section-title">{{ t('docs.common.sections.examples') }}</h2>
            {{ $intro ?? '' }}
            @foreach ($examples as $e)
                <x-example :id="$e['id']" :title="$e['title']" />
            @endforeach
            {{ $slot }}
        </section>

        <section class="doc-section" id="props">
            <h2 class="doc-section-title">{{ t('docs.common.sections.props') }}</h2>
            @foreach ($components as $c)
                <div class="doc-props-block">
                    @if (count($components) > 1)
                        <h3 class="doc-example-title">&lt;x-kole::{{ $c }}&gt;</h3>
                    @endif
                    @php $props = \Workbench\App\Docs\Catalog::props($c); @endphp
                    @if ($props)
                        <div class="doc-props">
                            <x-kole::table :label="t('docs.common.texts.props', ['component' => $c])">
                                <x-slot:header>
                                    <th scope="col">{{ t('docs.common.texts.prop') }}</th>
                                    <th scope="col">{{ t('docs.common.texts.default') }}</th>
                                </x-slot:header>
                                @foreach ($props as $p)
                                    <tr>
                                        <td><code class="doc-c">{{ $p['name'] }}</code></td>
                                        <td><code class="doc-c">{{ $p['default'] }}</code></td>
                                    </tr>
                                @endforeach
                            </x-kole::table>
                        </div>
                        <p class="doc-props-note">Lidas do <code class="doc-c">@@props</code> de resources/views/components/{{ $c }}.blade.php. Os outros atributos vão para o elemento principal.</p>
                    @else
                        <p class="doc-props-note">Sem props: os atributos vão para o elemento principal.</p>
                    @endif
                </div>
            @endforeach
        </section>

        @isset($notes)
            <section class="doc-section" id="notes">
                <h2 class="doc-section-title">{{ t('docs.common.sections.bestPractices') }}</h2>
                {{ $notes }}
            </section>
        @endisset
    </article>
</x-layouts.demo>
