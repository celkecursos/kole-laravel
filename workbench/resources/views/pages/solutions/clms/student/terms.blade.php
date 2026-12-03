{{-- kole-react demo/pages/solutions/clms/Student.tsx (Terms) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
@endphp
<x-clms.layout :title="$x('termsTitle')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('termsTitle')" icon="file-text" breadcrumb>{{ $x('termsVersion', ['v' => '3.0', 'date' => C::date('2026-11-05')]) }}</x-kole::page-header>
        <x-kole::card class="clms-terms">
            <x-kole::article-content>
                <p><strong>{{ $x('termsIntro') }}</strong></p>
                <ol>
                    <li>{{ $x('termsP1') }}</li>
                    <li>{{ $x('termsP2') }}</li>
                    <li>{{ $x('termsP3') }}</li>
                </ol>
            </x-kole::article-content>
            <form class="clms-form" method="POST" action="{{ url(C::url('/student/terms')) }}" novalidate>
                @csrf
                <x-kole::checkbox-field name="accept" :label="$x('acceptLabel')" required :value="C::state('termsAccepted')" :unchecked-value="false" :data-kl-required-message="$x('mustAccept')" />
                <div class="clms-form-actions">
                    <x-kole::button type="submit" :label="$x('acceptContinue')" icon="check" />
                </div>
            </form>
        </x-kole::card>
    </div>
</x-clms.layout>
