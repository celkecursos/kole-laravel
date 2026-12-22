{{--
    The template website's frame (kole-react demo/pages/site/Site.tsx): SiteShell with the menu, the notice
    strip, the footer and the support chat. Replace "Sua Marca" and the texts with the company's.
    `nav` and `home` swap the menu and the brand's link (the public exams pages have their own).
--}}
@props(['title' => null, 'nav' => null, 'home' => '/site'])
@php
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $brand = tc('Sua Marca');
    $logo = '/workbench-assets/img/site-logo.svg';
    $nav ??= [['label' => $s('home'), 'route' => '/site'], ['label' => $s('about'), 'route' => '/site/about'], ['label' => $s('services'), 'route' => '/site/services'], ['label' => t('pages.siteCourses.texts.courses'), 'route' => '/site/courses'],
        ['label' => $s('blog'), 'route' => '/site/blog'], ['label' => $s('contact'), 'route' => '/site/contact']];
    $support = json_encode([
        'name' => $brand,
        'answers' => [
            'plans' => tc('Temos três planos: Essencial, Profissional e Empresarial. Todos têm 14 dias grátis, e a página Serviços compara o que cada um inclui.'),
            'support' => tc('O suporte atende de segunda a sexta, das 8h às 18h, pelo (11) 0000-0000 ou pelo e-mail contato@suamarca.com.'),
            'invoice' => tc('Sim. A nota fiscal de serviço sai por e-mail assim que o pagamento é confirmado.'),
            'human' => tc('Boa pergunta! Vou passar para a nossa equipe, que responde por aqui em poucos minutos.'),
        ],
    ], JSON_UNESCAPED_UNICODE);
@endphp
<x-kole::page :title="($title ? $title.' · ' : '').$brand">
    <x-slot:head>
        <link rel="icon" href="/workbench-assets/favicon.ico">
        <link rel="stylesheet" href="/kole/css/kole.css">
        <link rel="stylesheet" href="/workbench-assets/demo.css">
        <link rel="stylesheet" href="/workbench-assets/workbench.css">
        <link rel="stylesheet" href="/workbench-assets/course-html.css">
        <script type="module" src="/kole/js/kole.js"></script>
        <script type="module" src="/workbench-assets/workbench.js"></script>
    </x-slot:head>
    <x-kole::site-shell :brand="['name' => $brand, 'href' => $home, 'logo' => $logo]" :nav="$nav">
        <x-slot:warning><b>{{ tc('Novidade:') }}</b> {{ tc('conheça a nova versão do nosso serviço.') }} <a href="/site/blog">{{ tc('Saiba mais →') }}</a></x-slot:warning>
        <x-slot:sidebarNotice><span>(11) 0000-0000</span><span>{{ $s('contatoSuamarcaCom') }}</span></x-slot:sidebarNotice>
        <x-slot:actions>
            <x-kole::button :label="$s('sign')" severity="secondary" appearance="outline" href="/login" />
            <x-kole::button :label="$s('contactUs')" href="/site/contact" />
        </x-slot:actions>

        {{ $slot }}

        {{-- support chat: canned answers to frequent questions (on a real site, an assistant or the team) --}}
        <x-kole::chat-widget :title="$s('talkUs')" :subtitle="$s('weReplyFewMinutes')" :button-label="$s('talkUs')" :unread="1" data-wb-site-support="{{ $support }}" data-contact="{{ $s('goContact') }}">
            <x-kole::chat :label="$s('support')">
                <x-slot:empty>
                    <x-kole::chat-welcome appearance="pills" icon="message-circle" :title="$s('hiHowCanWe')" :description="$s('pickOneFrequentlyAsked')"
                                          :suggestions="[['title' => $s('whatPlans')], ['title' => $s('howDoIReach')], ['title' => $s('doYouIssueInvoices')]]" />
                </x-slot:empty>
                <x-slot:field><x-kole::message-input :placeholder="$s('writeYourMessage')" /></x-slot:field>
            </x-kole::chat>
        </x-kole::chat-widget>

        <x-slot:footer>
            <x-kole::site-footer :name="$brand" :description="$s('sentenceSumsUpWhat')" :copyright="'© 2026 '.$brand.'. '.tc('Todos os direitos reservados.')"
                                 :columns="[
                                     ['title' => $s('navigation'), 'links' => $nav],
                                     ['title' => $s('legal'), 'links' => [['label' => $s('termsUse'), 'route' => '/site/terms'], ['label' => $s('privacyPolicy'), 'route' => '/site/privacy'], ['label' => $s('cookies'), 'route' => '/site/cookies']]],
                                 ]"
                                 :social="[['label' => $s('instagram'), 'route' => '/site'], ['label' => $s('linkedin'), 'route' => '/site'], ['label' => $s('youtube'), 'route' => '/site']]">
                <x-slot:extra><x-kole::newsletter appearance="row" :button-label="$s('subscribe')" /></x-slot:extra>
            </x-kole::site-footer>
        </x-slot:footer>
    </x-kole::site-shell>
    <template data-wb-site-contact><x-kole::button :label="$s('goContact')" icon="mail" severity="secondary" appearance="outline" size="small" href="/site/contact" /></template>
</x-kole::page>
