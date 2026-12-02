<?php

namespace Celke\Kole\Navigation;

use Celke\Kole\Legacy;
use Celke\Kole\Url;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/**
 * Sidebar menu, in the same format as kole-react's `nav`:
 *
 *     [
 *         ['items' => [['label' => 'Painel', 'icon' => 'house', 'route' => 'dashboard']]],
 *         ['label' => 'Cadastros', 'items' => [
 *             ['label' => 'Usuários', 'icon' => 'users', 'route' => 'users.index', 'can' => 'index-user'],
 *             ['label' => 'Tabelas', 'icon' => 'table', 'children' => [...]],
 *         ]],
 *     ]
 *
 * Item keys: `label`, `icon`, `href` (a ready URL) or `route` (the route name,
 * with `params`), `children`, `can` (Gate ability: a string, a list — needs
 * all of them — or a closure), `visible` (bool or closure), `disabled` and
 * `reload` (only for kole-react, see `toInertia`). The 0.x keys (`rotulo`,
 * `rota`…) are read too, until 2.0.
 *
 * An item with a `route` that doesn't exist yet is dropped without error, as is
 * an item without permission and a group left with no children.
 */
class Menu
{
    /** @var list<array<string, mixed>> */
    private array $sections;

    private ?string $activeRoute;

    /**
     * @param  array<int, array<string, mixed>>  $definition  sections (or a list of loose items)
     * @param  string|null  $currentRoute  page path (default: the request's)
     */
    public function __construct(array $definition, ?string $currentRoute = null)
    {
        $this->sections = $this->normalizeSections(Legacy::keys($definition, 'href'));
        $this->activeRoute = $this->pickActive($currentRoute ?? $this->requestPath());
        $this->sections = array_map(fn (array $s) => [...$s, 'items' => $this->mark($s['items'])], $this->sections);
    }

    /** @return list<array<string, mixed>> */
    public function sections(): array
    {
        return $this->sections;
    }

    public function activeRoute(): ?string
    {
        return $this->activeRoute;
    }

    /**
     * Path to the current page: section › group(s) › item (as in kole-react).
     *
     * @return list<array{label: string, route?: string|null, icon?: string|null}>
     */
    public function path(): array
    {
        if ($this->activeRoute === null) {
            return [];
        }
        foreach ($this->sections as $section) {
            $parents = $section['label'] ? [['label' => $section['label']]] : [];
            $found = $this->find($section['items'], $parents);
            if ($found !== null) {
                return $found;
            }
        }

        return [];
    }

    /**
     * Leaf items for the menu search: label, route and the path ("Cadastros › Pessoas").
     *
     * @return list<array{label: string, route: string, icon: string|null, breadcrumb: string}>
     */
    public function leaves(): array
    {
        $list = [];
        $visit = function (array $items, array $breadcrumb, ?string $icon) use (&$visit, &$list) {
            foreach ($items as $item) {
                if ($item['disabled']) {
                    continue;
                }
                if ($item['children']) {
                    $visit($item['children'], [...$breadcrumb, $item['label']], $item['icon'] ?? $icon);
                } elseif ($item['route'] !== null) {
                    $list[] = [
                        'label' => $item['label'],
                        'route' => $item['route'],
                        'icon' => $item['icon'] ?? $icon,
                        'breadcrumb' => implode(' › ', $breadcrumb),
                    ];
                }
            }
        };
        foreach ($this->sections as $section) {
            $visit($section['items'], $section['label'] ? [$section['label']] : [], null);
        }

        return $list;
    }

    /**
     * The already filtered menu (routes and permissions) in kole-react's
     * `NavSection[]` format, to hand to the Inertia pages through `HandleInertiaRequests::share`.
     *
     * @return list<array<string, mixed>>
     */
    public function toInertia(): array
    {
        $clean = function (array $items) use (&$clean): array {
            return array_map(function (array $item) use ($clean) {
                $output = ['label' => $item['label']];
                foreach (['icon', 'route'] as $key) {
                    if ($item[$key] !== null) {
                        $output[$key] = $item[$key];
                    }
                }
                if ($item['children']) {
                    $output['children'] = $clean($item['children']);
                }
                if ($item['disabled']) {
                    $output['disabled'] = true;
                }
                if ($item['reload']) {
                    $output['reload'] = true;
                }

                return $output;
            }, $items);
        };

        return array_map(
            fn (array $s) => array_filter(['label' => $s['label'], 'items' => $clean($s['items'])], fn ($v) => $v !== null),
            $this->sections,
        );
    }

    // ---------------------------------------------------------------------

    /** @return list<array<string, mixed>> */
    private function normalizeSections(array $definition): array
    {
        // a list of loose items (no `items`) = one section with no label
        if ($definition !== [] && ! array_key_exists('items', reset($definition) ?: [])) {
            $definition = [['items' => $definition]];
        }

        $sections = [];
        foreach ($definition as $section) {
            if (! is_array($section) || ! $this->visible($section)) {
                continue;
            }
            $items = $this->normalizeItems($section['items'] ?? []);
            if ($items !== []) {
                $sections[] = ['label' => isset($section['label']) ? (string) $section['label'] : null, 'items' => $items];
            }
        }

        return $sections;
    }

    /** @return list<array<string, mixed>> */
    private function normalizeItems(array $items): array
    {
        $output = [];
        foreach ($items as $item) {
            if (! is_array($item) || ! isset($item['label']) || ! $this->visible($item)) {
                continue;
            }

            $children = isset($item['children']) ? $this->normalizeItems($item['children']) : [];
            $group = isset($item['children']);
            if ($group && $children === []) {
                continue;
            }

            $route = null;
            if (! $group) {
                if (isset($item['route'])) {
                    if (! Route::has($item['route'])) {
                        continue;
                    }
                    $route = route($item['route'], $item['params'] ?? []);
                } elseif (isset($item['href'])) {
                    $route = (string) $item['href'];
                }
                $route = $route === null ? null : Url::link($route, '#');
            }

            $output[] = [
                'label' => (string) $item['label'],
                'icon' => isset($item['icon']) ? (string) $item['icon'] : null,
                'route' => $route,
                'children' => $children,
                'disabled' => (bool) ($item['disabled'] ?? false),
                'reload' => (bool) ($item['reload'] ?? false),
            ];
        }

        return $output;
    }

    private function visible(array $node): bool
    {
        if (array_key_exists('visible', $node)) {
            $visible = $node['visible'] instanceof Closure ? ($node['visible'])() : $node['visible'];
            if (! $visible) {
                return false;
            }
        }
        if (! array_key_exists('can', $node) || $node['can'] === null) {
            return true;
        }
        $can = $node['can'];
        if ($can instanceof Closure) {
            return (bool) $can();
        }

        return Gate::check((array) $can);
    }

    /**
     * Only ONE item is active: the one with the most specific route that matches the current one.
     * On /pedidos/novo, "Novo pedido" beats "Pedidos"; on /perfil/editar
     * (outside the menu), the prefix still lights "Meu perfil".
     */
    private function pickActive(?string $current): ?string
    {
        if ($current === null) {
            return null;
        }
        $current = '/'.trim($current, '/');
        $best = null;
        $bestLength = -1;
        $visit = function (array $items) use (&$visit, &$best, &$bestLength, $current) {
            foreach ($items as $item) {
                $path = Url::path($item['route']);
                if ($path !== null && $this->matches($path, $current) && strlen($path) > $bestLength) {
                    $best = $item['route'];
                    $bestLength = strlen($path);
                }
                $visit($item['children']);
            }
        };
        foreach ($this->sections as $section) {
            $visit($section['items']);
        }

        return $best;
    }

    private function matches(string $path, string $current): bool
    {
        return $path === '/' ? $current === '/' : ($current === $path || str_starts_with($current, $path.'/'));
    }

    /** @return list<array<string, mixed>> */
    private function mark(array $items): array
    {
        return array_map(function (array $item) {
            $item['children'] = $this->mark($item['children']);
            $item['active'] = $item['route'] !== null && $item['route'] === $this->activeRoute;
            $item['hasActive'] = $this->anyActive($item['children']);

            return $item;
        }, $items);
    }

    private function anyActive(array $items): bool
    {
        foreach ($items as $item) {
            if ($item['active'] || $item['hasActive']) {
                return true;
            }
        }

        return false;
    }

    private function find(array $items, array $parents): ?array
    {
        foreach ($items as $item) {
            if ($item['active']) {
                return [...$parents, ['label' => $item['label'], 'route' => $item['route'], 'icon' => $item['icon']]];
            }
            if ($item['hasActive']) {
                return $this->find($item['children'], [...$parents, ['label' => $item['label'], 'icon' => $item['icon']]]);
            }
        }

        return null;
    }

    private function requestPath(): ?string
    {
        return app()->bound('request') ? '/'.trim(request()->path(), '/') : null;
    }

    /** 0.x method names (`secoes`, `rotaAtiva`…): same methods, until 2.0. */
    public function __call(string $name, array $arguments): mixed
    {
        return $this->{Legacy::method(static::class, $name)}(...$arguments);
    }
}
