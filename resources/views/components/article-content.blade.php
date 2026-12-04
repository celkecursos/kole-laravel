{{--
    Long text with the article typography (kole-react's ArticleContent): headings, lists, quotes, code.

    <x-kole::article-content>{!! $article->content !!}</x-kole::article-content>

    `code-blocks` (default true): kole.js turns each `pre > code` of the text into the CodeBlock
    layout (language from the `language-*` class, Copy button, scroll) and calls the app's
    highlighter (`Kole.setCodeHighlighter(fn)`; without one, `window.Prism.highlightElement` if it
    exists). The HTML stays as it was saved: without JS, the code shows as a plain `pre`.
--}}
@props(['codeBlocks' => true])
<div {{ $attributes->class(['kl-article'])->merge($codeBlocks ? ['data-kl-article-code' => true] : []) }}>{{ $slot }}@if ($codeBlocks)<template data-kl-code-bar><div class="kl-code-block-top"><span class="kl-code-block-lang"></span>@include('kole::partials.code-copy')</div><span class="kl-sr" aria-live="polite" data-kl-copy-live></span></template>@endif</div>
