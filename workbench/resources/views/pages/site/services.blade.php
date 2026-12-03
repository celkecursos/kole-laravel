{{-- kole-react demo/pages/site/Site.tsx (Services) — the monthly/yearly tabs switch the prices in the page --}}
@php
    $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v);
    $plans = [
        ['basic', 'thoseJustStarting', '49', '39', ['essentialFeature1', 'essentialFeature2', 'emailSupport', 'n1User'], false],
        ['professional', 'growingBusinesses', '99', '79', ['everythingBasic', 'advancedFeature1', 'advancedFeature2', 'prioritySupport', 'up5Users'], true],
        ['enterprise', 'largerTeams', '199', '159', ['everythingProfessional', 'customIntegrations', 'accountManager', 'unlimitedUsers'], false],
    ];
@endphp
<x-layouts.site :title="$s('services')">
    <x-kole::hero-section :title="$s('servicesPlansEveryNeed')" :description="$s('presentWhatYouOffer')">
        <x-slot:top><x-kole::breadcrumb :items="[['label' => $s('home'), 'route' => '/site', 'icon' => 'house'], ['label' => $s('services')]]" /></x-slot:top>
    </x-kole::hero-section>
    <x-kole::site-section :label="$s('services')">
        <div class="demo-site-grid demo-site-grid--340">
            @foreach ([['package', 'Serviço ou produto 1'], ['pencil', 'Serviço ou produto 2'], ['chart-line', 'Serviço ou produto 3'], ['message-square', 'Serviço ou produto 4']] as [$icon, $title])
                <x-kole::feature-card format="horizontal" :icon="$icon" :title="tc($title)">
                    {{ $s('shortDescriptionWhatIncluded') }}
                    <x-slot:action><a class="demo-site-link" href="/site/contact">{{ $s('learnMore') }}</a></x-slot:action>
                </x-kole::feature-card>
            @endforeach
        </div>
    </x-kole::site-section>
    <x-kole::site-section spacing="wide" :label="$s('plans')">
        <x-kole::section-header :title="$s('plans')" :description="$s('chooseWhatMakesMost')" align="center" />
        <div class="demo-site-center">
            <x-kole::tabs id="wb-billing" variant="segmented" :label="$s('billing')" :tabs="[['value' => 'mensal', 'label' => $s('monthly')], ['value' => 'anual', 'label' => $s('yearly20')]]" />
        </div>
        @foreach (['mensal', 'anual'] as $billing)
            <div class="demo-site-grid demo-site-grid--300 demo-site-plans" data-wb-billing="{{ $billing }}" @if ($billing === 'anual') hidden @endif>
                @foreach ($plans as [$name, $desc, $monthly, $yearly, $items, $accent])
                    <x-kole::pricing-card :name="$s($name)" :description="$s($desc)" :price="$billing === 'anual' ? $yearly : $monthly" :period="$billing === 'anual' ? tc('/mês, cobrado anual') : tc('/mês')"
                                          :items="array_map($s, $items)" :featured="$accent">
                        <x-slot:action>
                            <x-kole::button :label="$s('subscribe2', ['name' => $s($name)])" block size="large" :severity="$accent ? 'accent' : 'secondary'" :appearance="$accent ? 'solid' : 'outline'" href="/site/contact" />
                        </x-slot:action>
                    </x-kole::pricing-card>
                @endforeach
            </div>
        @endforeach
    </x-kole::site-section>
</x-layouts.site>
