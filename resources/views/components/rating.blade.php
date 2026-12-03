{{--
    Star (or heart) rating. With `name`, it's a form field (hidden radios: arrows, Tab and screen
    readers work); `read-only` only shows it (fractions allowed, e.g. 3.7).

    <x-kole::rating name="nota" label="Avaliação do atendimento" :value="old('nota', 4)" clearable
                    :messages="['Péssimo', 'Ruim', 'Regular', 'Bom', 'Ótimo']" />
    <x-kole::rating label="Nota do produto" :value="4.5" read-only />

    `max` (5) · `step`: 1 or 0.5 (half stars) · `icon`: star · heart · `size`: small · medium · large.

    Events: `kl-rating` (detail: { value, wait(promise) } — call wait() while saving on the server:
    the rating stays busy showing `busy-text`) and `kl-rating-hover` (the value under the pointer, or null).
    `action`: each choice is POSTed as JSON {value} (with CSRF) and the rating stays busy until the
    answer; a JSON `message` in it (text or {title, detail}) shows as a success toast.
--}}
@props([
    'name' => null,
    'value' => 0,
    'max' => 5,
    'step' => 1,
    'readOnly' => false,
    'label' => '',
    'icon' => 'star',
    'size' => 'medium',
    'messages' => [],
    'clearable' => false,
    'disabled' => false,
    'busyText' => null,
    'action' => null,
])
@php
    $value = (float) (\Celke\Kole\Field::value($name, $value) ?? 0);
    $max = max(1, (int) $max);
    $step = (float) $step === 0.5 ? 0.5 : 1.0;
    $icon = $icon === 'heart' ? 'heart' : 'star';
    $size = in_array($size, ['small', 'medium', 'large'], true) ? $size : 'medium';
    $fmt = fn ($v) => \Celke\Kole\Format::number($v, 0, 1);
    $groupName = $name ? \Celke\Kole\Field::attributeName($name) : 'kl-rating-'.\Illuminate\Support\Str::random(6);
    $message = $messages && $value > 0 ? ($messages[(int) ceil($value) - 1] ?? null) : null;
    $classes = ['kl-rating', "kl-rating--{$size}", 'kl-rating--heart' => $icon === 'heart'];
@endphp
@if ($readOnly)
    <span {{ $attributes->class($classes) }} role="img" aria-label="{{ $label }}: {{ __('kole::messages.rating.outOf', ['value' => $fmt($value), 'max' => $max]) }}">
        <span class="kl-rating-stars">
            @for ($i = 0; $i < $max; $i++)
                <span class="kl-rating-star" {!! \Celke\Kole\Css::attr(['--aval-pct' => (max(0, min(1, $value - $i)) * 100).'%']) !!} aria-hidden="true">{!! \Celke\Kole\Icons::svg($icon, 'kl-rating-background') !!}<span class="kl-rating-full">{!! \Celke\Kole\Icons::svg($icon) !!}</span></span>
            @endfor
        </span>
    </span>
@else
    <span {{ $attributes->class($classes) }} data-kl-rating="{{ $step === 0.5 ? '0.5' : '1' }}" data-kl-rating-messages="{{ json_encode(array_values((array) $messages)) }}"
          data-kl-rating-busy="{{ $busyText ?? __('kole::messages.rating.saving') }}" @if ($action) data-kl-rating-action="{{ \Celke\Kole\Url::link($action) }}" @endif>
        <span class="kl-rating-stars" role="radiogroup" aria-label="{{ $label }}">
            @for ($i = 0; $i < $max; $i++)
                <span class="kl-rating-star" {!! \Celke\Kole\Css::attr(['--aval-pct' => (max(0, min(1, $value - $i)) * 100).'%']) !!} aria-hidden="true">{!! \Celke\Kole\Icons::svg($icon, 'kl-rating-background') !!}<span class="kl-rating-full">{!! \Celke\Kole\Icons::svg($icon) !!}</span></span>
            @endfor
            <span class="kl-sr">
                <input type="radio" name="{{ $groupName }}" value="0" @checked($value <= 0) @disabled($disabled) tabindex="-1" aria-hidden="true">
                @for ($v = $step; $v <= $max; $v += $step)
                    <label><input type="radio" name="{{ $groupName }}" value="{{ $v }}" @checked(abs($value - $v) < 0.001) @disabled($disabled)>{{ __('kole::messages.rating.outOf', ['value' => $fmt($v), 'max' => $max]) }}</label>
                @endfor
            </span>
        </span>
        <span class="kl-rating-msg" data-kl-rating-msg @unless ($message) hidden @endunless>{{ $message }}</span>
        @if ($clearable)
            <button type="button" class="kl-rating-clear" data-kl-rating-clear @if ($value <= 0) hidden @endif>{{ __('kole::blade.rating.clear') }}</button>
        @endif
    </span>
@endif
