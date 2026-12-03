{{-- Children of a menu group (any depth). $items --}}
@foreach ($items as $child)
    @if (! $child['children'])
        @include('kole::partials.nav-link', ['item' => $child, 'level' => 'sub'])
    @else
        <div @class(['kl-nav-sub-group', 'kl-sub-open' => $child['hasActive'], 'kl-has-active' => $child['hasActive']])>
            <button type="button" @class(['kl-nav-sub', 'kl-nav-sub-parent', 'kl-is-disabled' => $child['disabled']])
                    @disabled($child['disabled']) aria-expanded="{{ $child['hasActive'] ? 'true' : 'false' }}">
                <span class="kl-nav-sub-icon">{!! \Celke\Kole\Icons::svg($child['icon'] ?? 'folder') !!}</span>
                <span class="kl-nav-sub-text">{{ $child['label'] }}</span>
                {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-nav-ch kl-nav-ch--rotate') !!}
            </button>
            <div class="kl-nav-sub-grandchildren" role="group" aria-label="{{ $child['label'] }}">
                @include('kole::partials.nav-children', ['items' => $child['children']])
            </div>
        </div>
    @endif
@endforeach
