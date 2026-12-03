{{--
    Navigation breadcrumb. Without `items`, it uses the path in the registered
    menu (Kole::menu): Home › section › group › page. `extras` goes at the end
    (e.g. the open record). With a single step, it doesn't show.

    <x-kole::breadcrumb :extras="[['label' => $request->number]]" />
--}}
@props([
    'items' => null,
    'extras' => [],
    'showSingle' => false,
    'separator' => 'chevron',
    'icons' => 'start',
    'appearance' => 'simple',
])
@php
    $items = [...(\Celke\Kole\Legacy::keys($items) ?? app(\Celke\Kole\KoleManager::class)->breadcrumb()), ...\Celke\Kole\Legacy::keys($extras)];
    $last = count($items) - 1;
    $parent = -1;
    for ($i = $last - 1; $i >= 0; $i--) {
        if (! empty($items[$i]['route'])) {
            $parent = $i;
            break;
        }
    }
    $separators = ['bar' => '/', 'double' => '»', 'tilde' => '~', 'dot' => '•'];
    $appearance = preg_match('/^[a-z-]+$/', (string) $appearance) ? $appearance : 'simple';
@endphp
@if ($items && (count($items) > 1 || $showSingle))
    <nav {{ $attributes->class(['kl-breadcrumb', "kl-breadcrumb--{$appearance}"]) }} aria-label="{{ __('kole::messages.breadcrumb.label') }}">
        <ol class="kl-breadcrumb-list">
            @foreach ($items as $i => $it)
                @php $withIcon = ! empty($it['icon']) && ($icons === 'all' || ($icons === 'start' && $i === 0)); @endphp
                <li @class(['kl-breadcrumb-item', 'is-parent' => $i === $parent])>
                    @if ($i > 0)
                        <span class="kl-breadcrumb-sep" aria-hidden="true">
                            @if ($separator === 'arrow')
                                {!! \Celke\Kole\Icons::svg('arrow-right') !!}
                            @elseif (isset($separators[$separator]))
                                {{ $separators[$separator] }}
                            @else
                                {!! \Celke\Kole\Icons::svg('chevron-right') !!}
                            @endif
                        </span>
                    @endif
                    @if ($i === $last)
                        <span class="kl-breadcrumb-current" aria-current="page" title="{{ $it['label'] }}">
                            @if ($withIcon){!! \Celke\Kole\Icons::svg($it['icon'], 'kl-breadcrumb-icon') !!}@endif
                            <span class="kl-breadcrumb-label">{{ $it['label'] }}</span>
                        </span>
                    @elseif (! empty($it['route']))
                        <a class="kl-breadcrumb-link" href="{{ \Celke\Kole\Url::link($it['route']) }}">
                            {!! \Celke\Kole\Icons::svg('chevron-left', 'kl-breadcrumb-back') !!}
                            @if ($withIcon){!! \Celke\Kole\Icons::svg($it['icon'], 'kl-breadcrumb-icon') !!}@endif
                            <span class="kl-breadcrumb-label">{{ $it['label'] }}</span>
                        </a>
                    @else
                        <span class="kl-breadcrumb-group" title="{{ $it['label'] }}">
                            @if ($withIcon){!! \Celke\Kole\Icons::svg($it['icon'], 'kl-breadcrumb-icon') !!}@endif
                            <span class="kl-breadcrumb-label">{{ $it['label'] }}</span>
                        </span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
