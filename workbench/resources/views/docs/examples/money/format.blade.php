@php
    $rows = [
        'Format::currency(1234.5)' => \Celke\Kole\Format::currency(1234.5),
        'Format::currency(-80)' => \Celke\Kole\Format::currency(-80),
        'Format::currency(10, sign: true)' => \Celke\Kole\Format::currency(10, sign: true),
        'Format::currency(12400, compact: true)' => \Celke\Kole\Format::currency(12400, compact: true),
        "Format::currency(99.9, currency: 'USD')" => \Celke\Kole\Format::currency(99.9, currency: 'USD'),
        'Format::percent(12.5, sign: true)' => \Celke\Kole\Format::percent(12.5, sign: true),
        "Format::parseCurrency('1.234,56')" => \Celke\Kole\Format::parseCurrency('1.234,56'),
    ];
@endphp
{{-- the same formatting in PHP (controllers, exports, e-mails) --}}
<div class="demo-util">
    @foreach ($rows as $code => $result)
        <code>{{ $code }}</code>
        <div class="demo-util-result">{{ $result }}</div>
    @endforeach
</div>
