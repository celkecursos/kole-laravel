{{-- kole-react demo/pages/ui/DropdownMenus.tsx --}}
@php
    $m = fn (string $k) => t('pages.menus.texts.'.$k);
    $actions = [['id' => 'acao', 'label' => $m('action')], ['id' => 'outra', 'label' => $m('anotherAction')], ['id' => 'mais', 'label' => $m('somethingElse')]];
    $separate = [...$actions, ['type' => 'divider'], ['id' => 'separado', 'label' => $m('separatedLink')]];
    $colors = ['primary', 'secondary', 'success', 'info', 'warning', 'danger'];
    $main = fn (string $label) => json_encode(['title' => $label, 'detail' => $m('mainAction')], JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="t('pages.menus.title')">
    <div class="demo-stack" data-wb-menu-toast="{{ $m('itemChosen') }}">
        <x-kole::page-header :title="t('pages.menus.title')" icon="chevron-down" breadcrumb />

        <x-block :title="t('pages.menus.sections.dropdownMenu')" :description="$m('triggerCanButtonLook')">
            <div class="demo-line">
                <x-kole::dropdown-menu :label="$m('buttonMenu')" format="rectangle" :items="$actions" />
                <x-kole::dropdown-menu :label="$m('linkMenu')" severity="secondary" format="rectangle" :items="$actions" />
                <x-kole::dropdown-menu :label="$m('options')" appearance="text" :items="$actions" />
            </div>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.menus.sections.solidButtons')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu :label="tc($m($c))" :severity="$c" format="rectangle" :items="$separate" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.pill')" :description="$m('buttonsDefaultShape')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu :label="tc($m($c))" :severity="$c" :items="$separate" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.outline')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu :label="tc($m($c))" :severity="$c" appearance="outline" format="rectangle" :items="$separate" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.outlinePill')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu :label="tc($m($c))" :severity="$c" appearance="outline" :items="$separate" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.splitButton')" :description="$m('mainActionSeparateArrow')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu split :label="tc($m($c))" :severity="$c" format="rectangle" :items="$separate" :data-wb-main="$main(tc($m($c)))" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.sizes')">
                <div class="demo-line demo-line--center">
                    <x-kole::dropdown-menu :label="$m('largeButton')" size="large" format="rectangle" :items="$separate" />
                    <x-kole::dropdown-menu split :label="$m('largeSplit')" severity="secondary" size="large" format="rectangle" :items="$separate" />
                </div>
                <div class="demo-line demo-line--center">
                    <x-kole::dropdown-menu :label="$m('smallButton')" size="small" format="rectangle" :items="$separate" />
                    <x-kole::dropdown-menu split :label="$m('smallSplit')" severity="secondary" size="small" format="rectangle" :items="$separate" />
                </div>
            </x-block>
        </div>

        <div class="demo-columns-4">
            @foreach (['top' => ['upward', 'up'], 'right' => ['right', 'right'], 'left' => ['left', 'left']] as $dir => [$section, $label])
                <x-block :title="t('pages.menus.sections.'.$section)">
                    <div class="demo-line">
                        <x-kole::dropdown-menu :label="$m($label)" :direction="$dir" format="rectangle" :items="$separate" />
                        <x-kole::dropdown-menu split :label="$m('split')" :direction="$dir" severity="info" format="rectangle" :items="$separate" />
                    </div>
                </x-block>
            @endforeach
            <x-block :title="t('pages.menus.sections.activeItem')" :description="$m('marksCurrentOptionAria')">
                <div>
                    <x-kole::dropdown-menu :label="$m('sort')" icon="arrow-up-down" format="rectangle" :items="[
                        ['id' => 'recentes', 'label' => $m('newest'), 'active' => true],
                        ['id' => 'antigos', 'label' => $m('oldest')],
                        ['id' => 'valor', 'label' => $m('highestValue')],
                    ]" />
                </div>
            </x-block>

            <x-block :title="t('pages.menus.sections.disabledItem')" :description="$m('staysVisibleButCant')">
                <div>
                    <x-kole::dropdown-menu :label="$m('order')" format="rectangle" :items="[
                        ['id' => 'editar', 'label' => $m('edit')],
                        ['id' => 'faturar', 'label' => $m('invoice'), 'disabled' => true],
                        ['id' => 'cancelar', 'label' => $m('cancel')],
                    ]" />
                </div>
            </x-block>
            <div class="demo-span-2">
                <x-block :title="t('pages.menus.sections.closing')" :description="$m('choosesWhetherMenuCloses')">
                    <div class="demo-line">
                        <x-kole::dropdown-menu :label="$m('default')" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('outsideClick')" close-on="outside" severity="secondary" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('insideClick')" close-on="inside" severity="info" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('manual')" close-on="manual" severity="warning" format="rectangle" :items="$actions" />
                    </div>
                </x-block>
            </div>
            <x-block :title="t('pages.menus.sections.form')" :description="$m('freePanelClosesOnly')">
                <div class="demo-line">
                    <x-kole::dropdown-menu :label="$m('sign')" icon="log-in" severity="secondary" format="rectangle" close-on="outside" menu-width="17rem">
                        <form class="demo-menu-form" data-wb-signin="{{ $m('signed') }}" data-wb-no-email="{{ $m('noEmail') }}">
                            <x-kole::email-field name="email" :label="$m('email')" />
                            <x-kole::password-field name="password" :label="$m('password')" />
                            <x-kole::checkbox-field name="remember" :label="$m('rememberMe')" />
                            <x-kole::button type="submit" :label="$m('sign')" format="rectangle" block />
                            <div class="demo-menu-form-footer">
                                <a href="/ui/menus">{{ $m('newHereSignUp') }}</a>
                                <a href="/ui/menus">{{ $m('forgotYourPassword') }}</a>
                            </div>
                        </form>
                    </x-kole::dropdown-menu>
                </div>
            </x-block>
        </div>

        <div class="demo-columns-4">
            <x-block :title="t('pages.menus.sections.centered')" :description="$m('panelOpensCenteredButton')">
                <div><x-kole::dropdown-menu :label="$m('centered')" align="center" format="rectangle" :items="$actions" /></div>
            </x-block>
            <x-block :title="t('pages.menus.sections.centeredUpward')">
                <div><x-kole::dropdown-menu :label="$m('up')" direction="top" align="center" severity="secondary" format="rectangle" :items="$actions" /></div>
            </x-block>
            <x-block :title="t('pages.menus.sections.linkButtonItems')" :description="$m('itemHrefBecomesLink')">
                <div>
                    <x-kole::dropdown-menu :label="$m('menu')" severity="info" format="rectangle" :items="[
                        ['id' => 'painel', 'label' => $m('goDashboard'), 'icon' => 'house', 'href' => '/'],
                        ['id' => 'perfil', 'label' => $m('myProfile'), 'icon' => 'user', 'href' => '/profile'],
                        ['type' => 'divider'],
                        ['id' => 'copiar', 'label' => $m('copyLink'), 'icon' => 'copy', 'extra' => 'Ctrl+C'],
                        ['id' => 'excluir', 'label' => $m('delete'), 'icon' => 'trash-2', 'destructive' => true],
                    ]" />
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.offsetReference')" :description="$m('movesPanelAwayAnchors')">
                <div class="demo-line">
                    <x-kole::dropdown-menu :label="$m('offset')" :offset="[10, 20]" format="rectangle" :items="$actions" />
                    <x-kole::dropdown-menu split :label="$m('reference')" reference="parent" severity="info" format="rectangle" :items="$actions" />
                </div>
            </x-block>
        </div>

        <div class="demo-columns-4">
            <div class="demo-span-3">
                <x-block :title="t('pages.menus.sections.alignment')" :description="$m('startDefaultEndCenter')">
                    <div class="demo-line">
                        <x-kole::dropdown-menu :label="$m('start')" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('rightAligned')" align="end" severity="secondary" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('startEndLargeScreens')" large-screen-align="end" severity="info" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('endStartLargeScreens')" align="end" large-screen-align="start" severity="warning" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('left')" direction="left" severity="success" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('right')" direction="right" severity="danger" format="rectangle" :items="$actions" />
                        <x-kole::dropdown-menu :label="$m('up')" direction="top" severity="accent" format="rectangle" :items="$actions" />
                    </div>
                </x-block>
            </div>
            <x-block :title="t('pages.menus.sections.darkPanel')">
                <div>
                    <x-kole::dropdown-menu :label="$m('darkMenu')" severity="dark" format="rectangle" dark :items="[
                        ['id' => 'acao', 'label' => $m('action'), 'active' => true],
                        ['id' => 'outra', 'label' => $m('anotherAction')],
                        ['id' => 'mais', 'label' => $m('somethingElse')],
                        ['type' => 'divider'],
                        ['id' => 'separado', 'label' => $m('separatedLink')],
                    ]" />
                </div>
            </x-block>
        </div>

        <div class="demo-columns-3">
            <x-block :title="t('pages.menus.sections.rightAlignedPanel')">
                <div><x-kole::dropdown-menu :label="$m('rightAligned')" align="end" format="rectangle" :items="$actions" /></div>
            </x-block>
            <x-block :title="t('pages.menus.sections.responsiveEndLargeScreens')" :description="$m('startPhonesEnd64rem')">
                <div><x-kole::dropdown-menu :label="$m('responsive')" large-screen-align="end" severity="secondary" format="rectangle" :items="$actions" /></div>
            </x-block>
            <x-block :title="t('pages.menus.sections.responsiveStartLargeScreens')" :description="$m('endPhonesStart64rem')">
                <div><x-kole::dropdown-menu :label="$m('responsive')" align="end" large-screen-align="start" severity="info" format="rectangle" :items="$actions" /></div>
            </x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="t('pages.menus.sections.coloredPanels')" :description="$m('focusedActiveItemsTake')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu :label="tc($m($c))" :severity="$c" :color="$c" format="rectangle" :items="$separate" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.ghost')" :description="$m('subtleOutlineFillsHover')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::dropdown-menu :label="tc($m($c))" :severity="$c" appearance="ghost" format="rectangle" :items="$separate" />
                    @endforeach
                </div>
            </x-block>
        </div>

        <div class="demo-columns-4">
            <x-block :title="t('pages.menus.sections.nonInteractiveText')" :description="$m('lineTextTakesNo')">
                <div><x-kole::dropdown-menu :label="$m('menu')" format="rectangle" :items="[['type' => 'text', 'label' => $m('menuText')], ...$actions]" /></div>
            </x-block>
            <x-block :title="t('pages.menus.sections.headings')" :description="$m('theyLabelGroupsActions')">
                <div>
                    <x-kole::dropdown-menu :label="$m('menu')" severity="secondary" format="rectangle"
                                           :items="[['type' => 'title', 'label' => $m('groupTitle')], ...$actions, ['type' => 'title', 'label' => $m('anotherGroup')], ['id' => 'arquivar', 'label' => $m('archive')]]" />
                </div>
            </x-block>
            <x-block :title="t('pages.menus.sections.dividers')">
                <div><x-kole::dropdown-menu :label="$m('menu')" severity="info" format="rectangle" :items="[['type' => 'title', 'label' => $m('title')], ...$separate]" /></div>
            </x-block>
            <x-block :title="t('pages.menus.sections.freeText')" :description="$m('anyContentInsidePanel')">
                <div>
                    <x-kole::dropdown-menu :label="$m('about')" icon="info" appearance="outline" format="rectangle" menu-width="16rem">
                        <div class="demo-menu-text">
                            <p>{{ $m('sampleTextFlowsFreely') }}</p>
                            <p>{{ $m('hereOneMoreSample') }}</p>
                        </div>
                    </x-kole::dropdown-menu>
                </div>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
