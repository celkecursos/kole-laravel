/* ============================================================
   celke/kole-laravel — <x-kole::drag-board> (kole-react's DragBoard): items (and columns)
   move by dragging with mouse/touch or with the keyboard on the handle. While dragging the
   board shows a preview (the item itself moves in the DOM); on drop it fires `kl-drop`
   (or `kl-column-drop`) and, with data-action, POSTs the same JSON.
   ============================================================ */

import { msg } from './messages.js';

const doc = document;
let active = null;

const boardOf = (el) => el.closest('[data-kl-board]');
const columnsOf = (board) => [...board.querySelectorAll('[data-board-column]')].filter((c) => boardOf(c) === board);
const itemsOf = (column) => [...(column.querySelector(':scope > .kl-board-items')?.children ?? [])].filter((i) => i.matches('[data-board-item]'));
const visibleItems = (column) => itemsOf(column).filter((i) => !i.hidden);
const nameOf = (el, type) => (type === 'item' ? el.dataset.name || el.textContent.trim().slice(0, 40) : el.dataset.title || msg('dragBoard.columnN', { n: columnsOf(boardOf(el)).indexOf(el) + 1 }));
const titleOf = (column) => column.dataset.title || msg('dragBoard.columnN', { n: columnsOf(boardOf(column)).indexOf(column) + 1 });

function announce(board, text) {
  const live = board.querySelector('[data-kl-board-live]');
  if (live) live.textContent = text;
}

/** The item may go to `column` (limit and collapsed rules). */
function allowed(item, column) {
  if (!column) return false;
  // data-keep: what starts in that column stays there (e.g. delivered orders don't come back)
  const origin = active?.originColumn;
  if (origin && origin !== column && origin.hasAttribute('data-keep')) return false;
  // data-accept: the column only takes items with one of these tags (data-tags on the item)
  if (column.dataset.accept && origin !== column) {
    const own = (item.dataset.tags ?? '').split(',');
    if (!column.dataset.accept.split(',').some((t) => own.includes(t))) return false;
  }
  const limit = Number(column.dataset.limit || 0);
  if (!limit) return true;
  const count = itemsOf(column).filter((i) => i !== item).length;
  return count < limit || item.closest('[data-board-column]') === column;
}

function position(item) {
  const column = item.closest('[data-board-column]');
  return { column: column.dataset.boardColumn, index: itemsOf(column).indexOf(item) };
}

function snapshot(board) {
  return columnsOf(board).map((c) => ({ id: c.dataset.boardColumn, items: itemsOf(c).map((i) => i.dataset.boardItem) }));
}

function start(type, el, keyboard) {
  const board = boardOf(el);
  active = {
    board,
    type,
    el,
    keyboard,
    parent: el.parentElement,
    next: el.nextElementSibling,
    from: type === 'item' ? position(el) : columnsOf(board).indexOf(el),
    originColumn: type === 'item' ? el.closest('[data-board-column]') : null,
    dragging: false,
  };
  if (keyboard) {
    el.classList.add('is-grabbed');
    el.querySelector('[data-kl-board-handle]')?.setAttribute('aria-pressed', 'true');
    el.querySelector('[data-kl-board-handle]')?.classList.add('is-grabbed');
  }
}

function finish(save) {
  const a = active;
  if (!a) return;
  active = null;
  const { board, el, type } = a;
  el.classList.remove('is-empty', 'is-grabbed');
  const handle = type === 'item' ? el.querySelector('[data-kl-board-handle="item"]') : el.querySelector('[data-kl-board-handle="column"]');
  handle?.setAttribute('aria-pressed', 'false');
  handle?.classList.remove('is-grabbed');
  board.classList.remove('is-dragging', 'is-dragging-item', 'is-dragging-column');
  board.querySelectorAll('.is-target, .is-locked').forEach((c) => c.classList.remove('is-target', 'is-locked'));
  a.ghost?.remove();
  if (!save) {
    a.parent.insertBefore(el, a.next);
    return;
  }
  const columns = snapshot(board);
  let detail;
  if (type === 'item') {
    const to = position(el);
    if (to.column === a.from.column && to.index === a.from.index) return;
    detail = { item: el.dataset.boardItem, from: a.from, to, columns };
  } else {
    const to = columnsOf(board).indexOf(el);
    if (to === a.from) return;
    detail = { column: el.dataset.boardColumn, from: a.from, to, columns };
  }
  board.dispatchEvent(new CustomEvent(type === 'item' ? 'kl-drop' : 'kl-column-drop', { bubbles: true, detail }));
  writeInputs(board);
  const url = board.dataset.action;
  if (url) {
    const token = doc.querySelector('meta[name="csrf-token"]')?.content;
    fetch(url, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
      body: JSON.stringify({ type, ...detail }),
    }).catch(() => {});
  }
}

function writeInputs(board) {
  const box = board.querySelector('[data-kl-board-inputs]');
  if (!box) return;
  const name = board.dataset.name;
  box.replaceChildren(
    ...snapshot(board).flatMap((c) =>
      c.items.map((id) => {
        const i = doc.createElement('input');
        i.type = 'hidden';
        i.name = `${name}[${c.id}][]`;
        i.value = id;
        return i;
      }),
    ),
  );
}

/* ---------- pointer ---------- */
function beginPointer(e) {
  const a = active;
  const r = a.el.getBoundingClientRect();
  a.dragging = true;
  a.dx = a.x0 - r.left;
  a.dy = a.y0 - r.top;
  const ghost = doc.createElement('div');
  ghost.className = 'kl-board-ghost' + (a.type === 'column' ? ' kl-board-ghost--column' : '');
  ghost.setAttribute('aria-hidden', 'true');
  ghost.inert = true;
  ghost.append(a.el.cloneNode(true));
  ghost.style.width = `${r.width}px`;
  doc.body.append(ghost);
  a.ghost = ghost;
  a.el.classList.add('is-empty');
  a.board.classList.add('is-dragging', `is-dragging-${a.type}`);
  moveGhost(e);
}

function moveGhost(e) {
  const a = active;
  a.ghost.style.left = `${e.clientX - a.dx}px`;
  a.ghost.style.top = `${e.clientY - a.dy}px`;
  const under = doc.elementFromPoint(e.clientX, e.clientY);
  if (a.type === 'item') {
    const column = under?.closest('[data-board-column]');
    a.board.querySelectorAll('.is-target, .is-locked').forEach((c) => c.classList.remove('is-target', 'is-locked'));
    if (!column || boardOf(column) !== a.board) return;
    if (!allowed(a.el, column)) {
      column.classList.add('is-locked');
      return;
    }
    column.classList.add('is-target');
    const list = column.querySelector(':scope > .kl-board-items');
    if (!list) return;
    const before = visibleItems(column).find((i) => i !== a.el && e.clientY < i.getBoundingClientRect().top + i.offsetHeight / 2);
    if (before) {
      if (a.el.nextElementSibling !== before) list.insertBefore(a.el, before);
    } else if (list.lastElementChild !== a.el) list.append(a.el);
  } else {
    const columns = columnsOf(a.board);
    const before = columns.find((c) => c !== a.el && e.clientX < c.getBoundingClientRect().left + c.offsetWidth / 2);
    if (before) {
      if (a.el.nextElementSibling !== before) a.el.parentElement.insertBefore(a.el, before);
    } else {
      const last = columns[columns.length - 1];
      if (last !== a.el) last.after(a.el);
    }
  }
}

/* ---------- keyboard ---------- */
function keyMove(e, handle) {
  const a = active;
  const { el, board, type } = a;
  if (type === 'column') {
    const columns = columnsOf(board);
    const i = columns.indexOf(el);
    const to = e.key === 'ArrowLeft' || e.key === 'ArrowUp' ? i - 1 : i + 1;
    if (to < 0 || to >= columns.length) return;
    to < i ? columns[to].before(el) : columns[to].after(el);
    handle.focus();
    announce(board, msg('dragBoard.columnPosition', { name: nameOf(el, 'column'), n: to + 1, total: columns.length }));
    return;
  }
  const column = el.closest('[data-board-column]');
  if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
    const list = visibleItems(column);
    const i = list.indexOf(el);
    const other = list[i + (e.key === 'ArrowUp' ? -1 : 1)];
    if (!other) return;
    e.key === 'ArrowUp' ? other.before(el) : other.after(el);
  } else {
    const columns = columnsOf(board);
    const step = e.key === 'ArrowLeft' ? -1 : 1;
    const height = visibleItems(column).indexOf(el);
    let target = null;
    for (let c = columns.indexOf(column) + step; c >= 0 && c < columns.length; c += step) {
      if (columns[c].classList.contains('is-collapsed') || !allowed(el, columns[c])) continue;
      target = columns[c];
      break;
    }
    if (!target) {
      announce(board, msg('dragBoard.noTarget', { name: nameOf(el, 'item') }));
      return;
    }
    const list = target.querySelector(':scope > .kl-board-items');
    const before = visibleItems(target)[height];
    before ? list.insertBefore(el, before) : list.append(el);
  }
  handle.focus();
  const col = el.closest('[data-board-column]');
  announce(board, msg('dragBoard.position', { name: nameOf(el, 'item'), column: titleOf(col), n: visibleItems(col).indexOf(el) + 1, total: visibleItems(col).length }));
}

export function startBoardEvents() {
  doc.addEventListener('pointerdown', (e) => {
    const handle = e.target.closest?.('[data-kl-board-handle]');
    if (!handle || e.button !== 0 || active) return;
    const type = handle.dataset.klBoardHandle;
    const el = handle.closest(type === 'item' ? '[data-board-item]' : '[data-board-column]');
    if (!el || !boardOf(el)) return;
    if (type === 'column' && !boardOf(el).hasAttribute('data-draggable-columns')) return;
    e.preventDefault();
    start(type, el, false);
    active.x0 = e.clientX;
    active.y0 = e.clientY;
    handle.setPointerCapture?.(e.pointerId);
  });
  doc.addEventListener('pointermove', (e) => {
    const a = active;
    if (!a || a.keyboard) return;
    if (!a.dragging) {
      if (Math.hypot(e.clientX - a.x0, e.clientY - a.y0) < 4) return;
      beginPointer(e);
    } else moveGhost(e);
  });
  const up = (save) => () => {
    if (!active || active.keyboard) return;
    if (!active.dragging) {
      active = null;
      return;
    }
    finish(save);
  };
  doc.addEventListener('pointerup', up(true));
  doc.addEventListener('pointercancel', up(false));

  doc.addEventListener('keydown', (e) => {
    if (active && !active.keyboard && e.key === 'Escape') return finish(false);
    const handle = e.target.closest?.('[data-kl-board-handle]');
    if (!handle) return;
    const type = handle.dataset.klBoardHandle;
    const el = handle.closest(type === 'item' ? '[data-board-item]' : '[data-board-column]');
    if (!el) return;
    const board = boardOf(el);
    if (e.key === ' ' || e.key === 'Enter') {
      e.preventDefault();
      if (active?.keyboard && active.el === el) {
        if (type === 'item') {
          const col = el.closest('[data-board-column]');
          announce(board, msg('dragBoard.dropped', { name: nameOf(el, 'item'), column: titleOf(col), n: itemsOf(col).indexOf(el) + 1 }));
        } else announce(board, msg('dragBoard.columnDropped', { name: nameOf(el, 'column'), n: columnsOf(board).indexOf(el) + 1 }));
        finish(true);
        handle.focus();
      } else if (!active) {
        start(type, el, true);
        announce(board, msg(type === 'column' ? 'dragBoard.columnPickedUp' : 'dragBoard.pickedUp', { name: nameOf(el, type) }));
      }
      return;
    }
    if (!active?.keyboard || active.el !== el) return;
    if (e.key === 'Escape') {
      e.preventDefault();
      e.stopPropagation();
      finish(false);
      handle.focus();
      announce(board, msg('dragBoard.canceled', { name: nameOf(el, type) }));
      return;
    }
    if (!e.key.startsWith('Arrow')) return;
    e.preventDefault();
    keyMove(e, handle);
  });

  // the focus left the grabbed handle (clicked elsewhere): drops where it is
  doc.addEventListener('focusout', (e) => {
    const a = active;
    if (!a?.keyboard) return;
    const handle = e.target.closest?.('[data-kl-board-handle]');
    if (!handle || !a.el.contains(handle)) return;
    setTimeout(() => {
      if (active === a && !a.el.contains(doc.activeElement)) finish(true);
    });
  });
}

export function startBoards(root = doc) {
  const all = [...(root instanceof Element && root.matches('[data-kl-board]') ? [root] : []), ...root.querySelectorAll('[data-kl-board][data-name]')];
  all.forEach(writeInputs);
}
