<?php

namespace Celke\Kole;

use Celke\Kole\Navegacao\Menu;
use Closure;
use Illuminate\Contracts\Config\Repository as Config;

/**
 * Registro do que é igual em todas as páginas: menu, usuário logado e menu
 * do usuário. Registre uma vez (num service provider do app) e a
 * `<x-kole::estrutura>` usa sozinha:
 *
 *     Kole::menu(fn () => [...]);
 *     Kole::menuUsuario(fn () => [['rotulo' => 'Sair', 'icone' => 'log-out', 'href' => route('logout'), 'metodo' => 'post']]);
 *
 * Guarda só as closures: o menu é montado a cada requisição (permissões e
 * rota atual mudam), então serve também para Octane.
 */
class KoleManager
{
    private Closure|array $menu = [];

    private Closure|array|null $usuario = null;

    private Closure|array $menuUsuario = [];

    private Closure|array|null $notificacoes = null;

    public function __construct(private Config $config) {}

    /** Define o menu da sidebar (lista de seções, formato do `Menu`). */
    public function menu(Closure|array $menu): static
    {
        $this->menu = $menu;

        return $this;
    }

    /**
     * Como mostrar o usuário logado na topbar: closure que recebe o usuário e
     * devolve `['nome' => …, 'cargo' => …, 'foto' => …]`. Sem ela, usa `name`.
     */
    public function usuario(Closure|array|null $usuario): static
    {
        $this->usuario = $usuario;

        return $this;
    }

    /** Itens do menu do usuário (perfil, sair…). */
    public function menuUsuario(Closure|array $itens): static
    {
        $this->menuUsuario = $itens;

        return $this;
    }

    /** Notificações do sino. Sem registrar, o sino não aparece. */
    public function notificacoes(Closure|array|null $notificacoes): static
    {
        $this->notificacoes = $notificacoes;

        return $this;
    }

    /** O menu montado para a página atual (rotas e permissões já filtradas). */
    public function menuResolvido(?string $rotaAtual = null, Closure|array|null $definicao = null): Menu
    {
        $definicao ??= $this->menu;

        return new Menu($definicao instanceof Closure ? (array) $definicao() : $definicao, $rotaAtual);
    }

    /** Atalho para o `HandleInertiaRequests::share`: o mesmo menu no formato do kole-react. */
    public function menuParaInertia(?string $rotaAtual = null): array
    {
        return $this->menuResolvido($rotaAtual)->paraInertia();
    }

    /** @return array{nome: string, cargo?: string|null, foto?: string|null, iniciais?: string|null}|null */
    public function usuarioAtual(): ?array
    {
        if (is_array($this->usuario)) {
            return $this->usuario;
        }
        $usuario = app()->bound('auth') ? auth()->user() : null;
        if ($usuario === null) {
            return null;
        }
        if ($this->usuario instanceof Closure) {
            return ($this->usuario)($usuario);
        }

        return ['nome' => (string) ($usuario->name ?? $usuario->email ?? '')];
    }

    /** @return list<array<string, mixed>> */
    public function itensMenuUsuario(): array
    {
        return array_values($this->menuUsuario instanceof Closure ? (array) ($this->menuUsuario)() : $this->menuUsuario);
    }

    /** @return list<array<string, mixed>>|null */
    public function listaNotificacoes(): ?array
    {
        if ($this->notificacoes === null) {
            return null;
        }

        return array_values($this->notificacoes instanceof Closure ? (array) ($this->notificacoes)() : $this->notificacoes);
    }

    /** @return array{nome: string, subtitulo: string|null, logo: string|null, href: string} */
    public function marca(?array $sobrescrever = null): array
    {
        $marca = [...(array) $this->config->get('kole.marca', []), ...($sobrescrever ?? [])];

        return [
            'nome' => (string) ($marca['nome'] ?? ''),
            'subtitulo' => isset($marca['subtitulo']) ? (string) $marca['subtitulo'] : null,
            'logo' => Url::imagem($marca['logo'] ?? null),
            'href' => Url::link($marca['href'] ?? '/', '/'),
        ];
    }

    /**
     * Trilha automática da página: Início › seção › grupo(s) › item do menu.
     *
     * @return list<array{rotulo: string, rota?: string|null, icone?: string|null}>
     */
    public function trilha(?Menu $menu = null, ?string $inicio = null): array
    {
        $menu ??= $this->menuResolvido();
        $primeiro = ['rotulo' => 'Início', 'rota' => $inicio ?? $this->marca()['href'], 'icone' => 'house'];
        $caminho = $menu->caminho();
        $fim = end($caminho);

        if (! $fim || Url::caminho($fim['rota'] ?? null) === Url::caminho($primeiro['rota'])) {
            return [$primeiro];
        }

        return [$primeiro, ...$caminho];
    }
}
