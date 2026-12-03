@php
    // the package's own CHANGELOG.md
    $markdown = file_get_contents(\Workbench\App\Docs\Catalog::packagePath('CHANGELOG.md'));
@endphp
<x-guide-page guide="changelog" icon="history" summary="O que mudou em cada versão do kole-laravel (CHANGELOG.md do pacote).">
    <x-kole::card>
        <div class="doc-md">{!! \Illuminate\Support\Str::markdown($markdown, ['html_input' => 'escape', 'allow_unsafe_links' => false]) !!}</div>
    </x-kole::card>
</x-guide-page>
