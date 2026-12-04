<?php

/*
| Title, summary, icon and examples of each documentation page, taken from kole-react's
| demo (pt-BR dictionary + docs/pages/components) by a script, so both sites say the same.
*/
return [
    'pages' => [
        'accordion' => [
            'title' => 'Acordeão',
            'summary' => 'Seções que abrem e fecham: perguntas frequentes, grupos de configurações, detalhes opcionais.',
            'icon' => 'list',
            'key' => 'accordion',
            'examples' => [
                ['id' => 'accordion/Basic', 'title' => 'Básico', 'section' => 'basic'],
                ['id' => 'accordion/Variants', 'title' => 'Variantes', 'section' => 'variants'],
            ],
        ],
        'alert' => [
            'title' => 'Alerta',
            'summary' => 'Mensagem fixa na página: informação, sucesso, atenção ou erro. Para avisos passageiros, use o toast.',
            'icon' => 'triangle-alert',
            'key' => 'alert',
            'examples' => [
                ['id' => 'alert/Severities', 'title' => 'Severidades', 'section' => 'severities'],
                ['id' => 'alert/Appearances', 'title' => 'Aparências', 'section' => 'appearances'],
                ['id' => 'alert/Actions', 'title' => 'Com ação e fechar', 'section' => 'actionClose'],
            ],
        ],
        'app-shell' => [
            'title' => 'Estrutura',
            'summary' => 'A moldura do sistema: menu lateral recolhível com seções e submenus, barra do topo com busca, tema, notificações e usuário, trilha automática e rodapé.',
            'icon' => 'layout-grid',
            'key' => 'appShell',
            'examples' => [],
        ],
        'avatar' => [
            'title' => 'Avatar',
            'summary' => 'Foto ou iniciais de uma pessoa ou empresa, com contagem ou ponto de status no canto (WithBadge) e avatares sobrepostos com +N (AvatarGroup).',
            'icon' => 'circle-user',
            'key' => 'avatar',
            'examples' => [
                ['id' => 'avatar/Basic', 'title' => 'Foto, iniciais e badge', 'section' => 'photoInitialsBadge'],
                ['id' => 'avatar/Group', 'title' => 'Grupo de avatares', 'section' => 'avatarGroup'],
            ],
        ],
        'badge' => [
            'title' => 'Badge',
            'summary' => 'Etiqueta curta para contagem, categoria ou novidade.',
            'icon' => 'tag',
            'key' => 'badge',
            'examples' => [
                ['id' => 'badge/Colors', 'title' => 'Cores', 'section' => 'colors'],
                ['id' => 'badge/Appearances', 'title' => 'Aparência, formato e tamanho', 'section' => 'appearanceShapeSize'],
                ['id' => 'badge/InTitle', 'title' => 'Em títulos e botões', 'section' => 'headingsButtons'],
            ],
        ],
        'breadcrumb' => [
            'title' => 'Trilha',
            'summary' => 'O caminho até a página atual (breadcrumb), com separador, ícones e aparência configuráveis.',
            'icon' => 'chevrons-right',
            'key' => 'breadcrumb',
            'examples' => [
                ['id' => 'breadcrumb/Basic', 'title' => 'Separadores e aparências', 'section' => 'separatorsAppearances'],
            ],
        ],
        'button-group' => [
            'title' => 'Grupo de botões',
            'summary' => 'Botões colados num bloco (ButtonGroup), alinhados numa barra (ButtonToolbar) ou funcionando como seletor (ToggleGroup).',
            'icon' => 'layout-grid',
            'key' => 'buttonGroup',
            'examples' => [
                ['id' => 'button-group/Group', 'title' => 'Grupo', 'section' => 'group'],
                ['id' => 'button-group/Toggle', 'title' => 'Alternância', 'section' => 'toggle'],
                ['id' => 'button-group/Bar', 'title' => 'Barra de botões', 'section' => 'buttonBar'],
            ],
        ],
        'button' => [
            'title' => 'Botão',
            'summary' => 'Dispara uma ação. Tem oito cores, seis aparências, três tamanhos, ícone, estado de carregando e modo alternância.',
            'icon' => 'square-mouse-pointer',
            'key' => 'button',
            'examples' => [
                ['id' => 'button/Basic', 'title' => 'Básico', 'section' => 'basic'],
                ['id' => 'button/Colors', 'title' => 'Cores', 'section' => 'colors'],
                ['id' => 'button/Appearances', 'title' => 'Aparências', 'section' => 'appearances'],
                ['id' => 'button/Sizes', 'title' => 'Tamanhos e formato', 'section' => 'sizesShape'],
                ['id' => 'button/Icons', 'title' => 'Com ícone', 'section' => 'icon'],
                ['id' => 'button/States', 'title' => 'Carregando, desabilitado e alternância', 'section' => 'loadingDisabledToggle'],
            ],
        ],
        'calendar' => [
            'title' => 'Calendário',
            'summary' => 'Agenda de eventos nas visões mês, semana, dia e lista, em pt-BR, com arrastar, eventos que se repetem e o MiniCalendar para a coluna lateral. O app guarda e busca os eventos; o calendário mostra e avisa as mudanças.',
            'icon' => 'calendar',
            'key' => 'calendar',
            'examples' => [
                ['id' => 'calendar/Month', 'title' => 'Visão mês', 'section' => 'monthView'],
                ['id' => 'calendar/Week', 'title' => 'Visão semana', 'section' => 'weekView'],
                ['id' => 'calendar/List', 'title' => 'Visão lista', 'section' => 'listView'],
                ['id' => 'calendar/Drag', 'title' => 'Arrastar e esticar', 'section' => 'dragStretch'],
                ['id' => 'calendar/Repeat', 'title' => 'Série semanal e minicalendário', 'section' => 'weeklySeriesMiniCalendar'],
                ['id' => 'calendar/Registration', 'title' => 'Cadastro e edição (com Repete)', 'section' => 'createEditRepeat'],
            ],
        ],
        'card-list' => [
            'title' => 'Lista de cards',
            'summary' => 'A mesma listagem da Table, em grade de cards: com paginação e os estados de carregando, vazio e erro.',
            'icon' => 'layout-grid',
            'key' => 'cardList',
            'examples' => [
                ['id' => 'card-list/Basic', 'title' => 'Básico com paginação', 'section' => 'basicPagination'],
            ],
        ],
        'card' => [
            'title' => 'Card',
            'summary' => 'Caixa de conteúdo com título, mídia, ferramentas, ações e rodapé. Pode recolher, abrir em tela cheia, sair da tela e ser clicável.',
            'icon' => 'layers',
            'key' => 'card',
            'examples' => [
                ['id' => 'card/Basic', 'title' => 'Título, mídia e borda', 'section' => 'titleMediaBorder'],
                ['id' => 'card/Tools', 'title' => 'Recolher, tela cheia e fechar', 'section' => 'collapseFullScreenClose'],
                ['id' => 'card/Group', 'title' => 'Grupo de cards', 'section' => 'cardGroup'],
            ],
        ],
        'carousel' => [
            'title' => 'Carrossel',
            'summary' => 'Slides de imagens com título e descrição, setas, indicadores, troca automática e arrastar no celular.',
            'icon' => 'image',
            'key' => 'carousel',
            'examples' => [
                ['id' => 'carousel/Basic', 'title' => 'Com controles e indicadores', 'section' => 'controlsIndicators'],
            ],
        ],
        'charts' => [
            'title' => 'Gráficos',
            'summary' => 'Gráficos em SVG próprio, sem biblioteca externa: linha, barras, combinado (barras e linha com dois eixos), dispersão, rosca e mapa de calor. Seguem o tema e a densidade.',
            'icon' => 'chart-line',
            'key' => 'charts',
            'examples' => [
                ['id' => 'charts/Line', 'title' => 'Linha com área e meta', 'section' => 'lineAreaTarget'],
                ['id' => 'charts/Bars', 'title' => 'Barras', 'section' => 'bars'],
                ['id' => 'charts/Combined', 'title' => 'Barras e linha, dois eixos', 'section' => 'barsLineTwoAxes'],
                ['id' => 'charts/Donut', 'title' => 'Rosca: participação por categoria', 'section' => 'donutShareCategory'],
                ['id' => 'charts/Heatmap', 'title' => 'Mapa de calor', 'section' => 'heatMap'],
            ],
        ],
        'chat' => [
            'title' => 'Conversa',
            'summary' => 'Chat completo: a área que rola e acompanha a última mensagem, os balões de cada autor com os estados de envio, e o campo com Enter para enviar. Para assistentes de IA: histórico, tela inicial com sugestões, anexos, código com copiar e o chat flutuante do site.',
            'icon' => 'message-square',
            'key' => 'chat',
            'examples' => [
                ['id' => 'chat/Basic', 'title' => 'Chat', 'section' => 'chat'],
                ['id' => 'chat/States', 'title' => 'Estados da mensagem', 'section' => 'messageStates'],
                ['id' => 'chat/History', 'title' => 'Histórico de conversas', 'section' => 'chatHistory'],
                ['id' => 'chat/Home', 'title' => 'Tela inicial com sugestões', 'section' => 'startScreenSuggestions'],
                ['id' => 'chat/Attachments', 'title' => 'Anexos e menu +', 'section' => 'attachmentsMenu'],
                ['id' => 'chat/Code', 'title' => 'Resposta com tabela e código', 'section' => 'answerTableCode'],
                ['id' => 'chat/Floating', 'title' => 'Chat flutuante do site', 'section' => 'websiteFloatingChat'],
            ],
        ],
        'checkbox-field' => [
            'title' => 'Caixa e chave',
            'summary' => 'Sim ou não: caixa de marcação (checkbox) ou chave (switch), com rótulo clicável, dica e erro.',
            'icon' => 'check',
            'key' => 'checkboxField',
            'examples' => [
                ['id' => 'checkbox-field/Basic', 'title' => 'Caixa e chave', 'section' => 'checkboxSwitch'],
            ],
        ],
        'chip' => [
            'title' => 'Chip',
            'summary' => 'Pílula de um filtro aplicado ou valor escolhido, com o campo, o valor e o botão de remover.',
            'icon' => 'tag',
            'key' => 'chip',
            'examples' => [
                ['id' => 'chip/Basic', 'title' => 'Removíveis', 'section' => 'removable'],
            ],
        ],
        'choice-group' => [
            'title' => 'Escolha',
            'summary' => 'Uma opção entre poucas, todas à vista: controle segmentado ou grupo de rádios.',
            'icon' => 'list',
            'key' => 'choiceGroup',
            'examples' => [
                ['id' => 'choice-group/Basic', 'title' => 'Segmentado e rádio', 'section' => 'segmentedRadio'],
            ],
        ],
        'close-button' => [
            'title' => 'Botão fechar',
            'summary' => 'O × padrão de diálogos, cards, alertas e painéis, com nome acessível e área de toque adequada.',
            'icon' => 'x',
            'key' => 'closeButton',
            'examples' => [
                ['id' => 'close-button/Basic', 'title' => 'Variantes', 'section' => 'variants'],
            ],
        ],
        'collapsible' => [
            'title' => 'Recolhível',
            'summary' => 'Só a animação de abrir e fechar, para qualquer conteúdo: o app decide o botão e o estado.',
            'icon' => 'chevron-down',
            'key' => 'collapsible',
            'examples' => [
                ['id' => 'collapsible/Basic', 'title' => 'Com botão', 'section' => 'button'],
            ],
        ],
        'command-search' => [
            'title' => 'Busca global',
            'summary' => 'A busca do topo do sistema: encontra páginas do menu enquanto digita e, com Enter, busca no servidor. Abre com Ctrl K.',
            'icon' => 'search',
            'key' => 'commandSearch',
            'examples' => [
                ['id' => 'command-search/Basic', 'title' => 'Páginas e busca no servidor', 'section' => 'pagesServerSearch'],
            ],
        ],
        'confirm' => [
            'title' => 'Confirmação',
            'summary' => 'O diálogo de \'tem certeza?\' como uma função: await confirmar(...) devolve true ou false. Inclui o atalho de remoção e o aviso de um botão só.',
            'icon' => 'circle-question-mark',
            'key' => 'confirm',
            'examples' => [
                ['id' => 'confirm/Basic', 'title' => 'Confirmar, remover e avisar', 'section' => 'confirmRemoveNotify'],
            ],
        ],
        'context-switcher' => [
            'title' => 'Seletor de contexto',
            'summary' => 'Troca o contexto do sistema inteiro: pessoal ou empresa, a empresa do grupo, a filial, a escola. Fica no topo da AppShell (prop context) ou onde o app quiser.',
            'icon' => 'building-2',
            'key' => 'contextSwitcher',
            'examples' => [
                ['id' => 'context-switcher/Basic', 'title' => 'Pessoal e empresas', 'section' => 'personalCompanies'],
            ],
        ],
        'course-card' => [
            'title' => 'Card de curso',
            'summary' => 'Curso com capa e progresso',
            'icon' => 'play',
            'key' => 'courseCard',
            'examples' => [
                ['id' => 'course-card/Basic', 'title' => 'Não iniciado, em andamento, concluído e indisponível', 'section' => 'states'],
            ],
        ],
        'details' => [
            'title' => 'Detalhes',
            'summary' => 'Par rótulo e valor para telas de visualização: resumo de pedido, perfil, diálogo de detalhes.',
            'icon' => 'file-text',
            'key' => 'details',
            'examples' => [
                ['id' => 'details/Basic', 'title' => 'Coluna e linha', 'section' => 'columnRow'],
            ],
        ],
        'dialog' => [
            'title' => 'Diálogo',
            'summary' => 'Janela sobre a página para uma tarefa curta: cadastro rápido, detalhes, filtros. Pode ser central ou lateral (gaveta).',
            'icon' => 'app-window',
            'key' => 'dialog',
            'examples' => [
                ['id' => 'dialog/Basic', 'title' => 'Básico', 'section' => 'basic'],
                ['id' => 'dialog/Sidebar', 'title' => 'Lateral (gaveta)', 'section' => 'sideDrawer'],
            ],
        ],
        'domain-fields' => [
            'title' => 'UF, cidade e tipo de pessoa',
            'summary' => 'Campos de domínio já com as opções: as 27 UFs, a cidade da UF escolhida e pessoa física ou jurídica.',
            'icon' => 'map-pin',
            'key' => 'domainFields',
            'examples' => [
                ['id' => 'domain-fields/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'drag-board' => [
            'title' => 'Quadro arrastável',
            'summary' => 'Colunas de itens que se reordenam e trocam de coluna arrastando, também pelo teclado. É a base do Kanban e da TaskList.',
            'icon' => 'grip-vertical',
            'key' => 'dragBoard',
            'examples' => [
                ['id' => 'drag-board/Basic', 'title' => 'Grade simples', 'section' => 'simpleGrid'],
                ['id' => 'drag-board/Band', 'title' => 'Faixa, regras de destino e colunas arrastáveis', 'section' => 'stripDestinationRulesDraggable'],
            ],
        ],
        'dropdown-menu' => [
            'title' => 'Menu suspenso',
            'summary' => 'Um botão que abre uma lista de ações. Aceita títulos, divisores, atalhos, links e o modo dividido.',
            'icon' => 'chevron-down',
            'key' => 'dropdownMenu',
            'examples' => [
                ['id' => 'dropdown-menu/Basic', 'title' => 'Básico', 'section' => 'basic'],
                ['id' => 'dropdown-menu/Split', 'title' => 'Botão dividido', 'section' => 'splitButton'],
            ],
        ],
        'empty-state' => [
            'title' => 'Vazio',
            'summary' => 'O que mostrar quando não há nada: lista sem registros, busca sem resultado, caixa de entrada limpa.',
            'icon' => 'inbox',
            'key' => 'emptyState',
            'examples' => [
                ['id' => 'empty-state/Basic', 'title' => 'Com e sem ação', 'section' => 'withoutAction'],
            ],
        ],
        'error-screen' => [
            'title' => 'Tela de erro',
            'summary' => 'Página de erro (401, 404, 500 ou outra) com código, explicação, detalhe técnico e as saídas possíveis.',
            'icon' => 'triangle-alert',
            'key' => 'errorScreen',
            'examples' => [
                ['id' => 'error-screen/Basic', 'title' => 'Não encontrada', 'section' => 'notFound'],
                ['id' => 'error-screen/Server', 'title' => 'Erro do servidor', 'section' => 'serverError'],
            ],
        ],
        'file' => [
            'title' => 'Anexos e fotos',
            'summary' => 'Envio de arquivos com arrastar e soltar, visualizador de imagem com zoom e a foto de uma pessoa ou registro.',
            'icon' => 'paperclip',
            'key' => 'file',
            'examples' => [
                ['id' => 'file/Attachments', 'title' => 'Campo de anexos', 'section' => 'attachmentsField'],
                ['id' => 'file/Photo', 'title' => 'Foto', 'section' => 'photo'],
            ],
        ],
        'filter-bar' => [
            'title' => 'Filtros',
            'summary' => 'Barra de filtros de listagem: campos, Consultar, Limpar e os chips dos filtros aplicados.',
            'icon' => 'funnel',
            'key' => 'filterBar',
            'examples' => [
                ['id' => 'filter-bar/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'form' => [
            'title' => 'Formulário',
            'summary' => 'Moldura de cadastro: em página (com menu lateral de etapas) ou em modal. Traz título, Salvar/Cancelar, pendências e a grade dos campos.',
            'icon' => 'file-pen',
            'key' => 'form',
            'examples' => [
                ['id' => 'form/Modal', 'title' => 'Em modal', 'section' => 'modal'],
                ['id' => 'form/Sections', 'title' => 'Seções e grade', 'section' => 'sectionsGrid'],
            ],
        ],
        'image' => [
            'title' => 'Imagem e figura',
            'summary' => 'Imagem responsiva com cantos, proporção, miniatura e alinhamento; a Figure acrescenta a legenda.',
            'icon' => 'image',
            'key' => 'image',
            'examples' => [
                ['id' => 'image/Basic', 'title' => 'Variações', 'section' => 'variations'],
            ],
        ],
        'kanban' => [
            'title' => 'Kanban',
            'summary' => 'Quadro kanban pronto: colunas com cor, contagem, limite e menu (renomear, recolher, excluir), cartões que se arrastam entre colunas, adicionar cartão e coluna, rolagem horizontal e tela vazia. O app guarda os dados; o quadro mostra e avisa as mudanças.',
            'icon' => 'square-kanban',
            'key' => 'kanban',
            'examples' => [
                ['id' => 'kanban/Basic', 'title' => 'Quadro com ações e limite', 'section' => 'boardActionsLimit'],
                ['id' => 'kanban/Cards', 'title' => 'Cartões', 'section' => 'cards'],
                ['id' => 'kanban/Filters', 'title' => 'Busca, filtro, regra de destino e altura fixa', 'section' => 'searchFilterDestinationRule'],
            ],
        ],
        'language' => [
            'title' => 'Idioma',
            'summary' => 'Os textos da própria biblioteca (rótulos padrão, listas vazias, aria-labels, validações, datas e números) em português do Brasil, inglês ou espanhol. O padrão é o inglês; para português, `defaultLanguage="pt-BR"`.',
            'icon' => 'box',
            'key' => 'language',
            'examples' => [
                ['id' => 'language/Picker', 'title' => 'Trocar o idioma (a página inteira muda, sem recarregar)', 'section' => 'changeLanguageWholePage'],
            ],
        ],
        'lesson-list' => [
            'title' => 'Lista de aulas',
            'summary' => 'Módulos e aulas de um curso',
            'icon' => 'list',
            'key' => 'lessonList',
            'examples' => [
                ['id' => 'lesson-list/Basic', 'title' => 'Aula atual, assistidas e marcar como assistida', 'section' => 'basic'],
            ],
        ],
        'license-plate' => [
            'title' => 'Placa',
            'summary' => 'Placa de veículo no padrão Mercosul, para cadastros de frota, entregas e estacionamento.',
            'icon' => 'truck',
            'key' => 'licensePlate',
            'examples' => [
                ['id' => 'license-plate/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'list' => [
            'title' => 'Lista',
            'summary' => 'Lista de itens com ícone, título, conteúdo no início e no fim, item ativo, links e marcação (caixa ou rádio).',
            'icon' => 'list',
            'key' => 'list',
            'examples' => [
                ['id' => 'list/Basic', 'title' => 'Itens, ativo e desabilitado', 'section' => 'itemsActiveDisabled'],
                ['id' => 'list/Check', 'title' => 'Com caixa e rádio', 'section' => 'checkboxRadio'],
            ],
        ],
        'loading' => [
            'title' => 'Carregando',
            'summary' => 'Aviso de espera com animação e mensagem, numa área ou cobrindo a tela inteira (bloqueante).',
            'icon' => 'loader-circle',
            'key' => 'loading',
            'examples' => [
                ['id' => 'loading/Basic', 'title' => 'Em área e bloqueante', 'section' => 'areaBlocking'],
            ],
        ],
        'login-screen' => [
            'title' => 'Tela de login',
            'summary' => 'Tela de entrada completa: apresentação do sistema, formulário com CPF, e-mail ou usuário, senha, e a etapa do código de verificação em duas etapas.',
            'icon' => 'log-in',
            'key' => 'loginScreen',
            'examples' => [],
        ],
        'money' => [
            'title' => 'Valor e dinheiro',
            'summary' => 'Valor em dinheiro com sinal e cor de entrada e saída, números alinhados em coluna e o “ocultar valores” dos apps de finanças. Junto vêm os formatadores de moeda e porcentagem.',
            'icon' => 'banknote',
            'key' => 'money',
            'examples' => [
                ['id' => 'money/Basic', 'title' => 'Sentido, tamanhos e ocultar', 'section' => 'directionSizesHiding'],
                ['id' => 'money/Currencies', 'title' => 'Real, dólar e euro', 'section' => 'currencies'],
                ['id' => 'money/Format', 'title' => 'Formatadores', 'section' => 'formatters'],
            ],
        ],
        'page-header' => [
            'title' => 'Cabeçalho de página',
            'summary' => 'O topo de cada página: título com ícone, categoria, trilha de navegação, texto de apoio e as ações principais.',
            'icon' => 'panel-right',
            'key' => 'pageHeader',
            'examples' => [
                ['id' => 'page-header/Basic', 'title' => 'Completo', 'section' => 'full'],
            ],
        ],
        'pagination' => [
            'title' => 'Paginação',
            'summary' => 'Navegação entre páginas de uma listagem, com o total de registros e a escolha de itens por página.',
            'icon' => 'chevrons-right',
            'key' => 'pagination',
            'examples' => [
                ['id' => 'pagination/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'password-field' => [
            'title' => 'Senha',
            'summary' => 'Campo de senha com botão de revelar, medidor de força e política de requisitos.',
            'icon' => 'key',
            'key' => 'passwordField',
            'examples' => [
                ['id' => 'password-field/Basic', 'title' => 'Login e troca de senha', 'section' => 'loginPasswordChange'],
                ['id' => 'password-field/Requirements', 'title' => 'Lista de requisitos', 'section' => 'requirements'],
            ],
        ],
        'period-navigator' => [
            'title' => 'Navegador de período',
            'summary' => '“‹ Novembro de 2026 ›”: as setas andam de mês em mês (ou trimestre, ano, intervalo), e o rótulo abre atalhos e um intervalo livre de/até. Para relatórios, extratos e painéis.',
            'icon' => 'calendar-range',
            'key' => 'periodNavigator',
            'examples' => [
                ['id' => 'period-navigator/Basic', 'title' => 'Mês a mês, atalhos e intervalo', 'section' => 'monthMonthShortcutsRange'],
            ],
        ],
        'permission-matrix' => [
            'title' => 'Matriz de permissões',
            'summary' => 'Papéis × permissões',
            'icon' => 'shield-check',
            'key' => 'permissionMatrix',
            'examples' => [
                ['id' => 'permission-matrix/Basic', 'title' => 'Quatro papéis e três recursos', 'section' => 'basic'],
            ],
        ],
        'picklist' => [
            'title' => 'Picklist',
            'summary' => 'Duas listas lado a lado para mover itens de uma para a outra: permissões, colunas visíveis, membros de um grupo.',
            'icon' => 'arrow-up-down',
            'key' => 'picklist',
            'examples' => [
                ['id' => 'picklist/Basic', 'title' => 'Básico com filtro', 'section' => 'basicFilter'],
            ],
        ],
        'popover' => [
            'title' => 'Balão',
            'summary' => 'Conteúdo flutuante preso a um elemento: explicação mais longa, detalhes de um item. Abre no clique (padrão), no foco ou ao passar o mouse.',
            'icon' => 'message-square',
            'key' => 'popover',
            'examples' => [
                ['id' => 'popover/Basic', 'title' => 'Clique e passar', 'section' => 'clickHover'],
            ],
        ],
        'preset-fields' => [
            'title' => 'Campos prontos',
            'summary' => 'TextField com máscara, placeholder, teclado e validação prontos para os formatos brasileiros mais comuns.',
            'icon' => 'id-card',
            'key' => 'presetFields',
            'examples' => [
                ['id' => 'preset-fields/Documents', 'title' => 'Documentos e contato', 'section' => 'documentsContact'],
                ['id' => 'preset-fields/Numbers', 'title' => 'Moeda, número e datas', 'section' => 'currencyNumberDates'],
                ['id' => 'preset-fields/Dates', 'title' => 'Datas: ISO, americano e brasileiro', 'section' => 'dates'],
                ['id' => 'preset-fields/Vehicles', 'title' => 'Veículos e aparelhos', 'section' => 'vehiclesDevices'],
            ],
        ],
        'progress' => [
            'title' => 'Progresso',
            'summary' => 'Barra de andamento: envio, meta, etapas. Mostra o valor de vários jeitos e aceita segmentos coloridos.',
            'icon' => 'chart-column',
            'key' => 'progress',
            'examples' => [
                ['id' => 'progress/Basic', 'title' => 'Variações', 'section' => 'variations'],
            ],
        ],
        'qa-list' => [
            'title' => 'Perguntas e respostas',
            'summary' => 'Dúvidas de uma aula ou fórum',
            'icon' => 'message-circle',
            'key' => 'qaList',
            'examples' => [
                ['id' => 'qa-list/Basic', 'title' => 'Pergunta respondida pelo professor, outra sem resposta', 'section' => 'basic'],
            ],
        ],
        'code-block' => [
            'title' => 'Bloco de código',
            'summary' => 'Código com a linguagem, o botão Copiar e as cores do tema claro e escuro. O mesmo visual vale para o código dentro de um artigo (article-content).',
            'icon' => 'code',
            'key' => 'codeBlock',
            'examples' => [
                ['id' => 'code-block/Basic', 'title' => 'Linguagem, sem Copiar e com quebra de linha', 'section' => 'basic'],
                ['id' => 'code-block/Highlight', 'title' => 'Realce de sintaxe', 'section' => 'highlight'],
                ['id' => 'code-block/Article', 'title' => 'Código dentro de um artigo', 'section' => 'article'],
            ],
        ],
        'quote' => [
            'title' => 'Citação',
            'summary' => 'Trecho destacado com autor e fonte: regra de negócio, depoimento, nota de manual.',
            'icon' => 'message-square',
            'key' => 'quote',
            'examples' => [
                ['id' => 'quote/Basic', 'title' => 'Simples e cartão', 'section' => 'simpleCard'],
            ],
        ],
        'rating' => [
            'title' => 'Avaliação',
            'summary' => 'Nota com estrelas ou corações: para votar, com meio ponto e mensagem por nota, ou só para mostrar.',
            'icon' => 'star',
            'key' => 'rating',
            'examples' => [
                ['id' => 'rating/Basic', 'title' => 'Variações', 'section' => 'variations'],
                ['id' => 'rating/Server', 'title' => 'Salvando no servidor', 'section' => 'savingServer'],
            ],
        ],
        'row-action' => [
            'title' => 'Ação de linha',
            'summary' => 'Botão só com ícone para as ações de cada linha de uma tabela ou lista: visualizar, editar, excluir.',
            'icon' => 'pencil',
            'key' => 'rowAction',
            'examples' => [
                ['id' => 'row-action/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'search-field' => [
            'title' => 'Busca com sugestões',
            'summary' => 'Autocompletar com dados do servidor: espera a digitação parar, busca e mostra as sugestões. O valor é o registro escolhido, não o texto.',
            'icon' => 'search',
            'key' => 'searchField',
            'examples' => [
                ['id' => 'search-field/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'select-field' => [
            'title' => 'Seleção',
            'summary' => 'Escolha de uma opção (SelectField) ou de várias (MultiSelectField) numa lista, com busca e botão de limpar.',
            'icon' => 'chevron-down',
            'key' => 'selectField',
            'examples' => [
                ['id' => 'select-field/Basic', 'title' => 'Uma ou várias opções', 'section' => 'oneSeveralOptions'],
                ['id' => 'select-field/SearchInPanel', 'title' => 'Busca dentro da lista', 'section' => 'searchInPanel'],
                ['id' => 'select-field/Inline', 'title' => 'Em barra de filtro', 'section' => 'filterBar'],
            ],
        ],
        'site' => [
            'title' => 'Site público',
            'summary' => 'Componentes para o site da empresa, no mesmo pacote e com os mesmos tokens do sistema: moldura com menu e rodapé, faixa de abertura, seções, cards de recurso, plano, conteúdo e depoimento.',
            'icon' => 'app-window',
            'key' => 'site',
            'examples' => [
                ['id' => 'site/Highlight', 'title' => 'Faixa de abertura', 'section' => 'heroStrip'],
                ['id' => 'site/Section', 'title' => 'Seção, recursos e números', 'section' => 'sectionFeaturesFigures'],
                ['id' => 'site/Plans', 'title' => 'Planos, depoimento e chamada', 'section' => 'plansTestimonialCallAction'],
                ['id' => 'site/Content', 'title' => 'Blog: pesquisa, filtro, cards e newsletter', 'section' => 'blogSearchFilterCards'],
            ],
        ],
        'skeleton' => [
            'title' => 'Skeleton',
            'summary' => 'Silhueta animada no lugar do conteúdo que ainda está carregando, para a página não pular quando os dados chegam.',
            'icon' => 'square',
            'key' => 'skeleton',
            'examples' => [
                ['id' => 'skeleton/Basic', 'title' => 'Cartão carregando', 'section' => 'cardLoading'],
            ],
        ],
        'sources' => [
            'title' => 'Referências',
            'summary' => 'Lista recolhível das fontes de uma resposta (assistente, busca): título, detalhe, trecho e link.',
            'icon' => 'link',
            'key' => 'sources',
            'examples' => [
                ['id' => 'sources/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
        'spinner' => [
            'title' => 'Girador',
            'summary' => 'Indicador de atividade em três formas (anel, pulso, pontos), com cor e tamanho.',
            'icon' => 'loader-circle',
            'key' => 'spinner',
            'examples' => [
                ['id' => 'spinner/Basic', 'title' => 'Formas, cores e tamanhos', 'section' => 'shapesColorsSizes'],
            ],
        ],
        'stat' => [
            'title' => 'Indicador',
            'summary' => 'Número de destaque do painel: rótulo, valor, ícone, variação sobre o período anterior e minigráfico de tendência.',
            'icon' => 'chart-column',
            'key' => 'stat',
            'examples' => [
                ['id' => 'stat/Basic', 'title' => 'Painel de indicadores', 'section' => 'indicatorsDashboard'],
            ],
        ],
        'status' => [
            'title' => 'Status',
            'summary' => 'Selo da situação de um registro: pago, em análise, cancelado. Cor e ícone vêm da severidade.',
            'icon' => 'circle-check',
            'key' => 'status',
            'examples' => [
                ['id' => 'status/Basic', 'title' => 'Severidades', 'section' => 'severities'],
            ],
        ],
        'table' => [
            'title' => 'Tabela',
            'summary' => 'Listagem de registros com colunas formatadas, selo de situação, ações por linha, ordenação, seleção, paginação e os estados de carregando, vazio e erro.',
            'icon' => 'table',
            'key' => 'table',
            'examples' => [
                ['id' => 'table/Basic', 'title' => 'Colunas, situação e ações', 'section' => 'columnsStatusActions'],
                ['id' => 'table/SortPaginate', 'title' => 'Ordenação, seleção e paginação', 'section' => 'sortingSelectionPagination'],
                ['id' => 'table/States', 'title' => 'Carregando, vazia e erro', 'section' => 'loadingEmptyError'],
            ],
        ],
        'tabs' => [
            'title' => 'Abas',
            'summary' => 'Painéis alternados na mesma área, com nove variantes (sublinhado, pílulas, segmentado, passos…), ícones, pendências e orientação vertical.',
            'icon' => 'panel-right',
            'key' => 'tabs',
            'examples' => [
                ['id' => 'tabs/Basic', 'title' => 'Básico', 'section' => 'basic'],
                ['id' => 'tabs/Variants', 'title' => 'Pílulas e segmentado', 'section' => 'pillsSegmented'],
            ],
        ],
        'task-list' => [
            'title' => 'Lista de tarefas',
            'summary' => 'Tarefas em linhas: marcar como feita, situação, prioridade, prazo, etiquetas, subtarefas e responsáveis; clicar abre o detalhe e a alça reordena arrastando (mouse, toque e teclado).',
            'icon' => 'list-todo',
            'key' => 'taskList',
            'examples' => [
                ['id' => 'task-list/Basic', 'title' => 'Concluir, reordenar e visões', 'section' => 'completeReorderViews'],
            ],
        ],
        'text-field' => [
            'title' => 'Campo de texto',
            'summary' => 'Entrada de texto com rótulo, dica, máscara, prefixo/sufixo e validação. É a base dos outros campos da biblioteca.',
            'icon' => 'pencil',
            'key' => 'textField',
            'examples' => [
                ['id' => 'text-field/Basic', 'title' => 'Básico', 'section' => 'basic'],
                ['id' => 'text-field/Mask', 'title' => 'Máscara', 'section' => 'mask'],
                ['id' => 'text-field/PrefixSuffix', 'title' => 'Ícone, prefixo e sufixo', 'section' => 'iconPrefixSuffix'],
                ['id' => 'text-field/Validation', 'title' => 'Validação, aviso e erro', 'section' => 'validationWarningError'],
            ],
        ],
        'textarea-field' => [
            'title' => 'Área de texto',
            'summary' => 'Texto de várias linhas, com rótulo, dica, erro e contador de caracteres.',
            'icon' => 'file-text',
            'key' => 'textareaField',
            'examples' => [
                ['id' => 'textarea-field/Basic', 'title' => 'Básico e com erro', 'section' => 'basicError'],
            ],
        ],
        'toast' => [
            'title' => 'Toast',
            'summary' => 'Aviso passageiro no canto da tela: retorno de uma ação (salvou, excluiu, falhou). Sai sozinho depois de alguns segundos.',
            'icon' => 'bell',
            'key' => 'toast',
            'examples' => [
                ['id' => 'toast/Basic', 'title' => 'Severidades', 'section' => 'severities'],
                ['id' => 'toast/Options', 'title' => 'Aparência, posição e duração', 'section' => 'appearancePositionDuration'],
                ['id' => 'toast/Fixed', 'title' => 'Cartão fixo na página', 'section' => 'cardFixedPage'],
            ],
        ],
        'tooltip' => [
            'title' => 'Dica',
            'summary' => 'Balão curto que aparece ao passar o mouse ou focar o elemento: o nome de um botão só com ícone, uma explicação rápida.',
            'icon' => 'circle-question-mark',
            'key' => 'tooltip',
            'examples' => [
                ['id' => 'tooltip/Basic', 'title' => 'Posições', 'section' => 'positions'],
            ],
        ],
        'video-player' => [
            'title' => 'Player de vídeo',
            'summary' => 'Player sobre o `<video>` do navegador: reproduzir, linha do tempo, volume, velocidade, legendas, imagem no canto e tela cheia, com o visual do kole.',
            'icon' => 'play',
            'key' => 'videoPlayer',
            'examples' => [
                ['id' => 'video-player/Basic', 'title' => 'Com capa e legendas', 'section' => 'captions'],
                ['id' => 'video-player/Lesson', 'title' => 'Aula: continuar de onde parou e avisar ao terminar', 'section' => 'lesson'],
                ['id' => 'video-player/Vimeo', 'title' => 'Vídeo do Vimeo (o exemplo usa um player de teste, sem internet)', 'section' => 'vimeo'],
            ],
        ],
        'welcome' => [
            'title' => 'Boas-vindas',
            'summary' => 'Faixa de saudação do painel inicial: nome, cargo, setor, último acesso e as ações mais usadas.',
            'icon' => 'house',
            'key' => 'welcome',
            'examples' => [
                ['id' => 'welcome/Basic', 'title' => 'Básico', 'section' => 'basic'],
            ],
        ],
    ],
    'guides' => [
        'installation' => ['title' => 'Instalação', 'summary' => 'Do npm install à primeira tela, em três passos. Funciona com Vite, Next.js (App Router) e qualquer app React 18.2+ ou 19.', 'key' => 'installation'],
        'theme' => ['title' => 'Tema e tokens', 'summary' => 'Toda cor e medida vem de variáveis CSS (os tokens). Trocar a marca é redefinir alguns tokens; o tema escuro e a densidade usam os mesmos nomes.', 'key' => 'theme'],
        'tailwind' => ['title' => 'Tailwind', 'summary' => 'A kole-react não depende de Tailwind, mas convive com ele. Com a ordem de camadas certa, o kole vence o preflight e os utilitários vencem o kole.', 'key' => 'tailwind'],
        'loadingGuide' => ['title' => 'Carregamento', 'summary' => 'Qual loading usar em cada situação: ao salvar, ao abrir uma página, ao paginar uma lista, ao gerar um arquivo. Os componentes já trazem o estado de espera; o app só liga a prop.', 'key' => 'loadingGuide'],
        'changelog' => ['title' => 'Changelog', 'summary' => '', 'key' => 'changelog'],
    ],
];
