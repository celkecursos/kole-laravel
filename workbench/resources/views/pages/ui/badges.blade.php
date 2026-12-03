{{-- kole-react demo/pages/ui/Badges.tsx --}}
@php
    $colors = [['primary', 'primary'], ['accent', 'accent'], ['success', 'success'], ['danger', 'error'], ['warning', 'warning'], ['info', 'info'], ['neutral', 'neutral']];
    $variants = [
        ['default', []], ['pill', ['format' => 'pill']], ['soft', ['appearance' => 'soft']], ['softPill', ['appearance' => 'soft', 'format' => 'pill']],
        ['outline', ['appearance' => 'outline']], ['outlinePill', ['appearance' => 'outline', 'format' => 'pill']],
        ['gradient', ['appearance' => 'gradient']], ['gradientPill', ['appearance' => 'gradient', 'format' => 'pill']],
    ];
@endphp
<x-layouts.demo :title="t('pages.badges.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.badges.title')" icon="tag" breadcrumb />
        <div class="demo-columns">
            @foreach ($variants as [$section, $props])
                <x-block :title="t('pages.badges.sections.'.$section)">
                    <div class="demo-line demo-line--center">
                        @foreach ($colors as [$color, $key])
                            <x-kole::badge :color="$color" :label="t('pages.badges.texts.'.$key)" :appearance="$props['appearance'] ?? 'solid'" :format="$props['format'] ?? 'default'" />
                        @endforeach
                    </div>
                </x-block>
            @endforeach
        </div>

        <x-block :title="t('pages.badges.sections.buttonsBadges')" :description="t('pages.badges.texts.inverseBadgeLightBackground')">
            <div class="demo-line">
                @foreach ([['danger', 'danger', 'inverse', '777'], ['primary', 'primary', 'inverse', '4'], ['success', 'success', 'inverse', '12'], ['warning', 'warning', 'inverse', '7'], ['secondary', 'neutral', 'solid', '32']] as [$sev, $color, $app, $n])
                    <x-kole::button :severity="$sev">{{ t('pages.badges.texts.notifications') }}<x-kole::badge :color="$color" :appearance="$app" :label="$n" /></x-kole::button>
                @endforeach
            </div>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.badges.sections.buttonsColoredBadges')">
                <div class="demo-line">
                    <x-kole::button>{{ t('pages.badges.texts.orders') }}<x-kole::badge color="accent" label="4" /></x-kole::button>
                    <x-kole::button severity="success">{{ t('pages.badges.texts.paid') }}<x-kole::badge color="primary" label="7" /></x-kole::button>
                    <x-kole::button severity="danger">{{ t('pages.badges.texts.cancelled') }}<x-kole::badge color="warning" label="12" /></x-kole::button>
                    <x-kole::button severity="secondary">{{ t('pages.badges.texts.drafts') }}<x-kole::badge color="info" label="32" /></x-kole::button>
                </div>
            </x-block>
            <x-block :title="t('pages.badges.sections.outlineButtonsBadges')">
                <div class="demo-line">
                    <x-kole::button appearance="outline">{{ t('pages.badges.texts.orders') }}<x-kole::badge color="primary" label="4" /></x-kole::button>
                    <x-kole::button appearance="outline" severity="danger">{{ t('pages.badges.texts.cancelled') }}<x-kole::badge color="danger" label="7" /></x-kole::button>
                    <x-kole::button appearance="outline" severity="success">{{ t('pages.badges.texts.paid') }}<x-kole::badge color="success" label="12" /></x-kole::button>
                    <x-kole::button appearance="outline" severity="secondary">{{ t('pages.badges.texts.drafts') }}<x-kole::badge color="neutral" appearance="soft" label="32" /></x-kole::button>
                </div>
            </x-block>
            <x-block :title="t('pages.badges.sections.headings')" :description="t('pages.badges.texts.sizeInheritFollowsText')">
                <div class="demo-badges-titles">
                    @foreach (['h1', 'h2', 'h3', 'h4', 'h5', 'h6'] as $h)
                        <{{ $h }}>{{ t('pages.badges.texts.sampleHeading') }}<x-kole::badge size="inherit" :label="t('pages.badges.texts.new')" /></{{ $h }}>
                    @endforeach
                </div>
            </x-block>
            <div class="demo-stack">
                <x-block :title="t('pages.badges.sections.positioned')" :description="t('pages.badges.texts.withbadgePutsDotCount')">
                    <div class="demo-line demo-line--center demo-badges-pos">
                        <x-kole::with-badge dot color="success" :description="t('pages.badges.texts.online')">
                            <x-kole::avatar name="Ana Pereira" photo="/workbench-assets/img/portrait-ana.svg" format="square" size="2.5rem" />
                        </x-kole::with-badge>
                        <x-kole::with-badge dot color="success" position="bottom-right" :description="t('pages.badges.texts.online')">
                            <x-kole::avatar name="Bruno Lima" photo="/workbench-assets/img/portrait-bruno.svg" size="2.5rem" />
                        </x-kole::with-badge>
                        <x-kole::with-badge :content="1240" :max="999" color="accent" :description="t('pages.badges.texts.newAlerts')">
                            <x-kole::avatar name="Carla Dias" photo="/workbench-assets/img/portrait-carla.svg" size="2.5rem" />
                        </x-kole::with-badge>
                        <x-kole::with-badge dot color="success" :description="t('pages.badges.texts.online')">
                            <x-kole::button :label="t('pages.badges.texts.profile')" severity="secondary" />
                        </x-kole::with-badge>
                        <x-kole::with-badge :content="128" :description="t('pages.badges.texts.unreadMessages')">
                            <x-kole::button :label="t('pages.badges.texts.inbox')" appearance="outline" />
                        </x-kole::with-badge>
                    </div>
                </x-block>
                <x-block :title="t('pages.badges.sections.custom')">
                    <div class="demo-line demo-line--center demo-badges-pos">
                        <x-kole::badge color="info" appearance="outline" size="medium" icon="house" :label="t('pages.badges.texts.home')" />
                        <x-kole::badge color="success" size="medium" icon="house" :label="t('pages.badges.texts.home')" />
                        <x-kole::with-badge :content="14" color="success" :description="t('pages.badges.texts.notifications2')">
                            <span class="demo-badge-bell"><x-kole::icon name="bell" /></span>
                        </x-kole::with-badge>
                        <x-kole::badge color="neutral" appearance="soft" size="medium" icon="eye" :label="t('pages.badges.texts.n132k')" />
                        <x-kole::with-badge :content="32" color="success" :description="t('pages.badges.texts.messages')">
                            <span class="demo-badge-text">{{ t('pages.badges.texts.inbox') }}</span>
                        </x-kole::with-badge>
                    </div>
                </x-block>
            </div>
        </div>

        <div class="demo-columns">
            <x-block :title="t('pages.badges.sections.status')" :description="t('pages.badges.texts.recordsStatusColorText')">
                <div class="demo-line demo-line--center">
                    <x-kole::status :label="t('pages.badges.texts.delivered')" severity="success" />
                    <x-kole::status :label="t('pages.badges.texts.paid2')" severity="info" icon="clock" />
                    <x-kole::status :label="t('pages.badges.texts.awaitingPayment')" severity="warning" />
                    <x-kole::status :label="t('pages.badges.texts.cancelled2')" severity="danger" />
                    <x-kole::status :label="t('pages.badges.texts.shipped')" />
                </div>
            </x-block>
            <x-block :title="t('pages.badges.sections.filterChips')" :description="t('pages.badges.texts.appliedFiltersRemovesThem')">
                <div class="demo-line demo-line--center">
                    @foreach ([t('pages.badges.texts.pix'), 'PR', t('pages.badges.texts.paid2')] as $chip)
                        <x-kole::chip field="Filtro" :label="$chip" remove-href="/ui/badges" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.badges.sections.licensePlate')" :description="t('pages.badges.texts.oldFormatMercosurState')">
                <div class="demo-line demo-line--center">
                    <x-kole::license-plate number="QBX-7H42" uf="PR" />
                    <x-kole::license-plate number="rta2b19" uf="go" />
                    <x-kole::license-plate number="NJU-4021" uf="SP" />
                </div>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
