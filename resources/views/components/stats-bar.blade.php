{{-- Big numbers of the platform (kole-react's StatsBar): items [['value' => '12', 'suffix' => 'mil', 'label' => 'lojas']], `appearance` band · cards, `label`. --}}
@props(['items' => [], 'appearance' => 'band', 'label' => null])
<div {{ $attributes->class(['kl-stats-bar', 'kl-stats-bar--'.$appearance]) }} role="list" @if ($label) aria-label="{{ $label }}" @endif>
    @if ($appearance === 'band')
        <div class="kl-stats-bar-glow" aria-hidden="true"></div>
    @endif
    @foreach ($items as $n)
        <div class="kl-stats-bar-item" role="listitem">
            <div class="kl-stats-bar-value">{{ $n['value'] }}@if (! empty($n['suffix']))<span class="kl-stats-bar-suffix">{{ $n['suffix'] }}</span>@endif</div>
            <div class="kl-stats-bar-label">{{ $n['label'] }}</div>
        </div>
    @endforeach
</div>
