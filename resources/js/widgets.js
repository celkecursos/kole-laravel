/* ============================================================
   celke/kole-laravel — accordion, dropdown menu, popover and tabs (imported by
   kole.js; delegated events, no eval, no inline style attribute).

   - [data-kl-accordion]   items open/close (one at a time unless data-multiple)
   - [data-kl-dropdown]    menu/panel positioned beside the trigger, arrows between items
   - [data-kl-popover]     popover on click / focus / hover
   - [data-kl-tabs]        switches the panel; arrows between tabs
   - .kl-card              collapse / full screen / close buttons, clickable card
   ============================================================ */
import { navigate } from './page-loading.js';

const doc = document;
const MARGIN = 8;
const emit = (el, name, detail, cancelable = false) => el.dispatchEvent(new CustomEvent(name, { bubbles: true, cancelable, detail }));

/* ---------- Accordion ---------- */
function setItem(item, open) {
  item.classList.toggle('is-open', open);
  const button = item.querySelector(':scope > .kl-accordion-head > .kl-accordion-button');
  button?.setAttribute('aria-expanded', open ? 'true' : 'false');
  const collapse = item.querySelector(':scope > .kl-collapsible');
  if (collapse) {
    collapse.classList.toggle('is-open', open);
    collapse.inert = !open;
  }
}
function toggleItem(button) {
  const item = button.closest('.kl-accordion-item');
  const root = button.closest('[data-kl-accordion]');
  if (!item || !root || button.disabled) return;
  const open = !item.classList.contains('is-open');
  if (open && !root.hasAttribute('data-multiple')) {
    root.querySelectorAll(':scope > .kl-accordion-item.is-open').forEach((other) => other !== item && setItem(other, false));
  }
  setItem(item, open);
  root.dispatchEvent(new CustomEvent('kl-accordion', { bubbles: true, detail: [...root.querySelectorAll(':scope > .kl-accordion-item.is-open')].map((i) => i.dataset.value) }));
}

/* ---------- Dropdown menu ---------- */
const ITEM = '[role="menuitem"]:not([aria-disabled="true"])';
const FOCUSABLE = 'a[href], button:not(:disabled), input:not(:disabled), select:not(:disabled), textarea:not(:disabled), [tabindex]:not([tabindex="-1"])';
let openDropdown = null;

function placeDropdown(root) {
  const trigger = root.querySelector('[data-kl-dropdown-trigger]');
  const panel = root.querySelector('[data-kl-dropdown-panel]');
  const anchor = root.dataset.reference === 'parent' ? root : trigger;
  if (!anchor || !panel) return;
  const r = anchor.getBoundingClientRect();
  const w = panel.offsetWidth;
  const h = panel.offsetHeight;
  const vw = window.innerWidth;
  const vh = window.innerHeight;
  const [ao, pushAway] = (root.dataset.offset || '0,0').split(',').map(Number);
  const gap = 4 + (pushAway || 0);
  let dir = root.dataset.direction || 'bottom';
  const large = root.dataset.largeAlign && window.matchMedia('(min-width: 64rem)').matches;
  const align = (large ? root.dataset.largeAlign : root.dataset.align) || 'start';
  if (dir === 'bottom' && r.bottom + gap + h > vh && r.top - gap - h >= 0) dir = 'top';
  else if (dir === 'top' && r.top - gap - h < 0 && r.bottom + gap + h <= vh) dir = 'bottom';
  else if (dir === 'right' && r.right + gap + w > vw && r.left - gap - w >= 0) dir = 'left';
  else if (dir === 'left' && r.left - gap - w < 0 && r.right + gap + w <= vw) dir = 'right';
  let top;
  let left;
  if (dir === 'bottom' || dir === 'top') {
    top = dir === 'bottom' ? r.bottom + gap : r.top - gap - h;
    left = align === 'start' ? r.left : align === 'end' ? r.right - w : r.left + r.width / 2 - w / 2;
    left += ao || 0;
  } else {
    left = dir === 'right' ? r.right + gap : r.left - gap - w;
    top = align === 'end' ? r.bottom - h : align === 'center' ? r.top + r.height / 2 - h / 2 : r.top;
    top += ao || 0;
  }
  panel.style.left = `${Math.max(MARGIN, Math.min(left, vw - w - MARGIN))}px`;
  panel.style.top = `${Math.max(MARGIN, Math.min(top, vh - h - MARGIN))}px`;
  ['bottom', 'top', 'right', 'left'].forEach((d) => panel.classList.toggle(`kl-dropdown-panel--${d}`, d === dir));
}

function openMenu(root, focus = 'first') {
  if (openDropdown && openDropdown !== root) closeMenu(openDropdown, false);
  const panel = root.querySelector('[data-kl-dropdown-panel]');
  const trigger = root.querySelector('[data-kl-dropdown-trigger]');
  if (!panel || !trigger || trigger.disabled) return;
  panel.hidden = false;
  trigger.setAttribute('aria-expanded', 'true');
  trigger.classList.add('is-open');
  openDropdown = root;
  placeDropdown(root);
  const isMenu = panel.getAttribute('role') === 'menu';
  const list = panel.querySelectorAll(isMenu ? ITEM : FOCUSABLE);
  (focus === 'last' ? list[list.length - 1] : list[0] ?? panel).focus({ preventScroll: true });
}

function closeMenu(root, restoreFocus = true) {
  const panel = root.querySelector('[data-kl-dropdown-panel]');
  const trigger = root.querySelector('[data-kl-dropdown-trigger]');
  if (panel) panel.hidden = true;
  trigger?.setAttribute('aria-expanded', 'false');
  trigger?.classList.remove('is-open');
  if (openDropdown === root) openDropdown = null;
  if (restoreFocus) trigger?.focus();
}

function menuKey(root, e) {
  const panel = root.querySelector('[data-kl-dropdown-panel]');
  if (e.key === 'Escape') {
    e.stopPropagation();
    closeMenu(root);
    return;
  }
  const isMenu = panel.getAttribute('role') === 'menu';
  if (e.key === 'Tab') {
    const focusables = [...panel.querySelectorAll(isMenu ? ITEM : FOCUSABLE)];
    const current = doc.activeElement;
    if (isMenu || !focusables.length || (e.shiftKey ? current === focusables[0] : current === focusables[focusables.length - 1])) {
      if (e.shiftKey) e.preventDefault();
      closeMenu(root);
    }
    return;
  }
  if (!isMenu) return;
  const list = [...panel.querySelectorAll(ITEM)];
  if (!list.length) return;
  const i = list.indexOf(doc.activeElement);
  let next = null;
  if (e.key === 'ArrowDown') next = (i + 1) % list.length;
  else if (e.key === 'ArrowUp') next = (i - 1 + list.length) % list.length;
  else if (e.key === 'Home') next = 0;
  else if (e.key === 'End') next = list.length - 1;
  if (next === null) return;
  e.preventDefault();
  list[next].focus();
}

/* ---------- Popover ---------- */
const OPPOSITE = { top: 'bottom', bottom: 'top', right: 'left', left: 'right' };
const DISTANCE = 10;
const popTimers = new WeakMap();
const openPopovers = new Set();

function popoverOf(target) {
  return target.querySelector(':scope > [data-kl-popover-panel]');
}
function placePopover(target) {
  const pop = popoverOf(target);
  const el = target.firstElementChild && target.firstElementChild !== pop ? target.firstElementChild : target;
  const r = el.getBoundingClientRect();
  const w = pop.offsetWidth;
  const h = pop.offsetHeight;
  const fits = (side) =>
    side === 'top' ? r.top - DISTANCE - h >= MARGIN : side === 'bottom' ? r.bottom + DISTANCE + h <= window.innerHeight - MARGIN
      : side === 'left' ? r.left - DISTANCE - w >= MARGIN : r.right + DISTANCE + w <= window.innerWidth - MARGIN;
  const preferred = target.dataset.position || 'top';
  const side = fits(preferred) || !fits(OPPOSITE[preferred]) ? preferred : OPPOSITE[preferred];
  const cx = r.left + r.width / 2;
  const cy = r.top + r.height / 2;
  let top;
  let left;
  let arrow;
  if (side === 'top' || side === 'bottom') {
    top = side === 'top' ? r.top - DISTANCE - h : r.bottom + DISTANCE;
    left = Math.max(MARGIN, Math.min(cx - w / 2, window.innerWidth - w - MARGIN));
    arrow = cx - left;
  } else {
    left = side === 'left' ? r.left - DISTANCE - w : r.right + DISTANCE;
    top = Math.max(MARGIN, Math.min(cy - h / 2, window.innerHeight - h - MARGIN));
    arrow = cy - top;
  }
  pop.style.top = `${top}px`;
  pop.style.left = `${left}px`;
  pop.style.setProperty('--balao-seta', `${arrow}px`);
  ['top', 'bottom', 'left', 'right'].forEach((s) => pop.classList.toggle(`kl-popover--${s}`, s === side));
}
function openPopover(target) {
  const pop = popoverOf(target);
  if (!pop) return;
  clearTimeout(popTimers.get(target));
  if (!pop.hidden) return;
  pop.hidden = false;
  openPopovers.add(target);
  const child = target.firstElementChild;
  if (target.dataset.trigger !== 'hover') child?.setAttribute('aria-expanded', 'true');
  child?.setAttribute('aria-describedby', pop.id);
  placePopover(target);
}
function closePopover(target) {
  const pop = popoverOf(target);
  if (!pop || pop.hidden) return;
  pop.hidden = true;
  openPopovers.delete(target);
  const child = target.firstElementChild;
  if (target.dataset.trigger !== 'hover') child?.setAttribute('aria-expanded', 'false');
  child?.removeAttribute('aria-describedby');
}
function closePopoverLater(target) {
  clearTimeout(popTimers.get(target));
  popTimers.set(target, setTimeout(() => closePopover(target), 120));
}

/* ---------- Tabs ---------- */
function selectTab(root, value) {
  const id = root.id;
  root.querySelectorAll(':scope .kl-tabs-bar [role="tab"]').forEach((tab) => {
    if (tab.closest('[data-kl-tabs]') !== root) return;
    const on = tab.dataset.klTabValue === value;
    tab.classList.toggle('is-on', on);
    tab.setAttribute('aria-selected', on ? 'true' : 'false');
    tab.tabIndex = on ? 0 : -1;
  });
  // a group's tab shows "Group: chosen"
  root.querySelectorAll('[data-kl-tab-group]').forEach((g) => {
    const menu = g.closest('[data-kl-dropdown]');
    const chosen = menu?.querySelector(`[data-kl-tab-value="${CSS.escape(value)}"]`);
    menu?.querySelectorAll('[data-kl-tab-value]').forEach((i) => {
      i.classList.toggle('is-active', i === chosen);
      if (i === chosen) i.setAttribute('aria-current', 'true');
      else i.removeAttribute('aria-current');
    });
    g.classList.toggle('is-on', !!chosen);
    const label = g.querySelector('.kl-tabs-label');
    if (label) label.textContent = chosen ? `${label.dataset.group}: ${chosen.querySelector('.kl-dropdown-label')?.textContent ?? ''}` : label.dataset.group;
  });
  root.querySelectorAll(`[data-kl-tab-panel]`).forEach((p) => {
    if (p.closest('[data-kl-tabs]') !== root) return;
    p.hidden = p.dataset.klTabPanel !== value;
  });
  root.dispatchEvent(new CustomEvent('kl-tab', { bubbles: true, detail: value }));
  if (id) root.dataset.active = value;
}

/* ---------- Carousel ---------- */
const carousels = new WeakMap();
const reducedMotion = () => window.matchMedia?.('(prefers-reduced-motion: reduce)').matches;
function carouselOf(root) {
  if (!carousels.has(root)) carousels.set(root, { current: 0, timer: 0, userPaused: reducedMotion(), hoverPaused: false, dragX: null });
  return carousels.get(root);
}
function showSlide(root, i) {
  const st = carouselOf(root);
  const slides = [...root.querySelectorAll('.kl-carousel-slide')];
  const n = slides.length;
  if (!n) return;
  st.current = ((i % n) + n) % n;
  const track = root.querySelector('.kl-carousel-track');
  if (root.classList.contains('kl-carousel--slide') && track) track.style.transform = `translateX(${-st.current * 100}%)`;
  slides.forEach((s, k) => {
    s.classList.toggle('is-current', k === st.current);
    s.inert = k !== st.current;
  });
  root.querySelectorAll('[data-kl-carousel-go]').forEach((b, k) => {
    b.classList.toggle('is-current', k === st.current);
    if (k === st.current) b.setAttribute('aria-current', 'true');
    else b.removeAttribute('aria-current');
  });
  schedule(root);
}
function schedule(root) {
  const st = carouselOf(root);
  clearTimeout(st.timer);
  const running = root.dataset.autoplay === 'true' && !st.userPaused && !st.hoverPaused;
  root.querySelector('.kl-carousel-viewport')?.setAttribute('aria-live', running ? 'off' : 'polite');
  if (!running) return;
  const slide = root.querySelectorAll('.kl-carousel-slide')[st.current];
  st.timer = setTimeout(() => showSlide(root, st.current + 1), Number(slide?.dataset.range || root.dataset.range || 5000));
}
function paintPause(root) {
  const st = carouselOf(root);
  const b = root.querySelector('[data-kl-carousel-pause]');
  if (!b) return;
  b.setAttribute('aria-label', st.userPaused ? root.dataset.resume : root.dataset.pause);
  b.querySelector('[data-kl-carousel-icon="pause"]').hidden = st.userPaused;
  b.querySelector('[data-kl-carousel-icon="play"]').hidden = !st.userPaused;
}

/* ---------- Sources: "show more" only when the excerpt goes past its lines ---------- */
function measureExcerpts(root) {
  root.querySelectorAll('[data-kl-excerpt]').forEach((ex) => {
    const button = ex.nextElementSibling;
    if (!button?.matches('[data-kl-excerpt-toggle]')) return;
    const open = ex.classList.contains('is-open');
    button.hidden = !open && ex.scrollHeight <= ex.clientHeight + 1;
  });
}

/* ---------- FilterBar: fields changed and not searched yet → dot + notice ---------- */
const snapshot = (form) => new URLSearchParams(new FormData(form)).toString();
function checkFilters(bar) {
  const form = bar.querySelector('form');
  if (!form) return;
  const changed = snapshot(form) !== bar.dataset.klSnapshot;
  bar.querySelector('[data-kl-filter-dot]').hidden = !changed;
  bar.querySelector('[data-kl-filter-changed]').hidden = !changed;
  const search = bar.querySelector('[data-kl-filter-search]');
  search?.setAttribute('aria-label', changed ? search.dataset.changedLabel : search.querySelector('.kl-btn-label')?.textContent ?? '');
}

/* ---------- Table of contents: the heading in view is marked while scrolling ---------- */
function trackToc(toc) {
  const links = [...toc.querySelectorAll('.kl-toc-link')];
  const targets = links.map((a) => doc.getElementById(a.getAttribute('href').slice(1))).filter(Boolean);
  if (!targets.length) return;
  const update = () => {
    const end = window.scrollY + window.innerHeight >= doc.documentElement.scrollHeight - 2;
    const passed = targets.filter((el) => el.getBoundingClientRect().top < window.innerHeight * 0.3);
    const current = (end ? targets[targets.length - 1] : passed[passed.length - 1] ?? targets[0]).id;
    links.forEach((a) => {
      const on = a.getAttribute('href') === `#${current}`;
      a.classList.toggle('is-current', on);
      if (on) a.setAttribute('aria-current', 'location');
      else a.removeAttribute('aria-current');
    });
  };
  doc.addEventListener('scroll', update, { passive: true, capture: true });
  update();
}

/** Initial state of what arrived in `root` (the page, or HTML that came later through Kole.start). */
export function startWidgets(root = doc) {
  const all = (s) => [...(root instanceof Element && root.matches(s) ? [root] : []), ...root.querySelectorAll(s)];
  all('[data-kl-carousel]').forEach((c) => {
    paintPause(c);
    schedule(c);
  });
  all('[data-kl-sources]').forEach(measureExcerpts);
  all('[data-kl-toc]').forEach(trackToc);
  new Set(all('[data-kl-table-select]').map((b) => b.closest('table'))).forEach((t) => t && paintSelection(t));
  all('tbody tr[data-kl-row]').forEach((tr) => tr.classList.add('is-clickable'));
  // after fields.js has filled the selects
  setTimeout(() => all('[data-kl-filter-bar]').forEach((bar) => {
    const form = bar.querySelector('form');
    if (form) bar.dataset.klSnapshot = snapshot(form);
  }));
}

function swapLabel(tool, on) {
  const label = on ? tool.dataset.on : tool.dataset.off;
  tool.setAttribute('aria-label', label);
  tool.title = label;
}

function setFull(card, tool, on) {
  card.classList.toggle('kl-card--full', on);
  doc.body.classList.toggle('kl-no-scroll', on);
  if (tool) {
    tool.setAttribute('aria-pressed', String(on));
    swapLabel(tool, on);
  }
}

function clickCard(card) {
  if (!emit(card, 'kl-card-click', null, true)) return;
  if (card.dataset.href) navigate(card.dataset.href);
}

/* ---------- Table selection (x-kole::table-select / table-select-all) ---------- */
function paintSelection(table) {
  const boxes = [...table.querySelectorAll('tbody [data-kl-table-select]')];
  boxes.forEach((b) => {
    const tr = b.closest('tr');
    tr.classList.add('is-clickable');
    tr.classList.toggle('is-selected', b.checked);
  });
  const all = table.querySelector('[data-kl-table-select-all]');
  if (all) {
    const n = boxes.filter((b) => b.checked).length;
    all.checked = boxes.length > 0 && n === boxes.length;
    all.indeterminate = n > 0 && n < boxes.length;
  }
  return boxes.filter((b) => b.checked).map((b) => b.value);
}
function selectionChanged(table) {
  emit(table, 'kl-selection', paintSelection(table));
}

/* ============================================================ */
export function startWidgetEvents() {
  // selectable table: checkbox, "all" and a click on the row
  doc.addEventListener('change', (e) => {
    const box = e.target.closest?.('[data-kl-table-select], [data-kl-table-select-all]');
    if (!box) return;
    const table = box.closest('table');
    if (box.hasAttribute('data-kl-table-select-all')) table.querySelectorAll('tbody [data-kl-table-select]').forEach((b) => { b.checked = box.checked; });
    else if (box.dataset.klTableSelect === 'single' && box.checked) table.querySelectorAll('tbody [data-kl-table-select]').forEach((b) => { if (b !== box) b.checked = false; });
    selectionChanged(table);
  });
  doc.addEventListener('click', (e) => {
    const reload = e.target.closest?.('[data-kl-table-reload]');
    if (reload) {
      emit(reload.closest('.kl-table-card') ?? reload, 'kl-reload');
      return;
    }
    const tr = e.target.closest?.('tbody tr.is-clickable');
    if (!tr || e.target.closest('button, a, input, label, select, textarea')) return;
    const box = tr.querySelector('[data-kl-table-select]');
    if (box) {
      box.checked = !box.checked;
      if (box.checked && box.dataset.klTableSelect === 'single') tr.closest('tbody').querySelectorAll('[data-kl-table-select]').forEach((b) => { if (b !== box) b.checked = false; });
      selectionChanged(tr.closest('table'));
    } else if (tr.hasAttribute('data-kl-row')) {
      if (tr.dataset.href) navigate(tr.dataset.href);
      else emit(tr, 'kl-row-click', tr.dataset.klRow);
    }
  });
  // card: collapse, full screen, close and the whole card as a button/link
  doc.addEventListener('click', (e) => {
    const t = e.target;
    const reload = t.closest?.('[data-kl-card-list-reload]');
    if (reload) {
      emit(reload.closest('.kl-card-list-list') ?? reload, 'kl-reload');
      return;
    }
    const tool = t.closest?.('[data-kl-card-collapse], [data-kl-card-full], [data-kl-card-close]');
    const card = (tool ?? t).closest?.('.kl-card');
    if (!card) return;
    if (tool) {
      e.stopPropagation();
      if (tool.hasAttribute('data-kl-card-close')) {
        if (emit(card, 'kl-close', null, true)) card.remove();
        return;
      }
      if (tool.hasAttribute('data-kl-card-collapse')) {
        const open = tool.getAttribute('aria-expanded') !== 'true';
        tool.setAttribute('aria-expanded', String(open));
        card.querySelector(`#${CSS.escape(tool.getAttribute('aria-controls'))}`).hidden = !open;
        const footer = card.querySelector('[data-kl-card-footer]');
        if (footer) footer.hidden = !open;
        swapLabel(tool, !open);
        return;
      }
      setFull(card, tool, tool.getAttribute('aria-pressed') !== 'true');
      return;
    }
    if (!card.hasAttribute('data-kl-card-click') || t.closest('.kl-card-actions, .kl-card-tools, .kl-card-details, a, button, input, select, textarea')) return;
    clickCard(card);
  });
  doc.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      const full = doc.querySelector('.kl-card--full');
      if (full) setFull(full, full.querySelector('[data-kl-card-full]'), false);
    }
    const card = e.target;
    if ((e.key === 'Enter' || e.key === ' ') && card.matches?.('[data-kl-card-click]')) {
      e.preventDefault();
      clickCard(card);
    }
  });
  // newsletter: the email is checked here; without action, kl-subscribe carries it
  doc.addEventListener('submit', (e) => {
    const form = e.target.closest?.('[data-kl-newsletter]');
    if (!form) return;
    const input = form.querySelector('input[type="email"]');
    const msg = form.querySelector('[data-kl-newsletter-msg]');
    const value = input.value.trim();
    const ok = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(value);
    if (!ok || !form.hasAttribute('action')) e.preventDefault();
    msg.hidden = false;
    msg.classList.toggle('is-error', !ok);
    msg.setAttribute('role', ok ? 'status' : 'alert');
    msg.textContent = ok ? form.dataset.success : form.dataset.invalid;
    if (ok) input.removeAttribute('aria-invalid');
    else {
      input.setAttribute('aria-invalid', 'true');
      input.focus();
      return;
    }
    if (!form.hasAttribute('action')) {
      form.dispatchEvent(new CustomEvent('kl-subscribe', { bubbles: true, detail: value }));
      input.value = '';
    }
  });
  doc.addEventListener('input', (e) => {
    const bar = e.target.closest?.('[data-kl-filter-bar]');
    if (bar) checkFilters(bar);
  });
  doc.addEventListener('change', (e) => {
    const bar = e.target.closest?.('[data-kl-filter-bar]');
    if (bar) checkFilters(bar);
  });

  // carousel: pause on hover/focus, arrows, drag
  doc.addEventListener('mouseover', (e) => {
    const c = e.target.closest?.('[data-kl-carousel]');
    if (c && !carouselOf(c).hoverPaused) {
      carouselOf(c).hoverPaused = true;
      schedule(c);
    }
  });
  doc.addEventListener('mouseout', (e) => {
    const c = e.target.closest?.('[data-kl-carousel]');
    if (c && !c.contains(e.relatedTarget)) {
      carouselOf(c).hoverPaused = false;
      schedule(c);
    }
  });
  doc.addEventListener('pointerdown', (e) => {
    const vp = e.target.closest?.('[data-kl-carousel][data-drag="true"] .kl-carousel-viewport');
    if (vp) carouselOf(vp.closest('[data-kl-carousel]')).dragX = e.clientX;
  });
  doc.addEventListener('pointerup', (e) => {
    const c = e.target.closest?.('[data-kl-carousel]');
    if (!c) return;
    const st = carouselOf(c);
    if (st.dragX === null) return;
    const dx = e.clientX - st.dragX;
    st.dragX = null;
    if (dx < -40) showSlide(c, st.current + 1);
    else if (dx > 40) showSlide(c, st.current - 1);
  });

  window.addEventListener('resize', () => doc.querySelectorAll('[data-kl-sources]').forEach(measureExcerpts));

  doc.addEventListener('click', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;

    const accordion = t.closest('[data-kl-accordion-toggle]');
    if (accordion) return toggleItem(accordion);

    // data-kl-toast='{"title": …, "severity": …}': a click shows the notice (no app JS needed)
    const toastBtn = t.closest('[data-kl-toast]');
    if (toastBtn) {
      try {
        window.Kole?.toast(JSON.parse(toastBtn.dataset.klToast));
      } catch {
        /* invalid JSON: nothing to show */
      }
    }

    // task list: mark / unmark as done
    const check = t.closest('[data-kl-task-check]');
    if (check) {
      const done = check.getAttribute('aria-checked') !== 'true';
      check.setAttribute('aria-checked', done ? 'true' : 'false');
      check.title = done ? check.dataset.reopen : check.dataset.complete;
      check.querySelector('[data-kl-task-icon="open"]').hidden = done;
      check.querySelector('[data-kl-task-icon="done"]').hidden = !done;
      const row = check.closest('.kl-task');
      row?.classList.toggle('is-done', done);
      const id = row?.dataset.task;
      check.dispatchEvent(new CustomEvent('kl-complete', { bubbles: true, detail: { id, done } }));
      const url = check.closest('[data-kl-tasks]')?.dataset.completeAction;
      if (url) {
        const token = doc.querySelector('meta[name="csrf-token"]')?.content;
        fetch(url, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
          body: JSON.stringify({ id, done }),
        }).catch(() => {});
      }
      return;
    }

    // toggle group: pressed buttons are solid; one or several
    const toggleBtn = t.closest('[data-kl-toggle-group] > .kl-btn, [data-kl-toggle-group] > [data-value]');
    if (toggleBtn && !toggleBtn.disabled) {
      const group = toggleBtn.closest('[data-kl-toggle-group]');
      const multiple = group.dataset.klToggleGroup === 'multiple';
      const buttons = [...group.querySelectorAll(':scope > [data-value]')];
      const press = (b, on) => {
        b.classList.toggle('is-pressed', on);
        b.setAttribute('aria-pressed', on ? 'true' : 'false');
        b.classList.remove('kl-btn--solid', `kl-btn--${group.dataset.appearance}`);
        b.classList.add(on ? 'kl-btn--solid' : `kl-btn--${group.dataset.appearance}`);
      };
      if (multiple) press(toggleBtn, toggleBtn.getAttribute('aria-pressed') !== 'true');
      else buttons.forEach((b) => press(b, b === toggleBtn));
      const values = buttons.filter((b) => b.getAttribute('aria-pressed') === 'true').map((b) => b.dataset.value);
      const box = group.querySelector('[data-kl-toggle-inputs]');
      if (box) {
        box.replaceChildren(...values.map((v) => {
          const i = doc.createElement('input');
          i.type = 'hidden';
          i.name = group.dataset.name + (multiple ? '[]' : '');
          i.value = v;
          return i;
        }));
      }
      group.dispatchEvent(new CustomEvent('kl-toggle', { bubbles: true, detail: multiple ? values : values[0] ?? null }));
      return;
    }

    // pill filter (buttons): the pressed one + kl-pill with the value
    const pill = t.closest('[data-kl-pills] button.kl-pill');
    if (pill) {
      pill.closest('[data-kl-pills]').querySelectorAll('.kl-pill').forEach((p) => p.setAttribute('aria-pressed', p === pill ? 'true' : 'false'));
      pill.dispatchEvent(new CustomEvent('kl-pill', { bubbles: true, detail: pill.dataset.value }));
      return;
    }

    const step = t.closest('[data-kl-carousel-step]');
    if (step) {
      const c = step.closest('[data-kl-carousel]');
      return showSlide(c, carouselOf(c).current + Number(step.dataset.klCarouselStep));
    }
    const go = t.closest('[data-kl-carousel-go]');
    if (go) return showSlide(go.closest('[data-kl-carousel]'), Number(go.dataset.klCarouselGo));
    const pause = t.closest('[data-kl-carousel-pause]');
    if (pause) {
      const c = pause.closest('[data-kl-carousel]');
      carouselOf(c).userPaused = !carouselOf(c).userPaused;
      paintPause(c);
      return schedule(c);
    }

    const sources = t.closest('[data-kl-sources-toggle]');
    if (sources) {
      const box = sources.closest('[data-kl-sources]');
      const open = !box.classList.contains('is-open');
      box.classList.toggle('is-open', open);
      sources.setAttribute('aria-expanded', open ? 'true' : 'false');
      const col = box.querySelector('.kl-collapsible');
      col.classList.toggle('is-open', open);
      col.inert = !open;
      return requestAnimationFrame(() => measureExcerpts(box));
    }
    const excerpt = t.closest('[data-kl-excerpt-toggle]');
    if (excerpt) {
      const ex = excerpt.previousElementSibling;
      const open = !ex.classList.contains('is-open');
      ex.classList.toggle('is-open', open);
      excerpt.setAttribute('aria-expanded', open ? 'true' : 'false');
      excerpt.textContent = open ? excerpt.dataset.less : excerpt.dataset.more;
      return;
    }

    // dropdown: trigger, items, outside click
    const trigger = t.closest('[data-kl-dropdown-trigger]');
    const root = t.closest('[data-kl-dropdown]');
    if (openDropdown && (!root || root !== openDropdown)) {
      const close = openDropdown.dataset.closeOn;
      if (close === 'always' || close === 'outside') closeMenu(openDropdown, false);
    }
    if (trigger && root) {
      root.querySelector('[data-kl-dropdown-panel]').hidden ? openMenu(root) : closeMenu(root);
      return;
    }
    const main = t.closest('[data-kl-dropdown-main]');
    if (main && root) root.dispatchEvent(new CustomEvent('kl-main', { bubbles: true }));
    const item = t.closest('[data-kl-dropdown-panel] [role="menuitem"]');
    if (item && root) {
      if (item.getAttribute('aria-disabled') === 'true') {
        e.preventDefault();
        return;
      }
      const tabValue = item.dataset.klTabValue;
      const tabs = tabValue && item.closest('[data-kl-tabs]');
      if (tabs && item.tagName !== 'A') selectTab(tabs, tabValue);
      root.dispatchEvent(new CustomEvent('kl-select', { bubbles: true, detail: item.dataset.id }));
      const close = root.dataset.closeOn;
      if (close === 'always' || close === 'inside') closeMenu(root);
      return;
    }

    // tabs
    const tab = t.closest('[data-kl-tabs] [role="tab"]');
    if (tab && tab.tagName !== 'A' && tab.getAttribute('aria-disabled') !== 'true') {
      selectTab(tab.closest('[data-kl-tabs]'), tab.dataset.klTabValue);
      return;
    }

    // popover (click / focus)
    for (const target of [...openPopovers]) {
      if (!target.contains(t) && target.dataset.trigger !== 'hover') closePopover(target);
    }
    const pop = t.closest('[data-kl-popover]');
    if (pop && pop.dataset.trigger !== 'hover' && !t.closest('[data-kl-popover-panel]')) {
      popoverOf(pop).hidden ? openPopover(pop) : closePopover(pop);
    }
  });

  doc.addEventListener('keydown', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const panelRoot = t.closest('[data-kl-dropdown-panel]')?.closest('[data-kl-dropdown]');
    if (panelRoot) return menuKey(panelRoot, e);
    const trigger = t.closest('[data-kl-dropdown-trigger]');
    if (trigger && (e.key === 'ArrowDown' || e.key === 'ArrowUp')) {
      e.preventDefault();
      return openMenu(trigger.closest('[data-kl-dropdown]'), e.key === 'ArrowUp' ? 'last' : 'first');
    }
    if (e.key === 'Escape') {
      if (openDropdown) closeMenu(openDropdown);
      openPopovers.forEach(closePopover);
    }
    const tab = t.closest('[data-kl-tabs] .kl-tabs-bar .kl-tabs-tab');
    if (tab) {
      const root = tab.closest('[data-kl-tabs]');
      const vertical = root.querySelector('.kl-tabs-bar')?.getAttribute('aria-orientation') === 'vertical';
      const list = [...root.querySelectorAll('.kl-tabs-bar .kl-tabs-tab')].filter((x) => x.closest('[data-kl-tabs]') === root);
      const i = list.indexOf(tab);
      let j = -1;
      if (e.key === (vertical ? 'ArrowDown' : 'ArrowRight')) j = (i + 1) % list.length;
      else if (e.key === (vertical ? 'ArrowUp' : 'ArrowLeft')) j = (i - 1 + list.length) % list.length;
      else if (e.key === 'Home') j = 0;
      else if (e.key === 'End') j = list.length - 1;
      if (j < 0) return;
      e.preventDefault();
      list[j].focus();
    }
  });

  // popover on hover / focus
  doc.addEventListener('mouseover', (e) => {
    const target = e.target.closest?.('[data-kl-popover][data-trigger="hover"]');
    if (target) openPopover(target);
  });
  doc.addEventListener('mouseout', (e) => {
    const target = e.target.closest?.('[data-kl-popover][data-trigger="hover"]');
    if (target && !target.contains(e.relatedTarget)) closePopoverLater(target);
  });
  doc.addEventListener('focusin', (e) => {
    const target = e.target.closest?.('[data-kl-popover]');
    if (target && (target.dataset.trigger === 'hover' || target.dataset.trigger === 'focus')) openPopover(target);
  });
  doc.addEventListener('focusout', (e) => {
    const target = e.target.closest?.('[data-kl-popover][data-trigger="hover"]');
    if (target) closePopoverLater(target);
  });

  const reposition = () => {
    if (openDropdown) placeDropdown(openDropdown);
    openPopovers.forEach(placePopover);
  };
  window.addEventListener('resize', reposition);
  doc.addEventListener('scroll', reposition, true);
}
