{{-- kole-react demo/pages/ui/ButtonGroups.tsx --}}
<x-layouts.demo :title="t('pages.buttonGroups.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.buttonGroups.title')" icon="layout-grid" breadcrumb />

        <div class="demo-columns-4">
            <x-block :title="t('pages.buttonGroups.sections.basic')">
                <div>
                    <x-kole::button-group :label="t('pages.buttonGroups.texts.playerControls')" severity="info" format="rectangle">
                        <x-kole::button icon="chevrons-left" :tooltip="t('pages.buttonGroups.texts.previous')" :aria-label="t('pages.buttonGroups.texts.previous')" />
                        <x-kole::button icon="arrow-right" :tooltip="t('pages.buttonGroups.texts.play')" :aria-label="t('pages.buttonGroups.texts.play')" />
                        <x-kole::button icon="chevrons-right" :tooltip="t('pages.buttonGroups.texts.next')" :aria-label="t('pages.buttonGroups.texts.next')" />
                    </x-kole::button-group>
                </div>
            </x-block>
            <x-block :title="t('pages.buttonGroups.sections.navigation')" :description="t('pages.buttonGroups.texts.selectedOneStaysPressed')">
                <div>
                    <x-kole::toggle-group :label="t('pages.buttonGroups.texts.quickFilter')" appearance="solid" format="rectangle" value="active" :options="[
                        ['value' => 'active', 'label' => t('pages.buttonGroups.texts.active')],
                        ['value' => 'paid', 'label' => t('pages.buttonGroups.texts.paid')],
                        ['value' => 'all', 'label' => t('pages.buttonGroups.texts.all')],
                    ]" />
                </div>
            </x-block>
            <x-block :title="t('pages.buttonGroups.sections.mixedStyles')">
                <div>
                    <x-kole::button-group :label="t('pages.buttonGroups.texts.decision')" format="rectangle">
                        <x-kole::button :label="t('pages.buttonGroups.texts.decline')" severity="danger" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.postpone')" severity="warning" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.approve')" severity="success" />
                    </x-kole::button-group>
                </div>
            </x-block>
            <x-block :title="t('pages.buttonGroups.sections.outline')">
                <div>
                    <x-kole::button-group :label="t('pages.buttonGroups.texts.alignment')" appearance="outline" format="rectangle">
                        <x-kole::button :label="t('pages.buttonGroups.texts.left')" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.center')" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.right')" />
                    </x-kole::button-group>
                </div>
            </x-block>
        </div>

        <div class="demo-columns">
            <x-block :title="t('pages.buttonGroups.sections.multipleSelection')" :description="t('pages.buttonGroups.texts.likeCheckboxesEachButton')">
                <div>
                    <x-kole::toggle-group multiple :label="t('pages.buttonGroups.texts.visibleColumns')" format="rectangle" :value="['customer', 'total']" data-wb-out="wb-columns" :options="[
                        ['value' => 'customer', 'label' => t('pages.buttonGroups.texts.customer')],
                        ['value' => 'total', 'label' => t('pages.buttonGroups.texts.total')],
                        ['value' => 'delivery', 'label' => t('pages.buttonGroups.texts.delivery')],
                    ]" />
                </div>
                <code class="demo-util-result">valor: <span id="wb-columns">["customer","total"]</span></code>
            </x-block>
            <x-block :title="t('pages.buttonGroups.sections.singleSelection')" :description="t('pages.buttonGroups.texts.likeRadioOnlyOne')">
                <div>
                    <x-kole::toggle-group :label="t('pages.buttonGroups.texts.period')" format="rectangle" value="month" data-wb-out="wb-period" :options="[
                        ['value' => 'day', 'label' => t('pages.buttonGroups.texts.today')],
                        ['value' => 'week', 'label' => t('pages.buttonGroups.texts.week')],
                        ['value' => 'month', 'label' => t('pages.buttonGroups.texts.month')],
                    ]" />
                </div>
                <code class="demo-util-result">valor: <span id="wb-period">"month"</span></code>
            </x-block>

            <x-block :title="t('pages.buttonGroups.sections.sizes')">
                <div class="demo-line demo-line--center">
                    @foreach (['large', 'medium', 'small'] as $s)
                        <x-kole::button-group :label="t('pages.buttonGroups.texts.group', ['t' => $s])" severity="success" appearance="outline" format="rectangle" :size="$s">
                            <x-kole::button :label="t('pages.buttonGroups.texts.left')" />
                            <x-kole::button :label="t('pages.buttonGroups.texts.center')" />
                            <x-kole::button :label="t('pages.buttonGroups.texts.right')" />
                        </x-kole::button-group>
                    @endforeach
                </div>
            </x-block>

            <x-block :title="t('pages.buttonGroups.sections.vertical')">
                <div class="demo-line wb-line-top">
                    <x-kole::button-group orientation="vertical" :label="t('pages.buttonGroups.texts.orderActions')">
                        <x-kole::button :label="t('pages.buttonGroups.texts.edit')" icon="pencil" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.duplicate')" icon="copy" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.print')" icon="printer" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.send')" icon="send" />
                    </x-kole::button-group>
                    <x-kole::button-group orientation="vertical" :label="t('pages.buttonGroups.texts.export')" severity="info">
                        <x-kole::button :label="t('pages.buttonGroups.texts.pdf')" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.excel')" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.csv')" />
                    </x-kole::button-group>
                    <x-kole::toggle-group orientation="vertical" :label="t('pages.buttonGroups.texts.textAlignment')" severity="danger" value="left" :options="[
                        ['value' => 'left', 'label' => t('pages.buttonGroups.texts.left')],
                        ['value' => 'center', 'label' => t('pages.buttonGroups.texts.center')],
                        ['value' => 'right', 'label' => t('pages.buttonGroups.texts.right')],
                    ]" />
                </div>
            </x-block>

            <x-block :title="t('pages.buttonGroups.sections.toolbar')" :description="t('pages.buttonGroups.texts.buttontoolbarGroupsSeveralGroups')">
                <x-kole::button-toolbar :label="t('pages.buttonGroups.texts.paginationActions')">
                    <x-kole::toggle-group :label="t('pages.buttonGroups.texts.pages')" appearance="soft" format="rectangle" value="1"
                                          :options="array_map(fn ($n) => ['value' => $n, 'label' => (string) $n], [1, 2, 3, 4])" />
                    <x-kole::button-group :label="t('pages.buttonGroups.texts.morePages')" severity="accent" format="rectangle">
                        <x-kole::button label="5" />
                        <x-kole::button label="6" />
                        <x-kole::button label="7" />
                    </x-kole::button-group>
                    <x-kole::button label="8" severity="info" format="rectangle" />
                </x-kole::button-toolbar>
                <x-kole::button-toolbar :label="t('pages.buttonGroups.texts.searchActions')" distribution="between">
                    <x-kole::button-group :label="t('pages.buttonGroups.texts.actions')" severity="danger" appearance="outline" format="rectangle">
                        <x-kole::button icon="pencil" :tooltip="t('pages.buttonGroups.texts.edit')" :aria-label="t('pages.buttonGroups.texts.edit')" />
                        <x-kole::button icon="copy" :tooltip="t('pages.buttonGroups.texts.duplicate')" :aria-label="t('pages.buttonGroups.texts.duplicate')" />
                        <x-kole::button icon="trash-2" :tooltip="t('pages.buttonGroups.texts.delete')" :aria-label="t('pages.buttonGroups.texts.delete')" />
                    </x-kole::button-group>
                    <x-kole::text-field name="search" :label="t('pages.buttonGroups.texts.search')" variant="inline" prefix="@" :placeholder="t('pages.buttonGroups.texts.customerOrder')" />
                </x-kole::button-toolbar>
            </x-block>

            <x-block :title="t('pages.buttonGroups.sections.nested')" :description="t('pages.buttonGroups.texts.oneGroupInsideAnother')">
                <div>
                    <x-kole::button-group :label="t('pages.buttonGroups.texts.actionsMoreOptions')" format="rectangle">
                        <x-kole::button :label="t('pages.buttonGroups.texts.save')" icon="save" />
                        <x-kole::button :label="t('pages.buttonGroups.texts.saveSend')" icon="send" />
                        <x-kole::dropdown-menu icon="chevron-down" no-arrow :aria-label="t('pages.buttonGroups.texts.moreOptions')" align="end" :items="[
                            ['id' => 'draft', 'label' => t('pages.buttonGroups.texts.saveDraft'), 'icon' => 'file-pen'],
                            ['id' => 'template', 'label' => t('pages.buttonGroups.texts.saveTemplate'), 'icon' => 'copy'],
                        ]" />
                    </x-kole::button-group>
                </div>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
