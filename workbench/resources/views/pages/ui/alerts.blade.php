{{-- kole-react demo/pages/ui/Alerts.tsx --}}
@php
    $colors = [
        ['primary', 'principal'], ['accent', 'de destaque'], ['success', 'de sucesso'], ['danger', 'de erro'],
        ['warning', 'de atenção'], ['info', 'informativo'], ['neutral', 'neutro'],
    ];
    $main = array_values(array_filter($colors, fn ($c) => in_array($c[0], ['primary', 'accent', 'warning', 'danger'], true)));
    $people = [
        [t('pages.alerts.texts.anaPereira'), 'ana'], [t('pages.alerts.texts.brunoLima'), 'bruno'],
        [t('pages.alerts.texts.carlaDias'), 'carla'], [t('pages.alerts.texts.danielMoreira'), 'daniel'],
    ];
@endphp
<x-layouts.demo :title="t('pages.alerts.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.alerts.title')" icon="triangle-alert" breadcrumb />
        <div class="demo-columns">
            <x-block :title="t('pages.alerts.sections.default')">
                @foreach ($colors as [$color, $name])
                    <x-kole::alert :severity="$color" :icon="false" :message="t('pages.alerts.texts.simpleAlertCheckOut', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.links')">
                @foreach ($colors as [$color, $name])
                    <x-kole::alert :severity="$color" :icon="false">{{ t('pages.alerts.texts.alert', ['name' => $name]) }}<a href="/ui/alerts">{{ t('pages.alerts.texts.sampleLink') }}</a>{{ t('pages.alerts.texts.clickIfYouLike') }}</x-kole::alert>
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.solid')">
                @foreach ($colors as [$color, $name])
                    <x-kole::alert :severity="$color" appearance="solid" :icon="false" dismissible :message="t('pages.alerts.texts.solidAlertCheckOut', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.outline')">
                @foreach ($colors as [$color, $name])
                    <x-kole::alert :severity="$color" appearance="outline" :icon="false" dismissible :message="t('pages.alerts.texts.outlineAlertCheckOut', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.dismissible')" :description="t('pages.alerts.texts.removesAlertScreen')">
                <x-kole::alert severity="warning" :icon="false" dismissible>{{ rich('pages.alerts.texts.attentionCheckDeliveryFields') }}</x-kole::alert>
            </x-block>
            <x-block :title="t('pages.alerts.sections.roundedSolid')">
                @foreach ($main as [$color, $name])
                    <x-kole::alert :severity="$color" appearance="solid" format="pill" :icon="false" dismissible :message="t('pages.alerts.texts.roundedSolidAlertCheck', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.roundedOutline')">
                @foreach ($main as [$color, $name])
                    <x-kole::alert :severity="$color" appearance="outline" format="pill" :icon="false" dismissible :message="t('pages.alerts.texts.roundedOutlineAlertCheck', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.solidShadows')">
                @foreach (['primary', 'accent'] as $color)
                    @foreach (['small', 'medium', 'large'] as $s)
                        <x-kole::alert :severity="$color" appearance="solid" :shadow="$s" :icon="false" dismissible :message="t('pages.alerts.texts.solidAlertShadow', ['s' => $s])" />
                    @endforeach
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.defaultShadows')">
                @foreach (['primary', 'accent'] as $color)
                    @foreach (['small', 'medium', 'large'] as $s)
                        <x-kole::alert :severity="$color" :shadow="$s" :icon="false" :message="t('pages.alerts.texts.alertShadow', ['s' => $s])" />
                    @endforeach
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.roundedDefault')">
                @foreach ($main as [$color, $name])
                    <x-kole::alert :severity="$color" format="pill" :icon="false" dismissible :message="t('pages.alerts.texts.roundedAlertCheckOut', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.roundedHighlighted')">
                @foreach ($main as [$color, $name])
                    <x-kole::alert :severity="$color" format="pill" :icon="false" dismissible close-button="circle" :message="t('pages.alerts.texts.roundedAlertCheckOut', ['name' => $name])" />
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.icons')">
                <x-kole::alert severity="primary" :message="t('pages.alerts.texts.sampleAlertIcon')" />
                <x-kole::alert severity="success" :message="t('pages.alerts.texts.paymentConfirmed')" />
                <x-kole::alert severity="warning" :message="t('pages.alerts.texts.coffeeStockBelowMinimum')" />
                <x-kole::alert severity="danger" :message="t('pages.alerts.texts.failedIssueInvoice')" />
            </x-block>
            <x-block :title="t('pages.alerts.sections.accentSideBorder')">
                <x-kole::alert severity="primary" appearance="accent" shadow="small" dismissible :message="t('pages.alerts.texts.primaryAlertIcon')" />
                <x-kole::alert severity="success" appearance="accent" shadow="small" dismissible :message="t('pages.alerts.texts.successAlertIcon')" />
                <x-kole::alert severity="warning" appearance="accent" shadow="small" dismissible :message="t('pages.alerts.texts.warningAlertIcon')" />
                <x-kole::alert severity="danger" appearance="accent" shadow="small" dismissible :message="t('pages.alerts.texts.errorAlertIcon')" />
            </x-block>
            <x-block :title="t('pages.alerts.sections.image')">
                @foreach ($people as $i => [$name, $photo])
                    <x-kole::alert :severity="$main[$i][0]" format="pill" dismissible :message="t('pages.alerts.texts.commentedOrderPed2026', ['name' => $name, 'v' => 42 + $i])">
                        <x-slot:media><x-kole::avatar :name="$name" :photo="'/workbench-assets/img/portrait-'.$photo.'.svg'" size="1.75rem" /></x-slot:media>
                    </x-kole::alert>
                @endforeach
            </x-block>
            <x-block :title="t('pages.alerts.sections.imagesDifferentSizes')">
                @foreach ($people as $i => [$name, $photo])
                    <x-kole::alert :severity="$main[$i][0]" dismissible :message="t('pages.alerts.texts.updatedCustomerRecord', ['name' => $name])">
                        <x-slot:media><x-kole::avatar :name="$name" :photo="'/workbench-assets/img/portrait-'.$photo.'.svg'" format="square" :size="(1.5 + $i * 0.5).'rem'" /></x-slot:media>
                    </x-kole::alert>
                @endforeach
            </x-block>
        </div>

        @php
            $boxes = [
                ['primary', 'solid', 'informationAlert', 'theresNewVersionPrice', ['notNow', 'open']],
                ['accent', 'solid', 'accentAlert', 'monthlyTarget92Reached', ['close']],
                ['warning', 'solid', 'warningAlert', 'n3OrdersWithoutPayment', ['ignore', 'view']],
                ['danger', 'solid', 'errorAlert', 'bankIntegrationFailed', ['close', 'tryAgain']],
                ['primary', 'outline', 'informationAlert', 'theresNewVersionPrice', ['notNow', 'open']],
                ['success', 'outline', 'successAlert', 'dailyBackupCompleted', ['close']],
                ['warning', 'outline', 'warningAlert', 'digitalCertificateExpires10', ['later', 'renew']],
                ['danger', 'outline', 'errorAlert', 'emailCustomerCouldNot', ['close', 'resend']],
            ];
        @endphp
        <div class="demo-columns-4">
            @foreach ($boxes as [$color, $appearance, $title, $message, $links])
                <x-kole::alert :severity="$color" :appearance="$appearance" :title="t('pages.alerts.texts.'.$title)" :message="t('pages.alerts.texts.'.$message)" dismissible>
                    <x-slot:actions>
                        @foreach ($links as $l)
                            <a href="/ui/alerts">{{ t('pages.alerts.texts.'.$l) }}</a>
                        @endforeach
                    </x-slot:actions>
                </x-kole::alert>
            @endforeach
        </div>

        <x-block :title="t('pages.alerts.sections.additionalContent')">
            <div class="demo-columns">
                @foreach (['primary', 'accent', 'success', 'warning'] as $color)
                    <x-kole::alert :severity="$color" appearance="band" :icon="false" :title="t('pages.alerts.texts.thanksLettingUsKnow')" dismissible>{{ t('pages.alerts.texts.weReceivedReportAbout') }}<a href="/ui/alerts">{{ t('pages.alerts.texts.followSupport') }}</a>.</x-kole::alert>
                @endforeach
            </div>
        </x-block>

        <div class="demo-columns-4">
            <x-kole::alert severity="primary" appearance="card" icon="info" :title="t('pages.alerts.texts.information')" :message="t('pages.alerts.texts.alertShowsInformationRelated')" dismissible>
                <x-slot:actions>
                    <x-kole::button :label="t('pages.alerts.texts.decline')" severity="danger" appearance="outline" />
                    <x-kole::button :label="t('pages.alerts.texts.accept')" />
                </x-slot:actions>
            </x-kole::alert>
            <x-kole::alert severity="success" appearance="card" :title="t('pages.alerts.texts.confirmed')" :message="t('pages.alerts.texts.alertConfirmsOperationWas')" dismissible>
                <x-slot:actions><x-kole::button :label="t('pages.alerts.texts.close')" severity="success" /></x-slot:actions>
            </x-kole::alert>
            <x-kole::alert severity="warning" appearance="card" :title="t('pages.alerts.texts.attention')" :message="t('pages.alerts.texts.alertWarnsAboutSomething')" dismissible>
                <x-slot:actions>
                    <x-kole::button :label="t('pages.alerts.texts.back')" severity="secondary" appearance="outline" />
                    <x-kole::button :label="t('pages.alerts.texts.continue')" severity="warning" />
                </x-slot:actions>
            </x-kole::alert>
            <x-kole::alert severity="danger" appearance="card" icon="circle-alert" :title="t('pages.alerts.texts.error')" :message="t('pages.alerts.texts.alertWarnsAboutAction')" dismissible>
                <x-slot:actions><x-kole::button :label="t('pages.alerts.texts.delete')" icon="trash-2" severity="danger" /></x-slot:actions>
            </x-kole::alert>
        </div>
    </div>
</x-layouts.demo>
