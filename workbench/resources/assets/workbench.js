/* ============================================================
   Glue of the workbench's demo pages (what kole-react's demo does with useState):
   shows a field's value, simulates uploads and saving. Not part of the package.
   ============================================================ */
const doc = document;

// "Value: {…}" next to a SearchField
doc.addEventListener('change', (e) => {
  const hidden = e.target;
  if (!hidden.matches?.('[data-kl-search-value]')) return;
  const id = hidden.closest('[data-kl-search-field]')?.querySelector('[data-kl-search-input]')?.id;
  const out = id && doc.querySelector(`[data-wb-value-of="${CSS.escape(id)}"]`);
  if (out) out.textContent = e.detail ? JSON.stringify(e.detail) : 'null';
});

// a ChoiceGroup that switches which panel shows ([data-wb-switch="prefix"] → [data-prefix="value"])
doc.addEventListener('kl-choice', (e) => {
  const prefix = e.target.getAttribute('data-wb-switch');
  if (!prefix) return;
  doc.querySelectorAll(`[data-${prefix}]`).forEach((p) => (p.hidden = p.getAttribute(`data-${prefix}`) !== e.detail));
});

doc.addEventListener('click', (e) => {
  const t = e.target instanceof Element ? e.target : null;
  // simulated upload: how many attachments are new (session) and how many were already saved
  const upload = t?.closest('[data-wb-upload]');
  if (upload) {
    const input = doc.getElementById(upload.getAttribute('data-wb-upload'));
    const items = [...(input?.closest('[data-kl-attachment]')?.querySelectorAll('[data-kl-attachment-list] li') ?? [])];
    const n = items.filter((li) => li.dataset.session).length;
    window.Kole?.toast({
      severity: 'info',
      title: upload.dataset.title,
      detail: upload.dataset.detail.replace('{n}', String(n)).replace('{v}', String(items.length - n)),
    });
  }
  // reopening the form starts it clean
  const reset = t?.closest('[data-wb-reset]');
  if (reset) {
    const form = doc.getElementById(reset.getAttribute('data-wb-reset'));
    if (form) form.reset();
  }
});

// menu examples: the chosen item (kl-select) and the split's main action (kl-main) in a toast
doc.addEventListener('kl-select', (e) => {
  const box = e.target.closest('[data-wb-select-toast]');
  if (box) window.Kole?.toast({ severity: box.dataset.wbSelectToast ? 'info' : 'success', title: `${box.dataset.wbSelectToast} ${e.detail}`.trim() });
});
// demo page /ui/menus: chosen item and main action like kole-react (title + detail)
doc.addEventListener('kl-select', (e) => {
  const box = e.target.closest('[data-wb-menu-toast]');
  if (box) window.Kole?.toast({ severity: 'info', title: box.dataset.wbMenuToast, detail: e.detail });
});
doc.addEventListener('kl-main', (e) => {
  const json = e.target.closest('[data-wb-main]')?.dataset.wbMain;
  if (json) window.Kole?.toast({ severity: 'success', ...JSON.parse(json) });
});
doc.addEventListener('submit', (e) => {
  const form = e.target.closest('[data-wb-signin]');
  if (!form) return;
  e.preventDefault();
  const email = form.querySelector('input[type=email]')?.value;
  window.Kole?.toast({ severity: 'success', title: form.dataset.wbSignin, detail: email || form.dataset.wbNoEmail });
  const root = form.closest('[data-kl-dropdown]');
  root?.querySelector('[data-kl-dropdown-trigger]')?.click();
});
doc.addEventListener('kl-main', (e) => {
  const box = e.target.closest('[data-wb-main-toast]');
  if (box) window.Kole?.toast({ severity: 'success', title: box.dataset.wbMainToast });
});

// drag-board example: what the server would get on drop
doc.addEventListener('kl-drop', (e) => {
  const log = e.target.closest('[data-wb-board-log]')?.querySelector('[data-wb-log]');
  if (!log) return;
  const name = e.target.querySelector(`[data-board-item="${CSS.escape(e.detail.item)}"]`)?.dataset.name ?? e.detail.item;
  log.textContent = `${name}: ${e.detail.from.column} → ${e.detail.to.column} (${log.dataset.wbPosition ?? 'posição'} ${e.detail.to.index + 1})`;
});
doc.addEventListener('kl-column-drop', (e) => {
  const log = e.target.closest('[data-wb-board-log]')?.querySelector('[data-wb-log]');
  if (!log) return;
  const title = e.target.querySelector(`[data-board-column="${CSS.escape(e.detail.column)}"]`)?.dataset.title ?? e.detail.column;
  log.textContent = `${log.dataset.wbColumn ?? 'Coluna'} ${title} → ${e.detail.to + 1}`;
});

// kanban example: the drop events in a toast (where the app would save on the server)
doc.addEventListener('kl-drop', (e) => {
  const box = e.target.closest('[data-wb-kanban-toast]');
  if (!box) return;
  const name = e.target.querySelector(`[data-board-item="${CSS.escape(e.detail.item)}"]`)?.dataset.name ?? e.detail.item;
  window.Kole?.toast({ severity: 'info', title: `${name} → ${e.detail.to.column}, ${box.dataset.wbPosition} ${e.detail.to.index + 1}` });
});
doc.addEventListener('kl-column-drop', (e) => {
  const box = e.target.closest('[data-wb-kanban-toast]');
  if (!box) return;
  const title = e.target.querySelector(`[data-board-column="${CSS.escape(e.detail.column)}"]`)?.dataset.title ?? e.detail.column;
  window.Kole?.toast({ severity: 'info', title: `${box.dataset.wbColumn} ${title} → ${e.detail.to + 1}` });
});

// donut example: the chosen slice
doc.addEventListener('kl-slice', (e) => {
  const box = e.target.closest('[data-wb-slice-log]');
  const log = box?.querySelector('[data-wb-log]');
  if (log) log.textContent = `${box.dataset.wbSliceLog} ${e.detail.category}`;
});

// chat examples: what the person sent goes in; a reply comes after a moment (the app's service)
doc.addEventListener('kl-send', (e) => {
  const box = e.target.closest('[data-wb-chat-demo]');
  const chat = e.target.closest('[data-kl-chat]');
  if (!box || !chat || !window.Kole?.chat) return;
  window.Kole.chat.add(chat, { author: 'user', name: box.hasAttribute('data-wb-echo') ? undefined : box.dataset.wbYou, text: e.detail });
  if (box.hasAttribute('data-wb-echo')) return;
  const typing = window.Kole.chat.add(chat, { author: 'assistant', name: box.dataset.wbAssistant, state: 'generating', avatar: true });
  setTimeout(() => {
    typing?.remove();
    window.Kole.chat.add(chat, { author: 'assistant', name: box.dataset.wbAssistant, text: box.dataset.wbReply, avatar: true });
  }, 1200);
});
// floating chat: a suggestion is sent right away
doc.addEventListener('kl-suggestion', (e) => {
  const box = e.target.closest('[data-wb-echo]');
  const chat = e.target.closest('[data-kl-chat]');
  if (!box || !chat) return;
  const field = chat.querySelector('[data-kl-mi-text]');
  if (field) field.value = '';
  window.Kole?.chat.add(chat, { author: 'user', text: e.detail });
});

/* ---------- calendar "create and edit" example: the app's part (here, kept in the page) ---------- */
const COLORS = { 'Reunião': 'primary', Visita: 'chart-4', Entrega: 'success', 'Ligação': 'info', Financeiro: 'danger', Marketing: 'chart-2' };
const schedule = { standalone: [], series: [], editing: null, next: 1 };
const p2 = (n) => String(n).padStart(2, '0');
const isoDay = (d) => `${d.getFullYear()}-${p2(d.getMonth() + 1)}-${p2(d.getDate())}`;
const hhmm = (d) => `${p2(d.getHours())}:${p2(d.getMinutes())}`;
const parseLocal = (s) => {
  const m = /^(\d{4})-(\d{2})-(\d{2})(?:T(\d{2}):(\d{2}))?/.exec(s ?? '');
  return m ? new Date(+m[1], +m[2] - 1, +m[3], +(m[4] ?? 0), +(m[5] ?? 0)) : null;
};
const ruleOf = (r) => (r === 'none' ? null : r === 'weekdays' ? { frequency: 'weekly', weekdays: [1, 2, 3, 4, 5] } : { frequency: r });
function scheduleForm() {
  const form = doc.querySelector('[data-wb-event-form]');
  const get = (n) => form.querySelector(`[name="${n}"]`);
  return { form, get };
}
function formData() {
  const { get } = scheduleForm();
  const date = get('date').value;
  const allDay = get('all_day').checked;
  const start = parseLocal(`${date}T${get('start').value || '09:00'}`);
  const end = parseLocal(`${date}T${get('end').value || '10:00'}`);
  return { title: get('title').value.trim(), category: get('category').value, repeat: get('repeat').value, allDay, date, start: allDay ? parseLocal(date) : start, end: allDay ? undefined : end };
}
function setField(name, value) {
  const el = scheduleForm().get(name);
  if (el.type === 'checkbox') el.checked = !!value;
  else el.value = value;
  el.dispatchEvent(new Event('change', { bubbles: true }));
}
function openEventForm(cal, values, editing) {
  schedule.editing = editing;
  const dialog = doc.getElementById('ex-event');
  const { form } = scheduleForm();
  form.reset();
  for (const [k, v] of Object.entries(values)) setField(k, v);
  dialog.querySelector('[data-wb-event-delete]').hidden = !editing;
  window.Kole?.openDialog('ex-event');
  draft(cal);
}
function draft(cal) {
  if (schedule.editing) return window.Kole.calendar.setDraft(cal, null);
  const d = formData();
  window.Kole.calendar.setDraft(cal, d.date ? { title: d.title, start: d.allDay ? d.date : `${d.date}T${hhmm(d.start)}`, end: d.end ? `${d.date}T${hhmm(d.end)}` : null, color: COLORS[d.category], allDay: d.allDay } : null);
}
function refresh(cal) {
  const plainEv = (e) => ({ ...e, start: e.allDay ? isoDay(e.start) : `${isoDay(e.start)}T${hhmm(e.start)}`, end: e.end ? `${isoDay(e.end)}T${hhmm(e.end)}` : null });
  window.Kole.calendar.setEvents(cal, schedule.standalone.map(plainEv));
  window.Kole.calendar.setSeries(cal, schedule.series.map((s) => ({ event: plainEv(s.base), rule: { ...s.rule, exceptions: s.exceptions.map(isoDay) } })));
}
const scheduleCal = () => doc.querySelector('[data-wb-schedule] [data-kl-calendar]');
doc.addEventListener('kl-time-select', (e) => {
  if (!e.target.closest('[data-wb-schedule]')) return;
  const s = parseLocal(e.detail.start);
  const f = parseLocal(e.detail.end);
  openEventForm(e.target, { date: isoDay(s), start: hhmm(s), end: hhmm(f), category: 'Reunião', repeat: 'none', all_day: false }, null);
});
doc.addEventListener('kl-day-click', (e) => {
  if (!e.target.closest('[data-wb-schedule]')) return;
  openEventForm(e.target, { date: e.detail.date, start: '09:00', end: '10:00', category: 'Reunião', repeat: 'none', all_day: false }, null);
});
doc.addEventListener('kl-event-click', (e) => {
  if (!e.target.closest('[data-wb-schedule]')) return;
  const ev = e.detail;
  const s = schedule.series.find((x) => x.base.id === ev.series);
  const base = s?.base ?? schedule.standalone.find((x) => x.id === ev.id);
  if (!base) return;
  const rule = s ? (s.rule.weekdays?.join() === '1,2,3,4,5' ? 'weekdays' : s.rule.frequency) : 'none';
  openEventForm(e.target, { title: base.title, category: base.category, repeat: rule, all_day: !!base.allDay, date: isoDay(base.start), start: hhmm(base.start), end: base.end ? hhmm(base.end) : '' }, s ? { type: 'series', id: s.base.id, day: parseLocal(ev.start) } : { type: 'standalone', id: base.id });
});
doc.addEventListener('input', (e) => e.target.closest?.('[data-wb-event-form]') && scheduleCal() && draft(scheduleCal()));
doc.addEventListener('change', (e) => e.target.closest?.('[data-wb-event-form]') && scheduleCal() && draft(scheduleCal()));
doc.addEventListener('submit', (e) => {
  if (!e.target.matches('[data-wb-event-form]') || e.defaultPrevented) return;
  e.preventDefault();
  const cal = scheduleCal();
  const d = formData();
  if (!d.title || !d.start || (!d.allDay && !(d.end > d.start))) return;
  const id = schedule.editing?.id ?? `new-${schedule.next++}`;
  const ev = { id, title: d.title, category: d.category, color: COLORS[d.category], allDay: d.allDay, start: d.start, end: d.end };
  const rule = ruleOf(d.repeat);
  const exceptions = schedule.series.find((s) => s.base.id === id)?.exceptions ?? [];
  schedule.standalone = [...schedule.standalone.filter((x) => x.id !== id), ...(rule ? [] : [ev])];
  schedule.series = [...schedule.series.filter((s) => s.base.id !== id), ...(rule ? [{ base: ev, rule, exceptions }] : [])];
  schedule.editing = null;
  window.Kole.calendar.setDraft(cal, null);
  refresh(cal);
  window.Kole.closeDialog('ex-event');
});
doc.addEventListener('click', (e) => {
  const del = e.target.closest?.('[data-wb-event-delete]');
  if (!del || !schedule.editing) return;
  const ed = schedule.editing;
  if (ed.type === 'standalone') schedule.standalone = schedule.standalone.filter((x) => x.id !== ed.id);
  else schedule.series = schedule.series.filter((s) => s.base.id !== ed.id);
  schedule.editing = null;
  refresh(scheduleCal());
  window.Kole.closeDialog('ex-event');
});
// closing the form takes the dashed draft away
doc.addEventListener('click', (e) => {
  if (e.target.closest?.('#ex-event [data-kl-close]') && scheduleCal()) window.Kole.calendar.setDraft(scheduleCal(), null);
});

// the demo form saves nothing: when kole's validation lets it through, it closes with a toast
doc.addEventListener('submit', (e) => {
  const form = e.target;
  if (!form.matches('[data-wb-saved]') || e.defaultPrevented) return;
  e.preventDefault();
  window.Kole?.closeDialog(form.closest('.kl-overlay'));
  window.Kole?.toast({ severity: 'success', title: form.dataset.wbSaved });
});

// toggle groups that show their value (data-wb-out="id")
doc.addEventListener('kl-toggle', (e) => {
  const out = e.target.dataset.wbOut && doc.getElementById(e.target.dataset.wbOut);
  if (out) out.textContent = JSON.stringify(e.detail);
});

// /ui/cards: closed card, clicked card and the list states (choice group)
doc.addEventListener('kl-close', (e) => {
  const title = e.target.closest?.('[data-wb-close-toast]')?.dataset.wbCloseToast;
  if (title) window.Kole?.toast({ severity: 'info', title });
});
doc.addEventListener('kl-card-click', (e) => {
  const title = e.target.dataset.wbClickToast;
  if (title) window.Kole?.toast({ severity: 'info', title });
});
const showState = (box, value) => box.querySelectorAll('[data-wb-state]').forEach((s) => { s.hidden = s.dataset.wbState !== value; });
doc.addEventListener('kl-choice', (e) => {
  const box = e.target.closest?.('[data-wb-states]');
  if (box) showState(box, e.detail);
});
doc.addEventListener('kl-reload', (e) => {
  const box = e.target.closest?.('[data-wb-states]');
  if (!box) return;
  box.querySelector('.kl-choice-option[data-value="normal"]')?.click();
});

// error pages: back / reload
doc.addEventListener('click', (e) => {
  if (e.target.closest?.('[data-wb-back]')) window.history.back();
  else if (e.target.closest?.('[data-wb-reload]')) window.location.reload();
});

// /advanced/ratings: value shown, fake server (1.5 s) and hover
doc.addEventListener('kl-rating', (e) => {
  const out = e.target.closest('[data-wb-rating-out]')?.querySelector('[data-wb-out]');
  if (out) out.textContent = String(e.detail.value);
  const save = e.target.closest('[data-wb-rating-save]');
  if (save) {
    e.detail.wait(new Promise((ok) => setTimeout(() => {
      window.Kole?.toast({ severity: 'success', title: save.dataset.wbRatingSave, detail: save.dataset.wbDetail.replace('{v}', e.detail.value) });
      ok();
    }, 1500)));
  }
});
doc.addEventListener('kl-rating-hover', (e) => {
  const out = e.target.closest('[data-wb-rating-hover]')?.querySelector('[data-wb-out]');
  if (out) out.textContent = e.detail ?? e.target.querySelector('input[type=radio]:checked')?.value ?? '0';
});

// /advanced/draggable-cards: "back to the initial order" puts the board's first HTML back
const boardStart = new WeakMap();
doc.querySelectorAll('[data-wb-board-reset-area]').forEach((area) => boardStart.set(area, area.innerHTML));
doc.addEventListener('click', (e) => {
  if (!e.target.closest?.('[data-wb-board-reset]')) return;
  doc.querySelectorAll('[data-wb-board-reset-area]').forEach((area) => {
    area.innerHTML = boardStart.get(area);
    window.Kole?.start?.(area);
  });
});

// /orders: "Export (n)" shows while rows are selected
doc.addEventListener('kl-selection', (e) => {
  const box = e.target.closest('[data-wb-selection]');
  const btn = doc.querySelector('[data-wb-export]');
  if (!box || !btn) return;
  const label = btn.querySelector('.kl-btn-label');
  btn.dataset.wbLabel ??= label.textContent;
  label.textContent = btn.dataset.wbLabel.replace('{n}', e.detail.length);
  btn.hidden = e.detail.length === 0;
});

// /orders/new: list price when a product is chosen, live total, installments only for card/credit
const money = (v) => new Intl.NumberFormat(doc.documentElement.lang === 'en' ? 'en' : 'pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v);
const setMoney = (frame, v) => {
  if (!frame) return;
  frame.querySelector('[data-kl-currency-field]').value = v === null ? '' : money(v);
  frame.querySelector('[data-kl-currency-value]').value = v === null ? '' : v.toFixed(2);
};
doc.addEventListener('change', (e) => {
  const sel = e.target.closest?.('select[data-wb-prices]');
  if (!sel) return;
  const price = JSON.parse(sel.dataset.wbPrices)[sel.value];
  setMoney(doc.getElementById(sel.dataset.wbPriceTarget)?.closest('.kl-ctl-frame'), price ?? null);
});
doc.addEventListener('input', (e) => {
  const box = e.target.closest?.('[data-wb-order-totals]');
  if (!box) return;
  const val = (name) => Number(box.querySelector(`input[name="${name}"]`)?.value || 0);
  const total = Math.max(0, Number(box.dataset.subtotal) - val('discount') + val('shipping'));
  setMoney(box.querySelector('input[name="total_view"]')?.closest('.kl-ctl-frame'), total);
});
doc.addEventListener('kl-choice', (e) => {
  if (!e.target.closest('[data-wb-installments-switch]') && !e.target.closest('form')?.querySelector('[data-wb-installments]')) return;
  const sel = doc.querySelector('select[data-wb-installments]');
  if (!sel) return;
  const off = !['credito', 'prazo'].includes(e.detail);
  sel.disabled = off;
  const frame = sel.closest('.kl-select');
  frame.classList.toggle('is-disabled', off);
  const trigger = frame.querySelector('[role="combobox"]');
  trigger?.toggleAttribute('aria-disabled', off);
  if (trigger) trigger.tabIndex = off ? -1 : 0;
  const arrow = frame.querySelector('.kl-select-arrow');
  if (arrow) arrow.disabled = off;
});

// /tables/*: selected row(s), clicked row, "try again" goes to "refreshing"
doc.addEventListener('kl-selection', (e) => {
  const single = e.target.closest('[data-wb-single-out]');
  if (single) {
    const row = e.target.querySelector(`[data-kl-table-select][value="${CSS.escape(e.detail[0] ?? '')}"]`)?.closest('tr');
    single.querySelector('[data-wb-out]').textContent = row?.dataset.describe ?? 'nenhum';
  }
  const many = e.target.closest('[data-wb-count-out]');
  if (many) many.querySelector('[data-wb-count]').textContent = many.dataset.template.replace('{n}', e.detail.length);
});
doc.addEventListener('kl-row-click', (e) => {
  const title = e.target.closest('[data-wb-row-toast]')?.dataset.wbRowToast;
  if (title) window.Kole?.toast({ severity: 'info', title, detail: e.detail });
});
doc.addEventListener('kl-reload', (e) => {
  const to = e.target.closest('[data-wb-reload-to]')?.dataset.wbReloadTo;
  if (to) e.target.closest('[data-wb-states]')?.querySelector(`.kl-choice-option[data-value="${to}"]`)?.click();
});

// /utilities: a GET form — changing a field recalculates on the server (the page keeps its scroll)
doc.addEventListener('change', (e) => {
  const form = e.target.closest?.('form[data-wb-autosubmit]');
  if (!form || e.target.type === 'radio') return;
  try { sessionStorage.setItem('wb-scroll', String(window.scrollY)); } catch {}
  form.requestSubmit();
});
doc.addEventListener('kl-choice', (e) => {
  const form = e.target.closest('form[data-wb-autosubmit]');
  if (!form) return;
  try { sessionStorage.setItem('wb-scroll', String(window.scrollY)); } catch {}
  setTimeout(() => form.requestSubmit());
});
try {
  const y = sessionStorage.getItem('wb-scroll');
  if (y && doc.querySelector('form[data-wb-autosubmit]')) window.scrollTo(0, Number(y));
  sessionStorage.removeItem('wb-scroll');
} catch {}

// /advanced/modals: one dialog swaps to the other, the message dialog filled by the button, links that don't navigate
doc.addEventListener('click', (e) => {
  const swap = e.target.closest?.('[data-wb-swap-dialog]');
  if (swap) {
    window.Kole?.closeDialog(swap.closest('.kl-overlay'));
    window.Kole?.openDialog(swap.dataset.wbSwapDialog);
    return;
  }
  if (e.target.closest?.('a[data-wb-no-nav]')) e.preventDefault();
  const to = e.target.closest?.('[data-wb-recipient]');
  if (to) {
    const box = doc.querySelector('[data-wb-message]');
    const title = box?.querySelector('.kl-dialog-title');
    if (title) {
      title.dataset.wbTemplate ??= title.textContent;
      title.textContent = title.dataset.wbTemplate.replace('{recipient}', to.dataset.wbRecipient);
    }
    const input = doc.getElementById('md-recipient');
    if (input) input.value = to.dataset.wbRecipient;
  }
  const send = e.target.closest?.('[data-wb-send]');
  if (send) {
    const toast = JSON.parse(send.dataset.wbToast);
    toast.detail = toast.detail.replace('{recipient}', doc.getElementById('md-recipient')?.value ?? '');
    window.Kole?.toast(toast);
  }
});

// /advanced/widgets: checked tasks go to "Completed"; quick transfer (person, toast)
doc.addEventListener('change', (e) => {
  const tabs = e.target.closest?.('[data-wb-tasks]');
  if (!tabs || e.target.type !== 'checkbox') return;
  const done = [...tabs.querySelectorAll('input[type=checkbox]:checked')].map((c) => c.value);
  tabs.querySelectorAll('[data-wb-done]').forEach((li) => { li.hidden = !done.includes(li.dataset.wbDone); });
  const none = tabs.querySelector('[data-wb-none]');
  if (none) none.hidden = done.length > 0;
  const tab = tabs.querySelector('[role="tab"][data-value="concluidas"], [role="tab"]:last-of-type');
  let chip = tab?.querySelector('.kl-tabs-pending');
  if (tab && !chip && done.length) {
    chip = doc.createElement('span');
    chip.className = 'kl-tabs-pending';
    tab.append(chip);
  }
  if (chip) {
    chip.hidden = done.length === 0;
    chip.replaceChildren(String(done.length));
    const sr = doc.createElement('span');
    sr.className = 'kl-sr';
    sr.textContent = ` ${done.length === 1 ? tabs.dataset.one : tabs.dataset.other}`;
    chip.append(sr);
  }
});
doc.addEventListener('click', (e) => {
  const box = e.target.closest?.('[data-wb-transfer]');
  if (!box) return;
  const person = e.target.closest('[role="radio"]');
  if (person) {
    box.querySelectorAll('[role="radio"]').forEach((b) => {
      b.setAttribute('aria-checked', String(b === person));
      b.classList.toggle('is-current', b === person);
    });
    const label = box.querySelector('label[for="wb-transfer-account"] .kl-field-label-text, label[for="wb-transfer-account"]');
    if (label) label.textContent = box.dataset.template.replace('{name}', person.dataset.name);
    return;
  }
  if (e.target.closest('[data-wb-transfer-send]')) {
    const name = box.querySelector('[role="radio"][aria-checked="true"]')?.dataset.name ?? '';
    const amount = box.querySelector('[data-kl-currency-field]')?.value || '0,00';
    const toast = JSON.parse(box.dataset.toast);
    toast.detail = toast.detail.replace('{value}', `R$${doc.documentElement.lang === 'en' ? '' : ' '}${amount}`).replace('{name}', name);
    window.Kole?.toast(toast);
  }
});

// /advanced/charts: "replay the animation" draws the block again from its first HTML
const replayStart = new WeakMap();
doc.querySelectorAll('[data-wb-replay-area]').forEach((area) => replayStart.set(area, area.innerHTML));
doc.addEventListener('click', (e) => {
  const area = e.target.closest?.('[data-wb-replay-button]')?.closest('[data-wb-replay]')?.querySelector('[data-wb-replay-area]');
  if (!area) return;
  area.innerHTML = replayStart.get(area);
  window.Kole?.start?.(area);
});

/* ---------- /advanced/calendar (kole-react's CalendarDemo) ---------- */
const calPage = doc.querySelector('[data-wb-calendar-page]');
if (calPage) {
  const T = JSON.parse(calPage.dataset.texts);
  const locale = doc.documentElement.lang || 'pt-BR';
  const DATE = new Intl.DateTimeFormat(locale, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
  const TIME = new Intl.DateTimeFormat(locale, { hour: '2-digit', minute: '2-digit' });
  const template = JSON.parse(calPage.dataset.monthTemplate);
  const stamp = (d, allDay) => (allDay ? isoDay(d) : `${isoDay(d)}T${hhmm(d)}`);
  // the sales schedule of the month the calendar shows
  const monthEvents = (y, m) => template.map((e) => {
    const at = (p) => new Date(y, m, p[0], p[1] ?? 0, p[2] ?? 0);
    return { id: e.id, title: e.title, category: e.category, color: e.color, allDay: e.allDay, start: stamp(at(e.at), e.allDay), end: e.until ? stamp(at(e.until), false) : null };
  });
  doc.addEventListener('kl-period', (e) => {
    if (!e.target.matches('[data-wb-month-events]')) return;
    const a = parseLocal(e.detail.start);
    const b = parseLocal(e.detail.end);
    const middle = new Date((a.getTime() + b.getTime()) / 2);
    const key = `${middle.getFullYear()}-${middle.getMonth()}`;
    if (e.target.dataset.wbMonth === key) return;
    e.target.dataset.wbMonth = key;
    window.Kole.calendar.setEvents(e.target, monthEvents(middle.getFullYear(), middle.getMonth()));
  });
  // "week starts on Monday"
  doc.addEventListener('click', (e) => {
    const btn = e.target.closest?.('[data-wb-week-start]');
    if (!btn) return;
    const on = btn.getAttribute('aria-pressed') !== 'true';
    btn.setAttribute('aria-pressed', String(on));
    btn.classList.toggle('is-pressed', on);
    ['wb-cal-sales', 'wb-cal-week'].forEach((id) => window.Kole.calendar.setWeekStart(doc.getElementById(id), on ? 1 : 0));
  });
  // a click on a day or a time slot: the toast where the app would open its form
  doc.addEventListener('kl-day-click', (e) => {
    const kind = e.target.dataset.wbDayToast;
    if (!kind) return;
    const d = DATE.format(parseLocal(e.detail.date));
    window.Kole.toast(kind === 'day' ? { severity: 'info', title: T.day, detail: d } : { severity: 'info', title: T.newEvent, detail: T.create.replace('{value}', d) });
  });
  doc.addEventListener('kl-time-click', (e) => {
    if (e.target.closest('[data-wb-schedule]')) return;
    const d = parseLocal(e.detail.date);
    window.Kole.toast({ severity: 'info', title: T.newEvent, detail: T.create2.replace('{value}', DATE.format(d)).replace('{value2}', TIME.format(d)) });
  });
  // an event outside the editable schedule: its details
  doc.addEventListener('kl-event-click', (e) => {
    if (e.target.closest('[data-wb-schedule]')) return;
    const ev = e.detail;
    const dlg = doc.getElementById('wb-event-details');
    const s = parseLocal(ev.start);
    const f = ev.end ? parseLocal(ev.end) : null;
    dlg.querySelector('.kl-dialog-title').textContent = ev.title;
    dlg.querySelector('[data-wb-ev="date"]').textContent = DATE.format(s);
    dlg.querySelector('[data-wb-ev="time"]').textContent = ev.allDay ? T.allDay : `${TIME.format(s)}${f ? ` ${T.until} ${TIME.format(f)}` : ''}`;
    dlg.querySelector('[data-wb-ev="category"]').textContent = ev.category ?? '';
    window.Kole.openDialog('wb-event-details');
  });
  // the editable schedule starts with the page's events and series
  const seedBox = doc.querySelector('[data-wb-schedule-seed]');
  if (seedBox) {
    const seed = JSON.parse(seedBox.dataset.wbScheduleSeed);
    const real = (e) => ({ ...e, start: parseLocal(e.start), end: e.end ? parseLocal(e.end) : undefined });
    schedule.standalone = seed.standalone.map(real);
    schedule.series = seed.series.map((s) => ({ base: real(s.base), rule: s.rule, exceptions: [] }));
    refresh(seedBox.querySelector('[data-kl-calendar]'));
  }
  // mini calendar dots: days with a visit, delivery, call or meeting around the month it shows (not the financial ones)
  const mini = doc.querySelector('[data-wb-mini]');
  let miniMonth = new Date();
  const paintMini = () => {
    if (!mini) return;
    const start = new Date(miniMonth.getFullYear(), miniMonth.getMonth() - 1, 20);
    const end = new Date(miniMonth.getFullYear(), miniMonth.getMonth() + 1, 15);
    const plainEv = (e) => ({ ...e, start: e.allDay ? isoDay(e.start) : `${isoDay(e.start)}T${hhmm(e.start)}`, end: e.end ? `${isoDay(e.end)}T${hhmm(e.end)}` : null });
    const all = [
      ...schedule.series.flatMap((s) => window.Kole.calendar.expandRecurrence(plainEv(s.base), { ...s.rule, exceptions: s.exceptions.map(isoDay) }, { start: isoDay(start), end: isoDay(end) })),
      ...schedule.standalone.map(plainEv),
    ];
    window.Kole.calendar.setChecked(mini, all.filter((e) => e.category !== mini.dataset.skip).map((e) => e.start.slice(0, 10)));
  };
  paintMini();
  doc.addEventListener('kl-mini-month', (e) => {
    if (e.target !== mini) return;
    miniMonth = parseLocal(e.detail.month);
    paintMini();
  });
  doc.addEventListener('kl-event-change', () => setTimeout(paintMini));
  doc.addEventListener('submit', (e) => e.target.matches?.('[data-wb-event-form]') && setTimeout(paintMini));
  doc.addEventListener('click', (e) => e.target.closest?.('[data-wb-event-delete]') && setTimeout(paintMini));
  // dragging: a standalone event moves; an occurrence of a series leaves the series (exception) and becomes standalone
  doc.addEventListener('kl-event-change', (e) => {
    if (!e.target.closest('[data-wb-schedule]')) return;
    const { event: ev, start, end } = e.detail;
    const next = { start: parseLocal(start), end: end ? parseLocal(end) : undefined };
    if (ev.series != null) {
      const s = schedule.series.find((x) => String(x.base.id) === String(ev.series));
      if (s) s.exceptions.push(parseLocal(ev.start));
      const base = s?.base ?? {};
      schedule.standalone.push({ ...base, ...next, id: `${ev.id}-avulso`, allDay: !!ev.allDay });
      window.Kole.toast({ severity: 'info', title: T.only, detail: T.onlyDetail.replace('{title}', ev.title) });
    } else {
      schedule.standalone = schedule.standalone.map((x) => (String(x.id) === String(ev.id) ? { ...x, ...next } : x));
    }
    refresh(e.target);
  });
}

/* ---------- /advanced/chats: simulated conversation (no network), like kole-react's useSimulatedChat ---------- */
const sims = new WeakMap();
const simOf = (chat) => {
  if (!sims.has(chat)) sims.set(chat, { cfg: JSON.parse(chat.dataset.wbSim), next: 0, failed: false, timer: 0, answer: null });
  return sims.get(chat);
};
// a fresh copy of the sources box (new ids, so each one opens on its own)
const sourcesCopy = () => {
  const tpl = doc.querySelector('template[data-wb-sources]');
  if (!tpl) return null;
  const node = tpl.content.firstElementChild.cloneNode(true);
  const suffix = Math.random().toString(36).slice(2, 8);
  node.querySelectorAll('[id]').forEach((el) => { el.id = `${el.id}-${suffix}`; });
  node.querySelectorAll('[aria-controls]').forEach((el) => el.setAttribute('aria-controls', `${el.getAttribute('aria-controls')}-${suffix}`));
  return node;
};
const simInput = (chat) => chat.querySelector('[data-kl-message-input]');
function simStream(chat, msgEl, answer) {
  const s = simOf(chat);
  const words = answer.text.split(/(?<=\s)/);
  let i = 0;
  window.Kole.chat.setGenerating(simInput(chat), true);
  s.answer = msgEl;
  // the three dots show for an instant before the text
  s.timer = setTimeout(() => {
    s.timer = setInterval(() => {
      i += 1 + Math.floor(Math.random() * 3);
      if (i < words.length) {
        s.answer = window.Kole.chat.update(s.answer, { text: words.slice(0, i).join('') });
        return;
      }
      clearInterval(s.timer);
      s.answer = window.Kole.chat.update(s.answer, { text: answer.text, state: 'done', copyable: true, footer: answer.sources ? sourcesCopy() : null });
      if (answer.sources) window.Kole.start?.(s.answer);
      s.answer = null;
      window.Kole.chat.setGenerating(simInput(chat), false);
    }, 60);
  }, 700);
}
function simRespond(chat, msgEl) {
  const s = simOf(chat);
  if (chat.hasAttribute('data-wb-fail') && !s.failed) {
    s.failed = true;
    window.Kole.chat.setGenerating(simInput(chat), true);
    s.answer = msgEl;
    s.timer = setTimeout(() => {
      window.Kole.chat.update(s.answer, { state: 'error', error: s.cfg.failText, retry: true });
      s.answer = null;
      window.Kole.chat.setGenerating(simInput(chat), false);
    }, 1200);
    return;
  }
  simStream(chat, msgEl, s.cfg.answers[s.next++ % s.cfg.answers.length]);
}
doc.addEventListener('kl-send', (e) => {
  const chat = e.target.closest('[data-kl-chat][data-wb-sim]');
  if (!chat) return;
  const s = simOf(chat);
  const user = window.Kole.chat.add(chat, { author: 'user', name: s.cfg.you, text: e.detail, state: 'sending', time: new Date() });
  setTimeout(() => window.Kole.chat.update(user, { state: 'done' }), 400);
  const answer = window.Kole.chat.add(chat, { author: 'assistant', name: s.cfg.assistant, avatar: true, state: 'generating', time: new Date() });
  simRespond(chat, answer);
});
doc.addEventListener('kl-stop', (e) => {
  const chat = e.target.closest('[data-kl-chat][data-wb-sim]');
  if (!chat) return;
  const s = simOf(chat);
  clearTimeout(s.timer);
  clearInterval(s.timer);
  if (s.answer) window.Kole.chat.update(s.answer, { state: 'done', copyable: true });
  s.answer = null;
  window.Kole.chat.add(chat, { author: 'system', text: s.cfg.stopped });
  window.Kole.chat.setGenerating(simInput(chat), false);
});
doc.addEventListener('kl-retry', (e) => {
  const chat = e.target.closest('[data-kl-chat][data-wb-sim]');
  if (!chat) return;
  simRespond(chat, window.Kole.chat.update(e.target, { state: 'generating', text: '', error: null, retry: false }));
});

/* ---------- /advanced/assistant ---------- */
const aiInput = doc.querySelector('[data-wb-ai-input]');
if (aiInput) {
  // "+" menu: attach a file or turn a tool on/off (hidden inputs tools[] + a chip each)
  const paintTools = () => {
    const menu = aiInput.querySelector('[data-wb-ai-tools]');
    const on = [...aiInput.querySelectorAll('[data-wb-ai-tool-inputs] input')].map((i) => i.value);
    menu.querySelectorAll('[role="menuitem"][data-id]').forEach((it) => {
      if (it.dataset.id === 'anexar') return;
      it.classList.toggle('is-active', on.includes(it.dataset.id));
      it.toggleAttribute('aria-current', on.includes(it.dataset.id));
    });
    const chips = aiInput.querySelector('[data-wb-ai-chips]');
    const tpl = aiInput.querySelector('template[data-wb-ai-chip]');
    chips.replaceChildren(...on.map((id) => {
      const chip = tpl.content.firstElementChild.cloneNode(true);
      chip.querySelector('.kl-chip-label').textContent = JSON.parse(aiInput.querySelector('[data-wb-ai-tool-inputs]').dataset.names)[id];
      const x = doc.createElement('button');
      x.type = 'button';
      x.className = 'kl-chip-remove';
      x.innerHTML = '&times;';
      x.setAttribute('aria-label', '×');
      x.dataset.wbAiTool = id;
      chip.append(x);
      return chip;
    }));
  };
  const toggleTool = (id) => {
    const box = aiInput.querySelector('[data-wb-ai-tool-inputs]');
    const found = box.querySelector(`input[value="${id}"]`);
    if (found) found.remove();
    else box.insertAdjacentHTML('beforeend', `<input type="hidden" name="tools[]" value="${id}">`);
    paintTools();
  };
  doc.addEventListener('kl-select', (e) => {
    if (e.target.closest('[data-wb-ai-tools]')) {
      if (e.detail === 'anexar') aiInput.querySelector('[data-kl-mi-files]')?.click();
      else toggleTool(e.detail);
    }
    const mode = e.target.closest('[data-wb-ai-mode]');
    if (mode) {
      aiInput.querySelector('[data-wb-ai-mode-value]').value = e.detail;
      const item = mode.querySelector(`[data-id="${e.detail}"]`);
      mode.querySelectorAll('[role="menuitem"]').forEach((it) => {
        it.classList.toggle('is-active', it === item);
        it.toggleAttribute('aria-current', it === item);
      });
      const label = mode.querySelector('[data-kl-dropdown-trigger]');
      const text = [...label.childNodes].find((n) => n.nodeType === 3 && n.nodeValue.trim());
      if (text) text.nodeValue = item.querySelector('.kl-dropdown-label').textContent;
    }
  });
  doc.addEventListener('click', (e) => {
    const x = e.target.closest?.('[data-wb-ai-tool]');
    if (x) toggleTool(x.dataset.wbAiTool);
  });
  // a suggestion of the welcome screen is sent right away
  doc.addEventListener('kl-suggestion', (e) => {
    if (!e.target.closest('[data-wb-ai]')) return;
    setTimeout(() => aiInput.requestSubmit?.());
  });
  // the newest answer "arrives" block by block (in the app it would come by streaming); Stop interrupts it
  const fresh = doc.querySelector('[data-wb-fresh="true"]');
  if (fresh) {
    const content = fresh.querySelector('[data-kl-message-content]');
    const blocks = [...(content?.children ?? [])];
    const others = [...fresh.querySelectorAll('.kl-message-footer, .kl-message-actions')];
    blocks.forEach((b) => { b.hidden = true; });
    others.forEach((o) => { o.hidden = true; });
    fresh.classList.add('is-generating');
    const dots = doc.createElement('span');
    dots.className = 'kl-message-typing';
    dots.innerHTML = '<span aria-hidden="true"></span><span aria-hidden="true"></span><span aria-hidden="true"></span>';
    content?.before(dots);
    window.Kole?.chat.setGenerating(aiInput, true);
    const timers = [];
    const finish = () => {
      timers.forEach(clearTimeout);
      dots.remove();
      fresh.classList.remove('is-generating');
      others.forEach((o) => { o.hidden = false; });
      window.Kole?.chat.setGenerating(aiInput, false);
    };
    let n = 0;
    const step = () => {
      dots.remove();
      if (blocks[n]) blocks[n].hidden = false;
      n++;
      if (n >= blocks.length) finish();
      else timers.push(setTimeout(step, 260));
    };
    timers.push(setTimeout(step, 800));
    doc.addEventListener('kl-stop', (e) => {
      if (e.target.closest('[data-wb-ai-input]')) finish();
    });
  }
}

/* ---------- /apps/kanban ---------- */
// boards list: the search hides the boards that don't match
doc.addEventListener('input', (e) => {
  if (!e.target.closest?.('[data-wb-board-q]')) return;
  const page = e.target.closest('[data-wb-board-search]');
  const q = (e.target.value ?? '').normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase().trim();
  page.querySelectorAll('[data-wb-board-section]').forEach((sec) => {
    let shown = 0;
    sec.querySelectorAll('[data-wb-search]').forEach((card) => {
      const ok = !q || card.dataset.wbSearch.includes(q);
      (card.closest('.kl-card-list > *') ?? card).hidden = !ok;
      if (ok) shown++;
    });
    if (sec.dataset.wbBoardSection === 'favorites') sec.hidden = shown === 0;
    const none = sec.querySelector('[data-wb-board-none]');
    if (none) {
      none.hidden = shown > 0;
      sec.querySelector('.kl-card-list-list').hidden = shown === 0;
    }
  });
});
const kanbanPage = doc.querySelector('[data-wb-kanban-board]');
if (kanbanPage) {
  // "Clear" shows while a filter is on
  const filters = doc.getElementById('wb-kanban-filters');
  const paintClear = () => {
    if (!filters) return;
    const on = [...filters.querySelectorAll('[data-kl-filter="text"]')].some((i) => i.value.trim())
      || [...filters.querySelectorAll('select[data-kl-filter]')].some((s) => [...s.selectedOptions].some((o) => o.value));
    filters.querySelector('[data-wb-filter-clear]').hidden = !on;
  };
  filters?.addEventListener('input', paintClear);
  filters?.addEventListener('change', paintClear);
  doc.addEventListener('click', (e) => {
    if (!e.target.closest?.('[data-wb-filter-clear]')) return;
    filters.querySelectorAll('[data-kl-filter="text"]').forEach((i) => { i.value = ''; });
    filters.querySelectorAll('select[data-kl-filter]').forEach((s) => {
      [...s.options].forEach((o) => { o.selected = false; });
      s.dispatchEvent(new Event('change', { bubbles: true }));
    });
    filters.querySelector('[data-kl-filter="text"]')?.dispatchEvent(new Event('input', { bubbles: true }));
    paintClear();
  });
  // a card moved to another column / the columns' order: a notice (the server already saved it)
  doc.addEventListener('kl-drop', (e) => {
    if (!e.target.closest('[data-wb-kanban-board]') || e.detail.from.column === e.detail.to.column) return;
    const item = e.target.querySelector(`[data-board-item="${CSS.escape(e.detail.item)}"]`);
    const col = e.target.querySelector(`[data-board-column="${CSS.escape(e.detail.to.column)}"]`);
    window.Kole?.toast({ severity: 'info', title: kanbanPage.dataset.moved.replace('{title}', item?.dataset.name ?? '').replace('{title2}', col?.dataset.title ?? '') });
  });
  doc.addEventListener('kl-column-drop', (e) => {
    if (e.target.closest('[data-wb-kanban-board]')) window.Kole?.toast({ severity: 'info', title: kanbanPage.dataset.columnSaved });
  });
}
// the card's dialog: closing it goes back to the board; quick due dates; Enter adds the subtask
const cardDialog = doc.getElementById('wb-card');
if (cardDialog) {
  new MutationObserver(() => {
    if (cardDialog.hidden) window.location.href = cardDialog.dataset.wbCloseTo;
  }).observe(cardDialog, { attributes: true, attributeFilter: ['hidden'] });
  doc.addEventListener('click', (e) => {
    const due = e.target.closest?.('[data-wb-due]');
    if (!due) return;
    const field = doc.getElementById('wb-card-due');
    field.value = due.dataset.wbDue;
    field.dispatchEvent(new Event('change', { bubbles: true }));
  });
  doc.addEventListener('keydown', (e) => {
    const field = e.target.closest?.('[data-wb-enter-submit]');
    if (!field || e.key !== 'Enter') return;
    e.preventDefault();
    field.form?.querySelector(`button[name="${field.dataset.wbEnterSubmit}"]`)?.click();
  });
}
// the card dialog: "Add" and "Comment" only with text (like kole-react)
if (cardDialog) {
  const pairs = [['new_subtask', 'add_subtask'], ['comment', 'add_comment']];
  const paintPairs = () => pairs.forEach(([field, button]) => {
    const f = cardDialog.querySelector(`[name="${field}"]`);
    const b = cardDialog.querySelector(`button[name="${button}"]`);
    if (f && b) b.disabled = !f.value.trim();
  });
  cardDialog.addEventListener('input', paintPairs);
  paintPairs();
}

/* ---------- /apps/tasks ---------- */
const tasksPage = doc.querySelector('[data-wb-tasks-page]');
if (tasksPage) {
  // the search filters the rows in the page
  doc.addEventListener('input', (e) => {
    if (!e.target.closest?.('[data-wb-task-search]')) return;
    const q = e.target.value.normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase().trim();
    tasksPage.querySelectorAll('[data-board-item], .kl-task').forEach((row) => {
      const title = (row.querySelector('.kl-task-title')?.textContent ?? row.textContent).normalize('NFD').replace(/[\u0300-\u036f]/g, '').toLowerCase();
      row.hidden = !!q && !title.includes(q);
    });
  });
  // "Add" only with text
  const newTitle = tasksPage.querySelector('[data-wb-needs-text]');
  newTitle?.addEventListener('input', () => { newTitle.form.querySelector('button[type=submit]').disabled = !newTitle.value.trim(); });
  doc.addEventListener('kl-complete', (e) => {
    if (e.target.closest('[data-wb-tasks-page]')) window.Kole?.toast({ severity: 'success', title: e.detail.done ? tasksPage.dataset.completed : tasksPage.dataset.reopened });
  });
  doc.addEventListener('kl-drop', (e) => {
    if (e.target.closest('[data-wb-tasks-page]')) window.Kole?.toast({ severity: 'info', title: tasksPage.dataset.order });
  });
}
const taskPanel = doc.getElementById('wb-task');
if (taskPanel) {
  new MutationObserver(() => {
    if (taskPanel.hidden) window.location.href = taskPanel.dataset.wbCloseTo;
  }).observe(taskPanel, { attributes: true, attributeFilter: ['hidden'] });
  doc.addEventListener('click', (e) => {
    const due = e.target.closest?.('[data-wb-task-due]');
    if (!due) return;
    const field = doc.getElementById('wb-task-due');
    field.value = due.dataset.wbTaskDue;
    field.dispatchEvent(new Event('change', { bubbles: true }));
  });
}

/* ---------- template site: monthly/yearly prices and the support chat (canned answers) ---------- */
doc.addEventListener('kl-tab', (e) => {
  if (e.target.id !== 'wb-billing') return;
  doc.querySelectorAll('[data-wb-billing]').forEach((grid) => { grid.hidden = grid.dataset.wbBilling !== e.detail; });
});
const siteSupport = doc.querySelector('[data-wb-site-support]');
if (siteSupport) {
  const cfg = JSON.parse(siteSupport.dataset.wbSiteSupport);
  const chat = siteSupport.querySelector('[data-kl-chat]');
  const input = chat.querySelector('[data-kl-message-input]');
  const answer = (text) => {
    const t = text.toLowerCase();
    if (['plano', 'preço', 'valor', 'plan', 'price'].some((w) => t.includes(w))) return { text: cfg.answers.plans };
    if (['suporte', 'falar', 'telefone', 'support', 'reach', 'phone'].some((w) => t.includes(w))) return { text: cfg.answers.support };
    if (['nota', 'invoice'].some((w) => t.includes(w))) return { text: cfg.answers.invoice };
    return { text: cfg.answers.human, human: true };
  };
  const send = (text) => {
    window.Kole.chat.add(chat, { author: 'user', text, time: new Date() });
    const reply = window.Kole.chat.add(chat, { author: 'assistant', name: cfg.name, state: 'generating', time: new Date() });
    window.Kole.chat.setGenerating(input, true);
    setTimeout(() => {
      const r = answer(text);
      const done = window.Kole.chat.update(reply, { text: r.text, state: 'done' });
      window.Kole.chat.setGenerating(input, false);
      if (r.human) {
        const actions = doc.createElement('div');
        actions.className = 'kl-message-actions';
        actions.append(doc.querySelector('[data-wb-site-contact]').content.cloneNode(true));
        done.querySelector('.kl-message-column')?.append(actions);
      }
    }, 900);
  };
  siteSupport.addEventListener('kl-send', (e) => send(e.detail));
  siteSupport.addEventListener('kl-suggestion', (e) => {
    const field = chat.querySelector('[data-kl-mi-text]');
    if (field) field.value = '';
    send(e.detail);
  });
}

/* ---------- finance: the transaction editor, the chart slice and the space switcher ---------- */
const finEntry = doc.querySelector('[data-wb-fin-entry]');
if (finEntry) {
  // closing the editor goes back to the screen without ?edit / ?new
  const finOverlay = finEntry.closest('.kl-overlay');
  new MutationObserver(() => {
    if (finOverlay.hidden) window.location.href = finEntry.dataset.wbCloseTo;
  }).observe(finOverlay, { attributes: true, attributeFilter: ['hidden'] });
  const form = finEntry.querySelector('#fin-entry-form');
  const icons = form.querySelector('[data-wb-fin-icons]');
  const current = () => ({
    type: form.querySelector('input[name=type]')?.value || 'expense',
    repeat: form.querySelector('input[name=repeat]')?.value || 'none',
    paid: form.querySelector('input[name=paid][type=checkbox]')?.checked ? '1' : '0',
  });
  // what depends on the type, the repetition or "already paid": only the visible fields are sent
  const apply = () => {
    const s = current();
    form.querySelectorAll('[data-wb-fin-if]').forEach((el) => {
      const [key, values] = el.dataset.wbFinIf.split('=');
      const on = values.split('|').includes(s[key]);
      el.hidden = !on;
      el.querySelectorAll('input, select, textarea').forEach((i) => {
        i.disabled = !on;
        // a hidden required field doesn't block saving
        if (i.required || i.dataset.wbRequired) {
          i.dataset.wbRequired = '1';
          i.required = on;
        }
      });
    });
    form.querySelectorAll('[data-wb-fin-label]').forEach((el) => {
      const { key, map } = JSON.parse(el.dataset.wbFinLabel);
      const label = el.querySelector('.kl-field-label-text, .kl-check-label');
      if (label) label.textContent = map[s[key]] ?? map['*'];
    });
    const icon = icons?.content.querySelector(`[data-icon="${s.type}"]`);
    const tile = finEntry.querySelector('.kl-dialog-icon');
    if (icon && tile) tile.innerHTML = icon.innerHTML;
  };
  form.addEventListener('kl-choice', (e) => {
    // an income starts not received (kole-react's TransactionDialog)
    if (e.target.querySelector('input[name=type]') && e.detail === 'income') {
      const paid = form.querySelector('input[name=paid][type=checkbox]');
      if (paid) paid.checked = false;
    }
    apply();
  });
  form.addEventListener('change', apply);
  apply();
}
// donut "expenses by category": the slice opens the transactions of that category
doc.addEventListener('kl-slice', (e) => {
  const base = e.target.closest('[data-wb-fin-slices]')?.dataset.wbFinSlices;
  if (base && e.detail?.id) window.location.href = `${base}?category=${encodeURIComponent(e.detail.id)}`;
});
// "Add company": registering a company would be another screen
doc.addEventListener('kl-select', (e) => {
  const sw = e.target.closest?.('[data-wb-fin-space]');
  if (sw && e.detail === 'novo') window.Kole?.toast({ severity: 'info', title: sw.dataset.wbTitle, detail: sw.dataset.wbDetail });
});
// transactions: the selection bar (count, sum, "mark as paid" only with something pending) and its forms
const finSelection = doc.querySelector('[data-wb-fin-selection]');
if (finSelection) {
  const table = doc.querySelector('[data-wb-fin-table]');
  const money = (v) => {
    const text = new Intl.NumberFormat(doc.documentElement.lang || 'pt-BR', { style: 'currency', currency: 'BRL' }).format(Math.abs(v));
    return Math.round(Math.abs(v) * 100) === 0 ? text : `${v < 0 ? '−' : '+'}${text}`;
  };
  const paint = (ids) => {
    const rows = ids.map((id) => table.querySelector(`[data-kl-table-select][value="${CSS.escape(id)}"]`)?.closest('tr')).filter(Boolean);
    finSelection.hidden = !rows.length;
    finSelection.querySelector('[data-wb-fin-count]').textContent = rows.length;
    const total = rows.reduce((s, r) => s + Math.round(Number(r.dataset.wbFinValue) * 100), 0) / 100;
    const m = finSelection.querySelector('[data-wb-fin-total]');
    m.querySelector('.kl-money-value').textContent = money(total);
    m.classList.toggle('kl-money--income', total > 0);
    m.classList.toggle('kl-money--expense', total < 0);
    finSelection.querySelector('[data-wb-fin-pay]').disabled = rows.every((r) => r.dataset.wbFinPaid === '1');
    finSelection.querySelectorAll('form[data-wb-fin-ids]').forEach((form) => {
      form.querySelectorAll('input[name="ids[]"]').forEach((i) => i.remove());
      ids.forEach((id) => {
        const input = doc.createElement('input');
        input.type = 'hidden';
        input.name = 'ids[]';
        input.value = id;
        form.append(input);
      });
    });
    const del = finSelection.querySelector('[data-wb-fin-delete]');
    del.dataset.klConfirmTitle = rows.length === 1 ? del.dataset.wbOne : del.dataset.wbMany.replace('__n__', rows.length);
  };
  table?.addEventListener('kl-selection', (e) => paint(e.detail));
  finSelection.querySelector('[data-wb-fin-deselect]').addEventListener('click', () => {
    table.querySelectorAll('[data-kl-table-select], [data-kl-table-select-all]').forEach((b) => { b.checked = false; });
    table.querySelectorAll('tr.is-selected').forEach((r) => r.classList.remove('is-selected'));
    paint([]);
  });
}
// a button whose screen isn't part of the demo: an info notice explains what it would do
doc.addEventListener('click', (e) => {
  const b = e.target.closest?.('[data-wb-info]');
  if (b) window.Kole?.toast({ severity: b.dataset.wbInfoSeverity || 'info', title: b.dataset.wbInfo, detail: b.dataset.wbInfoDetail });
});
// finance goals: the dialog goes back to the list when closed; the menu's "Delete" submits its (confirmed) form;
// "Save money" only with an amount
const finGoal = doc.querySelector('[data-wb-fin-goal]');
if (finGoal) {
  const overlay = finGoal.closest('.kl-overlay');
  new MutationObserver(() => {
    if (overlay.hidden) window.location.href = finGoal.dataset.wbCloseTo;
  }).observe(overlay, { attributes: true, attributeFilter: ['hidden'] });
}
doc.addEventListener('click', (e) => {
  const item = e.target.closest?.('[data-wb-submit]');
  if (item) doc.getElementById(item.dataset.wbSubmit)?.requestSubmit();
});
doc.addEventListener('input', (e) => {
  const form = e.target.closest?.('form[data-wb-needs-value]');
  if (form) form.querySelector('button[type=submit]').disabled = !e.target.value.replace(/[^\d]/g, '').replace(/^0+/, '');
});
// finance report: each group opens its lines; "Expand all" / "Collapse all"
const finReport = doc.querySelector('[data-wb-fin-report]');
if (finReport) {
  const groups = [...finReport.querySelectorAll('[data-wb-fin-group]')];
  const all = finReport.querySelector('[data-wb-fin-all]');
  const setOpen = (b, on) => {
    b.setAttribute('aria-expanded', String(on));
    b.querySelector('svg').outerHTML = finReport.querySelector(`template[data-wb-icon="${on ? 'down' : 'right'}"]`).innerHTML;
    finReport.querySelectorAll(`[data-wb-fin-child="${b.dataset.wbFinGroup}"]`).forEach((tr) => { tr.hidden = !on; });
  };
  const paintAll = () => {
    const open = groups.every((b) => b.getAttribute('aria-expanded') === 'true');
    all.querySelector('.kl-btn-label').textContent = open ? all.dataset.wbClose : all.dataset.wbOpen;
    const icon = all.querySelector('svg');
    if (icon) icon.outerHTML = open ? '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="m11 17-5-5 5-5"/><path d="m18 17-5-5 5-5"/></svg>' : '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="m6 17 5-5-5-5"/><path d="m13 17 5-5-5-5"/></svg>';
  };
  groups.forEach((b) => b.addEventListener('click', () => { setOpen(b, b.getAttribute('aria-expanded') !== 'true'); paintAll(); }));
  all.addEventListener('click', () => {
    const open = groups.every((b) => b.getAttribute('aria-expanded') === 'true');
    groups.forEach((b) => setOpen(b, !open));
    paintAll();
  });
}

/* ---------- VideoPlayer "Lesson" example: the end of the video marks the lesson as watched ---------- */
doc.addEventListener('kl-video-ended', (e) => {
  const lesson = e.target instanceof Element ? e.target.closest('[data-demo-lesson]') : null;
  if (!lesson) return;
  lesson.querySelectorAll('[data-demo-lesson-status]').forEach((s) => (s.hidden = s.getAttribute('data-demo-lesson-status') !== 'done'));
  const next = lesson.querySelector('[data-demo-lesson-next]');
  if (next) next.disabled = false;
});

/* ---------- [data-wb-post="url"] (+ data-wb-fields='{"k":"v"}'): a menu item that POSTs, like a form ----------
   (a dropdown item is a button outside any form; data-kl-confirm asks first: kole.js prevents the
   click until the answer, then clicks again) */
doc.addEventListener('click', (e) => {
  const el = e.target.closest?.('[data-wb-post]');
  if (!el || e.defaultPrevented) return;
  e.preventDefault();
  const form = doc.createElement('form');
  form.method = 'POST';
  form.action = el.getAttribute('data-wb-post');
  const fields = { _token: doc.querySelector('meta[name="csrf-token"]')?.content ?? '', ...JSON.parse(el.getAttribute('data-wb-fields') || '{}') };
  for (const [k, v] of Object.entries(fields)) {
    const input = doc.createElement('input');
    input.type = 'hidden';
    input.name = k;
    input.value = String(v);
    form.append(input);
  }
  doc.body.append(form);
  form.submit();
});

/* ---------- CLMS lesson: hide/show the lesson list (remembered in the browser, as in kole-react) ---------- */
function paintLessonList(btn, open) {
  const layout = btn.closest('[data-wb-lesson-layout]');
  const side = layout?.querySelector('#' + btn.getAttribute('aria-controls'));
  if (!layout || !side) return;
  layout.classList.toggle('is-wide', !open);
  side.hidden = !open;
  btn.setAttribute('aria-expanded', String(open));
  const label = btn.querySelector('.kl-btn-label');
  if (label) label.textContent = btn.getAttribute(open ? 'data-hide' : 'data-show');
}
doc.querySelectorAll('[data-wb-lesson-toggle]').forEach((btn) => paintLessonList(btn, localStorage.getItem('clms-lesson-list') !== 'hidden'));
doc.addEventListener('click', (e) => {
  const btn = e.target.closest?.('[data-wb-lesson-toggle]');
  if (!btn) return;
  const open = btn.getAttribute('aria-expanded') !== 'true';
  localStorage.setItem('clms-lesson-list', open ? 'open' : 'hidden');
  paintLessonList(btn, open);
});

/* ---------- CLMS lesson: the video ended → the server marks it as watched ---------- */
doc.addEventListener('kl-video-ended', (e) => {
  const box = e.target instanceof Element ? e.target.closest('[data-wb-video-done]') : null;
  if (!box) return;
  const form = doc.createElement('form');
  form.method = 'POST';
  form.action = box.getAttribute('data-wb-video-done');
  const token = doc.createElement('input');
  token.type = 'hidden';
  token.name = '_token';
  token.value = doc.querySelector('meta[name="csrf-token"]')?.content ?? '';
  form.append(token);
  doc.body.append(form);
  form.submit();
});

/* ---------- CLMS certificate data: the preview follows the name as it is typed ---------- */
doc.addEventListener('input', (e) => {
  const input = e.target.closest?.('[data-wb-cert-name]') ?? (e.target.matches?.('input') && e.target.closest('[data-wb-cert-name]'));
  if (!input) return;
  const p = doc.querySelector('[data-wb-cert-text]');
  if (p) p.textContent = p.getAttribute('data-wb-cert-text').replace('{name}', input.value.trim() || '—');
});

/* ---------- CLMS permissions: count the pending changes; Save and Discard only with changes ---------- */
doc.querySelectorAll('form[data-wb-perms]').forEach((form) => {
  const cells = () => [...form.querySelectorAll('input[type=checkbox][data-kl-perm-role]')];
  const saved = new Map(cells().map((c) => [c, c.checked]));
  const count = doc.querySelector('[data-wb-perm-count]');
  const paint = () => {
    const n = cells().filter((c) => c.checked !== saved.get(c)).length;
    if (count) {
      count.textContent = count.getAttribute('data-wb-perm-count').replace('{n}', String(n));
      count.hidden = n === 0;
    }
    doc.querySelectorAll('[data-wb-perm-save], [data-wb-perm-discard]').forEach((b) => (b.disabled = n === 0));
  };
  form.addEventListener('change', () => setTimeout(paint));
  // discard: back to what was saved (the groups' checkboxes follow their permissions again)
  doc.querySelector('[data-wb-perm-discard]')?.addEventListener('click', () => {
    form.reset();
    cells().forEach((c) => c.dispatchEvent(new Event('change', { bubbles: true })));
  });
});

/* ---------- CLMS course editor: drag a module or a lesson by its handle; the server keeps the new order ----------
   (same marks as kole-react's AdminCourse: is-dragging, is-drop-before/after on the module or the row) */
function postMove(root, fields) {
  const form = doc.createElement('form');
  form.method = 'POST';
  form.action = root.getAttribute('data-move');
  for (const [k, v] of Object.entries({ _token: doc.querySelector('meta[name="csrf-token"]')?.content ?? '', ...fields })) {
    const input = doc.createElement('input');
    input.type = 'hidden';
    input.name = k;
    input.value = String(v);
    form.append(input);
  }
  doc.body.append(form);
  form.submit();
}
doc.querySelectorAll('[data-wb-course]').forEach((root) => {
  let drag = null; // { type: 'module', from } · { type: 'lesson', mi, li }
  let marked = null;
  const mark = (el, cls) => {
    marked?.classList.remove('is-drop-before', 'is-drop-after');
    marked = el;
    if (el && cls) el.classList.add(cls);
  };
  const end = () => {
    root.querySelectorAll('.clms-module.is-dragging').forEach((m) => m.classList.remove('is-dragging'));
    mark(null);
    drag = null;
  };
  /** Where a lesson lands: before or after the row under the pointer; past the rows (or an empty table), at the end. */
  const lessonTarget = (e, zone) => {
    const rows = [...zone.querySelectorAll('tbody tr')].filter((tr) => !tr.querySelector('.kl-empty'));
    const tr = e.target.closest('tbody tr');
    if (!tr || !rows.includes(tr)) return { index: rows.length, tr: null, after: true };
    const r = tr.getBoundingClientRect();
    const after = e.clientY > r.top + r.height / 2;
    return { index: rows.indexOf(tr) + (after ? 1 : 0), tr, after };
  };

  root.addEventListener('dragstart', (e) => {
    const mh = e.target.closest?.('[data-wb-drag-module]');
    const lh = e.target.closest?.('[data-wb-drag-lesson]');
    if (lh) {
      const [mi, li] = lh.getAttribute('data-wb-drag-lesson').split(':').map(Number);
      drag = { type: 'lesson', mi, li };
      e.dataTransfer.setDragImage(lh.closest('tr'), 24, 20);
    } else if (mh) {
      drag = { type: 'module', from: Number(mh.getAttribute('data-wb-drag-module')) };
      const card = mh.closest('.clms-module');
      card.classList.add('is-dragging');
      e.dataTransfer.setDragImage(card, 24, 24);
    } else return;
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', JSON.stringify(drag));
  });
  root.addEventListener('dragend', end);
  root.addEventListener('dragover', (e) => {
    if (!drag) return;
    if (drag.type === 'lesson') {
      const zone = e.target.closest('[data-wb-lesson-drop]');
      if (!zone) return;
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      const t = lessonTarget(e, zone);
      mark(t.tr, t.after ? 'is-drop-after' : 'is-drop-before');
    } else {
      const mod = e.target.closest('[data-wb-module]');
      if (!mod) return;
      e.preventDefault();
      e.dataTransfer.dropEffect = 'move';
      const to = Number(mod.getAttribute('data-wb-module'));
      mark(to === drag.from ? null : mod, drag.from < to ? 'is-drop-after' : 'is-drop-before');
    }
  });
  root.addEventListener('drop', (e) => {
    if (!drag) return;
    e.preventDefault();
    const d = drag;
    if (d.type === 'lesson') {
      const zone = e.target.closest('[data-wb-lesson-drop]');
      if (zone) postMove(root, { type: 'lesson', from: `${d.mi}:${d.li}`, to: `${zone.getAttribute('data-wb-lesson-drop')}:${lessonTarget(e, zone).index}` });
    } else {
      const mod = e.target.closest('[data-wb-module]');
      const to = mod ? Number(mod.getAttribute('data-wb-module')) : d.from;
      if (to !== d.from) postMove(root, { type: 'module', from: d.from, to });
    }
    end();
  });
});

/* ---------- CLMS import, Vimeo download, S3 upload: while [data-wb-follow] has data-wb-busy, read the
   page again and swap it (the progress is on the server, as a queue worker's would be); when it stops,
   data-wb-done-toast (+ data-wb-done-detail) is the notice ---------- */
function followProgress() {
  if (!doc.querySelector('[data-wb-follow][data-wb-busy]')) return;
  setTimeout(async () => {
    const res = await fetch(location.href, { headers: { Accept: 'text/html' } }).catch(() => null);
    const fresh = res?.ok ? new DOMParser().parseFromString(await res.text(), 'text/html').querySelector('[data-wb-follow]') : null;
    const current = doc.querySelector('[data-wb-follow]');
    if (!fresh || !current) return;
    current.replaceWith(fresh);
    window.Kole?.start?.(fresh);
    if (!fresh.hasAttribute('data-wb-busy') && fresh.dataset.wbDoneToast) {
      window.Kole?.toast({ severity: 'success', title: fresh.dataset.wbDoneToast, detail: fresh.dataset.wbDoneDetail || undefined });
    }
    followProgress();
  }, 300);
}
followProgress();

/* ---------- Site > course in HTML: the FAQ and the countdown (course-html.js, the same file as
   kole-react's demo). The demo's deadline is "in N days, at the end of the day", in the browser ---------- */
import { startCourseHtml } from './course-html.js';

doc.querySelectorAll('[data-wb-course-html]').forEach((root) => {
  root.querySelectorAll('[data-wb-deadline-days]').forEach((box) => {
    const d = new Date();
    d.setHours(23, 59, 59, 0);
    d.setDate(d.getDate() + Number(box.getAttribute('data-wb-deadline-days')));
    box.dataset.deadline = d.toISOString();
  });
  startCourseHtml(root);
});

/* ---------- Code: a DEMO highlighter (the Bloco de código page) ----------
   Only to show the --code-* colors without a dependency in the workbench: it splits the code in the
   same .token.* spans Prism writes, through createElement/textContent. A real app registers Prism
   (README → Code and syntax highlighting). It acts only inside [data-demo-highlight]: the code of
   the docs pages stays plain. */
const DEMO_TOKENS = [
  ['comment', /\/\/[^\n]*|\/\*[\s\S]*?\*\/|<!--[\s\S]*?-->/y],
  ['string', /'(?:\\.|[^'\\])*'|"(?:\\.|[^"\\])*"|`(?:\\.|[^`\\])*`/y],
  ['tag', /<\/?[a-zA-Z][\w:-]*|\/?>/y],
  ['variable', /\$\w+/y],
  ['number', /\b\d+(?:\.\d+)?\b/y],
  ['keyword', /\b(?:function|fn|return|if|else|foreach|for|as|echo|new|class|public|private|protected|static|const|let|var|await|async|import|from|use|namespace|true|false|null|select|from|where|order by)\b/y],
  ['class-name', /\b[A-Z]\w*(?=::|\s*\(|\s+\$)/y],
  ['function', /\b[a-zA-Z_]\w*(?=\s*\()/y],
  ['operator', /=>|->|::|===?|!==?|&&|\|\||[+\-*/%=<>!?]/y],
  ['punctuation', /[{}[\]();,.:]/y],
];

function demoHighlight(code) {
  if (!code.closest('[data-demo-highlight]')) return;
  const text = code.textContent ?? '';
  const out = doc.createDocumentFragment();
  let plain = '';
  let i = 0;
  const flush = () => {
    if (plain) out.append(plain);
    plain = '';
  };
  while (i < text.length) {
    let hit = null;
    for (const [type, re] of DEMO_TOKENS) {
      re.lastIndex = i;
      const m = re.exec(text);
      if (m && m[0]) {
        hit = [type, m[0]];
        break;
      }
    }
    if (!hit) {
      plain += text[i++];
      continue;
    }
    flush();
    const span = doc.createElement('span');
    span.className = `token ${hit[0]}`;
    span.textContent = hit[1];
    out.append(span);
    i += hit[1].length;
  }
  flush();
  code.replaceChildren(out);
}

window.Kole?.setCodeHighlighter(demoHighlight);

// Site > Concursos > Flashcards: the hero card flips between question and answer (kole-react's useState)
doc.addEventListener('click', (e) => {
  const card = e.target.closest?.('[data-wb-flashcard]');
  if (!card) return;
  const flipped = card.getAttribute('aria-pressed') !== 'true';
  card.setAttribute('aria-pressed', String(flipped));
  card.setAttribute('aria-label', flipped ? card.dataset.labelAnswer : card.dataset.labelQuestion);
  card.querySelectorAll('[data-side]').forEach((el) => {
    el.hidden = el.dataset.side !== (flipped ? 'answer' : 'question');
  });
});

/* ---------- Concursos: a ChoiceGroup that saves on change ([data-exams-submit]: its own form, or the form with that id) ---------- */
doc.addEventListener('kl-choice', (e) => {
  const el = e.target instanceof Element ? e.target.closest('[data-exams-submit]') : null;
  if (!el) return;
  // Blade writes a bare attribute as data-exams-submit="data-exams-submit": only an existing id is another form
  const other = doc.getElementById(el.getAttribute('data-exams-submit') || '');
  const form = other ?? el.closest('form');
  if (!form) return;
  // the other form receives the value in its single named field (e.g. mode)
  if (other) {
    const field = [...form.elements].find((f) => f.name && f.name !== '_token');
    if (field) field.value = e.detail;
  }
  setTimeout(() => form.requestSubmit(), 0);
});

/* ---------- Concursos answer sheet: the "x" clears the question; the count and the bar follow the bubbles ---------- */
const examsSheetCount = (root) => {
  const head = root.querySelector('[data-exams-sheet-head]');
  if (!head) return;
  const total = Number(head.dataset.total);
  const n = root.querySelectorAll('.exams-sheet-q input:checked').length;
  const text = head.dataset.text.replace('{n}', n);
  head.querySelector('[data-exams-answered]').textContent = text;
  const bar = head.querySelector('[role="progressbar"]');
  if (bar) {
    bar.setAttribute('aria-valuenow', String((n / total) * 100));
    bar.setAttribute('aria-valuetext', text);
    const fill = bar.firstElementChild;
    if (fill) fill.style.width = `${(n / total) * 100}%`;
  }
};
doc.addEventListener('change', (e) => {
  const input = e.target instanceof Element ? e.target.closest('.exams-sheet-q input') : null;
  if (!input) return;
  const clear = input.closest('.exams-sheet-q').querySelector('[data-exams-clear]');
  if (clear) clear.disabled = false;
  examsSheetCount(input.closest('form'));
});
doc.addEventListener('click', (e) => {
  const t = e.target instanceof Element ? e.target : null;
  const clear = t?.closest('[data-exams-clear]');
  if (clear) {
    const q = clear.closest('.exams-sheet-q');
    q.querySelectorAll('input').forEach((i) => (i.checked = false));
    clear.disabled = true;
    q.querySelector('input')?.focus();
    examsSheetCount(clear.closest('form'));
    return;
  }

  // the study card: "Ver dica" shows the hint; "Mostrar resposta" turns the card and shows the ratings
  const study = t?.closest('[data-exams-study]');
  if (study && t.closest('[data-exams-show-hint]')) {
    const hint = study.querySelector('[data-exams-hint]');
    if (hint) hint.hidden = false;
    t.closest('[data-exams-show-hint]').remove();
    return;
  }
  if (study && t.closest('[data-exams-show-answer]')) {
    const hint = study.querySelector('[data-exams-hint]');
    if (hint) hint.hidden = false;
    study.querySelector('[data-exams-flip]').classList.add('is-flipped');
    study.querySelector('[data-exams-front]').setAttribute('aria-hidden', 'true');
    study.querySelector('[data-exams-back]').setAttribute('aria-hidden', 'false');
    study.querySelector('[data-exams-ask]').hidden = true;
    const rate = study.querySelector('[data-exams-rate]');
    rate.hidden = false;
    rate.querySelector('button')?.focus();
    return;
  }

  // the deck's "Mais › Remover flashcard": confirmation (data-kl-confirm), then the form
  if (t?.closest('[data-exams-remove-card]')) {
    doc.getElementById('exams-remove-card')?.requestSubmit();
    return;
  }

  // the referral link: copies it (the notice comes from data-kl-toast)
  const copy = t?.closest('[data-exams-copy]');
  if (copy) {
    navigator.clipboard?.writeText(copy.getAttribute('data-exams-copy')).catch(() => undefined);
    return;
  }

  // a side menu option without its own screen (Questões do caderno): a notice
  const soon = t?.closest('[data-exams-soon] button.kl-form-menu-item:not(.is-on)');
  if (soon) window.Kole?.toast({ severity: 'info', title: soon.textContent.trim() });
});
doc.addEventListener('focusin', (e) => {
  if (e.target instanceof HTMLInputElement && e.target.matches('[data-exams-select]')) e.target.select();
});
