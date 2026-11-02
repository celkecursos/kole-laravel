/* ============================================================
   celke/kole-laravel — comportamento dos componentes Blade.

   - Sem dependência (nem Alpine): convive com Alpine, Livewire e HTMX.
   - Eventos delegados no document: vale também para HTML que chega depois.
   - Sem eval, sem innerHTML com dado, sem style inline em atributo: texto
     entra por textContent e posição por CSSOM, então roda com CSP estrita.
   - Mesmas chaves do kole-react no localStorage (lp-preferencias,
     lp-sidebar-expandida): a escolha vale nas páginas Blade e nas Inertia.

   Uso: import '../../vendor/celke/kole-laravel/resources/js/kole.js';
   A API fica em window.Kole (toast, confirmar, abrirDialogo…).
   ============================================================ */

const CHAVE_PREFERENCIAS = 'lp-preferencias';
const CHAVE_SIDEBAR = 'lp-sidebar-expandida';
const TEMAS = { claro: 'light', escuro: 'dark', sistema: 'system' };
const DENSIDADES = { compacta: 'density-compact', confortavel: 'density-comfortable', espacosa: 'density-cozy' };
const ROTULO_DENSIDADE = { compacta: 'Compacta', confortavel: 'Confortável', espacosa: 'Espaçosa' };
const CONSULTA_ESCURO = '(prefers-color-scheme: dark)';
const FOCAVEIS =
  'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

const doc = document;
const html = doc.documentElement;

function midia(consulta) {
  try {
    return window.matchMedia(consulta);
  } catch {
    return { matches: false, addEventListener() {} };
  }
}

function lerArmazenado(chave) {
  try {
    return localStorage.getItem(chave);
  } catch {
    return null;
  }
}

function gravarArmazenado(chave, valor) {
  try {
    localStorage.setItem(chave, valor);
  } catch {
    /* navegação privada: segue sem lembrar */
  }
}

function normalizar(texto) {
  return String(texto)
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .toLowerCase();
}

/* ============================================================
   Preferências: tema e densidade
   ============================================================ */
const prefs = {
  tema: 'sistema',
  densidade: 'confortavel',
  sistemaEscuro: midia(CONSULTA_ESCURO),

  iniciar() {
    let salvo = {};
    try {
      salvo = JSON.parse(lerArmazenado(CHAVE_PREFERENCIAS) || '{}') || {};
    } catch {
      salvo = {};
    }
    const atributoTema = Object.keys(TEMAS).find((t) => TEMAS[t] === html.getAttribute('data-theme'));
    this.tema = TEMAS[salvo.tema] ? salvo.tema : atributoTema || 'sistema';
    const classeAtual = Object.keys(DENSIDADES).find((d) => html.classList.contains(DENSIDADES[d]));
    this.densidade = DENSIDADES[salvo.densidade] ? salvo.densidade : classeAtual || 'confortavel';
    this.sistemaEscuro.addEventListener('change', () => this.tema === 'sistema' && this.aplicar());
    this.aplicar();
  },

  escuro() {
    return this.tema === 'escuro' || (this.tema === 'sistema' && this.sistemaEscuro.matches);
  },

  aplicar() {
    html.setAttribute('data-theme', TEMAS[this.tema]);
    html.toggleAttribute('data-lp-escuro', this.escuro());
    // a densidade vai no <html> (script inicial) e no <body> (como o ProvedorUi)
    for (const el of [html, doc.body]) {
      if (!el) continue;
      Object.values(DENSIDADES).forEach((c) => el.classList.remove(c));
      el.classList.add(DENSIDADES[this.densidade]);
    }
    this.atualizarControles();
  },

  gravar() {
    gravarArmazenado(CHAVE_PREFERENCIAS, JSON.stringify({ tema: this.tema, densidade: this.densidade }));
    this.aplicar();
  },

  definirTema(tema) {
    if (!TEMAS[tema]) return;
    this.tema = tema;
    this.gravar();
  },

  // como no kole-react: alterna o que está na tela (no `sistema`, vai para o oposto)
  alternarTema() {
    this.definirTema(this.escuro() ? 'claro' : 'escuro');
  },

  definirDensidade(densidade) {
    if (!DENSIDADES[densidade]) return;
    this.densidade = densidade;
    this.gravar();
  },

  atualizarControles() {
    const rotulo = this.escuro() ? 'Tema claro' : 'Tema escuro';
    doc.querySelectorAll('[data-lp-tema-alternar]').forEach((b) => {
      b.setAttribute('aria-label', rotulo);
      if (b.hasAttribute('data-lp-dica')) b.setAttribute('data-lp-dica', rotulo);
      b.querySelectorAll('[data-lp-tema-rotulo]').forEach((s) => (s.textContent = rotulo));
    });
    doc.querySelectorAll('[data-lp-densidade]').forEach((b) => {
      b.setAttribute('aria-pressed', String(b.getAttribute('data-lp-densidade') === this.densidade));
      b.classList.toggle('lp-active', b.getAttribute('data-lp-densidade') === this.densidade);
    });
    doc.querySelectorAll('[data-lp-densidade-gatilho]').forEach((b) => {
      const rot = `Densidade: ${ROTULO_DENSIDADE[this.densidade]}`;
      b.setAttribute('aria-label', rot);
      b.setAttribute('data-lp-dica', rot);
      b.querySelectorAll('[data-lp-densidade-ic]').forEach((ic) => {
        ic.hidden = ic.getAttribute('data-lp-densidade-ic') !== this.densidade;
      });
    });
  },
};

/* ============================================================
   Menus suspensos da topbar (densidade, sino, usuário…)
   ============================================================ */
const menus = {
  aberto: null,

  alternar(botao) {
    const wrap = botao.closest('[data-lp-menu]');
    if (!wrap) return;
    if (this.aberto === wrap) this.fechar();
    else {
      this.fechar();
      this.abrir(wrap);
    }
  },

  abrir(wrap) {
    const botao = wrap.querySelector('[data-lp-menu-botao]');
    const painel = wrap.querySelector('[data-lp-menu-painel]');
    if (!botao || !painel) return;
    painel.hidden = false;
    botao.setAttribute('aria-expanded', 'true');
    botao.classList.add('lp-menu-open');
    botao.querySelector('.lp-profile-caret')?.classList.add('lp-caret-open');
    this.aberto = wrap;
  },

  fechar() {
    const wrap = this.aberto;
    if (!wrap) return;
    const botao = wrap.querySelector('[data-lp-menu-botao]');
    const painel = wrap.querySelector('[data-lp-menu-painel]');
    if (painel) painel.hidden = true;
    if (botao) {
      botao.setAttribute('aria-expanded', 'false');
      botao.classList.remove('lp-menu-open');
      botao.querySelector('.lp-profile-caret')?.classList.remove('lp-caret-open');
    }
    this.aberto = null;
  },
};

/* ============================================================
   Estrutura: sidebar, grupos do menu, painel lateral
   ============================================================ */
const estrutura = {
  estreito: midia('(max-width: 64rem)'),
  movel: midia('(max-width: 48rem)'),
  asideAberto: null,

  layouts() {
    return doc.querySelectorAll('.lp-layout[data-lp-estrutura]');
  },

  iniciar() {
    const sincronizar = () => this.layouts().forEach((l) => this.medir(l));
    this.estreito.addEventListener('change', sincronizar);
    this.movel.addEventListener('change', sincronizar);
    // o grupo da página atual já vem aberto do servidor (e a pessoa ainda pode fechar)
    this.layouts().forEach((l) => this.medir(l, true));
  },

  medir(layout, inicial = false) {
    const estreito = this.estreito.matches;
    layout.classList.toggle('lp-vp-narrow', estreito);
    layout.classList.toggle('lp-vp-mobile', this.movel.matches);
    // telas estreitas nascem (e voltam) recolhidas; largas voltam ao que foi lembrado
    if (estreito) this.definir(layout, false, false);
    else if (!inicial) this.definir(layout, lerArmazenado(CHAVE_SIDEBAR) !== '0', false);
    else this.atualizarBotoes(layout);
  },

  expandida(layout) {
    return layout.classList.contains('lp-sidebar-expanded');
  },

  definir(layout, expandida, lembrar = true) {
    layout.classList.toggle('lp-sidebar-expanded', expandida);
    if (lembrar && !this.estreito.matches) gravarArmazenado(CHAVE_SIDEBAR, expandida ? '1' : '0');
    if (expandida) this.fecharAside();
    this.atualizarBotoes(layout);
  },

  alternar(layout) {
    this.definir(layout, !this.expandida(layout));
  },

  atualizarBotoes(layout) {
    const expandida = this.expandida(layout);
    layout.querySelectorAll('[data-lp-sidebar-alternar]').forEach((b) => {
      b.setAttribute('aria-expanded', String(expandida));
      if (b.classList.contains('lp-ham')) {
        const rot = expandida ? 'Recolher menu' : 'Expandir menu';
        b.setAttribute('aria-label', rot);
        b.setAttribute('data-lp-dica', rot);
      }
    });
    // recolhida, o grupo não fica "aberto" (abre o painel lateral); ao expandir, volta como estava
    layout.querySelectorAll('.lp-sidebar-items > .lp-nav-group').forEach((g) => {
      if (!expandida && g.classList.contains('lp-grupo-aberto')) {
        g.dataset.lpAberto = '1';
        this.abrirGrupo(g, false);
      } else if (expandida && g.dataset.lpAberto === '1') {
        delete g.dataset.lpAberto;
        this.abrirGrupo(g, true);
      }
    });
    // item sem texto visível (sidebar recolhida) ganha a dica com o rótulo
    layout.querySelectorAll('.lp-sidebar-items > .lp-nav-it[data-lp-rotulo]').forEach((a) => {
      if (expandida) a.removeAttribute('data-lp-dica');
      else a.setAttribute('data-lp-dica', a.getAttribute('data-lp-rotulo'));
    });
  },

  abrirGrupo(grupo, aberto) {
    grupo.classList.toggle('lp-grupo-aberto', aberto);
    grupo.querySelector(':scope > .lp-nav-parent')?.setAttribute('aria-expanded', String(aberto));
  },

  abrirSubgrupo(grupo, aberto) {
    grupo.classList.toggle('lp-sub-open', aberto);
    grupo.querySelector(':scope > .lp-nav-sub-parent')?.setAttribute('aria-expanded', String(aberto));
  },

  // clique num grupo: sanfona com a sidebar aberta, painel lateral recolhida
  clicarGrupo(botao) {
    const grupo = botao.closest('.lp-nav-group');
    const layout = botao.closest('.lp-layout');
    if (!grupo || !layout) return;
    if (this.expandida(layout)) {
      this.abrirGrupo(grupo, !grupo.classList.contains('lp-grupo-aberto'));
      return;
    }
    const id = botao.getAttribute('data-lp-grupo');
    const aside = layout.querySelector(`.lp-sidebar-aside[data-lp-aside="${CSS.escape(id)}"]`);
    if (!aside) return;
    if (this.asideAberto === aside) {
      this.fecharAside();
      return;
    }
    this.fecharAside();
    const topo = botao.getBoundingClientRect().top;
    aside.style.setProperty('--aside-topo', `${Math.max(8, Math.min(topo, window.innerHeight - 320))}px`);
    aside.hidden = false;
    grupo.classList.add('lp-aside-on');
    botao.setAttribute('aria-expanded', 'true');
    this.asideAberto = aside;
  },

  fecharAside() {
    const aside = this.asideAberto;
    if (!aside) return;
    aside.hidden = true;
    const layout = aside.closest('.lp-layout');
    const id = aside.getAttribute('data-lp-aside');
    const botao = layout?.querySelector(`[data-lp-grupo="${CSS.escape(id)}"]`);
    botao?.setAttribute('aria-expanded', 'false');
    botao?.closest('.lp-nav-group')?.classList.remove('lp-aside-on');
    this.asideAberto = null;
  },
};

/* ============================================================
   Busca do menu (topbar)
   ============================================================ */
const busca = {
  MAX: 8,

  raiz(el) {
    return el.closest('[data-lp-busca]');
  },

  abrir(raiz) {
    const painel = raiz.querySelector('.lp-pb-painel');
    if (painel) painel.hidden = false;
    raiz.querySelector('.lp-pb-input')?.setAttribute('aria-expanded', 'true');
  },

  fechar(raiz) {
    const painel = raiz.querySelector('.lp-pb-painel');
    if (painel) painel.hidden = true;
    raiz.querySelector('.lp-pb-input')?.setAttribute('aria-expanded', 'false');
    raiz.dataset.lpAtivo = '-1';
  },

  filtrar(raiz) {
    const input = raiz.querySelector('.lp-pb-input');
    const lista = raiz.querySelector('[data-lp-busca-resultados]');
    const modelo = raiz.querySelector('template[data-lp-busca-itens]');
    const status = raiz.querySelector('[data-lp-busca-status]');
    if (!input || !lista || !modelo) return;
    const termo = normalizar(input.value.trim());
    lista.replaceChildren();
    raiz.dataset.lpAtivo = '-1';

    if (!termo) {
      lista.append(this.dica(raiz.querySelector('template[data-lp-busca-vazio]')));
      if (status) status.textContent = '';
      return;
    }
    const casam = [...modelo.content.querySelectorAll('.lp-pb-item')].filter((a) =>
      normalizar(a.getAttribute('data-lp-texto') || '').includes(termo),
    );
    if (status) status.textContent = `${casam.length} item(ns) de menu encontrado(s)`;
    if (!casam.length) {
      const p = doc.createElement('p');
      p.className = 'lp-pb-hint';
      p.textContent = 'Nenhum item de menu encontrado.';
      lista.append(p);
      return;
    }
    const titulo = doc.createElement('div');
    titulo.className = 'lp-pb-ttl';
    titulo.textContent = 'Menu';
    lista.append(titulo, ...casam.slice(0, this.MAX).map((a) => a.cloneNode(true)));
    if (casam.length > this.MAX) {
      const p = doc.createElement('p');
      p.className = 'lp-pb-hint';
      p.textContent = `…e mais ${casam.length - this.MAX} itens no menu`;
      lista.append(p);
    }
  },

  dica(modelo) {
    return modelo ? modelo.content.cloneNode(true) : doc.createDocumentFragment();
  },

  mover(raiz, passo) {
    const opcoes = [...raiz.querySelectorAll('[data-lp-busca-resultados] .lp-pb-item')];
    if (!opcoes.length) return;
    let ativo = Number(raiz.dataset.lpAtivo ?? -1) + passo;
    if (ativo < 0) ativo = opcoes.length - 1;
    if (ativo >= opcoes.length) ativo = 0;
    raiz.dataset.lpAtivo = String(ativo);
    opcoes.forEach((o, i) => o.classList.toggle('is-ativa', i === ativo));
    opcoes[ativo].scrollIntoView({ block: 'nearest' });
  },

  teclar(e, input) {
    const raiz = this.raiz(input);
    if (!raiz) return;
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      this.abrir(raiz);
      this.mover(raiz, e.key === 'ArrowDown' ? 1 : -1);
    } else if (e.key === 'Enter') {
      const ativo = raiz.querySelectorAll('[data-lp-busca-resultados] .lp-pb-item')[Number(raiz.dataset.lpAtivo ?? -1)];
      if (ativo) {
        e.preventDefault();
        ativo.click();
      } else if (!raiz.matches('form')) {
        e.preventDefault(); // sem busca global: Enter não faz nada
      }
    } else if (e.key === 'Escape') {
      if (input.value) {
        input.value = '';
        this.filtrar(raiz);
      } else {
        this.fechar(raiz);
        input.blur();
      }
    }
  },
};

/* ============================================================
   Dica (tooltip): [data-lp-dica="texto"] [data-lp-dica-posicao]
   ============================================================ */
const dica = {
  el: null,
  alvo: null,
  timer: 0,

  agendar(alvo, imediato) {
    window.clearTimeout(this.timer);
    const atraso = imediato ? 0 : Number(alvo.getAttribute('data-lp-dica-atraso') || 350);
    this.timer = window.setTimeout(() => this.mostrar(alvo), atraso);
  },

  mostrar(alvo) {
    const texto = alvo.getAttribute('data-lp-dica');
    if (!texto || !alvo.isConnected) return;
    this.esconder();
    const r = alvo.getBoundingClientRect();
    let lado = alvo.getAttribute('data-lp-dica-posicao') || 'cima';
    if (lado === 'cima' && r.top < 48) lado = 'baixo';
    else if (lado === 'baixo' && window.innerHeight - r.bottom < 48) lado = 'cima';
    else if (lado === 'direita' && window.innerWidth - r.right < 160) lado = 'esquerda';
    else if (lado === 'esquerda' && r.left < 160) lado = 'direita';
    const cx = r.left + r.width / 2;
    const cy = r.top + r.height / 2;
    const pos = {
      cima: [r.top - 6, cx],
      baixo: [r.bottom + 6, cx],
      direita: [cy, r.right + 6],
      esquerda: [cy, r.left - 6],
    }[lado];

    const el = doc.createElement('div');
    el.className = `lp-dica lp-dica--${lado}`;
    el.setAttribute('aria-hidden', 'true');
    el.textContent = texto;
    el.style.top = `${pos[0]}px`;
    el.style.left = `${pos[1]}px`;
    doc.body.append(el);
    this.el = el;
    this.alvo = alvo;
  },

  esconder() {
    window.clearTimeout(this.timer);
    this.el?.remove();
    this.el = null;
    this.alvo = null;
  },
};

/* ============================================================
   Diálogos: <x-kole::dialogo id="…"> + [data-lp-abrir="…"] / [data-lp-fechar]
   ============================================================ */
const dialogos = {
  pilha: [],

  abrir(id, origem = doc.activeElement) {
    const mascara = typeof id === 'string' ? doc.getElementById(id) : id;
    if (!mascara || !mascara.matches('.lp-sobre') || this.pilha.some((p) => p.mascara === mascara)) return;
    mascara.hidden = false;
    this.pilha.push({ mascara, origem });
    doc.body.style.overflow = 'hidden';
    const painel = mascara.querySelector('[role="dialog"], [role="alertdialog"]');
    const alvo =
      painel?.querySelector('[data-foco-inicial]') ||
      painel?.querySelector(FOCAVEIS.split(',').map((s) => `.lp-dlg-corpo ${s}`).join(',')) ||
      painel;
    alvo?.focus();
    mascara.dispatchEvent(new CustomEvent('kole:aberto', { bubbles: true }));
  },

  fechar(mascara = this.pilha[this.pilha.length - 1]?.mascara) {
    const i = this.pilha.findIndex((p) => p.mascara === mascara);
    if (i < 0) return;
    const [{ origem }] = this.pilha.splice(i, 1);
    mascara.hidden = true;
    if (!this.pilha.length) doc.body.style.overflow = '';
    if (origem && origem.isConnected) origem.focus?.();
    mascara.dispatchEvent(new CustomEvent('kole:fechado', { bubbles: true }));
  },

  topo() {
    return this.pilha[this.pilha.length - 1]?.mascara ?? null;
  },

  dispensavel(mascara) {
    return mascara.getAttribute('data-lp-dispensavel') !== 'false';
  },

  // Tab circula dentro do diálogo do topo
  prender(e) {
    const mascara = this.topo();
    if (!mascara) return;
    const focaveis = [...mascara.querySelectorAll(FOCAVEIS)].filter((el) => el.offsetParent !== null || el === doc.activeElement);
    if (!focaveis.length) {
      e.preventDefault();
      return;
    }
    const primeiro = focaveis[0];
    const ultimo = focaveis[focaveis.length - 1];
    if (!mascara.contains(doc.activeElement)) {
      e.preventDefault();
      primeiro.focus();
    } else if (e.shiftKey && doc.activeElement === primeiro) {
      e.preventDefault();
      ultimo.focus();
    } else if (!e.shiftKey && doc.activeElement === ultimo) {
      e.preventDefault();
      primeiro.focus();
    }
  },
};

/* ============================================================
   Confirmação: [data-lp-confirmar="mensagem"] num <form> ou botão/link
   ============================================================ */
const ICONE_CONF = { pri: 'info', ok: 'circle-check', info: 'info', warn: 'triangle-alert', err: 'trash-2', destaque: 'circle-alert' };

const confirmacao = {
  liberado: new WeakSet(),

  /**
   * Abre a confirmação e devolve uma Promise<boolean>.
   * opções: { titulo, mensagem, rotuloAceitar, rotuloRecusar, severidade }
   */
  perguntar(opcoes = {}) {
    const mascara = doc.getElementById('lp-confirmacao');
    if (!mascara) return Promise.resolve(window.confirm(opcoes.mensagem || opcoes.titulo || 'Confirmar?'));
    const sev = ICONE_CONF[opcoes.severidade] ? opcoes.severidade : 'pri';
    mascara.querySelector('[data-lp-conf-titulo]').textContent = opcoes.titulo || 'Confirmar?';
    const msg = mascara.querySelector('[data-lp-conf-mensagem]');
    msg.textContent = opcoes.mensagem || '';
    msg.hidden = !opcoes.mensagem;
    mascara.querySelector('[data-lp-conf-selo]').setAttribute('data-sev-conf', sev);
    mascara.querySelectorAll('[data-lp-conf-ic]').forEach((ic) => {
      ic.hidden = ic.getAttribute('data-lp-conf-ic') !== ICONE_CONF[sev];
    });
    const aceitar = mascara.querySelector('[data-lp-conf-aceitar]');
    aceitar.querySelector('.lp-btn-rotulo').textContent = opcoes.rotuloAceitar || 'Confirmar';
    aceitar.className = aceitar.className.replace(/\blp-btn--(pri|ok|warn|err|info|destaque)\b/g, '').trim();
    if (sev !== 'pri') aceitar.classList.add(`lp-btn--${sev}`);
    mascara.querySelector('[data-lp-conf-recusar] .lp-btn-rotulo').textContent = opcoes.rotuloRecusar || 'Cancelar';

    return new Promise((resolver) => {
      const responder = (valor) => {
        mascara.removeEventListener('kole:resposta', ouvir);
        mascara.removeEventListener('kole:fechado', aoFechar);
        dialogos.fechar(mascara);
        resolver(valor);
      };
      const ouvir = (e) => responder(e.detail === true);
      const aoFechar = () => responder(false);
      mascara.addEventListener('kole:resposta', ouvir);
      mascara.addEventListener('kole:fechado', aoFechar);
      dialogos.abrir(mascara);
    });
  },

  opcoesDe(el) {
    const d = el.dataset;
    return {
      titulo: d.lpConfirmarTitulo || d.lpConfirmar || 'Confirmar?',
      mensagem: d.lpConfirmarTitulo ? d.lpConfirmar : d.lpConfirmarMensagem || '',
      rotuloAceitar: d.lpConfirmarRotulo,
      severidade: d.lpConfirmarSeveridade,
    };
  },
};

/* ============================================================
   Toasts: <x-kole::toasts /> (mensagens da sessão) e Kole.toast({...})
   ============================================================ */
const toasts = {
  timers: new WeakMap(),

  agendar(t) {
    if (t.dataset.lpAgendado) return;
    t.dataset.lpAgendado = '1';
    const ms = Number(t.getAttribute('data-lp-duracao') ?? 5000);
    if (ms > 0) this.timers.set(t, { resta: ms, inicio: Date.now(), id: window.setTimeout(() => this.fechar(t), ms) });
  },

  pausar(t) {
    const tm = this.timers.get(t);
    if (!tm?.id) return;
    window.clearTimeout(tm.id);
    this.timers.set(t, { resta: tm.resta - (Date.now() - tm.inicio), inicio: Date.now(), id: 0 });
  },

  retomar(t) {
    const tm = this.timers.get(t);
    if (tm && !tm.id) {
      const ms = Math.max(tm.resta, 1500);
      this.timers.set(t, { resta: ms, inicio: Date.now(), id: window.setTimeout(() => this.fechar(t), ms) });
    }
  },

  fechar(t) {
    if (!t.isConnected) return;
    t.classList.add('is-saindo');
    window.setTimeout(() => t.remove(), 180);
  },

  /** Kole.toast({ severidade: 'ok'|'info'|'warn'|'err', titulo, detalhe, duracao }) */
  mostrar(opcoes) {
    const area = doc.querySelector('[data-lp-toasts]');
    const sev = ['ok', 'info', 'warn', 'err'].includes(opcoes.severidade) ? opcoes.severidade : 'info';
    const modelo = area?.querySelector(`template[data-lp-toast-modelo="${sev}"]`);
    if (!area || !modelo) return null;
    const t = modelo.content.firstElementChild.cloneNode(true);
    t.querySelector('.lp-toast-titulo').textContent = opcoes.titulo ?? '';
    const detalhe = t.querySelector('.lp-toast-detalhe');
    if (opcoes.detalhe) detalhe.textContent = opcoes.detalhe;
    else detalhe.remove();
    t.setAttribute('data-lp-duracao', String(opcoes.duracao ?? (sev === 'err' ? 8000 : 5000)));
    area.querySelector('.lp-toasts').append(t);
    const vivo = area.querySelector('[data-lp-toasts-vivo]');
    if (vivo && sev !== 'err') vivo.textContent = `${opcoes.titulo ?? ''}. ${opcoes.detalhe ?? ''}`;
    this.agendar(t);
    return t;
  },
};

/* ============================================================
   Campos: senha (mostrar, Caps Lock), contador do textarea
   ============================================================ */
function alternarSenha(botao) {
  const raiz = botao.closest('.lp-senha');
  const input = raiz?.querySelector('input');
  if (!input) return;
  const visivel = input.type === 'password';
  input.type = visivel ? 'text' : 'password';
  botao.setAttribute('aria-pressed', String(visivel));
  botao.setAttribute('aria-label', visivel ? 'Ocultar senha' : 'Mostrar senha');
  botao.querySelectorAll('[data-lp-senha-ic]').forEach((ic) => {
    ic.hidden = (ic.getAttribute('data-lp-senha-ic') === 'mostrar') === visivel;
  });
}

function lerCapsLock(e) {
  const input = e.target;
  const aviso = input.closest('.lp-senha')?.querySelector('[data-lp-caps-aviso]');
  if (aviso && typeof e.getModifierState === 'function') aviso.hidden = !e.getModifierState('CapsLock');
}

function contarTextarea(ta) {
  const contador = ta.closest('.lp-ta')?.querySelector('.lp-ta-contador');
  const max = Number(ta.getAttribute('maxlength'));
  if (!contador || !max) return;
  const pct = ta.value.length / max;
  contador.textContent = `${ta.value.length}/${max}`;
  contador.classList.toggle('is-err', pct >= 1);
  contador.classList.toggle('is-warn', pct >= 0.9 && pct < 1);
}

/* ============================================================
   Eventos delegados
   ============================================================ */
function aoClicar(e) {
  const alvo = e.target instanceof Element ? e.target : null;
  if (!alvo) return;

  // fora de um menu aberto: fecha
  if (menus.aberto && !menus.aberto.contains(alvo)) menus.fechar();
  // fora do painel lateral do menu: fecha
  if (estrutura.asideAberto && !estrutura.asideAberto.contains(alvo) && !alvo.closest('.lp-sidebar')) estrutura.fecharAside();
  // fora da busca: fecha o painel
  doc.querySelectorAll('[data-lp-busca]').forEach((r) => !r.contains(alvo) && busca.fechar(r));

  const el = alvo.closest(
    '[data-lp-menu-botao], [data-lp-sidebar-alternar], .lp-sidebar-backdrop, [data-lp-grupo], .lp-nav-sub-parent, ' +
      '[data-lp-aside-fechar], [data-lp-tema-alternar], [data-lp-densidade], [data-lp-abrir], [data-lp-fechar], ' +
      '[data-lp-conf-aceitar], [data-lp-conf-recusar], [data-lp-toast-fechar], [data-lp-alerta-fechar], ' +
      '[data-lp-senha-revelar], [data-lp-pular], .lp-sobre, a[data-lp-confirmar], button[data-lp-confirmar], .lp-sidebar a[href], .lp-sidebar-aside a[href]',
  );
  if (!el) return;

  if (el.matches('[data-lp-menu-botao]')) menus.alternar(el);
  else if (el.matches('[data-lp-sidebar-alternar]')) estrutura.alternar(el.closest('.lp-layout'));
  else if (el.matches('.lp-sidebar-backdrop')) estrutura.definir(el.closest('.lp-layout'), false, false);
  else if (el.matches('[data-lp-grupo]')) estrutura.clicarGrupo(el);
  else if (el.matches('.lp-nav-sub-parent')) {
    const g = el.closest('.lp-nav-sub-grp');
    if (g) estrutura.abrirSubgrupo(g, !g.classList.contains('lp-sub-open'));
  } else if (el.matches('[data-lp-aside-fechar]')) estrutura.fecharAside();
  else if (el.matches('[data-lp-tema-alternar]')) prefs.alternarTema();
  else if (el.matches('[data-lp-densidade]')) prefs.definirDensidade(el.getAttribute('data-lp-densidade'));
  else if (el.matches('[data-lp-abrir]')) {
    e.preventDefault();
    dialogos.abrir(el.getAttribute('data-lp-abrir'), el);
  } else if (el.matches('[data-lp-fechar]')) dialogos.fechar(el.closest('.lp-sobre'));
  else if (el.matches('[data-lp-conf-aceitar], [data-lp-conf-recusar]')) {
    el.closest('.lp-sobre')?.dispatchEvent(new CustomEvent('kole:resposta', { detail: el.matches('[data-lp-conf-aceitar]') }));
  } else if (el.matches('[data-lp-toast-fechar]')) {
    const t = el.closest('.lp-toast');
    if (t) toasts.fechar(t);
  } else if (el.matches('[data-lp-alerta-fechar]')) el.closest('.lp-alerta')?.remove();
  else if (el.matches('[data-lp-senha-revelar]')) alternarSenha(el);
  else if (el.matches('[data-lp-pular]')) {
    const destino = doc.getElementById(el.getAttribute('href').slice(1));
    if (destino) {
      e.preventDefault();
      destino.focus();
    }
  } else if (el.matches('.lp-sobre')) {
    // clique na máscara (fora do painel)
    if (alvo === el && dialogos.dispensavel(el)) dialogos.fechar(el);
    else if (alvo === el) {
      el.classList.remove('lp-sobre-recusa');
      void el.offsetWidth;
      el.classList.add('lp-sobre-recusa');
    }
  } else if (el.matches('[data-lp-confirmar]')) {
    // link ou botão com confirmação (o <form> é tratado no submit)
    if (confirmacao.liberado.has(el)) {
      confirmacao.liberado.delete(el);
      return;
    }
    if (el.matches('button[type="submit"], button:not([type])') && el.form) return;
    e.preventDefault();
    confirmacao.perguntar(confirmacao.opcoesDe(el)).then((ok) => {
      if (!ok) return;
      confirmacao.liberado.add(el);
      el.click();
    });
  } else if (el.matches('.lp-sidebar a[href], .lp-sidebar-aside a[href]')) {
    // navegou pelo menu: em tela estreita a gaveta fecha
    const layout = el.closest('.lp-layout');
    if (layout && estrutura.estreito.matches) estrutura.definir(layout, false, false);
    estrutura.fecharAside();
  }
}

function aoEnviar(e) {
  const form = e.target;
  if (!(form instanceof HTMLFormElement)) return;
  const submitter = e.submitter;
  const fonte = submitter?.hasAttribute('data-lp-confirmar') ? submitter : form.hasAttribute('data-lp-confirmar') ? form : null;
  if (!fonte) return;
  if (confirmacao.liberado.has(form)) {
    confirmacao.liberado.delete(form);
    return;
  }
  e.preventDefault();
  confirmacao.perguntar(confirmacao.opcoesDe(fonte)).then((ok) => {
    if (!ok) return;
    confirmacao.liberado.add(form);
    form.requestSubmit(submitter && submitter.form === form ? submitter : undefined);
  });
}

function aoTeclar(e) {
  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
    const input = doc.querySelector('[data-lp-busca][data-lp-atalho] .lp-pb-input');
    if (input && input.offsetParent !== null) {
      e.preventDefault();
      input.focus();
      return;
    }
  }
  if (e.target instanceof Element && e.target.matches('.lp-pb-input')) {
    busca.teclar(e, e.target);
    if (e.defaultPrevented || e.key === 'Escape') return;
  }
  if (e.key === 'Tab' && dialogos.topo()) dialogos.prender(e);
  if (e.key === 'Escape') {
    dica.esconder();
    const topo = dialogos.topo();
    if (topo) {
      if (dialogos.dispensavel(topo)) dialogos.fechar(topo);
      return;
    }
    if (menus.aberto) {
      const botao = menus.aberto.querySelector('[data-lp-menu-botao]');
      menus.fechar();
      botao?.focus();
    }
    estrutura.fecharAside();
  }
}

function iniciarEventos() {
  doc.addEventListener('click', aoClicar);
  doc.addEventListener('submit', aoEnviar, true);
  doc.addEventListener('keydown', aoTeclar);
  doc.addEventListener('keydown', (e) => e.target instanceof Element && e.target.matches('[data-lp-capslock]') && lerCapsLock(e));
  doc.addEventListener('keyup', (e) => e.target instanceof Element && e.target.matches('[data-lp-capslock]') && lerCapsLock(e));

  doc.addEventListener('input', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    if (t.matches('.lp-pb-input')) {
      const raiz = busca.raiz(t);
      if (raiz) {
        busca.abrir(raiz);
        busca.filtrar(raiz);
      }
    } else if (t.matches('textarea[data-lp-contador]')) contarTextarea(t);
  });
  doc.addEventListener('change', (e) => {
    const t = e.target;
    if (t instanceof Element && t.matches('[data-lp-enviar-ao-mudar]')) t.form?.requestSubmit();
  });
  doc.addEventListener('focusin', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    if (t.matches('.lp-pb-input')) {
      const raiz = busca.raiz(t);
      if (raiz) {
        busca.abrir(raiz);
        busca.filtrar(raiz);
      }
    }
    const comDica = t.closest('[data-lp-dica]');
    if (comDica && t.matches(':focus-visible')) dica.agendar(comDica, true);
    const toast = t.closest('.lp-toast[data-lp-agendado]');
    if (toast) toasts.pausar(toast);
  });
  doc.addEventListener('focusout', (e) => {
    if (e.target instanceof Element && e.target.closest('[data-lp-dica]')) dica.esconder();
    const toast = e.target instanceof Element && e.target.closest('.lp-toast[data-lp-agendado]');
    if (toast) toasts.retomar(toast);
  });
  doc.addEventListener('mouseover', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    const comDica = t?.closest('[data-lp-dica]');
    if (comDica && comDica !== dica.alvo && !comDica.contains(e.relatedTarget)) dica.agendar(comDica, false);
    const toast = t?.closest('.lp-toast[data-lp-agendado]');
    if (toast && !toast.contains(e.relatedTarget)) toasts.pausar(toast);
  });
  doc.addEventListener('mouseout', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    const comDica = t?.closest('[data-lp-dica]');
    if (comDica && !comDica.contains(e.relatedTarget)) dica.esconder();
    const toast = t?.closest('.lp-toast[data-lp-agendado]');
    if (toast && !toast.contains(e.relatedTarget)) toasts.retomar(toast);
  });
  doc.addEventListener('pointerdown', () => dica.esconder());
  window.addEventListener('scroll', () => dica.esconder(), true);
  doc.addEventListener(
    'scroll',
    (e) => {
      // rolou o menu com o painel lateral aberto: fecha (ele ficaria solto)
      if (e.target instanceof Element && e.target.matches('.lp-sidebar-nav')) estrutura.fecharAside();
    },
    true,
  );
}

/** Aplica o estado inicial ao HTML que já está na página (e ao que chegar via `Kole.iniciar(raiz)`). */
function iniciar(raiz = doc) {
  raiz.querySelectorAll('.lp-toast[data-lp-duracao]').forEach((t) => toasts.agendar(t));
  raiz.querySelectorAll('textarea[data-lp-contador]').forEach(contarTextarea);
  raiz.querySelectorAll('.lp-sobre[data-lp-aberto]').forEach((m) => {
    m.removeAttribute('data-lp-aberto');
    dialogos.abrir(m, null);
  });
}

let iniciado = false;
function iniciarTudo() {
  if (iniciado) return;
  iniciado = true;
  prefs.iniciar();
  estrutura.iniciar();
  iniciarEventos();
  iniciar();
}

if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', iniciarTudo, { once: true });
else iniciarTudo();

const Kole = {
  iniciar,
  toast: (opcoes) => toasts.mostrar(opcoes),
  confirmar: (opcoes) => confirmacao.perguntar(opcoes),
  abrirDialogo: (id) => dialogos.abrir(id),
  fecharDialogo: (id) => dialogos.fechar(typeof id === 'string' ? doc.getElementById(id) : id),
  definirTema: (tema) => prefs.definirTema(tema),
  alternarTema: () => prefs.alternarTema(),
  definirDensidade: (densidade) => prefs.definirDensidade(densidade),
  get tema() {
    return prefs.tema;
  },
  get densidade() {
    return prefs.densidade;
  },
};

window.Kole = Kole;
export default Kole;
