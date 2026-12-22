<?php

namespace Celke\Kole\Facades;

use Celke\Kole\KoleManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static KoleManager menu(\Closure|array $menu)
 * @method static string|null currentRoute(?string $path = null)
 * @method static KoleManager usuario(\Closure|array|null $user)
 * @method static KoleManager menuUsuario(\Closure|array $items)
 * @method static KoleManager notificacoes(\Closure|array|null $notifications)
 * @method static \Celke\Kole\Navigation\Menu menuResolvido(?string $currentRoute = null, \Closure|array|null $definition = null)
 * @method static array menuParaInertia(?string $currentRoute = null)
 * @method static array|null usuarioAtual()
 * @method static array itensMenuUsuario()
 * @method static array|null listaNotificacoes()
 * @method static array marca(?array $overrides = null)
 * @method static array trilha(?\Celke\Kole\Navigation\Menu $menu = null, ?string $start = null)
 *
 * @see KoleManager
 */
class Kole extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return KoleManager::class;
    }
}
