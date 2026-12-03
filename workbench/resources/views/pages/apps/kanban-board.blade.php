{{--
    kole-react demo/pages/apps/Kanban.tsx (BoardPage). The board lives in the session: dragging, adding
    and renaming go to the server (the kanban's actions) and the card's details are a form (?card=id).
--}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoKanban;

    $k = fn (string $key, array $v = []) => t('pages.kanban.texts.'.$key, $v);
    $board = DemoKanban::find($id);
    $priorities = ['low' => __('kole::messages.kanban.priorityLow'), 'medium' => __('kole::messages.kanban.priorityMedium'), 'high' => __('kole::messages.kanban.priorityHigh'), 'critical' => __('kole::messages.kanban.priorityCritical')];
    $peopleOptions = array_map(fn ($p) => tc($p['name']), DemoKanban::PEOPLE);
    $tagOptions = array_map(fn ($t) => tc($t[0]), DemoKanban::TAGS);
    $money = fn ($v) => Format::currency($v, cents: false);
@endphp
<x-layouts.demo :title="$board ? tc($board['name']) : $k('boardNotFound')">
    @if (! $board)
        <div class="demo-stack">
            <x-kole::page-header :title="$k('boardNotFound')" icon="square-kanban" />
            <x-kole::empty-state :title="$k('boardNotFound')" :description="$k('boardYoureLookingDoesnt')" icon="square-kanban">
                <x-kole::button :label="$k('backBoards')" icon="arrow-left" href="/apps/kanban" />
            </x-kole::empty-state>
        </div>
    @else
        @php
            $columns = array_map(fn ($c) => [
                'id' => $c['id'], 'title' => tc($c['title']), 'color' => $c['color'] ?? null, 'limit' => $c['limit'] ?? null, 'collapsed' => $c['collapsed'] ?? false,
                'actions' => [['id' => 'limite', 'label' => ! empty($c['limit']) ? $k('removeLimit', ['limit' => $c['limit']]) : $k('limit3Cards'), 'icon' => 'sliders-horizontal']],
                'cards' => array_map(fn ($card) => [
                    'id' => $card['id'], 'title' => tc($card['title']), 'description' => isset($card['description']) ? tc($card['description']) : null,
                    'cover' => isset($card['cover']) ? scene(...$card['cover']) : null, 'tags' => DemoKanban::tags($card['tags']), 'priority' => $card['priority'] ?? null,
                    'dueDate' => $card['due'] ?? null, 'done' => $c['id'] === ($board['doneColumn'] ?? null),
                    'subtasks' => $card['subtasks'] ? ['done' => count(array_filter($card['subtasks'], fn ($s) => $s['done'])), 'total' => count($card['subtasks'])] : null,
                    'attachments' => $card['attachments'] ?? 0, 'comments' => count($card['comments']), 'assignees' => DemoKanban::people($card['assignees']),
                    'href' => '?card='.$card['id'],
                    'filter' => ['tags' => $card['tags'], 'people' => $card['assignees'], 'priority' => $card['priority'] ?? ''],
                    'extra' => isset($card['business']) ? new \Illuminate\Support\HtmlString(\Illuminate\Support\Facades\Blade::render(
                        '<div class="demo-business"><span>{{ $b[\'company\'] }}</span><strong>{{ $v }}</strong><x-kole::progress :value="$b[\'chance\']" height="xs" :color="$b[\'chance\'] >= 70 ? \'success\' : \'primary\'" :label="$l" /><small>{{ $c }}</small></div>',
                        ['b' => $card['business'], 'v' => $money($card['business']['value']), 'l' => $k('chanceClosing'), 'c' => $k('chance', ['chance' => $card['business']['chance']])])) : null,
                ], $c['items']),
            ], $board['columns']);
        @endphp
        <div class="demo-stack" data-wb-kanban-board data-moved="{{ $k('moved', ['title' => '{title}', 'title2' => '{title2}']) }}" data-column-saved="{{ $k('columnOrderSaved') }}">
            <x-kole::page-header :title="tc($board['name'])" icon="square-kanban" breadcrumb>
                {{ tc($board['description']) }}
                <x-slot:actions>
                    <div class="demo-apps-actions">
                        <x-kole::avatar-group :people="DemoKanban::people($board['members'])" :label="$k('members')" :max="4" size="2rem" />
                        <form method="POST" action="{{ route('demo.kanban.favorite', $board['id']) }}" class="kl-form-inline">
                            @csrf
                            <x-kole::button type="submit" icon="star" appearance="outline" :severity="$board['favorite'] ? 'accent' : 'secondary'" :pressed="$board['favorite']"
                                            :aria-label="$board['favorite'] ? $k('removeFavorites2') : $k('addFavorites2')" :tooltip="$board['favorite'] ? $k('removeFavorites2') : $k('addFavorites2')"
                                            :class="$board['favorite'] ? 'demo-favorite is-favorito' : 'demo-favorite'" />
                        </form>
                        @if ($board['columns'])
                            <x-kole::button :label="$k('newCard')" icon="plus" :href="'?card=new&column='.$board['columns'][0]['id']" />
                        @endif
                    </div>
                </x-slot:actions>
            </x-kole::page-header>

            @if ($board['columns'])
                <div class="demo-apps-filters" role="search" aria-label="{{ $k('filterCards') }}" id="wb-kanban-filters">
                    <x-kole::text-field icon="search" :placeholder="$k('searchCards')" :aria-label="$k('searchCards')" data-kl-filter="text" />
                    <x-kole::select-field name="f_tags" multiple :placeholder="$k('labels')" :aria-label="$k('labels')" :options="$tagOptions" data-kl-filter="any:tags" />
                    <x-kole::select-field name="f_people" multiple :placeholder="$k('assignees')" :aria-label="$k('assignees')" :options="$peopleOptions" data-kl-filter="any:people" />
                    <x-kole::select-field name="f_priority" multiple :placeholder="$k('priority')" :aria-label="$k('priority')" :options="$priorities" data-kl-filter="any:priority" />
                    <x-kole::button :label="$k('clear')" icon="funnel-x" appearance="text" severity="secondary" hidden data-wb-filter-clear />
                </div>
            @endif

            <x-kole::kanban :label="$k('board', ['name' => $board['name']])" :columns="$columns" filter="wb-kanban-filters" column-drop
                            :reorder-action="route('demo.kanban.reorder', $board['id'])" :card-action="route('demo.kanban.cards', $board['id'])" :column-action="route('demo.kanban.columns', $board['id'])" />
        </div>

        @if (request()->has('card'))
            @include('partials.kanban-card-dialog', ['board' => $board, 'priorities' => $priorities, 'peopleOptions' => $peopleOptions, 'tagOptions' => $tagOptions, 'k' => $k])
        @endif
    @endif
</x-layouts.demo>
