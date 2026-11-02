<?php

namespace Celke\Kole\Facades;

use Celke\Kole\KoleManager;
use Illuminate\Support\Facades\Facade;

/**
 * @method static KoleManager menu(\Closure|array $menu)
 * @method static KoleManager usuario(\Closure|array|null $usuario)
 * @method static KoleManager menuUsuario(\Closure|array $itens)
 * @method static KoleManager notificacoes(\Closure|array|null $notificacoes)
 * @method static \Celke\Kole\Navegacao\Menu menuResolvido(?string $rotaAtual = null, \Closure|array|null $definicao = null)
 * @method static array menuParaInertia(?string $rotaAtual = null)
 * @method static array|null usuarioAtual()
 * @method static array itensMenuUsuario()
 * @method static array|null listaNotificacoes()
 * @method static array marca(?array $sobrescrever = null)
 * @method static array trilha(?\Celke\Kole\Navegacao\Menu $menu = null, ?string $inicio = null)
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
