{{--
    Sortable column header: link with ?sort=column&direction=asc|desc,
    keeping the URL's other filters. The controller validates the column (allowed
    list) before using it in orderBy — never pass the value straight through.
    `first-direction`: the order of the first click on this column (desc for dates and amounts).
--}}
@props(['column', 'param' => 'sort', 'directionParam' => 'direction', 'align' => null, 'firstDirection' => 'asc'])
@php
    $current = request()->query($param);
    $direction = request()->query($directionParam) === 'desc' ? 'desc' : 'asc';
    $active = $current === $column;
    $next = $active ? ($direction === 'asc' ? 'desc' : 'asc') : ($firstDirection === 'desc' ? 'desc' : 'asc');
    $url = request()->fullUrlWithQuery([$param => $column, $directionParam => $next, 'page' => null]);
    $icon = $active ? ($direction === 'asc' ? 'arrow-up-narrow-wide' : 'arrow-down-wide-narrow') : 'arrow-up-down';
@endphp
<th {{ $attributes->class(['is-center' => $align === 'center', 'is-right' => $align === 'right']) }} scope="col"
    @if ($active) aria-sort="{{ $direction === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <a class="kl-table-sort" href="{{ $url }}">
        {{ $slot }}
        {!! \Celke\Kole\Icons::svg($icon, $active ? 'is-on' : '') !!}
    </a>
</th>
