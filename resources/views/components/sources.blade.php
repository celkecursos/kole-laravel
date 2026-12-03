{{--
    Collapsible list of a message's sources/citations (kole-react's Sources).

    <x-kole::sources default-open :items="[
        ['title' => 'Política de trocas', 'detail' => 'Atualizada em 03/2026', 'excerpt' => 'O cliente tem até 7 dias…', 'href' => '/politicas/trocas'],
        ['title' => 'Manual de entregas', 'detail' => 'Seção 4.2'],
    ]" />

    Each item: title, detail (short line beside it), excerpt (shown in a few lines, with "show
    more" when it goes past them), href (the title becomes a link in a new tab).
    `label`: the button text (default "3 sources").
--}}
@props(['items' => [], 'defaultOpen' => false, 'label' => null, 'showMoreLabel' => null, 'showLessLabel' => null])
@php
    $items = array_values(array_map(fn ($i) => \Celke\Kole\Legacy::keys($i), $items instanceof \Illuminate\Support\Collection ? $items->all() : (array) $items));
    $id = 'kl-src-'.\Illuminate\Support\Str::random(6);
    $label ??= trans_choice('kole::messages.sources.count', count($items), ['n' => count($items)]);
@endphp
@if ($items)
    <div {{ $attributes->class(['kl-sources', 'is-open' => $defaultOpen]) }} data-kl-sources>
        <button type="button" class="kl-sources-trigger" aria-expanded="{{ $defaultOpen ? 'true' : 'false' }}" aria-controls="{{ $id }}" data-kl-sources-toggle>
            {!! \Celke\Kole\Icons::svg('file-text') !!}
            <span>{{ $label }}</span>
            {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-sources-arrow') !!}
        </button>
        <x-kole::collapsible :id="$id" :open="$defaultOpen">
            <ol class="kl-sources-list">
                @foreach ($items as $i => $item)
                    <li class="kl-sources-item">
                        <span class="kl-sources-num" aria-hidden="true">{{ $i + 1 }}</span>
                        <div class="kl-sources-body">
                            <div class="kl-sources-head">
                                @if (! empty($item['href']))
                                    <a class="kl-sources-title" href="{{ \Celke\Kole\Url::link($item['href']) }}" target="_blank" rel="noopener noreferrer">
                                        {{ $item['title'] ?? '' }}{!! \Celke\Kole\Icons::svg('external-link') !!}
                                    </a>
                                @else
                                    <span class="kl-sources-title">{{ $item['title'] ?? '' }}</span>
                                @endif
                                @if (! empty($item['detail']))
                                    <span class="kl-sources-detail">{{ $item['detail'] }}</span>
                                @endif
                            </div>
                            @if (! empty($item['excerpt']))
                                <div class="kl-sources-excerpt" data-kl-excerpt>{{ $item['excerpt'] }}</div>
                                <button type="button" class="kl-sources-more" aria-expanded="false" hidden data-kl-excerpt-toggle
                                        data-more="{{ $showMoreLabel ?? __('kole::messages.sources.showMore') }}"
                                        data-less="{{ $showLessLabel ?? __('kole::messages.sources.showLess') }}">{{ $showMoreLabel ?? __('kole::messages.sources.showMore') }}</button>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </x-kole::collapsible>
    </div>
@endif
