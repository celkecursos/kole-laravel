{{-- kole-react demo/pages/solutions/clms/Student.tsx (CertificateData): the preview follows the name as it is typed (workbench.js) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
    $e = C::certificateCourse();
    $name = old('name', C::STUDENT['name']);
@endphp
<x-clms.layout :title="$x('certificateData')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('certificateData')" icon="file-text" breadcrumb>{{ $x('certificateDataText') }}</x-kole::page-header>
        <div class="clms-lessons-layout">
            <x-kole::card>
                <form class="clms-form" method="POST" action="{{ url(C::url('/student/certificate-data')) }}" novalidate>
                    @csrf
                    <x-kole::text-field name="name" :label="$x('fullName')" required :value="C::STUDENT['name']" data-wb-cert-name />
                    <x-kole::cpf-field name="cpf" :label="$x('document')" required />
                    <div class="clms-form-actions">
                        <x-kole::button :label="$x('cancel')" severity="secondary" appearance="outline" :href="C::url('/student/certificates')" />
                        <x-kole::button type="submit" :label="$x('issue')" icon="check" />
                    </div>
                </form>
            </x-kole::card>
            <x-kole::card :title="$x('preview')" class="clms-side">
                <div class="clms-cert-preview" aria-label="{{ $x('preview') }}">
                    <small>{{ $x('certificateOf') }}</small>
                    <p data-wb-cert-text="{{ $x('certifies', ['name' => '{name}', 'course' => C::course($e), 'hours' => $e['hours']]) }}">{{ $x('certifies', ['name' => $name ?: '—', 'course' => C::course($e), 'hours' => $e['hours']]) }}</p>
                    <span>{{ C::INSTRUCTOR }}</span>
                </div>
            </x-kole::card>
        </div>
    </div>
</x-clms.layout>
