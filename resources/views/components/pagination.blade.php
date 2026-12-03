{{--
    Laravel pagination with the kole look: <x-kole::pagination :paginator="$users" />
    Takes paginate() (with a total) and simplePaginate() (only previous/next).
    `:per-page="[10, 20, 50]"` shows the picker (?per_page=N); the controller
    limits the value (e.g. in_array) before using it.
--}}
@props([
    'paginator',
    'perPage' => null,
    'perPageParam' => 'per_page',
    'embedded' => false,
])
@php
    $withTotal = $paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator;
    $current = $paginator->currentPage();
    $size = $paginator->perPage();
    $total = $withTotal ? $paginator->total() : null;
    $last = $withTotal ? max(1, $paginator->lastPage()) : null;
    $start = $paginator->count() ? $paginator->firstItem() : 0;
    $end = $paginator->count() ? $paginator->lastItem() : 0;

    $pages = [];
    if ($withTotal) {
        if ($last <= 7) {
            $pages = range(1, $last);
        } elseif ($current <= 4) {
            $pages = [1, 2, 3, 4, 5, '…', $last];
        } elseif ($current >= $last - 3) {
            $pages = [1, '…', $last - 4, $last - 3, $last - 2, $last - 1, $last];
        } else {
            $pages = [1, '…', $current - 1, $current, $current + 1, '…', $last];
        }
    }
@endphp
<nav {{ $attributes->class(['kl-pagination', 'kl-pagination--embedded' => $embedded]) }} aria-label="{{ __('kole::messages.pagination.label') }}">
    <span class="kl-pagination-showing">
        @php $range = '<strong>'.e($start ? "{$start}–{$end}" : '0').'</strong>'; @endphp
        @if ($withTotal){!! __('kole::messages.pagination.showing', ['range' => $range, 'total' => e($total)]) !!}@else{!! __('kole::blade.pagination.showingNoTotal', ['range' => $range]) !!}@endif
    </span>
    <div class="kl-pagination-right">
        @if ($perPage)
            <form class="kl-form-inline" method="GET" action="{{ $paginator->path() }}">
                @foreach (request()->except([$perPageParam, $paginator->getPageName()]) as $key => $value)
                    @if (is_scalar($value))
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endif
                @endforeach
                <label class="kl-pagination-per">
                    {{ __('kole::messages.pagination.perPage') }}
                    <select class="kl-pagination-select" name="{{ $perPageParam }}" data-kl-submit-on-change>
                        @foreach ($perPage as $n)
                            <option value="{{ (int) $n }}" @selected((int) $n === (int) $size)>{{ (int) $n }}</option>
                        @endforeach
                    </select>
                </label>
                <noscript><button type="submit">{{ __('kole::messages.common.apply') }}</button></noscript>
            </form>
        @endif
        <div class="kl-pagination-pages">
            @if ($paginator->onFirstPage())
                <span class="kl-pagination-btn is-disabled" aria-disabled="true" aria-label="{{ __('kole::messages.pagination.previous') }}">{!! \Celke\Kole\Icons::svg('chevron-left') !!}</span>
            @else
                <a class="kl-pagination-btn" href="{{ $paginator->previousPageUrl() }}" rel="prev" aria-label="{{ __('kole::messages.pagination.previous') }}">{!! \Celke\Kole\Icons::svg('chevron-left') !!}</a>
            @endif

            @foreach ($pages as $i => $p)
                @if ($p === '…')
                    <span class="kl-pagination-btn kl-pagination-gap" aria-hidden="true">…</span>
                @elseif ($p === $current)
                    <span class="kl-pagination-btn is-on" aria-current="page">{{ $p }}</span>
                @else
                    <a class="kl-pagination-btn" href="{{ $paginator->url($p) }}">{{ $p }}</a>
                @endif
            @endforeach
            @if (! $withTotal)
                <span class="kl-pagination-btn is-on" aria-current="page">{{ $current }}</span>
            @endif

            @if ($paginator->hasMorePages())
                <a class="kl-pagination-btn" href="{{ $paginator->nextPageUrl() }}" rel="next" aria-label="{{ __('kole::messages.pagination.next') }}">{!! \Celke\Kole\Icons::svg('chevron-right') !!}</a>
            @else
                <span class="kl-pagination-btn is-disabled" aria-disabled="true" aria-label="{{ __('kole::messages.pagination.next') }}">{!! \Celke\Kole\Icons::svg('chevron-right') !!}</span>
            @endif
        </div>
    </div>
</nav>
