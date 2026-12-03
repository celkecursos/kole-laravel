{{-- kole-react demo/pages/Profile.tsx (ViewProfile) --}}
@php
    use Celke\Kole\Format;

    $p = fn (string $k) => t('pages.profile.texts.'.$k);
    $profile = \Workbench\App\Docs\DemoProfile::get();
    $served = 1248;
    $orders = [['PED-2026-0057', 'Mercado Bom Preço', 4870.4], ['PED-2026-0054', 'Farmácia Vida Plena', 1239.9], ['PED-2026-0049', 'Construtora Alicerce', 15320.0]];
    $activities = [['circle-check', $p('confirmedPaymentPed2026'), $p('n25MinAgo')], ['user-plus', $p('registeredCustomerPapelariaPonto'), $p('n2HAgo')], ['tag', $p('approved5DiscountPed'), 'ontem']];
@endphp
<x-layouts.demo :title="t('pages.profile.title')">
    <div class="demo-stack">
        <x-kole::page-header :title="t('pages.profile.title')" breadcrumb icon="user">
            <x-slot:actions><x-kole::button :label="$p('edit')" icon="pencil" severity="warning" href="/profile/edit" /></x-slot:actions>
        </x-kole::page-header>

        <div class="demo-profile">
            <div class="demo-profile-left">
                <x-kole::card>
                    <div class="demo-profile-id">
                        <div class="demo-profile-photo">
                            @if ($profile['photo'])
                                <x-kole::photo :name="tc($profile['name'])" :photos="$profile['photo']" size="md" zoomable />
                            @else
                                <x-kole::avatar :name="tc($profile['name'])" tone="dark" size="7.5rem" />
                            @endif
                            <a class="demo-profile-camera" href="/profile/photo" aria-label="{{ $p('editPhoto') }}" title="{{ $p('editPhoto') }}"><x-kole::icon name="camera" /></a>
                        </div>
                        <div class="demo-profile-name">
                            <h2>{{ tc($profile['name']) }}</h2>
                            @if ($profile['verified'])
                                <x-kole::status :label="$p('verified')" severity="success" icon="circle-check" />
                            @endif
                        </div>
                        <span class="demo-profile-role">{{ tc($profile['role']) }}</span>
                        <div class="demo-profile-stat">
                            <strong title="{{ $served }}">{{ Format::number($served) }}</strong>
                            <span>{{ $p('ordersHandled') }}</span>
                        </div>
                    </div>
                </x-kole::card>

                <x-kole::card>
                    <div class="demo-profile-section-title"><x-kole::icon name="user" />{{ $p('aboutMe') }}</div>
                    <div class="demo-stack-p">
                        <x-kole::details :label="$p('nickname')" :value="$profile['nickname'] ?: tc('Não informado')" layout="row" />
                        <x-kole::details :label="$p('email')" :value="$profile['email']" layout="row" />
                        <x-kole::details :label="$p('cpf')" :value="$profile['cpf'] ?: tc('Não informado')" layout="row" />
                        <x-kole::details :label="$p('photoTeam')" :value="$profile['visiblePhoto'] ? tc('Visível') : tc('Oculta')" layout="row" />
                    </div>
                </x-kole::card>
            </div>

            <div class="demo-profile-right">
                <x-kole::card>
                    <div class="demo-profile-section-title"><span class="wb-icon-primary"><x-kole::icon name="shopping-cart" /></span>{{ $p('myLatestOrders') }}</div>
                    <ul class="demo-profile-list">
                        @foreach ($orders as [$number, $customer, $total])
                            <li>
                                <x-kole::icon name="file" />
                                <span class="wb-flex-1"><a href="/orders" class="demo-profile-list-title">{{ $number }} — {{ $customer }}</a></span>
                                <span class="demo-profile-list-sub">{{ Format::currency($total) }}</span>
                            </li>
                        @endforeach
                    </ul>
                    <div class="demo-profile-more">
                        <x-kole::button :label="$p('seeMy128Orders')" icon="list" severity="secondary" href="/orders" />
                    </div>
                </x-kole::card>

                <x-kole::card>
                    <div class="demo-profile-section-title"><span class="wb-icon-accent"><x-kole::icon name="history" /></span>{{ $p('recentActivity') }}</div>
                    <ul class="demo-profile-list">
                        @foreach ($activities as [$icon, $text, $time])
                            <li>
                                <x-kole::icon :name="$icon" />
                                <span>
                                    <span class="demo-profile-list-title">{{ tc($text) }}</span>
                                    <span class="demo-profile-list-sub">{{ $time }}</span>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </x-kole::card>
            </div>
        </div>
    </div>
</x-layouts.demo>
