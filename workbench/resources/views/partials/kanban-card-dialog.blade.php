{{-- The card's details (kole-react's CardDialog): a form that saves on the server; ?card=id or ?card=new&column=… --}}
@php
    use Workbench\App\Docs\DemoKanban;

    $cardId = request('card');
    $found = null;
    foreach ($board['columns'] as $col) {
        foreach ($col['items'] as $item) {
            if ($item['id'] === $cardId) {
                $found = [$item, $col['id']];
            }
        }
    }
    [$card, $column] = $found ?? [['id' => '', 'title' => '', 'tags' => [], 'assignees' => [], 'subtasks' => [], 'comments' => []], request('column', $board['columns'][0]['id'] ?? '')];
    $isNew = ! $found;
    $done = count(array_filter($card['subtasks'], fn ($s) => $s['done']));
    $columnTitle = tc(collect($board['columns'])->firstWhere('id', $column)['title'] ?? '');
@endphp
<x-kole::dialog id="wb-card" :title="$isNew ? $k('newCard') : $k('cardDetails')" :subtitle="$isNew ? null : $k('in', ['title' => $columnTitle])" icon="square-kanban"
                size="large" full-screen-below="md" open data-wb-close-to="{{ url('/apps/kanban/'.$board['id']) }}">
    <form id="wb-card-form" method="POST" action="{{ route('demo.kanban.card', $board['id']) }}" class="demo-card-detail" novalidate>
        @csrf
        <input type="hidden" name="id" value="{{ $card['id'] }}">
        <div class="demo-apps-form">
            <x-kole::text-field name="title" :label="$k('title')" required :value="tc($card['title'])" :autofocus="$isNew" />
            <x-kole::textarea-field name="description" :label="$k('description')" :placeholder="$k('addDescription')" :value="isset($card['description']) ? tc($card['description']) : ''" rows="3" />

            <fieldset class="demo-apps-group">
                <legend>{{ $k('subtasks') }}@if ($card['subtasks'])<small>{{ $k('of', ['done' => $done, 'n' => count($card['subtasks'])]) }}</small>@endif</legend>
                @if ($card['subtasks'])
                    <x-kole::progress :value="$done" :max="count($card['subtasks'])" height="xs" :color="$done === count($card['subtasks']) ? 'success' : 'primary'" :label="$k('subtasksDone')" />
                @endif
                @foreach ($card['subtasks'] as $s)
                    <div class="demo-sub">
                        <input type="hidden" name="subtasks[{{ $s['id'] }}][text]" value="{{ $s['text'] }}">
                        <x-kole::checkbox-field :name="'subtasks['.$s['id'].'][done]'" :label="tc($s['text'])" :value="$s['done']" />
                        <x-kole::button type="submit" name="remove_subtask" :value="$s['id']" icon="x" appearance="text" severity="secondary" size="small" :aria-label="$k('removeSubtask', ['text' => $s['text']])" />
                    </div>
                @endforeach
                <div class="demo-apps-line">
                    <x-kole::text-field name="new_subtask" :placeholder="$k('newSubtask')" :aria-label="$k('newSubtask')" data-wb-enter-submit="add_subtask" />
                    <x-kole::button type="submit" name="add_subtask" value="1" :label="$k('add')" icon="plus" appearance="outline" severity="secondary" />
                </div>
            </fieldset>

            <fieldset class="demo-apps-group">
                <legend>{{ $k('activity') }}</legend>
                @if (! $card['comments'])
                    <p class="demo-apps-none">{{ $k('noCommentsYet') }}</p>
                @endif
                <ul class="demo-comments">
                    @foreach ($card['comments'] as $m)
                        <li>
                            <x-kole::avatar-group :people="[DemoKanban::person($m['author'])]" size="1.75rem" :label="$k('author')" />
                            <div>
                                <strong>{{ DemoKanban::person($m['author'])['name'] }}</strong> <small>{{ DemoKanban::relative($m['when']) }}</small>
                                <p>{{ tc($m['text']) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <x-kole::textarea-field name="comment" :placeholder="$k('writeComment')" :aria-label="$k('comment')" rows="2" />
                <div><x-kole::button type="submit" name="add_comment" value="1" :label="$k('comment2')" icon="send" size="small" /></div>
            </fieldset>
        </div>

        <aside class="demo-apps-form demo-card-side" aria-label="{{ $k('cardProperties') }}">
            <x-kole::select-field name="column" :label="$k('column')" :placeholder="false" :value="$column"
                                  :options="collect($board['columns'])->mapWithKeys(fn ($c) => [$c['id'] => tc($c['title'])])" />
            <x-kole::select-field name="priority" :label="$k('priority')" :options="$priorities" :value="$card['priority'] ?? null" clear-button :placeholder="$k('noPriority')" />
            <x-kole::date-field name="due" id="wb-card-due" :label="$k('dueDate')" :value="$card['due'] ?? ''" />
            <div class="demo-apps-line">
                @foreach ([[$k('today'), 0], [$k('tomorrow'), 1], [$k('n1Week'), 7]] as [$label, $days])
                    <x-kole::button :label="$label" appearance="text" size="small" data-wb-due="{{ DemoKanban::day($days) }}" />
                @endforeach
            </div>
            <x-kole::select-field name="assignees" multiple with-search :label="$k('assignees')" :options="$peopleOptions" :value="$card['assignees']" />
            <x-kole::select-field name="tags" multiple :label="$k('labels')" :options="$tagOptions" :value="$card['tags']" />
            <x-kole::text-field name="attachments" type="number" min="0" :label="$k('attachments')" :value="(string) ($card['attachments'] ?? 0)" :tooltip="$k('demoOnlyCount')" />
        </aside>
    </form>
    <x-slot:footer>
        @unless ($isNew)
            <form method="POST" action="{{ route('demo.kanban.card.delete', [$board['id'], $card['id']]) }}" class="kl-form-inline"
                  data-kl-confirm="{{ $k('willDeleted', ['title' => tc($card['title'])]) }}" data-kl-confirm-title="{{ $k('deleteCard') }}" data-kl-confirm-label="{{ tc('Excluir') }}" data-kl-confirm-severity="danger">
                @csrf
                @method('DELETE')
                <x-kole::button type="submit" :label="$k('delete')" icon="trash-2" appearance="text" severity="danger" class="demo-apps-footer-left" />
            </form>
        @endunless
        <x-kole::button :label="$k('cancel')" appearance="outline" severity="secondary" :href="'/apps/kanban/'.$board['id']" />
        <x-kole::button type="submit" form="wb-card-form" name="save" value="1" :label="$isNew ? $k('createCard') : $k('save')" icon="save" />
    </x-slot:footer>
</x-kole::dialog>
