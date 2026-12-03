{{-- kole-react demo/pages/ui/Toasts.tsx --}}
@php
    $positions = ['top-left' => 'topLeft', 'top-center' => 'topCenter', 'top-right' => 'topRight', 'middle-left' => 'middleLeft', 'middle-center' => 'middleCenter',
        'middle-right' => 'middleRight', 'bottom-left' => 'bottomLeft', 'bottom-center' => 'bottomCenter', 'bottom-right' => 'bottomRight'];
    $colors = ['primary', 'secondary', 'warning', 'info', 'success', 'danger'];
    $json = fn (array $o) => json_encode($o, JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="t('pages.toasts.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.toasts.title')" icon="bell" breadcrumb />

        <x-block :title="t('pages.toasts.sections.positions')" :description="t('pages.toasts.texts.usetoastShowEachPosition')">
            <div class="demo-line">
                @foreach ($positions as $pos => $key)
                    @php $label = t('pages.toasts.texts.'.$key); @endphp
                    <x-kole::button :label="$label" appearance="outline" format="rectangle"
                                    :data-kl-toast="$json(['title' => t('pages.toasts.texts.celkeKole'), 'detail' => t('pages.toasts.texts.notice', ['value' => mb_strtolower($label)]), 'position' => $pos, 'appearance' => 'default', 'icon' => 'bell'])" />
                @endforeach
            </div>
        </x-block>

        <div class="demo-columns">
            <x-block :title="t('pages.toasts.sections.softColors')" :description="t('pages.toasts.texts.lightBackgroundColorDefault')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::button :label="t('pages.toasts.texts.'.$c)" :severity="$c" appearance="soft" format="rectangle"
                                        :data-kl-toast="$json(['title' => t('pages.toasts.texts.'.$c), 'detail' => t('pages.toasts.texts.yourNoticeShowsUp'), 'color' => $c, 'icon' => 'bell'])" />
                    @endforeach
                </div>
            </x-block>
            <x-block :title="t('pages.toasts.sections.solidColors')">
                <div class="demo-line">
                    @foreach ($colors as $c)
                        <x-kole::button :label="t('pages.toasts.texts.'.$c)" :severity="$c" format="rectangle"
                                        :data-kl-toast="$json(['title' => t('pages.toasts.texts.'.$c), 'detail' => t('pages.toasts.texts.yourNoticeShowsUp'), 'color' => $c, 'appearance' => 'solid', 'icon' => 'bell'])" />
                    @endforeach
                </div>
            </x-block>
        </div>

        <div class="demo-columns-3">
            <div class="demo-stack">
                <x-block :title="t('pages.toasts.sections.liveExample')" :description="t('pages.toasts.texts.successInfoWarningDanger')">
                    <div class="demo-line">
                        <x-kole::button :label="t('pages.toasts.texts.showToast')" format="rectangle"
                                        :data-kl-toast="$json(['severity' => 'success', 'title' => t('pages.toasts.texts.orderSaved'), 'detail' => t('pages.toasts.texts.ped20260042Was')])" />
                        <x-kole::button :label="t('pages.toasts.texts.error')" severity="danger" appearance="outline" format="rectangle"
                                        :data-kl-toast="$json(['severity' => 'danger', 'title' => t('pages.toasts.texts.failedSave'), 'detail' => t('pages.toasts.texts.tryAgainMoment')])" />
                    </div>
                </x-block>
                <x-block :title="t('pages.toasts.sections.colorSchemes')" :description="t('pages.toasts.texts.fixedSolidToastsText')">
                    <div class="demo-toasts-stack">
                        @foreach (['primary' => 'primária', 'accent' => 'de destaque', 'success' => 'de sucesso', 'info' => 'informativa'] as $c => $name)
                            <x-kole::toast :color="$c" appearance="solid" :detail="t('pages.toasts.texts.hiNoticeColor', ['name' => tc($name)])" closable />
                        @endforeach
                    </div>
                </x-block>
            </div>

            <div class="demo-stack">
                <x-block :title="t('pages.toasts.sections.basic')" :description="t('pages.toasts.texts.templateHeaderIconTitle')">
                    <x-kole::toast variant="header" appearance="default" icon="bell" :title="t('pages.toasts.texts.celkeKole')" time="há 11 min" :detail="t('pages.toasts.texts.hiNoticeMessage')" closable />
                </x-block>
                <x-block :title="t('pages.toasts.sections.stacked')" :description="t('pages.toasts.texts.severalNoticesOneBelow')">
                    <div class="demo-toasts-stack">
                        <x-kole::toast variant="header" appearance="default" icon="bell" :title="t('pages.toasts.texts.celkeKole')" time="agora" :detail="t('pages.toasts.texts.seeJustLike')" closable />
                        <x-kole::toast variant="header" appearance="default" icon="bell" :title="t('pages.toasts.texts.celkeKole')" time="há 2 s" :detail="t('pages.toasts.texts.headsUpNoticesStack')" closable />
                    </div>
                </x-block>
            </div>

            <div class="demo-stack">
                <x-block :title="t('pages.toasts.sections.translucent')" :description="t('pages.toasts.texts.frostedGlassLetsBackground')">
                    <div class="demo-toasts-background">
                        <x-kole::toast variant="header" appearance="translucent" icon="bell" :title="t('pages.toasts.texts.celkeKole')" time="há 11 min" :detail="t('pages.toasts.texts.hiNoticeMessage')" closable />
                    </div>
                </x-block>
                <x-block :title="t('pages.toasts.sections.customContent')" :description="t('pages.toasts.texts.buttonsLinksInsideNotice')">
                    <div class="demo-toasts-stack">
                        <x-kole::toast appearance="default" :detail="t('pages.toasts.texts.hiNoticeMessage')" closable />
                        <x-kole::toast appearance="default" :detail="t('pages.toasts.texts.hiNoticeMessage')">
                            <x-slot:actions>
                                <x-kole::button :label="t('pages.toasts.texts.doSomething')" size="small" format="rectangle" :data-kl-toast="$json(['severity' => 'success', 'title' => t('pages.toasts.texts.done')])" />
                                <x-kole::button :label="t('pages.toasts.texts.close')" severity="secondary" size="small" format="rectangle" :data-kl-toast="$json(['severity' => 'info', 'title' => t('pages.toasts.texts.justExample'), 'detail' => t('pages.toasts.texts.oneStaysPut')])" />
                            </x-slot:actions>
                        </x-kole::toast>
                    </div>
                </x-block>
            </div>
        </div>

        <x-block :title="t('pages.toasts.sections.centeredFlex')" :description="t('pages.toasts.texts.toastRegularBlockAlign')">
            <div class="demo-toasts-center">
                <x-kole::toast variant="header" appearance="default" icon="bell" :title="t('pages.toasts.texts.celkeKole')" time="há 11 min" :detail="t('pages.toasts.texts.hiNoticeMessage')" />
            </div>
        </x-block>
    </div>
</x-layouts.demo>
