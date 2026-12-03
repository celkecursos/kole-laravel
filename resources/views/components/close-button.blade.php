{{--
    The closing × with an accessible name: <x-kole::close-button data-kl-close />
    `variant="light"` for dark backgrounds · `size="small"` · `label` (default "Fechar").
--}}
@props(['variant' => 'default', 'size' => 'medium', 'label' => __('kole::messages.common.close')])
<button {{ $attributes->class(['kl-close', 'kl-close--light' => $variant === 'light', 'kl-close--small' => $size === 'small'])->merge(['type' => 'button', 'aria-label' => $label, 'title' => $label]) }}>{!! \Celke\Kole\Icons::svg('x') !!}</button>
