{{-- The account's icon in its color (kole-react's AccountIcon). --}}
@props(['account'])
<span class="fin-icon" {!! \Celke\Kole\Css::attr(['--fin-cor' => $account['color']]) !!} aria-hidden="true">{!! \Celke\Kole\Icons::svg(\Workbench\App\Docs\DemoFinance::ACCOUNT_ICON[$account['type']]) !!}</span>
