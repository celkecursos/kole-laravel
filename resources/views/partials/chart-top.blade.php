{{-- Title and the "view data" button of a chart (same variables as the chart). --}}
@php
    $isEmpty = $empty ?? false;
    $m = \Celke\Kole\Chart::messages();
@endphp
<div class="kl-chart-top">
    <figcaption class="kl-chart-title">{{ $title }}</figcaption>
    @if ($viewData && ! $isEmpty)
        <button type="button" class="kl-btn kl-btn--text kl-btn--secondary kl-btn--small" aria-pressed="false" data-kl-chart-toggle
                data-chart="{{ $m['viewChart'] }}" data-data="{{ $m['viewData'] }}">
            <span data-kl-chart-icon="table">{!! \Celke\Kole\Icons::svg('table') !!}</span>
            <span data-kl-chart-icon="chart" hidden>{!! \Celke\Kole\Icons::svg('chart-column') !!}</span>
            <span class="kl-btn-label">{{ $m['viewData'] }}</span>
        </button>
    @endif
</div>
