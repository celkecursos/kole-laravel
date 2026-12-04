/* ============================================================
   celke/kole-laravel — behavior of the components beyond the app shell
   (imported by kole.js; same rules: delegated events, no eval, no inline
   style attribute, text through textContent).

   - [data-kl-vars]            sizes from data, applied through CSSOM
   - [data-kl-copy]            CodeBlock's copy button
   - [data-kl-article-code]    ArticleContent: each pre > code of the text gets the CodeBlock layout
   - .kl-code-block code       syntax highlighting by the app's highlighter (setCodeHighlighter)
   - [data-kl-amounts]         area whose amounts (Money) hide/show
   - [data-kl-amounts-toggle]  the eye button of that area
   - .kl-rating[data-kl-rating] editable star rating (hidden radios)
   - [data-kl-toggle="id"]     opens/closes a <x-kole::collapsible id="…">
   - [data-kl-currency-field]  CurrencyField: types from the right, fills the hidden number
   ============================================================ */

import { msg } from './messages.js';

const doc = document;

/** Same rule as Celke\Kole\Css: custom properties, a few layout ones, plain values. */
const PROPERTIES = ['width', 'height', 'min-width', 'max-width', 'min-height', 'max-height', 'aspect-ratio', 'left'];
const SAFE_VALUE = /^[a-zA-Z0-9#%.,()\s/+*-]+$/;
const UNSAFE_FUNCTION = /(url|expression|image|image-set|element|attr)\s*\(/i;

function applyVars(el) {
  for (const pair of (el.getAttribute('data-kl-vars') || '').split(';')) {
    const i = pair.indexOf(':');
    if (i < 1) continue;
    const name = pair.slice(0, i).trim();
    const value = pair.slice(i + 1).trim();
    if (!(/^--[a-zA-Z0-9-]+$/.test(name) || PROPERTIES.includes(name))) continue;
    if (!SAFE_VALUE.test(value) || UNSAFE_FUNCTION.test(value)) continue;
    el.style.setProperty(name, value);
  }
}

/* ---------- CodeBlock: copy ---------- */
async function copyCode(button) {
  const block = button.closest('.kl-code-block');
  // a pre without code (old HTML of an article) copies the pre itself
  const code = block?.querySelector('code') ?? block?.querySelector('pre');
  if (!code) return;
  try {
    await navigator.clipboard.writeText(code.textContent ?? '');
  } catch {
    window.Kole?.toast({ severity: 'danger', title: msg('copyFailed'), detail: msg('clipboardBlocked') });
    return;
  }
  const idle = button.querySelector('[data-kl-copy-idle]');
  const done = button.querySelector('[data-kl-copy-done]');
  const live = block.querySelector('[data-kl-copy-live]');
  idle?.setAttribute('hidden', '');
  done?.removeAttribute('hidden');
  button.setAttribute('aria-label', msg('codeCopied'));
  if (live) live.textContent = msg('codeCopied');
  clearTimeout(button._klTimer);
  button._klTimer = setTimeout(() => {
    done?.setAttribute('hidden', '');
    idle?.removeAttribute('hidden');
    button.setAttribute('aria-label', msg('copyCode'));
    if (live) live.textContent = '';
  }, 2000);
}

/* ---------- CodeBlock: syntax highlighting ----------
   kole doesn't highlight (no dependency): it calls the function the app registers with
   Kole.setCodeHighlighter(fn), which receives the <code>; without one, window.Prism.highlightElement
   if Prism is on the page. The colors of the .token.* classes come from the --code-* tokens. */
let codeHighlighter = null;

function highlighterNow() {
  if (codeHighlighter) return codeHighlighter;
  const prism = window.Prism;
  return typeof prism?.highlightElement === 'function' ? (code) => prism.highlightElement(code) : null;
}

function highlightCode(code) {
  if (code.hasAttribute('data-kl-code-highlighted')) return;
  const highlight = highlighterNow();
  if (!highlight) return;
  try {
    highlight(code);
    code.setAttribute('data-kl-code-highlighted', '');
  } catch {
    // a highlighter error leaves the code without colors; the page goes on
  }
}

function highlightAll(root = doc) {
  const selector = '.kl-code-block pre > code';
  const codes = [...(root instanceof Element && root.matches(selector) ? [root] : []), ...root.querySelectorAll(selector)];
  codes.forEach(highlightCode);
}

/**
 * Registers the app's highlighter (it gets each <code> of a CodeBlock) and highlights the blocks
 * already on the page that have no colors yet; the next ones get it when they're started.
 * Kole.setCodeHighlighter((code) => Prism.highlightElement(code))  ·  null removes it.
 */
export function setCodeHighlighter(fn) {
  codeHighlighter = typeof fn === 'function' ? fn : null;
  highlightAll();
}

/* ---------- ArticleContent: the code of the text in the CodeBlock layout ---------- */
const HIDDEN_LANGUAGES = ['none', 'plain', 'plaintext', 'text', 'txt'];
const LANGUAGE_NAMES = { markup: 'html' };

/** "language-php" / "lang-php" of the code or of the pre; '' without one. */
function languageOf(...elements) {
  for (const el of elements) {
    const match = el?.className.match(/(?:^|\s)lang(?:uage)?-([\w+#.-]+)/);
    if (match) return match[1].toLowerCase();
  }
  return '';
}

function mountArticleCode(article) {
  const bar = article.querySelector(':scope > template[data-kl-code-bar]');
  article.querySelectorAll('pre').forEach((pre) => {
    // only the pre of this article's text, once, and not one already inside a CodeBlock
    if (pre.hasAttribute('data-kl-code-ready') || pre.closest('.kl-code-block') || pre.closest('[data-kl-article-code]') !== article) return;
    pre.setAttribute('data-kl-code-ready', '');
    const code = pre.querySelector(':scope > code');
    const language = languageOf(code, pre);
    const block = doc.createElement('div');
    block.className = 'kl-code-block';
    if (language) block.setAttribute('data-language', language);
    pre.before(block);
    if (bar) block.append(bar.content.cloneNode(true));
    const name = block.querySelector('.kl-code-block-lang');
    if (name) name.textContent = HIDDEN_LANGUAGES.includes(language) ? '' : LANGUAGE_NAMES[language] ?? language;
    pre.classList.add('kl-code-block-pre');
    if (!pre.hasAttribute('tabindex')) pre.setAttribute('tabindex', '0');
    const live = block.querySelector('[data-kl-copy-live]');
    if (live) block.insertBefore(pre, live);
    else block.append(pre);
  });
}

/* ---------- Money: hide amounts ---------- */
const amounts = {
  read(area) {
    const key = area.getAttribute('data-kl-amounts');
    if (!key) return null;
    try {
      const saved = localStorage.getItem(key);
      return saved === null ? null : saved === '1';
    } catch {
      return null;
    }
  },
  set(area, hidden, remember = true) {
    area.toggleAttribute('data-kl-amounts-hidden', hidden);
    area.querySelectorAll('.kl-money:not([data-kl-money-fixed])').forEach((m) => {
      // a Money inside a nested area belongs to that one
      if (m.closest('[data-kl-amounts]') === area) m.classList.toggle('is-hidden', hidden);
    });
    area.querySelectorAll('[data-kl-amounts-toggle]').forEach((b) => {
      if (b.closest('[data-kl-amounts]') !== area) return;
      b.setAttribute('aria-pressed', hidden ? 'true' : 'false');
      b.classList.toggle('is-pressed', hidden);
      const text = hidden ? msg('showAmounts') : msg('hideAmounts');
      if (b.hasAttribute('data-kl-tooltip')) b.setAttribute('data-kl-tooltip', text);
      if (b.classList.contains('kl-btn--icon')) b.setAttribute('aria-label', text);
    });
    const key = area.getAttribute('data-kl-amounts');
    if (key && remember) {
      try {
        localStorage.setItem(key, hidden ? '1' : '0');
      } catch {
        /* private browsing: only for this page */
      }
    }
  },
  start(area) {
    const saved = amounts.read(area);
    amounts.set(area, saved ?? area.hasAttribute('data-kl-amounts-hidden'), false);
  },
};

/* ---------- Rating ---------- */
const rating = {
  checked(root) {
    return Number(root.querySelector('input[type="radio"]:checked')?.value ?? 0);
  },
  paint(root, value) {
    root.querySelectorAll('.kl-rating-star').forEach((star, i) => {
      star.style.setProperty('--aval-pct', `${Math.max(0, Math.min(1, value - i)) * 100}%`);
    });
    const messageNode = root.querySelector('[data-kl-rating-msg]');
    if (messageNode) {
      const messages = JSON.parse(root.getAttribute('data-kl-rating-messages') || '[]');
      const text = value > 0 ? messages[Math.ceil(value) - 1] ?? '' : '';
      messageNode.textContent = text;
      messageNode.hidden = !text;
    }
    const clear = root.querySelector('[data-kl-rating-clear]');
    if (clear) clear.hidden = rating.checked(root) <= 0;
  },
  atPointer(root, star, e) {
    const i = [...root.querySelectorAll('.kl-rating-star')].indexOf(star);
    if (root.getAttribute('data-kl-rating') !== '0.5') return i + 1;
    const r = star.getBoundingClientRect();
    return e.clientX - r.left < r.width / 2 ? i + 0.5 : i + 1;
  },
  select(root, value) {
    const input = [...root.querySelectorAll('input[type="radio"]')].find((r) => Number(r.value) === value);
    if (!input || input.disabled || root.hasAttribute('aria-busy')) return;
    input.checked = true;
    input.dispatchEvent(new Event('change', { bubbles: true }));
  },
  // kl-rating: the app may call detail.wait(promise) (saving on the server) — busy until it settles
  changed(root) {
    let waiting = null;
    const value = rating.checked(root);
    root.dispatchEvent(new CustomEvent('kl-rating', { bubbles: true, detail: { value, wait: (p) => { waiting = p; } } }));
    // action: the component saves it on the server itself
    const url = root.dataset.klRatingAction;
    if (url && !waiting) {
      const token = doc.querySelector('meta[name="csrf-token"]')?.content;
      waiting = fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...(token ? { 'X-CSRF-TOKEN': token } : {}) }, body: JSON.stringify({ value }) })
        .then((r) => (r.ok ? r.json().catch(() => ({})) : {}))
        .then((data) => {
          const m = data?.message;
          if (m) window.Kole?.toast(typeof m === 'string' ? { severity: 'success', title: m } : { severity: 'success', ...m });
        })
        .catch(() => {});
    }
    if (!waiting) return;
    rating.busy(root, true);
    Promise.resolve(waiting).finally(() => rating.busy(root, false));
  },
  busy(root, on) {
    root.classList.toggle('is-busy', on);
    root.toggleAttribute('aria-busy', on);
    root.querySelector('.kl-rating-stars')?.toggleAttribute('aria-busy', on);
    root.querySelectorAll('input[type="radio"]').forEach((r) => { r.disabled = on; });
    const msg = root.querySelector('[data-kl-rating-msg]');
    if (on && msg) {
      msg.textContent = root.dataset.klRatingBusy;
      msg.hidden = false;
      msg.setAttribute('role', 'status');
      const clear = root.querySelector('[data-kl-rating-clear]');
      if (clear) clear.hidden = true;
    } else {
      msg?.removeAttribute('role');
      rating.paint(root, rating.checked(root));
    }
  },
  hover(root, value) {
    if (root.dataset.klHover === String(value)) return;
    root.dataset.klHover = String(value);
    root.dispatchEvent(new CustomEvent('kl-rating-hover', { bubbles: true, detail: value }));
  },
};

/* ---------- CurrencyField: typed from the right (cents first) ---------- */
// the page's language changes the separators (1.234,50 · 1,234.50), as on the server (Format::currency)
let moneyFormat = null;
const MONEY = () => (moneyFormat ??= new Intl.NumberFormat(document.documentElement.lang === 'en' ? 'en' : 'pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }));

function typeCurrency(input) {
  const digits = input.value.replace(/\D/g, '').replace(/^0+(?=\d)/, '').slice(0, 15);
  const hidden = input.parentElement?.querySelector('[data-kl-currency-value]');
  if (!digits) {
    input.value = '';
    if (hidden) hidden.value = '';
    return;
  }
  const cents = Number(digits);
  input.value = MONEY().format(cents / 100);
  // the caret stays at the end: the next digit goes into the cents
  input.setSelectionRange(input.value.length, input.value.length);
  if (hidden) hidden.value = (cents / 100).toFixed(2);
}

/* ---------- Collapsible ---------- */
// data-kl-toggle="a" or several ids: "a b" (each one switches)
function toggleCollapsible(trigger) {
  for (const id of trigger.getAttribute('data-kl-toggle').split(/\s+/).filter(Boolean)) {
    const target = doc.getElementById(id);
    if (!target) continue;
    const open = !target.classList.contains('is-open');
    target.classList.toggle('is-open', open);
    target.inert = !open;
    doc.querySelectorAll(`[data-kl-toggle="${CSS.escape(target.id)}"]`).forEach((t) => t.setAttribute('aria-expanded', open ? 'true' : 'false'));
  }
}

/* ---------- Language picker: the same choice for kole-react pages (kl-preferences.language) ---------- */
function rememberLanguage(language) {
  try {
    const prefs = JSON.parse(localStorage.getItem('kl-preferences') || '{}');
    localStorage.setItem('kl-preferences', JSON.stringify({ ...prefs, language }));
  } catch {
    /* private browsing: the session (server) still keeps it */
  }
}

/* ---------- Photo gallery (<x-kole::photo zoomable>): buttons or ← → ---------- */
const gallery = {
  show(dialog, index) {
    const items = [...dialog.querySelectorAll('[data-kl-gallery-item]')];
    if (!items.length) return;
    const i = Math.max(0, Math.min(index, items.length - 1));
    items.forEach((img, n) => (img.hidden = n !== i));
    dialog.dataset.klGalleryIndex = String(i);
    const title = dialog.querySelector('.kl-dialog-title');
    if (title) title.textContent = items[i].getAttribute('data-kl-gallery-name') || '';
    const sub = dialog.querySelector('.kl-dialog-sub');
    if (sub) sub.textContent = items[i].getAttribute('data-kl-gallery-size') || '';
    const pos = dialog.querySelector('[data-kl-gallery-pos]');
    if (pos) {
      pos.textContent = (dialog.getAttribute('data-kl-gallery-counter') || '{n} / {total}')
        .replace('{n}', String(i + 1))
        .replace('{total}', String(items.length));
    }
    const [prev, next] = dialog.querySelectorAll('[data-kl-gallery-step]');
    if (prev) prev.disabled = i === 0;
    if (next) next.disabled = i === items.length - 1;
  },
  step(dialog, delta) {
    gallery.show(dialog, Number(dialog.dataset.klGalleryIndex || 0) + delta);
  },
  open() {
    return doc.querySelector('.kl-overlay:not([hidden]) [data-kl-gallery]');
  },
};

/** Applies the initial state to `root` (the page, or HTML that arrived later through Kole.start). */
export function startComponents(root = doc) {
  const all = (selector) => [...(root instanceof Element && root.matches(selector) ? [root] : []), ...root.querySelectorAll(selector)];
  all('[data-kl-vars]').forEach(applyVars);
  all('[data-kl-article-code]').forEach(mountArticleCode);
  highlightAll(root);
  all('[data-kl-amounts]').forEach(amounts.start);
  all('.kl-rating[data-kl-rating]').forEach((r) => rating.paint(r, rating.checked(r)));
  all('[data-kl-gallery-show]').forEach((b) => {
    const dialog = doc.getElementById(b.getAttribute('data-kl-open'))?.querySelector('[data-kl-gallery]');
    if (dialog) gallery.show(dialog, Number(b.getAttribute('data-kl-gallery-show')));
  });
}

export function startComponentEvents() {
  // ← → page through the open gallery (not while typing or on a media control)
  doc.addEventListener('keydown', (e) => {
    if (e.key !== 'ArrowLeft' && e.key !== 'ArrowRight') return;
    if (e.target instanceof Element && e.target.closest('video, audio, input, textarea, select, [contenteditable=""], [contenteditable="true"]')) return;
    const dialog = gallery.open();
    if (dialog) gallery.step(dialog, e.key === 'ArrowLeft' ? -1 : 1);
  });
  doc.addEventListener('click', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const lang = t.closest('a[data-kl-language]');
    if (lang) rememberLanguage(lang.getAttribute('data-kl-language'));
    const shows = t.closest('[data-kl-gallery-show]');
    if (shows) {
      const dialog = doc.getElementById(shows.getAttribute('data-kl-open'))?.querySelector('[data-kl-gallery]');
      if (dialog) gallery.show(dialog, Number(shows.getAttribute('data-kl-gallery-show')));
    }
    const stepper = t.closest('[data-kl-gallery-step]');
    if (stepper && !stepper.disabled) {
      const dialog = stepper.closest('.kl-overlay')?.querySelector('[data-kl-gallery]');
      if (dialog) gallery.step(dialog, Number(stepper.getAttribute('data-kl-gallery-step')));
    }
    const el = t.closest('[data-kl-copy], [data-kl-amounts-toggle], [data-kl-toggle], [data-kl-rating-clear], .kl-rating[data-kl-rating] .kl-rating-star');
    if (!el) return;
    if (el.matches('[data-kl-copy]')) copyCode(el);
    else if (el.matches('[data-kl-amounts-toggle]')) {
      const area = el.closest('[data-kl-amounts]');
      if (area) amounts.set(area, !area.hasAttribute('data-kl-amounts-hidden'));
    } else if (el.matches('[data-kl-toggle]')) toggleCollapsible(el);
    else if (el.matches('[data-kl-rating-clear]')) rating.select(el.closest('.kl-rating'), 0);
    else {
      const root = el.closest('.kl-rating');
      rating.select(root, rating.atPointer(root, el, e));
    }
  });
  doc.addEventListener('input', (e) => {
    if (e.target instanceof HTMLInputElement && e.target.matches('[data-kl-currency-field]')) typeCurrency(e.target);
  });
  doc.addEventListener('change', (e) => {
    const root = e.target instanceof Element && e.target.closest('.kl-rating[data-kl-rating]');
    if (!root) return;
    rating.paint(root, rating.checked(root));
    rating.changed(root);
  });
  doc.addEventListener('mousemove', (e) => {
    const star = e.target instanceof Element && e.target.closest('.kl-rating[data-kl-rating] .kl-rating-star');
    if (!star) return;
    const root = star.closest('.kl-rating');
    if (root.hasAttribute('aria-busy')) return;
    const value = rating.atPointer(root, star, e);
    rating.paint(root, value);
    rating.hover(root, value);
  });
  doc.addEventListener('mouseout', (e) => {
    const stars = e.target instanceof Element && e.target.closest('.kl-rating[data-kl-rating] .kl-rating-stars');
    if (stars && !stars.contains(e.relatedTarget)) {
      const root = stars.closest('.kl-rating');
      if (root.hasAttribute('aria-busy')) return;
      rating.paint(root, rating.checked(root));
      rating.hover(root, null);
    }
  });
}
