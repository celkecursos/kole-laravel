{{--
    Newsletter sign-up (kole-react's Newsletter). With `action` it POSTs `email` (CSRF) and the
    page comes back (session 'newsletter' = done, or an error on `email`); without it the email
    is checked here and `kl-subscribe` fires with it. `appearance`: card · row.
--}}
@props(['action' => null, 'title' => null, 'description' => null, 'placeholder' => null, 'buttonLabel' => null, 'successMessage' => null, 'appearance' => 'card'])
@php
    $id = 'kl-nl-'.\Illuminate\Support\Str::random(6);
    $title ??= __('kole::messages.site.newsletterTitle');
    $error = $errors->first('email');
    $done = session('newsletter');
@endphp
<form {{ $attributes->class(['kl-newsletter', 'kl-newsletter--'.$appearance]) }} @if ($action) method="POST" action="{{ \Celke\Kole\Url::link($action) }}" @endif
      novalidate aria-label="{{ $title }}" data-kl-newsletter data-invalid="{{ __('kole::messages.site.newsletterInvalid') }}" data-success="{{ $successMessage ?? __('kole::messages.site.newsletterSuccess') }}">
    @if ($action)
        @csrf
    @endif
    @if ($appearance === 'card')
        <h3 class="kl-newsletter-title">{{ $title }}</h3>
    @endif
    @if ($description)
        <p class="kl-newsletter-desc">{{ $description }}</p>
    @endif
    <div class="kl-newsletter-field">
        <label class="kl-sr" for="{{ $id }}">E-mail</label>
        <input id="{{ $id }}" name="email" class="kl-newsletter-input" type="email" autocomplete="email" maxlength="254" value="{{ old('email') }}"
               placeholder="{{ $placeholder ?? __('kole::messages.site.newsletterField') }}" @if ($error) aria-invalid="true" @endif aria-describedby="{{ $id }}-msg">
        <button type="submit" class="kl-newsletter-button">{{ $buttonLabel ?? __('kole::messages.site.newsletterButton') }}</button>
    </div>
    <p id="{{ $id }}-msg" @class(['kl-newsletter-msg', 'is-error' => $error]) role="{{ $error ? 'alert' : 'status' }}" data-kl-newsletter-msg @unless ($error || $done) hidden @endunless>{{ $error ?: ($successMessage ?? __('kole::messages.site.newsletterSuccess')) }}</p>
</form>
