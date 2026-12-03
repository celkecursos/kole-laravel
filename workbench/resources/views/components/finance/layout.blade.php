{{--
    The finance solution's frame (kole-react's FinancePage + EditorProvider): the Personal × Company
    switcher in the bar, "hide amounts" remembered in the browser and the transaction editor,
    opened by the address (?edit=id · ?new=expense|income|transfer).
--}}
@props(['title'])
@php
    use Workbench\App\Docs\DemoFinance as F;

    $space = F::space();
@endphp
<x-layouts.demo :title="$title">
    <x-slot:context>
        <x-kole::context-switcher :value="$space" data-wb-fin-space data-wb-title="{{ t('pages.finance.texts.addCompany') }}" data-wb-detail="{{ t('pages.finance.texts.companyCnpjRegistrationWould') }}"
                                  :options="array_map(fn ($e) => ['id' => $e['id'], 'name' => tc($e['name']), 'description' => tc($e['description']), 'icon' => $e['icon'], 'color' => $e['color'], 'href' => url('/solutions/finance/space/'.$e['id'])], F::SPACES)"
                                  :actions="[['id' => 'novo', 'label' => t('pages.finance.texts.addCompany'), 'icon' => 'plus']]" />
    </x-slot:context>
    {{-- "hide amounts" is remembered in the browser --}}
    <x-kole::amounts storage-key="demo-finance-hidden">
        {{ $slot }}
        @if (request('edit') || request('new'))
            @include('partials.finance-entry-dialog')
        @endif
    </x-kole::amounts>
</x-layouts.demo>
