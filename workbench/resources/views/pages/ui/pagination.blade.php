{{-- kole-react demo/pages/ui/Paginations.tsx — each pagination reads its own query parameter --}}
@php
    $make = function (int $total, int $perPage, string $param, int $default) {
        $page = max(1, (int) request($param, $default));

        return (new \Illuminate\Pagination\LengthAwarePaginator(range(1, $perPage), $total, $perPage, $page, ['path' => request()->url(), 'pageName' => $param]))->withQueryString();
    };
    $perPage = in_array((int) request('per_page'), [10, 25, 50], true) ? (int) request('per_page') : 10;
@endphp
<x-layouts.demo :title="t('pages.pagination.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.pagination.title')" icon="chevrons-right" breadcrumb />
        <x-block :title="t('pages.pagination.sections.full')" :description="t('pages.pagination.texts.totalPagesChoiceItems')">
            <x-kole::pagination :paginator="$make(230, $perPage, 'page', 3)" :per-page="[10, 25, 50]" />
        </x-block>
        <x-block :title="t('pages.pagination.sections.noPageSizeChoice')" :description="t('pages.pagination.texts.withoutOnsizechangeOnlyNavigation')">
            <x-kole::pagination :paginator="$make(120, 10, 'simple', 1)" />
        </x-block>
        <x-block :title="t('pages.pagination.sections.fewPages')">
            <x-kole::pagination :paginator="$make(32, 10, 'few', 2)" />
        </x-block>
        <x-block :title="t('pages.pagination.sections.embedded')" :description="t('pages.pagination.texts.noBorderOwnUse')">
            <div class="demo-bordered">
                <x-kole::pagination :paginator="$make(230, $perPage, 'page', 3)" embedded />
            </div>
        </x-block>
    </div>
</x-layouts.demo>
