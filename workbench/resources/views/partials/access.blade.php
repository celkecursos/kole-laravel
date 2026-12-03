{{-- kole-react demo/pages/Access.tsx: sign-up, forgot password and new password, in the login's frame --}}
@php
    $x = fn (string $k) => t('pages.login.texts.'.$k);
    $heading = [
        'register' => ['title' => $x('createAccount'), 'description' => $x('createAccountDescription'), 'button' => $x('createAccount'), 'icon' => 'user-plus'],
        'forgot-password' => ['title' => $x('forgotTitle'), 'description' => $x('forgotDescription'), 'button' => $x('sendLink'), 'icon' => 'mail'],
        'reset-password' => ['title' => $x('resetTitle'), 'description' => $x('resetDescription'), 'button' => $x('savePassword'), 'icon' => 'check'],
    ][$mode];
@endphp
<x-kole::page :title="$heading['title']">
    <x-slot:head>
        <link rel="icon" href="/workbench-assets/favicon.ico">
        <link rel="stylesheet" href="/kole/css/kole.css">
        <link rel="stylesheet" href="/workbench-assets/demo.css">
        <link rel="stylesheet" href="/workbench-assets/workbench.css">
        <script type="module" src="/kole/js/kole.js"></script>
    </x-slot:head>
    <x-kole::login-screen variant="form" :title="$heading['title']" :description="$heading['description']"
                          :brand="['name' => 'Celke', 'subtitle' => t('pages.login.texts.adminPanel')]"
                          :environment="['label' => t('pages.login.texts.staging'), 'severity' => 'warning']"
                          :version="false">
        @if (session('access.sent'))
            <x-kole::alert severity="success" :message="$x('linkSent')" />
        @else
            <form class="kl-login-form" method="POST" action="{{ url('/login/'.$mode) }}" novalidate>
                @csrf
                @if ($mode === 'register')
                    <x-kole::text-field name="name" :label="$x('name')" autocomplete="name" icon="user" required autofocus />
                @endif
                <x-kole::email-field name="email" :label="$x('email')" autocomplete="email" required :autofocus="$mode !== 'register'" />
                @if ($mode !== 'forgot-password')
                    <x-kole::password-field name="password" :label="$mode === 'reset-password' ? $x('resetTitle') : $x('password')" autocomplete="new-password" strength required />
                    <x-kole::password-field name="password_confirmation" :label="$x('confirmPassword')" autocomplete="new-password" required />
                @endif
                @if ($mode === 'register')
                    <x-kole::checkbox-field name="terms" :label="$x('acceptTerms')" required :unchecked-value="false" />
                @endif
                <x-kole::button type="submit" :label="$heading['button']" :icon="$heading['icon']" block />
            </form>
        @endif
        <x-slot:actions>
            <a href="/login">{{ $mode === 'register' ? $x('alreadyHaveAccount') : $x('backToLogin') }}</a>
            @if ($mode !== 'register')
                <a href="/login/register">{{ $x('createAnAccount') }}</a>
            @endif
        </x-slot:actions>
        <x-slot:footer>Celke Kole · v1.1.0</x-slot:footer>
    </x-kole::login-screen>
</x-kole::page>
