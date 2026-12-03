{{-- A plan (kole-react's PricingCard): name, description, price, currency (R$), period, items, `featured` (+ `accentLabel`), slot `action`. --}}
@props(['name' => '', 'description' => null, 'price' => '', 'currency' => 'R$', 'period' => null, 'items' => [], 'featured' => false, 'accentLabel' => null])
<article {{ $attributes->class(['kl-pricing', 'kl-pricing--accent' => $featured]) }}>
    @if ($featured)
        <span class="kl-pricing-badge">{{ $accentLabel ?? __('kole::messages.site.mostPopular') }}</span>
    @endif
    <div>
        <h3 class="kl-pricing-name">{{ $name }}</h3>
        @if ($description)
            <p class="kl-pricing-desc">{{ $description }}</p>
        @endif
    </div>
    <div class="kl-pricing-price">
        <span class="kl-pricing-currency">{{ $currency }}</span>
        <span class="kl-pricing-value">{{ $price }}</span>
        @if ($period)
            <span class="kl-pricing-period">{{ $period }}</span>
        @endif
    </div>
    <ul class="kl-pricing-items">
        @foreach ($items as $i)
            <li>{!! \Celke\Kole\Icons::svg('check', 'kl-pricing-check') !!}<span>{{ $i }}</span></li>
        @endforeach
    </ul>
    @isset($action)
        <div class="kl-pricing-action">{{ $action }}</div>
    @endisset
</article>
