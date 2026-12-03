{{--
    Code block with the language and a copy button (no syntax highlighting: the app can apply
    its own through the `language-*` class).
    <x-kole::code-block language="php" :code="$snippet" />   (or the code in the slot)
    `copyable` (default true) · `wrap-lines`: wraps long lines instead of scrolling sideways.
--}}
@props(['code' => null, 'language' => null, 'copyable' => true, 'wrapLines' => false])
@php $text = $code ?? trim((string) $slot, "\r\n"); @endphp
<div {{ $attributes->class(['kl-code-block', 'is-wrapping' => $wrapLines]) }} @if ($language) data-language="{{ $language }}" @endif>
    @if ($language || $copyable)
        <div class="kl-code-block-top">
            <span class="kl-code-block-lang">{{ $language }}</span>
            @if ($copyable)
                <x-kole::button severity="secondary" appearance="text" size="small" data-kl-copy aria-label="{{ __('kole::messages.codeBlock.copy') }}">
                    <span data-kl-copy-idle>{!! \Celke\Kole\Icons::svg('copy') !!}{{ __('kole::messages.common.copy') }}</span><span data-kl-copy-done hidden>{!! \Celke\Kole\Icons::svg('check') !!}{{ __('kole::messages.common.copied') }}</span>
                </x-kole::button>
            @endif
        </div>
    @endif
    <pre class="kl-code-block-pre" tabindex="0"><code @if ($language) class="language-{{ $language }}" @endif>{{ $text }}</code></pre>
    <span class="kl-sr" aria-live="polite" data-kl-copy-live></span>
</div>
