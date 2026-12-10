# Changelog

Traducción del [CHANGELOG.md](CHANGELOG.md) (el original, en inglés).

## 1.5.0

CSS de [kole-react 1.4.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md).

- `article-content`: las tablas del texto (HTML de un editor) tienen estilo
  propio: fila de encabezado en los colores `--thead-*`, una línea entre las
  filas, y una tabla ancha se desplaza de lado en vez de ensanchar la columna.
- `content-card` en el formato `row` acepta el slot `media`: una foto 16:9 en
  una primera columna, a la izquierda del texto (arriba, en el celular), con el
  `aside` todavía a la derecha.
- Íconos `book-open` y `newspaper`.
- `list-item`: `linkAttributes` pone atributos en el `<a>` de un ítem con
  enlace (p. ej. `rel="sponsored nofollow"`, `target`); los demás quedan en el
  `<li>`.
- `search-input`: `hidden` (nombre => valor) envía campos junto con la
  búsqueda, como un filtro ya aplicado (los valores vacíos quedan fuera);
  `clearable` muestra una × que lleva a la misma dirección sin el término
  (los campos `hidden` se mantienen), sin JS (`clearLabel`: su nombre
  accesible).
- `checkbox-field`: el slot es la etiqueta, para una etiqueta con enlaces (p.
  ej. "Acepto los Términos de Uso"). `label` sigue valiendo para texto simple.
- `section-header`: `titleId` pone un id en el título (para
  `aria-labelledby`).
- Errores del servidor en formularios enviados por `fetch`:
  `Kole.setFieldErrors(form, errors)` recibe los `errors` de un 422 de Laravel
  (`{ email: ['…'], 'items.0.name': ['…'] }`) y muestra cada uno en su campo
  como la validación del propio kole (marco rojo, `aria-invalid`, mensaje
  debajo, que desaparece cuando la persona edita el campo); limpia el intento
  anterior, enfoca el primer campo con error y devuelve las claves sin campo
  en el formulario. `Kole.setFieldError(control, message)` lo hace para un
  campo (mensaje vacío limpia). También funciona en `checkbox-field`.
- `tabs`: las pestañas con enlace (`href`) ya no aparecen subrayadas.
- `form`: `plain` mantiene el marco (encabezado, menú lateral, secciones) sin
  el `<form>`, el CSRF y el pie Cancelar/Guardar — para una pantalla de
  visualización, o una página del menú con varios formularios propios (o
  filas con botón de eliminar). El slot `headerActions` pone botones a la
  derecha del encabezado. Solo en Laravel.
- `Kole::currentRoute($path)`: la app indica a qué ítem del menú pertenece la
  página cuando su dirección no está bajo la del ítem (p. ej. una página de
  ranking que forma parte de "Concursos"). El menú lateral y el breadcrumb
  automático usan esa ruta en lugar de la de la solicitud; queda guardada en
  la solicitud (Octane). Solo en Laravel.
- `breadcrumb`: sección, grupo e ítem con el mismo nombre ("Concursos" ›
  "Concursos" › "Concursos") aparecen una sola vez, manteniendo el paso con
  enlace.
- `form`: en el celular, el menú lateral ocupa todo el ancho (kole-react
  1.4.0).
- `data-kl-tooltip`: cerca del borde de la pantalla, la sugerencia ya no se
  corta palabra por palabra: usa el ancho del texto (hasta 18rem) y se desliza
  hacia dentro de la pantalla, con la flecha todavía apuntando al objetivo.
- `filter-bar`: en el celular, cada campo ocupa toda la línea.

## 1.4.2

CSS de [kole-react 1.3.2](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md).

- `section-header` con el slot `action`: la acción se encoge hasta el ancho
  disponible. En un celular, un `search-input` en la acción se salía del borde
  de la pantalla.

## 1.4.1

CSS de [kole-react 1.3.1](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md).

- `code-block`: la regla que mantiene el código del tamaño del bloque es más
  específica y ya no depende del orden del CSS (la del `message`,
  `.kl-message-content code`, podía achicarlo). Sin cambio visible en la 1.4.0.

## 1.4.0

CSS de [kole-react 1.3.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md).

- Colores del resaltado de sintaxis: tokens `--code-*` (claro y oscuro, 4,5:1
  o más sobre `--code-bg`) para las clases `.token.*` (los nombres que escribe
  Prism), en `code-block` y en el código de `article-content`. kole sigue sin
  resaltador: `Kole.setCodeHighlighter(fn)` registra el de la aplicación
  (recibe cada `<code>`; registrado después, colorea los bloques que ya están
  en la página). Sin registro, kole usa `window.Prism.highlightElement` si
  Prism está en la página.
- `article-content`: cada `pre > code` del texto recibe el diseño de
  `code-block` (lenguaje por la clase `language-*`, botón Copiar,
  desplazamiento), sin cambiar el HTML guardado; `:code-blocks="false"` lo
  desactiva. Una línea de código larga ya no ensancha la página (el artículo se
  encoge con su columna), y el `code` dentro de un párrafo tiene estilo propio.
- `code-block` al imprimir: sin el botón Copiar, y las líneas largas se parten.

## 1.3.0

CSS de [kole-react 1.2.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md).

- `page-header`: `back` (dirección) muestra el botón redondo de volver (flecha)
  antes del ícono, como en `<x-kole::form back>`.
- `app-shell`: un nombre o correo largo en el perfil de la barra superior y en
  el encabezado del menú de la cuenta termina con puntos suspensivos (el texto
  completo queda en el `title`); el botón del perfil mide como máximo 17rem de
  ancho y el menú de la cuenta, 22rem.

## 1.2.0

- Carga de página: cuando la página siguiente tarda más de 200 ms, kole.js
  muestra el `<x-kole::loading>` bloqueante (anillo girando en el centro de la
  pantalla) hasta que llega. Vale para enlaces del mismo origen, formularios,
  filas y tarjetas clicables (`data-href`) y eventos del calendario.
  `data-kl-no-loading` lo desactiva en un enlace, formulario o ancestro (úselo
  en descargas de archivos); `data-kl-loading-logo` en `<html>` muestra el
  logo; `Kole.pageLoading.start()` / `.done()` para el JS propio de la
  aplicación. Fondo claro que aparece poco a poco
  (`--kl-page-loading-backdrop`), para que la pantalla no parpadee oscura entre
  páginas. Vea README → Page loading.

## 1.1.0

Componentes para plataformas de cursos y la solución CLMS en el workbench, como
en [kole-react 1.1](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md).

- `app-shell` con `footer`: la página de formulario (`<x-kole::form>`) y las
  pestañas de la página ya no se desplazan la altura del pie cuando el
  contenido es corto. La estructura mide el pie en `--footer-h` y las páginas
  de altura completa lo descuentan.
- `login-screen`: slot `beforeSubmit`, dentro del formulario justo antes del
  botón Entrar (p. ej. un captcha que solo aparece después de intentos
  fallidos), y slot `codeActions`, debajo del código en el diálogo de
  verificación en dos pasos (p. ej. "Usar un código de recuperación");
  `trust-device-hint` cambia la pista de "Confiar en este dispositivo" (p. ej.
  "por 30 días").
- `video-player`: reproductor de video HTML5 con controles propios (play,
  tiempo, volumen, velocidad, subtítulos, picture-in-picture y pantalla
  completa), atajos de teclado y reanudación donde se quedó. El final del video
  dispara `kl-video-ended`. `Kole.formatVideoTime()` formatea un tiempo como el
  reproductor. Modo Vimeo (`provider="vimeo"`, o un `src` de vimeo.com): el
  reproductor de Vimeo en el mismo marco, con `kl-video-ended`,
  `kl-video-progress`, `resume-key` y `start-at` por los mensajes del
  reproductor (sin SDK); `Video::vimeoPlayerUrl()` convierte una dirección de
  Vimeo en la del reproductor. Cada clase elige si el video viene de S3 o de
  Vimeo.
- `course-card`: tarjeta de curso con imagen, progreso, badge y acción.
- `lesson-list`: módulos y clases con duración, clase actual, clases vistas y
  progreso por módulo; `toggle-action` envía la marca de "vista". Dentro de una
  caja de altura fija la lista se desplaza y los módulos mantienen su altura.
  La `action` de una clase pone un botón propio al final de la línea (p. ej.
  reiniciar las visualizaciones), solo con ícono, con pista y sus `attributes`.
- `qa-list`: preguntas y respuestas (foro del grupo) con autor, fecha
  relativa, adjuntos y la respuesta del profesor destacada. La `answerAction`
  propia de una pregunta gana a la de la lista (una ruta con la pregunta en el
  camino), `answer-field` renombra `text` y `answer-file` permite un archivo en
  la respuesta (formulario multipart).
- `password-field`: `requirements` muestra la lista de las reglas de la
  `policy` debajo del campo, cada ítem encendiéndose mientras la persona
  escribe. La política recibe `max` (longitud máxima) y `symbols` (los símbolos
  que acepta el servidor; añaden el ítem "Solo alfabeto latino" y la
  validación rechaza otros caracteres).
- `video-player`: `resume-at` (segundos) reanuda desde una posición que guarda
  la aplicación (p. ej. por alumno y clase en la base de datos); gana al
  `resume-key` del navegador. "Desde el inicio" dispara `kl-video-progress` con
  0 segundos, para que la aplicación pueda borrar la posición.
- `dropdown-menu`, `lesson-list` y `kanban`: los atributos armados en PHP (los
  `attributes` de un ítem, los filtros de una tarjeta) se escapan con
  `Celke\Kole\Attributes::bag()`. Antes, un valor con comillas (p. ej. un
  `json_encode` en un `data-*`) rompía el atributo, porque el bag de Laravel
  solo cambia `"` por `\"`.
- `permission-matrix`: matriz de perfiles × permisos, agrupada, con perfil
  bloqueado y marcado del grupo completo; envía `permissions[role][]` y
  dispara `kl-permission-change`.
- `login-screen`:
  - `default-user` y `default-password` rellenan el formulario (cuentas de
    demostración y de pruebas; nunca una contraseña real);
  - el slot predeterminado cambia el formulario de entrada por otro en el
    mismo marco (registro, olvidé la contraseña, nueva contraseña);
  - `identifier="email"` usa `email-field`;
  - `password-link-label`: texto del enlace "olvidé la contraseña".
- `progress`: `format` recibe el texto listo (`"7/10"`) o una función
  `fn ($value, $max)`; también es el `aria-valuetext`.
- `checkbox-field`: `:unchecked-value="false"` quita el input oculto (con
  `null`, el `@props` de Blade vuelve al valor predeterminado). Con `required`,
  enviar el formulario sin marcar muestra el error, y
  `data-kl-required-message` cambia el texto.
- `select-field`: con `required`, `data-kl-required-message` cambia el texto
  que se muestra cuando el formulario se envía vacío.
- `field`: sin espacio entre la etiqueta y el asterisco de obligatorio, y
  `permission-matrix` sin espacio entre el perfil y el candado (hacían la
  etiqueta y las columnas de 1 a 3 px más anchas que en kole-react).
- Íconos nuevos: `archive`, `archive-restore`, `volume-x`, `captions`,
  `picture-in-picture-2` y `rotate-ccw`.
- Workbench:
  - Soluciones > CLMS: las 27 pantallas del demo de kole-react (área del
    alumno, administración, correo, importación y videos), cada una con rutas
    que guardan en la sesión y vuelven con un aviso. La importación, la
    descarga de Vimeo y la subida a S3 corren en el servidor y la página sigue
    el progreso;
  - Sitio > Cursos: lista de cursos, página del curso, formulario de material
    gratuito y el curso en HTML (con y sin la cuenta regresiva), con el
    course-html.css/course-html.js de kole-react.

## 1.0.0

La API pasa al inglés, junto con
[kole-react 1.0](https://github.com/celkecursos/kole-react/blob/main/CHANGELOG.es.md):
componentes, props, valores, slots, clases CSS, atributos `data-*`, clases y
métodos PHP, claves de la config, la API de JS y las claves del navegador. El
comportamiento no cambia, y el aspecto solo cambia en el encabezado del
formulario (vea abajo). Los textos que muestran los componentes (`Salvar`,
`Buscar no sistema…`, `Nenhum registro encontrado`) siguen en portugués.

**Cómo actualizar:** con la aplicación funcionando en 0.x, en una rama limpia,
ejecute en la raíz de la aplicación (necesita kole-react 1.0.1 o posterior, el
primero con los nombres de kole-laravel):

```sh
npx -p @celke/kole-react@1 kole-migrate             # simulación: lista lo que cambiaría
npx -p @celke/kole-react@1 kole-migrate --write     # aplica (.blade.php, .css, .js, .ts)
composer require celke/kole-laravel:^1.0            # solo después
```

Luego corrija lo que el script lista en "Para revisar a mano", ejecute las
pruebas de la aplicación y recorra las pantallas. Lea abajo lo que el script no
cambia.

### Lo que el script cambia en las vistas

- Componentes: `pagina` → `page`, `tema-inicial` → `initial-theme`,
  `estrutura` → `app-shell`, `cabecalho-pagina` → `page-header`, `trilha` →
  `breadcrumb`, `tela-login` → `login-screen`, `botao` → `button`,
  `acao-linha` → `row-action`, `form-secao` → `form-section`, `campo` →
  `field`, `campo-texto` → `text-field`, `campo-senha` → `password-field`,
  `campo-textarea` → `textarea-field`, `campo-select` → `select-field`,
  `campo-marcacao` → `checkbox-field`, `tabela` → `table`, `tabela-ordenar` →
  `table-sort`, `paginacao` → `pagination`, `vazio` → `empty-state`, `icone` →
  `icon`, `alerta` → `alert`, `dialogo` → `dialog`, `confirmacao` →
  `confirm`. `form`, `card`, `status`, `badge`, `avatar` y `toasts` mantienen
  el nombre. El prefijo `x-kole::` sigue.
- Props, como en kole-react (`rotulo` → `label`, `icone` → `icon`, `titulo` →
  `title`, `severidade` → `severity`, `aparencia` → `appearance`, `nome` →
  `name`, `valor` → `value`, `obrigatorio` → `required`, `dica` → `tooltip`,
  `erro` → `error`, `opcoes` → `options`, `aberto` → `open`…), más las que solo
  existen en Blade: `metodo` → `method`, `confirmar` → `confirm`, `voltar` →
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
  `claro`/`escuro`/`sistema` → `light`/`dark`/`system`; densidad `compacta`/
  `confortavel`/`espacosa` → `compact`/`comfortable`/`spacious`;
  `checkbox-field` `aparencia="chave"` → `appearance="switch"`; `table`
  `grade` → `grid` (el predeterminado es `striped`); `login-screen`
  `modelo="conteudo"` → `variant="content"`. Los valores literales en props
  enlazadas también cambian (`:severity="$active ? 'ok' : 'neutra'"`).
- Slots: `acoes` → `actions`, `rodape` → `footer`, `rodapeSidebar` →
  `sidebarFooter`, `complementosTopbar` → `topbarExtras`, `ferramentas` →
  `tools`, `cabecalho` → `header`, `sufixo` → `suffix`, `depois` → `after`.
- Claves de arrays escritos en la vista y entregados a una prop de kole
  (`:environment="['rotulo' => 'Homologação']"` → `['label' => …]`).
- Clases CSS: el prefijo `lp-` pasó a `kl-`, con nombres en inglés, las mismas
  de kole-react 1.0 (`lp-tbl-col-acoes` → `kl-table-col-actions`, `lp-col-2` →
  `kl-col-2`), más las que solo existen en Blade (`lp-so-movel` →
  `kl-mobile-only`, `lp-nao-movel` → `kl-desktop-only`, `lp-sel-nativo` →
  `kl-native-select`, `lp-colunas-N` → `kl-columns-N`, `lp-conteudo` →
  `kl-content`…). Las clases de estado también (`is-destaque` →
  `is-featured`, `is-centro` → `is-center`, `is-direita` → `is-right`),
  cuando están dentro de un componente de kole o junto a una clase de kole.
- Atributos `data-*`: `data-lp-*` pasó a `data-kl-*` en inglés
  (`data-lp-confirmar` → `data-kl-confirm`, `data-lp-confirmar-titulo` →
  `data-kl-confirm-title`, `data-lp-confirmar-rotulo` → `data-kl-confirm-label`,
  `data-lp-confirmar-severidade` → `data-kl-confirm-severity`, `data-lp-abrir`
  → `data-kl-open`, `data-lp-fechar` → `data-kl-close`, `data-lp-dica` →
  `data-kl-tooltip`, `data-lp-enviar-ao-mudar` → `data-kl-submit-on-change`;
  55 en total).
- Tokens CSS y la API de JS en los archivos `.css` y `.js` de la aplicación,
  según la tabla de kole-react (`--pri` → `--primary`, `Kole.confirmar` →
  `Kole.confirm`).

### Lo que sigue funcionando sin cambios (hasta la 2.0)

El script no toca el PHP, así que la 1.0 lee el formato de la 0.x y lo
convierte:

- Claves de arrays entregados al paquete: menú (`rotulo`, `icone`, `itens`,
  `filhos`, `parametros`, `visivel`, `desabilitado`, `recarregar`), usuario
  (`nome`, `cargo`, `foto`), menú del usuario (`metodo`, `destrutivo`,
  `divisorAntes`, `alvo`, `confirmar`), notificaciones (`titulo`, `tempo`,
  `naoLida`), ítems de la ruta de navegación, opciones de `select-field` y
  mensajes de la sesión (`['titulo' => …, 'detalhe' => …]`). La clave de la
  1.0 gana cuando están las dos.
- Valores de severidad dentro de esos arrays (`ok`, `err`…).
- Un `config/kole.php` de la 0.x ya publicado (`marca`, `tema`, `densidade`,
  `ambiente`, `versao`; valores `escuro`, `compacta`, `ok`, `arquivo`…).
- Nombres de métodos: `Kole::usuario()` → `user()`, `menuUsuario()` →
  `userMenu()`, `notificacoes()` → `notifications()`, `menuParaInertia()` →
  `menuForInertia()`, `trilha()` → `breadcrumb()`, `marca()` → `brand()`…;
  `Icons::registrar()` → `register()`; los métodos de `Menu`, `Field`, `Url` y
  `Scripts` también.
- Nombres de clases: `Celke\Kole\Icones` → `Celke\Kole\Icons`,
  `Celke\Kole\Campo` → `Celke\Kole\Field`, `Celke\Kole\Navegacao\Menu` →
  `Celke\Kole\Navigation\Menu`.
- La API de JS: `Kole.iniciar`, `confirmar`, `abrirDialogo`, `fecharDialogo`,
  `definirTema`, `alternarTema`, `definirDensidade`, `tema` y `densidade` son
  alias de `start`, `confirm`, `openDialog`, `closeDialog`, `setTheme`,
  `toggleTheme`, `setDensity`, `theme` y `density`. `Kole.toast()` recibe
  `severity`, `title` y `detail`.
- Preferencias del navegador: tema y densidad están en `kl-preferences`
  (`{ theme, density, language }`, valores en inglés), la misma clave de
  kole-react 1.0. La 1.0 convierte `lp-preferencias` (y lo borra) y lee
  `lp-sidebar-expandida` mientras `kl-sidebar-expanded` no existe: nadie pierde
  su elección.

### Qué revisar a mano

- **El `rota` del menú pasó a `href`** (una URL lista); `route` sigue siendo el
  nombre de la ruta de Laravel. La clave antigua `rota` sigue funcionando.
- **Parámetros de la URL**: `table-sort` arma `?sort=…&direction=…` (era
  `ordenar` y `direcao`) y el selector de ítems por página `?per_page=N` (era
  `por_pagina`). Los controllers que los leen necesitan los nombres nuevos, o
  pase los antiguos con `param`, `direction-param` y `per-page-param`.
- **Encabezado del formulario**: `<x-kole::form>` abre con la misma tarjeta de
  `page-header` (`kl-form-head` > `kl-header`), como en kole-react 1.0. El CSS
  de la aplicación que apuntaba al encabezado antiguo necesita una revisión.
- El CSS de la aplicación que apunta a clases `lp-` fuera de archivos `.css`
  (en strings de PHP, por ejemplo) y las pruebas que leen la clave
  `lp-preferencias`.
- Las claves de la sesión (`sucesso`, `aviso`, `erro`) no cambian: son de la
  aplicación.
- Las vistas personalizadas (`vendor:publish --tag=kole-views`) deben
  publicarse de nuevo: los nombres de los archivos cambiaron.

### Componentes nuevos

Los mismos de kole-react, con el mismo HTML y el mismo aspecto:

- Página: `welcome` (encabezado de la página inicial con saludo y último
  acceso), `error-screen` (401, 404, 500…).
- Acciones: `button-group`, `button-toolbar`, `close-button`.
- Formulario: `currency-field` (se escribe desde la derecha, envía el número;
  `currency` BRL, USD, EUR…), `state-field` (UF), `person-type-field`,
  `rating` (estrellas o corazones, como campo de formulario o solo lectura).
- Datos: `card-list`, `list` + `list-item`, `details`, `stat` + `stat-group`,
  `chip`, `money` + `amounts` + `hide-amounts-button`, `license-plate`.
- Contenido: `quote`, `code-block` (con copiar), `image`, `figure`,
  `collapsible` (abierto por cualquier `data-kl-toggle="id"`).
- Feedback: `progress`, `spinner`, `loading`, `skeleton`.
- `avatar` recibe `size`; `avatar-group` (avatares superpuestos con "+N").
- `photo`: marco de foto en tamaño de lectura (fondo desenfocado, sm/md/lg,
  slots `noPhoto` y `overlay`); `zoomable` abre un diálogo de galería que pasa
  con botones o ← →.
- `card` recibe el slot `media` (`media-position`: top, base, left, right,
  background) y el slot `actions`, como en kole-react; `card-group` junta
  tarjetas en una sola franja.
- Campos brasileños, sobre `typed-field` (máscara, placeholder y validación
  mientras se escribe, de `Celke\Kole\FieldTypes`): `cpf-field`, `cnpj-field`,
  `cpf-cnpj-field`, `cep-field`, `email-field`,
  `phone-field`, `license-plate-field`, `renavam-field`, `chassis-field`,
  `cnh-field`, `imei-field`; también `integer-field`, `date-field`,
  `time-field`, `city-field` y `multi-state-field`.
- Más campos de formulario: `choice-group` (segmentado o radio),
  `toggle-group`, `search-field`, `search-input`, `picklist` (disponibles ×
  seleccionados), `attachment-field` (zona para soltar, abre el adjunto en
  `file-viewer`). `select-field` recibe `with-search` (`true` = escribir en el
  campo, `panel` = un cuadro de búsqueda arriba de la lista, con lo encontrado
  subrayado) y el placeholder predeterminado "Selecione".
- Tablas: `table-select-all` + `table-select` (selección única o múltiple,
  evento `kl-selection`), filas clicables (`<tr data-kl-row>` →
  `kl-row-click`, o `data-href`), estado de error (`error`, `reload-href`,
  `reloadable`) y `filter-bar` (filtros por GET con Buscar, Limpiar y los
  chips aplicados). `table-sort` recibe `first-direction` (desc para fechas y
  montos).
- Navegación y superposiciones: `dropdown-menu` (ítems, `split`, panel libre;
  `offset`, `reference`, `large-screen-align`), `popover`, `tabs` + `tab`,
  `accordion` + `accordion-item`, `carousel`, `command-search`,
  `context-switcher` (Personal × Empresa, la empresa del grupo),
  `language-picker`, `pill-filter`, `period-navigator` (mes, trimestre, año o
  intervalo en la query string, leído con `Celke\Kole\Period::fromRequest()`).
- `app-shell` recibe el slot `context` (un `context-switcher` a la izquierda
  de la barra superior); `dialog` recibe `scroll`, `full-screen-below`,
  `animation` y el tamaño `xlarge`; `card` recibe `collapsible`,
  `full-screen`, `dismissible`, el slot `details` y `clickable`/`href`;
  `card-list` recibe `refreshing` y `reloadable`.
- Gráficos (`resources/js/charts.js`, dibujados al ancho del contenedor, con la
  tabla "ver datos" ya en el HTML): `chart`, `line-chart`, `bar-chart`
  (vertical, horizontal, divergente), `combo-chart`, `donut-chart`
  (`selectable` dispara `kl-slice`), `scatter-chart` (línea de regresión),
  `heatmap` y `sparkline`. Formatos de los ejes: `currency`, `currencyWhole`,
  `currencyCompact` (R$ 12 mil), `percent` e `integer`. `chart` recibe
  `loading` y `rating`; `stat` recibe `trend` (un sparkline) y `animation`.
- Datos: `due-badge` (vencido, hoy, pronto; `Celke\Kole\Due`),
  `priority-badge`, `tag`, `with-badge` (punto o conteo sobre una esquina),
  `task-list`, `sources` (las citas de un mensaje).
- Tableros: `drag-board` + `drag-column` + `drag-item` + `drag-handle`
  (ordenar y mover con mouse, toque o teclado) y `kanban` + `kanban-card`
  (columnas con límite, filtros, acciones de la columna).
- Calendario: `calendar` (mes, semana, día y lista; eventos recurrentes,
  arrastrar para reprogramar, inicio de la semana, filtros) y `mini-calendar`.
- Chat: `chat`, `message`, `message-input` (adjuntos, Enviar ⇄ Detener),
  `chat-welcome`, `chat-list` (búsqueda, `confirm-delete`) y `chat-widget`
  (flotante). `Kole.chat.add()`, `Kole.chat.update()` y
  `Kole.chat.setGenerating()` reciben las respuestas que llegan después (p. ej.
  Echo).
- Archivos: `file-viewer` (imagen con zoom y rotación, PDF, video, audio) y
  `Celke\Kole\Attachment`.
- Páginas de sitio: `site-shell`, `site-section`, `site-footer`,
  `hero-section`, `section-header`, `feature-card`, `content-card`,
  `pricing-card`, `testimonial-card`, `stats-bar`, `numbered-list`,
  `cta-banner`, `newsletter`, `table-of-contents` y `article-content`.
- `rating` recibe `action` (envía la elección por POST en JSON), `busy-text` y
  los eventos `kl-rating` (con `wait(promise)`) y `kl-rating-hover`.
- `collapsible` se abre por `data-kl-toggle` con varios ids (`"a b"`).
- Sitio de documentación dentro del paquete: `composer serve` (workbench de
  Orchestra Testbench), con las mismas páginas, menú y textos del demo de
  kole-react.
- PHP: `Celke\Kole\Format` (moneda, número, porcentaje y fechas en pt-BR, sin
  ext-intl), `Celke\Kole\Domain` (estados y tipos de persona) y
  `Celke\Kole\Css` (tamaños que vienen de datos por `data-kl-vars`, aplicados
  por kole.js: sin `style` inline, así una CSP estricta sigue funcionando).
- PHP: `Celke\Kole\Text` (listas, montos en letras, nombres, fechas
  brasileñas, tiempo relativo y títulos de pantalla, como los utils de
  kole-react), `Celke\Kole\Period`, `Celke\Kole\Due`, `Celke\Kole\Chart`,
  `Celke\Kole\FieldTypes` y `Celke\Kole\Url` (solo rutas relativas, anclas y
  esquemas seguros en un `href` o `src` que viene de datos: nada de
  `javascript:`).
- JS: el comportamiento de estos componentes está en
  `resources/js/components.js`, `fields.js`, `widgets.js`, `board.js`,
  `kanban.js`, `charts.js`, `chat.js` y `calendar.js`, todos importados por
  `kole.js` (nada cambia en el import de la aplicación).

### Otros cambios

- El contenido de `<x-kole::app-shell>` apila sus bloques (encabezado, tabla,
  tarjetas…) con 1rem de separación, como las páginas de kole-react: antes, el
  encabezado de la página tocaba la tabla. Quite su propio `mt-4` entre esos
  bloques.
- Marca: `KOLE_BRAND_NAME` y `KOLE_BRAND_SUBTITLE` en el .env; el subtítulo
  predeterminado es "Painel administrativo", como en el demo de kole-react.
- Versión automática: `config('kole.version')` tiene `auto` como valor
  predeterminado, que lee la `version` del composer.json de la aplicación,
  luego la del package.json, luego la etiqueta más reciente de git
  (`KOLE_VERSION` en el .env la sustituye; `null` la oculta). La pantalla de
  inicio de sesión también muestra la versión, al pie de la tarjeta
  (`:version="false"` la oculta).
- CSS copiado de @celke/kole-react 1.0 (clases `kl-`, tokens en inglés,
  `styles.css`). Use kole-react 1.0 con kole-laravel 1.0 en una aplicación que
  tenga los dos.
- Archivos del paquete en inglés:
  `resources/views/components/app-shell.blade.php`, `src/Icons.php`,
  `src/Field.php`, `src/Navigation/Menu.php`, `resources/js/initial-theme.js`,
  `resources/js/app-shell-init.js`, `resources/icons/`,
  `resources/css/kole-react/styles.css` y `scripts/sync-kole-react.mjs`. La
  vista de la paginación es `kole::pagination.laravel` (era
  `kole::paginacao.laravel`).
- `config('kole.scripts')`: `inline` o `file` (`arquivo` sigue funcionando).
- Comentarios del código en inglés.
- Textos de los componentes en portugués, inglés o español: `lang/pt_BR`,
  `lang/en` y `lang/es`, el middleware `SetLanguage` y
  `<x-kole::app-shell :languages="['pt-BR', 'en', 'es']">` (el selector de la
  barra superior). El pt-BR sigue siendo el predeterminado. Los textos que
  muestra kole.js vienen de `Celke\Kole\Messages`, impresos como datos JSON (la
  CSP estricta sigue funcionando).
- `stat` recibe HTML como `value` (p. ej. un monto con su versión oculta); el
  nombre del enlace de la tarjeta queda solo con el texto visible.
- `donut-chart`: con la leyenda abajo, hacer clic y pasar el mouse sobre una
  porción usaban la posición equivocada (la porción bajo el puntero no era la
  elegida) y el clic se perdía; las porciones también mantienen sus elementos
  mientras están destacadas.
- `Celke\Kole\Css` (`data-kl-vars`) también acepta `min-width`, `max-width`,
  `min-height`, `max-height`, `aspect-ratio` y `left`.

## 0.1.0

Primera versión.

- Layout `<x-kole::estrutura>` igual a la `Estrutura` de kole-react: barra
  lateral plegable (recordada en el navegador), grupos en acordeón o en panel
  lateral, cajón en el celular, barra superior con búsqueda del menú (Ctrl+K),
  densidad, tema, notificaciones y menú del usuario.
- Menú registrado una vez con `Kole::menu()`: un ítem con ruta inexistente, sin
  permiso (`can`) o un grupo vacío desaparecen sin error; ítem activo por la
  ruta más específica; ruta de navegación automática; `Kole::menuParaInertia()`
  entrega el mismo menú en el formato de kole-react.
- Componentes: `pagina`, `tema-inicial`, `cabecalho-pagina`, `trilha`,
  `tela-login`, `botao`, `acao-linha`, `form`, `form-secao`, `campo`,
  `campo-texto`, `campo-senha`, `campo-textarea`, `campo-select`,
  `campo-marcacao`, `tabela`, `tabela-ordenar`, `paginacao`, `card`, `status`,
  `badge`, `avatar`, `vazio`, `icone`, `alerta`, `dialogo`, `confirmacao` y
  `toasts`.
- Campos ligados a `old()` y a `$errors`; paginación de Laravel; los mensajes
  de la sesión se vuelven avisos; confirmación por `data-lp-confirmar`.
- CSS copiado de @celke/kole-react 0.2.0 (capa `@layer kole`, tema `sistema`,
  puente de Tailwind) y 117 íconos de Lucide 1.60.0.
- JS sin dependencia y compatible con CSP estricta (nonce de Vite o scripts en
  archivo; sin `style`/`on*` inline ni `eval`).
- Requiere PHP 8.2+ y Laravel 12 o 13 (CI con PHP 8.2, 8.3 y 8.4); probado
  también con Playwright en un proyecto Laravel 13 nuevo.
