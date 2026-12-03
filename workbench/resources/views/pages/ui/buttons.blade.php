{{-- kole-react demo/pages/ui/Buttons.tsx --}}
@php
    $colors = [['primary', 'primary'], ['accent', 'accent'], ['success', 'success'], ['danger', 'error'], ['warning', 'warning'], ['info', 'info'], ['secondary', 'secondary'], ['dark', 'dark']];
    $all = fn (array $props) => $props;
    $sets = [
        ['default', 'formatRectangle', ['format' => 'rectangle'], true],
        ['rounded', 'pillLayoutsDefaultShape', [], true],
        ['soft', 'appearanceSoft', ['appearance' => 'soft', 'format' => 'rectangle'], false],
        ['softRounded', null, ['appearance' => 'soft'], false],
        ['outline', null, ['appearance' => 'outline', 'format' => 'rectangle'], false],
        ['roundedOutline', null, ['appearance' => 'outline'], false],
        ['gradient', null, ['appearance' => 'gradient', 'format' => 'rectangle'], false],
        ['roundedGradient', null, ['appearance' => 'gradient'], false],
    ];
    $iconOnly = [
        ['building-2', 'primary', 'rectangle', 'solid'], ['package', 'info', 'rectangle', 'solid'], ['trash-2', 'danger', 'rectangle', 'solid'], ['calendar', 'warning', 'rectangle', 'solid'],
        ['house', 'primary', 'pill', 'soft'], ['trash-2', 'danger', 'pill', 'soft'], ['bell', 'success', 'pill', 'soft'], ['shopping-cart', 'accent', 'pill', 'soft'],
        ['phone', 'primary', 'pill', 'outline'], ['message-square', 'info', 'pill', 'outline'], ['video', 'success', 'pill', 'outline'], ['save', 'danger', 'pill', 'outline'],
    ];
@endphp
<x-layouts.demo :title="t('pages.buttons.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.buttons.title')" icon="square-mouse-pointer" breadcrumb />
        <div class="demo-columns">
            @foreach ($sets as [$section, $desc, $props, $link])
                <x-block :title="t('pages.buttons.sections.'.$section)" :description="$desc ? t('pages.buttons.texts.'.$desc) : null">
                    <div class="demo-line">
                        @foreach ($colors as [$color, $key])
                            <x-kole::button :severity="$color" :label="t('pages.buttons.texts.'.$key)" :appearance="$props['appearance'] ?? 'solid'" :format="$props['format'] ?? 'pill'" />
                        @endforeach
                    </div>
                    @if ($link)
                        <div class="demo-line"><x-kole::button :label="t('pages.buttons.texts.link')" appearance="text" :format="$props['format'] ?? 'pill'" /></div>
                    @endif
                </x-block>
            @endforeach
            <x-block :title="t('pages.buttons.sections.disabled')">
                <div class="demo-line">
                    <x-kole::button :label="t('pages.buttons.texts.primary')" disabled />
                    <x-kole::button :label="t('pages.buttons.texts.secondary')" severity="secondary" disabled />
                    <x-kole::button :label="t('pages.buttons.texts.primary')" appearance="outline" disabled />
                    <x-kole::button :label="t('pages.buttons.texts.error')" severity="danger" appearance="outline" disabled />
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.toggle')" :description="t('pages.buttons.texts.pressedTurnsOffAria')">
                <div class="demo-line">
                    <x-kole::button :label="t('pages.buttons.texts.on')" icon="check" :pressed="true" />
                    <x-kole::button :label="t('pages.buttons.texts.alwaysPressed')" severity="accent" :pressed="true" />
                    <x-kole::button :label="t('pages.buttons.texts.disabledToggle')" severity="info" disabled />
                </div>
            </x-block>
        </div>

        <x-block :title="t('pages.buttons.sections.loading')" :description="t('pages.buttons.texts.spinnerReplacesIconClicks')">
            <div class="demo-line">
                <x-kole::button :label="t('pages.buttons.texts.loading')" :loading="true" />
                <x-kole::button :label="t('pages.buttons.texts.loading')" severity="accent" appearance="outline" :loading="true" />
                <x-kole::button :label="t('pages.buttons.texts.loading')" severity="info" appearance="soft" :loading="true" />
                <x-kole::button :label="t('pages.buttons.texts.loading')" severity="warning" appearance="soft" :loading="true" icon-position="right" />
                <form method="POST" action="{{ route('examples.echo') }}">
                    @csrf
                    <input type="hidden" name="_message" value="{{ t('pages.buttons.texts.saved') }}">
                    <x-kole::button type="submit" :label="t('pages.buttons.texts.clickSave')" icon="save" severity="success" />
                </form>
            </div>
        </x-block>

        <x-block :title="t('pages.buttons.sections.iconOnly')" :description="t('pages.buttons.texts.withoutLabelButtonBecomes')">
            <div class="demo-line">
                @foreach ($iconOnly as [$icon, $color, $format, $appearance])
                    <x-kole::button :icon="$icon" :severity="$color" :format="$format" :appearance="$appearance" :tooltip="$icon" />
                @endforeach
            </div>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.buttons.sections.ghost')" :description="t('pages.buttons.texts.subtleOutlineFillsHover')">
                <div class="demo-line">
                    @foreach ($colors as [$color, $key])
                        <x-kole::button :severity="$color" :label="t('pages.buttons.texts.'.$key)" appearance="ghost" format="rectangle" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.types')" :description="t('pages.buttons.texts.htmlButtonTypeButton')">
                <form class="demo-line" method="POST" action="{{ route('examples.echo') }}">
                    @csrf
                    <input type="hidden" name="_message" value="{{ t('pages.buttons.texts.formSentSubmit') }}">
                    <x-kole::button :label="t('pages.buttons.texts.button')" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.send')" type="submit" severity="success" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.clear')" type="reset" severity="secondary" format="rectangle" />
                </form>
            </x-block>
            <x-block :title="t('pages.buttons.sections.sizes')">
                <div class="demo-line demo-line--center">
                    <x-kole::button :label="t('pages.buttons.texts.small')" size="small" />
                    <x-kole::button :label="t('pages.buttons.texts.mediumDefault')" severity="accent" />
                    <x-kole::button :label="t('pages.buttons.texts.large')" size="large" severity="success" />
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.widths')" :description="t('pages.buttons.texts.minimumWidthViaStyle')">
                <div class="demo-line">
                    @foreach ([['5rem', 'P', 'primary'], ['7rem', 'M', 'accent'], ['9rem', 'G', 'warning'], ['11rem', 'GG', 'info']] as [$w, $label, $color])
                        {{-- a width from data goes through data-kl-vars (no inline style) --}}
                        <x-kole::button :label="$label" :severity="$color" format="rectangle" :data-kl-vars="'min-width:'.$w" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.shadows')">
                <div class="demo-line demo-line--center">
                    <x-kole::button :label="t('pages.buttons.texts.small2')" shadow="small" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.medium')" shadow="medium" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.large')" shadow="large" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.small2')" severity="accent" size="small" shadow="small" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.medium')" severity="info" shadow="medium" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.large')" severity="success" size="large" shadow="large" format="rectangle" />
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.raised')" :description="t('pages.buttons.texts.shadowRaisedColoredShadow')">
                <div class="demo-line">
                    @foreach ($colors as [$color, $key])
                        <x-kole::button :severity="$color" :label="t('pages.buttons.texts.'.$key)" shadow="raised" format="rectangle" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.highlightedIcon')" :description="t('pages.buttons.texts.highlightediconPutsIconDarker')">
                <div class="demo-line">
                    <x-kole::button :label="t('pages.buttons.texts.primary')" icon="message-square" highlighted-icon format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.accent')" icon="settings" severity="accent" highlighted-icon format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.warning')" icon="circle-alert" severity="warning" highlighted-icon />
                    <x-kole::button :label="t('pages.buttons.texts.info')" icon="phone" severity="info" highlighted-icon />
                    <x-kole::button :label="t('pages.buttons.texts.success')" icon="check" severity="success" highlighted-icon icon-position="right" format="rectangle" />
                    <x-kole::button :label="t('pages.buttons.texts.cancel')" icon="x" severity="danger" highlighted-icon icon-position="right" />
                </div>
            </x-block>
            <x-block :title="t('pages.buttons.sections.icon')">
                <div class="demo-line">
                    <x-kole::button :label="t('pages.buttons.texts.newOrder')" icon="plus" />
                    <x-kole::button :label="t('pages.buttons.texts.export')" icon="download" severity="secondary" />
                    <x-kole::button :label="t('pages.buttons.texts.next')" icon="arrow-right" icon-position="right" appearance="outline" />
                    <x-kole::button :label="t('pages.buttons.texts.delete')" icon="trash-2" severity="danger" appearance="soft" />
                </div>
            </x-block>
        </div>

        <x-block :title="t('pages.buttons.sections.rowActions')" :description="t('pages.buttons.texts.rowactionIconOnlyButton')">
            <div class="demo-line">
                <x-kole::row-action icon="eye" :label="t('pages.buttons.texts.view')" severity="primary" />
                <x-kole::row-action icon="pencil" :label="t('pages.buttons.texts.edit')" severity="accent" />
                <x-kole::row-action icon="trash-2" :label="t('pages.buttons.texts.delete')" severity="danger" />
            </div>
        </x-block>

        <x-block :title="t('pages.buttons.sections.block')" :description="t('pages.buttons.texts.blockTakesFullAvailable')">
            <x-kole::button :label="t('pages.buttons.texts.placeOrder')" icon="check" block format="rectangle" />
            <x-kole::button :label="t('pages.buttons.texts.keepShopping')" severity="accent" block format="rectangle" />
            <div class="demo-buttons-middle">
                <x-kole::button :label="t('pages.buttons.texts.saveDraft')" severity="danger" appearance="soft" block format="rectangle" />
                <x-kole::button :label="t('pages.buttons.texts.scheduleSending')" severity="warning" block format="rectangle" />
            </div>
            <div class="demo-line demo-line--end">
                <x-kole::button :label="t('pages.buttons.texts.cancel')" severity="secondary" format="rectangle" />
                <x-kole::button :label="t('pages.buttons.texts.confirm')" severity="info" format="rectangle" />
            </div>
        </x-block>
    </div>
</x-layouts.demo>
