{{--
    Row of pill buttons to pick a view or a category (kole-react's PillFilter).

    <x-kole::pill-filter label="Visão" :value="request('view', 'all')" :options="[
        ['value' => 'all', 'label' => 'Todas', 'href' => '?view=all'],
        ['value' => 'pending', 'label' => 'Pendentes', 'href' => '?view=pending'],
    ]" />

    With `href` each pill is a link (the server filters); without it, a button that fires
    `kl-pill` with the value. `layout`: wrap · scroll. `align`: start · center · end.
--}}
@props(['options' => [], 'value' => null, 'label' => null, 'layout' => 'wrap', 'align' => 'start'])
<div {{ $attributes->class(['kl-pills', 'kl-pills--'.$layout, 'kl-pills--'.$align]) }} role="group" @if ($label) aria-label="{{ $label }}" @endif data-kl-pills>
    @foreach ($options as $k => $o)
        @php $o = is_array($o) ? $o : ['value' => $k, 'label' => $o]; @endphp
        @if (! empty($o['href']))
            <a class="kl-pill" href="{{ \Celke\Kole\Url::link($o['href']) }}" aria-pressed="{{ (string) $o['value'] === (string) $value ? 'true' : 'false' }}" @if ((string) $o['value'] === (string) $value) aria-current="true" @endif>{{ $o['label'] }}</a>
        @else
            <button type="button" class="kl-pill" aria-pressed="{{ (string) $o['value'] === (string) $value ? 'true' : 'false' }}" data-value="{{ $o['value'] }}">{{ $o['label'] }}</button>
        @endif
    @endforeach
</div>
