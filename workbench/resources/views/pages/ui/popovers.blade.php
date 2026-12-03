{{-- kole-react demo/pages/ui/Popovers.tsx --}}
@php
    $directions = ['top' => t('pages.popovers.texts.top'), 'right' => t('pages.popovers.texts.right'), 'bottom' => t('pages.popovers.texts.bottom'), 'left' => t('pages.popovers.texts.left')];
    $colors = [
        ['primary', 'top'], ['secondary', 'right'], ['info', 'bottom'], ['warning', 'left'],
        ['success', 'top'], ['danger', 'right'], ['accent', 'bottom'], ['dark', 'top'],
    ];
    $colorName = ['primary' => t('pages.popovers.texts.primary2'), 'secondary' => t('pages.popovers.texts.secondary2'), 'info' => tc('informativa'),
        'warning' => t('pages.popovers.texts.warning2'), 'success' => t('pages.popovers.texts.success2'), 'danger' => t('pages.popovers.texts.danger2'),
        'accent' => t('pages.popovers.texts.accent2'), 'dark' => tc('escura')];
    $json = fn (array $o) => json_encode($o, JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="t('pages.popovers.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.popovers.title')" icon="message-square" breadcrumb />

        <div class="demo-columns">
            <x-block :title="t('pages.popovers.sections.default')" :description="t('pages.popovers.texts.clickOpenClickOutside')">
                <div class="demo-line">
                    @foreach ($directions as $pos => $label)
                        <x-kole::popover :position="$pos" :title="t('pages.popovers.texts.popover', ['value' => mb_strtolower($label)])" :content="t('pages.popovers.texts.hereSomeInterestingContent')">
                            <x-kole::button :label="$label" format="rectangle" />
                        </x-kole::popover>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.popovers.sections.coloredHeader')" :description="t('pages.popovers.texts.onlyTitleTakesColor')">
                <div class="demo-line">
                    @foreach ($colors as [$c, $pos])
                        <x-kole::popover :color="$c" appearance="header" :position="$pos" :title="t('pages.popovers.texts.coloredHeader')" :content="t('pages.popovers.texts.popoverHeaderColor', ['v' => $colorName[$c]])">
                            <x-kole::button :label="t('pages.popovers.texts.'.$c)" :severity="$c" appearance="outline" format="rectangle" />
                        </x-kole::popover>
                    @endforeach
                </div>
            </x-block>
        </div>

        <x-block :title="t('pages.popovers.sections.coloredPopovers')" :description="t('pages.popovers.texts.wholePopoverColor')">
            <div class="demo-line">
                @foreach ($colors as [$c, $pos])
                    <x-kole::popover :color="$c" appearance="solid" :position="$pos" :title="t('pages.popovers.texts.coloredBackground')" :content="t('pages.popovers.texts.popoverBackgroundColor', ['v' => $colorName[$c]])">
                        <x-kole::button :label="t('pages.popovers.texts.'.$c)" :severity="$c" format="rectangle" />
                    </x-kole::popover>
                @endforeach
            </div>
        </x-block>

        <x-block :title="t('pages.popovers.sections.softPopovers')" :description="t('pages.popovers.texts.lightBackgroundColor')">
            <div class="demo-line">
                @foreach ($colors as [$c, $pos])
                    <x-kole::popover :color="$c" appearance="soft" :position="$pos" :title="t('pages.popovers.texts.lightBackground')" :content="t('pages.popovers.texts.popoverLightBackgroundColor', ['v' => $colorName[$c]])">
                        <x-kole::button :label="t('pages.popovers.texts.'.$c)" :severity="$c" appearance="soft" format="rectangle" />
                    </x-kole::popover>
                @endforeach
            </div>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.popovers.sections.closesNextClick')" :description="t('pages.popovers.texts.anyClickEvenPopover')">
                <div class="demo-line">
                    @foreach (array_keys($directions) as $i => $pos)
                        <x-kole::popover trigger="focus" :position="$pos" :title="t('pages.popovers.texts.dismissiblePopover')" :content="t('pages.popovers.texts.hereSomeInterestingContent')">
                            <x-kole::button :label="$directions[$pos]" :severity="['primary', 'secondary', 'info', 'warning'][$i]" format="rectangle" />
                        </x-kole::popover>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.popovers.sections.disabledButton')" :description="t('pages.popovers.texts.opensHoverKeyboardFocus')">
                <div class="demo-line">
                    @foreach (['top', 'right', 'bottom'] as $pos)
                        <x-kole::popover trigger="hover" :position="$pos" :content="t('pages.popovers.texts.actionDisabledRightNow')" tabindex="0">
                            <x-kole::button :label="t('pages.popovers.texts.disabledButton')" format="rectangle" disabled />
                        </x-kole::popover>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.popovers.sections.icons')" :description="t('pages.popovers.texts.hover')">
                <div class="demo-line demo-line--center">
                    @foreach ([['secondary', 'left', 'info', 'Informações'], ['info', 'top', 'circle-question-mark', 'Ajuda'], ['warning', 'bottom', 'triangle-alert', 'Atenção'], ['success', 'right', 'circle-check', 'Tudo certo']] as [$c, $pos, $icon, $label])
                        <x-kole::popover trigger="hover" :color="$c" appearance="solid" :position="$pos" :content="t('pages.popovers.texts.popoverExplainsWhatIcon')">
                            <button type="button" class="demo-popover-icon demo-popover-icon--{{ $c }}" aria-label="{{ tc($label) }}">{!! \Celke\Kole\Icons::svg($icon) !!}</button>
                        </x-kole::popover>
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.popovers.sections.avatars')" :description="t('pages.popovers.texts.clickPersonSeeTheir')">
                <div class="demo-line demo-line--center">
                    @foreach ([['Ana Pereira', 'a', 'primary', 'top', 'Gerente comercial'], ['Bruno Lima', 'b', 'accent', 'right', 'Vendedor'], ['Carla Dias', 'c', 'success', 'bottom', 'Financeiro']] as [$name, $img, $c, $pos, $role])
                        <x-kole::popover :color="$c" appearance="header" :position="$pos" :title="$name" :content="tc($role)">
                            <button type="button" class="demo-popover-avatar" aria-label="{{ $name }}"><x-kole::avatar :name="$name" :photo="'/workbench-assets/img/portrait-letter-'.$img.'.svg'" size="2.5rem" /></button>
                        </x-kole::popover>
                    @endforeach
                </div>
            </x-block>
        </div>

        <x-block :title="t('pages.popovers.sections.freeContent')" :description="t('pages.popovers.texts.contentCanHaveFormatted')">
            <div class="demo-line">
                <x-kole::popover :title="t('pages.popovers.texts.orderPed20260042')" position="right" width="19rem">
                    <x-kole::button :label="t('pages.popovers.texts.orderSummary')" icon="package" appearance="outline" format="rectangle" />
                    <x-slot:body>
                        <div class="demo-popover-rich">
                            <p>Mercado Bom Preço · <strong>R$ 1.239,90</strong></p>
                            <p>{{ tc('Entrega prevista para amanhã, das 8h às 12h.') }}</p>
                            <div class="demo-line">
                                <x-kole::button :label="tc('Ver pedido')" size="small" format="rectangle" :data-kl-toast="$json(['severity' => 'info', 'title' => tc('Ver pedido'), 'detail' => 'PED-2026-0042'])" />
                                <x-kole::button :label="tc('Copiar código')" size="small" appearance="outline" format="rectangle" :data-kl-toast="$json(['severity' => 'success', 'title' => tc('Copiado'), 'detail' => 'PED-2026-0042'])" />
                            </div>
                        </div>
                    </x-slot:body>
                </x-kole::popover>
            </div>
        </x-block>
    </div>
</x-layouts.demo>
