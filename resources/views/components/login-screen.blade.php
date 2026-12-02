{{--
    Login screen (same as kole-react's LoginScreen), posting to the app's
    login route with CSRF. The password never comes back filled.

    <x-kole::page title="Entrar" :vite="['resources/css/app.css', 'resources/js/app.js']">
        <x-kole::login-screen :action="route('login')" :password-link="route('password.request')" remember />
    </x-kole::page>

    `identifier`: email (default), user or cpf — changes the label and the field
    (its name in `identifierName`). `variant="content"` + `intro` shows the
    intro text beside it (`intro`: tagline, title, description, highlights). Slots: `actions`
    (below the button), `footer`, `introExtra` (below the highlights, e.g. an illustration).

    Two-step verification: after the password, the app comes back with `ask-code` and the
    code dialog opens, posting `code` (6 digits) and `trust_device` to `codeAction`:
    <x-kole::login-screen :action="route('login')" :ask-code="session('login.code')" :code-action="route('login.code')" :code-error="$errors->first('code')" />
--}}
@props([
    'action' => null,
    'title' => __('kole::messages.login.title'),
    'description' => null,
    'identifier' => 'email',
    'identifierName' => null,
    'passwordName' => 'password',
    'remember' => false,
    'passwordLink' => null,
    'brand' => null,
    'variant' => 'form',
    'intro' => null,
    'environment' => null,
    'error' => null,
    // version at the foot (default: config('kole.version'), automatic); `false` hides it
    'version' => null,
    'askCode' => false,
    'codeAction' => null,
    'codeError' => null,
    'codeInstructions' => null,
    'trustDevice' => true,
])
@php
    $brand = app(\Celke\Kole\KoleManager::class)->brand(is_array($brand) ? $brand : null);
    $intro = \Celke\Kole\Legacy::keys($intro);
    $version = \Celke\Kole\Version::resolve($version);
    $withContent = $variant === 'content' && is_array($intro);
    $environment = \Celke\Kole\Legacy::keys($environment ?? config('kole.environment'));
    $environmentSeverity = in_array($environment['severity'] ?? 'danger', ['success', 'info', 'warning', 'danger', 'neutral'], true) ? ($environment['severity'] ?? 'danger') : 'danger';
    $fields = [
        'email' => ['name' => 'email', 'label' => __('kole::messages.login.email'), 'type' => 'email', 'icon' => null, 'placeholder' => __('kole::messages.login.emailPlaceholder'), 'inputmode' => 'email'],
        'cpf' => ['name' => 'cpf', 'label' => __('kole::messages.login.cpf'), 'type' => 'text', 'icon' => null, 'placeholder' => '000.000.000-00', 'inputmode' => 'numeric'],
        'user' => ['name' => 'username', 'label' => __('kole::messages.login.username'), 'type' => 'text', 'icon' => 'user', 'placeholder' => null, 'inputmode' => null],
    ];
    $field = $fields[$identifier] ?? $fields['email'];
    $identifierName ??= $field['name'];
@endphp
<div {{ $attributes->class(['kl-login', $withContent ? 'kl-login--content' : 'kl-login--form']) }}>
    <div class="kl-login-background" aria-hidden="true">
        <span class="kl-login-blob kl-login-blob--1"></span>
        <span class="kl-login-blob kl-login-blob--2"></span>
        <span class="kl-login-grid"></span>
    </div>

    <header class="kl-login-head">
        <div class="kl-login-brand">
            @if ($brand['logo'])
                <img src="{{ $brand['logo'] }}" alt="" class="kl-login-logo">
            @else
                <span class="kl-login-shield" aria-hidden="true">{!! \Celke\Kole\Icons::svg('shield') !!}</span>
            @endif
            <div>
                <div class="kl-login-name">{{ $brand['name'] }}</div>
                @if ($brand['subtitle'])
                    <div class="kl-login-sub">{{ $brand['subtitle'] }}</div>
                @endif
            </div>
            @if (! empty($environment['label']))
                <x-kole::status :label="$environment['label']" :severity="$environmentSeverity" />
            @endif
        </div>
        <button type="button" class="kl-login-theme" data-kl-theme-toggle aria-label="{{ __('kole::messages.common.darkTheme') }}" data-kl-tooltip="{{ __('kole::messages.common.darkTheme') }}">
            {!! \Celke\Kole\Icons::svg('moon', 'kl-icon-theme-light') !!}
            {!! \Celke\Kole\Icons::svg('sun', 'kl-icon-theme-dark') !!}
        </button>
    </header>

    <main class="kl-login-main">
        @if ($withContent)
            <section class="kl-login-intro" aria-label="{{ __('kole::messages.login.about') }}">
                @if (! empty($intro['tagline'] ?? $intro['callout'] ?? null))
                    <p class="kl-login-cta">{{ $intro['tagline'] ?? $intro['callout'] }}</p>
                @endif
                <h2 class="kl-login-intro-title">{{ $intro['title'] ?? '' }}</h2>
                @if (! empty($intro['description']))
                    <p class="kl-login-intro-desc">{{ $intro['description'] }}</p>
                @endif
                @if (! empty($intro['highlights']))
                    <ul class="kl-login-highlights">
                        @foreach ($intro['highlights'] as $d)
                            <li><span class="kl-login-accent-icon" aria-hidden="true">{!! \Celke\Kole\Icons::svg($d['icon'] ?? 'check') !!}</span>{{ $d['text'] ?? '' }}</li>
                        @endforeach
                    </ul>
                @endif
                @isset($introExtra)
                    <div class="kl-login-extra">{{ $introExtra }}</div>
                @endisset
            </section>
        @endif

        <section class="kl-login-card density-cozy" aria-labelledby="kl-login-title">
            <div class="kl-login-card-head">
                <span class="kl-login-stripe" aria-hidden="true"></span>
                <h1 class="kl-login-title" id="kl-login-title">{{ $title }}</h1>
                @if ($description)
                    <p class="kl-login-desc">{{ $description }}</p>
                @endif
            </div>

            @if ($error)
                <x-kole::alert severity="danger" :message="$error" />
            @endif

            <form class="kl-login-form" method="POST" @if ($action) action="{{ \Celke\Kole\Url::link($action) }}" @endif novalidate>
                @csrf
                @if ($identifier === 'cpf')
                    <x-kole::cpf-field :name="$identifierName" :label="$field['label']" autocomplete="username" required autofocus />
                @else
                    <x-kole::text-field :name="$identifierName" :label="$field['label']" :type="$field['type']" :icon="$field['icon']"
                                         :placeholder="$field['placeholder']" :inputmode="$field['inputmode']"
                                         autocomplete="username" required autofocus />
                @endif
                <div class="kl-login-password">
                    <x-kole::password-field :name="$passwordName" label="{{ __('kole::messages.login.password') }}" placeholder="••••••••" required />
                    @if ($passwordLink)
                        <div class="kl-login-link-password"><a href="{{ \Celke\Kole\Url::link($passwordLink) }}">{{ __('kole::blade.login.forgotPassword') }}</a></div>
                    @endif
                </div>
                @if ($remember)
                    <x-kole::checkbox-field name="remember" :label="__('kole::blade.login.remember')" :uncheckedValue="null" />
                @endif
                <x-kole::button type="submit" label="{{ __('kole::messages.login.signIn') }}" icon="log-in" block />
            </form>

            @isset($actions)
                <div class="kl-login-actions">{{ $actions }}</div>
            @endisset
            @isset($footer)
                <div class="kl-login-footer">{{ $footer }}</div>
            @endisset
            @if ($version)
                <p class="kl-login-footer kl-login-version"><span class="kl-sr">{{ __('kole::messages.appShell.versionSr') }}</span>{{ $version }}</p>
            @endif
        </section>
    </main>

    @if ($askCode || $codeError)
        <x-kole::dialog id="kl-login-code" :title="__('kole::messages.login.twoFactorTitle')" :subtitle="__('kole::messages.login.twoFactorSubtitle')"
                        icon="lock" size="small" open>
            <form class="kl-login-otp" id="kl-login-code-form" method="POST" @if ($codeAction) action="{{ \Celke\Kole\Url::link($codeAction) }}" @endif novalidate>
                @csrf
                <p class="kl-login-desc">{{ $codeInstructions ?? __('kole::messages.login.codeInstructions') }}</p>
                <x-kole::text-field name="code" :label="__('kole::messages.login.code')" class="kl-login-otp-field" inputmode="numeric"
                                    autocomplete="one-time-code" :data-kl-mask="json_encode(['000000'])" :error="$codeError" autofocus />
                @if ($trustDevice)
                    <x-kole::checkbox-field name="trust_device" :label="__('kole::messages.login.trustDevice')" :tooltip="__('kole::messages.login.trustDeviceHint')" :uncheckedValue="null" />
                @endif
            </form>
            <x-slot:footer>
                <x-kole::button :label="__('kole::messages.common.cancel')" severity="secondary" data-kl-close />
                <x-kole::button type="submit" form="kl-login-code-form" :label="__('kole::messages.common.confirm')" icon="check" />
            </x-slot:footer>
        </x-kole::dialog>
    @endif
</div>
<x-kole::toasts />
