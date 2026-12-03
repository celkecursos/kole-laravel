{{-- kole-react demo/pages/solutions/clms/Student.tsx (Certificates) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $issued = C::state('issued');
    $list = array_filter(C::ENROLLMENTS, fn ($e) => (! isset($e['badge']) || $e['badge'] === 'free') && $e['status'] !== 'discontinued');
@endphp
<x-clms.layout :title="$x('certificates')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('certificates')" icon="file-text" breadcrumb />
        <div class="clms-grid clms-grid--cards">
            @foreach ($list as $e)
                @php
                    $done = C::doneOf($e);
                    $total = C::totalOf($e);
                    $issuedAt = $e['certificate']['issued'] ?? $issued[$e['id']] ?? null;
                    $pending = ! $issuedAt && $done >= $total;
                @endphp
                <x-kole::card class="clms-cert">
                    <span @class(['clms-cert-seal', 'is-issued' => $issuedAt]) aria-hidden="true"><x-kole::icon :name="$issuedAt ? 'circle-check' : ($pending ? 'file-text' : 'clock')" /></span>
                    <h3>{{ C::course($e) }}</h3>
                    <p class="clms-note">{{ $x('batch', ['n' => $e['batch']]) }} · {{ $x('hours', ['n' => $e['hours']]) }}</p>
                    @if ($issuedAt)
                        <x-kole::badge color="success" appearance="soft" format="pill" :label="$x('issuedAt', ['date' => C::date($issuedAt)])" />
                        <x-kole::button :label="$x('downloadCertificate')" icon="download" block :data-kl-toast="json_encode(['severity' => 'info', 'title' => $x('downloadStarted'), 'detail' => C::course($e).'.pdf'], JSON_UNESCAPED_UNICODE)" />
                    @elseif ($pending)
                        <x-kole::badge color="warning" appearance="soft" format="pill" :label="$x('pendingData')" />
                        <x-kole::button :label="$x('fillData')" icon="pencil" block :href="C::url('/student/certificate-data/'.$e['id'])" />
                    @else
                        <x-kole::progress :value="$done / $total * 100" height="xs" :label="$x('lessonsWatched', ['done' => $done, 'total' => $total])" />
                        <p class="clms-note">{{ $x('lessonsWatched', ['done' => $done, 'total' => $total]) }} · {{ $x('inProgressCert') }}</p>
                    @endif
                </x-kole::card>
            @endforeach
        </div>
    </div>
</x-clms.layout>
