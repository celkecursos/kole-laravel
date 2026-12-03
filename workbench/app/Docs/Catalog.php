<?php

namespace Workbench\App\Docs;

use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;

/**
 * The workbench's documentation catalog: the same menu as kole-react's demo
 * (workbench/config/docs.php) and the same page texts (workbench/config/docs-pages.php).
 *
 * The structure follows kole-react's demo:
 *   docs/components/<slug>.blade.php   component page (demo/docs/pages/components/<slug>.tsx)
 *   docs/examples/<slug>/<name>.blade.php  one example (demo/docs/examples/<slug>/<Name>.tsx)
 *   docs/guides/<guide>.blade.php      guide (demo/docs/pages/<Guide>.tsx)
 *   pages/<route>.blade.php            demo page (demo/pages/…), e.g. pages/ui/alerts
 * A component or page goes into the menu only when its view exists.
 */
class Catalog
{
    /** @return array{guides: array, categories: array, sections: array} */
    public static function menuData(): array
    {
        return require dirname(__DIR__, 2).'/config/docs.php';
    }

    /** @return array{pages: array, guides: array} */
    public static function texts(): array
    {
        return require dirname(__DIR__, 2).'/config/docs-pages.php';
    }

    /** Title, summary, icon and examples of a component page (`button`, `text-field`…), in the current language. */
    public static function page(string $slug): ?array
    {
        $page = self::texts()['pages'][$slug] ?? null;
        if (! $page) {
            return null;
        }
        $key = $page['key'] ?? null;
        if ($key) {
            $page['title'] = self::translate("docs.{$key}.title", $page['title']);
            $page['summary'] = self::translate("docs.{$key}.texts.summary", $page['summary']);
            $page['examples'] = array_map(fn ($e) => ['title' => self::translate("docs.{$key}.sections.".($e['section'] ?? ''), $e['title'])] + $e, $page['examples']);
        }

        return $page;
    }

    /** Title and summary of a guide (`installation`, `loadingGuide`…), in the current language. */
    public static function guide(string $guide): array
    {
        $g = self::texts()['guides'][$guide] ?? ['title' => $guide, 'summary' => ''];

        return ['title' => self::translate("docs.{$guide}.title", $g['title']), 'summary' => self::translate("docs.{$guide}.texts.summary", $g['summary'])];
    }

    /** The demo dictionary's text for $key in the current language, or $fallback. */
    public static function translate(?string $key, ?string $fallback = ''): string
    {
        return $key && Text::has($key) ? Text::get($key) : (string) $fallback;
    }

    public static function hasComponentPage(string $slug): bool
    {
        return View::exists("docs.components.{$slug}");
    }

    /** The view of a demo route (`/ui/alerts` → `pages.ui.alerts`), or null. */
    public static function pageView(string $route): ?string
    {
        $view = 'pages.'.str_replace('/', '.', trim($route, '/'));

        return trim($route, '/') !== '' && View::exists($view) ? $view : null;
    }

    /** The example view of an id in kole-react's format (`button/Colors` → `docs.examples.button.colors`). */
    public static function exampleView(string $id): string
    {
        [$slug, $name] = explode('/', $id, 2);

        return 'docs.examples.'.$slug.'.'.Str::kebab($name);
    }

    /** Components of a category that already have a Blade page, plus the count of the missing ones. */
    public static function categories(): array
    {
        return array_map(function (array $c) {
            $c['label'] = self::translate($c['key'] ?? null, $c['label']);
            $c['items'] = array_map(function ($i) {
                $docKey = self::texts()['pages'][$i['slug']]['key'] ?? null;

                return ['label' => self::translate($i['key'] ?? null, $i['label']), 'desc' => self::translate($docKey ? "docs.{$docKey}.texts.description" : null, $i['desc'])]
                    + $i + ['ready' => self::hasComponentPage($i['slug'])];
            }, $c['items']);

            return $c;
        }, self::menuData()['categories']);
    }

    /** The sidebar menu, in the Kole::menu() format (only what exists in Blade). */
    public static function menu(): array
    {
        $data = self::menuData();
        $guides = array_values(array_filter($data['guides'], fn ($g) => View::exists('docs.guides.'.self::guideKey($g['route']))));
        $components = [];
        foreach (self::categories() as $c) {
            $children = array_values(array_map(
                fn ($i) => ['label' => $i['label'], 'href' => '/docs/components/'.$i['slug']],
                array_filter($c['items'], fn ($i) => $i['ready']),
            ));
            if ($children) {
                $components[] = ['label' => $c['label'], 'icon' => $c['icon'], 'children' => $children];
            }
        }

        $menu = [
            ['items' => [['label' => self::translate('menu.items.dashboard', 'Painel'), 'icon' => 'house', 'href' => '/']]],
            ['label' => self::translate('menu.sections.documentation', 'Documentação'), 'items' => [
                ...array_map(fn ($g) => ['label' => self::translate($g['key'] ?? null, $g['label']), 'icon' => $g['icon'], 'href' => $g['route']], $guides),
                ['label' => self::translate('menu.docs.components', 'Componentes'), 'icon' => 'layers', 'children' => [
                    ['label' => self::translate('menu.docs.all', 'Todos'), 'href' => '/docs/components'],
                    ...$components,
                ]],
            ]],
        ];
        foreach ($data['sections'] as $s) {
            if ($items = self::menuItems($s['items'])) {
                $menu[] = ['label' => self::translate($s['key'] ?? null, $s['label']), 'items' => $items];
            }
        }

        return $menu;
    }

    /** Items of a menu section that exist in Blade; a group (`children`) shows while it has some. */
    private static function menuItems(array $items): array
    {
        $out = [];
        foreach ($items as $i) {
            $item = ['label' => self::translate($i['key'] ?? null, $i['label']), 'icon' => $i['icon'] ?? null];
            if (isset($i['children'])) {
                if ($children = self::menuItems($i['children'])) {
                    $out[] = $item + ['children' => $children];
                }
            } elseif (! empty($i['route_only']) || self::pageView($i['route']) !== null) {
                $out[] = $item + ['href' => $i['route']];
            }
        }

        return $out;
    }

    /** A file of the package (`CHANGELOG.md`, `resources/views/components/button.blade.php`…). */
    public static function packagePath(string $path = ''): string
    {
        return dirname(__DIR__, 3).($path !== '' ? '/'.ltrim($path, '/') : '');
    }

    /** `/docs/loading` → `loading`. */
    public static function guideKey(string $route): string
    {
        return Str::after($route, '/docs/');
    }

    /**
     * The props of a kole component, read from its @props: name (kebab-case, as written in
     * Blade) and default value. Always in step with the component's code.
     *
     * @return list<array{name: string, default: string}>
     */
    public static function props(string $component): array
    {
        $file = dirname(__DIR__, 3)."/resources/views/components/{$component}.blade.php";
        if (! is_file($file)) {
            return [];
        }
        if (! preg_match('/@props\(\[(.*?)\]\)\s*\n/s', file_get_contents($file), $m)) {
            return [];
        }
        $out = [];
        // one prop per `'name' => default,` (or just 'name',) outside nested brackets
        $depth = 0;
        $current = '';
        foreach (str_split($m[1]) as $ch) {
            if ($ch === '[' || $ch === '(') {
                $depth++;
            } elseif ($ch === ']' || $ch === ')') {
                $depth--;
            }
            if ($ch === ',' && $depth === 0) {
                $out[] = $current;
                $current = '';
            } else {
                $current .= $ch;
            }
        }
        $out[] = $current;

        $props = [];
        foreach ($out as $piece) {
            $piece = trim(preg_replace('#//[^\n]*#', '', $piece));
            if ($piece === '') {
                continue;
            }
            if (preg_match("/^'([a-zA-Z0-9]+)'\s*=>\s*(.+)$/s", $piece, $p)) {
                $props[] = ['name' => Str::kebab($p[1]), 'default' => trim($p[2])];
            } elseif (preg_match("/^'([a-zA-Z0-9]+)'$/", $piece, $p)) {
                $props[] = ['name' => Str::kebab($p[1]), 'default' => '(obrigatória)'];
            }
        }

        return $props;
    }

    /** The comment at the top of a kole component: its usage notes. */
    public static function usage(string $component): string
    {
        $file = dirname(__DIR__, 3)."/resources/views/components/{$component}.blade.php";
        if (! is_file($file) || ! preg_match('/^\{\{--(.*?)--\}\}/s', file_get_contents($file), $m)) {
            return '';
        }

        return trim(preg_replace('/^    /m', '', $m[1]));
    }
}
