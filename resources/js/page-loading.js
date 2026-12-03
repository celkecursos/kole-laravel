/* ============================================================
   Page loading. In Blade every link and form loads a whole new page, and while
   the server answers, the screen stays still. The <x-kole::loading blocking>
   look (spinning ring in the middle of the page, over the backdrop) shows the
   next page is on its way.

   - Shows only if the next page takes more than DELAY ms (fast pages don't blink).
   - Same-origin links (left click, no modifier key, no target/download, not just
     a #hash on the same page) and form submits — only when no other script
     cancelled the event (preventDefault), e.g. <x-kole::confirm>.
   - `data-kl-no-loading` on the link, the form, the submit button or any
     ancestor (even <html>) turns it off. Use it on links/forms that download a
     file: the page doesn't change and the loading would stay until MAX_MS.
   - `data-kl-loading-logo="/img/logo.svg"` on <html> shows the logo in place of
     the ring (as <x-kole::loading logo>).
   - Hides on back/forward from the cache (pageshow), Esc and after MAX_MS.
   - Kole.pageLoading.start() / .done() for navigations made by the app's own JS.
   ============================================================ */
import { msg } from './messages.js';

const DELAY = 200;
const MAX_MS = 30000;

let overlay = null;
let showTimer = 0;
let maxTimer = 0;
let pending = false;

/** Same markup as <x-kole::loading blocking>. */
function element() {
  if (overlay?.isConnected) return overlay;
  const span = (cls) => {
    const s = document.createElement('span');
    s.className = cls;
    return s;
  };

  overlay = document.createElement('div');
  overlay.className = 'kl-loading kl-loading--overlay kl-page-loading';
  overlay.setAttribute('role', 'status');
  overlay.setAttribute('aria-busy', 'true');
  overlay.hidden = true;

  const panel = document.createElement('div');
  panel.className = 'kl-loading-panel';
  panel.tabIndex = -1;

  const stack = span('kl-loading-stack');
  const logo = document.documentElement.dataset.klLoadingLogo;
  if (logo) {
    const img = document.createElement('img');
    img.className = 'kl-loading-logo';
    img.src = logo;
    img.alt = '';
    img.setAttribute('aria-hidden', 'true');
    stack.append(img);
  } else {
    const ring = span('kl-loading-ring');
    ring.setAttribute('aria-hidden', 'true');
    stack.append(ring);
  }
  const dash = span('kl-loading-dash');
  dash.setAttribute('aria-hidden', 'true');

  const text = span('kl-loading-text');
  const label = document.createElement('span');
  label.textContent = msg('common.loading');
  const points = span('kl-loading-points');
  points.setAttribute('aria-hidden', 'true');
  points.append(document.createElement('span'), document.createElement('span'), document.createElement('span'));
  text.append(label, points);

  stack.append(dash, text);
  panel.append(stack);
  overlay.append(panel);
  document.body.append(overlay);
  return overlay;
}

function start() {
  clearTimeout(showTimer);
  clearTimeout(maxTimer);
  pending = true;
  showTimer = setTimeout(() => {
    element().hidden = false;
  }, DELAY);
  maxTimer = setTimeout(done, MAX_MS);
}

function done() {
  clearTimeout(showTimer);
  clearTimeout(maxTimer);
  pending = false;
  if (overlay) overlay.hidden = true;
}

const disabled = (el) => !!el.closest('[data-kl-no-loading]');

function opensNewPage(link, event) {
  if (event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) return false;
  if (link.hasAttribute('download') || disabled(link)) return false;
  const target = link.getAttribute('target');
  if (target && target !== '_self') return false;

  let url;
  try {
    url = new URL(link.href, location.href);
  } catch {
    return false;
  }
  if (!/^https?:$/.test(url.protocol) || url.origin !== location.origin) return false;
  // only the #hash changes: the browser scrolls, no new page
  if (url.pathname === location.pathname && url.search === location.search && (url.hash || link.getAttribute('href') === '#')) return false;

  return true;
}

function onClick(event) {
  if (event.defaultPrevented) return;
  const link = event.target instanceof Element ? event.target.closest('a[href]') : null;
  if (link && opensNewPage(link, event)) start();
}

function onSubmit(event) {
  if (event.defaultPrevented) return;
  const form = event.target;
  if (!(form instanceof HTMLFormElement) || disabled(form)) return;
  const submitter = event.submitter;
  if (submitter && disabled(submitter)) return;
  const method = (submitter?.getAttribute('formmethod') || form.getAttribute('method') || '').toLowerCase();
  if (method === 'dialog') return;
  const target = submitter?.getAttribute('formtarget') || form.getAttribute('target');
  if (target && target !== '_self') return;
  start();
}

export function startPageLoading() {
  // on window, in the bubbling phase: runs after the page's own handlers, so a
  // preventDefault (confirmation, JS-driven link) is already known
  window.addEventListener('click', onClick);
  window.addEventListener('submit', onSubmit);
  // back/forward from the cache: the page comes back as it was, loading included
  window.addEventListener('pageshow', done);
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && pending) done();
  });
}

/** Navigation made by kole's own JS (clickable row/card, calendar event): same loading as a link. */
export function navigate(href) {
  if (!document.documentElement.hasAttribute('data-kl-no-loading')) start();
  location.href = href;
}

export const pageLoading = { start, done };
