@foreach ($densities as $value => [$label, $icon])
    <button type="button" @class(['kl-tb-menu-item', 'kl-active' => $value === 'comfortable'])
            data-kl-density="{{ $value }}" aria-pressed="{{ $value === 'comfortable' ? 'true' : 'false' }}">
        {!! \Celke\Kole\Icons::svg($icon) !!}
        <span>{{ $label }}</span>
        {!! \Celke\Kole\Icons::svg('check', 'kl-tb-menu-check') !!}
    </button>
@endforeach
