{{--
    Item of the topbar menus (user, development). $item:
    label, icon, href, method ('get' by default; 'post', 'delete'… become a <form> with CSRF),
    destructive, dividerBefore, target ('_blank'), confirm (confirmation message).
--}}
@php
    $method = strtoupper((string) ($item['method'] ?? 'GET'));
    $href = \Celke\Kole\Url::link($item['href'] ?? null);
    $classes = \Illuminate\Support\Arr::toCssClasses(['kl-tb-menu-item', 'kl-danger' => ! empty($item['destructive'])]);
    $newTab = ($item['target'] ?? null) === '_blank';
@endphp
@if (! empty($item['dividerBefore']))
    <div class="kl-tb-menu-ln" aria-hidden="true"></div>
@endif
@if ($method === 'GET')
    <a class="{{ $classes }}" href="{{ $href }}"
       @if ($newTab) target="_blank" rel="noopener noreferrer" @endif
       @if (! empty($item['confirm'])) data-kl-confirm="{{ $item['confirm'] }}" @endif>
        {!! \Celke\Kole\Icons::svg($item['icon'] ?? null) !!}
        <span>{{ $item['label'] }}</span>
    </a>
@else
    <form class="kl-form-inline" method="POST" action="{{ $href }}"
          @if (! empty($item['confirm'])) data-kl-confirm="{{ $item['confirm'] }}" @endif>
        @csrf
        @if ($method !== 'POST')
            @method($method)
        @endif
        <button type="submit" class="{{ $classes }}">
            {!! \Celke\Kole\Icons::svg($item['icon'] ?? null) !!}
            <span>{{ $item['label'] }}</span>
        </button>
    </form>
@endif
