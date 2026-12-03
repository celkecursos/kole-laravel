{{-- kole-react demo/pages/ui/Lists.tsx — clickable items are links: the server marks the active one --}}
@php
    $people = [[t('pages.lists.texts.aliciaSerra'), 'alicia'], [t('pages.lists.texts.samantaMelo'), 'samanta'], [t('pages.lists.texts.julianaPena'), 'juliana'], [t('pages.lists.texts.adaoSilva'), 'adao'], [t('pages.lists.texts.faridAmaral'), 'farid']];
    $colors = [[null, t('pages.lists.texts.default')], ['primary', t('pages.lists.texts.primary')], ['secondary', t('pages.lists.texts.secondary')], ['success', t('pages.lists.texts.success')], ['danger', t('pages.lists.texts.danger')], ['warning', t('pages.lists.texts.warning')], ['info', 'informativa'], ['accent', t('pages.lists.texts.accent')], ['dark', 'escura']];
    $phrases = [t('pages.lists.texts.orderPickedReadyShip'), t('pages.lists.texts.thereManyDeliveryOptions'), t('pages.lists.texts.allLabelGeneratorsActive'), t('pages.lists.texts.allReportsHaveBeen'), t('pages.lists.texts.monthEndClosingDone')];
    $tasks = [t('pages.lists.texts.checkTodaysStock'), t('pages.lists.texts.replyMorningsCustomers'), t('pages.lists.texts.setYourOwnSales'), t('pages.lists.texts.reviewOverdueOrders'), t('pages.lists.texts.issuePendingInvoices'), t('pages.lists.texts.sendWeeklyReport')];
    $city = request('city', 'sp');
    $item = (int) request('item', 0);
@endphp
<x-layouts.demo :title="t('pages.lists.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.lists.title')" icon="list" breadcrumb />
        <div class="demo-columns-3">
            <x-block :title="t('pages.lists.sections.basicList')">
                <x-kole::list :label="t('pages.lists.texts.team')">
                    @foreach ($people as [$name, $photo])
                        <x-kole::list-item>{{ $name }}<x-slot:start><x-kole::avatar :name="$name" :photo="'/workbench-assets/img/portrait-'.$photo.'.svg'" size="1.75rem" /></x-slot:start></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.activeItem')">
                <x-kole::list :label="t('pages.lists.texts.sections')">
                    @foreach ([['house', 'Início'], ['bell', 'Notificações'], ['send', 'Mensagens enviadas'], ['user-plus', 'Novas solicitações'], ['trash-2', 'Mensagens excluídas']] as $i => [$icon, $label])
                        <x-kole::list-item :active="$i === 0">{{ $label }}<x-slot:start><span class="demo-list-box"><x-kole::icon :name="$icon" /></span></x-slot:start></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.disabledItem')">
                <x-kole::list>
                    <x-kole::list-item disabled>{{ t('pages.lists.texts.itemDisabledPurpose') }}</x-kole::list-item>
                    @foreach ($phrases as $f)<x-kole::list-item>{{ $f }}</x-kole::list-item>@endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.noBorder')" :description="t('pages.lists.texts.flushContainerUseInside')">
                <x-kole::list variant="no-border" :label="t('pages.lists.texts.contacts')">
                    @foreach ([['mail', 'Ana Trindade', '(11) 91023-8453'], ['phone', 'Alexandre Russo', '(21) 97546-1234'], ['message-square', 'Karen Souza', '(31) 99944-5663'], ['users', 'Melissa Brito', '(41) 91023-3432'], ['camera', 'Camila Rios', '(51) 96342-1100']] as [$icon, $name, $tel])
                        <x-kole::list-item :icon="$icon"><strong>{{ $name }}</strong><x-slot:end>{{ $tel }}</x-slot:end></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.links')" :description="t('pages.lists.texts.eachItemLinkActive')">
                <x-kole::list :label="t('pages.lists.texts.cities')">
                    @foreach ([['sp', 'São Paulo'], ['rj', 'Rio de Janeiro'], ['bh', 'Belo Horizonte'], ['ctba', 'Curitiba'], ['poa', 'Porto Alegre']] as [$id, $name])
                        <x-kole::list-item :href="'?city='.$id" :active="$city === $id" :disabled="$id === 'poa'">{{ $name }}<x-slot:start><x-kole::avatar :initials="mb_substr($name, 0, 1)" size="1.75rem" /></x-slot:start></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.buttons')" :description="t('pages.lists.texts.clickableItemsDontNavigate')">
                <x-kole::list>
                    @foreach ($phrases as $i => $f)
                        <x-kole::list-item :href="'?item='.$i" :active="$item === $i" :disabled="$i === count($phrases) - 1">{{ $f }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
        </div>
        <div class="demo-columns">
            <x-block :title="t('pages.lists.sections.colors')">
                <x-kole::list>@foreach ($colors as [$c, $name])<x-kole::list-item :color="$c">{{ t('pages.lists.texts.simpleItemColor', ['name' => $name]) }}</x-kole::list-item>@endforeach</x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.colorsHover')" :description="t('pages.lists.texts.linksButtonsHoverStrengthens')">
                <x-kole::list>@foreach ($colors as [$c, $name])<x-kole::list-item :color="$c" href="#">{{ t('pages.lists.texts.clickableItemColor', ['name' => $name]) }}</x-kole::list-item>@endforeach</x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.solidColors')">
                <x-kole::list>@foreach ($colors as [$c, $name])<x-kole::list-item :color="$c" solid>{{ t('pages.lists.texts.solidItemColor', ['name' => $name]) }}</x-kole::list-item>@endforeach</x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.customContent')" :description="t('pages.lists.texts.titleTextInformationRight')">
                <x-kole::list>
                    @foreach ([
                        ['Como os editores de página usam texto de exemplo?', 'há 3 dias', 'Existem muitas variações de passagens disponíveis, mas a maioria sofreu alterações.'],
                        ['Quem foi o professor que achou a origem?', 'há 4 h', 'Ao contrário da crença popular, o texto de exemplo não é aleatório.'],
                        ['Ele usa um dicionário com mais de 200 palavras?', 'há 15 h', 'O texto de exemplo é o padrão da indústria desde o século XVI.'],
                        ['Por que usamos texto de exemplo?', 'há 2 dias', 'Um leitor se distrai com o conteúdo legível ao olhar o layout.'],
                    ] as $i => [$title, $time, $text])
                        <x-kole::list-item :title="$title" :active="$i === 0" href="#">{{ $text }}<x-slot:end>{{ $time }}</x-slot:end></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
        </div>
        <div class="demo-columns-3">
            <x-block :title="t('pages.lists.sections.subheadings')" :description="t('pages.lists.texts.numberedTitleDescriptionBadge')">
                <x-kole::list numbered>
                    @foreach ([['O que aconteceu?', 'Especialistas sugerem que pode existir.', '32 visitas', 'primary'], ['Foi incrível!', 'A ideia envolvia pegar o vermelho.', '52 visitas', 'info'], ['Notícia é uma grande arma.', 'Notícias influenciam de muitas formas.', '1.204 visitas', 'success'], ['Uma pessoa feliz', 'Bem-estar começa com bons hábitos.', '24 visitas', 'danger']] as [$title, $desc, $visits, $color])
                        <x-kole::list-item :title="$title">{{ $desc }}<x-slot:end><x-kole::badge :color="$color" appearance="soft" :label="$visits" /></x-slot:end></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.numberedList')">
                <x-kole::list numbered>
                    @foreach ([...$phrases, 'Escrito em 45 a.C., um tratado sobre a teoria.'] as $f)<x-kole::list-item>{{ $f }}</x-kole::list-item>@endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.checkboxes')">
                <x-kole::list :label="t('pages.lists.texts.tasks')">
                    @foreach ($tasks as $i => $task)
                        <x-kole::list-item checkbox="box" name="tasks[]" :value="$i" :checked="in_array($i, [0, 2, 4], true)" :disabled="$i === count($tasks) - 1">{{ $task }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.radios')">
                <x-kole::list :label="t('pages.lists.texts.plan')">
                    @foreach ($tasks as $i => $task)
                        <x-kole::list-item checkbox="radio" name="plan" :value="$i" :checked="$i === 2" :disabled="$i === count($tasks) - 1">{{ $task }}</x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.badges')">
                <x-kole::list>
                    @foreach ([['primary', 'solid', 'default', 'available', 'grocery'], ['accent', 'solid', 'default', 'buy', 'furniture'], ['danger', 'solid', 'pill', null, 'beauty'], ['success', 'soft', 'default', 'new', 'books'], ['info', 'outline', 'default', 'trending', 'sports'], ['warning', 'solid', 'pill', null, 'toys']] as $i => [$color, $app, $format, $label, $item])
                        <x-kole::list-item>{{ t('pages.lists.texts.'.$item) }}<x-slot:end><x-kole::badge :color="$color" :appearance="$app" :format="$format" :label="$label ? t('pages.lists.texts.'.$label) : ($i === 2 ? '32' : '5')" /></x-slot:end></x-kole::list-item>
                    @endforeach
                </x-kole::list>
            </x-block>
            <x-block :title="t('pages.lists.sections.horizontal')" :description="t('pages.lists.texts.alwaysOnlyCertainScreen')">
                <div class="demo-stack-p">
                    <x-kole::list horizontal>
                        <x-kole::list-item>{{ t('pages.lists.texts.item2') }}</x-kole::list-item>
                        <x-kole::list-item>{{ t('pages.lists.texts.second') }}</x-kole::list-item>
                        <x-kole::list-item>{{ t('pages.lists.texts.third') }}</x-kole::list-item>
                    </x-kole::list>
                    @foreach (['sm', 'md', 'lg', 'xl'] as $bp)
                        <x-kole::list :horizontal="$bp">
                            <x-kole::list-item>{{ t('pages.lists.texts.item2') }}</x-kole::list-item>
                            <x-kole::list-item>{{ t('pages.lists.texts.second') }}</x-kole::list-item>
                            <x-kole::list-item>{{ $bp }}</x-kole::list-item>
                        </x-kole::list>
                    @endforeach
                </div>
            </x-block>
        </div>
    </div>
</x-layouts.demo>
