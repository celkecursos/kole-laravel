<?php

namespace Celke\Kole\Navegacao;

use Celke\Kole\Url;
use Closure;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;

/**
 * Menu da sidebar, no mesmo formato do `nav` do kole-react:
 *
 *     [
 *         ['itens' => [['rotulo' => 'Painel', 'icone' => 'house', 'route' => 'dashboard']]],
 *         ['rotulo' => 'Cadastros', 'itens' => [
 *             ['rotulo' => 'Usuários', 'icone' => 'users', 'route' => 'users.index', 'can' => 'index-user'],
 *             ['rotulo' => 'Tabelas', 'icone' => 'table', 'filhos' => [...]],
 *         ]],
 *     ]
 *
 * Chaves do item: `rotulo`, `icone`, `rota` (URL pronta) ou `route` (nome da
 * rota, com `parametros`), `filhos`, `can` (ability do Gate: string, lista —
 * precisa de todas — ou closure), `visivel` (bool ou closure), `desabilitado`
 * e `recarregar` (só para o kole-react, ver `paraInertia`).
 *
 * Item com `route` que ainda não existe some sem erro, assim como item sem
 * permissão e grupo que fica sem filhos.
 */
class Menu
{
    /** @var list<array<string, mixed>> */
    private array $secoes;

    private ?string $rotaAtiva;

    /**
     * @param  array<int, array<string, mixed>>  $definicao  seções (ou uma lista de itens soltos)
     * @param  string|null  $rotaAtual  caminho da página (padrão: o da requisição)
     */
    public function __construct(array $definicao, ?string $rotaAtual = null)
    {
        $this->secoes = $this->normalizarSecoes($definicao);
        $this->rotaAtiva = $this->escolherAtiva($rotaAtual ?? $this->caminhoDaRequisicao());
        $this->secoes = array_map(fn (array $s) => [...$s, 'itens' => $this->marcar($s['itens'])], $this->secoes);
    }

    /** @return list<array<string, mixed>> */
    public function secoes(): array
    {
        return $this->secoes;
    }

    public function rotaAtiva(): ?string
    {
        return $this->rotaAtiva;
    }

    /**
     * Caminho até a página atual: seção › grupo(s) › item (como no kole-react).
     *
     * @return list<array{rotulo: string, rota?: string|null, icone?: string|null}>
     */
    public function caminho(): array
    {
        if ($this->rotaAtiva === null) {
            return [];
        }
        foreach ($this->secoes as $secao) {
            $pais = $secao['rotulo'] ? [['rotulo' => $secao['rotulo']]] : [];
            $achado = $this->procurar($secao['itens'], $pais);
            if ($achado !== null) {
                return $achado;
            }
        }

        return [];
    }

    /**
     * Itens folha para a busca do menu: rótulo, rota e o caminho ("Cadastros › Pessoas").
     *
     * @return list<array{rotulo: string, rota: string, icone: string|null, trilha: string}>
     */
    public function folhas(): array
    {
        $lista = [];
        $visitar = function (array $itens, array $trilha, ?string $icone) use (&$visitar, &$lista) {
            foreach ($itens as $item) {
                if ($item['desabilitado']) {
                    continue;
                }
                if ($item['filhos']) {
                    $visitar($item['filhos'], [...$trilha, $item['rotulo']], $item['icone'] ?? $icone);
                } elseif ($item['rota'] !== null) {
                    $lista[] = [
                        'rotulo' => $item['rotulo'],
                        'rota' => $item['rota'],
                        'icone' => $item['icone'] ?? $icone,
                        'trilha' => implode(' › ', $trilha),
                    ];
                }
            }
        };
        foreach ($this->secoes as $secao) {
            $visitar($secao['itens'], $secao['rotulo'] ? [$secao['rotulo']] : [], null);
        }

        return $lista;
    }

    /**
     * O menu já filtrado (rotas e permissões) no formato `SecaoNav[]` do
     * kole-react, para entregar às páginas Inertia pelo `HandleInertiaRequests::share`.
     *
     * @return list<array<string, mixed>>
     */
    public function paraInertia(): array
    {
        $limpar = function (array $itens) use (&$limpar): array {
            return array_map(function (array $item) use ($limpar) {
                $saida = ['rotulo' => $item['rotulo']];
                foreach (['icone', 'rota'] as $chave) {
                    if ($item[$chave] !== null) {
                        $saida[$chave] = $item[$chave];
                    }
                }
                if ($item['filhos']) {
                    $saida['filhos'] = $limpar($item['filhos']);
                }
                if ($item['desabilitado']) {
                    $saida['desabilitado'] = true;
                }
                if ($item['recarregar']) {
                    $saida['recarregar'] = true;
                }

                return $saida;
            }, $itens);
        };

        return array_map(
            fn (array $s) => array_filter(['rotulo' => $s['rotulo'], 'itens' => $limpar($s['itens'])], fn ($v) => $v !== null),
            $this->secoes,
        );
    }

    // ---------------------------------------------------------------------

    /** @return list<array<string, mixed>> */
    private function normalizarSecoes(array $definicao): array
    {
        // lista de itens soltos (sem `itens`) = uma seção sem rótulo
        if ($definicao !== [] && ! array_key_exists('itens', reset($definicao) ?: [])) {
            $definicao = [['itens' => $definicao]];
        }

        $secoes = [];
        foreach ($definicao as $secao) {
            if (! is_array($secao) || ! $this->visivel($secao)) {
                continue;
            }
            $itens = $this->normalizarItens($secao['itens'] ?? []);
            if ($itens !== []) {
                $secoes[] = ['rotulo' => isset($secao['rotulo']) ? (string) $secao['rotulo'] : null, 'itens' => $itens];
            }
        }

        return $secoes;
    }

    /** @return list<array<string, mixed>> */
    private function normalizarItens(array $itens): array
    {
        $saida = [];
        foreach ($itens as $item) {
            if (! is_array($item) || ! isset($item['rotulo']) || ! $this->visivel($item)) {
                continue;
            }

            $filhos = isset($item['filhos']) ? $this->normalizarItens($item['filhos']) : [];
            $grupo = isset($item['filhos']);
            if ($grupo && $filhos === []) {
                continue;
            }

            $rota = null;
            if (! $grupo) {
                if (isset($item['route'])) {
                    if (! Route::has($item['route'])) {
                        continue;
                    }
                    $rota = route($item['route'], $item['parametros'] ?? []);
                } elseif (isset($item['rota'])) {
                    $rota = (string) $item['rota'];
                }
                $rota = $rota === null ? null : Url::link($rota, '#');
            }

            $saida[] = [
                'rotulo' => (string) $item['rotulo'],
                'icone' => isset($item['icone']) ? (string) $item['icone'] : null,
                'rota' => $rota,
                'filhos' => $filhos,
                'desabilitado' => (bool) ($item['desabilitado'] ?? false),
                'recarregar' => (bool) ($item['recarregar'] ?? false),
            ];
        }

        return $saida;
    }

    private function visivel(array $no): bool
    {
        if (array_key_exists('visivel', $no)) {
            $visivel = $no['visivel'] instanceof Closure ? ($no['visivel'])() : $no['visivel'];
            if (! $visivel) {
                return false;
            }
        }
        if (! array_key_exists('can', $no) || $no['can'] === null) {
            return true;
        }
        $can = $no['can'];
        if ($can instanceof Closure) {
            return (bool) $can();
        }

        return Gate::check((array) $can);
    }

    /**
     * Só UM item fica ativo: o de rota mais específica que casa com a atual.
     * Em /pedidos/novo, "Novo pedido" ganha de "Pedidos"; em /perfil/editar
     * (fora do menu), o prefixo ainda acende "Meu perfil".
     */
    private function escolherAtiva(?string $atual): ?string
    {
        if ($atual === null) {
            return null;
        }
        $atual = '/'.trim($atual, '/');
        $melhor = null;
        $melhorTamanho = -1;
        $visitar = function (array $itens) use (&$visitar, &$melhor, &$melhorTamanho, $atual) {
            foreach ($itens as $item) {
                $caminho = Url::caminho($item['rota']);
                if ($caminho !== null && $this->casa($caminho, $atual) && strlen($caminho) > $melhorTamanho) {
                    $melhor = $item['rota'];
                    $melhorTamanho = strlen($caminho);
                }
                $visitar($item['filhos']);
            }
        };
        foreach ($this->secoes as $secao) {
            $visitar($secao['itens']);
        }

        return $melhor;
    }

    private function casa(string $caminho, string $atual): bool
    {
        return $caminho === '/' ? $atual === '/' : ($atual === $caminho || str_starts_with($atual, $caminho.'/'));
    }

    /** @return list<array<string, mixed>> */
    private function marcar(array $itens): array
    {
        return array_map(function (array $item) {
            $item['filhos'] = $this->marcar($item['filhos']);
            $item['ativo'] = $item['rota'] !== null && $item['rota'] === $this->rotaAtiva;
            $item['temAtivo'] = $this->algumAtivo($item['filhos']);

            return $item;
        }, $itens);
    }

    private function algumAtivo(array $itens): bool
    {
        foreach ($itens as $item) {
            if ($item['ativo'] || $item['temAtivo']) {
                return true;
            }
        }

        return false;
    }

    private function procurar(array $itens, array $pais): ?array
    {
        foreach ($itens as $item) {
            if ($item['ativo']) {
                return [...$pais, ['rotulo' => $item['rotulo'], 'rota' => $item['rota'], 'icone' => $item['icone']]];
            }
            if ($item['temAtivo']) {
                return $this->procurar($item['filhos'], [...$pais, ['rotulo' => $item['rotulo'], 'icone' => $item['icone']]]);
            }
        }

        return null;
    }

    private function caminhoDaRequisicao(): ?string
    {
        return app()->bound('request') ? '/'.trim(request()->path(), '/') : null;
    }
}
