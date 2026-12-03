{{-- Home: kole-react demo/pages/Panel.tsx --}}
@php
    use Celke\Kole\Format;
    use Workbench\App\Docs\DemoData;

    $orders = DemoData::orders();
    $open = array_values(array_filter($orders, fn ($p) => in_array($p['status'], ['Aguardando pagamento', 'Pago'], true)));
    $valid = array_filter($orders, fn ($p) => $p['status'] !== 'Cancelado');
    $sales = array_sum(array_column($valid, 'total'));
    $ticket = $sales / count($valid);
    $waiting = count(array_filter($orders, fn ($p) => $p['status'] === 'Aguardando pagamento'));
    $brl = fn (float $v) => Format::currency($v, cents: false);
@endphp
<x-layouts.demo :title="t('pages.dashboard.title')">
    <div class="demo-stack">
        <x-kole::welcome name="Gabrielly Ribeiro da Silva" :role="tc('Gerente comercial')" :initials="tc('Comercial')" :last-access="now()->subHours(26)">
            <x-kole::button :label="t('pages.dashboard.texts.newOrder')" icon="plus" href="/orders/new" />
        </x-kole::welcome>

        <x-kole::stat-group>
            <x-kole::stat :label="t('pages.dashboard.texts.salesMonth')" :value="'R$ '.Format::currency($sales, compact: true, noSymbol: true)" icon="chart-line" color="var(--info-solid)" href="/orders">
                <span class="wb-success-fg"><x-kole::icon name="arrow-up" /></span>{{ t('pages.dashboard.texts.n12VsLastMonth') }}
            </x-kole::stat>
            <x-kole::stat :label="t('pages.dashboard.texts.openOrders')" :value="count($open)" icon="shopping-cart" color="var(--success-solid)" href="/orders" />
            <x-kole::stat :label="t('pages.dashboard.texts.activeCustomers')" :value="1284" icon="users" color="var(--brand)" />
            <x-kole::stat :label="t('pages.dashboard.texts.averageTicket')" :value="$brl($ticket)" icon="wallet" loading />
        </x-kole::stat-group>

        <x-kole::alert severity="warning" :message="t('pages.dashboard.texts.ordersHaveBeenAwaiting', ['waiting' => $waiting])">
            <x-slot:actions><x-kole::button :label="t('pages.dashboard.texts.view')" severity="warning" appearance="outline" href="/orders" /></x-slot:actions>
        </x-kole::alert>

        <x-kole::table :label="t('pages.dashboard.texts.openOrders')">
            <x-slot:header>
                <th>{{ t('pages.dashboard.texts.order') }}</th>
                <th>{{ t('pages.dashboard.texts.customer') }}</th>
                <th class="is-right">{{ t('pages.dashboard.texts.total') }}</th>
                <th>{{ t('pages.dashboard.texts.status') }}</th>
            </x-slot:header>
            @foreach (array_slice($open, 0, 5) as $p)
                <tr>
                    <td class="is-featured">{{ $p['number'] }}</td>
                    <td>{{ $p['customer'] }}</td>
                    <td class="is-right">{{ $brl($p['total']) }}</td>
                    <td><x-kole::status :label="tc($p['status'])" :severity="DemoData::SEVERITY[$p['status']]" /></td>
                </tr>
            @endforeach
        </x-kole::table>
    </div>
</x-layouts.demo>
