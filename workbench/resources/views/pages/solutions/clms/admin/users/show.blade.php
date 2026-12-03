{{-- kole-react demo/pages/solutions/clms/Admin.tsx (UserDetail) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    use Celke\Kole\Css;
    use Celke\Kole\Format;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $u = C::users()[0];
    $terms = [['version' => '3.0', 'at' => '2026-11-06', 'current' => true], ['version' => '2.1', 'at' => '2025-02-10', 'current' => false]];
@endphp
<x-clms.layout :title="$u['name']">
    <div class="demo-stack">
        <x-kole::page-header :title="$u['name']" icon="user" breadcrumb>
            <x-slot:actions>
                <x-kole::button :label="$x('users')" icon="arrow-left" appearance="outline" severity="secondary" :href="C::url('/admin/users')" />
                <x-kole::button :label="$x('edit')" icon="pencil" :href="C::url('/admin/users/new')" />
            </x-slot:actions>
            {{ $u['email'] }}
        </x-kole::page-header>
        <div class="clms-grid clms-grid--2">
            <x-kole::card :title="$x('userData')">
                <div class="clms-details">
                    <x-kole::details label="ID" :value="$u['id']" />
                    <x-kole::details :label="$x('name')" :value="$u['name']" />
                    <x-kole::details :label="$x('email')" :value="$u['email']" />
                    <x-kole::details :label="$x('cpfLabel')" value="529.982.247-25" />
                    <x-kole::details :label="$x('role')" :value="$x('roleStudent')" />
                    <x-kole::details :label="$x('statusLabel')"><x-kole::status :label="$x('on')" severity="success" /></x-kole::details>
                </div>
            </x-kole::card>
            <x-kole::card :title="$x('clubMember')">
                <div class="clms-details">
                    <x-kole::details :label="$x('statusLabel')"><x-kole::badge color="success" appearance="soft" format="pill" :label="$x('on')" /></x-kole::details>
                    <x-kole::details :label="$x('memberSince')" :value="C::date('2024-03-12')" />
                    <x-kole::details :label="$x('activePoints')" value="1.240" />
                    <x-kole::details :label="$x('redeemedPoints')" value="800" />
                </div>
            </x-kole::card>
        </div>
        <x-kole::card :title="$x('enrolledCourses')" no-body-padding>
            <x-kole::table :label="$x('enrolledCourses')">
                <x-slot:header>
                    <th scope="col">{{ $x('course') }}</th>
                    <th scope="col">{{ $x('batchLabel') }}</th>
                    <th scope="col">{{ $x('statusLabel') }}</th>
                    <th scope="col" class="is-right">{{ $x('amountPaid') }}</th>
                </x-slot:header>
                @foreach (array_slice(C::ENROLLMENTS, 0, 5) as $e)
                    <tr>
                        <td class="is-featured">{{ C::course($e) }}</td>
                        <td>{{ $x('batch', ['n' => $e['batch']]) }}</td>
                        <td>
                            @if (($e['badge'] ?? null) === 'awaitingPayment')
                                <x-kole::status :label="$x('awaitingPayment')" severity="warning" />
                            @elseif ($e['done'] >= $e['total'])
                                <x-kole::status :label="$x('statusDone')" severity="success" />
                            @else
                                <x-kole::status :label="$x('statusActive')" severity="info" />
                            @endif
                        </td>
                        <td class="is-right">{{ Format::currency(isset($e['badge']) ? 0 : $e['hours'] * 9.9) }}</td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>
        <x-kole::card :title="$x('acceptedTerms')" no-body-padding>
            <x-kole::table :label="$x('acceptedTerms')">
                <x-slot:header>
                    <th scope="col" {!! Css::attr(['width' => '6rem']) !!}>{{ $x('version') }}</th>
                    <th scope="col">{{ $x('termsTitle') }}</th>
                    <th scope="col">{{ $x('acceptedAt') }}</th>
                    <th scope="col">{{ $x('statusLabel') }}</th>
                </x-slot:header>
                @foreach ($terms as $r)
                    <tr>
                        <td>{{ $r['version'] }}</td>
                        <td class="is-featured">{{ $x('termsTitle') }}</td>
                        <td>{{ C::date($r['at']) }}</td>
                        <td><x-kole::status :label="$r['current'] ? $x('current') : $x('previousVersion')" :severity="$r['current'] ? 'success' : 'neutral'" /></td>
                    </tr>
                @endforeach
            </x-kole::table>
        </x-kole::card>
    </div>
</x-clms.layout>
