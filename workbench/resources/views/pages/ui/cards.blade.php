{{-- kole-react demo/pages/ui/Cards.tsx --}}
@php
    $x = fn (string $k, array $v = []) => t('pages.cards.texts.'.$k, $v);
    $s = fn (string $k) => t('pages.cards.sections.'.$k);
    $img = [
        'mar' => scene('#1f5fe0', '#0b1a36'), 'afternoon' => scene('#f7931e', '#7a2e0e', '#fff3c4'), 'field' => scene('#4fb3e8', '#15803d'),
        'night' => scene('#0b1a36', '#1f2a44', '#e8eef8'), 'pink' => scene('#e879a6', '#5b2140'), 'desert' => scene('#f2c86b', '#a85d1e', '#fff8e1'),
    ];
    $lorem = 'Acompanhe pedidos, pagamentos e entregas num só lugar, com os números reais da operação.';
    $people = [
        [$x('anaPereira2'), '#1f5fe0', $x('endsToday')], [$x('brunoLima'), '#f7931e', $x('done2DaysAgo')], [$x('carlaDias'), '#15803d', $x('doneToday')],
        [$x('danielMoreira'), '#0b72aa', $x('pending4Days')], [$x('eduardaMartins'), '#b45309', $x('vacationUntilFriday')], [$x('fabioAndrade'), '#b42318', $x('doneTomorrow')],
        [$x('gabrielaRocha'), '#55627a', $x('ends24th')], [$x('henriqueAlves'), '#0e1726', $x('done24th')],
    ];
    $cardColors = ['primary', 'accent', 'warning', 'info', 'success', 'danger', 'neutral', 'neutral'];
    $vehicles = [
        [1, 'QBX-7H42', 'PR', 'Fiat Strada', 'Branca', 2022, 'Regular', 'Ana Pereira'],
        [2, 'NJU-4021', 'PR', 'Toyota Hilux', 'Prata', 2018, 'Licenciamento vencido', 'Bruno Lima'],
        [3, 'RTA-2B19', 'GO', 'VW Gol', 'Vermelha', 2020, 'Em manutenção', 'Carla Dias'],
        [4, 'QCD-9E07', 'PR', 'Honda CG 160', 'Preta', 2023, 'Regular', 'Daniel Moreira'],
        [5, 'OAK-3311', 'MS', 'Chevrolet Onix', 'Cinza', 2019, 'Regular', 'Eduarda Martins'],
        [6, 'QBZ-1F88', 'PR', 'Renault Duster', 'Azul', 2021, 'Licenciamento vencido', 'Fábio Andrade'],
    ];
    $statusLabel = ['Regular' => $x('upDate'), 'Licenciamento vencido' => $x('registrationExpired'), 'Em manutenção' => $x('underMaintenance')];
    $vehicleSev = ['Regular' => 'success', 'Licenciamento vencido' => 'danger', 'Em manutenção' => 'warning'];
    $json = fn (array $o) => json_encode($o, JSON_UNESCAPED_UNICODE);
    $height = fn (string $h) => new \Illuminate\Support\HtmlString(\Celke\Kole\Css::attr(['height' => $h]));
@endphp
<x-layouts.demo :title="t('pages.cards.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.cards.title')" icon="layers" breadcrumb />

        <div class="demo-cards-4">
            <x-kole::card>
                <x-slot:media><img src="{{ $img['mar'] }}" alt="" {{ $height('10rem') }}></x-slot:media>
                <div class="demo-card-title">{{ $x('cardTitle') }}</div>
                <p class="demo-cards-text">{{ tc($lorem) }}</p>
                <x-kole::button :label="$x('seeMore')" format="rectangle" />
                <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
            </x-kole::card>
            <div class="demo-stack">
                <x-kole::card :title="$s('featured')">
                    <div class="demo-card-title">{{ $x('specialTitleTreatment') }}</div>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-kole::button :label="$x('seeMore')" format="rectangle" />
                </x-kole::card>
                <x-kole::card>
                    <div class="demo-card-title wb-mb-0">{{ $x('cardTitle') }}</div>
                    <div class="demo-cards-muted wb-mb-2">{{ $x('cardSubtitle') }}</div>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-slot:footer>
                        <div class="demo-line">
                            <a class="demo-cards-link" href="/orders">{{ $x('buyNow') }}</a>
                            <a class="demo-cards-link" href="/ui/cards">{{ $x('reviews') }}</a>
                        </div>
                    </x-slot:footer>
                </x-kole::card>
            </div>
            <div class="demo-stack">
                <x-kole::card>
                    <x-slot:media><img src="{{ $img['pink'] }}" alt="" {{ $height('10rem') }}></x-slot:media>
                    <p class="demo-cards-text">{{ $x('shortSampleTextMake') }}</p>
                </x-kole::card>
                <div class="demo-section-title">{{ $x('bodyOnly') }}</div>
                <x-kole::card>
                    <p class="demo-cards-text">{{ $x('cardOnlyBodyNo') }}</p>
                </x-kole::card>
            </div>
            <x-kole::card no-body-padding>
                <x-slot:media><img src="{{ $img['afternoon'] }}" alt="" {{ $height('10rem') }}></x-slot:media>
                <div class="demo-cards-pad">
                    <div class="demo-card-title">{{ $x('cardTitle') }}</div>
                    <p class="demo-cards-text">{{ $x('sampleTextBeforeList') }}</p>
                </div>
                <ul class="demo-cards-list">
                    <li>{{ $x('item') }}</li>
                    <li>{{ $x('secondItem') }}</li>
                </ul>
                <x-slot:footer>
                    <div class="demo-line">
                        <a class="demo-cards-link" href="/ui/cards">{{ $x('cardLink') }}</a>
                        <a class="demo-cards-link demo-cards-link--accent" href="/ui/cards">{{ $x('anotherLink') }}</a>
                    </div>
                </x-slot:footer>
            </x-kole::card>
        </div>

        <div class="demo-cards-alignment">
            <section class="demo-section-cards">
                <h2 class="demo-section-title">{{ $s('textAlignment') }}</h2>
                <div class="demo-cards-3">
                    @foreach (['left' => 'start', 'center' => 'center', 'right' => 'end'] as $a => $jc)
                        @php [$name, $color] = $people[$loop->index]; @endphp
                        <x-kole::card :align="$a">
                            <div class="demo-cards-avatar wb-jc-{{ $jc }}">
                                <x-kole::avatar :name="$name" :photo="portrait($color, mb_substr($name, 0, 1))" format="square" size="2rem" />
                            </div>
                            <div class="demo-card-title">{{ [tc('De onde vem'), tc('Por que usar?'), tc('O que tem de especial?')][$loop->index] }}</div>
                            <p class="demo-cards-text">{{ tc($lorem) }}</p>
                            <x-kole::button :label="$x('open')" format="rectangle" />
                        </x-kole::card>
                    @endforeach
                </div>
            </section>
            <section class="demo-section-cards">
                <h2 class="demo-section-title">{{ $s('coloredBorder') }}</h2>
                <x-kole::card border="success" :title="$s('header')">
                    <div class="demo-card-title wb-success-fg">{{ $x('lookingResults') }}</div>
                    <p class="demo-cards-text wb-success-fg">{{ tc($lorem) }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('footer') }}</span></x-slot:footer>
                </x-kole::card>
            </section>
        </div>

        <div class="demo-columns">
            <div class="demo-stack">
                <section class="demo-section-cards">
                    <h2 class="demo-section-title">{{ $s('quote') }}</h2>
                    <x-kole::card align="center">
                        <blockquote class="demo-cards-quote">
                            <p>{{ $x('greatestGloryLivingLies') }}</p>
                            <footer>{{ $x('someoneFamous') }}<cite>{{ $x('sourceText') }}</cite></footer>
                        </blockquote>
                    </x-kole::card>
                </section>
                <section class="demo-section-cards">
                    <h2 class="demo-section-title">{{ $s('listGroup') }}</h2>
                    <div class="demo-cards-3">
                        <x-kole::card no-body-padding>
                            <ul class="demo-cards-list">
                                @foreach (['item', 'secondItem', 'thirdItem', 'fourthItem'] as $k)<li>{{ $x($k) }}</li>@endforeach
                            </ul>
                        </x-kole::card>
                        <x-kole::card :title="$s('featured')" no-body-padding>
                            <ul class="demo-cards-list">
                                @foreach (['item', 'secondItem', 'thirdItem'] as $k)<li>{{ $x($k) }}</li>@endforeach
                            </ul>
                        </x-kole::card>
                        <x-kole::card no-body-padding>
                            <ul class="demo-cards-list">
                                @foreach (['item', 'secondItem', 'thirdItem'] as $k)<li>{{ $x($k) }}</li>@endforeach
                            </ul>
                            <x-slot:footer><span class="demo-cards-muted">{{ $x('cardFooter') }}</span></x-slot:footer>
                        </x-kole::card>
                    </div>
                </section>
            </div>
            <section class="demo-section-cards">
                <h2 class="demo-section-title">{{ $s('productGrid') }}</h2>
                <div class="demo-cards-3">
                    @foreach ([[tc('Produto A'), 'night', 'primary'], [tc('Produto B'), 'desert', 'accent'], [tc('Produto C'), 'field', 'secondary']] as [$name, $pic, $color])
                        <x-kole::card>
                            <div class="demo-cards-thumb"><img src="{{ $img[$pic] }}" alt=""></div>
                            <div class="demo-card-title">{{ $name }}</div>
                            <p class="demo-cards-text">{{ $x('supportingTextBelowIntroduction') }}</p>
                            <x-kole::button :label="$x('buy')" :severity="$color" format="rectangle" :data-kl-toast="$json(['severity' => 'success', 'title' => $x('cart', ['name' => $name])])" />
                        </x-kole::card>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('headerFooter2') }}</h2>
            <div class="demo-cards-4">
                <x-kole::card>
                    <x-slot:title>
                        <span class="demo-cards-person">
                            <x-kole::avatar name="Ana Pereira" :photo="portrait('#1f5fe0', 'A')" size="2.25rem" />
                            <span>Ana Pereira<span class="demo-cards-muted">{{ tc('Gerente comercial') }}</span></span>
                        </span>
                    </x-slot:title>
                    <x-slot:tools>
                        <x-kole::button icon="ellipsis-vertical" severity="secondary" appearance="soft" size="small" format="rectangle" :tooltip="$x('more')" :aria-label="$x('moreOptions')" />
                    </x-slot:tools>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-slot:footer>
                        <div class="demo-line wb-jc-between">
                            <span class="demo-cards-muted">{{ $x('nov282026') }}</span>
                            <span class="wb-tag-success">{{ $x('salesManager') }}</span>
                        </div>
                    </x-slot:footer>
                </x-kole::card>
                <x-kole::card>
                    <div class="demo-cards-stars" aria-label="{{ $x('n45Stars') }}">
                        @foreach (range(1, 5) as $n)
                            <x-kole::icon name="star" :class="$n <= 4 ? 'is-on' : ''" />
                        @endforeach
                    </div>
                    <div class="demo-cards-muted">{{ $x('n1YearAgo') }}</div>
                    <div class="demo-card-title wb-mt-2">{{ $x('veryGood') }}</div>
                    <p class="demo-cards-text">{{ $x('fastDeliveryOrderArrived') }}</p>
                    <x-slot:footer>
                        <span class="demo-cards-person"><x-kole::avatar name="Bruno Lima" :photo="portrait('#f7931e', 'B')" size="1.75rem" />{{ $x('brunoLima') }}</span>
                    </x-slot:footer>
                </x-kole::card>
                <x-kole::card align="center">
                    <x-slot:actions>
                        <x-kole::button icon="heart" severity="danger" appearance="text" size="small" :tooltip="$x('addFavorites')" :aria-label="$x('addFavorites')" />
                    </x-slot:actions>
                    <div class="demo-cards-avatar wb-jc-center">
                        <x-kole::avatar name="Carla Dias" :photo="portrait('#15803d', 'C')" size="3.5rem" />
                    </div>
                    <div class="demo-card-title wb-mb-0">{{ $x('carlaDias') }}</div>
                    <div class="demo-cards-muted">{{ $x('salesperson') }}</div>
                    <div class="demo-line wb-jc-center wb-mt-3">
                        <x-kole::button icon="mail" severity="primary" format="rectangle" size="small" :tooltip="$x('email')" :aria-label="$x('email')" />
                        <x-kole::button icon="phone" severity="info" format="rectangle" size="small" :tooltip="$x('phone')" :aria-label="$x('phone')" />
                        <x-kole::button icon="message-square" severity="accent" format="rectangle" size="small" :tooltip="$x('message')" :aria-label="$x('message')" />
                    </div>
                </x-kole::card>
                <x-kole::card border="primary">
                    <span class="demo-cards-icon-large"><x-kole::icon name="calculator" /></span>
                    <div class="demo-card-title wb-fs-title">{{ $x('calculations') }}</div>
                    <p class="demo-cards-text">{{ $x('totalsDiscountsShippingCalculated') }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('updatedToday') }}</span></x-slot:footer>
                </x-kole::card>
            </div>
        </section>

        <div class="demo-cards-5">
            @foreach ([[tc('Montanhas'), 'pink', tc('Novo'), 'primary'], [tc('Morros'), 'afternoon', tc('Promoção'), 'accent'], [tc('Natureza'), 'field', tc('Oferta'), 'neutral']] as [$name, $pic, $badge, $color])
                <x-kole::card>
                    <div class="demo-cards-thumb"><img src="{{ $img[$pic] }}" alt=""></div>
                    <div class="demo-line wb-cards-badge-line">
                        <span class="demo-card-title wb-m-0">{{ $name }}</span>
                        <x-kole::badge :color="$color" :appearance="$color === 'neutral' ? 'soft' : 'solid'" format="pill" :label="$badge" />
                    </div>
                    <p class="demo-cards-text">{{ $x('supportingTextIntroduction') }}</p>
                </x-kole::card>
            @endforeach
            <x-kole::card :title="$s('featured')" align="center">
                <div class="demo-card-title">{{ $x('breakingNews') }}</div>
                <p class="demo-cards-text">{{ $x('supportingTextIntroductionContent') }}</p>
                <div class="demo-line wb-jc-center">
                    <x-kole::button :label="$x('seeMore')" format="rectangle" />
                    <x-kole::button :label="$x('close')" severity="accent" appearance="outline" format="rectangle" />
                </div>
                <x-slot:footer><span class="demo-cards-muted">11:32</span></x-slot:footer>
            </x-kole::card>
            <x-kole::card no-body-padding>
                <div class="demo-cards-profile">
                    <x-kole::avatar name="Daniel Moreira" :photo="portrait('#0b72aa', 'D')" size="3rem" />
                    <dl class="demo-cards-numbers">
                        <div><dt>{{ $x('orders') }}</dt><dd>25</dd></div>
                        <div><dt>{{ $x('customers') }}</dt><dd>1.253</dd></div>
                        <div><dt>{{ $x('targets') }}</dt><dd>367</dd></div>
                    </dl>
                </div>
                <div class="demo-cards-pad">
                    <div class="demo-card-title wb-mb-0">{{ $x('danielMoreira') }}</div>
                    <div class="demo-cards-muted">{{ $x('salesAnalyst') }}</div>
                    <div class="demo-card-title wb-cards-about">{{ $x('about') }}</div>
                    <p class="demo-cards-text">{{ $x('hasServedCustomersSouth') }}</p>
                </div>
            </x-kole::card>
        </div>

        <div class="demo-cards-3">
            <x-kole::card :title="$s('cardCollapse')" collapsible>
                <div class="demo-card-title">{{ $x('collapsibleCard') }}</div>
                <p class="demo-cards-text">{{ tc($lorem) }}</p>
                <x-slot:footer><x-kole::button :label="$x('seeMore')" format="rectangle" /></x-slot:footer>
            </x-kole::card>
            <x-kole::card :title="$s('cardClose')" dismissible :data-wb-close-toast="$x('cardClosed')">
                <div class="demo-card-title">{{ $x('closableCard') }}</div>
                <p class="demo-cards-text">{{ tc($lorem) }}</p>
                <x-slot:footer><x-kole::button :label="$x('seeMore')" format="rectangle" /></x-slot:footer>
            </x-kole::card>
            <x-kole::card :title="$s('cardFullScreen')" full-screen>
                <div class="demo-card-title">{{ $x('fullScreenCard') }}</div>
                <p class="demo-cards-text">{{ $x('pressEscGoBack', ['LOREM' => tc($lorem)]) }}</p>
                <x-slot:footer><x-kole::button :label="$x('seeMore')" format="rectangle" /></x-slot:footer>
            </x-kole::card>
        </div>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('imagePosition') }}</h2>
            <div class="demo-cards-3">
                <x-kole::card>
                    <x-slot:media><img src="{{ $img['desert'] }}" alt="" {{ $height('12rem') }}></x-slot:media>
                    <div class="demo-card-title">{{ $x('imageTop') }}</div>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
                <x-kole::card media-position="base">
                    <x-slot:media><img src="{{ $img['field'] }}" alt="" {{ $height('12rem') }}></x-slot:media>
                    <div class="demo-card-title">{{ $x('imageBottom') }}</div>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span>
                </x-kole::card>
                <x-kole::card :title="$s('header2')" media-position="base">
                    <x-slot:media><img src="{{ $img['mar'] }}" alt="" {{ $height('12rem') }}></x-slot:media>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
            </div>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('textOverImage') }}</h2>
            <div class="demo-cards-3">
                <x-kole::card media-position="background" :title="$s('overlaidImagesLookGreat')">
                    <x-slot:media><img src="{{ $img['mar'] }}" alt=""></x-slot:media>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <span class="demo-cards-muted-light">{{ $x('updated3MinutesAgo') }}</span>
                </x-kole::card>
                <x-kole::card media-position="background">
                    <x-slot:media><img src="{{ $img['field'] }}" alt=""></x-slot:media>
                    <div class="demo-card-title">{{ $x('overlaidImagesLookGreat') }}</div>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-slot:footer><span class="demo-cards-muted-light">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
                <x-kole::card media-position="background" :title="$s('headerFooter')">
                    <x-slot:media><img src="{{ $img['night'] }}" alt=""></x-slot:media>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    <x-slot:footer><span class="demo-cards-muted-light">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
            </div>
        </section>

        <div class="demo-columns">
            <section class="demo-section-cards">
                <h2 class="demo-section-title">{{ $s('widths') }}</h2>
                <div class="demo-line wb-ai-stretch">
                    <x-kole::card :title="$s('n75Width')" :data-kl-vars="\Celke\Kole\Css::vars(['width' => '38%'])">
                        <p class="demo-cards-text">{{ $x('widthSetAppsStyle') }}</p>
                        <x-slot:footer><x-kole::button :label="$x('button')" block format="rectangle" /></x-slot:footer>
                    </x-kole::card>
                    <x-kole::card :title="$s('n50Width')" :data-kl-vars="\Celke\Kole\Css::vars(['width' => '26%'])">
                        <p class="demo-cards-text">{{ $x('narrower') }}</p>
                        <x-slot:footer><x-kole::button :label="$x('button')" format="rectangle" /></x-slot:footer>
                    </x-kole::card>
                </div>
            </section>
            <section class="demo-section-cards">
                <h2 class="demo-section-title">{{ $s('navigation') }}</h2>
                <div class="demo-cards-2">
                    @foreach (['secondary', 'primary'] as $color)
                        <x-kole::card align="center">
                            <x-slot:title>
                                <x-kole::toggle-group :label="tc('Abas do card')" :severity="$color" appearance="text" size="small" format="rectangle" value="ativo"
                                                      :options="[['value' => 'ativo', 'label' => tc('Ativo')], ['value' => 'link', 'label' => tc('Link')], ['value' => 'off', 'label' => tc('Desativado'), 'disabled' => true]]" />
                            </x-slot:title>
                            <div class="demo-card-title">{{ $x('specialTitleTreatment') }}</div>
                            <p class="demo-cards-text">{{ $x('supportingTextIntroduction') }}</p>
                            <x-kole::button :label="$x('open')" format="rectangle" />
                        </x-kole::card>
                    @endforeach
                </div>
            </section>
        </div>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('horizontalCards2') }}</h2>
            <div class="demo-cards-3">
                <x-kole::card media-position="left" :title="$s('horizontalCards')">
                    <x-slot:media><img src="{{ $img['afternoon'] }}" alt=""></x-slot:media>
                    <div class="demo-card-title">{{ $x('horizontalCardsGreat') }}</div>
                    <p class="demo-cards-text">{{ $x('widerCardSupportingText') }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
                <x-kole::card media-position="right" :title="$s('horizontalCards')">
                    <x-slot:media><img src="{{ $img['mar'] }}" alt=""></x-slot:media>
                    <div class="demo-card-title">{{ $x('horizontalCardsGreat') }}</div>
                    <p class="demo-cards-text">{{ $x('widerCardSlightlyLonger') }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
                <x-kole::card media-position="right">
                    <x-slot:media><img src="{{ $img['desert'] }}" alt=""></x-slot:media>
                    <div class="demo-card-title wb-mb-0">{{ $x('horizontalCards') }}</div>
                    <div class="demo-cards-muted wb-mb-2">{{ $x('great') }}</div>
                    <p class="demo-cards-text">{{ $x('widerCardSupportingText') }}</p>
                    <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                </x-kole::card>
            </div>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('cardGroupFooter') }}</h2>
            <x-kole::card-group>
                @foreach ([[tc('Comida boa é uma bênção!'), 'pink'], [tc('O escritório é o melhor lugar para aprender?'), 'desert'], [tc('Escrever é uma arte.'), 'night']] as [$title, $pic])
                    <x-kole::card>
                        <x-slot:media><img src="{{ $img[$pic] }}" alt="" {{ $height('11rem') }}></x-slot:media>
                        <div class="demo-card-title">{{ $title }}</div>
                        <p class="demo-cards-text">{{ tc($lorem) }}</p>
                        <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                    </x-kole::card>
                @endforeach
            </x-kole::card-group>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('coloredBackground') }}</h2>
            <div class="demo-cards-4">
                @foreach ($people as $i => [$name, $avatarColor, $status])
                    <x-kole::card :color="$cardColors[$i]" :class="$i === 6 ? 'wb-card-plain' : ''">
                        <div class="demo-cards-person">
                            <x-kole::avatar :name="$name" :photo="portrait($avatarColor, mb_substr($name, 0, 1))" size="2.25rem" />
                            <span class="wb-flex-1"><strong>{{ $name }}</strong><span class="demo-cards-muted-inherit">{{ $status }}</span></span>
                            <x-kole::icon name="ellipsis-vertical" />
                        </div>
                    </x-kole::card>
                @endforeach
            </div>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('coloredBorder') }}</h2>
            <div class="demo-cards-4">
                @foreach ([
                    [tc('Página inicial'), ['React', 'Vite', 'TypeScript'], 'primary'], [tc('Página de vendas'), ['Laravel', 'MySQL'], 'accent'],
                    [tc('Atualizar projeto'), ['HTML', 'CSS', 'React'], 'warning'], [tc('Discussão de projeto'), ['React', 'TypeScript'], 'info'],
                    [tc('Testes recentes'), ['UI', 'Vitest'], 'danger'], [tc('Página institucional'), ['HTML', 'PHP'], 'success'],
                    [tc('Novos colaboradores'), ['RH', tc('Treinamento')], 'neutral'], [tc('Colaboradores desligados'), ['RH'], 'neutral'],
                ] as $i => [$title, $tags, $color])
                    <x-kole::card :border="$i === 6 ? null : $color">
                        <div class="demo-line wb-jc-between wb-ai-start">
                            <span class="demo-card-title">{{ $title }}</span>
                            <span class="{{ $i === 6 ? 'wb-t3' : 'wb-tone-fg' }}" data-color="{{ $color }}"><x-kole::icon name="circle-plus" /></span>
                        </div>
                        <div class="demo-line wb-gap-1">
                            @foreach ($tags as $j => $tag)
                                <x-kole::badge :color="['primary', 'accent', 'info'][$j % 3]" appearance="soft" format="pill" :label="$tag" />
                            @endforeach
                        </div>
                        <div class="demo-cards-avatars">
                            @foreach (array_slice($people, $i % 3, 3) as [$n, $c])
                                <x-kole::avatar :name="$n" :photo="portrait($c, mb_substr($n, 0, 1))" size="1.75rem" />
                            @endforeach
                        </div>
                    </x-kole::card>
                @endforeach
            </div>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('cardGrid') }}</h2>
            <div class="demo-cards-4">
                @foreach ([[tc('Morfologia de uma fruta típica.'), 'afternoon'], [tc('Pesquisa melhora a agilidade!'), 'desert'], [tc('Áreas tropicais são adequadas'), 'field'], [tc('São frutas da estação?'), 'pink']] as [$title, $pic])
                    <x-kole::card>
                        <x-slot:media><img src="{{ $img[$pic] }}" alt="" {{ $height('9rem') }}></x-slot:media>
                        <div class="demo-card-title">{{ $title }}</div>
                        <p class="demo-cards-text">{{ tc($lorem) }}</p>
                    </x-kole::card>
                @endforeach
            </div>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('cardLink') }}</h2>
            <div class="demo-cards-link-grid">
                <x-kole::card clickable :data-wb-click-toast="$x('openForestsGreat')">
                    <x-slot:media><img src="{{ $img['pink'] }}" alt="" {{ $height('10rem') }}></x-slot:media>
                    <div class="demo-card-title wb-m-0">{{ $x('forestsGreat') }}</div>
                </x-kole::card>
                <div class="demo-stack">
                    <x-kole::card color="primary" align="center" clickable :data-wb-click-toast="$x('openQuote')">
                        <blockquote class="demo-cards-quote wb-inherit">
                            <p>{{ $x('bestMostBeautifulThings') }}</p>
                            <footer class="wb-inherit-85">{{ $x('helenKeller') }}</footer>
                        </blockquote>
                    </x-kole::card>
                    <div class="demo-cards-2">
                        <div class="demo-stack">
                            <x-kole::card clickable :data-wb-click-toast="$x('openAnaPereira')">
                                <div class="demo-cards-person">
                                    <x-kole::avatar name="Ana Pereira" :photo="portrait('#1f5fe0', 'A')" format="square" size="2.25rem" />
                                    <span>{{ rich('pages.cards.texts.anaPereira') }}<span class="demo-cards-muted">{{ $x('salesManager') }}</span></span>
                                </div>
                            </x-kole::card>
                            <x-kole::card border="info" clickable :data-wb-click-toast="$x('openBrunoLima')">
                                <div class="demo-cards-person">
                                    <x-kole::avatar name="Bruno Lima" :photo="portrait('#f7931e', 'B')" format="square" size="3rem" />
                                    <span><strong class="wb-info-fg">{{ $x('brunoLima') }}</strong><span class="demo-cards-muted">{{ $x('salesDepartment') }}</span></span>
                                </div>
                            </x-kole::card>
                        </div>
                        <x-kole::card media-position="right" clickable :data-wb-click-toast="$x('openFoxPretty')">
                            <x-slot:media><img src="{{ $img['afternoon'] }}" alt=""></x-slot:media>
                            <div class="demo-card-title">{{ $x('foxPretty') }}</div>
                            <p class="demo-cards-text">{{ $x('wildAnimalKnownHunting') }}</p>
                            <x-slot:footer><span class="demo-cards-muted">{{ $x('updated3MinutesAgo') }}</span></x-slot:footer>
                        </x-kole::card>
                    </div>
                </div>
                <x-kole::card clickable :data-wb-click-toast="$x('openTropicalAreas')">
                    <x-slot:media><img src="{{ $img['mar'] }}" alt="" {{ $height('8rem') }}></x-slot:media>
                    <div class="demo-card-title">{{ $x('tropicalAreasSuitable') }}</div>
                    <p class="demo-cards-text">{{ tc($lorem) }}</p>
                </x-kole::card>
            </div>
        </section>

        <section class="demo-section-cards">
            <h2 class="demo-section-title">{{ $s('recordCard') }}</h2>
            <div class="demo-cards-4">
                <x-kole::card clickable :data-wb-click-toast="$x('cardClicked')">
                    <x-slot:actions>
                        <x-kole::row-action icon="pencil" :label="$x('edit')" severity="accent" />
                        <x-kole::row-action icon="trash-2" :label="$x('delete')" severity="danger" />
                    </x-slot:actions>
                    <div class="demo-card-title">{{ $x('farmaciaVidaPlena') }}</div>
                    <x-kole::details :label="$x('order')" value="PED-2026-0054" layout="row" />
                    <x-kole::details :label="$x('total')" value="R$ 1.239,90" layout="row" />
                    <x-slot:footer><x-kole::status :label="$x('paid')" severity="info" /></x-slot:footer>
                </x-kole::card>
            </div>
        </section>

        <section class="demo-section-cards" data-wb-states>
            <h2 class="demo-section-title">{{ $s('listCards') }}</h2>
            <p class="demo-block-desc">{{ $x('deliveryFleetHoverFocus') }}</p>
            <x-kole::choice-group name="wb-list-state" :label="$x('state')" value="normal" :options="[
                ['value' => 'normal', 'label' => $x('normal')], ['value' => 'carregando', 'label' => $x('loading')], ['value' => 'atualizando', 'label' => $x('refreshing')],
                ['value' => 'erro', 'label' => $x('error')], ['value' => 'vazio', 'label' => $x('empty')],
            ]" />
            @foreach (['normal', 'carregando', 'atualizando', 'erro', 'vazio'] as $state)
                <div data-wb-state="{{ $state }}" @if ($state !== 'normal') hidden @endif>
                    <x-kole::card-list :label="$x('deliveryFleet')" :loading="$state === 'carregando'" :refreshing="$state === 'atualizando'" :error="$state === 'erro'"
                                       :empty="$state === 'vazio'" reloadable card-height="7.5rem" min-width="15rem" :empty-title="$x('noVehiclesFleet')">
                        @foreach ($vehicles as [$id, $plate, $uf, $template, $color, $year, $status, $owner])
                            <x-kole::card>
                                <x-slot:actions>
                                    <x-kole::row-action icon="eye" :label="$x('view')" severity="primary" :data-kl-toast="$json(['severity' => 'info', 'title' => $plate])" />
                                    <x-kole::row-action icon="pencil" :label="$x('edit')" severity="accent" :data-kl-toast="$json(['severity' => 'info', 'title' => $x('edit'), 'detail' => $plate])" />
                                </x-slot:actions>
                                <div class="demo-stack-p">
                                    <x-kole::license-plate :number="$plate" :uf="$uf" />
                                    <div class="demo-card-title wb-mb-0">{{ $template }} · {{ $year }}</div>
                                </div>
                                <x-slot:footer><x-kole::status :label="$statusLabel[$status]" :severity="$vehicleSev[$status]" /></x-slot:footer>
                                <x-slot:details>
                                    <x-kole::details :label="$x('owner')" :value="$owner" layout="row" />
                                    <x-kole::details :label="$x('color')" :value="tc($color)" layout="row" />
                                    <x-kole::details :label="$x('year')" :value="$year" layout="row" />
                                </x-slot:details>
                            </x-kole::card>
                        @endforeach
                    </x-kole::card-list>
                </div>
            @endforeach
        </section>
    </div>
</x-layouts.demo>
