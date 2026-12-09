<?php

namespace Celke\Kole;

use Celke\Kole\Navigation\Menu;
use Closure;
use Illuminate\Contracts\Config\Repository as Config;

/**
 * Registry of what is the same on every page: menu, logged-in user and user
 * menu. Register it once (in a service provider of the app) and
 * `<x-kole::app-shell>` uses it on its own:
 *
 *     Kole::menu(fn () => [...]);
 *     Kole::userMenu(fn () => [['label' => 'Sair', 'icon' => 'log-out', 'href' => route('logout'), 'method' => 'post']]);
 *
 * Keeps only the closures: the menu is built on every request (permissions and
 * the current route change), so it also works with Octane.
 */
class KoleManager
{
    private Closure|array $menu = [];

    private Closure|array|null $user = null;

    private Closure|array $userMenu = [];

    private Closure|array|null $notifications = null;

    public function __construct(private Config $config) {}

    /** Sets the sidebar menu (list of sections, in the `Menu` format). */
    public function menu(Closure|array $menu): static
    {
        $this->menu = $menu;

        return $this;
    }

    /**
     * How to show the logged-in user in the topbar: a closure that takes the user and
     * returns `['name' => …, 'role' => …, 'photo' => …]`. Without it, uses `name`.
     */
    public function user(Closure|array|null $user): static
    {
        $this->user = $user;

        return $this;
    }

    /** Items of the user menu (profile, sign out…). */
    public function userMenu(Closure|array $items): static
    {
        $this->userMenu = $items;

        return $this;
    }

    /** Bell notifications. Without registering them, the bell doesn't show. */
    public function notifications(Closure|array|null $notifications): static
    {
        $this->notifications = $notifications;

        return $this;
    }

    /**
     * Which menu item the page belongs to, when its address isn't under the item's address
     * (e.g. `/positions/7/ranking` is part of "Concursos" at `/public-tenders`): the path of that
     * item. The sidebar and the automatic breadcrumb (<x-kole::form breadcrumb>,
     * <x-kole::page-header breadcrumb>) use it instead of the request's path. Kept in the request,
     * so it doesn't leak to the next one (Octane). Without an argument, returns the current value.
     */
    public function currentRoute(?string $path = null): ?string
    {
        $request = request();
        if (func_num_args() === 0) {
            return $request->attributes->get('kole.current_route');
        }
        $request->attributes->set('kole.current_route', $path);

        return $path;
    }

    /** The menu built for the current page (routes and permissions already filtered). */
    public function resolvedMenu(?string $currentRoute = null, Closure|array|null $definition = null): Menu
    {
        $definition ??= $this->menu;
        $currentRoute ??= $this->currentRoute();

        return new Menu($definition instanceof Closure ? (array) $definition() : $definition, $currentRoute);
    }

    /** Shortcut for `HandleInertiaRequests::share`: the same menu in the kole-react format. */
    public function menuForInertia(?string $currentRoute = null): array
    {
        return $this->resolvedMenu($currentRoute)->toInertia();
    }

    /** @return array{nome: string, cargo?: string|null, foto?: string|null, iniciais?: string|null}|null */
    public function currentUser(): ?array
    {
        if (is_array($this->user)) {
            return Legacy::keys($this->user);
        }
        $user = app()->bound('auth') ? auth()->user() : null;
        if ($user === null) {
            return null;
        }
        if ($this->user instanceof Closure) {
            return Legacy::keys(($this->user)($user));
        }

        return ['name' => (string) ($user->name ?? $user->email ?? '')];
    }

    /** @return list<array<string, mixed>> */
    public function userMenuItems(): array
    {
        return Legacy::keys(array_values($this->userMenu instanceof Closure ? (array) ($this->userMenu)() : $this->userMenu));
    }

    /** @return list<array<string, mixed>>|null */
    public function notificationList(): ?array
    {
        if ($this->notifications === null) {
            return null;
        }

        return Legacy::keys(array_values($this->notifications instanceof Closure ? (array) ($this->notifications)() : $this->notifications));
    }

    /**
     * The brand (config('kole.brand') + overrides). `subtitle` "auto" = the translated default ("Admin panel").
     *
     * @return array{name: string, subtitle: string|null, logo: string|null, href: string}
     */
    public function brand(?array $overrides = null): array
    {
        $brand = [...(array) $this->config->get('kole.brand', []), ...(Legacy::keys($overrides ?? []))];

        return [
            'name' => (string) ($brand['name'] ?? ''),
            'subtitle' => match (true) {
                ! isset($brand['subtitle']) || $brand['subtitle'] === false || $brand['subtitle'] === '' => null,
                $brand['subtitle'] === 'auto' => (string) __('kole::blade.brand.subtitle'),
                default => (string) $brand['subtitle'],
            },
            'logo' => Url::image($brand['logo'] ?? null),
            'href' => Url::link($brand['href'] ?? '/', '/'),
        ];
    }

    /**
     * The page's automatic breadcrumb: Home › section › group(s) › menu item.
     *
     * @return list<array{label: string, route?: string|null, icon?: string|null}>
     */
    public function breadcrumb(?Menu $menu = null, ?string $start = null): array
    {
        $menu ??= $this->resolvedMenu();
        $first = ['label' => __('kole::messages.appShell.home'), 'route' => $start ?? $this->brand()['href'], 'icon' => 'house'];
        $path = $menu->path();
        $end = end($path);

        if (! $end || Url::path($end['route'] ?? null) === Url::path($first['route'])) {
            return [$first];
        }

        // a section, a group and its item with the same name ("Concursos" › "Concursos" ›
        // "Concursos") show once: the last one, which is the one with the link
        $path = array_values(array_filter($path, fn ($step, $i) => ! isset($path[$i + 1]) || $path[$i + 1]['label'] !== $step['label'], ARRAY_FILTER_USE_BOTH));

        return [$first, ...$path];
    }

    /** 0.x method names (`usuario`, `menuUsuario`…): same methods, until 2.0. */
    public function __call(string $name, array $arguments): mixed
    {
        return $this->{Legacy::method(static::class, $name)}(...$arguments);
    }
}
