{{-- Copy button of the CodeBlock (x-kole::code-block and the code inside x-kole::article-content); kole.js copies the code --}}
<x-kole::button severity="secondary" appearance="text" size="small" data-kl-copy aria-label="{{ __('kole::messages.codeBlock.copy') }}">
    <span data-kl-copy-idle>{!! \Celke\Kole\Icons::svg('copy') !!}{{ __('kole::messages.common.copy') }}</span><span data-kl-copy-done hidden>{!! \Celke\Kole\Icons::svg('check') !!}{{ __('kole::messages.common.copied') }}</span>
</x-kole::button>
