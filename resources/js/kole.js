/* ============================================================
   celke/kole-laravel — behavior of the Blade components.

   - No dependency (not even Alpine): lives with Alpine, Livewire and HTMX.
   - Events delegated on the document: also works for HTML that arrives later.
   - No eval, no innerHTML with data, no inline style attribute: text goes in
     through textContent and position through CSSOM, so it runs with a strict CSP.
   - Same localStorage keys as kole-react (kl-preferences,
     kl-sidebar-expanded): the choice holds on Blade and Inertia pages.

   Usage: import '../../vendor/celke/kole-laravel/resources/js/kole.js';
   The API lives in window.Kole (toast, confirm, openDialog…).
   ============================================================ */

const PREFERENCES_KEY = 'kl-preferences';
/** 0.x key: read (and converted) while the 1.0 one doesn't exist. */
const OLD_PREFERENCES_KEY = 'lp-preferencias';
/** 0.x values (theme, density) → 1.0. */
const OLD_VALUES = {
  claro: 'light', escuro: 'dark', sistema: 'system', compacta: 'compact', confortavel: 'comfortable', espacosa: 'spacious',
  pri: 'primary', ok: 'success', warn: 'warning', err: 'danger', destaque: 'accent', neutra: 'neutral',
  cima: 'top', baixo: 'bottom', direita: 'right', esquerda: 'left',
};
/** 0.x option names of Kole.toast() / Kole.confirm() → 1.0. */
const OLD_OPTIONS = { titulo: 'title', mensagem: 'message', detalhe: 'detail', duracao: 'duration', severidade: 'severity', rotuloAceitar: 'acceptLabel', rotuloRecusar: 'rejectLabel' };
const SIDEBAR_KEY = 'kl-sidebar-expanded';
const THEMES = { light: 'light', dark: 'dark', system: 'system' };
const DENSITIES = { compact: 'density-compact', comfortable: 'density-comfortable', spacious: 'density-cozy' };
const DARK_QUERY = '(prefers-color-scheme: dark)';
const FOCUSABLE =
  'a[href], button:not([disabled]), input:not([disabled]):not([type="hidden"]), select:not([disabled]), textarea:not([disabled]), [tabindex]:not([tabindex="-1"])';

import { setCodeHighlighter, startComponentEvents, startComponents } from './components.js';
import { setFieldError, setFieldErrors, startFieldEvents, startFields } from './fields.js';
import { startWidgetEvents, startWidgets } from './widgets.js';
import { startBoardEvents, startBoards } from './board.js';
import { startKanbanEvents, startKanbans } from './kanban.js';
import { startChartEvents, startCharts } from './charts.js';
import { addMessage, setGenerating, startChatEvents, startChats, updateMessage } from './chat.js';
import { calendarApi, startCalendarEvents, startCalendars } from './calendar.js';
import { formatVideoTime, startCourseEvents, startCourses } from './courses.js';
import { msg } from './messages.js';
import { pageLoading, startPageLoading } from './page-loading.js';

const doc = document;
const html = doc.documentElement;

function media(query) {
  try {
    return window.matchMedia(query);
  } catch {
    return { matches: false, addEventListener() {} };
  }
}

function readStored(key) {
  try {
    return localStorage.getItem(key);
  } catch {
    return null;
  }
}

/** What is saved, in the 1.0 format (accepts the 0.x one: `{ tema, densidade }` in Portuguese). */
function readPreferences() {
  let raw = {};
  try {
    raw = JSON.parse(readStored(PREFERENCES_KEY) || readStored(OLD_PREFERENCES_KEY) || '{}') || {};
  } catch {
    raw = {};
  }
  const out = { ...raw };
  delete out.tema;
  delete out.densidade;
  delete out.idioma;
  const theme = raw.theme ?? raw.tema;
  const density = raw.density ?? raw.densidade;
  const language = raw.language ?? raw.idioma;
  if (theme) out.theme = OLD_VALUES[theme] ?? theme;
  if (density) out.density = OLD_VALUES[density] ?? density;
  if (language) out.language = language;
  return out;
}

/** Options in the 0.x format (titulo, severidade: 'err'…) are read too. */
function legacyOptions(options = {}) {
  const out = { ...options };
  for (const [old, name] of Object.entries(OLD_OPTIONS)) if (out[name] === undefined && out[old] !== undefined) out[name] = out[old];
  if (out.severity) out.severity = OLD_VALUES[out.severity] ?? out.severity;
  return out;
}

function removeStored(key) {
  try {
    localStorage.removeItem(key);
  } catch {
    /* private browsing */
  }
}

function writeStored(key, value) {
  try {
    localStorage.setItem(key, value);
  } catch {
    /* private browsing: goes on without remembering */
  }
}

function normalize(text) {
  return String(text)
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .toLowerCase();
}

/* ============================================================
   Preferences: theme and density
   ============================================================ */
const prefs = {
  theme: 'system',
  density: 'comfortable',
  systemDark: media(DARK_QUERY),

  start() {
    const saved = readPreferences();
    const themeAttribute = html.getAttribute('data-theme');
    this.theme = THEMES[saved.theme] ? saved.theme : THEMES[themeAttribute] ? themeAttribute : 'system';
    const currentClass = Object.keys(DENSITIES).find((d) => html.classList.contains(DENSITIES[d]));
    this.density = DENSITIES[saved.density] ? saved.density : currentClass || 'comfortable';
    this.systemDark.addEventListener('change', () => this.theme === 'system' && this.apply());
    this.apply();
  },

  dark() {
    return this.theme === 'dark' || (this.theme === 'system' && this.systemDark.matches);
  },

  apply() {
    html.setAttribute('data-theme', THEMES[this.theme]);
    html.toggleAttribute('data-kl-dark', this.dark());
    // density goes on <html> (initial script) and on <body> (like the UiProvider)
    for (const el of [html, doc.body]) {
      if (!el) continue;
      Object.values(DENSITIES).forEach((c) => el.classList.remove(c));
      el.classList.add(DENSITIES[this.density]);
    }
    this.updateControls();
  },

  save() {
    // keeps what kole-react saves in the same key (the language) and drops the 0.x key
    writeStored(PREFERENCES_KEY, JSON.stringify({ ...readPreferences(), theme: this.theme, density: this.density }));
    removeStored(OLD_PREFERENCES_KEY);
    this.apply();
  },

  setTheme(theme) {
    theme = OLD_VALUES[theme] ?? theme;
    if (!THEMES[theme]) return;
    this.theme = theme;
    this.save();
  },

  // like kole-react: toggles what is on screen (on `system`, goes to the opposite)
  toggleTheme() {
    this.setTheme(this.dark() ? 'light' : 'dark');
  },

  setDensity(density) {
    density = OLD_VALUES[density] ?? density;
    if (!DENSITIES[density]) return;
    this.density = density;
    this.save();
  },

  updateControls() {
    const label = this.dark() ? msg('lightTheme') : msg('darkTheme');
    doc.querySelectorAll('[data-kl-theme-toggle]').forEach((b) => {
      b.setAttribute('aria-label', label);
      if (b.hasAttribute('data-kl-tooltip')) b.setAttribute('data-kl-tooltip', label);
      b.querySelectorAll('[data-kl-theme-label]').forEach((s) => (s.textContent = label));
    });
    doc.querySelectorAll('[data-kl-density]').forEach((b) => {
      b.setAttribute('aria-pressed', String(b.getAttribute('data-kl-density') === this.density));
      b.classList.toggle('kl-active', b.getAttribute('data-kl-density') === this.density);
    });
    doc.querySelectorAll('[data-kl-density-trigger]').forEach((b) => {
      const label = msg('density', { name: msg(this.density) });
      b.setAttribute('aria-label', label);
      b.setAttribute('data-kl-tooltip', label);
      b.querySelectorAll('[data-kl-density-icon]').forEach((ic) => {
        ic.hidden = ic.getAttribute('data-kl-density-icon') !== this.density;
      });
    });
  },
};

/* ============================================================
   Topbar dropdown menus (density, bell, user…)
   ============================================================ */
const menus = {
  current: null,

  toggle(buttonNode) {
    const wrap = buttonNode.closest('[data-kl-menu]');
    if (!wrap) return;
    if (this.current === wrap) this.close();
    else {
      this.close();
      this.open(wrap);
    }
  },

  open(wrap) {
    const buttonNode = wrap.querySelector('[data-kl-menu-button]');
    const panel = wrap.querySelector('[data-kl-menu-panel]');
    if (!buttonNode || !panel) return;
    panel.hidden = false;
    buttonNode.setAttribute('aria-expanded', 'true');
    buttonNode.classList.add('kl-menu-open');
    buttonNode.querySelector('.kl-profile-caret')?.classList.add('kl-caret-open');
    this.current = wrap;
  },

  close() {
    const wrap = this.current;
    if (!wrap) return;
    const buttonNode = wrap.querySelector('[data-kl-menu-button]');
    const panel = wrap.querySelector('[data-kl-menu-panel]');
    if (panel) panel.hidden = true;
    if (buttonNode) {
      buttonNode.setAttribute('aria-expanded', 'false');
      buttonNode.classList.remove('kl-menu-open');
      buttonNode.querySelector('.kl-profile-caret')?.classList.remove('kl-caret-open');
    }
    this.current = null;
  },
};

/* ============================================================
   App shell: sidebar, menu groups, side panel
   ============================================================ */
const appShell = {
  narrow: media('(max-width: 64rem)'),
  mobile: media('(max-width: 48rem)'),
  openAside: null,

  layouts() {
    return doc.querySelectorAll('.kl-layout[data-kl-app-shell]');
  },

  start() {
    const sync = () => this.layouts().forEach((l) => this.measure(l));
    this.narrow.addEventListener('change', sync);
    this.mobile.addEventListener('change', sync);
    // the current page's group already comes open from the server (and the person can still close it)
    this.layouts().forEach((l) => {
      this.measure(l, true);
      this.watchFooter(l);
    });
  },

  // the footer's height in --footer-h (same as kole-react's AppShell): full-height pages (form,
  // page tabs) leave room for it, otherwise the content scrolls by the footer's height
  watchFooter(layout) {
    const footer = layout.querySelector('.kl-main > .kl-footer');
    if (!footer || typeof ResizeObserver === 'undefined') return;
    const paint = () => footer.parentElement.style.setProperty('--footer-h', `${footer.offsetHeight}px`);
    paint();
    new ResizeObserver(paint).observe(footer);
  },

  measure(layout, initial = false) {
    const narrow = this.narrow.matches;
    layout.classList.toggle('kl-vp-narrow', narrow);
    layout.classList.toggle('kl-vp-mobile', this.mobile.matches);
    // narrow screens start (and come back) collapsed; wide ones go back to what was remembered
    if (narrow) this.set(layout, false, false);
    else if (!initial) this.set(layout, readStored(SIDEBAR_KEY) !== '0', false);
    else this.updateButtons(layout);
  },

  expanded(layout) {
    return layout.classList.contains('kl-sidebar-expanded');
  },

  set(layout, expanded, remember = true) {
    layout.classList.toggle('kl-sidebar-expanded', expanded);
    if (remember && !this.narrow.matches) writeStored(SIDEBAR_KEY, expanded ? '1' : '0');
    if (expanded) this.closeAside();
    this.updateButtons(layout);
  },

  toggle(layout) {
    this.set(layout, !this.expanded(layout));
  },

  updateButtons(layout) {
    const expanded = this.expanded(layout);
    layout.querySelectorAll('[data-kl-sidebar-toggle]').forEach((b) => {
      b.setAttribute('aria-expanded', String(expanded));
      if (b.classList.contains('kl-ham')) {
        const label = expanded ? msg('collapseMenu') : msg('expandMenu');
        b.setAttribute('aria-label', label);
        b.setAttribute('data-kl-tooltip', label);
      }
    });
    // collapsed, the group isn't "open" (it opens the side panel); on expanding, it goes back as it was
    layout.querySelectorAll('.kl-sidebar-items > .kl-nav-group').forEach((g) => {
      if (!expanded && g.classList.contains('kl-group-open')) {
        g.dataset.klOpened = '1';
        this.openGroup(g, false);
      } else if (expanded && g.dataset.klOpened === '1') {
        delete g.dataset.klOpened;
        this.openGroup(g, true);
      }
    });
    // an item with no visible text (collapsed sidebar) gets the label as a tooltip
    layout.querySelectorAll('.kl-sidebar-items > .kl-nav-item[data-kl-label]').forEach((a) => {
      if (expanded) a.removeAttribute('data-kl-tooltip');
      else a.setAttribute('data-kl-tooltip', a.getAttribute('data-kl-label'));
    });
  },

  openGroup(group, open) {
    group.classList.toggle('kl-group-open', open);
    group.querySelector(':scope > .kl-nav-parent')?.setAttribute('aria-expanded', String(open));
  },

  openSubgroup(group, open) {
    group.classList.toggle('kl-sub-open', open);
    group.querySelector(':scope > .kl-nav-sub-parent')?.setAttribute('aria-expanded', String(open));
  },

  // click on a group: accordion with the sidebar open, side panel when collapsed
  clickGroup(buttonNode) {
    const group = buttonNode.closest('.kl-nav-group');
    const layout = buttonNode.closest('.kl-layout');
    if (!group || !layout) return;
    if (this.expanded(layout)) {
      this.openGroup(group, !group.classList.contains('kl-group-open'));
      return;
    }
    const id = buttonNode.getAttribute('data-kl-group');
    const aside = layout.querySelector(`.kl-sidebar-aside[data-kl-aside="${CSS.escape(id)}"]`);
    if (!aside) return;
    if (this.openAside === aside) {
      this.closeAside();
      return;
    }
    this.closeAside();
    const top = buttonNode.getBoundingClientRect().top;
    aside.style.setProperty('--aside-topo', `${Math.max(8, Math.min(top, window.innerHeight - 320))}px`);
    aside.hidden = false;
    group.classList.add('kl-aside-on');
    buttonNode.setAttribute('aria-expanded', 'true');
    this.openAside = aside;
  },

  closeAside() {
    const aside = this.openAside;
    if (!aside) return;
    aside.hidden = true;
    const layout = aside.closest('.kl-layout');
    const id = aside.getAttribute('data-kl-aside');
    const buttonNode = layout?.querySelector(`[data-kl-group="${CSS.escape(id)}"]`);
    buttonNode?.setAttribute('aria-expanded', 'false');
    buttonNode?.closest('.kl-nav-group')?.classList.remove('kl-aside-on');
    this.openAside = null;
  },
};

/* ============================================================
   Menu search (topbar)
   ============================================================ */
const search = {
  MAX: 8,

  root(el) {
    return el.closest('[data-kl-search]');
  },

  open(root) {
    const panel = root.querySelector('.kl-cmd-palette-panel');
    if (panel) panel.hidden = false;
    root.querySelector('.kl-cmd-palette-input')?.setAttribute('aria-expanded', 'true');
  },

  close(root) {
    const panel = root.querySelector('.kl-cmd-palette-panel');
    if (panel) panel.hidden = true;
    root.querySelector('.kl-cmd-palette-input')?.setAttribute('aria-expanded', 'false');
    root.dataset.klActive = '-1';
  },

  filter(root) {
    const input = root.querySelector('.kl-cmd-palette-input');
    const list = root.querySelector('[data-kl-search-results]');
    const template = root.querySelector('template[data-kl-search-items]');
    const status = root.querySelector('[data-kl-search-status]');
    if (!input || !list || !template) return;
    const term = normalize(input.value.trim());
    list.replaceChildren();
    root.dataset.klActive = '-1';

    if (!term) {
      list.append(this.tooltip(root.querySelector('template[data-kl-search-empty]')));
      if (status) status.textContent = '';
      return;
    }
    const matching = [...template.content.querySelectorAll('.kl-cmd-palette-item')].filter((a) =>
      normalize(a.getAttribute('data-kl-text') || '').includes(term),
    );
    if (status) status.textContent = msg('searchFound', { n: matching.length });
    if (!matching.length) {
      const p = doc.createElement('p');
      p.className = 'kl-cmd-palette-hint';
      p.textContent = msg('searchNothing');
      list.append(p);
      return;
    }
    const title = doc.createElement('div');
    title.className = 'kl-cmd-palette-title';
    title.textContent = msg('searchMenu');
    list.append(title, ...matching.slice(0, this.MAX).map((a) => a.cloneNode(true)));
    if (matching.length > this.MAX) {
      const p = doc.createElement('p');
      p.className = 'kl-cmd-palette-hint';
      p.textContent = msg('searchOverflow', { n: matching.length - this.MAX });
      list.append(p);
    }
  },

  tooltip(template) {
    return template ? template.content.cloneNode(true) : doc.createDocumentFragment();
  },

  move(root, step) {
    const options = [...root.querySelectorAll('[data-kl-search-results] .kl-cmd-palette-item')];
    if (!options.length) return;
    let active = Number(root.dataset.klActive ?? -1) + step;
    if (active < 0) active = options.length - 1;
    if (active >= options.length) active = 0;
    root.dataset.klActive = String(active);
    options.forEach((o, i) => o.classList.toggle('is-active', i === active));
    options[active].scrollIntoView({ block: 'nearest' });
  },

  keyDown(e, input) {
    const root = this.root(input);
    if (!root) return;
    if (e.key === 'ArrowDown' || e.key === 'ArrowUp') {
      e.preventDefault();
      this.open(root);
      this.move(root, e.key === 'ArrowDown' ? 1 : -1);
    } else if (e.key === 'Enter') {
      const active = root.querySelectorAll('[data-kl-search-results] .kl-cmd-palette-item')[Number(root.dataset.klActive ?? -1)];
      if (active) {
        e.preventDefault();
        active.click();
      } else if (!root.matches('form')) {
        e.preventDefault(); // no global search: Enter does nothing
      }
    } else if (e.key === 'Escape') {
      if (input.value) {
        input.value = '';
        this.filter(root);
      } else {
        this.close(root);
        input.blur();
      }
    }
  },
};

/* ============================================================
   Dica (tooltip): [data-kl-tooltip="texto"] [data-kl-tooltip-position]
   ============================================================ */
const tooltip = {
  el: null,
  target: null,
  timer: 0,

  schedule(target, immediate) {
    window.clearTimeout(this.timer);
    const delay = immediate ? 0 : Number(target.getAttribute('data-kl-tooltip-delay') || 350);
    this.timer = window.setTimeout(() => this.show(target), delay);
  },

  show(target) {
    const text = target.getAttribute('data-kl-tooltip');
    if (!text || !target.isConnected) return;
    this.hide();
    const r = target.getBoundingClientRect();
    const attribute = target.getAttribute('data-kl-tooltip-position') || 'top';
    let side = OLD_VALUES[attribute] ?? attribute;
    if (side === 'top' && r.top < 48) side = 'bottom';
    else if (side === 'bottom' && window.innerHeight - r.bottom < 48) side = 'top';
    else if (side === 'right' && window.innerWidth - r.right < 160) side = 'left';
    else if (side === 'left' && r.left < 160) side = 'right';
    const cx = r.left + r.width / 2;
    const cy = r.top + r.height / 2;
    const pos = {
      top: [r.top - 6, cx],
      bottom: [r.bottom + 6, cx],
      right: [cy, r.right + 6],
      left: [cy, r.left - 6],
    }[side];

    const el = doc.createElement('div');
    el.className = `kl-tooltip kl-tooltip--${side}`;
    el.setAttribute('aria-hidden', 'true');
    el.textContent = text;
    el.style.top = `${pos[0]}px`;
    el.style.left = `${pos[1]}px`;
    doc.body.append(el);
    // near the edge of the screen the bubble slides inward; the arrow keeps pointing at the target
    if (side === 'top' || side === 'bottom') {
      const box = el.getBoundingClientRect();
      const edge = 8;
      let shift = 0;
      if (box.right > window.innerWidth - edge) shift = Math.min(box.right - (window.innerWidth - edge), box.left - edge);
      else if (box.left < edge) shift = box.left - edge;
      if (shift) {
        el.style.left = `${pos[1] - shift}px`;
        el.style.setProperty('--kl-tooltip-shift', `${shift}px`);
      }
    }
    this.el = el;
    this.target = target;
  },

  hide() {
    window.clearTimeout(this.timer);
    this.el?.remove();
    this.el = null;
    this.target = null;
  },
};

/* ============================================================
   Dialogs: <x-kole::dialog id="…"> + [data-kl-open="…"] / [data-kl-close]
   ============================================================ */
const dialogs = {
  stack: [],

  open(id, origin = doc.activeElement) {
    const mask = typeof id === 'string' ? doc.getElementById(id) : id;
    if (!mask || !mask.matches('.kl-overlay') || this.stack.some((p) => p.mask === mask)) return;
    mask.hidden = false;
    this.stack.push({ mask, origin });
    doc.body.style.overflow = 'hidden';
    const panel = mask.querySelector('[role="dialog"], [role="alertdialog"]');
    const target =
      panel?.querySelector('[data-foco-inicial]') ||
      panel?.querySelector(FOCUSABLE.split(',').map((s) => `.kl-dialog-body ${s}`).join(',')) ||
      panel;
    target?.focus();
    mask.dispatchEvent(new CustomEvent('kole:aberto', { bubbles: true }));
  },

  close(mask = this.stack[this.stack.length - 1]?.mask) {
    const i = this.stack.findIndex((p) => p.mask === mask);
    if (i < 0) return;
    const [{ origin }] = this.stack.splice(i, 1);
    mask.hidden = true;
    if (!this.stack.length) doc.body.style.overflow = '';
    if (origin && origin.isConnected) origin.focus?.();
    mask.dispatchEvent(new CustomEvent('kole:fechado', { bubbles: true }));
  },

  top() {
    return this.stack[this.stack.length - 1]?.mask ?? null;
  },

  dismissible(mask) {
    return mask.getAttribute('data-kl-dismissible') !== 'false';
  },

  // Tab cycles inside the topmost dialog
  trap(e) {
    const mask = this.top();
    if (!mask) return;
    const focusables = [...mask.querySelectorAll(FOCUSABLE)].filter((el) => el.offsetParent !== null || el === doc.activeElement);
    if (!focusables.length) {
      e.preventDefault();
      return;
    }
    const first = focusables[0];
    const last = focusables[focusables.length - 1];
    if (!mask.contains(doc.activeElement)) {
      e.preventDefault();
      first.focus();
    } else if (e.shiftKey && doc.activeElement === first) {
      e.preventDefault();
      last.focus();
    } else if (!e.shiftKey && doc.activeElement === last) {
      e.preventDefault();
      first.focus();
    }
  },
};

/* ============================================================
   Confirmation: [data-kl-confirm="message"] on a <form> or a button/link
   ============================================================ */
const CONFIRM_ICON = { primary: 'info', success: 'circle-check', info: 'info', warning: 'triangle-alert', danger: 'trash-2', accent: 'circle-alert' };

const confirm = {
  released: new WeakSet(),

  /**
   * Opens the confirmation and returns a Promise<boolean>.
   * options: { title, message, acceptLabel, rejectLabel, severity }
   */
  ask(options = {}) {
    const mask = doc.getElementById('kl-confirm');
    options = legacyOptions(options);
    if (!mask) return Promise.resolve(window.confirm(options.message || options.title || msg('confirmTitle')));
    const sev = CONFIRM_ICON[options.severity] ? options.severity : 'primary';
    mask.querySelector('[data-kl-confirm-dialog-title]').textContent = options.title || msg('confirmTitle');
    const messageNode = mask.querySelector('[data-kl-confirm-dialog-message]');
    messageNode.textContent = options.message || '';
    messageNode.hidden = !options.message;
    mask.querySelector('[data-kl-confirm-dialog-badge]').setAttribute('data-sev-confirm', sev);
    mask.querySelectorAll('[data-kl-confirm-dialog-icon]').forEach((ic) => {
      ic.hidden = ic.getAttribute('data-kl-confirm-dialog-icon') !== CONFIRM_ICON[sev];
    });
    const accept = mask.querySelector('[data-kl-confirm-dialog-accept]');
    accept.querySelector('.kl-btn-label').textContent = options.acceptLabel || msg('confirm');
    accept.className = accept.className.replace(/\bkl-btn--(primary|success|warning|danger|info|accent)\b/g, '').trim();
    if (sev !== 'primary') accept.classList.add(`kl-btn--${sev}`);
    mask.querySelector('[data-kl-confirm-dialog-reject] .kl-btn-label').textContent = options.rejectLabel || msg('cancel');

    return new Promise((resolve) => {
      const answer = (value) => {
        mask.removeEventListener('kole:resposta', listen);
        mask.removeEventListener('kole:fechado', onClose);
        dialogs.close(mask);
        resolve(value);
      };
      const listen = (e) => answer(e.detail === true);
      const onClose = () => answer(false);
      mask.addEventListener('kole:resposta', listen);
      mask.addEventListener('kole:fechado', onClose);
      dialogs.open(mask);
    });
  },

  optionsOf(el) {
    const d = el.dataset;
    return {
      title: d.klConfirmTitle || d.klConfirm || msg('confirmTitle'),
      message: d.klConfirmTitle ? d.klConfirm : d.klConfirmMessage || '',
      acceptLabel: d.klConfirmLabel,
      severity: d.klConfirmSeverity,
    };
  },
};

/* ============================================================
   Toasts: <x-kole::toasts /> (session messages) and Kole.toast({...})
   ============================================================ */
const toasts = {
  timers: new WeakMap(),

  schedule(t) {
    if (t.dataset.klScheduled) return;
    t.dataset.klScheduled = '1';
    const ms = Number(t.getAttribute('data-kl-duration') ?? 5000);
    if (ms > 0) this.timers.set(t, { remaining: ms, start: Date.now(), id: window.setTimeout(() => this.close(t), ms) });
  },

  pause(t) {
    const tm = this.timers.get(t);
    if (!tm?.id) return;
    window.clearTimeout(tm.id);
    this.timers.set(t, { remaining: tm.remaining - (Date.now() - tm.start), start: Date.now(), id: 0 });
  },

  resume(t) {
    const tm = this.timers.get(t);
    if (tm && !tm.id) {
      const ms = Math.max(tm.remaining, 1500);
      this.timers.set(t, { remaining: ms, start: Date.now(), id: window.setTimeout(() => this.close(t), ms) });
    }
  },

  close(t) {
    if (!t.isConnected) return;
    t.classList.add('is-leaving');
    window.setTimeout(() => t.remove(), 180);
  },

  /** Kole.toast({ severity: 'success'|'info'|'warning'|'danger', title, detail, duration }) */
  show(options) {
    const area = doc.querySelector('[data-kl-toasts]');
    options = legacyOptions(options);
    const sev = ['success', 'info', 'warning', 'danger'].includes(options.severity) ? options.severity : 'info';
    const template = area?.querySelector(`template[data-kl-toast-template="${sev}"]`);
    if (!area || !template) return null;
    const t = template.content.firstElementChild.cloneNode(true);
    t.querySelector('.kl-toast-title').textContent = options.title ?? '';
    const detail = t.querySelector('.kl-toast-detail');
    if (options.detail) detail.textContent = options.detail;
    else detail.remove();
    // color and appearance (kole-react's ToastOptions): soft by default, in the severity's color
    if (options.color) {
      t.classList.remove(`kl-toast--${sev}`);
      t.classList.add(`kl-toast--${options.color}`);
    }
    if (options.appearance) {
      t.classList.remove('kl-toast--soft');
      t.classList.add(`kl-toast--${options.appearance}`);
    }
    if (options.icon === false) t.querySelector('.kl-toast-icon')?.remove();
    else if (options.icon) {
      const svg = area.querySelector(`template[data-kl-toast-icon="${CSS.escape(options.icon)}"]`)?.content.firstElementChild?.cloneNode(true);
      if (svg) t.querySelector('.kl-toast-icon')?.replaceWith(svg);
    }
    t.setAttribute('data-kl-duration', String(options.duration ?? (sev === 'danger' ? 8000 : 5000)));
    // another corner of the screen: its own stack
    const positions = ['top-left', 'top-center', 'top-right', 'middle-left', 'middle-center', 'middle-right', 'bottom-left', 'bottom-center', 'bottom-right'];
    let stack = area.querySelector('.kl-toasts');
    if (positions.includes(options.position)) {
      stack = area.querySelector(`.kl-toasts--${options.position}`);
      if (!stack) {
        stack = doc.createElement('div');
        stack.className = `kl-toasts kl-toasts--${options.position}`;
        area.append(stack);
      }
    }
    stack.append(t);
    const alive = area.querySelector('[data-kl-toasts-live]');
    if (alive && sev !== 'danger') alive.textContent = `${options.title ?? ''}. ${options.detail ?? ''}`;
    this.schedule(t);
    return t;
  },
};

/* ============================================================
   Fields: password (reveal, Caps Lock), textarea counter
   ============================================================ */
function togglePassword(buttonNode) {
  const root = buttonNode.closest('.kl-password');
  const input = root?.querySelector('input');
  if (!input) return;
  const visible = input.type === 'password';
  input.type = visible ? 'text' : 'password';
  buttonNode.setAttribute('aria-pressed', String(visible));
  buttonNode.setAttribute('aria-label', visible ? msg('hidePassword') : msg('showPassword'));
  buttonNode.querySelectorAll('[data-kl-password-icon]').forEach((ic) => {
    ic.hidden = (ic.getAttribute('data-kl-password-icon') === 'mostrar') === visible;
  });
}

function readCapsLock(e) {
  const input = e.target;
  const warning = input.closest('.kl-password')?.querySelector('[data-kl-caps-warning]');
  if (warning && typeof e.getModifierState === 'function') warning.hidden = !e.getModifierState('CapsLock');
}

function countTextarea(ta) {
  const counter = ta.closest('.kl-textarea')?.querySelector('.kl-textarea-counter');
  const max = Number(ta.getAttribute('maxlength'));
  if (!counter || !max) return;
  const pct = ta.value.length / max;
  counter.textContent = `${ta.value.length}/${max}`;
  counter.classList.toggle('is-danger', pct >= 1);
  counter.classList.toggle('is-warning', pct >= 0.9 && pct < 1);
}

/* ============================================================
   Delegated events
   ============================================================ */
function handleClick(e) {
  const target = e.target instanceof Element ? e.target : null;
  if (!target) return;

  // outside an open menu: closes it
  if (menus.current && !menus.current.contains(target)) menus.close();
  // outside the menu's side panel: closes it
  if (appShell.openAside && !appShell.openAside.contains(target) && !target.closest('.kl-sidebar')) appShell.closeAside();
  // outside the search: closes the panel
  doc.querySelectorAll('[data-kl-search]').forEach((r) => !r.contains(target) && search.close(r));

  const el = target.closest(
    '[data-kl-menu-button], [data-kl-sidebar-toggle], .kl-sidebar-backdrop, [data-kl-group], .kl-nav-sub-parent, ' +
      '[data-kl-aside-close], [data-kl-theme-toggle], [data-kl-density], [data-kl-open], [data-kl-close], ' +
      '[data-kl-confirm-dialog-accept], [data-kl-confirm-dialog-reject], [data-kl-toast-close], [data-kl-alert-close], ' +
      '[data-kl-password-reveal], [data-kl-skip], .kl-overlay, a[data-kl-confirm], button[data-kl-confirm], .kl-sidebar a[href], .kl-sidebar-aside a[href]',
  );
  if (!el) return;

  if (el.matches('[data-kl-menu-button]')) menus.toggle(el);
  else if (el.matches('[data-kl-sidebar-toggle]')) appShell.toggle(el.closest('.kl-layout'));
  else if (el.matches('.kl-sidebar-backdrop')) appShell.set(el.closest('.kl-layout'), false, false);
  else if (el.matches('[data-kl-group]')) appShell.clickGroup(el);
  else if (el.matches('.kl-nav-sub-parent')) {
    const g = el.closest('.kl-nav-sub-group');
    if (g) appShell.openSubgroup(g, !g.classList.contains('kl-sub-open'));
  } else if (el.matches('[data-kl-aside-close]')) appShell.closeAside();
  else if (el.matches('[data-kl-theme-toggle]')) prefs.toggleTheme();
  else if (el.matches('[data-kl-density]')) prefs.setDensity(el.getAttribute('data-kl-density'));
  else if (el.matches('[data-kl-open]')) {
    e.preventDefault();
    dialogs.open(el.getAttribute('data-kl-open'), el);
  } else if (el.matches('[data-kl-close]')) dialogs.close(el.closest('.kl-overlay'));
  else if (el.matches('[data-kl-confirm-dialog-accept], [data-kl-confirm-dialog-reject]')) {
    el.closest('.kl-overlay')?.dispatchEvent(new CustomEvent('kole:resposta', { detail: el.matches('[data-kl-confirm-dialog-accept]') }));
  } else if (el.matches('[data-kl-toast-close]')) {
    const t = el.closest('.kl-toast');
    if (t) toasts.close(t);
  } else if (el.matches('[data-kl-alert-close]')) el.closest('.kl-alert')?.remove();
  else if (el.matches('[data-kl-password-reveal]')) togglePassword(el);
  else if (el.matches('[data-kl-skip]')) {
    const dest = doc.getElementById(el.getAttribute('href').slice(1));
    if (dest) {
      e.preventDefault();
      dest.focus();
    }
  } else if (el.matches('.kl-overlay')) {
    // click on the mask (outside the panel)
    if (target === el && dialogs.dismissible(el)) dialogs.close(el);
    else if (target === el) {
      el.classList.remove('kl-overlay-reject');
      void el.offsetWidth;
      el.classList.add('kl-overlay-reject');
    }
  } else if (el.matches('[data-kl-confirm]')) {
    // link or button with a confirmation (the <form> is handled on submit)
    if (confirm.released.has(el)) {
      confirm.released.delete(el);
      return;
    }
    if (el.matches('button[type="submit"], button:not([type])') && el.form) return;
    e.preventDefault();
    confirm.ask(confirm.optionsOf(el)).then((ok) => {
      if (!ok) return;
      confirm.released.add(el);
      el.click();
    });
  } else if (el.matches('.kl-sidebar a[href], .kl-sidebar-aside a[href]')) {
    // navigated through the menu: on a narrow screen the drawer closes
    const layout = el.closest('.kl-layout');
    if (layout && appShell.narrow.matches) appShell.set(layout, false, false);
    appShell.closeAside();
  }
}

function onSend(e) {
  const form = e.target;
  if (!(form instanceof HTMLFormElement)) return;
  const submitter = e.submitter;
  const source = submitter?.hasAttribute('data-kl-confirm') ? submitter : form.hasAttribute('data-kl-confirm') ? form : null;
  if (!source) return;
  if (confirm.released.has(form)) {
    confirm.released.delete(form);
    return;
  }
  e.preventDefault();
  confirm.ask(confirm.optionsOf(source)).then((ok) => {
    if (!ok) return;
    confirm.released.add(form);
    form.requestSubmit(submitter && submitter.form === form ? submitter : undefined);
  });
}

function handleKeyDown(e) {
  if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
    const input = doc.querySelector('[data-kl-search][data-kl-shortcut] .kl-cmd-palette-input');
    if (input && input.offsetParent !== null) {
      e.preventDefault();
      input.focus();
      return;
    }
  }
  if (e.target instanceof Element && e.target.matches('.kl-cmd-palette-input')) {
    search.keyDown(e, e.target);
    if (e.defaultPrevented || e.key === 'Escape') return;
  }
  if (e.key === 'Tab' && dialogs.top()) dialogs.trap(e);
  if (e.key === 'Escape') {
    tooltip.hide();
    const top = dialogs.top();
    if (top) {
      if (dialogs.dismissible(top)) dialogs.close(top);
      return;
    }
    if (menus.current) {
      const buttonNode = menus.current.querySelector('[data-kl-menu-button]');
      menus.close();
      buttonNode?.focus();
    }
    appShell.closeAside();
  }
}

function startEvents() {
  doc.addEventListener('click', handleClick);
  doc.addEventListener('submit', onSend, true);
  doc.addEventListener('keydown', handleKeyDown);
  doc.addEventListener('keydown', (e) => e.target instanceof Element && e.target.matches('[data-kl-capslock]') && readCapsLock(e));
  doc.addEventListener('keyup', (e) => e.target instanceof Element && e.target.matches('[data-kl-capslock]') && readCapsLock(e));

  doc.addEventListener('input', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    if (t.matches('.kl-cmd-palette-input')) {
      const root = search.root(t);
      if (root) {
        search.open(root);
        search.filter(root);
      }
    } else if (t.matches('textarea[data-kl-counter]')) countTextarea(t);
  });
  doc.addEventListener('change', (e) => {
    const t = e.target;
    if (t instanceof Element && t.matches('[data-kl-submit-on-change]')) t.form?.requestSubmit();
  });
  doc.addEventListener('focusin', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    if (t.matches('.kl-cmd-palette-input')) {
      const root = search.root(t);
      if (root) {
        search.open(root);
        search.filter(root);
      }
    }
    const withTooltip = t.closest('[data-kl-tooltip]');
    if (withTooltip && t.matches(':focus-visible')) tooltip.schedule(withTooltip, true);
    const toast = t.closest('.kl-toast[data-kl-scheduled]');
    if (toast) toasts.pause(toast);
  });
  doc.addEventListener('focusout', (e) => {
    if (e.target instanceof Element && e.target.closest('[data-kl-tooltip]')) tooltip.hide();
    const toast = e.target instanceof Element && e.target.closest('.kl-toast[data-kl-scheduled]');
    if (toast) toasts.resume(toast);
  });
  doc.addEventListener('mouseover', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    const withTooltip = t?.closest('[data-kl-tooltip]');
    if (withTooltip && withTooltip !== tooltip.target && !withTooltip.contains(e.relatedTarget)) tooltip.schedule(withTooltip, false);
    const toast = t?.closest('.kl-toast[data-kl-scheduled]');
    if (toast && !toast.contains(e.relatedTarget)) toasts.pause(toast);
  });
  doc.addEventListener('mouseout', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    const withTooltip = t?.closest('[data-kl-tooltip]');
    if (withTooltip && !withTooltip.contains(e.relatedTarget)) tooltip.hide();
    const toast = t?.closest('.kl-toast[data-kl-scheduled]');
    if (toast && !toast.contains(e.relatedTarget)) toasts.resume(toast);
  });
  doc.addEventListener('pointerdown', () => tooltip.hide());
  window.addEventListener('scroll', () => tooltip.hide(), true);
  doc.addEventListener(
    'scroll',
    (e) => {
      // scrolled the menu with the side panel open: closes it (it would float loose)
      if (e.target instanceof Element && e.target.matches('.kl-sidebar-nav')) appShell.closeAside();
    },
    true,
  );
}

/** Applies the initial state to the HTML already on the page (and to what arrives through `Kole.start(root)`). */
function start(root = doc) {
  startComponents(root);
  startFields(root);
  startWidgets(root);
  startBoards(root);
  startKanbans(root);
  startCharts(root);
  startChats(root);
  startCalendars(root);
  startCourses(root);
  root.querySelectorAll('.kl-toast[data-kl-duration]').forEach((t) => toasts.schedule(t));
  root.querySelectorAll('textarea[data-kl-counter]').forEach(countTextarea);
  root.querySelectorAll('.kl-overlay[data-kl-opened]').forEach((m) => {
    m.removeAttribute('data-kl-opened');
    dialogs.open(m, null);
  });
}

let started = false;
function startAll() {
  if (started) return;
  started = true;
  prefs.start();
  appShell.start();
  startEvents();
  startComponentEvents();
  startFieldEvents();
  startWidgetEvents();
  startBoardEvents();
  startKanbanEvents();
  startChartEvents();
  startChatEvents();
  startCalendarEvents();
  startCourseEvents();
  startPageLoading();
  start();
}

if (doc.readyState === 'loading') doc.addEventListener('DOMContentLoaded', startAll, { once: true });
else startAll();

const Kole = {
  start,
  chat: { add: addMessage, update: updateMessage, setGenerating },
  calendar: calendarApi,
  formatVideoTime,
  pageLoading,
  setCodeHighlighter,
  setFieldError,
  setFieldErrors,
  toast: (options) => toasts.show(options),
  confirm: (options) => confirm.ask(options),
  openDialog: (id) => dialogs.open(id),
  closeDialog: (id) => dialogs.close(typeof id === 'string' ? doc.getElementById(id) : id),
  setTheme: (theme) => prefs.setTheme(theme),
  toggleTheme: () => prefs.toggleTheme(),
  setDensity: (density) => prefs.setDensity(density),
  get theme() {
    return prefs.theme;
  },
  get density() {
    return prefs.density;
  },
};

// 0.x names (Kole.confirmar, Kole.definirTema…): same functions, until 2.0
const OLD_API = { iniciar: 'start', confirmar: 'confirm', abrirDialogo: 'openDialog', fecharDialogo: 'closeDialog', definirTema: 'setTheme', alternarTema: 'toggleTheme', definirDensidade: 'setDensity' };
for (const [old, name] of Object.entries(OLD_API)) Object.defineProperty(Kole, old, { value: Kole[name], enumerable: false });
Object.defineProperty(Kole, 'tema', { get: () => prefs.theme, enumerable: false });
Object.defineProperty(Kole, 'densidade', { get: () => prefs.density, enumerable: false });

window.Kole = Kole;
export default Kole;
