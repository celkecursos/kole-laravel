{{-- kole-react demo/pages/site/Site.tsx (Privacy) --}}
@php
    use Workbench\App\Docs\DemoSite as H;
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $r = fn (string $k, array $v = []) => rich('pages.site.texts.'.$k, $v);
    $li = fn (string $k) => H::tag('li', $s($k));
    $sections = [
        ['controlador', $s('whoLooksAfterYour'), H::tag('p', $s('controllerDataProcessedServices', ['BRAND' => tc('Sua Marca')]))],
        ['coleta', $s('dataWeCollect'), H::tag('ul', H::tag('li', $r('youProvideNameEmail')), H::tag('li', $r('usagePagesVisitedDate')), H::tag('li', $r('paymentHandledPaymentMethod')))],
        ['finalidade', $s('whatWeUseData'), H::tag('ol', ...array_map($li, ['provideContractedServicesSupport', 'sendMessagesAboutAccount', 'complyLegalObligationsSuch', 'keepServicesSecurePrevent']))],
        ['bases', $s('legalBases'), H::tag('p', $s('weProcessDataBased'))],
        ['compartilhamento', $s('sharing'), H::tag('p', $s('weShareDataOnly'))],
        ['guarda', $s('storageSecurity'), H::tag('p', $s('weKeepDataLong'))],
        ['direitos', $s('yourRights'), H::join(H::tag('p', $s('underLgpdYouCan')),
            H::tag('ul', ...array_map($li, ['confirmationWeProcessYour', 'correctionIncompleteOutdatedData', 'deletionDataProcessedYour', 'portabilityAnotherProvider', 'informationAboutWhoWe'])),
            H::tag('blockquote', $s('exerciseYourRightsWrite')))],
        ['cookies-privacidade', $s('cookies'), H::tag('p', $s('weUseCookiesMake'), H::link('/site/cookies', $s('cookiePolicy')), '.')],
        ['alteracoes-privacidade', $s('changesPolicy'), H::tag('p', $s('policyMayChangeDate'))],
        ['contato-privacidade', $s('contact'), H::legalContact()],
    ];
@endphp
<x-layouts.site :title="$s('privacyPolicy')">
    <x-site.legal :current="$s('privacyPolicy')" :title="$s('privacyPolicy')" update="05/11/2026" :sections="$sections">
        <x-slot:intro><p>{{ $s('policyExplainsHow') }}<b>{{ tc('Sua Marca') }}</b>{{ $s('collectsUsesStoresProtects') }}</p></x-slot:intro>
    </x-site.legal>
</x-layouts.site>
