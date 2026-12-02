{{-- kole-react demo/pages/site/Site.tsx (About) --}}
@php $s = fn (string $k, array $v = []) => t('pages.site.texts.'.$k, $v); @endphp
<x-layouts.site :title="$s('about')">
    <x-site.page-header :current="$s('about')" :title="$s('sentenceAboutMissionStory', ['BRAND' => tc('Sua Marca')])" :description="$s('tellFewLinesWhen')" />
    <x-kole::site-section :label="$s('ourStory')">
        <div class="demo-site-split">
            <div class="demo-site-text">
                <h2>{{ $s('ourStory') }}</h2>
                <p>{{ $s('blockLongerTextAbout') }}</p>
                <p>{{ $s('secondParagraphCanTalk') }}</p>
                <x-kole::stats-bar appearance="cards" :label="$s('companyFigures2')" :items="[
                    ['value' => '10', 'label' => $s('years')], ['value' => '1.200', 'suffix' => '+', 'label' => $s('customers2')], ['value' => '25', 'label' => $s('people')],
                ]" />
            </div>
            <x-site.img :legend="$s('companyPhoto')" ratio="1" />
        </div>
    </x-kole::site-section>
    <x-kole::site-section spacing="compact" :label="$s('ourValues')">
        <x-kole::section-header :title="$s('ourValues')" />
        <div class="demo-site-grid demo-site-grid--260">
            @foreach ([['Transparência', 'Comunicação clara em todas as etapas.'], ['Qualidade', 'Cuidado com cada detalhe da entrega.'], ['Proximidade', 'Atendimento humano e acessível.'], ['Evolução', 'Melhoria contínua do que fazemos.']] as $i => [$title, $text])
                <x-kole::feature-card :number="str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)" :title="tc($title)">{{ tc($text) }}</x-kole::feature-card>
            @endforeach
        </div>
    </x-kole::site-section>
    <x-kole::site-section spacing="wide" :label="$s('team')">
        <x-kole::section-header :title="$s('team')" />
        <div class="demo-site-grid demo-site-grid--220">
            @foreach (['Fundador(a)', 'Diretor(a) de Operações', 'Atendimento', 'Marketing'] as $role)
                <x-kole::content-card class="demo-site-person" :title="$s('firstLast')" :summary="tc($role)">
                    <x-slot:media><x-site.img :legend="$s('photo')" /></x-slot:media>
                </x-kole::content-card>
            @endforeach
        </div>
    </x-kole::site-section>
</x-layouts.site>
