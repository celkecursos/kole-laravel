{{-- Numbered steps or ranking (kole-react's NumberedList): items [['title', 'description', 'detail', 'href']], `size` default · compact, `label`. --}}
@props(['items' => [], 'size' => 'default', 'label' => null])
<ol {{ $attributes->class(['kl-numbered-list', 'kl-numbered-list--'.$size]) }} @if ($label) aria-label="{{ $label }}" @endif>
    @foreach ($items as $i => $item)
        <li class="kl-numbered-list-item">
            <span class="kl-numbered-list-n" aria-hidden="true">{{ $size === 'compact' ? $i + 1 : str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) }}</span>
            <span class="kl-numbered-list-text">
                @if (! empty($item['href']))
                    <a class="kl-numbered-list-title kl-numbered-list-title--link" href="{{ \Celke\Kole\Url::link($item['href']) }}">{{ $item['title'] }}</a>
                @else
                    <span class="kl-numbered-list-title">{{ $item['title'] }}</span>
                @endif
                @if (! empty($item['description']))
                    <span class="kl-numbered-list-desc">{{ $item['description'] }}</span>
                @endif
                @if (! empty($item['detail']))
                    <span class="kl-numbered-list-detail">{{ $item['detail'] }}</span>
                @endif
            </span>
        </li>
    @endforeach
</ol>
