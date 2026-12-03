{{-- kole-react demo/pages/solutions/clms/Admin.tsx (UserForm): Laravel validates (required, the passwords match) --}}
@php
    use Workbench\App\Docs\DemoClms as C;
    $x = fn (string $k, array $v = []) => C::x($k, $v);
@endphp
<x-clms.layout :title="$x('newUser')">
    <div class="demo-stack">
        <x-kole::page-header :title="$x('newUser')" icon="user" breadcrumb />
        <x-kole::card>
            <form class="clms-form clms-form--2" method="POST" action="{{ url(C::url('/admin/users')) }}" novalidate>
                <h3 class="clms-form-title">{{ $x('userData') }}</h3>
                @csrf
                <x-kole::text-field name="name" :label="$x('name')" required autofocus />
                <x-kole::email-field name="email" :label="$x('email')" required />
                <x-kole::cpf-field name="cpf" :label="$x('cpfLabel')" />
                <x-kole::text-field name="nickname" :label="$x('nickname')" />
                <x-kole::select-field name="role" :label="$x('role')" value="student" :placeholder="false"
                                      :options="array_map(fn ($r) => ['value' => $r['id'], 'label' => $x($r['key'])], C::ROLES)" />
                <span></span>
                <h3 class="clms-form-title">{{ $x('access') }}</h3>
                <x-kole::password-field name="password" id="clms-password" :label="$x('password')" required strength autocomplete="new-password" />
                <x-kole::password-field name="password_confirmation" :label="$x('confirmPassword')" required autocomplete="new-password" match="clms-password" :match-message="$x('passwordsDontMatch')" />
                <div class="clms-form-actions clms-form-full">
                    <x-kole::button :label="$x('cancel')" severity="secondary" appearance="outline" :href="C::url('/admin/users')" />
                    <x-kole::button type="submit" :label="$x('save')" icon="check" />
                </div>
            </form>
        </x-kole::card>
    </div>
</x-clms.layout>
