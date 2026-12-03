{{-- kole-react demo/pages/site/Site.tsx (Home) — $band: dark · light --}}
@php
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $posts = \Workbench\App\Docs\DemoSite::posts();
    $highlights = [['zap', 'quickStart', 'explainOneSentenceHow'], ['shield', 'safeReliable', 'talkAboutGuaranteesCertifications'], ['chart-line', 'measuredResults', 'showHowCustomerFollows'],
        ['users', 'specializedTeam', 'highlightExperiencePeopleBehind'], ['clock', 'responsiveSupport', 'responseTimesHoursAvailability'], ['message-square', 'humanSupport', 'contactChannelsHowCustomer']];
    $faq = [['howDoesSupportWork', 'explainHereSupportStep'], ['whatPaymentMethods', 'listAcceptedMethodsCard'], ['canICancelWhenever', 'describeCancellationPolicyClearly'], ['doYouServeAll', 'stateYourServiceArea']];
@endphp
<x-layouts.site>
    @php
        $buttons = new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
            '<div class="demo-line"><x-kole::button :label="$a" size="large" :severity="$sev" href="/site/contact" /><x-kole::button :label="$b" size="large" severity="secondary" appearance="outline" href="/site/services" /></div>',
            ['a' => $s('getStarted'), 'b' => $s('seeServices'), 'sev' => $band === 'dark' ? 'accent' : 'primary']));
    @endphp
    @if ($band === 'dark')
        <x-kole::hero-section :eyebrow-badge="$s('yourSloganNewsHere')" :title="$s('strongSentenceSaysWhat')" :highlight="tc('negócio')" :description="$s('shortParagraphExplainingWho')">
            <x-slot:aside>
                <div class="demo-site-hero-media">
                    <div class="demo-site-hero-background" aria-hidden="true"></div>
                    <x-site.img :legend="$s('mainImageProductMockup')" ratio="5 / 4" class="demo-site-img--dark" />
                    <div class="demo-site-hero-seal">
                        <span class="demo-site-hero-seal-icon" aria-hidden="true">✓</span>
                        <span>{{ rich('pages.site.texts.quickHighlight') }}<span>{{ $s('differentiatorOneLine') }}</span></span>
                    </div>
                </div>
            </x-slot:aside>
            {{ $buttons }}
            <x-kole::stats-bar appearance="simple" :label="$s('companyFigures')" :items="[
                ['value' => '+1.200', 'label' => $s('customersServed')], ['value' => '4,9/5', 'label' => $s('averageRating')], ['value' => tc('10 anos'), 'label' => $s('market')],
            ]" />
        </x-kole::hero-section>
    @else
        <x-kole::hero-section appearance="light" :eyebrow-badge="$s('yourSloganNewsHere')" :title="$s('strongSentenceSaysWhat')" :highlight="tc('negócio')" :description="$s('shortParagraphExplainingWho')">
            <x-slot:media><x-site.img :legend="$s('mainImageProductMockup')" ratio="16 / 7" /></x-slot:media>
            {{ $buttons }}
        </x-kole::hero-section>
    @endif

    <x-kole::site-section spacing="compact" :label="$s('customers')">
        <div class="demo-site-logos">
            <span>{{ $s('whoAlreadyTrustsUs') }}</span>
            <ul>@foreach (['LOGO 1', 'LOGO 2', 'LOGO 3', 'LOGO 4', 'LOGO 5', 'LOGO 6'] as $l)<li>{{ $l }}</li>@endforeach</ul>
        </div>
    </x-kole::site-section>

    <x-kole::site-section :label="$s('differentiators')">
        <x-kole::section-header :eyebrow="$s('differentiators')" :title="$s('whyChoose', ['BRAND' => tc('Sua Marca')])" :description="$s('listMainBenefitsEach')" />
        <div class="demo-site-grid demo-site-grid--300">
            @foreach ($highlights as [$icon, $title, $text])
                <x-kole::feature-card :icon="$icon" :title="$s($title)">{{ $s($text) }}</x-kole::feature-card>
            @endforeach
        </div>
    </x-kole::site-section>

    <x-kole::site-section :label="$s('howWorks')">
        <div class="demo-site-split">
            <x-site.img :legend="$s('photoTeamSpaceProduct')" ratio="4 / 3" />
            <div class="demo-stack">
                <x-kole::section-header :eyebrow="$s('howWorks')" :title="$s('firstContactResultsThree')" />
                <x-kole::numbered-list :label="$s('steps')" :items="[
                    ['title' => $s('firstContact'), 'description' => $s('customerTellsUsWhat')],
                    ['title' => $s('tailoredProposal'), 'description' => $s('youPresentSolutionDeadlines')],
                    ['title' => $s('deliveryFollowUp'), 'description' => $s('workDoneFollowedUp')],
                ]" />
            </div>
        </div>
    </x-kole::site-section>

    <x-kole::site-section spacing="compact" :label="$s('figures')">
        <x-kole::stats-bar :label="$s('companyFigures')" :items="[
            ['value' => '1.200', 'suffix' => '+', 'label' => $s('customersServed')], ['value' => '98', 'suffix' => '%', 'label' => $s('satisfaction')],
            ['value' => '24', 'suffix' => 'h', 'label' => $s('firstReply')], ['value' => '10', 'label' => $s('yearsExperience')],
        ]" />
    </x-kole::site-section>

    <x-kole::site-section :label="$s('testimonials')">
        <x-kole::section-header :eyebrow="$s('testimonials')" :title="$s('whatCustomersSay')" />
        <div class="demo-site-grid demo-site-grid--320">
            <x-kole::testimonial-card :text="$s('roomRealCustomerTestimonial')" :name="tc('Nome do Cliente')" :role="tc('Cargo · Empresa')" />
            <x-kole::testimonial-card :text="$s('anotherShortTestimonialHighlighting')" :name="tc('Nome do Cliente')" :role="tc('Cargo · Empresa')" />
            <x-kole::testimonial-card :text="$s('thirdTestimonialReinforcingTrust')" :name="tc('Nome do Cliente')" :role="tc('Cargo · Empresa')" :rating="4" />
        </div>
    </x-kole::site-section>

    <x-kole::site-section :label="$s('blog')">
        <x-kole::section-header :eyebrow="$s('blog')" :title="$s('recentContent')">
            <x-slot:action><a class="demo-site-link" href="/site/blog">{{ $s('seeAll') }}</a></x-slot:action>
        </x-kole::section-header>
        <div class="demo-site-grid demo-site-grid--300">
            @foreach (array_slice($posts, 0, 3) as $p)
                <x-kole::content-card href="/site/blog/post" :title="tc($p['title'])">
                    <x-slot:media><x-site.img :legend="$s('postImage')" /></x-slot:media>
                    <x-slot:tags><x-kole::badge color="primary" appearance="soft" format="pill" :label="$p['cat']" /><span>{{ $p['date'] }}</span></x-slot:tags>
                </x-kole::content-card>
            @endforeach
        </div>
    </x-kole::site-section>

    <x-kole::site-section width="narrow" :label="$s('frequentlyAskedQuestions')">
        <x-kole::section-header :eyebrow="$s('questions')" :title="$s('frequentlyAskedQuestions')" align="center" />
        <x-kole::accordion icon="more" :default-open-items="['0']">
            @foreach ($faq as $i => [$q, $a])
                <x-kole::accordion-item :value="(string) $i" :title="$s($q)">{{ $s($a) }}</x-kole::accordion-item>
            @endforeach
        </x-kole::accordion>
    </x-kole::site-section>

    <x-kole::site-section spacing="wide" :label="$s('contact')">
        <x-kole::cta-banner :title="$s('readyStartTalkOur')" :description="$s('supportingLineMainPromise')">
            <x-slot:actions>
                <x-kole::button :label="$s('requestContact')" size="large" severity="accent" href="/site/contact" />
                <x-kole::button :label="$s('seePlans')" size="large" appearance="outline" href="/site/services" />
            </x-slot:actions>
        </x-kole::cta-banner>
    </x-kole::site-section>
</x-layouts.site>
