{{--
    kole-react demo/pages/Utilities.tsx, with the PHP side of the same helpers (Celke\Kole\Text, Format,
    FieldTypes, Due, Attachment, Domain). It's a GET form: changing a field recalculates on the server.
    The JWT block stays in kole-react only: on the server a token must be VERIFIED by a JWT library,
    never just read.
--}}
@php
    use Celke\Kole\Attachment;
    use Celke\Kole\Domain;
    use Celke\Kole\FieldTypes;
    use Celke\Kole\Format;
    use Celke\Kole\Text;

    $u = fn (string $k, array $v = []) => t('pages.utilities.texts.'.$k, $v);
    $q = fn (string $k, string $default) => request()->has($k) ? (string) request($k) : $default;
    $type = array_key_exists(request('type'), FieldTypes::TYPES) ? request('type') : 'cpf';
    $typeValue = $q('typeValue', '529.982.247-25');
    $meta = FieldTypes::meta($type);
    $error = trim($typeValue) !== '' ? FieldTypes::validate($type, $typeValue) : null;
    $number = preg_replace('/[^\d-]/', '', $q('number', '1234567'));
    $currency = request()->has('currency') ? (float) request('currency') : 1500.5;
    $items = $q('items', 'Contato, Endereço, Documentos');
    $name = $q('name', 'GABRIELLY RIBEIRO DA SILVA');
    $date = $q('date', '31/02/2026');
    $brDate = Text::parseBrDate($date);
    $due = $q('due', now()->addDays(2)->toDateString());
    $entity = $q('entity', 'veículo');
    $mode = in_array(request('mode'), ['create', 'edit', 'view'], true) ? request('mode') : 'create';
    $bytes = preg_replace('/\D/', '', $q('bytes', '5242880'));
    $file = $q('file', 'relatorio.xlsx');
    $json = fn ($v) => json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    $severities = ['primary' => 'var(--primary)', 'success' => 'var(--success-solid)', 'warning' => 'var(--warning-solid)', 'danger' => 'var(--danger-solid)', 'info' => 'var(--info-solid)', 'neutral' => 'var(--t3)'];
@endphp
<x-layouts.demo :title="t('pages.utilities.title')">
    <form method="GET" class="demo-stack" data-wb-autosubmit>
        <x-kole::page-header :title="t('pages.utilities.title')" icon="code" breadcrumb />

        <x-block :title="t('pages.utilities.sections.validatorsFieldTypes')" :description="$u('validateTypeValueReturns')">
            <div class="demo-grid">
                <x-kole::select-field name="type" :label="$u('type')" :options="array_combine(array_keys(FieldTypes::TYPES), array_keys(FieldTypes::TYPES))" :value="$type" :placeholder="false" />
                <x-kole::text-field name="typeValue" class="kl-col-2" :label="$u('value')" :value="$typeValue" :placeholder="$meta['placeholder']"
                                    :data-kl-mask="isset($meta['mask']) ? json_encode((array) $meta['mask']) : null" />
                <div class="wb-self-end">
                    @if (trim($typeValue) !== '')
                        <x-kole::status :label="$error ?: $u('valid')" :severity="$error ? 'danger' : 'success'" />
                    @else
                        <x-kole::status :label="$u('emptyValid')" />
                    @endif
                </div>
            </div>
            <div class="demo-util">
                <code>FieldTypes::meta($type)['mask']</code><div class="demo-util-result">{{ isset($meta['mask']) ? $json($meta['mask']) : '— (digitação livre)' }}</div>
                <code>FieldTypes::meta($type)['placeholder']</code><div class="demo-util-result">{{ $meta['placeholder'] }}</div>
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.wordsDocuments')">
            <div class="demo-grid">
                <x-kole::text-field name="number" :label="$u('number')" :value="$number" inputmode="numeric" />
                <x-kole::currency-field name="currency" :label="$u('amountReais')" :value="$currency" />
                <x-kole::text-field name="items" class="kl-col-2" :label="$u('itemsCommaSeparated')" :value="$items" />
            </div>
            <div class="demo-util">
                <code>Text::numberToWords({{ $number ?: 0 }})</code><div class="demo-util-result">{{ Text::numberToWords((int) $number) }}</div>
                <code>Text::currencyToWords({{ $currency }})</code><div class="demo-util-result">{{ Text::currencyToWords($currency) }}</div>
                <code>Text::joinList($items)</code><div class="demo-util-result">{{ Text::joinList(explode(',', $items)) }}</div>
                <code>Format::currency(12400, compact: true, noSymbol: true)</code><div class="demo-util-result">{{ Format::currency(12400, compact: true, noSymbol: true) }}</div>
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.textNames')">
            <div class="demo-grid">
                <x-kole::text-field name="name" class="kl-col-2" :label="$u('name')" :value="$name" />
            </div>
            <div class="demo-util">
                <code>Text::properName($name)</code><div class="demo-util-result">{{ Text::properName($name) }}</div>
                <code>Format::shortName($name)</code><div class="demo-util-result">{{ Format::shortName($name) }}</div>
                <code>Format::initials($name)</code><div class="demo-util-result">{{ Format::initials($name) }}</div>
                <code>Text::normalize($name)</code><div class="demo-util-result">{{ Text::normalize($name) }}</div>
                <code>Format::greeting()</code><div class="demo-util-result">{{ Format::greeting() }}</div>
                <code>FieldTypes::applyMask('11222333000181', '00.000.000/0000-00')</code><div class="demo-util-result">{{ FieldTypes::applyMask('11222333000181', '00.000.000/0000-00') }}</div>
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.brazilianDates')" :description="$u('roundTripValidation31')">
            <div class="demo-grid">
                <x-kole::text-field name="date" :label="$u('date')" :data-kl-mask="json_encode(['00/00/0000'])" :placeholder="$u('ddMmYyyy')" :value="$date" />
            </div>
            <div class="demo-util">
                <code>Text::parseBrDate('{{ $date }}')</code><div class="demo-util-result">{{ $brDate ? $brDate->toDateTimeString() : 'null' }}</div>
                <code>->toDateString()</code><div class="demo-util-result">{{ $brDate ? $brDate->toDateString() : 'null' }}</div>
                <code>->format('n/j/Y')</code><div class="demo-util-result">{{ $brDate ? $brDate->format('n/j/Y') : 'null' }}</div>
                <code>->format('d/m/Y')</code><div class="demo-util-result">{{ $brDate ? $brDate->format('d/m/Y') : 'null' }}</div>
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.relativeTimeDeadlines')" :description="$u('yyyyMmDdDates')">
            <div class="demo-grid">
                <x-kole::text-field name="due" type="date" :label="$u('dueDate')" :value="$due" />
            </div>
            <div class="demo-util">
                <code>Text::relativeTime(now()->subMinutes(5))</code><div class="demo-util-result">{{ Text::relativeTime(now()->subMinutes(5)) }}</div>
                <code>Text::relativeTime(now()->subHours(26))</code><div class="demo-util-result">{{ Text::relativeTime(now()->subHours(26)) }}</div>
                <code>Text::relativeTime(now()->addDays(3))</code><div class="demo-util-result">{{ Text::relativeTime(now()->addDays(3)) }}</div>
                @if ($due)
                    <code>Due::status('{{ $due }}')</code><div class="demo-util-result">{{ $json(\Celke\Kole\Due::status($due)) }}</div>
                @endif
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.entityScreenTitles')" :description="$u('verbNounNoArticle')">
            <div class="demo-grid">
                <x-kole::text-field name="entity" :label="$u('entity')" :value="$entity" />
                <x-kole::choice-group name="mode" class="kl-col-2" :label="$u('mode')" :value="$mode"
                                      :options="[['value' => 'create', 'label' => $u('new')], ['value' => 'edit', 'label' => $u('edit')], ['value' => 'view', 'label' => $u('read')]]" />
            </div>
            <div class="demo-util">
                <code>Text::entityTitle('{{ $entity }}', '{{ $mode }}')</code><div class="demo-util-result">{{ Text::entityTitle($entity, $mode) }}</div>
                <code>Text::entityTitle(['name' => 'contrato', 'create' => 'Firmar contrato'], '{{ $mode }}')</code><div class="demo-util-result">{{ Text::entityTitle(['name' => 'contrato', 'create' => tc('Firmar contrato')], $mode) }}</div>
                <code>Text::fileName('Ficha: Cliente/Fornecedor "X"')</code><div class="demo-util-result">{{ Text::fileName('Ficha: Cliente/Fornecedor "X"') }}</div>
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.attachments')">
            <div class="demo-grid">
                <x-kole::text-field name="bytes" :label="$u('bytes')" :value="$bytes" inputmode="numeric" />
                <x-kole::text-field name="file" :label="$u('fileName')" :value="$file" />
            </div>
            <div class="demo-util">
                <code>Attachment::bytes({{ $bytes ?: 0 }})</code><div class="demo-util-result">{{ Attachment::bytes((int) $bytes) }}</div>
                <code>Attachment::kind('', '{{ $file }}')</code><div class="demo-util-result">{{ Attachment::kind('', $file) }}</div>
                <code>Attachment::icon('', '{{ $file }}')</code><div class="demo-util-result"><x-kole::icon :name="Attachment::icon('', $file)" /> {{ Attachment::icon('', $file) }}</div>
            </div>
        </x-block>

        <x-block :title="t('pages.utilities.sections.constantsSeverities')">
            <div class="demo-util">
                <code>count(Domain::BR_STATES)</code><div class="demo-util-result">{{ $u('n26StatesDf', ['n' => count(Domain::BR_STATES)]) }}</div>
                <code>Domain::BR_STATES['PR']</code><div class="demo-util-result">{{ $json(Domain::BR_STATES['PR']) }}</div>
                <code>Domain::PERSON_TYPES</code><div class="demo-util-result">{{ $json(Domain::PERSON_TYPES) }}</div>
                <code>var(--{severity}-solid)</code>
                <div class="demo-util-result">
                    <span class="demo-line">
                        @foreach ($severities as $s => $var)
                            <span class="wb-sev"><span class="wb-sev-dot wb-swatch" {!! \Celke\Kole\Css::attr(['--wb-swatch' => $var]) !!}></span>{{ $s }}</span>
                        @endforeach
                    </span>
                </div>
            </div>
        </x-block>
    </form>
</x-layouts.demo>
