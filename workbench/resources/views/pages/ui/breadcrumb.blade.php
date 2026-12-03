{{-- kole-react demo/pages/ui/Breadcrumbs.tsx --}}
@php
    $start = ['label' => t('pages.breadcrumb.texts.home'), 'route' => '/', 'icon' => 'house'];
    $orders = ['label' => t('pages.breadcrumb.texts.orders'), 'route' => '/ui/breadcrumb', 'icon' => 'shopping-cart'];
    $order = ['label' => 'PED-2026-0042', 'icon' => 'file-text'];
    $levels = [[$start], [$start, $orders], [$start, $orders, $order]];
    $styles = [
        ['default', 'separatorIconOnlyHome', []],
        ['slash', null, ['separator' => 'bar', 'icons' => 'none']],
        ['double', null, ['separator' => 'double', 'icons' => 'none']],
        ['tilde', null, ['separator' => 'tilde', 'icons' => 'none']],
        ['arrow', null, ['separator' => 'arrow', 'icons' => 'none']],
        ['icons', 'iconsAllEachStep', ['icons' => 'all']],
        ['background', null, ['appearance' => 'background']],
    ];
@endphp
<x-layouts.demo :title="t('pages.breadcrumb.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.breadcrumb.title')" icon="list" breadcrumb />
        <div class="demo-columns">
            @foreach ($styles as [$section, $desc, $style])
                <x-block :title="t('pages.breadcrumb.sections.'.$section)" :description="$desc ? t('pages.breadcrumb.texts.'.$desc) : null">
                    <div class="demo-breadcrumbs">
                        @foreach ($levels as $items)
                            <x-kole::breadcrumb :items="$items" show-single :separator="$style['separator'] ?? 'chevron'" :icons="$style['icons'] ?? 'start'" :appearance="$style['appearance'] ?? 'simple'" />
                        @endforeach
                    </div>
                </x-block>
            @endforeach
        </div>
    </div>
</x-layouts.demo>
