@php
$highlighter = <<<'JS'
// app.js: only on pages with code, Prism comes from npm in a chunk of its own
if (document.querySelector('code[class*="language-"]')) {
  window.Prism = { manual: true };
  const { default: Prism } = await import('prismjs');
  await import('prismjs/components/prism-php');
  Kole.setCodeHighlighter((code) => Prism.highlightElement(code));
}
JS;
@endphp
<x-doc-page slug="code-block" :components="['code-block', 'article-content']">
    <x-slot:intro>
        <p class="doc-p">{{ t('docs.codeBlock.texts.noHighlighter') }}</p>
        <p class="doc-p">{{ t('docs.codeBlock.texts.registerOnDemand') }}</p>
        <x-kole::code-block language="js" :code="$highlighter" />
    </x-slot:intro>
</x-doc-page>
