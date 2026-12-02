{{--
    "‹ November 2026 ›" (kole-react's PeriodNavigator): the arrows step month by month (or
    quarter, year, range); the label opens the shortcuts and a free range. Everything is a link
    or a GET form: the page comes back with ?period=…&from=…&until=… and the controller reads it
    with Celke\Kole\Period::fromRequest($request).

    <x-kole::period-navigator />                                   reads the current request
    <x-kole::period-navigator :value="Period::of('quarter')" prefix="sales_" />

    `prefix`: for two navigators on the same page. `shortcuts`: [['label' => …, 'period' => […]]].
    `custom`: the free range in the panel (default: yes). `url`: base address (default: the
    current one, keeping its other query parameters). `size`: the buttons' size.
--}}
@props([
    'value' => null,
    'prefix' => '',
    'shortcuts' => null,
    'custom' => true,
    'label' => null,
    'size' => 'medium',
    'url' => null,
])
@php
    $request = request();
    $value = $value ?? \Celke\Kole\Period::fromRequest($request, $prefix);
    $label ??= __('kole::messages.period.label');
    $shortcuts ??= \Celke\Kole\Period::shortcuts();
    $previous = \Celke\Kole\Period::shift($value, -1);
    $next = \Celke\Kole\Period::shift($value, 1);
    $text = \Illuminate\Support\Str::ucfirst(\Celke\Kole\Period::label($value));
    $base = $url ?? $request->url();
    $keep = \Illuminate\Support\Arr::except($request->query(), [$prefix.'period', $prefix.'from', $prefix.'until']);
    $link = fn (array $p) => $base.'?'.http_build_query($keep + \Celke\Kole\Period::query($p, $prefix));
    $type = $value['type'];
    $same = fn (array $a) => $a['type'] === $value['type'] && $a['from'] === $value['from'] && $a['until'] === $value['until'];
@endphp
<div {{ $attributes->class(['kl-period']) }} role="group" aria-label="{{ $label }}">
    <x-kole::button icon="chevron-left" appearance="outline" severity="secondary" :size="$size" :href="$link($previous)"
                    :tooltip="__('kole::messages.period.previous.'.$type)"
                    :aria-label="__('kole::messages.period.previous.'.$type).': '.\Celke\Kole\Period::label($previous)" />
    <x-kole::dropdown-menu :label="$text" icon="calendar" appearance="outline" severity="secondary" :size="$size" no-arrow align="center"
                           close-on="outside" class="kl-period-menu" :aria-label="__('kole::messages.period.choose', ['label' => $label, 'period' => $text])">
        <div class="kl-period-panel">
            <div class="kl-period-shortcuts">
                @foreach ($shortcuts as $s)
                    <a href="{{ $link($s['period']) }}" @class(['kl-period-shortcut', 'is-current' => $same($s['period'])]) @if ($same($s['period'])) aria-current="true" @endif>
                        {{ $s['label'] }}
                        <span>{{ \Celke\Kole\Period::label($s['period'], true) }}</span>
                    </a>
                @endforeach
            </div>
            @if ($custom)
                <form class="kl-period-custom" method="GET" action="{{ $base }}">
                    @foreach (\Illuminate\Support\Arr::dot($keep) as $k => $v)
                        <input type="hidden" name="{{ preg_replace('/\.([^.]+)/', '[$1]', $k) }}" value="{{ $v }}">
                    @endforeach
                    <input type="hidden" name="{{ $prefix }}period" value="custom">
                    <strong>{{ __('kole::messages.period.custom') }}</strong>
                    <div class="kl-period-dates">
                        <x-kole::date-field :name="$prefix.'from'" :id="'kl-period-'.$prefix.'from-'.\Illuminate\Support\Str::random(4)" :label="__('kole::messages.period.from')" :value="$value['from']" required />
                        <x-kole::date-field :name="$prefix.'until'" :id="'kl-period-'.$prefix.'until-'.\Illuminate\Support\Str::random(4)" :label="__('kole::messages.period.until')" :value="$value['until']" required />
                    </div>
                    <x-kole::button type="submit" :label="__('kole::messages.common.apply')" size="small" />
                </form>
            @endif
        </div>
    </x-kole::dropdown-menu>
    <x-kole::button icon="chevron-right" appearance="outline" severity="secondary" :size="$size" :href="$link($next)"
                    :tooltip="__('kole::messages.period.next.'.$type)"
                    :aria-label="__('kole::messages.period.next.'.$type).': '.\Celke\Kole\Period::label($next)" />
</div>
