/* ============================================================
   celke/kole-laravel — <x-kole::kanban>: add card/column, rename, collapse, delete and the
   search filter. With an action URL (data-card-action / data-column-action) it POSTs JSON and
   reloads; with "local" the change stays in the page and the kl-* event is the hook.
   ============================================================ */

const doc = document;

const kanbanOf = (el) => el.closest('[data-kl-kanban]');
const columnOf = (el) => el.closest('[data-board-column]');
const emit = (el, type, detail) => el.dispatchEvent(new CustomEvent(type, { bubbles: true, detail }));

async function post(url, body) {
  const token = doc.querySelector('meta[name="csrf-token"]')?.content;
  await fetch(url, {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...(token ? { 'X-CSRF-TOKEN': token } : {}) },
    body: JSON.stringify(body),
  });
  location.reload();
}

/** The column's count ("3", "2/3", "2 of 5" while filtering) and its limit state. */
function paintCount(column) {
  const kanban = kanbanOf(column);
  const count = column.querySelector('[data-kl-kanban-count]');
  if (!count) return;
  const items = [...column.querySelectorAll('[data-board-item]')];
  const total = items.length;
  const visible = items.filter((i) => !i.hidden).length;
  const limit = column.dataset.limit ? Number(column.dataset.limit) : null;
  const filtered = visible !== total;
  const text = filtered ? kanban.dataset.counter.replace(':n', visible).replace(':total', total) : limit !== null ? `${total}/${limit}` : String(total);
  count.querySelector('[aria-hidden]').textContent = text;
  if (filtered) count.querySelector('.kl-sr').textContent = kanban.dataset.visibleCount.replace(':visible', visible).replace(':total', total);
  if (limit !== null) {
    const state = total > limit ? 'acima' : total === limit ? 'cheia' : '';
    if (state) count.dataset.state = state;
    else delete count.dataset.state;
    const add = column.querySelector('[data-kl-kanban-add]');
    if (add) add.disabled = total >= limit;
  }
}
const paintAll = (kanban) => kanban.querySelectorAll('[data-board-column]').forEach(paintCount);

function openForm(button, form) {
  button.hidden = true;
  form.hidden = false;
  const field = form.querySelector('.kl-kanban-new-field');
  field.focus();
  field.select?.();
}
function closeForm(form) {
  form.hidden = true;
  const kind = form.dataset.klKanbanForm;
  if (kind === 'rename') {
    const head = form.closest('.kl-kanban-head');
    form.closest('[data-kl-kanban-rename]').hidden = true;
    head.querySelectorAll('[data-kl-kanban-title], [data-kl-kanban-count], .kl-kanban-menu').forEach((x) => (x.hidden = false));
    head.querySelector('.kl-kanban-menu [data-kl-dropdown-trigger]')?.focus();
    return;
  }
  const button = form.parentElement.querySelector(kind === 'card' ? '[data-kl-kanban-add]' : '[data-kl-kanban-new-column]');
  if (button) {
    button.hidden = false;
    button.focus();
  }
}

function fromTemplate(kanban, which, id, title) {
  const tpl = kanban.querySelector(`template[data-kl-kanban-${which}-template]`);
  const html = tpl.innerHTML.replaceAll('__id__', id).replaceAll('__title__', title.replace(/[&<>"']/g, (c) => `&#${c.charCodeAt(0)};`));
  const box = doc.createElement('div');
  box.innerHTML = html;
  return box.firstElementChild;
}

function addCard(form, title) {
  const kanban = kanbanOf(form);
  const column = columnOf(form);
  const url = kanban.dataset.cardAction;
  if (url && url !== 'local') return post(url, { action: 'add', column: column.dataset.boardColumn, title });
  const item = fromTemplate(kanban, 'card', `new-${Date.now()}`, title);
  column.querySelector(':scope > .kl-board-items').append(item);
  paintCount(column);
  emit(kanban, 'kl-card-add', { column: column.dataset.boardColumn, title });
}

function addColumn(form, title) {
  const kanban = kanbanOf(form);
  const url = kanban.dataset.columnAction;
  if (url && url !== 'local') return post(url, { action: 'add', title });
  const column = fromTemplate(kanban, 'column', `col-${Date.now()}`, title);
  const end = kanban.querySelector('.kl-board-end');
  end ? end.before(column) : kanban.querySelector('[data-kl-board]').append(column);
  paintCount(column);
  emit(kanban, 'kl-column-add', { title });
}

function rename(column, title) {
  const kanban = kanbanOf(column);
  const url = kanban.dataset.columnAction;
  if (url && url !== 'local') return post(url, { action: 'rename', column: column.dataset.boardColumn, title });
  column.dataset.title = title;
  column.setAttribute('aria-label', title);
  column.querySelector('[data-kl-kanban-title]').textContent = title;
  emit(kanban, 'kl-column-rename', { column: column.dataset.boardColumn, title });
}

const EXPAND_ICON =
  '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="m6 17 5-5-5-5"/><path d="m13 17 5-5-5-5"/></svg>';

function collapse(column, collapsed) {
  const kanban = kanbanOf(column);
  const url = kanban.dataset.columnAction;
  if (url && url !== 'local') return post(url, { action: 'collapse', column: column.dataset.boardColumn, collapsed });
  column.classList.toggle('is-collapsed', collapsed);
  const head = column.querySelector('.kl-kanban-head');
  head.classList.toggle('kl-kanban-head--collapsed', collapsed);
  head.querySelectorAll('.kl-kanban-dot, .kl-kanban-menu').forEach((x) => (x.hidden = collapsed));
  column.querySelectorAll(':scope > .kl-board-items, :scope > .kl-board-column-foot').forEach((x) => (x.hidden = collapsed));
  let expand = head.querySelector('[data-kl-kanban-expand]');
  if (collapsed && !expand) {
    expand = doc.createElement('button');
    expand.type = 'button';
    expand.className = 'kl-kanban-expand';
    expand.setAttribute('data-kl-kanban-expand', '');
    expand.setAttribute('aria-label', column.dataset.title ?? '');
    expand.innerHTML = EXPAND_ICON;
    head.prepend(expand);
    expand.focus();
  } else if (!collapsed && expand) {
    expand.remove();
    head.querySelector('.kl-kanban-menu [data-kl-dropdown-trigger]')?.focus();
  }
  emit(kanban, 'kl-column-collapse', { column: column.dataset.boardColumn, collapsed });
}

async function remove(column) {
  const kanban = kanbanOf(column);
  const title = column.dataset.title ?? '';
  const ok = await (window.Kole?.confirm({ title: kanban.dataset.deleteConfirm.replace(':name', title), acceptLabel: kanban.dataset.deleteLabel, severity: 'danger' }) ?? Promise.resolve(true));
  if (!ok) return;
  const url = kanban.dataset.columnAction;
  if (url && url !== 'local') return post(url, { action: 'delete', column: column.dataset.boardColumn });
  column.remove();
  emit(kanban, 'kl-column-delete', { column: column.dataset.boardColumn });
}

/** The search: cards out of it disappear (they keep their place when dragging the others). */
function applyFilter(kanban) {
  const box = doc.getElementById(kanban.dataset.filter);
  if (!box) return;
  const norm = (s) => String(s ?? '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
  const text = norm([...box.querySelectorAll('[data-kl-filter="text"]')].map((i) => i.value).join(' ').trim());
  // an input/select, or a ChoiceGroup (the pressed option)
  const tags = [...box.querySelectorAll('[data-kl-filter="tag"]')]
    .map((el) => (el.matches('input, select') ? el.value : el.querySelector('.kl-choice-option.is-on')?.dataset.value))
    .filter((v) => v && v !== 'all');
  // data-kl-filter="any:people" (a multiple select): the card needs one of the chosen values
  const anyOf = [...box.querySelectorAll('[data-kl-filter^="any:"]')]
    .map((el) => ({ name: el.dataset.klFilter.slice(4), values: el.matches('select') ? [...el.selectedOptions].map((o) => o.value).filter(Boolean) : [el.value].filter(Boolean) }))
    .filter((f) => f.values.length);
  kanban.querySelectorAll('[data-board-item]').forEach((item) => {
    const okText = !text || norm(item.dataset.filterText).includes(text);
    const own = (item.dataset.tags ?? '').split(',');
    const okTag = !tags.length || tags.every((t) => own.includes(t));
    const okAny = anyOf.every((f) => (item.getAttribute(`data-filter-${f.name}`) ?? '').split(',').some((v) => f.values.includes(v)));
    item.hidden = !(okText && okTag && okAny);
  });
  paintAll(kanban);
}

export function startKanbans(root = doc) {
  const all = [...(root instanceof Element && root.matches('[data-kl-kanban]') ? [root] : []), ...root.querySelectorAll('[data-kl-kanban]')];
  all.forEach((k) => {
    if (k.dataset.filter) applyFilter(k);
  });
}

export function startKanbanEvents() {
  doc.addEventListener('click', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const add = t.closest('[data-kl-kanban-add]');
    if (add) return openForm(add, add.parentElement.querySelector('[data-kl-kanban-form="card"]'));
    const newColumn = t.closest('[data-kl-kanban-new-column]');
    if (newColumn) return openForm(newColumn, newColumn.parentElement.querySelector('[data-kl-kanban-form="column"]'));
    const cancel = t.closest('[data-kl-kanban-cancel]');
    if (cancel) return closeForm(cancel.closest('[data-kl-kanban-form]'));
    const expand = t.closest('[data-kl-kanban-expand]');
    if (expand) return collapse(columnOf(expand), false);
  });

  doc.addEventListener('submit', (e) => {
    const form = e.target.closest?.('[data-kl-kanban-form]');
    if (!form) return;
    e.preventDefault();
    const field = form.querySelector('.kl-kanban-new-field');
    const title = field.value.trim();
    if (!title) return;
    const kind = form.dataset.klKanbanForm;
    if (kind === 'card') {
      addCard(form, title);
      field.value = ''; // keeps the field open to add several in a row
      field.focus();
    } else if (kind === 'column') {
      addColumn(form, title);
      field.value = '';
      field.focus();
    } else {
      rename(columnOf(form), title);
      closeForm(form);
    }
  });

  doc.addEventListener('keydown', (e) => {
    const field = e.target.closest?.('.kl-kanban-new-field');
    if (!field) return;
    if (e.key === 'Escape') {
      e.preventDefault();
      e.stopPropagation();
      closeForm(field.closest('[data-kl-kanban-form]'));
    } else if (e.key === 'Enter' && !e.shiftKey) {
      e.preventDefault();
      field.closest('form').requestSubmit();
    }
  });

  // the column menu
  doc.addEventListener('kl-select', (e) => {
    const menu = e.target.closest?.('.kl-kanban-menu');
    if (!menu) return;
    const column = columnOf(menu);
    if (e.detail === 'rename') {
      const head = menu.closest('.kl-kanban-head');
      head.querySelectorAll('[data-kl-kanban-title], [data-kl-kanban-count], .kl-kanban-menu').forEach((x) => (x.hidden = true));
      const box = head.querySelector('[data-kl-kanban-rename]');
      box.hidden = false;
      const form = box.querySelector('form');
      form.hidden = false;
      const field = form.querySelector('.kl-kanban-new-field');
      field.value = column.dataset.title ?? '';
      setTimeout(() => {
        field.focus();
        field.select();
      });
    } else if (e.detail === 'collapse') collapse(column, true);
    else if (e.detail === 'delete') remove(column);
    else {
      // a column's own action (e.g. "Limit to 3 cards")
      const kanban = kanbanOf(column);
      emit(kanban, 'kl-column-action', { column: column.dataset.boardColumn, action: e.detail });
      const url = kanban.dataset.columnAction;
      if (url && url !== 'local') post(url, { action: e.detail, column: column.dataset.boardColumn });
    }
  });

  doc.addEventListener('kl-drop', (e) => {
    const kanban = kanbanOf(e.target);
    if (kanban) paintAll(kanban);
  });

  const filter = (e) => {
    doc.querySelectorAll('[data-kl-kanban][data-filter]').forEach((k) => {
      const box = doc.getElementById(k.dataset.filter);
      if (box?.contains(e.target)) applyFilter(k);
    });
  };
  doc.addEventListener('input', filter);
  doc.addEventListener('change', filter);
  doc.addEventListener('kl-choice', filter);
}
