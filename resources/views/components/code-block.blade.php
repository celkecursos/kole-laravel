{{--
    Code block with the language and a copy button. No syntax highlighting of its own: kole.js calls
    the app's highlighter (Kole.setCodeHighlighter(fn), or window.Prism if it exists) and the
    .token.* classes get the --code-* colors of the theme.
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
                @include('kole::partials.code-copy')
            @endif
        </div>
    @endif
    <pre class="kl-code-block-pre" tabindex="0"><code @if ($language) class="language-{{ $language }}" @endif>{{ $text }}</code></pre>
    <span class="kl-sr" aria-live="polite" data-kl-copy-live></span>
</div>
