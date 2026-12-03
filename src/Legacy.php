<?php

namespace Celke\Kole;

use Illuminate\Contracts\Config\Repository as Config;

/**
 * Reads the 0.x (Portuguese) format of what the app hands to the package and
 * converts it to the 1.0 one: array keys (`rotulo` → `label`, `filhos` →
 * `children`…), a few values (`ok` → `success`, `escuro` → `dark`) and the keys
 * of a published config/kole.php (`marca` → `brand`…).
 *
 * The app's PHP arrays (menu, user, notifications, breadcrumb items, select
 * options) can't be migrated by a tool, so 1.0 keeps accepting the old keys.
 * The new key wins when both are present. To be removed in 2.0.
 */
class Legacy
{
    /** 0.x key => 1.0 key. */
    public const KEYS = [
        'rotulo' => 'label', 'icone' => 'icon', 'itens' => 'items', 'filhos' => 'children',
        'nome' => 'name', 'foto' => 'photo', 'cargo' => 'role', 'subtitulo' => 'subtitle', 'titulo' => 'title',
        'descricao' => 'description', 'detalhe' => 'detail', 'tempo' => 'time', 'naoLida' => 'unread',
        'destrutivo' => 'destructive', 'divisorAntes' => 'dividerBefore', 'desabilitado' => 'disabled',
        'desabilitada' => 'disabled', 'visivel' => 'visible', 'recarregar' => 'reload', 'alvo' => 'target',
        'metodo' => 'method', 'confirmar' => 'confirm', 'iniciais' => 'initials', 'parametros' => 'params',
        'sigla' => 'abbr', 'chamada' => 'callout', 'destaques' => 'highlights', 'texto' => 'text', 'tipo' => 'type',
        'valor' => 'value', 'severidade' => 'severity', 'pendencias' => 'pendingCount', 'ativo' => 'active',
        'logo' => 'logo', 'href' => 'href',
    ];

    /** 0.x value => 1.0 value (severities, theme, density). */
    public const VALUES = [
        'ok' => 'success', 'warn' => 'warning', 'err' => 'danger', 'pri' => 'primary', 'neutra' => 'neutral',
        'secundario' => 'secondary', 'destaque' => 'accent',
        'claro' => 'light', 'escuro' => 'dark', 'sistema' => 'system',
        'compacta' => 'compact', 'confortavel' => 'comfortable', 'espacosa' => 'spacious',
    ];

    /** 0.x method names => 1.0, per class (`Kole::usuario()` → `Kole::user()`…). */
    public const METHODS = [
        KoleManager::class => [
            'usuario' => 'user', 'menuUsuario' => 'userMenu', 'notificacoes' => 'notifications', 'menuResolvido' => 'resolvedMenu',
            'menuParaInertia' => 'menuForInertia', 'usuarioAtual' => 'currentUser', 'itensMenuUsuario' => 'userMenuItems',
            'listaNotificacoes' => 'notificationList', 'marca' => 'brand', 'trilha' => 'breadcrumb',
        ],
        Navigation\Menu::class => ['secoes' => 'sections', 'rotaAtiva' => 'activeRoute', 'caminho' => 'path', 'folhas' => 'leaves', 'paraInertia' => 'toInertia'],
        Icons::class => ['registrar' => 'register', 'existe' => 'exists', 'nomes' => 'names', 'redefinir' => 'reset'],
        Field::class => ['atributoNome' => 'attributeName', 'chave' => 'key', 'valor' => 'value', 'erro' => 'error', 'enviado' => 'submitted'],
        Url::class => ['imagem' => 'image', 'caminho' => 'path'],
        Scripts::class => ['tema' => 'theme', 'estrutura' => 'appShell'],
    ];

    /** 0.x class names => 1.0 (loaded on demand, only when the app uses the old name). */
    public const CLASSES = [
        'Celke\\Kole\\Icones' => Icons::class,
        'Celke\\Kole\\Campo' => Field::class,
        'Celke\\Kole\\Navegacao\\Menu' => Navigation\Menu::class,
    ];

    /** Makes the 0.x class names point to the 1.0 classes. */
    public static function registerAliases(): void
    {
        spl_autoload_register(static function (string $class): void {
            if (isset(self::CLASSES[$class])) {
                class_alias(self::CLASSES[$class], $class);
            }
        });
    }

    /** The 1.0 name of a 0.x method of `$class`, or an error like PHP's for an unknown method. */
    public static function method(string $class, string $name): string
    {
        $new = self::METHODS[$class][$name] ?? null;
        if ($new === null) {
            throw new \BadMethodCallException(sprintf('Call to undefined method %s::%s()', $class, $name));
        }

        return $new;
    }

    /** Keys whose value is a list of items in the same format (converted too). */
    private const NESTED = ['items', 'children', 'highlights', 'menu', 'actions'];

    /** Keys whose value is converted with VALUES. */
    private const VALUED = ['severity'];

    /**
     * An item (or a list of items) in the 1.0 format. `$pathKey` is where the 0.x `rota` (a
     * literal path) goes: `route` (the URL, as in kole-react) or `href` in a menu definition, where
     * `route` is a Laravel route name.
     *
     * @param  mixed  $data
     * @return mixed
     */
    public static function keys(mixed $data, string $pathKey = 'route'): mixed
    {
        if (! is_array($data)) {
            return $data;
        }
        if (array_is_list($data)) {
            return array_map(fn ($item) => self::keys($item, $pathKey), $data);
        }
        $out = [];
        foreach ($data as $key => $value) {
            $new = $key === 'rota' ? $pathKey : (is_string($key) ? (self::KEYS[$key] ?? $key) : $key);
            if ($new !== $key && array_key_exists($new, $data)) {
                continue; // the 1.0 key is there too: it wins
            }
            if (in_array($new, self::NESTED, true)) {
                $value = self::keys($value, $pathKey);
            } elseif (in_array($new, self::VALUED, true) && is_string($value)) {
                $value = self::value($value);
            }
            $out[$new] = $value;
        }

        return $out;
    }

    /** A 0.x value (`ok`, `escuro`…) in the 1.0 format. */
    public static function value(?string $value): ?string
    {
        return $value === null ? null : (self::VALUES[$value] ?? $value);
    }

    /** Copies the keys of a 0.x config/kole.php (published by the app) to the 1.0 names. */
    public static function config(Config $config): void
    {
        $kole = (array) $config->get('kole', []);
        $renames = ['marca' => 'brand', 'tema' => 'theme', 'densidade' => 'density', 'ambiente' => 'environment', 'versao' => 'version'];
        foreach ($renames as $old => $new) {
            if (! array_key_exists($old, $kole)) {
                continue;
            }
            $value = $kole[$old];
            $kole[$new] = is_array($value) ? self::keys($value) : (is_string($value) ? self::value($value) : $value);
            unset($kole[$old]);
        }
        if (isset($kole['flash']) && is_array($kole['flash'])) {
            $kole['flash'] = array_map(fn ($severity) => is_string($severity) ? self::value($severity) : $severity, $kole['flash']);
        }
        if (($kole['scripts'] ?? null) === 'arquivo') {
            $kole['scripts'] = 'file';
        }
        $config->set('kole', $kole);
    }
}
