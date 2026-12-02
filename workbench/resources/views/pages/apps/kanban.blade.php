{{-- kole-react demo/pages/apps/Kanban.tsx (BoardList): the boards, kept in the session (Workbench\App\Docs\DemoKanban) --}}
@php
    use Workbench\App\Docs\DemoKanban;

    $k = fn (string $key, array $v = []) => t('pages.kanban.texts.'.$key, $v);
    $boards = DemoKanban::boards();
    $favorites = array_values(array_filter($boards, fn ($b) => $b['favorite']));
    $colors = ['primary' => $k('blue'), 'chart-3' => $k('green'), 'chart-2' => $k('orange'), 'chart-4' => $k('purple'), 'chart-5' => $k('pink')];
@endphp
<x-layouts.demo :title="t('pages.kanban.title')">
    <div class="demo-stack" data-wb-board-search>
        <x-kole::page-header :title="t('pages.kanban.title')" icon="square-kanban" breadcrumb>
            {{ $k('organizeProjectsTasksColumns') }}
            <x-slot:actions><x-kole::button :label="$k('createBoard')" icon="plus" data-kl-open="wb-new-board" /></x-slot:actions>
        </x-kole::page-header>
        <div class="demo-apps-bar">
            <x-kole::text-field icon="search" :placeholder="$k('searchBoards')" :aria-label="$k('searchBoards')" data-wb-board-q />
        </div>
        @foreach ([['favorites', $favorites, $k('favorites'), $k('favoriteBoards')], ['all', $boards, $k('allBoards'), $k('allBoards')]] as [$key, $list, $heading, $label])
            @continue($key === 'favorites' && ! $list)
            <section class="demo-apps-section" aria-labelledby="quadros-{{ $key }}" data-wb-board-section="{{ $key }}">
                <h2 id="quadros-{{ $key }}" class="demo-apps-section-title">{{ $heading }}</h2>
                <x-kole::card-list :label="$label" min-width="17rem" :empty="! $list" :empty-title="$k('noBoardsYet')" :empty-description="$k('createFirstBoardOrganize')" empty-icon="square-kanban">
                    @foreach ($list as $b)
                        @php $total = DemoKanban::count($b); $done = DemoKanban::done($b); @endphp
                        <x-kole::card :class="'demo-board kl-kanban-color--'.$b['color']" :href="'/apps/kanban/'.$b['id']" :aria-label="$k('openBoard', ['name' => $b['name']])"
                                      :title="tc($b['name'])" :subtitle="tc($b['description'])" :data-wb-search="\Celke\Kole\Text::normalize(tc($b['name']).' '.tc($b['description']))">
                            <x-slot:tools>
                                <form method="POST" action="{{ route('demo.kanban.favorite', $b['id']) }}" class="kl-form-inline">
                                    @csrf
                                    <x-kole::button type="submit" icon="star" appearance="text" :severity="$b['favorite'] ? 'accent' : 'secondary'" size="small" :pressed="$b['favorite']"
                                                    :aria-label="$b['favorite'] ? $k('removeFavorites', ['name' => $b['name']]) : $k('addFavorites', ['name' => $b['name']])"
                                                    :tooltip="$b['favorite'] ? $k('removeFavorites2') : $k('addFavorites2')" :class="$b['favorite'] ? 'demo-favorite is-favorito' : 'demo-favorite'" />
                                </form>
                            </x-slot:tools>
                            <div class="demo-board-numbers">
                                <span>{{ count($b['columns']) }} {{ count($b['columns']) === 1 ? tc('coluna') : tc('colunas') }}</span>
                                <span>{{ $total }} {{ $total === 1 ? tc('cartão') : tc('cartões') }}</span>
                            </div>
                            @if ($total > 0 && ! empty($b['doneColumn']))
                                <x-kole::progress :value="$done" :max="$total" height="sm" show-value="end" color="success" :label="$k('done', ['name' => $b['name']])" />
                            @endif
                            <x-slot:footer>
                                <div class="demo-board-footer">
                                    <x-kole::avatar-group :people="DemoKanban::people($b['members'])" :label="$k('members')" />
                                    <small>{{ $k('updated') }}{{ DemoKanban::relative($b['updated']) }}</small>
                                </div>
                            </x-slot:footer>
                        </x-kole::card>
                    @endforeach
                </x-kole::card-list>
                @if ($key === 'all')
                    <div hidden data-wb-board-none>
                        <x-kole::empty-state :title="$k('noBoardsFound')" :description="$k('tryAnotherSearch')" icon="square-kanban" />
                    </div>
                @endif
            </section>
        @endforeach
    </div>

    <x-kole::dialog id="wb-new-board" :title="$k('createBoard')" icon="square-kanban" :open="$errors->has('name')">
        <form id="wb-new-board-form" method="POST" action="{{ route('demo.kanban.create') }}" class="demo-apps-form" novalidate>
            @csrf
            <x-kole::text-field name="name" :label="$k('name')" required autofocus />
            <x-kole::textarea-field name="description" :label="$k('description')" rows="2" />
            <x-kole::select-field name="color" :label="$k('color')" :options="$colors" value="primary" :placeholder="false" />
            <x-kole::choice-group name="template" :label="$k('columns')" appearance="radio" value="basico"
                                  :options="[['value' => 'basico', 'label' => $k('doProgressDone')], ['value' => 'vazio', 'label' => $k('startWithoutColumns')]]" />
        </form>
        <x-slot:footer>
            <x-kole::button :label="$k('cancel')" appearance="outline" severity="secondary" data-kl-close />
            <x-kole::button type="submit" form="wb-new-board-form" :label="$k('createBoard')" icon="plus" />
        </x-slot:footer>
    </x-kole::dialog>
</x-layouts.demo>
