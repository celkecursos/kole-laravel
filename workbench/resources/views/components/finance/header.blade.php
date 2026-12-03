{{-- The finance screens' header (kole-react's FinanceHeader): period, "hide amounts" and the new transaction (or `extras`). --}}
@props(['title', 'icon', 'withoutPeriod' => false])
<x-kole::page-header :title="$title" :icon="$icon" breadcrumb>
    <x-slot:actions>
        @unless ($withoutPeriod)
            <x-kole::period-navigator :value="\Workbench\App\Docs\DemoFinance::period()" />
        @endunless
        <x-kole::hide-amounts-button />
        @isset($extras)
            {{ $extras }}
        @else
            <x-finance.new-button />
        @endisset
    </x-slot:actions>
    {{ $slot }}
</x-kole::page-header>
