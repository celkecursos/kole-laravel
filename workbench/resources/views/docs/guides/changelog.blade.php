@php
    // the package's own CHANGELOG in the chosen language: CHANGELOG.md is the original (English),
    // CHANGELOG.pt-BR.md and CHANGELOG.es.md are its translations (like kole-react's .en/.es)
    $language = \Celke\Kole\Language::current();
    $file = ['pt-BR' => 'CHANGELOG.pt-BR.md', 'es' => 'CHANGELOG.es.md'][$language] ?? 'CHANGELOG.md';
    $path = \Workbench\App\Docs\Catalog::packagePath($file);
    $markdown = file_get_contents(is_file($path) ? $path : \Workbench\App\Docs\Catalog::packagePath('CHANGELOG.md'));
    $summary = [
        'pt-BR' => 'O que mudou em cada versão do kole-laravel (CHANGELOG do pacote).',
        'es' => 'Qué cambió en cada versión de kole-laravel (CHANGELOG del paquete).',
    ][$language] ?? 'What changed in each version of kole-laravel (the package CHANGELOG).';
@endphp
<x-guide-page guide="changelog" icon="history" :summary="$summary">
    <x-kole::card>
        <div class="doc-md">{!! \Illuminate\Support\Str::markdown($markdown, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</div>
    </x-kole::card>
</x-guide-page>
