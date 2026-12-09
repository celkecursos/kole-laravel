{{-- kole-react demo/pages/solutions/exams/Candidate.tsx (NewExam, evolucao's UserPositionForm): the role comes from a server search; "+" creates a new one in a dialog --}}
@php
    use Workbench\App\Docs\DemoExams as E;
    $x = fn (string $k, array $v = []) => E::x($k, $v);
    $role = session('exams.role') ?? old('role');
    $roleErrors = $errors->getBag('role');
@endphp
<x-layouts.demo :title="$x('register')">
    <x-kole::form :title="$x('register')" icon="circle-plus" breadcrumb :action="url(E::url('/my-exams'))" :back="E::url('/my-exams')" :save-label="$x('save')">
        <x-slot:actions>
            <x-kole::button :label="$x('exam')" icon="eye" appearance="outline" severity="secondary" :href="E::url('/ranking')" />
        </x-slot:actions>
        <x-kole::form-section :legend="$x('roleSection')" icon="briefcase">
            <div class="kl-col-full exams-role-field">
                <x-kole::search-field name="role" :label="$x('role')" required :url="route('demo.exams.roles')" :min="0"
                                      :value="$role ? ['value' => $role, 'label' => $role] : null" :placeholder="$x('typeToSearch')" />
                <x-kole::button icon="plus" severity="success" :aria-label="$x('newRole')" :tooltip="$x('newRole')" data-kl-open="exams-new-role" />
            </div>
            <p class="exams-note kl-col-full">{{ $x('newExamNote', ['tender' => E::TENDER]) }}</p>
        </x-kole::form-section>
    </x-kole::form>

    <x-kole::dialog id="exams-new-role" :title="$x('register')" icon="briefcase" size="small" :open="$roleErrors->any()">
        <form id="exams-new-role-form" method="POST" action="{{ url(E::url('/roles')) }}" novalidate>
            @csrf
            <x-kole::text-field name="name" :label="$x('role')" required :placeholder="$x('roleNamePlaceholder')" bag="role" />
        </form>
        <x-slot:footer>
            <x-kole::button :label="$x('cancel')" icon="x" appearance="outline" severity="secondary" data-kl-close />
            <x-kole::button type="submit" form="exams-new-role-form" :label="$x('register')" icon="circle-plus" severity="success" />
        </x-slot:footer>
    </x-kole::dialog>
</x-layouts.demo>
