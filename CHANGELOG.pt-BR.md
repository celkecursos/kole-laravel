# Changelog

Tradução do [CHANGELOG.md](CHANGELOG.md) (o original, em inglês).

## 1.5.0

CSS do [kole-react 1.4.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md).

- `article-content`: as tabelas do texto (HTML de um editor) ganham estilo
  próprio: linha de cabeçalho nas cores `--thead-*`, linha entre as linhas, e
  uma tabela larga rola de lado em vez de alargar a coluna.
- `content-card` no formato `row` aceita o slot `media`: uma foto 16:9 numa
  primeira coluna, à esquerda do texto (em cima, no celular), com o `aside`
  ainda à direita.
- Ícones `book-open` e `newspaper`.
- `list-item`: `linkAttributes` põe atributos no `<a>` de um item com link
  (ex.: `rel="sponsored nofollow"`, `target`); os demais ficam no `<li>`.
- `search-input`: `hidden` (nome => valor) envia campos junto com a busca, como
  um filtro já aplicado (valores vazios ficam de fora); `clearable` mostra um ×
  que leva ao mesmo endereço sem o termo (os campos `hidden` ficam), sem JS
  (`clearLabel`: o nome acessível dele).
- `checkbox-field`: o slot é o rótulo, para um rótulo com links (ex.: "Aceito
  os Termos de Uso"). `label` continua valendo para texto simples.
- `section-header`: `titleId` põe um id no título (para `aria-labelledby`).
- Erros do servidor em formulários enviados por `fetch`:
  `Kole.setFieldErrors(form, errors)` recebe os `errors` de um 422 do Laravel
  (`{ email: ['…'], 'items.0.name': ['…'] }`) e mostra cada um no seu campo
  como a validação do próprio kole (moldura vermelha, `aria-invalid`, mensagem
  abaixo, que some quando a pessoa edita o campo); limpa a tentativa anterior,
  foca o primeiro campo com erro e devolve as chaves sem campo no formulário.
  `Kole.setFieldError(control, message)` faz isso para um campo (mensagem
  vazia limpa). Também funciona no `checkbox-field`.
- `tabs`: as abas com link (`href`) não aparecem mais sublinhadas.
- `form`: `plain` mantém a moldura (cabeçalho, menu lateral, seções) sem o
  `<form>`, o CSRF e o rodapé Cancelar/Salvar — para uma tela de visualizar, ou
  uma página do menu com vários formulários próprios (ou linhas com botão de
  remover). O slot `headerActions` põe botões à direita do cabeçalho. Só no
  Laravel.
- `Kole::currentRoute($path)`: o app diz a qual item do menu a página pertence
  quando o endereço dela não fica sob o do item (ex.: uma página de ranking
  que faz parte de "Concursos"). O menu lateral e o breadcrumb automático usam
  esse caminho no lugar do da requisição; fica guardado na requisição
  (Octane). Só no Laravel.
- `breadcrumb`: seção, grupo e item com o mesmo nome ("Concursos" ›
  "Concursos" › "Concursos") aparecem uma vez só, mantendo o passo com link.
- `form`: no celular, o menu lateral ocupa a largura toda (kole-react 1.4.0).
- `data-kl-tooltip`: perto da borda da tela, a dica não quebra mais palavra por
  palavra: usa a largura do texto (até 18rem) e desliza para dentro da tela,
  com a seta ainda apontando para o alvo.
- `filter-bar`: no celular, cada campo ocupa a linha inteira.

## 1.4.2

CSS do [kole-react 1.3.2](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md).

- `section-header` com o slot `action`: a ação encolhe até a largura
  disponível. Num celular, um `search-input` na ação passava da borda da tela.

## 1.4.1

CSS do [kole-react 1.3.1](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md).

- `code-block`: a regra que mantém o código no tamanho do bloco ficou mais
  específica e não depende mais da ordem do CSS (a da `message`,
  `.kl-message-content code`, podia diminuí-lo). Sem mudança visível na 1.4.0.

## 1.4.0

CSS do [kole-react 1.3.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md).

- Cores do realce de sintaxe: tokens `--code-*` (claro e escuro, 4,5:1 ou
  mais sobre `--code-bg`) para as classes `.token.*` (os nomes que o Prism
  escreve), no `code-block` e no código do `article-content`. O kole continua
  sem colorizador: `Kole.setCodeHighlighter(fn)` registra o da aplicação (ele
  recebe cada `<code>`; registrado depois, colore os blocos que já estão na
  página). Sem registro, o kole usa o `window.Prism.highlightElement` se o
  Prism estiver na página.
- `article-content`: cada `pre > code` do texto ganha o layout do
  `code-block` (linguagem pela classe `language-*`, botão Copiar, rolagem), sem
  mudar o HTML salvo; `:code-blocks="false"` desliga. Uma linha de código longa
  não alarga mais a página (o artigo encolhe com a coluna), e o `code` no meio
  de um parágrafo tem estilo próprio.
- `code-block` na impressão: sem o botão Copiar, e as linhas longas quebram.

## 1.3.0

CSS do [kole-react 1.2.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md).

- `page-header`: `back` (endereço) mostra o botão redondo de voltar (seta)
  antes do ícone, como no `<x-kole::form back>`.
- `app-shell`: nome ou e-mail longo no perfil da topbar e no cabeçalho do menu
  da conta termina com reticências (o texto inteiro fica no `title`); o botão
  do perfil tem no máximo 17rem de largura e o menu da conta, 22rem.

## 1.2.0

- Carregamento de página: quando a próxima página demora mais de 200 ms, o
  kole.js mostra o `<x-kole::loading>` bloqueante (anel girando no meio da
  tela) até ela chegar. Vale para links da mesma origem, formulários, linhas e
  cards clicáveis (`data-href`) e eventos do calendário. `data-kl-no-loading`
  desliga num link, formulário ou ancestral (use em downloads de arquivo);
  `data-kl-loading-logo` no `<html>` mostra o logo; `Kole.pageLoading.start()`
  / `.done()` para o JS da própria aplicação. Fundo claro que aparece aos
  poucos (`--kl-page-loading-backdrop`), para a tela não piscar escura entre
  as páginas. Veja README → Page loading.

## 1.1.0

Componentes para plataformas de cursos e a solução CLMS no workbench, como no
[kole-react 1.1](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md).

- `app-shell` com `footer`: a página de formulário (`<x-kole::form>`) e as
  abas da página não rolam mais a altura do rodapé quando o conteúdo é curto.
  A estrutura mede o rodapé em `--footer-h` e as páginas de altura total
  descontam.
- `login-screen`: slot `beforeSubmit`, dentro do formulário logo antes do botão
  Entrar (ex.: um captcha que só aparece depois de tentativas erradas), e slot
  `codeActions`, abaixo do código no diálogo de verificação em duas etapas
  (ex.: "Usar um código de recuperação"); `trust-device-hint` troca a dica de
  "Confiar neste dispositivo" (ex.: "por 30 dias").
- `video-player`: player de vídeo HTML5 com controles próprios (play, tempo,
  volume, velocidade, legendas, picture-in-picture e tela cheia), atalhos de
  teclado e retomada de onde parou. O fim do vídeo dispara `kl-video-ended`.
  `Kole.formatVideoTime()` formata um tempo como o player. Modo Vimeo
  (`provider="vimeo"`, ou um `src` do vimeo.com): o player do Vimeo na mesma
  moldura, com `kl-video-ended`, `kl-video-progress`, `resume-key` e
  `start-at` pelas mensagens do player (sem SDK); `Video::vimeoPlayerUrl()`
  transforma um endereço do Vimeo no do player. Cada aula escolhe se o vídeo
  vem do S3 ou do Vimeo.
- `course-card`: card de curso com imagem, progresso, badge e ação.
- `lesson-list`: módulos e aulas com duração, aula atual, aulas assistidas e
  progresso por módulo; `toggle-action` envia a marcação de "assistida".
  Dentro de uma caixa de altura fixa a lista rola e os módulos mantêm a altura.
  A `action` de uma aula põe um botão próprio no fim da linha (ex.: zerar as
  visualizações), só com ícone, com dica e os seus `attributes`.
- `qa-list`: perguntas e respostas (fórum da turma) com autor, data relativa,
  anexos e a resposta do professor em destaque. A `answerAction` própria de
  uma pergunta vence a da lista (uma rota com a pergunta no caminho),
  `answer-field` renomeia o `text` e `answer-file` permite um arquivo na
  resposta (formulário multipart).
- `password-field`: `requirements` mostra a lista das regras da `policy`
  embaixo do campo, cada item acendendo enquanto a pessoa digita. A política
  ganha `max` (tamanho máximo) e `symbols` (os símbolos que o servidor aceita;
  eles acrescentam o item "Apenas alfabeto latino" e a validação recusa outros
  caracteres).
- `video-player`: `resume-at` (segundos) retoma de uma posição guardada pela
  aplicação (ex.: por aluno e aula no banco); vence o `resume-key` do
  navegador. "Do início" dispara `kl-video-progress` com 0 segundo, para a
  aplicação poder limpar a posição.
- `dropdown-menu`, `lesson-list` e `kanban`: atributos montados no PHP (os
  `attributes` de um item, os filtros de um card) são escapados por
  `Celke\Kole\Attributes::bag()`. Antes, um valor com aspas (ex.: um
  `json_encode` num `data-*`) quebrava o atributo, porque o bag do Laravel só
  troca `"` por `\"`.
- `permission-matrix`: matriz de perfis × permissões, agrupada, com perfil
  travado e marcação do grupo inteiro; envia `permissions[role][]` e dispara
  `kl-permission-change`.
- `login-screen`:
  - `default-user` e `default-password` preenchem o formulário (contas de
    demonstração e homologação; nunca uma senha real);
  - o slot padrão troca o formulário de entrada por outro na mesma moldura
    (cadastro, esqueci a senha, nova senha);
  - `identifier="email"` usa o `email-field`;
  - `password-link-label`: texto do link "esqueci a senha".
- `progress`: `format` recebe o texto pronto (`"7/10"`) ou uma função
  `fn ($value, $max)`; também é o `aria-valuetext`.
- `checkbox-field`: `:unchecked-value="false"` tira o input escondido (com
  `null`, o `@props` do Blade volta ao padrão). Com `required`, enviar o
  formulário desmarcado mostra o erro, e `data-kl-required-message` troca o
  texto.
- `select-field`: com `required`, `data-kl-required-message` troca o texto
  mostrado quando o formulário é enviado vazio.
- `field`: sem espaço entre o rótulo e o asterisco de obrigatório, e o
  `permission-matrix` sem espaço entre o perfil e o cadeado (eles deixavam o
  rótulo e as colunas de 1 a 3 px mais largos que no kole-react).
- Ícones novos: `archive`, `archive-restore`, `volume-x`, `captions`,
  `picture-in-picture-2` e `rotate-ccw`.
- Workbench:
  - Soluções > CLMS: as 27 telas do demo do kole-react (área do aluno,
    administração, e-mail, importação e vídeos), cada uma com rotas que gravam
    na sessão e voltam com um aviso. A importação, o download do Vimeo e o
    envio ao S3 rodam no servidor e a página acompanha o progresso;
  - Site > Cursos: lista de cursos, página do curso, formulário de material
    gratuito e o curso em HTML (com e sem a contagem regressiva), com o
    course-html.css/course-html.js do kole-react.

## 1.0.0

A API passa para o inglês, junto com o
[kole-react 1.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.md):
componentes, props, valores, slots, classes CSS, atributos `data-*`, classes e
métodos PHP, chaves da config, a API do JS e as chaves do navegador. O
comportamento não muda, e o visual só muda no cabeçalho do formulário (veja
abaixo). Os textos que os componentes mostram (`Salvar`, `Buscar no sistema…`,
`Nenhum registro encontrado`) continuam em português.

**Como atualizar:** com a aplicação funcionando na 0.x, numa branch limpa,
rode na raiz da aplicação (precisa do kole-react 1.0.1 ou mais novo, o
primeiro com os nomes do kole-laravel):

```sh
npx -p @celke/kole-react@1 kole-migrate             # simulação: lista o que mudaria
npx -p @celke/kole-react@1 kole-migrate --write     # aplica (.blade.php, .css, .js, .ts)
composer require celke/kole-laravel:^1.0            # só depois
```

Depois corrija o que o script lista em "Para conferir à mão", rode os testes
da aplicação e passe pelas telas. Leia abaixo o que o script não muda.

### O que o script muda nas views

- Componentes: `pagina` → `page`, `tema-inicial` → `initial-theme`,
  `estrutura` → `app-shell`, `cabecalho-pagina` → `page-header`, `trilha` →
  `breadcrumb`, `tela-login` → `login-screen`, `botao` → `button`,
  `acao-linha` → `row-action`, `form-secao` → `form-section`, `campo` →
  `field`, `campo-texto` → `text-field`, `campo-senha` → `password-field`,
  `campo-textarea` → `textarea-field`, `campo-select` → `select-field`,
  `campo-marcacao` → `checkbox-field`, `tabela` → `table`, `tabela-ordenar` →
  `table-sort`, `paginacao` → `pagination`, `vazio` → `empty-state`, `icone` →
  `icon`, `alerta` → `alert`, `dialogo` → `dialog`, `confirmacao` →
  `confirm`. `form`, `card`, `status`, `badge`, `avatar` e `toasts` mantêm o
  nome. O prefixo `x-kole::` continua.
- Props, como no kole-react (`rotulo` → `label`, `icone` → `icon`, `titulo` →
  `title`, `severidade` → `severity`, `aparencia` → `appearance`, `nome` →
  `name`, `valor` → `value`, `obrigatorio` → `required`, `dica` → `tooltip`,
  `erro` → `error`, `opcoes` → `options`, `aberto` → `open`…), mais as que só
  existem no Blade: `metodo` → `method`, `confirmar` → `confirm`, `voltar` →
  `back`, `identidade` → `brand`, `leitura` → `read-only`, `arquivos` →
  `files`, `paginador` → `paginator`, `por-pagina` → `per-page`, `coluna` →
  `column`, `parametro` → `param`, `parametro-direcao` → `direction-param`,
  `parametro-por-pagina` → `per-page-param`, `valor-marcado` →
  `checked-value`, `desmarcado` → `unchecked-value`, `msg-id` →
  `message-id`, `acao-busca` → `search-action`, `nome-busca` → `search-name`,
  `preferencias` → `preferences`, `nome-usuario` → `identifier-name`,
  `nome-senha` → `password-name`, `lembrar` → `remember`.
- Valores: severidades `ok` → `success`, `warn` → `warning`, `err` → `danger`,
  `pri` → `primary`, `secundario` → `secondary`, `neutra` → `neutral`; tema
  `claro`/`escuro`/`sistema` → `light`/`dark`/`system`; densidade `compacta`/
  `confortavel`/`espacosa` → `compact`/`comfortable`/`spacious`;
  `checkbox-field` `aparencia="chave"` → `appearance="switch"`; `table`
  `grade` → `grid` (o padrão é `striped`); `login-screen`
  `modelo="conteudo"` → `variant="content"`. Valores literais em props com
  ligação também mudam (`:severity="$active ? 'ok' : 'neutra'"`).
- Slots: `acoes` → `actions`, `rodape` → `footer`, `rodapeSidebar` →
  `sidebarFooter`, `complementosTopbar` → `topbarExtras`, `ferramentas` →
  `tools`, `cabecalho` → `header`, `sufixo` → `suffix`, `depois` → `after`.
- Chaves de arrays escritos na view e entregues a uma prop do kole
  (`:environment="['rotulo' => 'Homologação']"` → `['label' => …]`).
- Classes CSS: o prefixo `lp-` virou `kl-`, com nomes em inglês, as mesmas do
  kole-react 1.0 (`lp-tbl-col-acoes` → `kl-table-col-actions`, `lp-col-2` →
  `kl-col-2`), mais as que só existem no Blade (`lp-so-movel` →
  `kl-mobile-only`, `lp-nao-movel` → `kl-desktop-only`, `lp-sel-nativo` →
  `kl-native-select`, `lp-colunas-N` → `kl-columns-N`, `lp-conteudo` →
  `kl-content`…). As classes de estado também (`is-destaque` →
  `is-featured`, `is-centro` → `is-center`, `is-direita` → `is-right`),
  quando estão dentro de um componente do kole ou ao lado de uma classe do kole.
- Atributos `data-*`: `data-lp-*` virou `data-kl-*` em inglês
  (`data-lp-confirmar` → `data-kl-confirm`, `data-lp-confirmar-titulo` →
  `data-kl-confirm-title`, `data-lp-confirmar-rotulo` → `data-kl-confirm-label`,
  `data-lp-confirmar-severidade` → `data-kl-confirm-severity`, `data-lp-abrir`
  → `data-kl-open`, `data-lp-fechar` → `data-kl-close`, `data-lp-dica` →
  `data-kl-tooltip`, `data-lp-enviar-ao-mudar` → `data-kl-submit-on-change`;
  55 no total).
- Tokens CSS e a API do JS nos arquivos `.css` e `.js` da aplicação, pela
  tabela do kole-react (`--pri` → `--primary`, `Kole.confirmar` → `Kole.confirm`).

### O que continua funcionando sem mudar (até a 2.0)

O script não mexe no PHP, então a 1.0 lê o formato da 0.x e converte:

- Chaves de arrays entregues ao pacote: menu (`rotulo`, `icone`, `itens`,
  `filhos`, `parametros`, `visivel`, `desabilitado`, `recarregar`), usuário
  (`nome`, `cargo`, `foto`), menu do usuário (`metodo`, `destrutivo`,
  `divisorAntes`, `alvo`, `confirmar`), notificações (`titulo`, `tempo`,
  `naoLida`), itens da trilha, opções do `select-field` e mensagens da sessão
  (`['titulo' => …, 'detalhe' => …]`). A chave da 1.0 vence quando as duas
  estão lá.
- Valores de severidade dentro desses arrays (`ok`, `err`…).
- Um `config/kole.php` da 0.x já publicado (`marca`, `tema`, `densidade`,
  `ambiente`, `versao`; valores `escuro`, `compacta`, `ok`, `arquivo`…).
- Nomes de métodos: `Kole::usuario()` → `user()`, `menuUsuario()` →
  `userMenu()`, `notificacoes()` → `notifications()`, `menuParaInertia()` →
  `menuForInertia()`, `trilha()` → `breadcrumb()`, `marca()` → `brand()`…;
  `Icons::registrar()` → `register()`; os métodos de `Menu`, `Field`, `Url` e
  `Scripts` também.
- Nomes de classes: `Celke\Kole\Icones` → `Celke\Kole\Icons`,
  `Celke\Kole\Campo` → `Celke\Kole\Field`, `Celke\Kole\Navegacao\Menu` →
  `Celke\Kole\Navigation\Menu`.
- A API do JS: `Kole.iniciar`, `confirmar`, `abrirDialogo`, `fecharDialogo`,
  `definirTema`, `alternarTema`, `definirDensidade`, `tema` e `densidade` são
  apelidos de `start`, `confirm`, `openDialog`, `closeDialog`, `setTheme`,
  `toggleTheme`, `setDensity`, `theme` e `density`. `Kole.toast()` recebe
  `severity`, `title` e `detail`.
- Preferências do navegador: tema e densidade ficam em `kl-preferences`
  (`{ theme, density, language }`, valores em inglês), a mesma chave do
  kole-react 1.0. A 1.0 converte o `lp-preferencias` (e o apaga) e lê o
  `lp-sidebar-expandida` enquanto o `kl-sidebar-expanded` não existe: ninguém
  perde a escolha.

### O que conferir à mão

- **O `rota` do menu virou `href`** (uma URL pronta); `route` continua sendo
  o nome da rota do Laravel. A chave antiga `rota` continua funcionando.
- **Parâmetros da URL**: o `table-sort` monta `?sort=…&direction=…` (era
  `ordenar` e `direcao`) e o seletor de itens por página `?per_page=N` (era
  `por_pagina`). Controllers que leem esses parâmetros precisam dos nomes
  novos, ou passe os antigos com `param`, `direction-param` e `per-page-param`.
- **Cabeçalho do formulário**: o `<x-kole::form>` abre com o mesmo card do
  `page-header` (`kl-form-head` > `kl-header`), como no kole-react 1.0. O CSS
  da aplicação que mirava o cabeçalho antigo precisa de uma olhada.
- O CSS da aplicação que mira classes `lp-` fora de arquivos `.css` (em
  strings PHP, por exemplo) e os testes que leem a chave `lp-preferencias`.
- As chaves da sessão (`sucesso`, `aviso`, `erro`) não mudam: são da aplicação.
- Views personalizadas (`vendor:publish --tag=kole-views`) precisam ser
  publicadas de novo: os nomes dos arquivos mudaram.

### Componentes novos

Os mesmos do kole-react, com o mesmo HTML e o mesmo visual:

- Página: `welcome` (cabeçalho da página inicial com saudação e último
  acesso), `error-screen` (401, 404, 500…).
- Ações: `button-group`, `button-toolbar`, `close-button`.
- Formulário: `currency-field` (digitado da direita, envia o número;
  `currency` BRL, USD, EUR…), `state-field` (UF), `person-type-field`, `rating`
  (estrelas ou corações, como campo de formulário ou só leitura).
- Dados: `card-list`, `list` + `list-item`, `details`, `stat` + `stat-group`,
  `chip`, `money` + `amounts` + `hide-amounts-button`, `license-plate`.
- Conteúdo: `quote`, `code-block` (com copiar), `image`, `figure`,
  `collapsible` (aberto por qualquer `data-kl-toggle="id"`).
- Feedback: `progress`, `spinner`, `loading`, `skeleton`.
- `avatar` recebe `size`; `avatar-group` (avatares sobrepostos com "+N").
- `photo`: moldura de foto em tamanho de leitura (fundo desfocado, sm/md/lg,
  slots `noPhoto` e `overlay`); `zoomable` abre um diálogo de galeria que
  passa com botões ou ← →.
- `card` recebe o slot `media` (`media-position`: top, base, left, right,
  background) e o slot `actions`, como no kole-react; `card-group` junta cards
  numa faixa só.
- Campos brasileiros, sobre o `typed-field` (máscara, placeholder e validação
  enquanto digita, do `Celke\Kole\FieldTypes`): `cpf-field`, `cnpj-field`,
  `cpf-cnpj-field`, `cep-field`, `email-field`,
  `phone-field`, `license-plate-field`, `renavam-field`, `chassis-field`,
  `cnh-field`, `imei-field`; também `integer-field`, `date-field`,
  `time-field`, `city-field` e `multi-state-field`.
- Mais campos de formulário: `choice-group` (segmentado ou rádio),
  `toggle-group`, `search-field`, `search-input`, `picklist` (disponíveis ×
  selecionados), `attachment-field` (área de soltar, abre o anexo no
  `file-viewer`). O `select-field` recebe `with-search` (`true` = digitar no
  campo, `panel` = uma caixa de busca no topo da lista, com o trecho
  encontrado sublinhado) e o placeholder padrão "Selecione".
- Tabelas: `table-select-all` + `table-select` (seleção única ou múltipla,
  evento `kl-selection`), linhas clicáveis (`<tr data-kl-row>` →
  `kl-row-click`, ou `data-href`), estado de erro (`error`, `reload-href`,
  `reloadable`) e `filter-bar` (filtros por GET com Buscar, Limpar e os chips
  aplicados). O `table-sort` recebe `first-direction` (desc para datas e
  valores).
- Navegação e sobreposições: `dropdown-menu` (itens, `split`, painel livre;
  `offset`, `reference`, `large-screen-align`), `popover`, `tabs` + `tab`,
  `accordion` + `accordion-item`, `carousel`, `command-search`,
  `context-switcher` (Pessoal × Empresa, a empresa do grupo),
  `language-picker`, `pill-filter`, `period-navigator` (mês, trimestre, ano
  ou intervalo na query string, lido com `Celke\Kole\Period::fromRequest()`).
- O `app-shell` recebe o slot `context` (um `context-switcher` à esquerda da
  topbar); o `dialog` recebe `scroll`, `full-screen-below`, `animation` e o
  tamanho `xlarge`; o `card` recebe `collapsible`, `full-screen`,
  `dismissible`, o slot `details` e `clickable`/`href`; o `card-list` recebe
  `refreshing` e `reloadable`.
- Gráficos (`resources/js/charts.js`, desenhados na largura do contêiner, com
  a tabela "ver dados" já no HTML): `chart`, `line-chart`, `bar-chart`
  (vertical, horizontal, divergente), `combo-chart`, `donut-chart`
  (`selectable` dispara `kl-slice`), `scatter-chart` (linha de regressão),
  `heatmap` e `sparkline`. Formatos dos eixos: `currency`, `currencyWhole`,
  `currencyCompact` (R$ 12 mil), `percent` e `integer`. O `chart` recebe
  `loading` e `rating`; o `stat` recebe `trend` (um sparkline) e `animation`.
- Dados: `due-badge` (vencido, hoje, em breve; `Celke\Kole\Due`),
  `priority-badge`, `tag`, `with-badge` (ponto ou contagem num canto),
  `task-list`, `sources` (as citações de uma mensagem).
- Quadros: `drag-board` + `drag-column` + `drag-item` + `drag-handle`
  (ordenar e mover com mouse, toque ou teclado) e `kanban` + `kanban-card`
  (colunas com limite, filtros, ações da coluna).
- Calendário: `calendar` (mês, semana, dia e lista; eventos recorrentes,
  arrastar para remarcar, início da semana, filtros) e `mini-calendar`.
- Conversa: `chat`, `message`, `message-input` (anexos, Enviar ⇄ Parar),
  `chat-welcome`, `chat-list` (busca, `confirm-delete`) e `chat-widget`
  (flutuante). `Kole.chat.add()`, `Kole.chat.update()` e
  `Kole.chat.setGenerating()` recebem as respostas que chegam depois (ex.:
  Echo).
- Arquivos: `file-viewer` (imagem com zoom e rotação, PDF, vídeo, áudio) e
  `Celke\Kole\Attachment`.
- Páginas de site: `site-shell`, `site-section`, `site-footer`,
  `hero-section`, `section-header`, `feature-card`, `content-card`,
  `pricing-card`, `testimonial-card`, `stats-bar`, `numbered-list`,
  `cta-banner`, `newsletter`, `table-of-contents` e `article-content`.
- O `rating` recebe `action` (envia a escolha por POST em JSON), `busy-text` e
  os eventos `kl-rating` (com `wait(promise)`) e `kl-rating-hover`.
- O `collapsible` abre por `data-kl-toggle` com vários ids (`"a b"`).
- Site de documentação dentro do pacote: `composer serve` (workbench do
  Orchestra Testbench), com as mesmas páginas, menu e textos do demo do
  kole-react.
- PHP: `Celke\Kole\Format` (moeda, número, porcentagem e datas em pt-BR, sem
  ext-intl), `Celke\Kole\Domain` (estados e tipos de pessoa) e
  `Celke\Kole\Css` (tamanhos vindos de dados por `data-kl-vars`, aplicados
  pelo kole.js: sem `style` inline, então uma CSP estrita continua
  funcionando).
- PHP: `Celke\Kole\Text` (listas, valores por extenso, nomes, datas
  brasileiras, tempo relativo e títulos de tela, como os utils do kole-react),
  `Celke\Kole\Period`, `Celke\Kole\Due`, `Celke\Kole\Chart`,
  `Celke\Kole\FieldTypes` e `Celke\Kole\Url` (só caminhos relativos, âncoras
  e esquemas seguros num `href` ou `src` vindo de dados: nada de
  `javascript:`).
- JS: o comportamento desses componentes fica em `resources/js/components.js`,
  `fields.js`, `widgets.js`, `board.js`, `kanban.js`, `charts.js`, `chat.js`
  e `calendar.js`, todos importados pelo `kole.js` (nada muda no import da
  aplicação).

### Outras mudanças

- O conteúdo do `<x-kole::app-shell>` empilha os blocos (cabeçalho, tabela,
  cards…) com 1rem de espaço, como as páginas do kole-react: antes, o
  cabeçalho da página encostava na tabela. Tire o seu próprio `mt-4` entre
  esses blocos.
- Marca: `KOLE_BRAND_NAME` e `KOLE_BRAND_SUBTITLE` no .env; o subtítulo
  padrão é "Painel administrativo", como no demo do kole-react.
- Versão automática: `config('kole.version')` tem `auto` como padrão, que lê
  a `version` do composer.json da aplicação, depois a do package.json, depois
  a tag mais nova do git (`KOLE_VERSION` no .env substitui; `null` esconde).
  A tela de login também mostra a versão, no pé do card (`:version="false"`
  esconde).
- CSS copiado do @celke/kole-react 1.0 (classes `kl-`, tokens em inglês,
  `styles.css`). Use o kole-react 1.0 com o kole-laravel 1.0 numa aplicação
  que tenha os dois.
- Arquivos do pacote em inglês: `resources/views/components/app-shell.blade.php`,
  `src/Icons.php`, `src/Field.php`, `src/Navigation/Menu.php`,
  `resources/js/initial-theme.js`, `resources/js/app-shell-init.js`,
  `resources/icons/`, `resources/css/kole-react/styles.css` e
  `scripts/sync-kole-react.mjs`. A view da paginação é
  `kole::pagination.laravel` (era `kole::paginacao.laravel`).
- `config('kole.scripts')`: `inline` ou `file` (`arquivo` continua
  funcionando).
- Comentários do código em inglês.
- Textos dos componentes em português, inglês ou espanhol: `lang/pt_BR`,
  `lang/en` e `lang/es`, o middleware `SetLanguage` e
  `<x-kole::app-shell :languages="['pt-BR', 'en', 'es']">` (o seletor da
  topbar). O pt-BR continua o padrão. Os textos que o kole.js mostra vêm do
  `Celke\Kole\Messages`, impressos como dados JSON (a CSP estrita continua
  funcionando).
- O `stat` recebe HTML como `value` (ex.: um valor com a versão escondida); o
  nome do link do card fica só com o texto visível.
- `donut-chart`: com a legenda embaixo, clicar e passar o mouse numa fatia
  usavam a posição errada (a fatia sob o ponteiro não era a escolhida) e o
  clique se perdia; as fatias também mantêm seus elementos enquanto destacadas.
- O `Celke\Kole\Css` (`data-kl-vars`) também aceita `min-width`, `max-width`,
  `min-height`, `max-height`, `aspect-ratio` e `left`.

## 0.1.0

Primeira versão.

- Layout `<x-kole::estrutura>` igual à `Estrutura` do kole-react: sidebar
  recolhível (lembrada no navegador), grupos em sanfona ou em painel lateral,
  gaveta no celular, topbar com busca do menu (Ctrl+K), densidade, tema,
  notificações e menu do usuário.
- Menu registrado uma vez com `Kole::menu()`: item com rota inexistente,
  sem permissão (`can`) ou grupo vazio somem sem erro; item ativo pela rota
  mais específica; trilha automática; `Kole::menuParaInertia()` entrega o
  mesmo menu no formato do kole-react.
- Componentes: `pagina`, `tema-inicial`, `cabecalho-pagina`, `trilha`,
  `tela-login`, `botao`, `acao-linha`, `form`, `form-secao`, `campo`,
  `campo-texto`, `campo-senha`, `campo-textarea`, `campo-select`,
  `campo-marcacao`, `tabela`, `tabela-ordenar`, `paginacao`, `card`, `status`,
  `badge`, `avatar`, `vazio`, `icone`, `alerta`, `dialogo`, `confirmacao` e
  `toasts`.
- Campos ligados ao `old()` e ao `$errors`; paginação do Laravel; mensagens da
  sessão viram avisos; confirmação por `data-lp-confirmar`.
- CSS copiado do @celke/kole-react 0.2.0 (camada `@layer kole`, tema
  `sistema`, ponte do Tailwind) e 117 ícones do Lucide 1.60.0.
- JS sem dependência e compatível com CSP estrita (nonce do Vite ou scripts em
  arquivo; sem `style`/`on*` inline nem `eval`).
- Requer PHP 8.2+ e Laravel 12 ou 13 (CI com PHP 8.2, 8.3 e 8.4); testado
  também com Playwright num projeto Laravel 13 zero.
