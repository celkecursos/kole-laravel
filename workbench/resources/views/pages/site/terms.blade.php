{{-- kole-react demo/pages/site/Site.tsx (Terms) --}}
@php
    use Workbench\App\Docs\DemoSite as H;
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $r = fn (string $k, array $v = []) => rich('pages.site.texts.'.$k, $v);
    $b = ['BRAND' => tc('Sua Marca')];
    $sections = [
        ['aceitacao', $s('acceptanceTerms'), H::join(H::tag('p', $s('creatingAccountUsingServices'), H::link('/site/privacy', $s('privacyPolicy')), $s('ifYouDoNot')), H::tag('p', $s('anyoneUsingServicesBehalf')))],
        ['definicoes', $s('definitions'), H::tag('ul', H::tag('li', $r('servicesWebsiteAppsEverything', $b)), H::tag('li', $r('userPersonWhoAccesses')), H::tag('li', $r('accountPersonalNonTransferable')))],
        ['cadastro', $s('registrationAccount'), H::join(H::tag('p', $s('someFeaturesRequireCreating')), H::tag('p', $s('ifYouNoticeAny', $b)))],
        ['uso', $s('permittedUse'), H::join(H::tag('p', $s('youAgreeUseServices')), H::tag('ol', ...array_map(fn ($k) => H::tag('li', $s($k)), ['tryAccessAreasAccounts', 'sendIllegalOffensiveContent', 'copyResellExploitServices', 'useBotsProgramsOverload'])))],
        ['pagamentos', $s('paymentsCancellation'), H::join(H::tag('p', $s('pricesPaymentMethodsTerms'), H::link('/site/services', $s('servicesPlans')), $s('pageSubscriptionsRenewAutomatically')), H::tag('p', $s('youCanCancelWhenever')))],
        ['propriedade', $s('intellectualProperty'), H::tag('p', $s('trademarksLogosTextsImages', $b))],
        ['dados', $s('privacyPersonalData'), H::tag('p', $s('weProcessPersonalData'), H::link('/site/privacy', $s('privacyPolicy')), $s('useCookiesCovered'), H::link('/site/cookies', $s('cookiePolicy')), '.')],
        ['responsabilidade', $s('limitationLiability'), H::tag('p', $s('weWorkKeepServices', $b))],
        ['alteracoes', $s('changesTheseTerms'), H::tag('p', $s('theseTermsMayChange'))],
        ['foro', $s('governingLawJurisdiction'), H::tag('p', $s('theseTermsFollowBrazilian'))],
        ['contato', $s('contact'), H::legalContact()],
    ];
@endphp
<x-layouts.site :title="$s('termsUse2')">
    <x-site.legal :current="$s('termsUse2')" :title="$s('termsUse2')" update="05/11/2026" :sections="$sections">
        <x-slot:intro><p>{{ $s('theseTermsUseGovern') }}<b>{{ tc('Sua Marca') }}</b>{{ $s('readCarefullyUsingAny') }}</p></x-slot:intro>
    </x-site.legal>
</x-layouts.site>
