# celke/kole-laravel

Layout e componentes **Blade** para sistemas administrativos em Laravel, com o
mesmo visual do [`@celke/kole-react`](https://github.com/celkecursos/kole-react):
sidebar recolhível, topbar com busca do menu, tema claro/escuro, densidade,
formulários ligados ao `old()` e ao `$errors`, tabela com a paginação do
Laravel, diálogos, confirmação e avisos.

- Laravel com **Blade** → este pacote (Composer).
- Laravel com **Inertia + React** → [`@celke/kole-react`](https://www.npmjs.com/package/@celke/kole-react) (npm).

Os dois desenham o mesmo HTML (classes `lp-*`) e guardam tema, densidade e
sidebar nas mesmas chaves do navegador, então um app com páginas dos dois tipos
parece um sistema só (veja [Junto com Inertia + React](#junto-com-inertia--react)).

## Instalação

```bash
composer require celke/kole-laravel
```

Requisitos: PHP 8.2+ e Laravel 12 ou 13 (o Laravel 11 saiu do suporte e o Composer recusa instalá-lo por alerta de segurança). O pacote não depende de Alpine
nem de outra biblioteca JavaScript (convive com Alpine, Livewire e HTMX). A
fonte Inter e os ícones ([Lucide](https://lucide.dev/icons)) já vêm dentro.

### CSS e JS (Vite)

O CSS e o JS ficam no próprio pacote, em `vendor/celke/kole-laravel/resources`.
O app importa de lá, sem copiar: o `composer update` traz as correções.

```css
/* resources/css/app.css — com Tailwind 4 (padrão do Laravel) */
@layer theme, base, kole, components, utilities; /* antes de tudo */
@import 'tailwindcss';
@import '../../vendor/celke/kole-laravel/resources/css/kole.css';
@import '../../vendor/celke/kole-laravel/resources/css/kole-react/tailwind.css'; /* opcional: a ponte abaixo */
```

```js
// resources/js/app.js
import '../../vendor/celke/kole-laravel/resources/js/kole.js';
```

A linha `@layer` vem antes do Tailwind: assim o kole vence o preflight
(botões e campos mantêm o estilo) e os utilitários vencem o kole
(`<x-kole::alerta class="mt-4">` funciona). A ponte `tailwind.css` faz o
`dark:` do Tailwind seguir o tema do kole e transforma os tokens em
utilitários (`bg-surface`, `text-ink`, `text-t3`, `border-border`, `bg-pri`,
`rounded-card`…).

Sem Tailwind, basta o `@import` do `kole.css`.

### Sem Vite

```bash
php artisan vendor:publish --tag=kole-assets
```

Copia CSS, JS e fontes para `public/vendor/kole`:

```html
<link rel="stylesheet" href="/vendor/kole/css/kole.css">
<script type="module" src="/vendor/kole/js/kole.js"></script>
```

Depois de atualizar o pacote, rode o comando de novo com `--force`.

## Uso

### A página e o layout

```blade
{{-- resources/views/components/layouts/app.blade.php --}}
<x-kole::pagina :titulo="$titulo ?? null" :vite="['resources/css/app.css', 'resources/js/app.js']">
    <x-kole::estrutura>
        {{ $slot }}
    </x-kole::estrutura>
</x-kole::pagina>
```

```blade
{{-- resources/views/usuarios/index.blade.php --}}
<x-layouts.app titulo="Usuários">
    <x-kole::cabecalho-pagina titulo="Usuários" icone="users" trilha>
        <x-slot:acoes>
            <x-kole::botao :href="route('users.create')" icone="plus" rotulo="Novo usuário" />
        </x-slot:acoes>
    </x-kole::cabecalho-pagina>
    …
</x-layouts.app>
```

`<x-kole::pagina>` monta o documento HTML com o script de tema no `<head>`
(antes do CSS, para quem usa o tema escuro não ver a página clara piscar). Se
você já tem o seu `<head>`, use só `<x-kole::tema-inicial />` nele.

`<x-kole::estrutura>` aceita slots `rodape`, `rodapeSidebar` e
`complementosTopbar`, e props como `:marca`, `:ambiente="['rotulo' => 'Homologação']"`,
`versao`, `acao-busca` (URL da busca global, `GET ?q=`) e
`:preferencias="false"` (esconde tema/densidade).

### Menu, usuário e notificações

Registre uma vez, num service provider do app. O menu é montado a cada
requisição (permissões e página atual mudam), então funciona também com Octane.

```php
use Celke\Kole\Facades\Kole;

public function boot(): void
{
    Kole::menu(fn () => [
        ['itens' => [['rotulo' => 'Painel', 'icone' => 'house', 'route' => 'dashboard']]],
        ['rotulo' => 'Cadastros', 'itens' => [
            ['rotulo' => 'Usuários', 'icone' => 'users', 'route' => 'users.index', 'can' => 'index-user'],
            ['rotulo' => 'Tabelas', 'icone' => 'table', 'filhos' => [
                ['rotulo' => 'Categorias', 'route' => 'categories.index'],
            ]],
        ]],
    ]);

    Kole::usuario(fn ($user) => ['nome' => $user->name, 'cargo' => $user->role?->name, 'foto' => $user->avatar_url]);

    Kole::menuUsuario(fn () => [
        ['rotulo' => 'Meu perfil', 'icone' => 'user', 'href' => route('profile.show')],
        ['rotulo' => 'Sair', 'icone' => 'log-out', 'href' => route('logout'), 'metodo' => 'post', 'destrutivo' => true, 'divisorAntes' => true],
    ]);

    // sem registrar, o sino não aparece
    Kole::notificacoes(fn () => auth()->user()?->unreadNotifications->map(fn ($n) => [
        'titulo' => $n->data['titulo'], 'tempo' => $n->created_at->diffForHumans(), 'naoLida' => true, 'href' => $n->data['url'],
    ])->all() ?? []);
}
```

Chaves do item do menu:

| Chave | O que faz |
|---|---|
| `rotulo` | Texto do item (obrigatório). |
| `icone` | Nome do ícone do [Lucide](https://lucide.dev/icons). |
| `route` + `parametros` | Nome da rota. **Se a rota ainda não existe, o item some sem erro.** |
| `rota` | URL pronta (no lugar de `route`). |
| `filhos` | Itens do grupo. Grupo sem filhos visíveis some. |
| `can` | Ability do Gate (string, lista — precisa de todas — ou closure). Sem permissão, some. |
| `visivel` | `bool` ou closure. |
| `desabilitado` | Mostra apagado, sem link. |
| `recarregar` | Só para o kole-react (página fora do Inertia). Veja abaixo. |

O item ativo é o de rota mais específica que casa com a página atual (em
`/pedidos/novo`, "Novo pedido" ganha de "Pedidos"; em `/pedidos/12/editar`,
fora do menu, o prefixo ainda acende "Pedidos"). O grupo do item ativo já vem
aberto, e a trilha (`trilha` no cabeçalho) sai do mesmo caminho:
Início › Cadastros › Tabelas › Categorias.

Itens do menu do usuário: `rotulo`, `icone`, `href`, `metodo` (`post`,
`delete`… viram `<form>` com CSRF), `destrutivo`, `divisorAntes`, `alvo`
(`_blank`) e `confirmar` (mensagem de confirmação).

### Formulários

```blade
<x-kole::form titulo="Editar usuário" icone="user" :action="route('users.update', $user)" metodo="put"
              :voltar="route('users.index')" :identidade="'#'.$user->id" trilha>
    <x-kole::form-secao legenda="Dados pessoais" icone="user">
        <x-kole::campo-texto nome="name" rotulo="Nome" :valor="$user->name" obrigatorio class="lp-col-2" />
        <x-kole::campo-texto nome="email" rotulo="E-mail" tipo="email" :valor="$user->email" obrigatorio class="lp-col-2" />
        <x-kole::campo-select nome="role_id" rotulo="Perfil" :opcoes="$roles->pluck('name', 'id')" :valor="$user->role_id" />
        <x-kole::campo-senha nome="password" dica="Deixe em branco para manter" autocomplete="new-password" />
        <x-kole::campo-textarea nome="bio" rotulo="Sobre" maxlength="500" class="lp-col-full" />
        <x-kole::campo-marcacao nome="active" rotulo="Usuário ativo" aparencia="chave" :valor="$user->active" />
    </x-kole::form-secao>
</x-kole::form>
```

- O `<x-kole::form>` já põe `@csrf` e `@method`, e o rodapé mostra "N campo(s) a
  corrigir" quando a validação volta com erro.
- Cada campo pega o valor do `old()` (depois de um erro) ou de `valor`, e o
  erro do `$errors`. `nome` aceita ponto: `endereco.cidade` vira
  `endereco[cidade]`.
- A senha nunca volta preenchida.
- `class` vai na moldura do campo (larguras `lp-col-2`, `lp-col-3`,
  `lp-col-full`; a grade tem 4 colunas, `:colunas` na seção muda). Os outros
  atributos (`placeholder`, `maxlength`, `autocomplete`, `disabled`…) vão no
  controle.
- O checkbox envia `0` quando desmarcado (hidden antes dele); `:desmarcado="null"` tira.
- `leitura` desabilita tudo e tira o Salvar; `arquivos` envia upload (multipart).
- Para um controle próprio, use a moldura: `<x-kole::campo rotulo="Cor" for="cor" :erro="$errors->first('cor')">…</x-kole::campo>`.

### Tabela e paginação

```blade
<x-kole::tabela rotulo="Usuários" :paginador="$users" :por-pagina="[10, 20, 50]" vazio-titulo="Nenhum usuário">
    <x-slot:cabecalho>
        <x-kole::tabela-ordenar coluna="name">Nome</x-kole::tabela-ordenar>
        <th scope="col">E-mail</th>
        <th class="lp-tbl-col-acoes" scope="col"><span class="lp-sr">Ações</span></th>
    </x-slot:cabecalho>
    @foreach ($users as $user)
        <tr>
            <td class="is-destaque">{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td class="lp-tbl-col-acoes">
                <div class="lp-tbl-acoes">
                    <x-kole::acao-linha icone="pencil" rotulo="Editar" :href="route('users.edit', $user)" />
                    <x-kole::acao-linha icone="trash-2" rotulo="Remover" severidade="err" metodo="delete"
                        :href="route('users.destroy', $user)" :confirmar="'O usuário '.$user->name.' será removido.'" />
                </div>
            </td>
        </tr>
    @endforeach
</x-kole::tabela>
```

A paginação aceita `paginate()` e `simplePaginate()`. Para usar o visual do
kole nos `->links()` do app inteiro: `Paginator::defaultView('kole::paginacao.laravel')`.

`tabela-ordenar` e `por-pagina` só montam os links (`?ordenar=name&direcao=asc`,
`?por_pagina=20`). **O controller valida os valores** antes de usar
(`in_array($coluna, ['name', 'email'])`), nunca passe o que vem da URL direto
para o `orderBy` ou para o `paginate`.

### Mensagens, confirmação e diálogos

```php
return redirect()->route('users.index')->with('sucesso', 'Usuário salvo.');
// ou: ->with('erro', ['titulo' => 'Não foi possível salvar', 'detalhe' => 'Tente de novo.'])
```

As chaves da sessão que viram aviso (toast) estão em `config('kole.flash')`
(`sucesso`, `success`, `status`, `info`, `aviso`, `warning`, `erro`, `error`).

Confirmação antes de enviar, em qualquer `<form>`, botão ou link:

```blade
<form method="POST" action="{{ route('users.destroy', $user) }}"
      data-lp-confirmar="O usuário será removido." data-lp-confirmar-titulo="Remover usuário?"
      data-lp-confirmar-rotulo="Remover" data-lp-confirmar-severidade="err">
```

Diálogo:

```blade
<x-kole::botao rotulo="Novo" icone="plus" data-lp-abrir="novo-usuario" />

<x-kole::dialogo id="novo-usuario" titulo="Novo usuário" icone="user-plus" :aberto="$errors->any()">
    <form id="form-novo" method="POST" action="{{ route('users.store') }}">@csrf …</form>
    <x-slot:rodape>
        <x-kole::botao rotulo="Cancelar" severidade="secundario" data-lp-fechar />
        <x-kole::botao type="submit" form="form-novo" rotulo="Salvar" icone="save" />
    </x-slot:rodape>
</x-kole::dialogo>
```

O diálogo prende o foco, fecha no Esc e na máscara e devolve o foco a quem
abriu. Em JavaScript: `Kole.toast({ severidade: 'ok', titulo: 'Salvo' })`,
`await Kole.confirmar({ titulo: 'Remover?', severidade: 'err' })`,
`Kole.abrirDialogo('id')`, `Kole.definirTema('escuro')`. Para HTML que chega
depois (HTMX, fetch), `Kole.iniciar(elemento)` aplica o estado inicial.

## Componentes

| Grupo | Componentes |
|---|---|
| Página | `pagina`, `tema-inicial`, `estrutura`, `cabecalho-pagina`, `trilha`, `tela-login` |
| Ações | `botao` (com `href` vira link), `acao-linha` |
| Formulário | `form`, `form-secao`, `campo`, `campo-texto`, `campo-senha`, `campo-textarea`, `campo-select`, `campo-marcacao` |
| Dados | `tabela`, `tabela-ordenar`, `paginacao`, `card`, `status`, `badge`, `avatar`, `vazio`, `icone` |
| Avisos | `alerta`, `dialogo`, `confirmacao`, `toasts` |

Os nomes e as props seguem o kole-react (`severidade`, `aparencia`, `rotulo`,
`icone`…). Diferenças do Blade: funções do React viram URLs e formulários
(`href`, `action`, `metodo`), e os campos usam `nome` + `valor` no lugar de
`valor` + `aoMudar`. Dica (tooltip) em qualquer elemento: `data-lp-dica="texto"`.

Ícones: o nome do Lucide (`icone="save"`, `icone="trash-2"`), os mesmos 117
registrados no kole-react. Para outros: `Icones::registrar(['rocket' => '<path d="…"/>'])`
com o conteúdo de dentro do `<svg>` do [lucide.dev](https://lucide.dev/icons).

## Tema e tokens

Toda cor e medida vem dos tokens do kole (variáveis CSS). Para mudar a marca,
redefina no CSS do app, que fica fora da camada `kole` e sempre vence:

```css
:root {
  --pri: #0f766e;
  --pri-ink: #115e59;
}
[data-theme='dark'] {
  --pri: #2dd4bf;
  --pri-ink: #5eead4;
}
```

Tema e densidade padrão ficam em `config/kole.php`
(`php artisan vendor:publish --tag=kole-config`), junto com a marca, a tarja de
ambiente e a versão. A pessoa troca pela topbar e a escolha fica no navegador
(`lp-preferencias`, a mesma chave do kole-react).

Regras de elemento do app (`a { color }`, `h1 { … }`) também atingem os
componentes, porque CSS fora de camada vence a camada `kole`: escope essas
regras (por exemplo, `.conteudo-artigo h1`).

## Segurança

- Todo texto passa pelo escape do Blade (`{{ }}`), inclusive rótulos do menu,
  nome do usuário, mensagens da sessão e avisos criados pelo JS
  (`textContent`, nunca `innerHTML`).
- URLs que vêm de dados (menu, perfil, notificações, logo) passam por
  `Celke\Kole\Url`: só caminhos relativos, `http(s)`, `mailto` e `tel`.
  `javascript:` e `data:` viram `#`.
- Ações que alteram dados (Sair, Remover) são `<form method="POST">` com CSRF,
  nunca link `GET`. Links com `target="_blank"` levam `rel="noopener noreferrer"`.
- Ícone só sai do registro do pacote (nome desconhecido não gera HTML).
- **CSP sem `'unsafe-inline'`**: nenhum componente usa `style` nem `on*`
  inline. Os dois scripts que rodam antes da pintura (tema e sidebar) levam o
  nonce do `Vite::useCspNonce()`; sem nonce, use `KOLE_SCRIPTS=arquivo` e
  `vendor:publish --tag=kole-assets` para carregá-los como arquivo
  (`script-src 'self'`). O JS não usa `eval`, então funciona sem
  `'unsafe-eval'`.

## Junto com Inertia + React

Num app com páginas Blade e páginas Inertia, cada página usa o layout da sua
tecnologia, com o menu definido uma vez só, aqui:

```php
// app/Http/Middleware/HandleInertiaRequests.php
public function share(Request $request): array
{
    return [...parent::share($request), 'menu' => Kole::menuParaInertia()];
}
```

`menuParaInertia()` devolve o menu já filtrado (rotas e permissões) no formato
`nav` da `Estrutura` do kole-react. Marque as páginas Blade com
`'recarregar' => true`: no React o link vira `<a>` comum e abre com recarga
completa (o `<Link>` do Inertia só serve para páginas Inertia). Tema,
densidade e sidebar recolhida usam as mesmas chaves nos dois.

## Personalizar o HTML

```bash
php artisan vendor:publish --tag=kole-views
```

Copia as views para `resources/views/vendor/kole`, e o app passa a ser dono
delas (deixa de receber as correções do pacote nesses arquivos). Prefira
personalizar pelos tokens e por CSS.

## Desenvolvimento

```bash
composer install
composer test        # PHPUnit + Orchestra Testbench
```

O CSS (`resources/css/kole-react/`) e os ícones (`resources/icones/lucide.php`)
são copiados do kole-react, que é a referência visual. Uma mudança visual nasce
lá e chega aqui com:

```bash
npm run build --prefix ../kole-react        # na pasta irmã do kole-react
node scripts/sincronizar-kole-react.mjs     # KOLE_REACT=/outro/caminho para outra pasta
```

Regras só do Blade ficam em `resources/css/blade.css`. Mudança de classe ou de
estrutura de um componente no kole-react pede o ajuste do componente Blade
correspondente.

Publicar uma versão nova: registre no [CHANGELOG](CHANGELOG.md) e crie a tag
(`git tag v0.1.1 && git push origin v0.1.1`). O Packagist lê a versão da tag;
antes da 1.0, uma versão `0.x` nova muda a aparência ou a API.

## Autor

Criado por **Cesar Szpak**.

## Licença

MIT © 2026 Celke — veja o arquivo [LICENSE](https://github.com/celkecursos/kole-laravel/blob/main/LICENSE).
