{{--
    Navy site footer (kole-react's SiteFooter): brand, link columns and the rights line.
    <x-kole::site-footer name="Minha Loja" description="…" :columns="[['title' => 'Empresa', 'links' => [['label' => 'Sobre', 'route' => '/sobre']]]]" copyright="© 2026 Minha Loja" />
    Slot `extra`: below the description (e.g. a newsletter appearance="row"). `social`: links on the bottom line.
--}}
@props(['name' => '', 'description' => null, 'columns' => [], 'copyright' => null, 'social' => []])
<footer {{ $attributes->class(['kl-site-footer']) }}>
    <div class="kl-site-footer-in">
        <div @class(['kl-site-footer-brand', 'kl-site-footer-brand--wide' => isset($extra)])>
            <div class="kl-site-footer-name">{{ $name }}<span class="kl-site-brand-dot">.</span></div>
            @if ($description)
                <p class="kl-site-footer-desc">{{ $description }}</p>
            @endif
            {{ $extra ?? '' }}
        </div>
        @foreach ($columns as $c)
            <nav class="kl-site-footer-col" aria-label="{{ $c['title'] }}">
                <div class="kl-site-footer-title">{{ $c['title'] }}</div>
                <ul>
                    @foreach ($c['links'] as $l)
                        <li><a class="kl-site-footer-link" href="{{ \Celke\Kole\Url::link($l['route']) }}">{{ $l['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        @endforeach
    </div>
    @if ($copyright || $social)
        <div class="kl-site-footer-base">
            <span>{{ $copyright }}</span>
            @if ($social)
                <ul class="kl-site-footer-social" aria-label="{{ __('kole::messages.site.socialMedia') }}">
                    @foreach ($social as $r)
                        <li><a class="kl-site-footer-link" href="{{ \Celke\Kole\Url::link($r['route']) }}">{{ $r['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
        </div>
    @endif
</footer>
