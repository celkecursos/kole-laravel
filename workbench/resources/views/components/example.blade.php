{{--
    Live example + code, like kole-react's <Example>: the example is the view
    docs/examples/<slug>/<name>.blade.php, and the code shown is that same file.
    <x-example id="button/Colors" title="Cores" />
--}}
@props(['id', 'title' => ''])
@php
    $view = \Workbench\App\Docs\Catalog::exampleView($id);
    $exists = view()->exists($view);
    $code = $exists ? trim(str_replace("\r\n", "\n", file_get_contents(view()->getFinder()->find($view)))) : '';
    // the code shows the same texts as the preview (in English or Spanish)
    $code = \Workbench\App\Http\TranslateSamples::translateSource($code, \Celke\Kole\Language::current());
    $anchor =\Illuminate\Support\Str::kebab(\Illuminate\Support\Str::after($id, '/'));
    $codeId = 'code-'.str_replace('/', '-', \Illuminate\Support\Str::kebab($id));
@endphp
<section class="doc-example" id="{{ $anchor }}">
    <h3 class="doc-example-title">{{ $title }}</h3>
    @if ($slot->isNotEmpty())
        <div class="doc-example-desc">{{ $slot }}</div>
    @endif
    @if ($exists)
        <div class="doc-example-box">
            <div class="doc-example-preview">@include($view)</div>
            <div class="doc-example-footer">
                <x-kole::button :label="t('docs.common.texts.showCode')" icon="code" appearance="text" size="small" data-kl-toggle="{{ $codeId }}" aria-controls="{{ $codeId }}" aria-expanded="false" />
            </div>
            <x-kole::collapsible :id="$codeId">
                <x-kole::code-block language="blade" :code="$code" />
            </x-kole::collapsible>
        </div>
    @else
        <x-kole::alert severity="danger" :message="t('docs.common.texts.exampleNotFound', ['key' => $view])" />
    @endif
</section>
