{{-- kole-react demo/pages/solutions/exams/Account.tsx (Club): the points balance is in the session; redeeming another plan asks first (dialog) --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $points = E::state('points');
    $grant = E::ACTIVE_GRANT;
    $swaps = array_filter(E::PRICES, fn ($p) => $p['role'] !== $grant['role'] && $points >= $p['cost']);
@endphp
<x-layouts.demo :title="$x('club')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('club')" icon="star" breadcrumb>{{ $x('clubText') }}</x-kole::page-header>

        <x-kole::card :title="$x('pointsBalance')" class="exams-balance">
            <p class="exams-big"><strong>{{ E::number($points) }}</strong> {{ $x('pointsWord') }}</p>
            <p class="exams-muted">{{ $x('activePlan') }} <strong>{{ $grant['role'] }}</strong> {{ $x('until', ['date' => E::date($grant['until'])]) }} ({{ $x('source_'.$grant['source']) }})</p>
        </x-kole::card>

        <x-kole::card :title="$x('swapPoints')" no-body-padding>
            <x-kole::table :label="$x('swapPoints')" :empty="! E::PRICES" :empty-title="$x('noPrices')">
                <x-slot:header>
                    <th scope="col">{{ $x('plan') }}</th>
                    <th scope="col" class="is-right" {!! Css::attr(['width' => '6rem']) !!}>{{ $x('days') }}</th>
                    <th scope="col" class="is-right">{{ $x('cost') }}</th>
                    <th scope="col" class="is-right" {!! Css::attr(['width' => '11rem']) !!}>{{ $x('action') }}</th>
                </x-slot:header>
                @foreach (E::PRICES as $p)
                    @php $afford = $points >= $p['cost']; @endphp
                    <tr>
                        <td class="is-featured">{{ $p['role'] }}</td>
                        <td class="is-right">{{ $p['days'] }}</td>
                        <td class="is-right">
                            <span class="exams-cost">
                                {{ $x('pointsN', ['n' => E::number($p['cost'])]) }}
                                @if (! empty($p['promo']))
                                    <x-kole::badge color="success" appearance="soft" format="pill" size="small" :label="$x('promo')" />
                                @endif
                            </span>
                        </td>
                        <td class="is-right">
                            @if (! $afford)
                                <x-kole::button :label="$x('notEnough')" size="small" severity="success" disabled />
                            @elseif ($p['role'] !== $grant['role'])
                                <x-kole::button :label="$x('redeem')" icon="check" size="small" severity="success" :data-kl-open="'exams-swap-'.$p['id']" />
                            @else
                                <form method="POST" action="{{ url(E::url('/club/redeem')) }}">
                                    @csrf
                                    <input type="hidden" name="price" value="{{ $p['id'] }}">
                                    <x-kole::button type="submit" :label="$x('redeem')" icon="check" size="small" severity="success" />
                                </form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>

        <x-kole::card :title="$x('referTitle')" no-body-padding>
            <div class="exams-refer">
                <p>{{ $x('referText') }}</p>
                <div class="exams-refer-link">
                    <x-kole::text-field name="referral" :aria-label="$x('referLink')" :value="E::REFERRAL_LINK" readonly data-exams-select />
                    <x-kole::button :label="$x('copy')" icon="copy" appearance="outline" severity="secondary" :data-exams-copy="E::REFERRAL_LINK"
                                    :data-kl-toast="json_encode(['severity' => 'success', 'title' => $x('linkCopied')], JSON_UNESCAPED_UNICODE)" />
                </div>
            </div>
            <x-kole::table :label="$x('referrals')" :empty="! E::REFERRALS" :empty-title="$x('noReferrals')">
                <x-slot:header>
                    <th scope="col">{{ $x('referred') }}</th>
                    <th scope="col" {!! Css::attr(['width' => '8rem']) !!}>{{ $x('date') }}</th>
                    <th scope="col">{{ $x('situation') }}</th>
                </x-slot:header>
                @foreach (E::REFERRALS as $r)
                    <tr>
                        <td class="is-featured">{{ $r['name'] }}</td>
                        <td>{{ E::date($r['date']) }}</td>
                        <td><x-kole::status :label="$x('ref_'.$r['status'])" :severity="E::REFERRAL_SEV[$r['status']]" /></td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>

        <x-kole::card :title="$x('lastRedemptions')" no-body-padding>
            <x-kole::table :label="$x('lastRedemptions')" :empty="! E::REDEMPTIONS" :empty-title="$x('noRedemptions')">
                <x-slot:header>
                    <th scope="col" {!! Css::attr(['width' => '11rem']) !!}>{{ $x('date') }}</th>
                    <th scope="col">{{ $x('plan') }}</th>
                    <th scope="col" class="is-right">{{ $x('pointsSpent') }}</th>
                </x-slot:header>
                @foreach (E::REDEMPTIONS as $r)
                    <tr>
                        <td>{{ E::dateTime($r['date']) }}</td>
                        <td>{{ $r['role'] }} ({{ $x('daysN', ['n' => $r['days']]) }})</td>
                        <td class="is-right">{{ E::number($r['points']) }}</td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>
        <x-kole::button :label="$x('myPlan')" icon="credit-card" appearance="outline" severity="secondary" :href="E::url('/plan')" class="exams-self-start" />
    </div>

    {{-- already has another plan active: recover the points of the current one, or queue the new one --}}
    @foreach ($swaps as $p)
        @php $bag = 'swap'.$p['id']; @endphp
        <x-kole::dialog :id="'exams-swap-'.$p['id']" :title="$x('redeemPlan', ['plan' => $p['role']])" icon="star" size="medium" :open="$errors->getBag($bag)->any()">
            <form id="exams-swap-form-{{ $p['id'] }}" method="POST" action="{{ url(E::url('/club/redeem')) }}">
                @csrf
                <input type="hidden" name="price" value="{{ $p['id'] }}">
                <x-kole::choice-group name="choice" :id="'exams-swap-choice-'.$p['id']" :label="$x('swapChoose', ['plan' => $grant['role']])" appearance="radio" required :bag="$bag"
                                      :options="['recover' => $x('swapRecover'), 'keep' => $x('swapKeep', ['plan' => $grant['role']])]" />
            </form>
            <x-slot:footer>
                <x-kole::button :label="$x('cancel')" severity="secondary" data-kl-close />
                <x-kole::button type="submit" :form="'exams-swap-form-'.$p['id']" :label="$x('redeem')" icon="check" severity="success" />
            </x-slot:footer>
        </x-kole::dialog>
    @endforeach
</x-layouts.demo>
