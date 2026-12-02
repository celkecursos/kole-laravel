@php $loaded = request('loaded') === '1'; @endphp
<div class="demo-stack-p">
    <x-kole::card title="Pedido PED-2026-0042" :aria-busy="$loaded ? 'false' : 'true'">
        @if (! $loaded)
            {{-- a silhouette with the same shape as the content: the page doesn't jump when the data arrives --}}
            <div class="demo-grid">
                @foreach ([0, 1, 2] as $i)
                    <div class="demo-stack-p"><x-kole::skeleton width="40%" height="0.75rem" /><x-kole::skeleton width="80%" /></div>
                @endforeach
            </div>
        @else
            <div class="demo-grid">
                <x-kole::details label="Cliente" value="Mercado Bom Preço" />
                <x-kole::details label="Entrega" value="15/11/2026" />
                <x-kole::details label="Total" value="R$ 1.250,90" />
            </div>
        @endif
    </x-kole::card>
    <div class="demo-line">
        <x-kole::button :label="$loaded ? 'Pronta' : 'Carregar os dados'" icon="refresh-cw" appearance="text" :href="$loaded ? '?' : '?loaded=1#page'" />
    </div>
</div>
