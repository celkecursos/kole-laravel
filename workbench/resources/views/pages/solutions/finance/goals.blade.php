{{-- kole-react demo/pages/solutions/finance/Goals.tsx — ?goal=new or ?goal=id opens the goal's dialog --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoFinance as F;

    $m = fn (string $k, array $v = []) => t('pages.finGoals.texts.'.$k, $v);
    $space = F::space();
    $list = array_values(array_filter(F::goals(), fn ($g) => $g['space'] === $space));
    // whole months until the deadline (at least 1)
    $monthsUntil = fn (string $due) => max(1, (int) ceil(F::daysBetween(F::day(0), $due) / 30.44));
    $target = F::sum(array_column($list, 'target'));
    $saved = F::sum(array_map(fn ($g) => min($g['saved'], $g['target']), $list));
    $byMonth = F::sum(array_map(fn ($g) => ($g['target'] - $g['saved']) / $monthsUntil($g['due']), array_filter($list, fn ($g) => $g['saved'] < $g['target'])));
    $editing = request('goal') === 'new'
        ? ['id' => '', 'space' => $space, 'name' => '', 'icon' => 'piggy-bank', 'color' => 'ok', 'target' => 0, 'saved' => 0, 'due' => F::day(365)]
        : collect($list)->firstWhere('id', request('goal'));
@endphp
<x-finance.layout :title="t('pages.finGoals.title')">
    <div class="demo-stack">
        <x-finance.header :title="t('pages.finGoals.title')" icon="target" without-period>
            <x-slot:extras><x-kole::button :label="$m('newGoal')" icon="plus" href="/solutions/finance/goals?goal=new" /></x-slot:extras>
            @if ($list)
                <p class="fin-goals-summary">
                    <x-kole::money :value="$saved" strong />{{ $m('saved') }}<x-kole::money :value="$target" :cents="false" /> ({{ Format::percent($target ? $saved / $target * 100 : 0, 0) }}{{ $m('meetDeadlinesSaveAbout') }}<strong>{{ F::cur($byMonth, cents: false) }}{{ $m('perMonth') }}</strong>.
                </p>
            @endif
        </x-finance.header>

        @if (! $list)
            <x-kole::card>
                <x-kole::empty-state :title="$m('noGoalsYet')" :description="$m('goalHelpsYouSave')" icon="target">
                    <x-kole::button :label="$m('createFirstGoal')" icon="plus" href="/solutions/finance/goals?goal=new" />
                </x-kole::empty-state>
            </x-kole::card>
        @else
            <div class="fin-grid fin-grid--goals">
                @foreach ($list as $g)
                    @php
                        $share = $g['target'] ? min(1, $g['saved'] / $g['target']) : 0;
                        $remaining = max(0, $g['target'] - $g['saved']);
                        $ready = $remaining == 0;
                    @endphp
                    <x-kole::card class="fin-goal">
                        <x-slot:title>
                            <span class="fin-goal-title"><span class="fin-goal-icon fin-goal-icon--{{ $g['color'] }}" aria-hidden="true">{!! \Celke\Kole\Icons::svg($g['icon']) !!}</span>{{ tc($g['name']) }}</span>
                        </x-slot:title>
                        <x-slot:tools>
                            <x-kole::dropdown-menu icon="ellipsis" :aria-label="$m('actions', ['name' => $g['name']])" no-arrow appearance="text" severity="secondary" size="small" align="end" :items="[
                                ['id' => 'editar', 'label' => $m('edit'), 'icon' => 'pencil', 'href' => url('/solutions/finance/goals?goal='.$g['id'])],
                                ['id' => 'excluir', 'label' => $m('delete'), 'icon' => 'trash-2', 'destructive' => true, 'attributes' => ['data-wb-submit' => 'fin-goal-del-'.$g['id']]],
                            ]" />
                        </x-slot:tools>
                        <div class="fin-goal-values">
                            <x-kole::money :value="$g['saved']" size="accent" />
                            <span>{{ $m('of') }}<x-kole::money :value="$g['target']" :cents="false" /></span>
                        </div>
                        <x-kole::progress :value="$share * 100" :color="$g['color']" height="md" show-value="end" :label="tc($g['name']).': '.Format::percent($share * 100, 0)" />
                        <dl class="fin-goal-data">
                            <div><dt>{{ $m('deadline') }}</dt><dd>{{ F::dateBr($g['due']) }} <small>({{ \Celke\Kole\Text::relativeTime($g['due'], F::today()) }})</small></dd></div>
                            <div>
                                <dt>{{ $ready ? tc('Situação') : tc('Guardar por mês') }}</dt>
                                <dd>@if ($ready)<strong class="fin-ok">{{ $m('goalReached') }}</strong>@else<x-kole::money :value="$remaining / $monthsUntil($g['due'])" strong />@endif</dd>
                            </div>
                        </dl>
                        @unless ($ready)
                            <x-kole::dropdown-menu :label="$m('saveMoney')" icon="plus" size="small" appearance="soft" no-arrow close-on="outside" align="start">
                                <form class="fin-budget-edit" method="POST" action="{{ route('demo.finance.goal.save', $g['id']) }}" data-wb-needs-value>
                                    @csrf
                                    <x-kole::currency-field name="value" :label="$m('saveInto', ['name' => $g['name']])" />
                                    <x-kole::button type="submit" :label="$m('saveMoney')" size="small" disabled />
                                </form>
                            </x-kole::dropdown-menu>
                        @endunless
                        <form id="fin-goal-del-{{ $g['id'] }}" method="POST" action="{{ route('demo.finance.goal.delete', $g['id']) }}" hidden
                              data-kl-confirm="{{ $m('leavesListMoneySaved', ['name' => $g['name']]) }}" data-kl-confirm-title="{{ $m('deleteGoal') }}" data-kl-confirm-label="{{ tc('Excluir') }}" data-kl-confirm-severity="danger">
                            @csrf @method('DELETE')
                        </form>
                    </x-kole::card>
                @endforeach
            </div>
        @endif

        @if ($editing)
            @php $isNew = $editing['id'] === ''; @endphp
            <x-kole::dialog id="fin-goal" :title="$isNew ? $m('newGoal') : $m('editGoal')" icon="target" size="small" open data-wb-close-to="{{ url('/solutions/finance/goals') }}" data-wb-fin-goal>
                <form id="fin-goal-form" class="fin-form" method="POST" action="{{ route('demo.finance.goal') }}" novalidate>
                    @csrf
                    <input type="hidden" name="id" value="{{ $editing['id'] }}">
                    <x-kole::text-field name="name" class="fin-form-full" :label="$m('name')" required :value="$editing['name']" autofocus />
                    <x-kole::currency-field name="target" :label="$m('howMuchYouWant')" required :value="$editing['target'] ?: null" />
                    <x-kole::currency-field name="saved" :label="$m('alreadySaved')" :value="$editing['saved'] ?: null" />
                    <x-kole::date-field name="due" :label="$m('when')" required :value="$editing['due']" />
                    <x-kole::select-field name="icon" :label="$m('icon')" :placeholder="false" :value="$editing['icon']" :options="[
                        ['value' => 'piggy-bank', 'label' => $m('piggyBank')], ['value' => 'shield-check', 'label' => $m('protection')], ['value' => 'plane', 'label' => $m('trip')], ['value' => 'car', 'label' => $m('car')],
                        ['value' => 'house', 'label' => $m('home')], ['value' => 'graduation-cap', 'label' => $m('studies')], ['value' => 'camera', 'label' => $m('equipment')], ['value' => 'target', 'label' => $m('target')],
                    ]" />
                    <x-kole::select-field name="color" :label="$m('color')" :placeholder="false" :value="$editing['color']" :options="[
                        ['value' => 'success', 'label' => $m('green')], ['value' => 'info', 'label' => $m('blue')], ['value' => 'accent', 'label' => $m('purple')], ['value' => 'warning', 'label' => $m('orange')], ['value' => 'primary', 'label' => $m('mainColor')],
                    ]" />
                    <button type="submit" hidden></button>
                </form>
                <x-slot:footer>
                    <x-kole::button :label="$m('cancel')" severity="secondary" appearance="outline" data-kl-close />
                    <x-kole::button type="submit" form="fin-goal-form" :label="$m('save')" icon="check" />
                </x-slot:footer>
            </x-kole::dialog>
        @endif
    </div>
</x-finance.layout>
