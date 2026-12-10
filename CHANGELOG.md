# Changelog

Also in [Portuguese](CHANGELOG.pt-BR.md) and [Spanish](CHANGELOG.es.md).

## 1.5.0

CSS from [kole-react 1.4.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md).

- `article-content`: tables from the text (an editor's HTML) get their own
  style: header row in the `--thead-*` colors, a line between rows, and a wide
  table scrolls sideways instead of widening the column.
- `content-card` in the `row` format accepts the `media` slot: a 16:9 photo in
  a first column, on the left of the text (on top on a phone), with the
  `aside` still on the right.
- Icons `book-open` and `newspaper`.
- `list-item`: `linkAttributes` puts attributes on the `<a>` of a link item
  (e.g. `rel="sponsored nofollow"`, `target`); the others stay on the `<li>`.
- `search-input`: `hidden` (name => value) sends fields along with the search,
  such as a filter already applied (empty values are left out); `clearable`
  shows an × linking to the same address without the term (the `hidden`
  fields stay), without JS (`clearLabel`: its accessible name).
- `checkbox-field`: the slot is the label, for a label with links (e.g. "I
  accept the Terms of Use"). `label` still works for plain text.
- `section-header`: `titleId` puts an id on the heading (for
  `aria-labelledby`).
- Errors from the server in forms sent by `fetch`:
  `Kole.setFieldErrors(form, errors)` takes the `errors` of a Laravel 422
  (`{ email: ['…'], 'items.0.name': ['…'] }`) and shows each one on its field
  like kole's own validation (red frame, `aria-invalid`, message below, which
  goes away when the person edits the field); it clears the previous attempt,
  focuses the first field with an error and returns the keys with no field in
  the form. `Kole.setFieldError(control, message)` does it for one field (an
  empty message clears it). It also works on `checkbox-field`.
- `tabs`: link tabs (`href`) are no longer underlined.
- `form`: `plain` keeps the frame (header, side menu, sections) without the
  `<form>`, CSRF and the Cancel/Save footer — for a view screen, or a menu
  page that holds several forms of its own (or rows with a remove button). The
  `headerActions` slot puts buttons on the right of the header. Laravel only.
- `Kole::currentRoute($path)`: the app says which menu item the page belongs to
  when its address isn't under the item's (e.g. a ranking page that is part of
  "Exams"). The sidebar and the automatic breadcrumb use it instead of the
  request's path; it lives in the request (Octane). Laravel only.
- `breadcrumb`: a section, group and item with the same name ("Concursos" ›
  "Concursos" › "Concursos") show once, keeping the step with the link.
- `form`: on a phone, the side menu takes the full width (kole-react 1.4.0).
- `data-kl-tooltip`: near the edge of the screen, the tip no longer wraps word
  by word: it uses the width of its text (up to 18rem) and slides back into
  the screen, with the arrow still pointing at the target.
- `filter-bar`: on a phone, each field takes the whole line.

## 1.4.2

CSS from [kole-react 1.3.2](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md).

- `section-header` with the `action` slot: the action shrinks to the available
  width. On a phone, a `search-input` in the action overflowed the edge of the
  screen.

## 1.4.1

CSS from [kole-react 1.3.1](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md).

- `code-block`: the rule that keeps the code at the block's size is more
  specific, so it no longer depends on the order of the CSS (the `message` one,
  `.kl-message-content code`, could make it smaller). No visible change in 1.4.0.

## 1.4.0

CSS from [kole-react 1.3.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md).

- Syntax highlighting colors: `--code-*` tokens (light and dark, 4.5:1 or more
  on `--code-bg`) for the `.token.*` classes (the names Prism writes), in
  `code-block` and in the code of `article-content`. kole still has no
  highlighter: `Kole.setCodeHighlighter(fn)` registers the app's (it gets each
  `<code>`; registered later, it colors the blocks already on the page). Without
  one, kole uses `window.Prism.highlightElement` if Prism is on the page.
- `article-content`: each `pre > code` of the text gets the `code-block`
  layout (language from the `language-*` class, Copy button, scroll), without
  changing the saved HTML; `:code-blocks="false"` turns it off. A long line of
  code no longer widens the page (the article shrinks with its column), and
  `code` inside a paragraph has its own style.
- `code-block` when printed: no Copy button, long lines wrap.

## 1.3.0

CSS from [kole-react 1.2.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md).

- `page-header`: `back` (address) shows the round back button (arrow) before
  the icon, as in `<x-kole::form back>`.
- `app-shell`: a long name or e-mail in the top bar profile and in the account
  menu header ends with an ellipsis (the full text is in the `title`); the
  profile button is at most 17rem wide and the account menu, 22rem.

## 1.2.0

- Page loading: when the next page takes more than 200 ms, kole.js shows the
  blocking `<x-kole::loading>` (spinning ring in the middle of the screen) until
  it arrives. Same-origin links, forms, clickable rows and cards (`data-href`)
  and calendar events. `data-kl-no-loading` turns it off on a link, form or
  ancestor (use it on file downloads); `data-kl-loading-logo` on `<html>` shows
  the logo; `Kole.pageLoading.start()` / `.done()` for the app's own JS. Light
  backdrop that fades in (`--kl-page-loading-backdrop`), so the screen doesn't
  blink dark between pages. See
  README → Page loading.

## 1.1.0

Components for course platforms and the CLMS solution in the workbench, as in
[kole-react 1.1](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md).

- `app-shell` with `footer`: the form page (`<x-kole::form>`) and the page
  tabs no longer scroll by the footer's height when the content is short. The
  shell measures the footer into `--footer-h` and the full-height pages
  subtract it.
- `login-screen`: `beforeSubmit` slot, inside the form right before the Sign in
  button (e.g. a captcha shown only after failed attempts), and `codeActions`
  slot, below the code in the two-step dialog (e.g. "Use a recovery code");
  `trust-device-hint` replaces the hint of "Trust this device" (e.g. "for 30
  days").
- `video-player`: HTML5 video player with its own controls (play, time,
  volume, speed, captions, picture-in-picture and full screen), keyboard
  shortcuts and resume where you left off. The end of the video fires
  `kl-video-ended`. `Kole.formatVideoTime()` formats a time as the player does.
  Vimeo mode (`provider="vimeo"`, or a vimeo.com `src`): Vimeo's player in the
  same frame, with `kl-video-ended`, `kl-video-progress`, `resume-key` and
  `start-at` through the player's messages (no SDK); `Video::vimeoPlayerUrl()`
  turns a Vimeo address into the player's. Each lesson chooses whether the
  video comes from S3 or Vimeo.
- `course-card`: course card with image, progress, badge and action.
- `lesson-list`: modules and lessons with duration, current lesson, watched
  lessons and per-module progress; `toggle-action` posts the "watched"
  checkbox. Inside a box of fixed height the list scrolls and the modules keep
  their height. A lesson's `action` puts a button of its own at the end of the
  line (e.g. reset the views), icon only, with a tooltip and its `attributes`.
- `qa-list`: questions and answers (class forum) with author, relative date,
  attachments and the instructor's answer highlighted. A question's own
  `answerAction` wins over the list's (a route with the question in the path),
  `answer-field` renames `text` and `answer-file` lets the answer carry one
  file (multipart form).
- `password-field`: `requirements` shows the list of the `policy` rules under
  the field, each item lighting up as the person types. The policy gets `max`
  (longest length) and `symbols` (the symbols the server accepts; they add the
  "Latin alphabet only" item and validation refuses other characters).
- `video-player`: `resume-at` (seconds) resumes from a position the app keeps
  (e.g. per student and lesson in the database); it wins over the browser's
  `resume-key`. "From the start" dispatches `kl-video-progress` with 0 seconds,
  so the app can clear its position.
- `dropdown-menu`, `lesson-list` and `kanban`: attributes built in PHP (an
  item's `attributes`, a card's filters) are escaped by
  `Celke\Kole\Attributes::bag()`. Before, a value with quotes (e.g. a
  `json_encode` in a `data-*`) broke the attribute, because Laravel's bag only
  turns `"` into `\"`.
- `permission-matrix`: roles × permissions matrix, grouped, with a locked
  role and whole-group toggle; it posts `permissions[role][]` and fires
  `kl-permission-change`.
- `login-screen`:
  - `default-user` and `default-password` fill in the form (demo and staging
    accounts; never a real password);
  - the default slot replaces the sign-in form with another one in the same
    frame (sign-up, forgot password, new password);
  - `identifier="email"` uses `email-field`;
  - `password-link-label`: text of the "forgot password" link.
- `progress`: `format` takes the ready text (`"7/10"`) or a function
  `fn ($value, $max)`; it is also the `aria-valuetext`.
- `checkbox-field`: `:unchecked-value="false"` removes the hidden input (with
  `null`, Blade's `@props` put the default back). With `required`, sending the
  form unchecked shows the error, and `data-kl-required-message` changes its
  text.
- `select-field`: with `required`, `data-kl-required-message` changes the text
  shown when the form is sent empty.
- `field`: no space between the label and the required asterisk, and
  `permission-matrix` has none between the role and the lock (they made the
  label and the columns 1–3 px wider than in kole-react).
- New icons: `archive`, `archive-restore`, `volume-x`, `captions`,
  `picture-in-picture-2` and `rotate-ccw`.
- Workbench:
  - Solutions > CLMS: the 27 screens of kole-react's demo (student area,
    admin, email, import and videos), each one with routes that save to the
    session and come back with a notice. The import, the Vimeo download and
    the S3 upload run on the server and the page follows the progress;
  - Site > Courses: course list, course page, free material form and the
    course in HTML (with and without the countdown), with kole-react's
    course-html.css/course-html.js.

## 1.0.0

The API moves to English, together with
[kole-react 1.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.en.md):
components, props, values, slots, CSS classes, `data-*` attributes, PHP
classes and methods, config keys, the JS API and the browser keys. Behavior
doesn't change, and the look only changes in the form header (see below). The
texts the components show (`Salvar`, `Buscar no sistema…`, `Nenhum registro
encontrado`) stay in Portuguese.

**How to upgrade:** with the app working on 0.x, on a clean branch, run at the
app root (it needs kole-react 1.0.1 or later, the first one with the
kole-laravel names):

```sh
npx -p @celke/kole-react@1 kole-migrate             # dry run: lists what would change
npx -p @celke/kole-react@1 kole-migrate --write     # applies (.blade.php, .css, .js, .ts)
composer require celke/kole-laravel:^1.0            # only afterwards
```

Then fix what the script lists under "To check by hand", run the app's tests
and go through the screens. Read below what the script doesn't change.

### What the script changes in the views

- Components: `pagina` → `page`, `tema-inicial` → `initial-theme`,
  `estrutura` → `app-shell`, `cabecalho-pagina` → `page-header`, `trilha` →
  `breadcrumb`, `tela-login` → `login-screen`, `botao` → `button`,
  `acao-linha` → `row-action`, `form-secao` → `form-section`, `campo` →
  `field`, `campo-texto` → `text-field`, `campo-senha` → `password-field`,
  `campo-textarea` → `textarea-field`, `campo-select` → `select-field`,
  `campo-marcacao` → `checkbox-field`, `tabela` → `table`, `tabela-ordenar` →
  `table-sort`, `paginacao` → `pagination`, `vazio` → `empty-state`, `icone` →
  `icon`, `alerta` → `alert`, `dialogo` → `dialog`, `confirmacao` →
  `confirm`. `form`, `card`, `status`, `badge`, `avatar` and `toasts` keep
  their names. The `x-kole::` prefix stays.
- Props, as in kole-react (`rotulo` → `label`, `icone` → `icon`, `titulo` →
  `title`, `severidade` → `severity`, `aparencia` → `appearance`, `nome` →
  `name`, `valor` → `value`, `obrigatorio` → `required`, `dica` → `tooltip`,
  `erro` → `error`, `opcoes` → `options`, `aberto` → `open`…), plus the
  Blade-only ones: `metodo` → `method`, `confirmar` → `confirm`, `voltar` →
  `back`, `identidade` → `brand`, `leitura` → `read-only`, `arquivos` →
  `files`, `paginador` → `paginator`, `por-pagina` → `per-page`, `coluna` →
  `column`, `parametro` → `param`, `parametro-direcao` → `direction-param`,
  `parametro-por-pagina` → `per-page-param`, `valor-marcado` →
  `checked-value`, `desmarcado` → `unchecked-value`, `msg-id` →
  `message-id`, `acao-busca` → `search-action`, `nome-busca` → `search-name`,
  `preferencias` → `preferences`, `nome-usuario` → `identifier-name`,
  `nome-senha` → `password-name`, `lembrar` → `remember`.
- Values: severities `ok` → `success`, `warn` → `warning`, `err` → `danger`,
  `pri` → `primary`, `secundario` → `secondary`, `neutra` → `neutral`; theme
  `claro`/`escuro`/`sistema` → `light`/`dark`/`system`; density `compacta`/
  `confortavel`/`espacosa` → `compact`/`comfortable`/`spacious`;
  `checkbox-field` `aparencia="chave"` → `appearance="switch"`; `table`
  `grade` → `grid` (the default is `striped`); `login-screen`
  `modelo="conteudo"` → `variant="content"`. Literal values in bound props are
  changed too (`:severity="$active ? 'ok' : 'neutra'"`).
- Slots: `acoes` → `actions`, `rodape` → `footer`, `rodapeSidebar` →
  `sidebarFooter`, `complementosTopbar` → `topbarExtras`, `ferramentas` →
  `tools`, `cabecalho` → `header`, `sufixo` → `suffix`, `depois` → `after`.
- Keys of arrays written in the view and handed to a kole prop
  (`:environment="['rotulo' => 'Homologação']"` → `['label' => …]`).
- CSS classes: the `lp-` prefix became `kl-`, with English names, the same as
  kole-react 1.0 (`lp-tbl-col-acoes` → `kl-table-col-actions`, `lp-col-2` →
  `kl-col-2`), plus the Blade-only ones (`lp-so-movel` → `kl-mobile-only`,
  `lp-nao-movel` → `kl-desktop-only`, `lp-sel-nativo` → `kl-native-select`,
  `lp-colunas-N` → `kl-columns-N`, `lp-conteudo` → `kl-content`…). State
  classes too (`is-destaque` → `is-featured`, `is-centro` → `is-center`,
  `is-direita` → `is-right`), when they sit inside a kole component or next to
  a kole class.
- `data-*` attributes: `data-lp-*` became `data-kl-*` in English
  (`data-lp-confirmar` → `data-kl-confirm`, `data-lp-confirmar-titulo` →
  `data-kl-confirm-title`, `data-lp-confirmar-rotulo` → `data-kl-confirm-label`,
  `data-lp-confirmar-severidade` → `data-kl-confirm-severity`, `data-lp-abrir`
  → `data-kl-open`, `data-lp-fechar` → `data-kl-close`, `data-lp-dica` →
  `data-kl-tooltip`, `data-lp-enviar-ao-mudar` → `data-kl-submit-on-change`;
  55 in total).
- CSS tokens and the JS API in the app's `.css` and `.js` files, by the
  kole-react table (`--pri` → `--primary`, `Kole.confirmar` → `Kole.confirm`).

### What keeps working without changes (until 2.0)

The script doesn't touch PHP, so 1.0 reads the 0.x format and converts it:

- Array keys handed to the package: menu (`rotulo`, `icone`, `itens`,
  `filhos`, `parametros`, `visivel`, `desabilitado`, `recarregar`), user
  (`nome`, `cargo`, `foto`), user menu (`metodo`, `destrutivo`,
  `divisorAntes`, `alvo`, `confirmar`), notifications (`titulo`, `tempo`,
  `naoLida`), breadcrumb items, `select-field` options and session messages
  (`['titulo' => …, 'detalhe' => …]`). The 1.0 key wins when both are there.
- Severity values inside those arrays (`ok`, `err`…).
- A published 0.x `config/kole.php` (`marca`, `tema`, `densidade`,
  `ambiente`, `versao`; values `escuro`, `compacta`, `ok`, `arquivo`…).
- Method names: `Kole::usuario()` → `user()`, `menuUsuario()` → `userMenu()`,
  `notificacoes()` → `notifications()`, `menuParaInertia()` →
  `menuForInertia()`, `trilha()` → `breadcrumb()`, `marca()` → `brand()`…;
  `Icons::registrar()` → `register()`; the `Menu`, `Field`, `Url` and
  `Scripts` methods too.
- Class names: `Celke\Kole\Icones` → `Celke\Kole\Icons`, `Celke\Kole\Campo`
  → `Celke\Kole\Field`, `Celke\Kole\Navegacao\Menu` →
  `Celke\Kole\Navigation\Menu`.
- The JS API: `Kole.iniciar`, `confirmar`, `abrirDialogo`, `fecharDialogo`,
  `definirTema`, `alternarTema`, `definirDensidade`, `tema` and `densidade`
  are aliases of `start`, `confirm`, `openDialog`, `closeDialog`, `setTheme`,
  `toggleTheme`, `setDensity`, `theme` and `density`. `Kole.toast()` takes
  `severity`, `title` and `detail`.
- Browser preferences: theme and density are in `kl-preferences`
  (`{ theme, density, language }`, English values), the same key as
  kole-react 1.0. 1.0 converts `lp-preferencias` (and removes it) and reads
  `lp-sidebar-expandida` while `kl-sidebar-expanded` doesn't exist: nobody
  loses their choice.

### What to check by hand

- **Menu `rota` became `href`** (a ready URL); `route` is still the Laravel
  route name. The old `rota` key keeps working.
- **URL parameters**: `table-sort` builds `?sort=…&direction=…` (was
  `ordenar` and `direcao`) and the per-page picker `?per_page=N` (was
  `por_pagina`). Controllers that read them need the new names, or pass the
  old ones with `param`, `direction-param` and `per-page-param`.
- **Form header**: `<x-kole::form>` opens with the same card as
  `page-header` (`kl-form-head` > `kl-header`), like kole-react 1.0. App CSS
  that targeted the old header needs a look.
- The app's CSS that targets `lp-` classes outside `.css` files (in PHP
  strings, for example) and tests that read the `lp-preferencias` key.
- Session keys (`sucesso`, `aviso`, `erro`) don't change: they are the app's.
- Customized views (`vendor:publish --tag=kole-views`) need to be published
  again: the file names changed.

### New components

The same as kole-react's, with the same HTML and look:

- Page: `welcome` (home page header with greeting and last access),
  `error-screen` (401, 404, 500…).
- Actions: `button-group`, `button-toolbar`, `close-button`.
- Form: `currency-field` (typed from the right, sends the number; `currency`
  BRL, USD, EUR…), `state-field` (UF), `person-type-field`, `rating` (stars
  or hearts, as a form field or read only).
- Data: `card-list`, `list` + `list-item`, `details`, `stat` + `stat-group`,
  `chip`, `money` + `amounts` + `hide-amounts-button`, `license-plate`.
- Content: `quote`, `code-block` (with copy), `image`, `figure`,
  `collapsible` (opened by any `data-kl-toggle="id"`).
- Feedback: `progress`, `spinner`, `loading`, `skeleton`.
- `avatar` takes `size`; `avatar-group` (overlapping avatars with "+N").
- `photo`: photo frame at reading size (blurred background, sm/md/lg, `noPhoto` and `overlay` slots); `zoomable` opens a gallery dialog that pages with buttons or ← →.
- `card` takes the `media` slot (`media-position`: top, base, left, right,
  background) and the `actions` slot, as in kole-react; `card-group` joins
  cards in a single strip.
- Brazilian fields, on `typed-field` (mask, placeholder and validation while
  typing, from `Celke\Kole\FieldTypes`): `cpf-field`, `cnpj-field`,
  `cpf-cnpj-field`, `cep-field`, `email-field`,
  `phone-field`, `license-plate-field`, `renavam-field`, `chassis-field`,
  `cnh-field`, `imei-field`; also `integer-field`, `date-field`, `time-field`,
  `city-field` and `multi-state-field`.
- More form fields: `choice-group` (segmented or radio), `toggle-group`,
  `search-field`, `search-input`, `picklist` (available × selected),
  `attachment-field` (drop zone, opens the attachment in `file-viewer`).
  `select-field` takes `with-search` (`true` = typing in the field, `panel` =
  a search box at the top of the list, with the match underlined) and the
  default placeholder "Selecione".
- Tables: `table-select-all` + `table-select` (single or multiple selection,
  `kl-selection` event), clickable rows (`<tr data-kl-row>` → `kl-row-click`, or
  `data-href`), error state (`error`, `reload-href`, `reloadable`) and
  `filter-bar` (GET filters with Search, Clear and the applied chips).
  `table-sort` takes `first-direction` (desc for dates and amounts).
- Navigation and overlays: `dropdown-menu` (items, `split`, free panel;
  `offset`, `reference`, `large-screen-align`), `popover`, `tabs` + `tab`,
  `accordion` + `accordion-item`, `carousel`, `command-search`,
  `context-switcher` (Personal × Company, the group's company),
  `language-picker`, `pill-filter`, `period-navigator` (month, quarter, year or
  range in the query string, read with `Celke\Kole\Period::fromRequest()`).
- `app-shell` takes the `context` slot (a `context-switcher` on the left of the
  topbar); `dialog` takes `scroll`, `full-screen-below`, `animation` and the
  `xlarge` size; `card` takes `collapsible`, `full-screen`, `dismissible`, the
  `details` slot and `clickable`/`href`; `card-list` takes `refreshing` and
  `reloadable`.
- Charts (`resources/js/charts.js`, drawn to the container's width, with the
  "view data" table already in the HTML): `chart`, `line-chart`, `bar-chart`
  (vertical, horizontal, diverging), `combo-chart`, `donut-chart` (`selectable`
  fires `kl-slice`), `scatter-chart` (regression line), `heatmap` and
  `sparkline`. Axis formats: `currency`, `currencyWhole`, `currencyCompact`
  (R$ 12 mil), `percent` and `integer`. `chart` takes `loading` and `rating`;
  `stat` takes `trend` (a sparkline) and `animation`.
- Data: `due-badge` (overdue, today, soon; `Celke\Kole\Due`),
  `priority-badge`, `tag`, `with-badge` (dot or count over a corner),
  `task-list`, `sources` (a message's citations).
- Boards: `drag-board` + `drag-column` + `drag-item` + `drag-handle` (sort and
  move by mouse, touch or keyboard) and `kanban` + `kanban-card` (columns with
  limit, filters, column actions).
- Calendar: `calendar` (month, week, day and list; recurring events, drag to
  reschedule, week start, filters) and `mini-calendar`.
- Chat: `chat`, `message`, `message-input` (attachments, Send ⇄ Stop),
  `chat-welcome`, `chat-list` (search, `confirm-delete`) and `chat-widget`
  (floating). `Kole.chat.add()`, `Kole.chat.update()` and
  `Kole.chat.setGenerating()` take the answers that arrive later (e.g. Echo).
- Files: `file-viewer` (image with zoom and rotation, PDF, video, audio) and
  `Celke\Kole\Attachment`.
- Site pages: `site-shell`, `site-section`, `site-footer`, `hero-section`,
  `section-header`, `feature-card`, `content-card`, `pricing-card`,
  `testimonial-card`, `stats-bar`, `numbered-list`, `cta-banner`,
  `newsletter`, `table-of-contents` and `article-content`.
- `rating` takes `action` (POSTs the choice as JSON), `busy-text` and the
  `kl-rating` (with `wait(promise)`) and `kl-rating-hover` events.
- `collapsible` opens from `data-kl-toggle` with several ids (`"a b"`).
- Documentation site inside the package: `composer serve` (Orchestra Testbench
  workbench), with the same pages, menu and texts as kole-react's demo.
- PHP: `Celke\Kole\Format` (currency, number, percentage and dates in pt-BR,
  without ext-intl), `Celke\Kole\Domain` (states and person types) and
  `Celke\Kole\Css` (sizes from data through `data-kl-vars`, applied by kole.js:
  no inline `style`, so a strict CSP keeps working).
- PHP: `Celke\Kole\Text` (lists, amounts in words, names, Brazilian dates,
  relative time and screen titles, as kole-react's utils), `Celke\Kole\Period`,
  `Celke\Kole\Due`, `Celke\Kole\Chart`, `Celke\Kole\FieldTypes` and
  `Celke\Kole\Url` (only relative paths, anchors and safe schemes in an `href`
  or `src` that comes from data: no `javascript:`).
- JS: the behavior of these components lives in `resources/js/components.js`,
  `fields.js`, `widgets.js`, `board.js`, `kanban.js`, `charts.js`, `chat.js`
  and `calendar.js`, all imported by `kole.js` (nothing changes in the app's
  import).

### Other changes

- The content of `<x-kole::app-shell>` stacks its blocks (header, table, cards…)
  with a 1rem gap, as kole-react pages do: before, the page header touched the
  table. Remove your own `mt-4` between those blocks.
- Brand: `KOLE_BRAND_NAME` and `KOLE_BRAND_SUBTITLE` in the .env; the default
  subtitle is "Painel administrativo", as in the kole-react demo.
- Automatic version: `config('kole.version')` defaults to `auto`, which reads the
  `version` of the app's composer.json, then of its package.json, then the newest
  git tag (`KOLE_VERSION` in the .env overrides it; `null` hides it). The login
  screen also shows the version, at the foot of the card (`:version="false"` hides it).
- CSS copied from @celke/kole-react 1.0 (`kl-` classes, English tokens,
  `styles.css`). Use kole-react 1.0 with kole-laravel 1.0 in an app that
  has both.
- Package files in English: `resources/views/components/app-shell.blade.php`,
  `src/Icons.php`, `src/Field.php`, `src/Navigation/Menu.php`,
  `resources/js/initial-theme.js`, `resources/js/app-shell-init.js`,
  `resources/icons/`, `resources/css/kole-react/styles.css` and
  `scripts/sync-kole-react.mjs`. The pagination view is
  `kole::pagination.laravel` (was `kole::paginacao.laravel`).
- `config('kole.scripts')`: `inline` or `file` (`arquivo` still works).
- Code comments in English.
- Component texts in Portuguese, English or Spanish: `lang/pt_BR`, `lang/en`
  and `lang/es`, the `SetLanguage` middleware and
  `<x-kole::app-shell :languages="['pt-BR', 'en', 'es']">` (the topbar's
  picker). pt-BR stays the default. The texts kole.js shows come from
  `Celke\Kole\Messages`, printed as JSON data (strict CSP keeps working).
- `stat` takes HTML as `value` (e.g. an amount with its hidden version); the
  card link's name gets only the visible text.
- `donut-chart`: with the legend below, clicking and hovering a slice used the
  wrong position (the slice under the pointer wasn't the one picked) and the
  click was lost; the slices also keep their elements while highlighted.
- `Celke\Kole\Css` (`data-kl-vars`) also takes `min-width`, `max-width`,
  `min-height`, `max-height`, `aspect-ratio` and `left`.

## 0.1.0

First version.

- `<x-kole::estrutura>` layout, the same as kole-react's `Estrutura`:
  collapsible sidebar (remembered in the browser), groups as an accordion or
  a side panel, a drawer on mobile, topbar with menu search (Ctrl+K), density,
  theme, notifications and user menu.
- Menu registered once with `Kole::menu()`: an item with a missing route,
  without permission (`can`) or an empty group is dropped without error; the
  active item by the most specific route; automatic breadcrumb;
  `Kole::menuParaInertia()` hands the same menu in the kole-react format.
- Components: `pagina`, `tema-inicial`, `cabecalho-pagina`, `trilha`,
  `tela-login`, `botao`, `acao-linha`, `form`, `form-secao`, `campo`,
  `campo-texto`, `campo-senha`, `campo-textarea`, `campo-select`,
  `campo-marcacao`, `tabela`, `tabela-ordenar`, `paginacao`, `card`, `status`,
  `badge`, `avatar`, `vazio`, `icone`, `alerta`, `dialogo`, `confirmacao` and
  `toasts`.
- Fields tied to `old()` and `$errors`; Laravel pagination; session messages
  become toasts; confirmation through `data-lp-confirmar`.
- CSS copied from @celke/kole-react 0.2.0 (`@layer kole` layer, `sistema`
  theme, Tailwind bridge) and 117 Lucide 1.60.0 icons.
- JS with no dependency and compatible with a strict CSP (Vite nonce or
  scripts as files; no inline `style`/`on*` and no `eval`).
- Requires PHP 8.2+ and Laravel 12 or 13 (CI with PHP 8.2, 8.3 and 8.4); also
  tested with Playwright on a fresh Laravel 13 project.
