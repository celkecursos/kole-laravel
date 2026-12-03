{{-- kole-react demo/pages/advanced/Accordions.tsx --}}
@php
    $a = fn (string $k) => t('pages.accordions.texts.'.$k);
    $s = fn (string $k) => t('pages.accordions.sections.'.$k);
    // the 3 sample items, with the first one open
    $example = function (array $props = [], bool $icons = false) use ($a) {
        $attrs = collect($props)->map(fn ($v, $k) => $v === true ? $k : $k.'="'.e($v).'"')->implode(' ');
        $icon = fn ($i) => $icons ? ' icon="'.$i.'"' : '';

        return new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
            '<x-kole::accordion :default-open-items="[\'um\']" '.$attrs.'>'
            .'<x-kole::accordion-item value="um" :title="$t1"'.$icon('package').'>{{ $text }}</x-kole::accordion-item>'
            .'<x-kole::accordion-item value="dois" :title="$t2"'.$icon('truck').'>{{ $c2 }}</x-kole::accordion-item>'
            .'<x-kole::accordion-item value="tres" :title="$t3"'.$icon('wallet').'>{{ $c3 }}</x-kole::accordion-item>'
            .'</x-kole::accordion>',
            ['t1' => $a('accordionItem1'), 't2' => $a('accordionItem2'), 't3' => $a('accordionItem3'),
                'text' => rich('pages.accordions.texts.bodyFirstItemShows'), 'c2' => $a('contentSecondItemOpen'), 'c3' => $a('contentThirdItem')],
        ));
    };
@endphp
<x-layouts.demo :title="t('pages.accordions.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.accordions.title')" icon="list" breadcrumb />

        <div class="demo-columns">
            <x-block :title="$s('basicAccordion')" :description="$a('openingOneItemCloses')">{{ $example() }}</x-block>
            <x-block :title="$s('alwaysOpen')" :description="$a('multipleOpeningItemDoesnt')">{{ $example(['multiple' => true]) }}</x-block>
        </div>

        <x-block :title="$s('noBorder')" :description="$a('flushContainerUseInside')">{{ $example(['variant' => 'no-border']) }}</x-block>

        <h2 class="demo-section-title">{{ $s('solidColors') }}</h2>
        <div class="demo-columns">
            <x-block :title="$s('primary')">{{ $example(['variant' => 'solid']) }}</x-block>
            <x-block :title="$s('accent')">{{ $example(['variant' => 'solid', 'color' => 'accent']) }}</x-block>
        </div>

        <h2 class="demo-section-title">{{ $s('softColors') }}</h2>
        <div class="demo-columns">
            <x-block :title="$s('primary')">{{ $example(['variant' => 'soft']) }}</x-block>
            <x-block :title="$s('accent')">{{ $example(['variant' => 'soft', 'color' => 'accent']) }}</x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="$s('plusMinusIcon')" :description="$a('separateItems')">{{ $example(['separated' => true, 'icon' => 'more']) }}</x-block>
            <x-block :title="$s('oneColorPerItem')" :description="$a('itemsColorWinsOver')">
                <x-kole::accordion separated variant="soft" :default-open-items="['um']">
                    <x-kole::accordion-item value="um" :title="$a('accordionItem1')" color="primary">{{ rich('pages.accordions.texts.bodyFirstItemShows') }}</x-kole::accordion-item>
                    <x-kole::accordion-item value="dois" :title="$a('accordionItem2')" color="danger">{{ $a('contentSecondItem') }}</x-kole::accordion-item>
                    <x-kole::accordion-item value="tres" :title="$a('accordionItem3')" color="accent">{{ $a('contentThirdItem') }}</x-kole::accordion-item>
                </x-kole::accordion>
            </x-block>
        </div>

        <h2 class="demo-section-title">{{ $s('coloredBorders') }}</h2>
        <div class="demo-columns">
            <x-block :title="$s('primary')">{{ $example(['variant' => 'outline', 'separated' => true]) }}</x-block>
            <x-block :title="$s('success')">{{ $example(['variant' => 'outline', 'separated' => true, 'color' => 'success']) }}</x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="$s('iconLeft')" :description="$a('iconTitleToo')">{{ $example(['separated' => true, 'icon-position' => 'start'], true) }}</x-block>
            <x-block :title="$s('noIcon')">{{ $example(['separated' => true, 'icon' => 'none']) }}</x-block>
        </div>

        <h2 class="demo-section-title">{{ $s('collapsible') }}</h2>
        <div class="demo-columns">
            <x-block :title="$s('example')" :description="$a('anyContentCanOpen')">
                <div class="demo-line">
                    <x-kole::button :label="$a('linkCollapsible')" appearance="text" format="rectangle" data-kl-toggle="wb-col-link" aria-controls="wb-col-link" aria-expanded="false" />
                    <x-kole::button :label="$a('buttonCollapsible')" format="rectangle" data-kl-toggle="wb-col-link" aria-controls="wb-col-link" aria-expanded="false" />
                </div>
                <x-kole::collapsible id="wb-col-link"><div class="demo-collapsible-box">{{ $a('sampleContentCollapsibleAppears') }}</div></x-kole::collapsible>
            </x-block>
            <x-block :title="$s('severalTargets')" :description="$a('oneButtonCanControl')">
                <div class="demo-line">
                    <x-kole::button :label="$a('toggleFirst')" format="rectangle" data-kl-toggle="wb-col-1" aria-controls="wb-col-1" aria-expanded="false" />
                    <x-kole::button :label="$a('toggleSecond')" severity="secondary" format="rectangle" data-kl-toggle="wb-col-2" aria-controls="wb-col-2" aria-expanded="false" />
                    <x-kole::button :label="$a('toggleBoth')" severity="success" format="rectangle" data-kl-toggle="wb-col-1 wb-col-2" aria-controls="wb-col-1 wb-col-2" />
                </div>
                <div class="demo-columns">
                    <x-kole::collapsible id="wb-col-1"><div class="demo-collapsible-box">{{ $a('firstCollapsibleOpensFirst') }}</div></x-kole::collapsible>
                    <x-kole::collapsible id="wb-col-2"><div class="demo-collapsible-box">{{ $a('secondCollapsibleOpensSecond') }}</div></x-kole::collapsible>
                </div>
            </x-block>
        </div>

        <x-block :title="$s('horizontalCollapsible')" :description="rich('pages.accordions.texts.horizontalAnimatesWidth')">
            <div>
                <x-kole::button :label="$a('toggleWidth')" format="rectangle" data-kl-toggle="wb-col-side" aria-controls="wb-col-side" aria-expanded="false" />
            </div>
            <div class="demo-collapsible-band">
                <x-kole::collapsible id="wb-col-side" orientation="horizontal">
                    <div class="demo-collapsible-box demo-collapsible-box--width">{{ $a('contentAppearsOpeningSideways') }}</div>
                </x-kole::collapsible>
            </div>
        </x-block>
    </div>
</x-layouts.demo>
