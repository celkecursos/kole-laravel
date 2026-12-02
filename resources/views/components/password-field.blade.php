{{--
    Password with a show/hide button and a Caps Lock warning. Never comes back
    filled after a validation error.

    <x-kole::password-field name="password" label="Senha" required autocomplete="new-password" />

    `strength`: meter + validation by `policy` (sign-up / password change, not login):
    <x-kole::password-field name="password" strength :policy="['min' => 10, 'requireUppercase' => true, 'requireDigit' => true, 'requireSymbol' => true]" autocomplete="new-password" />
    `match`: id of the field this one must equal (confirmation); `matchMessage` overrides the text.
--}}
@props([
    'name' => 'password',
    'label' => __('kole::messages.login.password'),
    'id' => null,
    'tooltip' => null,
    'error' => null,
    'required' => false,
    'revealable' => true,
    'strength' => false,
    'policy' => ['min' => 8],
    'match' => null,
    'matchMessage' => null,
    'bag' => 'default',
])
@php
    $id = \Celke\Kole\Field::id($id, $name);
    $messageId = $id.'-msg';
    $error ??= \Celke\Kole\Field::error($name, $bag);
    $disabled = (bool) $attributes->get('disabled');
    $input = $attributes->except(['class'])->class(['kl-input', 'kl-input--bare'])->merge([
        'id' => $id,
        'type' => 'password',
        'name' => \Celke\Kole\Field::attributeName($name),
        'autocomplete' => 'current-password',
        'required' => $required,
        'aria-required' => $required ? 'true' : null,
        'aria-invalid' => $error ? 'true' : null,
        'aria-describedby' => ($error || $tooltip) ? $messageId : null,
        'data-kl-capslock' => true,
        'data-kl-policy' => $strength ? json_encode((array) $policy + ['min' => 8]) : null,
        'data-kl-match' => $match,
        'data-kl-match-message' => $match ? ($matchMessage ?? __('kole::blade.password.mismatch')) : null,
    ]);
@endphp
<div {{ $attributes->only('class')->class(['kl-password']) }}>
    <x-kole::field :label="$label" :for="$id" :message-id="$messageId" :tooltip="$tooltip" :error="$error" :required="$required">
        <div @class(['kl-ctl-frame', 'kl-field-frame', 'is-invalid' => $error, 'is-disabled' => $disabled])>
            <input {{ $input }}>
            @if ($revealable && ! $disabled)
                <button type="button" class="kl-ctl-suffix" data-kl-password-reveal aria-label="{{ __('kole::messages.password.show') }}" aria-pressed="false" aria-controls="{{ $id }}">
                    <span data-kl-password-icon="mostrar">{!! \Celke\Kole\Icons::svg('eye') !!}</span>
                    <span data-kl-password-icon="ocultar" hidden>{!! \Celke\Kole\Icons::svg('eye-off') !!}</span>
                </button>
            @endif
        </div>
        <x-slot:after>
            <span class="kl-field-msg kl-field-msg--warning" data-kl-caps-warning hidden>{!! \Celke\Kole\Icons::svg('triangle-alert') !!}<span>{{ __('kole::messages.password.capsLock') }}</span></span>
        </x-slot:after>
    </x-kole::field>
    @if ($strength)
        <div class="kl-password-strength" data-level="empty" aria-live="polite" data-kl-strength="{{ $id }}">
            <div class="kl-password-bars" aria-hidden="true">
                @for ($n = 1; $n <= 4; $n++)
                    <span class="kl-password-bar"></span>
                @endfor
            </div>
            <span class="kl-password-level" hidden></span>
        </div>
    @endif
</div>
