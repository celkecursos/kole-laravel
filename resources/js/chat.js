/* ============================================================
   celke/kole-laravel — chat: <x-kole::chat>, message, message-input, chat-welcome,
   chat-list and chat-widget. Kole.chat.add(chatEl, {author, name, text, state, avatar, time,
   copyable, error, retry, footer}) appends a message (e.g. an answer that arrived through Echo);
   Kole.chat.update(messageEl, changes) changes it; Kole.chat.setGenerating(inputEl, on) swaps Send/Stop.
   ============================================================ */

import { msg } from './messages.js';

const doc = document;
const emit = (el, type, detail) => el.dispatchEvent(new CustomEvent(type, { bubbles: true, detail }));
const THRESHOLD = 48;

/* ---------- chat: stays at the end while new messages arrive ---------- */
const chats = new WeakMap();
function stateOf(chat) {
  if (!chats.has(chat)) chats.set(chat, { atEnd: true });
  return chats.get(chat);
}
function goToEnd(chat) {
  const scroll = chat.querySelector('[data-kl-chat-scroll]');
  if (!scroll) return;
  scroll.scrollTop = scroll.scrollHeight;
  stateOf(chat).atEnd = true;
  const end = chat.querySelector('[data-kl-chat-end]');
  if (end) end.hidden = true;
}

const observer = typeof ResizeObserver === 'function'
  ? new ResizeObserver((entries) => {
      for (const e of entries) {
        const chat = e.target.closest('[data-kl-chat]');
        if (chat && stateOf(chat).atEnd) goToEnd(chat);
      }
    })
  : null;

function initials(name) {
  const parts = String(name ?? '').trim().split(/\s+/).filter(Boolean);
  return ((parts[0]?.[0] ?? '') + (parts.length > 1 ? parts[parts.length - 1][0] : '')).toUpperCase();
}

/* ---------- messages built in the page (the same markup as <x-kole::message>) ---------- */
const options = new WeakMap();
// the hour in the page's language (9:22 AM · 09:22), as <x-kole::message> prints it
const hhmm = (t) => {
  if (!t) return '';
  if (typeof t === 'string') return t;
  return new Intl.DateTimeFormat(doc.documentElement.lang || 'pt-BR', { timeStyle: 'short' }).format(t);
};
// a translated piece printed by <x-kole::chat> (copy button, error with "Try again")
function part(chat, name) {
  const tpl = chat?.querySelector(':scope > template[data-kl-chat-parts]');
  return tpl?.content.querySelector(`[data-part="${name}"]`)?.cloneNode(true) ?? null;
}

function buildMessage(chat, o) {
  const { author = 'assistant', name, text = '', state = 'done', avatar, time, copyable, error, retry, footer } = o;
  const box = doc.createElement('div');
  if (author === 'system') {
    box.className = 'kl-message kl-message--system';
    const c = doc.createElement('div');
    c.className = 'kl-message-content';
    c.textContent = text;
    box.append(c);
    return box;
  }
  box.className = `kl-message kl-message--${author} is-${state}`;
  box.setAttribute('data-kl-message', '');
  if (state === 'generating') box.setAttribute('aria-busy', 'true');
  if (avatar) {
    const a = doc.createElement('div');
    a.className = 'kl-message-avatar';
    const av = doc.createElement('span');
    av.className = `kl-avatar kl-avatar--circle kl-avatar--${author === 'user' ? 'dark' : 'light'}`;
    if (typeof avatar === 'string') {
      const img = doc.createElement('img');
      img.src = avatar;
      img.alt = '';
      av.append(img);
    } else {
      const i = doc.createElement('span');
      i.className = 'kl-avatar-initials';
      i.setAttribute('aria-hidden', 'true');
      i.textContent = initials(name);
      av.append(i);
    }
    if (name) av.title = name;
    a.append(av);
    box.append(a);
  }
  const column = doc.createElement('div');
  column.className = 'kl-message-column';
  const timeText = hhmm(time);
  if (name || timeText) {
    const meta = doc.createElement('div');
    meta.className = 'kl-message-meta';
    if (name) {
      const n = doc.createElement('span');
      n.className = 'kl-message-name';
      n.textContent = name;
      meta.append(n);
    }
    if (timeText) {
      const tm = doc.createElement('time');
      if (time instanceof Date) tm.dateTime = time.toISOString();
      tm.textContent = timeText;
      meta.append(tm);
    }
    column.append(meta);
  }
  const generating = state === 'generating';
  if (text || generating || footer) {
    const bubble = doc.createElement('div');
    bubble.className = 'kl-message-bubble';
    if (generating && !text) {
      bubble.innerHTML = '<span class="kl-message-typing"><span class="kl-sr"></span><span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span></span>';
      bubble.querySelector('.kl-sr').textContent = msg('message.generating');
    } else {
      const c = doc.createElement('div');
      c.className = 'kl-message-content kl-message-content--text';
      c.setAttribute('data-kl-message-content', '');
      c.textContent = text;
      if (generating) {
        const cursor = doc.createElement('span');
        cursor.className = 'kl-message-cursor';
        cursor.setAttribute('aria-hidden', 'true');
        c.append(cursor);
      }
      bubble.append(c);
    }
    if (footer) {
      const f = doc.createElement('div');
      f.className = 'kl-message-footer';
      f.append(typeof footer === 'string' ? doc.createRange().createContextualFragment(footer) : footer.cloneNode(true));
      bubble.append(f);
    }
    column.append(bubble);
  }
  if (state === 'sending') {
    const s = doc.createElement('div');
    s.className = 'kl-message-status';
    s.textContent = `${msg('message.sending')}…`;
    column.append(s);
  }
  if (state === 'error') {
    const err = part(chat, 'error');
    if (err) {
      if (error) err.querySelector('.kl-message-error-text').textContent = error;
      if (!retry) err.querySelector('[data-kl-message-retry]')?.remove();
      column.append(err);
    }
  }
  if (copyable && text && !generating) {
    const copy = part(chat, 'copy');
    if (copy) {
      const actions = doc.createElement('div');
      actions.className = 'kl-message-actions';
      copy.removeAttribute('data-part');
      actions.append(copy);
      column.append(actions);
    }
  }
  box.append(column);
  return box;
}

/**
 * Appends a message to the chat and returns it: {author, name, text, state (done · sending ·
 * generating · error), avatar, time (Date or "HH:mm"), copyable, error, retry (button that fires
 * `kl-retry`), footer (an element or HTML, e.g. a cloned <x-kole::sources>)}.
 */
export function addMessage(chat, o = {}) {
  const list = chat.querySelector('[data-kl-chat-messages]');
  if (!list) return null;
  list.querySelector('[data-kl-chat-empty]')?.remove();
  const box = buildMessage(chat, o);
  options.set(box, { ...o });
  list.append(box);
  // a message the person just sent always scrolls to the end
  if (o.author === 'user' || stateOf(chat).atEnd) goToEnd(chat);
  return box;
}

/** Changes a message added by addMessage (e.g. the answer arriving in chunks, then `state: 'done'`). */
export function updateMessage(box, changes = {}) {
  const chat = box?.closest('[data-kl-chat]');
  if (!chat) return box;
  const o = { ...(options.get(box) ?? {}), ...changes };
  const next = buildMessage(chat, o);
  options.set(next, o);
  box.replaceWith(next);
  if (stateOf(chat).atEnd) goToEnd(chat);
  return next;
}

/** Send ⇄ Stop on a <x-kole::message-input> while an answer is being generated. */
export function setGenerating(input, on) {
  const box = input?.closest?.('[data-kl-message-input]') ?? input;
  const stop = box?.querySelector('[data-kl-mi-stop]');
  const send = box?.querySelector('[data-kl-mi-send]');
  if (stop) stop.hidden = !on;
  if (send) send.hidden = !!on;
}

/* ---------- message input ---------- */
const files = new WeakMap();
function grow(text) {
  text.style.height = 'auto';
  text.style.height = `${Math.min(text.scrollHeight, 200)}px`;
}
function paintInput(box) {
  const text = box.querySelector('[data-kl-mi-text]');
  const send = box.querySelector('[data-kl-mi-send]');
  // like kole-react: not while an attachment uploads; attachments with an error don't count
  const hasFiles = !!box.querySelector('[data-kl-mi-attachments] li:not(.is-error)');
  const loading = !!box.querySelector('[data-kl-mi-attachments] li.is-loading');
  if (send) send.disabled = loading || (!text.value.trim() && !hasFiles);
  const max = Number(box.dataset.max || 0);
  const counter = box.querySelector('[data-kl-mi-counter]');
  if (counter && max) {
    const pct = text.value.length / max;
    counter.hidden = pct < 0.8;
    counter.textContent = `${text.value.length}/${max}`;
    counter.classList.toggle('is-danger', pct >= 1);
    counter.classList.toggle('is-warning', pct >= 0.9 && pct < 1);
  }
}
function sendInput(box) {
  const text = box.querySelector('[data-kl-mi-text]');
  const value = text.value.trim();
  const hasFiles = !!box.querySelector('[data-kl-mi-attachments] li:not(.is-error)');
  if (box.querySelector('[data-kl-mi-attachments] li.is-loading') || (!value && !hasFiles)) return;
  if (box.tagName === 'FORM') {
    box.requestSubmit();
    return;
  }
  emit(box, 'kl-send', value);
  text.value = '';
  grow(text);
  paintInput(box);
}
function addFiles(box, list) {
  const input = box.querySelector('[data-kl-mi-files]');
  if (!input || !list.length) return;
  const dt = files.get(box) ?? new DataTransfer();
  for (const f of list) dt.items.add(f);
  files.set(box, dt);
  input.files = dt.files;
  const ul = box.querySelector('[data-kl-mi-attachments]');
  for (const f of list) {
    const li = doc.createElement('li');
    li.className = 'kl-message-input-attachment';
    li.dataset.file = `${f.name}|${f.size}`;
    li.title = f.name;
    const t = doc.createElement('span');
    t.className = 'kl-message-input-attachment-text';
    t.innerHTML = '<span class="kl-message-input-attachment-name"></span><span class="kl-message-input-attachment-detail"></span>';
    t.firstChild.textContent = f.name;
    t.lastChild.textContent = f.size < 1024 ? `${f.size} B` : f.size < 1048576 ? `${(f.size / 1024).toFixed(1)} KB` : `${(f.size / 1048576).toFixed(1)} MB`;
    const rm = doc.createElement('button');
    rm.type = 'button';
    rm.className = 'kl-message-input-attachment-remove';
    rm.setAttribute('data-kl-mi-remove', '');
    rm.setAttribute('aria-label', msg('message.removeName', { name: f.name }));
    rm.textContent = '×';
    li.append(t, rm);
    ul.append(li);
  }
  ul.hidden = false;
  paintInput(box);
  emit(box, 'kl-files-add', list);
}

/* ---------- chat list ---------- */
async function listAction(nav, body) {
  const url = nav.dataset.action;
  if (!url) return;
  const token = doc.querySelector('meta[name="csrf-token"]')?.content;
  await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...(token ? { 'X-CSRF-TOKEN': token } : {}) }, body: JSON.stringify(body) }).catch(() => {});
}
function renameStart(li) {
  const input = li.querySelector('[data-kl-chat-rename]');
  li.classList.add('is-editing');
  li.querySelector('.kl-chat-list-open').hidden = true;
  li.querySelector('.kl-chat-list-menu').hidden = true;
  input.hidden = false;
  input.value = li.dataset.title;
  input.focus();
  input.select();
}
function renameEnd(li, save) {
  const input = li.querySelector('[data-kl-chat-rename]');
  if (input.hidden) return;
  const title = input.value.trim();
  input.hidden = true;
  li.classList.remove('is-editing');
  const open = li.querySelector('.kl-chat-list-open');
  open.hidden = false;
  li.querySelector('.kl-chat-list-menu').hidden = false;
  open.focus();
  if (!save || !title || title === li.dataset.title) return;
  li.dataset.title = title;
  li.querySelector('.kl-chat-list-title').textContent = title;
  open.title = title;
  const nav = li.closest('[data-kl-chat-list]');
  emit(nav, 'kl-chat-rename', { id: li.dataset.id, title });
  listAction(nav, { action: 'rename', id: li.dataset.id, title });
}
function filterList(nav, term) {
  const t = term.trim().toLowerCase();
  let any = false;
  nav.querySelectorAll('.kl-chat-list-group').forEach((g) => {
    let groupAny = false;
    g.querySelectorAll('.kl-chat-list-item').forEach((li) => {
      const ok = !t || li.dataset.title.toLowerCase().includes(t);
      li.hidden = !ok;
      groupAny ||= ok;
    });
    g.hidden = !groupAny;
    any ||= groupAny;
  });
  const empty = nav.querySelector('[data-kl-chat-empty]');
  empty.hidden = any;
  if (!any && t) empty.textContent = empty.dataset.nothing.replace(':term', term.trim());
}

/* ============================================================ */
export function startChats(root = doc) {
  const all = (s) => [...(root instanceof Element && root.matches(s) ? [root] : []), ...root.querySelectorAll(s)];
  all('[data-kl-chat]').forEach((chat) => {
    goToEnd(chat);
    observer?.observe(chat.querySelector('[data-kl-chat-scroll]'));
    observer?.observe(chat.querySelector('[data-kl-chat-messages]'));
  });
  // the floating chat lives at the page's corner: out of any container with transform/overflow
  all('[data-kl-chat-widget]').forEach((w) => {
    if (w.parentElement !== doc.body) doc.body.append(w);
  });
  all('[data-kl-message-input]').forEach((box) => {
    const text = box.querySelector('[data-kl-mi-text]');
    grow(text);
    paintInput(box);
  });
}

export function startChatEvents() {
  doc.addEventListener('scroll', (e) => {
    const scroll = e.target.closest?.('[data-kl-chat-scroll]');
    if (!scroll) return;
    const chat = scroll.closest('[data-kl-chat]');
    const end = scroll.scrollHeight - scroll.scrollTop - scroll.clientHeight <= THRESHOLD;
    stateOf(chat).atEnd = end;
    const button = chat.querySelector('[data-kl-chat-end]');
    if (button) button.hidden = end || !!chat.querySelector('[data-kl-chat-empty]');
  }, true);

  doc.addEventListener('input', (e) => {
    const text = e.target.closest?.('[data-kl-mi-text]');
    if (text) {
      grow(text);
      paintInput(text.closest('[data-kl-message-input]'));
      return;
    }
    const search = e.target.closest?.('[data-kl-chat-search]');
    if (search) filterList(search.closest('[data-kl-chat-list]'), search.value);
  });

  doc.addEventListener('keydown', (e) => {
    const text = e.target.closest?.('[data-kl-mi-text]');
    if (text && e.key === 'Enter' && !e.shiftKey && !e.isComposing && e.keyCode !== 229) {
      e.preventDefault();
      sendInput(text.closest('[data-kl-message-input]'));
      return;
    }
    const rename = e.target.closest?.('[data-kl-chat-rename]');
    if (rename && (e.key === 'Enter' || e.key === 'Escape')) {
      e.preventDefault();
      e.stopPropagation();
      renameEnd(rename.closest('li'), e.key === 'Enter');
      return;
    }
    if (e.key === 'Escape') {
      const widget = e.target.closest?.('[data-kl-chat-widget]');
      if (widget && !e.defaultPrevented && widget.classList.contains('is-open')) {
        e.preventDefault();
        toggleWidget(widget, false);
      }
    }
  });
  doc.addEventListener('focusout', (e) => {
    const rename = e.target.closest?.('[data-kl-chat-rename]');
    if (rename) renameEnd(rename.closest('li'), true);
  });

  doc.addEventListener('click', async (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const end = t.closest('[data-kl-chat-end]');
    if (end) return goToEnd(end.closest('[data-kl-chat]'));

    const box = t.closest('[data-kl-message-input]');
    if (box) {
      if (t.closest('[data-kl-mi-send]') && box.tagName !== 'FORM') return sendInput(box);
      if (t.closest('[data-kl-mi-stop]')) return emit(box, 'kl-stop');
      const remove = t.closest('[data-kl-mi-remove]');
      if (remove) {
        const li = remove.closest('li');
        if (li.dataset.file) {
          const dt = new DataTransfer();
          for (const f of files.get(box)?.files ?? []) if (`${f.name}|${f.size}` !== li.dataset.file) dt.items.add(f);
          files.set(box, dt);
          const input = box.querySelector('[data-kl-mi-files]');
          if (input) input.files = dt.files;
        } else emit(box, 'kl-attachment-remove', li.dataset.id);
        li.remove();
        const ul = box.querySelector('[data-kl-mi-attachments]');
        ul.hidden = !ul.children.length;
        paintInput(box);
        return;
      }
      if (!t.closest('button, a, input, [data-kl-dropdown]')) box.querySelector('[data-kl-mi-text]')?.focus();
    }

    const suggestion = t.closest('[data-kl-suggestion]');
    if (suggestion) {
      const scope = suggestion.closest('[data-kl-chat]') ?? doc;
      const text = scope.querySelector('[data-kl-mi-text]');
      if (text) {
        text.value = suggestion.dataset.klSuggestion;
        grow(text);
        paintInput(text.closest('[data-kl-message-input]'));
        text.focus();
      }
      emit(suggestion, 'kl-suggestion', suggestion.dataset.klSuggestion);
      return;
    }

    const copy = t.closest('[data-kl-message-copy]');
    if (copy) {
      const content = copy.closest('[data-kl-message]').querySelector('[data-kl-message-content]');
      try {
        await navigator.clipboard.writeText(content?.dataset.copyText ?? content?.innerText ?? '');
        window.Kole?.toast({ severity: 'success', title: copy.dataset.copied });
      } catch {
        window.Kole?.toast({ severity: 'danger', title: msg('copyFailed'), detail: msg('clipboardBlocked') });
      }
      return;
    }
    const retry = t.closest('[data-kl-message-retry]');
    if (retry && retry.tagName !== 'A') return emit(retry.closest('[data-kl-message]'), 'kl-retry');

    // chat list
    const open = t.closest('[data-kl-chat-open]');
    if (open) {
      const nav = open.closest('[data-kl-chat-list]');
      nav.querySelectorAll('.kl-chat-list-item').forEach((li) => {
        const on = li === open.closest('li');
        li.classList.toggle('is-active', on);
        const b = li.querySelector('.kl-chat-list-open');
        if (on) b.setAttribute('aria-current', 'page');
        else b.removeAttribute('aria-current');
      });
      return emit(nav, 'kl-chat-open', open.closest('li').dataset.id);
    }
    const newChat = t.closest('[data-kl-chat-new]');
    if (newChat && newChat.tagName !== 'A') {
      const nav = newChat.closest('[data-kl-chat-list]');
      nav.querySelectorAll('.kl-chat-list-item.is-active').forEach((li) => {
        li.classList.remove('is-active');
        li.querySelector('.kl-chat-list-open').removeAttribute('aria-current');
      });
      return emit(nav, 'kl-chat-new');
    }

    const widgetToggle = t.closest('[data-kl-chat-widget-toggle]');
    if (widgetToggle) {
      const widget = widgetToggle.closest('[data-kl-chat-widget]');
      toggleWidget(widget, !widget.classList.contains('is-open'));
    }
  });

  doc.addEventListener('kl-select', async (e) => {
    const menu = e.target.closest?.('.kl-chat-list-menu');
    if (!menu) return;
    const li = menu.closest('li');
    const nav = li.closest('[data-kl-chat-list]');
    const id = li.dataset.id;
    if (e.detail === 'rename') return setTimeout(() => renameStart(li));
    if (e.detail === 'delete') {
      if (nav.dataset.confirmDelete && window.Kole?.confirm) {
        const ok = await window.Kole.confirm({ title: nav.dataset.confirmTitle, message: nav.dataset.confirmDelete.replace(':title', li.dataset.title), severity: 'danger', acceptLabel: nav.dataset.confirmLabel });
        if (!ok) return;
      }
      const group = li.closest('.kl-chat-list-group');
      li.remove();
      if (!group.querySelector('li')) group.remove();
      nav.querySelector('[data-kl-chat-empty]').hidden = !!nav.querySelector('.kl-chat-list-item');
      emit(nav, 'kl-chat-delete', { id });
      return listAction(nav, { action: 'delete', id });
    }
    if (e.detail === 'pin') {
      const pinned = !li.hasAttribute('data-pinned');
      li.toggleAttribute('data-pinned', pinned);
      const open = li.querySelector('.kl-chat-list-open');
      open.querySelector('.kl-chat-list-pin')?.remove();
      if (pinned) {
        const pin = menu.querySelector('[data-id="pin"] svg')?.cloneNode(true);
        if (pin) {
          pin.classList.add('kl-chat-list-pin');
          open.prepend(pin);
        }
      }
      const label = menu.querySelector('[data-id="pin"] .kl-dropdown-label');
      if (label) label.textContent = pinned ? nav.dataset.unpin : nav.dataset.pin;
      // pinned ones go to the top group
      if (pinned) {
        let group = [...nav.querySelectorAll('.kl-chat-list-group')].find((g) => g.getAttribute('aria-label') === nav.dataset.pinnedGroup);
        if (!group) {
          group = doc.createElement('section');
          group.className = 'kl-chat-list-group';
          group.setAttribute('aria-label', nav.dataset.pinnedGroup);
          group.innerHTML = '<h3 class="kl-chat-list-group-title"></h3><ul class="kl-chat-list-items"></ul>';
          group.firstChild.textContent = nav.dataset.pinnedGroup;
          nav.querySelector('.kl-chat-list-scroll').insertBefore(group, nav.querySelector('.kl-chat-list-group'));
        }
        const from = li.closest('.kl-chat-list-group');
        group.querySelector('ul').append(li);
        if (!from.querySelector('li')) from.remove();
      }
      emit(nav, 'kl-chat-pin', { id, pinned });
      return listAction(nav, { action: 'pin', id, pinned });
    }
  });

  // files: drag onto the field or paste
  doc.addEventListener('dragover', (e) => {
    const box = e.target.closest?.('[data-kl-message-input]');
    if (!box?.querySelector('[data-kl-mi-files]') || !e.dataTransfer?.types.includes('Files')) return;
    e.preventDefault();
    box.classList.add('is-dropping');
    box.querySelector('[data-kl-mi-drop]').hidden = false;
  });
  doc.addEventListener('dragleave', (e) => {
    const box = e.target.closest?.('[data-kl-message-input]');
    if (box && !box.contains(e.relatedTarget)) {
      box.classList.remove('is-dropping');
      box.querySelector('[data-kl-mi-drop]').hidden = true;
    }
  });
  doc.addEventListener('drop', (e) => {
    const box = e.target.closest?.('[data-kl-message-input]');
    if (!box?.querySelector('[data-kl-mi-files]') || !e.dataTransfer?.files.length) return;
    e.preventDefault();
    box.classList.remove('is-dropping');
    box.querySelector('[data-kl-mi-drop]').hidden = true;
    addFiles(box, [...e.dataTransfer.files]);
  });
  doc.addEventListener('paste', (e) => {
    const box = e.target.closest?.('[data-kl-message-input]');
    if (!box?.querySelector('[data-kl-mi-files]') || !e.clipboardData?.files.length) return;
    e.preventDefault();
    addFiles(box, [...e.clipboardData.files]);
  });
}

function toggleWidget(widget, open) {
  widget.classList.toggle('is-open', open);
  const panel = widget.querySelector('[data-kl-chat-widget-panel]');
  panel.hidden = !open;
  const button = widget.querySelector('.kl-chat-widget-button');
  button.classList.toggle('is-open', open);
  button.setAttribute('aria-expanded', open ? 'true' : 'false');
  button.setAttribute('aria-label', open ? widget.dataset.close : widget.dataset.label);
  button.querySelector('[data-kl-cw-icon="closed"]').hidden = open;
  button.querySelector('[data-kl-cw-icon="open"]').hidden = !open;
  button.querySelector('.kl-chat-widget-button-text').hidden = open;
  const badge = button.querySelector('.kl-chat-widget-badge');
  if (badge) badge.hidden = open;
  if (open) {
    setTimeout(() => {
      const field = panel.querySelector('[data-kl-mi-text]');
      (field ?? panel).focus();
      panel.querySelectorAll('[data-kl-chat]').forEach(goToEnd);
    });
  } else button.focus();
}
