{{-- The tab bar of <x-kole::tabs> (same variables). --}}
<div class="kl-tabs-bar" role="tablist" aria-label="{{ $label ?? $title }}" @if ($vertical) aria-orientation="vertical" @endif>
    @foreach ($entries as $en)
        @if (isset($en['group']))
            @php
                $chosen = collect($en['tabs'])->firstWhere('value', $active);
            @endphp
            <x-kole::dropdown-menu :label="$en['group']" class="kl-tabs-group" :items="array_map(fn ($t) => [
                'id' => $t['value'], 'label' => $t['label'], 'icon' => $t['icon'] ?? null, 'disabled' => ! empty($t['disabled']),
                'active' => $t['value'] === $active, 'href' => $t['href'] ?? null, 'attributes' => ['data-kl-tab-value' => $t['value']],
            ], $en['tabs'])">
                <x-slot:trigger>
                    <button type="button" @class(['kl-tabs-tab', 'is-on' => (bool) $chosen]) aria-haspopup="menu" aria-expanded="false" data-kl-dropdown-trigger data-kl-tab-group>
                        <span class="kl-tabs-label" data-group="{{ $en['group'] }}">{{ $chosen ? $en['group'].': '.$chosen['label'] : $en['group'] }}</span>
                        {!! \Celke\Kole\Icons::svg('chevron-down', 'kl-tabs-arrow') !!}
                    </button>
                </x-slot:trigger>
            </x-kole::dropdown-menu>
        @else
            @php
                $p = $en['tab'];
                $on = $p['value'] === $active;
                $tag = ! empty($p['href']) && empty($p['disabled']) ? 'a' : 'button';
            @endphp
            <{{ $tag }} @if ($tag === 'a') href="{{ \Celke\Kole\Url::link($p['href']) }}" @else type="button" @endif role="tab"
                id="{{ $id }}-tab-{{ $p['value'] }}" aria-controls="{{ $id }}-panel-{{ $p['value'] }}" aria-selected="{{ $on ? 'true' : 'false' }}"
                @if (! empty($p['disabled'])) aria-disabled="true" @endif tabindex="{{ $on ? 0 : -1 }}" data-kl-tab-value="{{ $p['value'] }}"
                @class(['kl-tabs-tab', 'is-on' => $on, 'is-off' => ! empty($p['disabled'])])>
                @if ($variant === 'steps')
                    <span class="kl-tabs-num">{{ $en['i'] + 1 }}</span>
                @endif
                @if (! empty($p['icon']))
                    <span class="kl-tabs-icon">{!! \Celke\Kole\Icons::svg($p['icon']) !!}</span>
                @endif
                <span class="kl-tabs-label">{{ $p['label'] }}</span>
                {!! $p['badge'] ?? '' !!}
                @if (! empty($p['pendingCount']))
                    <span class="kl-tabs-pending">{{ $p['pendingCount'] }}<span class="kl-sr"> {{ trans_choice('kole::messages.tabs.pendingCount', $p['pendingCount']) }}</span></span>
                @endif
            </{{ $tag }}>
        @endif
    @endforeach
</div>
