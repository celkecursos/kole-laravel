{{-- kole-react demo/pages/ui/NavigationTabs.tsx --}}
@php
    $x = fn (string $k) => t('pages.tabs.texts.'.$k);
    $texts = [$x('howGoodServiceHelps'), $x('whyStockControlMatters'), $x('tipsOrganizeTeamClear'), $x('howPlanPromotionsWithout')];
    $text = fn (int $n = 0, int $paragraphs = 1) => new \Illuminate\Support\HtmlString('<div class="demo-tabs-text">'
        .collect(range(0, $paragraphs - 1))->map(fn ($i) => '<p>'.e($texts[($n + $i) % 4]).'</p>')->implode('').'</div>');
    $badge = fn (string $attrs) => \Illuminate\Support\Facades\Blade::render('<x-kole::badge '.$attrs.' />');
    // the 4 sample tabs (Home, About, Services, Contact)
    $defaults = fn (bool $icons = false) => array_map(fn ($d) => ['value' => $d[0], 'label' => tc($d[1]), 'icon' => $icons ? $d[2] : null],
        [['inicio', 'Início', 'house'], ['sobre', 'Sobre', 'info'], ['servicos', 'Serviços', 'briefcase'], ['contato', 'Contato', 'phone']]);
    $static = [['value' => 'ativa', 'label' => $x('active')], ['value' => 'link1', 'label' => $x('link')], ['value' => 'link2', 'label' => $x('anotherLink')], ['value' => 'desab', 'label' => $x('disabled'), 'disabled' => true]];
    $wide = [['value' => 'ativa', 'label' => $x('active')], ['value' => 'longo', 'label' => $x('muchLongerLink')], ['value' => 'link', 'label' => $x('link')], ['value' => 'desab', 'label' => $x('disabled'), 'disabled' => true]];
    $store = fn (array $extra) => [
        ['value' => 'produtos', 'label' => $x('products')] + ($extra[0] ?? []),
        ['value' => 'carrinho', 'label' => $x('cart')] + ($extra[1] ?? []),
        ['value' => 'pedidos', 'label' => $x('orders')] + ($extra[2] ?? []),
        ['value' => 'ofertas', 'label' => $x('deals')] + ($extra[3] ?? []),
    ];
    $three = [['value' => 'inicio', 'label' => $x('home')], ['value' => 'sobre', 'label' => $x('about')], ['value' => 'servicos', 'label' => $x('services')]];
    $products = [[tc('Relógio de parede'), tc('Decoração'), 'R$ 129,00'], [tc('Câmera compacta'), tc('Eletrônicos'), 'R$ 1.249,00'], [tc('Tênis de corrida'), tc('Calçados'), 'R$ 399,00']];
@endphp
<x-layouts.demo :title="t('pages.tabs.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.tabs.title')" icon="panel-right" breadcrumb />

        <div class="demo-columns">
            <x-block :title="t('pages.tabs.sections.staticTabs')" :description="$x('justBarNoPanel')">
                <x-kole::tabs id="tb-static" variant="classic" :label="$x('staticTabs')" :tabs="$static" />
            </x-block>
            <x-block :title="t('pages.tabs.sections.staticPills')">
                <x-kole::tabs id="tb-static-pills" variant="pills" :label="$x('staticPills')" :tabs="$static" />
            </x-block>

            <x-block :title="t('pages.tabs.sections.pillsBadges')">
                @php $tabs = $store([[], ['badge' => $badge('color="danger" format="pill" label="32"')], ['badge' => $badge('color="success" format="pill" label="4"')]]); @endphp
                <x-kole::tabs id="tb-badges" variant="pills" panel="box" :label="$x('store')" :tabs="$tabs">
                    @foreach ($tabs as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <x-block :title="t('pages.tabs.sections.justifiedOutline')" :description="$x('allTabsSameWidth')">
                @php $tabs = $store([[], ['badge' => $badge('color="info" appearance="soft" label="'.e($x('full')).'"')], [], ['pendingCount' => 7]]); @endphp
                <x-kole::tabs id="tb-justified-outline" variant="outline" align="justified" panel="box" :label="$x('store')" :tabs="$tabs">
                    @foreach ($tabs as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text(($i + 1) % 4) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>

            @foreach ([['centered', 'soft', 'center'], ['rightAligned', 'underline', 'end']] as [$key, $variant, $align])
                <x-block :title="t('pages.tabs.sections.'.$key)">
                    <x-kole::tabs :id="'tb-'.$key" :variant="$variant" :align="$align" panel="box" :label="$x($key)" :tabs="$defaults()">
                        @foreach ($defaults() as $i => $tab)
                            <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                        @endforeach
                    </x-kole::tabs>
                </x-block>
            @endforeach

            <x-block :title="t('pages.tabs.sections.tabsHeader')" :description="$x('titleTabsSameLine')">
                <x-kole::tabs id="tb-header" variant="soft" panel="box" :label="$x('reportSections')" :tabs="$three">
                    <x-slot:header>{{ $x('report') }}</x-slot:header>
                    @foreach ($three as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i, 2) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <x-block :title="t('pages.tabs.sections.tabsFooter')" :description="$x('barSitsBelowPanel')">
                <x-kole::tabs id="tb-footer" variant="outline" align="end" bar-position="base" panel="box" :label="$x('tabsFooter')" :tabs="$three">
                    @foreach ($three as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text(($i + 3) % 4) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>

            @foreach ([['classicTabs', 'classic', null, null, false, 1], ['justified', 'soft', 'justified', null, false, 1], ['vertical', 'soft', null, 'vertical', false, 2], ['verticalIcons', 'pills', null, 'vertical', true, 2]] as [$key, $variant, $align, $orientation, $icons, $paragraphs])
                <x-block :title="t('pages.tabs.sections.'.$key)" :description="$key === 'classicTabs' ? $x('activeTabMergesPanels') : null">
                    <x-kole::tabs :id="'tb-'.$key" :variant="$variant" :align="$align" :orientation="$orientation ?? 'horizontal'" panel="box" :label="$x($key)" :tabs="$defaults($icons)">
                        @foreach ($defaults() as $i => $tab)
                            <x-kole::tab :value="$tab['value']">{{ $text($i, $paragraphs) }}</x-kole::tab>
                        @endforeach
                    </x-kole::tabs>
                </x-block>
            @endforeach

            <x-block :title="t('pages.tabs.sections.verticalBlocks')" :description="$x('iconTopArrowPointing')">
                @php $tabs = [['value' => 'inicio', 'label' => $x('home'), 'icon' => 'house'], ['value' => 'sobre', 'label' => $x('about'), 'icon' => 'phone'], ['value' => 'servicos', 'label' => $x('services'), 'icon' => 'briefcase']]; @endphp
                <x-kole::tabs id="tb-blocks" variant="blocks" orientation="vertical" panel="box" :label="$x('verticalBlocks')" :tabs="$tabs">
                    @foreach ($tabs as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i, 2) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <x-block :title="t('pages.tabs.sections.verticalOutlineIconAbove')">
                @php $tabs = [['value' => 'func', 'label' => $x('employees'), 'icon' => 'map-pin'], ['value' => 'clientes', 'label' => $x('customers'), 'icon' => 'users'], ['value' => 'produtos', 'label' => $x('products'), 'icon' => 'package']]; @endphp
                <x-kole::tabs id="tb-icon-above" variant="outline" orientation="vertical" icon-on-top panel="box" :label="$x('teamCustomers')" :tabs="$tabs">
                    @foreach ($tabs as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text(($i + 3) % 4, 2) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
        </div>

        <x-block :title="t('pages.tabs.sections.segmented')" :description="$x('grayTrackActiveTab')">
            @php $tabs = [['value' => 'pedidos', 'label' => $x('orders')], ['value' => 'aceitos', 'label' => $x('accepted')], ['value' => 'recusados', 'label' => $x('declined')]]; @endphp
            <x-kole::tabs id="tb-segmented" variant="segmented" panel="box" :label="$x('orderStatus')" :tabs="$tabs">
                @foreach ($tabs as $i => $tab)
                    <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                @endforeach
            </x-kole::tabs>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.tabs.sections.steps')" :description="$x('numberedCirclesSteps')">
                <x-kole::tabs id="tb-steps" variant="steps" align="center" panel="box" :label="$x('steps')" :tabs="$three">
                    @foreach ($three as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <x-block :title="t('pages.tabs.sections.underlinedIconAbove')">
                @php $tabs = [['value' => 'pedido', 'label' => $x('order'), 'icon' => 'shopping-cart'], ['value' => 'confirmado', 'label' => $x('confirmed'), 'icon' => 'circle-check'], ['value' => 'enviado', 'label' => $x('shipped'), 'icon' => 'package'], ['value' => 'entregue', 'label' => $x('delivered'), 'icon' => 'truck']]; @endphp
                <x-kole::tabs id="tb-delivery" variant="underline" align="justified" icon-on-top panel="box" :label="$x('deliveryStatus')" :tabs="$tabs">
                    @foreach ($tabs as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
        </div>

        <div class="demo-columns-3">
            <x-block :title="t('pages.tabs.sections.pillsIcons')">
                @php $tabs = [['value' => 'produtos', 'label' => tc('Produtos'), 'icon' => 'package'], ['value' => 'vendas', 'label' => tc('Vendas'), 'icon' => 'chart-line'], ['value' => 'lucro', 'label' => tc('Lucro'), 'icon' => 'wallet'], ['value' => 'despesas', 'label' => tc('Despesas'), 'icon' => 'credit-card']]; @endphp
                <x-kole::tabs id="tb-catalog" variant="pills" :label="$x('catalog')" :tabs="$tabs">
                    @foreach ($tabs as $i => $tab)
                        <x-kole::tab :value="$tab['value']">
                            <x-kole::list>
                                @foreach (array_slice($products, $i % 2) as [$name, $cat, $price])
                                    <x-kole::list-item :title="$name">
                                        {{ $cat }}
                                        <x-slot:end><strong>{{ $price }}</strong></x-slot:end>
                                    </x-kole::list-item>
                                @endforeach
                            </x-kole::list>
                        </x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <div class="demo-span-2">
                <x-block :title="t('pages.tabs.sections.verticalProfile')">
                    @php $tabs = [['value' => 'perfil', 'label' => $x('profile'), 'icon' => 'user'], ['value' => 'senha', 'label' => $x('password'), 'icon' => 'lock'], ['value' => 'equipe', 'label' => $x('team'), 'icon' => 'users'], ['value' => 'cobranca', 'label' => $x('billing'), 'icon' => 'credit-card'], ['value' => 'email', 'label' => $x('email'), 'icon' => 'mail']]; @endphp
                    <x-kole::tabs id="tb-account" variant="pills" orientation="vertical" :label="$x('account')" :tabs="$tabs">
                        <x-kole::tab value="perfil">
                            <div class="demo-tabs-profile">
                                <x-kole::avatar name="Adão Silva" photo="/workbench-assets/img/portrait-letter-a.svg" format="square" size="5rem" />
                                <div>
                                    <h3>{{ $x('adaoSilva') }}</h3>
                                    <x-kole::details :label="$x('role')" :value="tc('Designer de interfaces')" layout="row" />
                                    <x-kole::details :label="$x('phone')" value="(11) 91234-5678" layout="row" />
                                    <x-kole::details :label="$x('email')" value="adao@exemplo.com" layout="row" />
                                </div>
                            </div>
                        </x-kole::tab>
                        @foreach (['senha' => 1, 'equipe' => 2, 'cobranca' => 3, 'email' => 0] as $value => $n)
                            <x-kole::tab :value="$value">{{ $text($n) }}</x-kole::tab>
                        @endforeach
                    </x-kole::tabs>
                </x-block>
            </div>
        </div>

        <div class="demo-columns">
            <x-block :title="t('pages.tabs.sections.card')" :description="$x('activeTabPanelSame')">
                <x-kole::tabs id="tb-card" variant="card" align="justified" :label="$x('card')" :tabs="$defaults()">
                    @foreach ($defaults() as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <x-block :title="t('pages.tabs.sections.justifiedSegmented')">
                <x-kole::tabs id="tb-justified-segmented" variant="segmented" align="justified" panel="box" :label="$x('justifiedSegmented')" :tabs="$defaults()">
                    @foreach ($defaults() as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>

            <x-block :title="t('pages.tabs.sections.tabsMenu')" :description="$x('neighboringTabsSameGroup')">
                @php $tabs = [['value' => 'inicio', 'label' => $x('home')], ['value' => 'sobre', 'label' => $x('aboutUs'), 'group' => tc('Empresa')], ['value' => 'equipe', 'label' => $x('team'), 'group' => tc('Empresa')], ['value' => 'produtos', 'label' => $x('products')], ['value' => 'servicos', 'label' => $x('services'), 'disabled' => true]]; @endphp
                <x-kole::tabs id="tb-menu" variant="classic" panel="box" :label="$x('tabsMenu')" :tabs="$tabs">
                    @foreach (array_slice($tabs, 0, 4) as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text($i) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>
            <x-block :title="t('pages.tabs.sections.pillsMenu')">
                @php $tabs = [['value' => 'produtos', 'label' => $x('products')], ['value' => 'carrinho', 'label' => $x('items'), 'group' => tc('Carrinho')], ['value' => 'frete', 'label' => $x('shipping'), 'group' => tc('Carrinho')], ['value' => 'pedidos', 'label' => $x('orders')], ['value' => 'ofertas', 'label' => $x('deals'), 'disabled' => true]]; @endphp
                <x-kole::tabs id="tb-pills-menu" variant="pills" panel="box" :label="$x('pillsMenu')" :tabs="$tabs">
                    @foreach (array_slice($tabs, 0, 4) as $i => $tab)
                        <x-kole::tab :value="$tab['value']">{{ $text(($i + 3) % 4) }}</x-kole::tab>
                    @endforeach
                </x-kole::tabs>
            </x-block>

            <x-block :title="t('pages.tabs.sections.fill')" :description="$x('theyTakeFullWidth')">
                <x-kole::tabs id="tb-fill" variant="pills" align="fill" :label="$x('fill')" :tabs="$wide" />
            </x-block>
            <x-block :title="t('pages.tabs.sections.justified2')" :description="$x('theyTakeFullWidth2')">
                <x-kole::tabs id="tb-justified2" variant="pills" align="justified" :label="$x('justified2')" :tabs="$wide" />
            </x-block>
        </div>

        <x-block :title="t('pages.tabs.sections.responsive')" :description="$x('stackedPhonesSideSide')">
            <x-kole::tabs id="tb-responsive" variant="pills" orientation="responsive" align="fill" :label="$x('responsive')" :tabs="$wide" />
        </x-block>
    </div>
</x-layouts.demo>
