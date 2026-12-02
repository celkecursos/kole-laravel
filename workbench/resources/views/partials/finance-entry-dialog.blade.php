{{--
    The transaction editor (kole-react's TransactionDialog), opened by ?edit=id or ?new=expense|income|transfer
    (+ account_id, target, value, description, paid: what the screen that opens it already knows).
    The form POSTs; the fields that depend on the type, the repetition or "already paid" show and
    hide in the page (workbench.js, [data-wb-fin-if]) — only the visible ones are sent.
--}}
@php
    use Workbench\App\Docs\DemoFinance as F;

    $f = fn (string $k, array $v = []) => t('pages.finance.texts.'.$k, $v);
    $existing = request('edit') ? F::find(request('edit')) : null;
    $next = ! $existing;
    $space = $existing['space'] ?? F::space();
    $accounts = F::accountsOf($space);
    $type0 = in_array(request('new'), ['expense', 'income', 'transfer'], true) ? request('new') : 'expense';
    $l = $existing ?? array_filter([
        'type' => $type0,
        'description' => request('description', ''),
        'value' => request('value'),
        'date' => F::day(0),
        'paid' => request()->has('paid') ? request()->boolean('paid') : $type0 !== 'income',
        'account' => request('account_id', collect($accounts)->firstWhere('type', '!=', 'card')['id']),
        'targetAccount' => request('target'),
    ], fn ($v) => $v !== null);
    // after a validation error, what the person typed comes back
    $type = old('type', $l['type']);
    $paid = old() ? (bool) old('paid') : (bool) $l['paid'];
    $repeat = old('repeat', 'none');
    $lockType = ! $next && ! empty($l['installment']);
    $back = F::url();
    $option = fn ($c) => ['value' => $c['id'], 'label' => tc($c['name']).' · '.tc($c['institution'])];
    $noCards = array_values(array_filter($accounts, fn ($c) => $c['type'] !== 'card'));
    $icon = ['transfer' => 'arrow-left-right', 'income' => 'trending-up', 'expense' => 'trending-down'];
@endphp
<x-kole::dialog id="fin-entry" :title="$next ? $f('newTransaction') : $f('editTransaction')" :subtitle="tc(collect(F::SPACES)->firstWhere('id', $space)['name'])" :icon="$icon[$type]"
                size="medium" full-screen-below="sm" open data-wb-close-to="{{ $back }}" data-wb-fin-entry>
    <form id="fin-entry-form" class="fin-form" method="POST" action="{{ route('demo.finance.entry') }}" novalidate>
        @csrf
        <input type="hidden" name="id" value="{{ $existing['id'] ?? '' }}">
        <input type="hidden" name="back" value="{{ $back }}">
        @if ($lockType)
            <input type="hidden" name="type" value="{{ $type }}">
        @endif
        <template data-wb-fin-icons>@foreach ($icon as $k => $i)<span data-icon="{{ $k }}">{!! \Celke\Kole\Icons::svg($i) !!}</span>@endforeach</template>

        <x-kole::choice-group :name="$lockType ? null : 'type'" :aria-label="tc('Tipo')" class="fin-form-full" :value="$type" :disabled="$lockType"
                              :options="[['value' => 'expense', 'label' => $f('expense')], ['value' => 'income', 'label' => $f('income')], ['value' => 'transfer', 'label' => $f('transfer')]]" />
        <x-kole::text-field name="description" class="fin-form-full" :label="$f('description')" required :value="$l['description']" :autofocus="$next" />
        <div data-wb-fin-label='{"key":"repeat","map":{"installments":@json($f('totalAmount')),"*":@json($f('amount'))}}'>
            <x-kole::currency-field name="value" :label="$repeat === 'installments' ? $f('totalAmount') : $f('amount')" required :value="$l['value'] ?? null" />
        </div>
        <div data-wb-fin-label='{"key":"paid","map":{"1":@json($f('date')),"0":@json($f('dueDate'))}}'>
            <x-kole::date-field name="date" :label="$paid ? $f('date') : $f('dueDate')" required :value="$l['date']" />
        </div>
        {{-- the account: an expense can go on the card; income and transfer, no --}}
        <div data-wb-fin-if="type=expense">
            <x-kole::select-field name="account" :label="$f('paid')" required :options="array_map($option, $accounts)" :value="$l['account']" :placeholder="false" />
        </div>
        <div data-wb-fin-if="type=income|transfer" data-wb-fin-label='{"key":"type","map":{"transfer":@json($f('from')),"*":@json($f('receivedIntoAccount'))}}'>
            <x-kole::select-field name="account" :label="$type === 'transfer' ? $f('from') : $f('receivedIntoAccount')" required :options="array_map($option, $noCards)" :value="$l['account']" :placeholder="false" />
        </div>
        <div data-wb-fin-if="type=transfer">
            <x-kole::select-field name="targetAccount" :label="$f('to')" required :options="array_map($option, $accounts)" :value="$l['targetAccount'] ?? null" />
        </div>
        @foreach (['expense', 'income'] as $kind)
            <div data-wb-fin-if="type={{ $kind }}">
                <x-kole::select-field name="category" :label="$f('category')" required with-search :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], F::categoriesOf($space, $kind))" :value="$type === $kind ? ($l['category'] ?? null) : null" />
            </div>
        @endforeach
        @if ($space === 'business')
            @foreach (['income' => 'cliente', 'expense' => 'fornecedor'] as $kind => $who)
                <div data-wb-fin-if="type={{ $kind }}">
                    <x-kole::select-field name="contact" :label="$kind === 'income' ? $f('customer') : $f('supplier')" :placeholder="$f('none')" clear-button with-search
                                          :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], array_values(array_filter(F::CONTACTS, fn ($c) => $c['type'] === $who)))" :value="$type === $kind ? ($l['contact'] ?? null) : null" />
                </div>
            @endforeach
            <div data-wb-fin-if="type=expense|income">
                <x-kole::select-field name="costCenter" :label="$f('costCenter')" :placeholder="$f('none')" clear-button :options="array_map(fn ($c) => ['value' => $c['id'], 'label' => tc($c['name'])], F::COST_CENTERS)" :value="$l['costCenter'] ?? null" />
            </div>
        @endif
        @if ($next)
            <x-kole::choice-group name="repeat" :label="$f('repeat')" :value="$repeat" :options="[['value' => 'none', 'label' => $f('no')], ['value' => 'installments', 'label' => $f('installments')], ['value' => 'fixed', 'label' => $f('everyMonth')]]" />
            <div data-wb-fin-if="repeat=installments|fixed" data-wb-fin-label='{"key":"repeat","map":{"installments":@json($f('installments2')),"*":@json($f('howManyMonths'))}}'>
                <x-kole::text-field name="times" :label="$repeat === 'installments' ? $f('installments2') : $f('howManyMonths')" type="number" min="2" max="60" :value="old('times', '2')" />
            </div>
            <span data-wb-fin-if="repeat=none"></span>
        @endif
        @if (! $next && ! empty($l['installment']))
            <p class="fin-form-full fin-form-note">{!! \Celke\Kole\Icons::svg('info') !!}{{ $f('installmentChangeAppliesOnly', ['number' => $l['installment']['number'], 'total' => $l['installment']['total']]) }}</p>
        @endif
        <div class="fin-form-full" data-wb-fin-label='{"key":"type","map":{"income":@json(tc('Já recebi')),"transfer":@json(tc('Já transferi')),"*":@json(tc('Já paguei'))}}'>
            <x-kole::checkbox-field name="paid" appearance="switch" :label="$type === 'income' ? tc('Já recebi') : ($type === 'transfer' ? tc('Já transferi') : tc('Já paguei'))" :value="$paid" />
        </div>
        <x-kole::textarea-field name="note" class="fin-form-full" :label="$f('note')" rows="2" maxlength="300" :value="$l['note'] ?? ''" />
        <button type="submit" hidden></button>
    </form>
    <x-slot:footer>
        @unless ($next)
            <form method="POST" action="{{ route('demo.finance.entry.delete', $l['id']) }}" class="fin-dialog-delete" data-kl-confirm="{{ $f('leavesBalancesReports', ['description' => tc($l['description'])]) }}"
                  data-kl-confirm-title="{{ $f('deleteTransaction') }}" data-kl-confirm-label="{{ tc('Excluir') }}" data-kl-confirm-severity="danger">
                @csrf @method('DELETE')
                <input type="hidden" name="back" value="{{ $back }}">
                <x-kole::button type="submit" :label="$f('delete')" icon="trash-2" severity="danger" appearance="text" />
            </form>
        @endunless
        <x-kole::button :label="$f('cancel')" severity="secondary" appearance="outline" data-kl-close />
        <x-kole::button type="submit" form="fin-entry-form" :label="$f('save')" icon="check" />
    </x-slot:footer>
</x-kole::dialog>
