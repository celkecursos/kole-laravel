{{--
    Password with a show/hide button and a Caps Lock warning. Never comes back
    filled after a validation error.

    <x-kole::password-field name="password" label="Senha" required autocomplete="new-password" />

    `strength`: meter + validation by `policy` (sign-up / password change, not login):
    <x-kole::password-field name="password" strength :policy="['min' => 10, 'requireUppercase' => true, 'requireDigit' => true, 'requireSymbol' => true]" autocomplete="new-password" />
    `requirements`: list of the `policy` rules under the field, each one lit as the person types
    (also turns on validation by `policy`). `max` limits the length; `symbols` (e.g. '#%+:$@&') says
    which symbols the server accepts and adds the "Latin alphabet only" item:
    <x-kole::password-field name="password" requirements :policy="['min' => 8, 'max' => 50, 'requireLowercase' => true,
        'requireUppercase' => true, 'requireDigit' => true, 'requireSymbol' => true, 'symbols' => '#%+:$@&']" autocomplete="new-password" />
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
    'requirements' => false,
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
    $policy = (array) $policy + ['min' => 8];
    $reqs = [];
    if ($requirements) {
        $reqs['length'] = ! empty($policy['max'])
            ? __('kole::messages.password.reqLength', ['min' => $policy['min'], 'max' => $policy['max']])
            : __('kole::messages.password.reqMin', ['min' => $policy['min']]);
        foreach (['lowercase' => 'requireLowercase', 'uppercase' => 'requireUppercase', 'digit' => 'requireDigit'] as $key => $rule) {
            if (! empty($policy[$rule])) {
                $reqs[$key] = __('kole::messages.password.req'.ucfirst($key));
            }
        }
        if (! empty($policy['requireSymbol'])) {
            $reqs['symbol'] = ! empty($policy['symbols'])
                ? __('kole::messages.password.reqSymbolOf', ['symbols' => $policy['symbols']])
                : __('kole::messages.password.reqSymbol');
        }
        if (! empty($policy['symbols'])) {
            $reqs['latin'] = __('kole::messages.password.reqLatin');
        }
    }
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
        'data-kl-policy' => $strength || $requirements ? json_encode($policy) : null,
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
    @if ($requirements)
        <ul class="kl-password-reqs" aria-label="{{ __('kole::messages.password.requirements') }}" data-kl-reqs="{{ $id }}">
            @foreach ($reqs as $key => $text)
                <li class="kl-password-req" data-kl-req="{{ $key }}">
                    <span class="kl-password-req-dot" aria-hidden="true"></span>{{ $text }}<span class="kl-sr" data-kl-req-state> ({{ __('kole::messages.password.unmet') }})</span>
                </li>
            @endforeach
        </ul>
    @endif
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
