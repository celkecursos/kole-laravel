{{-- kole-react demo/pages/site/Site.tsx (Cookies) --}}
@php
    use Workbench\App\Docs\DemoSite as H;
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $r = fn (string $k, array $v = []) => rich('pages.site.texts.'.$k, $v);
    $sections = [
        ['o-que-sao', $s('whatCookies'), H::tag('p', $s('cookiesSmallFilesWebsite'))],
        ['tipos', $s('cookiesWeUse'), H::tag('ul', H::tag('li', $r('necessaryKeepSessionSecurity')), H::tag('li', $r('performanceMeasureAggregateWhich')), H::tag('li', $r('marketingShowMoreRelevant')))],
        ['terceiros', $s('thirdPartyCookies'), H::tag('p', $s('someAnalyticsAdvertisingTools'))],
        ['controle', $s('howControlCookies'), H::join(H::tag('p', $s('youCanAcceptRefuse')), H::tag('p', $s('youCanAlsoDelete')))],
        ['prazo', $s('howLong'), H::tag('p', $s('sessionCookiesDisappearWhen'))],
        ['alteracoes-cookies', $s('changesPolicy'), H::tag('p', $s('policyMayChangeWhen'))],
        ['contato-cookies', $s('contact'), H::legalContact()],
    ];
@endphp
<x-layouts.site :title="$s('cookiePolicy')">
    <x-site.legal :current="$s('cookiePolicy')" :title="$s('cookiePolicy')" update="05/11/2026" :sections="$sections">
        <x-slot:intro><p>{{ $s('policyExplainsWhatCookies') }}<b>{{ tc('Sua Marca') }}</b>{{ $s('usesHowYouCan') }}<a href="/site/privacy">{{ $s('privacyPolicy') }}</a>.</p></x-slot:intro>
    </x-site.legal>
</x-layouts.site>
