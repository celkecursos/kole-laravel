{{-- kole-react demo/pages/solutions/exams/Account.tsx (MyPlan): the active plan, the Clube balance and the plans in the queue --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    use Celke\Kole\Css;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $grant = E::ACTIVE_GRANT;
    $toast = fn (string $title, ?string $detail = null) => json_encode(['severity' => 'info', 'title' => $title, 'detail' => $detail], JSON_UNESCAPED_UNICODE);
@endphp
<x-layouts.demo :title="$x('myPlan')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('myPlan')" icon="credit-card" breadcrumb />
        <div class="exams-grid exams-grid--2">
            <x-kole::card :title="$x('currentPlan')" class="exams-balance">
                <p class="exams-big"><strong>{{ $grant['role'] }}</strong></p>
                <p class="exams-muted">{{ $x('validUntil') }} <strong>{{ E::date($grant['until']) }}</strong> ({{ $x('source_'.$grant['source']) }})</p>
                <div class="exams-card-actions exams-card-actions--flat">
                    <x-kole::button :label="$x('changePlan')" icon="credit-card" :data-kl-toast="$toast($x('changePlan'), $x('changePlanText'))" />
                    <x-kole::button :label="$x('refund')" icon="rotate-ccw" appearance="outline" severity="secondary" :data-kl-toast="$toast($x('refund'))" />
                </div>
            </x-kole::card>
            <x-kole::card :title="$x('club')">
                <p class="exams-big"><strong>{{ E::number(E::state('points')) }}</strong> {{ $x('pointsWord') }}</p>
                <p class="exams-muted">{{ $x('clubPlanText') }}</p>
                <x-kole::button :label="$x('swapPointsLink')" icon="star" appearance="outline" severity="secondary" size="small" :href="E::url('/club')" />
            </x-kole::card>
        </div>
        <x-kole::card :title="$x('queueTitle')" no-body-padding>
            <x-kole::table :label="$x('queueTitle')" :empty="! E::QUEUED_GRANTS">
                <x-slot:header>
                    <th scope="col">{{ $x('plan') }}</th>
                    <th scope="col" class="is-right" {!! Css::attr(['width' => '6rem']) !!}>{{ $x('days') }}</th>
                    <th scope="col">{{ $x('origin') }}</th>
                </x-slot:header>
                @foreach (E::QUEUED_GRANTS as $g)
                    <tr>
                        <td class="is-featured">{{ $g['role'] }}</td>
                        <td class="is-right">{{ $g['days'] }}</td>
                        <td>{{ $x('source_'.$g['source']) }}</td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>
        <x-kole::alert severity="info" :message="$x('queueText')" />
    </div>
</x-layouts.demo>
