{{-- kole-react demo/pages/advanced/DraggableCards.tsx --}}
@php
    $d = fn (string $k) => t('pages.draggableCards.texts.'.$k);
    $s = fn (string $k) => t('pages.draggableCards.sections.'.$k);
    $text = $d('thereManyVariationsPassages');
    $columns = [
        'esq' => [$d('leftColumn'), ['tela-cheia' => $d('cardFullScreen'), 'citacao' => $d('quoteCard'), 'imagem-1' => $d('cardBackgroundImage'), 'perfil-1' => $d('profileCardAtharvaSimao')]],
        'dir' => [$d('rightColumn'), ['perfil-2' => $d('profileCardAliciaKeller'), 'imagem-2' => $d('cardBackgroundImage2'), 'licenca' => $d('leaveCard'), 'recolher' => $d('collapsibleCard2'), 'fechar' => $d('closableCard2')]],
    ];
@endphp
<x-layouts.demo :title="t('pages.draggableCards.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.draggableCards.title')" icon="grip-vertical" breadcrumb />
        <p class="demo-block-desc demo-drag-help">{{ $d('dragHandle') }}<span aria-hidden="true">⋮⋮</span>{{ $d('reorderChangeColumnKeyboard') }}</p>

        <div data-wb-board-reset-area>
            <x-kole::drag-board>
                @foreach ($columns as $col => [$title, $items])
                    <x-kole::drag-column :id="$col" :title="$title">
                        @foreach ($items as $id => $name)
                            <x-kole::drag-item :id="$id" :name="$name">
                                @switch($id)
                                    @case('tela-cheia')
                                        <x-kole::card :title="$s('cardFullScreen')" full-screen>
                                            <x-slot:tools><x-kole::drag-handle /></x-slot:tools>
                                            {{ rich('pages.draggableCards.texts.fullScreenCard') }}<p class="demo-drag-text">{{ $text }}</p>
                                            <x-slot:footer><x-kole::button :label="$d('readMore')" size="small" format="rectangle" /></x-slot:footer>
                                        </x-kole::card>
                                        @break
                                    @case('citacao')
                                        <x-kole::card color="primary" align="center">
                                            <x-slot:actions><x-kole::drag-handle /></x-slot:actions>
                                            <p class="demo-drag-quote">{{ $d('bestMostBeautifulThings') }}</p>{{ rich('pages.draggableCards.texts.helenKeller') }}
                                        </x-kole::card>
                                        @break
                                    @case('imagem-1')
                                    @case('imagem-2')
                                        <x-kole::card media-position="background" :title="$s('imagesOverlayLookGreat')">
                                            <x-slot:media><img src="{{ $id === 'imagem-1' ? scene('#4fb3e8', '#15803d') : scene('#f7931e', '#7a2e0e', '#fff3c4') }}" alt=""></x-slot:media>
                                            <x-slot:actions><x-kole::drag-handle /></x-slot:actions>
                                            <p class="demo-drag-text">{{ $text }}</p>{{ rich('pages.draggableCards.texts.updated2MinAgo') }}
                                        </x-kole::card>
                                        @break
                                    @case('perfil-1')
                                        <x-kole::card>
                                            <x-slot:actions><x-kole::drag-handle /></x-slot:actions>
                                            <div class="demo-drag-profile">
                                                <x-kole::avatar name="Atharva Simão" :photo="portrait('#7c3aed', 'A')" size="3rem" />
                                                <div>{{ rich('pages.draggableCards.texts.atharvaSimao') }}<span>{{ $d('correspondingProfessor') }}</span></div>
                                            </div>
                                        </x-kole::card>
                                        @break
                                    @case('perfil-2')
                                        <x-kole::card border="info">
                                            <x-slot:actions><x-kole::drag-handle /></x-slot:actions>
                                            <div class="demo-drag-profile">
                                                <x-kole::avatar name="Alícia Keller" :photo="portrait('#0b72aa', 'A')" size="3rem" />
                                                <div>{{ rich('pages.draggableCards.texts.aliciaKeller') }}<span>{{ $d('salesDepartment') }}</span>
                                                    <span class="demo-drag-badges">
                                                        <x-kole::badge color="info" appearance="soft" :label="$d('n24YearsOld')" />
                                                        <x-kole::badge color="accent" appearance="soft" :label="$d('sales')" />
                                                    </span>
                                                </div>
                                            </div>
                                        </x-kole::card>
                                        @break
                                    @case('licenca')
                                        <x-kole::card color="success">
                                            <x-slot:actions><x-kole::drag-handle /></x-slot:actions>
                                            <div class="demo-drag-profile">
                                                <x-kole::avatar name="Samanta Dias" :photo="portrait('#15803d', 'S')" size="3rem" />
                                                <div>{{ rich('pages.draggableCards.texts.samantaDias') }}<span>{{ $d('leave1Month') }}</span></div>
                                            </div>
                                        </x-kole::card>
                                        @break
                                    @case('recolher')
                                        <x-kole::card :title="$s('collapsibleCard')" collapsible>
                                            <x-slot:tools><x-kole::drag-handle /></x-slot:tools>
                                            {{ rich('pages.draggableCards.texts.collapsibleCard') }}<p class="demo-drag-text">{{ $text }}</p>
                                        </x-kole::card>
                                        @break
                                    @default
                                        <x-kole::card :title="$s('closableCard')" dismissible>
                                            <x-slot:tools><x-kole::drag-handle /></x-slot:tools>
                                            {{ rich('pages.draggableCards.texts.closableCard') }}<p class="demo-drag-text">{{ $text }}</p>
                                        </x-kole::card>
                                @endswitch
                            </x-kole::drag-item>
                        @endforeach
                    </x-kole::drag-column>
                @endforeach
            </x-kole::drag-board>
        </div>
        <div>
            <x-kole::button :label="$d('backInitialOrder')" icon="rotate-cw" appearance="text" format="rectangle" data-wb-board-reset />
        </div>
    </div>
</x-layouts.demo>
