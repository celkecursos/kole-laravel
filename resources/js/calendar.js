/* ============================================================
   celke/kole-laravel — <x-kole::calendar> and <x-kole::mini-calendar> (kole-react's Calendar /
   MiniCalendar, in vanilla JS). The Blade prints the config (events, view, texts) as JSON; this
   module draws the month, week, day and list views and reports what the person does:

     kl-period        {start, end, view}       the visible period changed (fetch its events)
     kl-day-click     {date}                   kl-event-click {event}
     kl-time-click    {date}                   kl-time-select {start, end}
     kl-event-change  {event, start, end, type: move|resize}   (an occurrence of a series has
                      event.series: the app decides, e.g. an exception + a standalone event)

   Kole.calendar.setEvents(el, events) · setSeries · setDraft(el, draft|null) · setWeekStart ·
   goTo(el, date) change it; setChecked(mini, dates) and expandRecurrence(event, rule, period) help a
   page that marks the mini calendar itself.
   Dates in the JSON: "YYYY-MM-DD" or "YYYY-MM-DDTHH:mm" (local time).
   ============================================================ */
import { navigate } from './page-loading.js';

const doc = document;
const lang = () => doc.documentElement.lang || 'pt-BR';
const PT_NAMES = ['domingo', 'segunda-feira', 'terça-feira', 'quarta-feira', 'quinta-feira', 'sexta-feira', 'sábado'];
const PT_SHORT = ['dom', 'seg', 'ter', 'qua', 'qui', 'sex', 'sáb'];
const PT_LETTER = ['D', 'S', 'T', 'Q', 'Q', 'S', 'S'];
const DAY_MIN = 24 * 60;
const STEP = 15;

/* ---------- dates ---------- */
const startOfDay = (d) => new Date(d.getFullYear(), d.getMonth(), d.getDate());
const addDays = (d, n) => new Date(d.getFullYear(), d.getMonth(), d.getDate() + n);
const sameDay = (a, b) => a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();
const key = (d) => `${d.getFullYear()}-${d.getMonth()}-${d.getDate()}`;
const capitalize = (s) => s.charAt(0).toUpperCase() + s.slice(1);
const startOfWeek = (d, first) => addDays(d, -((d.getDay() - first + 7) % 7));
const monthGrid = (ref, first) => {
  const start = startOfWeek(new Date(ref.getFullYear(), ref.getMonth(), 1), first);
  return Array.from({ length: 42 }, (_, i) => addDays(start, i));
};
const p2 = (n) => String(n).padStart(2, '0');
const iso = (d) => `${d.getFullYear()}-${p2(d.getMonth() + 1)}-${p2(d.getDate())}`;
const isoTime = (d) => `${iso(d)}T${p2(d.getHours())}:${p2(d.getMinutes())}`;
function parse(v) {
  if (!v) return null;
  if (v instanceof Date) return v;
  const m = /^(\d{4})-(\d{2})-(\d{2})(?:[T ](\d{2}):(\d{2}))?/.exec(String(v));
  return m ? new Date(+m[1], +m[2] - 1, +m[3], m[4] ? +m[4] : 0, m[5] ? +m[5] : 0) : new Date(v);
}
function dayFromKey(k, day, first) {
  const steps = { ArrowLeft: -1, ArrowRight: 1, ArrowUp: -7, ArrowDown: 7 };
  const pos = (day.getDay() - first + 7) % 7;
  if (k in steps) return addDays(day, steps[k]);
  if (k === 'Home') return addDays(day, -pos);
  if (k === 'End') return addDays(day, 6 - pos);
  if (k === 'PageUp' || k === 'PageDown') return new Date(day.getFullYear(), day.getMonth() + (k === 'PageUp' ? -1 : 1), Math.min(day.getDate(), 28));
  return null;
}

/* ---------- formatters (the page's language) ---------- */
function fmt() {
  const l = lang();
  const pt = l === 'pt-BR';
  const df = (o) => new Intl.DateTimeFormat(l, o);
  const weekday = (style) => Array.from({ length: 7 }, (_, i) => df({ weekday: style }).format(new Date(2026, 0, 4 + i)));
  return {
    names: pt ? PT_NAMES : weekday('long'),
    short: pt ? PT_SHORT : weekday('short').map((d) => d.replace('.', '')),
    letters: pt ? PT_LETTER : weekday('narrow'),
    month: df({ month: 'long', year: 'numeric' }),
    longDay: df({ weekday: 'long', day: 'numeric', month: 'long' }),
    time: df({ hour: '2-digit', minute: '2-digit' }),
    weekTitle: df({ day: 'numeric', month: 'short' }),
    dayTitle: df({ weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }),
    plural: (text, n) => {
      const [one, other] = String(text).split('|');
      return (n === 1 ? one : other ?? one).replace(':n', n);
    },
  };
}
const tpl = (s, v) => String(s).replace(/:(\w+)/g, (w, k) => (k in v ? String(v[k]) : w));

/* ---------- events ---------- */
function normalize(list) {
  return (list ?? []).map((e) => ({ ...e, start: parse(e.start), end: parse(e.end) }));
}
function byDay(events) {
  const map = new Map();
  for (const e of events) {
    const last = startOfDay(e.end && e.end > e.start ? e.end : e.start);
    const realEnd = e.end && e.end.getHours() === 0 && e.end.getMinutes() === 0 && !sameDay(e.end, e.start) ? addDays(last, -1) : last;
    for (let d = startOfDay(e.start); d <= realEnd; d = addDays(d, 1)) {
      const k = key(d);
      if (!map.has(k)) map.set(k, []);
      map.get(k).push(e);
    }
  }
  for (const list of map.values()) list.sort((a, b) => Number(!!b.allDay) - Number(!!a.allDay) || a.start - b.start);
  return map;
}
function position(list, day) {
  const base = startOfDay(day).getTime();
  const items = list
    .filter((e) => !e.allDay)
    .map((ev) => {
      const start = Math.max(0, (ev.start.getTime() - base) / 60000);
      const rawEnd = ev.end && ev.end > ev.start ? (ev.end.getTime() - base) / 60000 : start + 60;
      return { ev, start, end: Math.min(DAY_MIN, Math.max(rawEnd, start + 20)), col: 0, cols: 1 };
    })
    .sort((a, b) => a.start - b.start || b.end - a.end);
  let group = [];
  let columns = [];
  let groupEnd = -1;
  const close = () => group.forEach((g) => (g.cols = columns.length));
  for (const it of items) {
    if (it.start >= groupEnd) {
      close();
      group = [];
      columns = [];
    }
    const free = columns.findIndex((f) => f <= it.start);
    it.col = free >= 0 ? free : columns.length;
    columns[it.col] = it.end;
    group.push(it);
    groupEnd = Math.max(groupEnd, it.end);
  }
  close();
  return items;
}
/** Occurrences of a recurring event in the period (kole-react's expandRecurrence). */
export function expandRecurrence(base, rule, period) {
  const range = Math.max(1, Math.floor(rule.range ?? 1));
  const d0 = startOfDay(base.start);
  const duration = base.end ? base.end - base.start : undefined;
  const skip = new Set((rule.exceptions ?? []).map((d) => key(parse(d))));
  const until = rule.until ? startOfDay(parse(rule.until)) : null;
  const out = [];
  let n = 0;
  const emit = (day) => {
    if (rule.times != null && n >= rule.times) return false;
    if ((until && day > until) || day >= period.end) return false;
    n++;
    if (skip.has(key(day))) return true;
    const start = new Date(day.getFullYear(), day.getMonth(), day.getDate(), base.start.getHours(), base.start.getMinutes());
    const end = duration != null ? new Date(start.getTime() + duration) : undefined;
    if ((end ?? start) > period.start || start >= period.start) out.push({ ...base, id: `${base.id}@${iso(day)}`, start, end, recurrence: true, series: base.id });
    return true;
  };
  if (rule.frequency === 'daily') {
    for (let k = 0; k < 20000; k++) if (!emit(addDays(d0, k * range))) break;
  } else if (rule.frequency === 'weekly') {
    const days = [...new Set(rule.weekdays?.length ? rule.weekdays : [d0.getDay()])].sort((a, b) => a - b);
    const sunday = addDays(d0, -d0.getDay());
    outer: for (let s = 0; s < 20000; s++) {
      for (const ds of days) {
        const day = addDays(sunday, s * 7 * range + ds);
        if (day < d0) continue;
        if (!emit(day)) break outer;
      }
    }
  } else {
    const months = rule.frequency === 'monthly' ? range : range * 12;
    for (let k = 0; k < 20000; k++) {
      const target = new Date(d0.getFullYear(), d0.getMonth() + k * months, 1);
      const day = new Date(target.getFullYear(), target.getMonth(), d0.getDate());
      if (day.getMonth() !== target.getMonth()) {
        if (target >= period.end || (until && target > until)) break;
        continue;
      }
      if (!emit(day)) break;
    }
  }
  return out;
}

/* ---------- small DOM helpers ---------- */
function h(tag, attrs = {}, ...children) {
  const el = doc.createElement(tag);
  for (const [k, v] of Object.entries(attrs)) {
    if (v === undefined || v === null || v === false) continue;
    if (k === 'class') el.className = v;
    else if (k === 'text') el.textContent = v;
    else el.setAttribute(k, v === true ? '' : v);
  }
  for (const c of children.flat()) if (c !== null && c !== undefined && c !== false) el.append(c);
  return el;
}
const icon = (cal, name) => {
  const svg = cal.querySelector(`template[data-kl-cal-icons] [data-icon="${name}"] svg`);
  return svg ? svg.cloneNode(true) : doc.createTextNode('');
};
const emit = (el, type, detail) => el.dispatchEvent(new CustomEvent(type, { bubbles: true, detail }));
const plain = (e) => (e ? { ...e, start: e.start ? isoTime(e.start) : null, end: e.end ? isoTime(e.end) : null } : e);

/* ============================================================
   Calendar
   ============================================================ */
const states = new WeakMap();

function stateOf(cal) {
  if (states.has(cal)) return states.get(cal);
  const c = JSON.parse(cal.querySelector('script[data-kl-calendar-config]').textContent);
  const today = startOfDay(parse(c.today) ?? new Date());
  const ref = startOfDay(parse(c.date) ?? today);
  const st = { c, today, ref, focus: ref, view: c.view, events: normalize(c.events), series: (c.series ?? []).map((s) => ({ event: normalize([s.event])[0], rule: s.rule })), draft: c.draft ? normalize([c.draft])[0] : null, cursor: null, lastPeriod: '' };
  states.set(cal, st);
  return st;
}

function periodOf(st) {
  const { ref, view } = st;
  if (view === 'month') {
    const days = monthGrid(ref, st.c.weekStart);
    return { start: days[0], end: addDays(days[41], 1), view };
  }
  if (view === 'week') {
    const start = startOfWeek(ref, st.c.weekStart);
    return { start, end: addDays(start, 7), view };
  }
  if (view === 'day') return { start: ref, end: addDays(ref, 1), view };
  return { start: new Date(ref.getFullYear(), ref.getMonth(), 1), end: new Date(ref.getFullYear(), ref.getMonth() + 1, 1), view };
}

function allEvents(st, period) {
  const extra = st.series.flatMap((s) => expandRecurrence(s.event, s.rule, period));
  return [...st.events, ...extra];
}

function timeText(e, T, F) {
  if (e.allDay) return T.allDay;
  return e.end ? `${F.time.format(e.start)}–${F.time.format(e.end)}` : F.time.format(e.start);
}

function render(cal) {
  const st = stateOf(cal);
  const { c } = st;
  const T = c.messages;
  const F = fmt();
  const period = periodOf(st);
  const events = allEvents(st, period);
  const map = byDay(events);
  const draftMap = st.draft ? byDay([{ ...st.draft, id: '__draft', title: st.draft.title?.trim() || T.untitled }]) : null;
  const editable = !!c.editable;
  st.map = map;
  st.period = period;

  // title
  let title;
  if (st.view === 'day') title = capitalize(F.dayTitle.format(st.ref));
  else if (st.view === 'week') {
    const start = period.start;
    const end = addDays(start, 6);
    title = start.getMonth() === end.getMonth()
      ? tpl(T.weekSameMonth, { start: start.getDate(), end: end.getDate(), month: F.month.format(end) })
      : tpl(T.weekMonths, { start: F.weekTitle.format(start).replace('.', ''), end: F.weekTitle.format(end).replace('.', ''), year: end.getFullYear() });
  } else title = capitalize(F.month.format(st.ref));
  cal.querySelector('[data-kl-cal-title]').textContent = title;
  const unit = st.view === 'week' ? 'week' : st.view === 'day' ? 'day' : 'month';
  for (const [sel, dir] of [['[data-kl-cal-prev]', 'previous'], ['[data-kl-cal-next]', 'next']]) {
    const b = cal.querySelector(sel);
    b.setAttribute('aria-label', T[dir][unit]);
    b.setAttribute('data-kl-tooltip', T[dir][unit]);
  }
  cal.querySelectorAll('[data-kl-cal-view]').forEach((b) => {
    const on = b.dataset.klCalView === st.view;
    b.classList.toggle('is-on', on);
    b.setAttribute('aria-selected', on ? 'true' : 'false');
    b.tabIndex = on ? 0 : -1;
  });

  const body = cal.querySelector('[data-kl-cal-body]');
  const chip = (ev, full, day, inHours) => {
    const movable = editable && !!day && !ev.fixed;
    const b = h('button', {
      type: 'button',
      class: ['kl-calendar-event', `kl-calendar-event--${ev.color ?? 'primary'}`, ev.allDay && 'is-all-day', full && 'is-complete', movable && 'is-movable'].filter(Boolean).join(' '),
      'data-ev': full ? null : ev.id,
      'data-kl-cal-event': ev.id,
      'data-day': day ? key(day) : null,
      'data-in-hours': inHours ? 'true' : null,
      title: `${ev.title} · ${timeText(ev, T, F)}${ev.recurrence ? T.repeatsTitle : ''}`,
    });
    if (!ev.allDay) b.append(h('span', { class: 'kl-calendar-event-time', text: F.time.format(ev.start) }));
    b.append(h('span', { class: 'kl-calendar-event-text', text: ev.title }));
    if (ev.recurrence) b.append(repeatIcon(cal, T));
    return b;
  };
  const draftChip = (ev) => {
    const s = h('span', { class: `kl-calendar-event is-draft kl-calendar-event--${ev.color ?? 'primary'}${ev.allDay ? ' is-all-day' : ''}`, 'aria-hidden': 'true' });
    if (!ev.allDay) s.append(h('span', { class: 'kl-calendar-event-time', text: F.time.format(ev.start) }));
    s.append(h('span', { class: 'kl-calendar-event-text', text: ev.title }));
    return s;
  };
  const draftEv = st.draft ? { ...st.draft, id: '__draft', title: st.draft.title?.trim() || T.untitled } : null;

  if (c.loading) {
    // the server already printed the skeleton (32rem, as in kole-react)
    if (!body.querySelector('.kl-skeleton')) {
      const sk = h('div', { class: 'kl-skeleton' });
      sk.style.height = '32rem';
      body.replaceChildren(sk);
    }
  } else if (st.view === 'month') {
    const days = monthGrid(st.ref, c.weekStart);
    const grid = h('div', { class: 'kl-calendar-month', role: 'grid', 'aria-label': title, 'aria-readonly': 'true', 'data-kl-cal-grid': true });
    const head = h('div', { class: 'kl-calendar-row kl-calendar-head', role: 'row' });
    for (let i = 0; i < 7; i++) {
      const d = (i + c.weekStart) % 7;
      head.append(h('div', { class: 'kl-calendar-head-day', role: 'columnheader', 'aria-label': F.names[d], text: F.short[d] }));
    }
    grid.append(head);
    for (let s = 0; s < 6; s++) {
      const row = h('div', { class: 'kl-calendar-row', role: 'row' });
      for (const day of days.slice(s * 7, s * 7 + 7)) {
        const list = map.get(key(day)) ?? [];
        const rest = list.length - c.maxPerDay;
        const visible = rest > 0 ? list.slice(0, c.maxPerDay - 1) : list;
        const more = list.length - visible.length;
        const cell = h('div', {
          'data-day': key(day),
          role: 'gridcell',
          tabindex: sameDay(day, st.focus) ? '0' : '-1',
          'aria-selected': sameDay(day, st.focus) ? 'true' : 'false',
          'aria-current': sameDay(day, st.today) ? 'date' : null,
          'aria-label': `${F.longDay.format(day)}${list.length ? `, ${F.plural(T.eventCount, list.length)}` : ''}`,
          class: ['kl-calendar-day', day.getMonth() !== st.ref.getMonth() && 'is-outside', sameDay(day, st.today) && 'is-today', c.dayClick && 'is-clickable'].filter(Boolean).join(' '),
          'data-kl-cal-day': iso(day),
        });
        const evs = h('div', { class: 'kl-calendar-events' });
        visible.forEach((ev) => evs.append(chip(ev, false, day, false)));
        if (draftEv && draftMap?.has(key(day))) evs.append(draftChip(draftEv));
        if (more > 0) evs.append(h('button', { type: 'button', class: 'kl-calendar-more', 'data-kl-cal-more': iso(day), text: tpl(T.more, { n: more }) }));
        cell.append(h('span', { class: 'kl-calendar-num', 'aria-hidden': 'true', text: String(day.getDate()) }), evs);
        row.append(cell);
      }
      grid.append(row);
    }
    body.replaceChildren(grid);
  } else if (st.view === 'list') {
    const start = new Date(st.ref.getFullYear(), st.ref.getMonth(), 1);
    const end = new Date(st.ref.getFullYear(), st.ref.getMonth() + 1, 1);
    const days = [];
    for (let d = start; d < end; d = addDays(d, 1)) if (map.get(key(d))?.length) days.push(d);
    if (!days.length) {
      const empty = cal.querySelector('template[data-kl-cal-empty]').content.cloneNode(true);
      body.replaceChildren(empty);
    } else {
      const ol = h('ol', { class: 'kl-calendar-list' });
      for (const day of days) {
        const today = sameDay(day, st.today);
        const li = h('li', { class: `kl-calendar-list-day${today ? ' is-today' : ''}` });
        const h3 = h('h3', { class: 'kl-calendar-list-date' }, h('span', { text: capitalize(F.longDay.format(day)) }));
        if (today) h3.append(h('span', { class: 'kl-calendar-list-today', text: T.today }));
        const ul = h('ul', { class: 'kl-calendar-list-events' });
        for (const ev of map.get(key(day))) {
          const b = h('button', { type: 'button', class: 'kl-calendar-list-item', 'data-kl-cal-event': ev.id },
            h('span', { class: `kl-calendar-dot kl-calendar-event--${ev.color ?? 'primary'}`, 'aria-hidden': 'true' }),
            h('span', { class: 'kl-calendar-list-time', text: timeText(ev, T, F) }),
            h('span', { class: 'kl-calendar-list-title' }, ev.title, ev.recurrence ? repeatIcon(cal, T) : null),
            ev.category ? h('span', { class: 'kl-calendar-list-cat', text: ev.category }) : null);
          ul.append(h('li', {}, b));
        }
        li.append(h3, ul);
        ol.append(li);
      }
      body.replaceChildren(ol);
    }
  } else {
    body.replaceChildren(hoursGrid(cal, st, period, map, title, chip, draftEv, draftChip, T, F));
  }
  cal.querySelector('[data-kl-cal-live]').textContent = '';

  const sig = `${period.start.getTime()}|${period.end.getTime()}|${period.view}`;
  if (sig !== st.lastPeriod) {
    st.lastPeriod = sig;
    emit(cal, 'kl-period', { start: iso(period.start), end: iso(period.end), view: period.view });
  }
}

function repeatIcon(cal, T) {
  return h('span', { class: 'kl-calendar-repeat', title: T.repeats }, icon(cal, 'refresh-cw'), h('span', { class: 'kl-sr', text: T.repeatsSr }));
}

function hoursGrid(cal, st, period, map, title, chip, draftEv, draftChip, T, F) {
  const { c } = st;
  const days = st.view === 'day' ? [st.ref] : Array.from({ length: 7 }, (_, i) => addDays(period.start, i));
  const startMin = c.startTime * 60;
  const endMin = c.endTime * 60;
  const total = endMin - startMin;
  const pct = (m) => `${((Math.min(Math.max(m, startMin), endMin) - startMin) / total) * 100}%`;
  const now = new Date();
  const grid = h('div', { class: `kl-calendar-hours${days.length === 1 ? ' kl-calendar-hours--day' : ''}`, role: 'grid', 'aria-label': title, 'aria-readonly': 'true' });
  grid.style.setProperty('--cal-dias', days.length);
  const head = h('div', { class: 'kl-calendar-hours-row kl-calendar-hours-head', role: 'row' }, h('div', { class: 'kl-calendar-hours-corner', 'aria-hidden': 'true' }));
  for (const d of days) {
    const today = sameDay(d, st.today);
    head.append(h('div', { role: 'columnheader', class: `kl-calendar-hours-day${today ? ' is-today' : ''}` },
      h('button', { type: 'button', class: 'kl-calendar-hours-day-btn', 'aria-label': F.longDay.format(d), 'aria-current': today ? 'date' : null, 'data-kl-cal-day': iso(d) },
        h('span', { class: 'kl-calendar-hours-day-name', text: F.short[d.getDay()] }),
        h('span', { class: 'kl-calendar-hours-day-num', text: String(d.getDate()) }))));
  }
  grid.append(head);
  const allDay = days.map((d) => (map.get(key(d)) ?? []).filter((e) => e.allDay));
  if (allDay.some((l) => l.length) || draftEv?.allDay) {
    const row = h('div', { class: 'kl-calendar-hours-row kl-calendar-hours-whole', role: 'row' }, h('div', { class: 'kl-calendar-hours-corner kl-calendar-hours-label', text: T.allDay }));
    days.forEach((d, i) => {
      const cell = h('div', { role: 'gridcell', 'data-day': key(d), class: 'kl-calendar-hours-whole-cell' });
      allDay[i].forEach((ev) => cell.append(chip(ev, false, d, true)));
      if (draftEv?.allDay && byDay([draftEv]).has(key(d))) cell.append(draftChip(draftEv));
      row.append(cell);
    });
    grid.append(row);
  }
  grid.append(h('span', { class: 'kl-sr', id: `${cal.id}-help`, text: T.timeHelp + (c.selectable ? T.sizeHelp : '') + T.enterHelp }));
  const bodyRow = h('div', { class: 'kl-calendar-hours-row kl-calendar-hours-body', role: 'row' });
  const scale = h('div', { class: 'kl-calendar-hours-scale', 'aria-hidden': 'true' });
  for (let hr = c.startTime; hr < c.endTime; hr++) scale.append(h('span', { class: 'kl-calendar-hours-brand', text: `${p2(hr)}:00` }));
  bodyRow.append(scale);
  const slotCount = (c.endTime - c.startTime) * 2;
  if (!st.cursor || st.cursor.d >= days.length) {
    const ti = days.findIndex((d) => sameDay(d, st.today));
    st.cursor = { d: Math.max(0, ti), f: Math.min(slotCount - 1, Math.max(0, (now.getHours() - c.startTime) * 2)), n: 1 };
  }
  days.forEach((d, i) => {
    const items = position(map.get(key(d)) ?? [], d).filter((it) => it.end > startMin && it.start < endMin);
    const col = h('div', {
      role: 'gridcell',
      'data-col': iso(d),
      'aria-label': `${F.longDay.format(d)}${items.length ? `, ${F.plural(T.eventCount, items.length)}` : ''}`,
      class: ['kl-calendar-hours-col', sameDay(d, st.today) && 'is-today', (c.timeClick || c.selectable) && 'is-clickable'].filter(Boolean).join(' '),
    });
    for (const it of items) {
      const movable = c.editable && !it.ev.fixed;
      const endsHere = !it.ev.end || it.ev.end <= addDays(d, 1);
      const b = h('button', {
        type: 'button',
        'data-ev': it.ev.id,
        'data-kl-cal-event': it.ev.id,
        'data-day': iso(d),
        'data-in-hours': 'true',
        class: ['kl-calendar-block', `kl-calendar-event--${it.ev.color ?? 'primary'}`, it.end - it.start < 45 && 'is-short', days.length > 1 && it.cols >= 3 && 'is-narrow', movable && 'is-movable'].filter(Boolean).join(' '),
        title: `${it.ev.title} · ${timeText(it.ev, T, F)}`,
      },
      h('span', { class: 'kl-calendar-block-title' }, it.ev.title, it.ev.recurrence ? repeatIcon(cal, T) : null),
      h('span', { class: 'kl-calendar-block-time', text: timeText(it.ev, T, F) }));
      b.style.top = pct(it.start);
      b.style.height = `calc(${pct(it.end)} - ${pct(it.start)} - 0.125rem)`;
      b.style.left = `calc(${(it.col / it.cols) * 100}% + 0.125rem)`;
      b.style.width = `calc(${100 / it.cols}% - 0.25rem)`;
      if (movable && endsHere) b.append(h('span', { class: 'kl-calendar-block-handle', 'aria-hidden': 'true', 'data-kl-cal-resize': true }));
      col.append(b);
    }
    if (draftEv && !draftEv.allDay) {
      for (const it of position([draftEv], d).filter((x) => byDay([draftEv]).has(key(d)) && x.end > startMin && x.start < endMin)) {
        const g = h('div', { class: `kl-calendar-block is-ghost is-draft kl-calendar-event--${it.ev.color ?? 'primary'}${it.end - it.start < 45 ? ' is-short' : ''}`, 'aria-hidden': 'true' },
          h('span', { class: 'kl-calendar-block-title', text: it.ev.title }), h('span', { class: 'kl-calendar-block-time', text: timeText(it.ev, T, F) }));
        g.style.top = pct(it.start);
        g.style.height = `calc(${pct(it.end)} - ${pct(it.start)} - 0.125rem)`;
        col.append(g);
      }
    }
    if (i === Math.min(st.cursor.d, days.length - 1)) {
      const cur = h('div', { class: 'kl-calendar-cursor', tabindex: '0', role: 'gridcell', 'aria-describedby': `${cal.id}-help`, 'data-kl-cal-cursor': true });
      const f = st.cursor.f;
      cur.style.top = pct(startMin + f * 30);
      cur.style.height = `calc(${pct(startMin + (f + st.cursor.n) * 30)} - ${pct(startMin + f * 30)})`;
      const at = new Date(d.getFullYear(), d.getMonth(), d.getDate(), 0, startMin + f * 30);
      const until = st.cursor.n > 1 ? tpl(T.until, { time: F.time.format(new Date(at.getTime() + st.cursor.n * 1800000)) }) : '';
      const inSlot = items.filter((it) => it.start < startMin + f * 30 + 30 && it.end > startMin + f * 30);
      cur.setAttribute('aria-label', `${F.longDay.format(at)}, ${F.time.format(at)}${until}${inSlot.length ? `, ${inSlot.map((it) => it.ev.title).join(', ')}` : T.free}`);
      col.append(cur);
    }
    const minNow = now.getHours() * 60 + now.getMinutes();
    if (sameDay(d, now) && minNow >= startMin && minNow <= endMin) {
      const line = h('div', { class: 'kl-calendar-now', role: 'img', 'aria-label': tpl(T.now, { time: F.time.format(now) }) });
      line.style.top = pct(minNow);
      col.append(line);
    }
    bodyRow.append(col);
  });
  grid.append(bodyRow);
  st.hours = { days, startMin, endMin, total, slotCount };
  return grid;
}

/* ---------- actions ---------- */
function go(cal, n) {
  const st = stateOf(cal);
  st.ref = st.view === 'week' ? addDays(st.ref, 7 * n) : st.view === 'day' ? addDays(st.ref, n) : new Date(st.ref.getFullYear(), st.ref.getMonth() + n, 1);
  st.focus = st.ref;
  render(cal);
  syncMinis(cal);
}
function findEvent(st, id) {
  return [...st.events, ...allEvents(st, st.period)].find((e) => String(e.id) === String(id));
}
function openEvent(cal, id) {
  const st = stateOf(cal);
  const ev = findEvent(st, id);
  if (!ev) return;
  if (ev.href) {
    navigate(ev.href);
    return;
  }
  emit(cal, 'kl-event-click', plain(ev));
}
function change(cal, ev, start, end, type) {
  const st = stateOf(cal);
  if (sameTime(ev.start, start) && sameTime(ev.end, end)) return;
  emit(cal, 'kl-event-change', { event: plain(ev), start: isoTime(start), end: end ? isoTime(end) : null, type });
  const url = st.c.changeAction;
  if (url) {
    const token = doc.querySelector('meta[name="csrf-token"]')?.content;
    fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', Accept: 'application/json', ...(token ? { 'X-CSRF-TOKEN': token } : {}) }, body: JSON.stringify({ id: ev.id, start: isoTime(start), end: end ? isoTime(end) : null, type }) }).catch(() => {});
  }
  // the page shows the new place (the app may send new events later)
  const target = st.events.find((e) => String(e.id) === String(ev.id));
  if (target) {
    target.start = start;
    target.end = end;
  }
  render(cal);
}
const sameTime = (a, b) => (a?.getTime?.() ?? null) === (b?.getTime?.() ?? null);

/* ---------- drag (pointer) ---------- */
let drag = null;
function startDrag(e, cal, evEl, mode) {
  const st = stateOf(cal);
  const ev = findEvent(st, evEl.dataset.klCalEvent);
  if (!ev || ev.fixed || !st.c.editable) return;
  drag = { cal, ev, mode, x0: e.clientX, y0: e.clientY, moved: false, el: evEl, hours: evEl.dataset.inHours === 'true' && !ev.allDay };
}
function dragMove(e) {
  const d = drag;
  if (!d.moved && Math.hypot(e.clientX - d.x0, e.clientY - d.y0) < 5) return;
  d.moved = true;
  d.cal.classList.add('is-dragging');
  d.el.classList.add('is-origin');
  const st = stateOf(d.cal);
  const under = doc.elementsFromPoint(e.clientX, e.clientY);
  if (d.hours) {
    const col = under.map((x) => x.closest?.('[data-col]')).find(Boolean);
    if (!col) return;
    const r = col.getBoundingClientRect();
    const { startMin, total } = st.hours;
    const min = Math.round((startMin + ((e.clientY - r.top) / r.height) * total) / STEP) * STEP;
    const day = parse(col.dataset.col);
    const duration = (d.ev.end ?? new Date(d.ev.start.getTime() + 3600000)) - d.ev.start;
    if (d.mode === 'resize') {
      const end = new Date(d.ev.start.getFullYear(), d.ev.start.getMonth(), d.ev.start.getDate(), 0, Math.max((d.ev.start.getHours() * 60 + d.ev.start.getMinutes()) + STEP, min));
      d.next = { start: d.ev.start, end };
    } else {
      // keeps the grab offset: the pointer is where it was on the block
      if (d.offset === undefined) {
        const br = d.el.getBoundingClientRect();
        d.offset = Math.round((((d.y0 - br.top) / r.height) * total) / STEP) * STEP;
      }
      const start = new Date(day.getFullYear(), day.getMonth(), day.getDate(), 0, Math.max(0, min - d.offset));
      d.next = { start, end: new Date(start.getTime() + duration) };
    }
    ghost(d, st);
  } else {
    const cell = under.map((x) => x.closest?.('[data-kl-cal-day], [data-day]')).find((x) => x && x.closest('[data-kl-calendar]') === d.cal);
    const dayIso = cell?.dataset.klCalDay ?? cell?.closest('[data-kl-cal-day]')?.dataset.klCalDay;
    if (!dayIso) return;
    const day = parse(dayIso);
    const shift = Math.round((startOfDay(day) - startOfDay(d.ev.start)) / 86400000);
    const start = new Date(d.ev.start.getFullYear(), d.ev.start.getMonth(), d.ev.start.getDate() + shift, d.ev.start.getHours(), d.ev.start.getMinutes());
    const end = d.ev.end ? new Date(d.ev.end.getFullYear(), d.ev.end.getMonth(), d.ev.end.getDate() + shift, d.ev.end.getHours(), d.ev.end.getMinutes()) : undefined;
    d.next = { start, end };
    d.cal.querySelectorAll('.is-target').forEach((x) => x.classList.remove('is-target'));
    for (const k of byDay([{ ...d.ev, ...d.next }]).keys()) d.cal.querySelector(`.kl-calendar-day[data-day="${k}"], .kl-calendar-hours-whole-cell[data-day="${k}"]`)?.classList.add('is-target');
  }
}
function ghost(d, st) {
  d.cal.querySelector('.kl-calendar-block.is-ghost.is-drag')?.remove();
  const col = d.cal.querySelector(`[data-col="${iso(d.next.start)}"]`);
  if (!col) return;
  const { startMin, endMin, total } = st.hours;
  const pct = (m) => `${((Math.min(Math.max(m, startMin), endMin) - startMin) / total) * 100}%`;
  const s = d.next.start.getHours() * 60 + d.next.start.getMinutes();
  const e = s + (d.next.end - d.next.start) / 60000;
  const F = fmt();
  const g = h('div', { class: `kl-calendar-block is-ghost is-drag kl-calendar-event--${d.ev.color ?? 'primary'}${e - s < 45 ? ' is-short' : ''}`, 'aria-hidden': 'true' },
    h('span', { class: 'kl-calendar-block-title', text: d.ev.title }), h('span', { class: 'kl-calendar-block-time', text: `${F.time.format(d.next.start)}–${F.time.format(d.next.end)}` }));
  g.style.top = pct(s);
  g.style.height = `calc(${pct(e)} - ${pct(s)} - 0.125rem)`;
  col.append(g);
}
function dragEnd() {
  const d = drag;
  drag = null;
  d.cal.classList.remove('is-dragging');
  if (!d.moved || !d.next) return;
  d.suppress = true;
  stateOf(d.cal).suppressClick = Date.now();
  change(d.cal, d.ev, d.next.start, d.next.end, d.mode === 'resize' ? 'resize' : 'move');
}

/* ---------- time selection (week/day) ---------- */
let selecting = null;
function startSelect(e, cal, col) {
  const st = stateOf(cal);
  if (!st.c.selectable && !st.c.timeClick) return;
  const r = col.getBoundingClientRect();
  const { startMin, total } = st.hours;
  const at = (y) => Math.floor((startMin + ((y - r.top) / r.height) * total) / STEP) * STEP;
  selecting = { cal, col, at, from: at(e.clientY), to: at(e.clientY) + 30, moved: false, y0: e.clientY };
}
function selectMove(e) {
  const s = selecting;
  if (!stateOf(s.cal).c.selectable) return;
  if (!s.moved && Math.abs(e.clientY - s.y0) < 5) return;
  s.moved = true;
  const m = s.at(e.clientY);
  s.lo = Math.min(m, s.from);
  s.hi = Math.max(m + STEP, s.from + STEP);
  s.col.querySelector('.is-selection')?.remove();
  const st = stateOf(s.cal);
  const { startMin, endMin, total } = st.hours;
  const pct = (x) => `${((Math.min(Math.max(x, startMin), endMin) - startMin) / total) * 100}%`;
  const day = parse(s.col.dataset.col);
  const F = fmt();
  const at = (x) => new Date(day.getFullYear(), day.getMonth(), day.getDate(), 0, x);
  const g = h('div', { class: `kl-calendar-block is-ghost is-selection${s.hi - s.lo < 45 ? ' is-short' : ''}`, 'aria-hidden': 'true' }, h('span', { class: 'kl-calendar-block-time', text: `${F.time.format(at(s.lo))}–${F.time.format(at(s.hi))}` }));
  g.style.top = pct(s.lo);
  g.style.height = `calc(${pct(s.hi)} - ${pct(s.lo)} - 0.125rem)`;
  s.col.append(g);
  s.cal.classList.add('is-selecting');
}
function selectEnd() {
  const s = selecting;
  selecting = null;
  s.cal.classList.remove('is-selecting');
  s.col.querySelector('.is-selection')?.remove();
  const st = stateOf(s.cal);
  const day = parse(s.col.dataset.col);
  const at = (x) => new Date(day.getFullYear(), day.getMonth(), day.getDate(), 0, x);
  if (s.moved && st.c.selectable) {
    emit(s.cal, 'kl-time-select', { start: isoTime(at(s.lo)), end: isoTime(at(s.hi)) });
    return;
  }
  // a click picks the half hour
  const half = Math.floor(s.from / 30) * 30;
  if (st.c.selectable) emit(s.cal, 'kl-time-select', { start: isoTime(at(half)), end: isoTime(at(half + 30)) });
  else emit(s.cal, 'kl-time-click', { date: isoTime(at(half)) });
}

/* ---------- keyboard ---------- */
function eventKey(e, cal, el) {
  const st = stateOf(cal);
  if (!e.altKey || !st.c.editable) return false;
  const ev = findEvent(st, el.dataset.klCalEvent);
  if (!ev || ev.fixed) return false;
  const inHours = el.dataset.inHours === 'true' && !ev.allDay;
  const dur = ev.end ? ev.end - ev.start : null;
  let start = ev.start;
  let end = ev.end;
  let type = 'move';
  const shiftDays = (n) => {
    start = new Date(start.getFullYear(), start.getMonth(), start.getDate() + n, start.getHours(), start.getMinutes());
    end = dur != null ? new Date(start.getTime() + dur) : end;
  };
  if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') shiftDays(e.key === 'ArrowLeft' ? -1 : 1);
  else if (e.key === 'ArrowUp' || e.key === 'ArrowDown') {
    const sign = e.key === 'ArrowUp' ? -1 : 1;
    if (!inHours) shiftDays(7 * sign);
    else if (e.shiftKey) {
      type = 'resize';
      const base = end ?? new Date(start.getTime() + 3600000);
      end = new Date(Math.max(start.getTime() + STEP * 60000, base.getTime() + sign * STEP * 60000));
    } else {
      start = new Date(start.getTime() + sign * STEP * 60000);
      end = dur != null ? new Date(start.getTime() + dur) : end;
    }
  } else return false;
  e.preventDefault();
  change(cal, ev, start, end, type);
  const F = fmt();
  cal.querySelector('[data-kl-cal-live]').textContent = `${ev.title}: ${F.longDay.format(start)}, ${ev.allDay ? st.c.messages.allDay : F.time.format(start)}`;
  cal.querySelector(`[data-kl-cal-event="${CSS.escape(String(ev.id))}"]`)?.focus();
  return true;
}
function cursorKey(e, cal) {
  const st = stateOf(cal);
  const { days, slotCount, startMin } = st.hours;
  let { d, f, n } = st.cursor;
  d = Math.min(d, days.length - 1);
  if (e.shiftKey && st.c.selectable && (e.key === 'ArrowUp' || e.key === 'ArrowDown')) n = e.key === 'ArrowDown' ? Math.min(slotCount - f, n + 1) : Math.max(1, n - 1);
  else if (e.key === 'ArrowUp') f = Math.max(0, f - 1);
  else if (e.key === 'ArrowDown') f = Math.min(slotCount - 1, f + 1);
  else if (e.key === 'Home') f = 0;
  else if (e.key === 'End') f = slotCount - 1;
  else if (e.key === 'ArrowLeft' || e.key === 'ArrowRight') {
    d += e.key === 'ArrowLeft' ? -1 : 1;
    if (d < 0 || d >= days.length) {
      const back = d < 0;
      st.cursor = { d: back ? days.length - 1 : 0, f, n: 1 };
      e.preventDefault();
      go(cal, back ? -1 : 1);
      cal.querySelector('[data-kl-cal-cursor]')?.focus();
      return;
    }
  } else if (e.key === 'Enter' || e.key === ' ') {
    e.preventDefault();
    const day = days[d];
    const at = (k) => new Date(day.getFullYear(), day.getMonth(), day.getDate(), 0, startMin + (f + k) * 30);
    if (st.c.selectable) emit(cal, 'kl-time-select', { start: isoTime(at(0)), end: isoTime(at(n)) });
    else if (st.c.timeClick) emit(cal, 'kl-time-click', { date: isoTime(at(0)) });
    return;
  } else return;
  e.preventDefault();
  st.cursor = { d, f, n: e.shiftKey ? n : 1 };
  render(cal);
  cal.querySelector('[data-kl-cal-cursor]')?.focus();
}

/* ============================================================
   MiniCalendar
   ============================================================ */
const minis = new WeakMap();
function miniOf(el) {
  if (minis.has(el)) return minis.get(el);
  const c = JSON.parse(el.querySelector('script[data-kl-mini-config]').textContent);
  const today = startOfDay(parse(c.today) ?? new Date());
  const value = c.value ? startOfDay(parse(c.value)) : null;
  const st = { c, today, value, month: new Date((value ?? today).getFullYear(), (value ?? today).getMonth(), 1), focus: value ?? today, checked: new Set((c.checked ?? []).map((d) => key(parse(d)))), featured: null };
  minis.set(el, st);
  return st;
}
function renderMini(el) {
  const st = miniOf(el);
  const F = fmt();
  const T = st.c.messages;
  const title = capitalize(F.month.format(st.month));
  el.querySelector('[data-kl-mini-title]').textContent = title;
  const grid = h('div', { class: 'kl-minical-grid', role: 'grid', 'aria-label': title });
  const head = h('div', { class: 'kl-minical-row', role: 'row' });
  for (let i = 0; i < 7; i++) {
    const d = (i + st.c.weekStart) % 7;
    head.append(h('span', { class: 'kl-minical-head', role: 'columnheader', 'aria-label': F.names[d], text: F.letters[d] }));
  }
  grid.append(head);
  const days = monthGrid(st.month, st.c.weekStart);
  const focus = st.focus.getMonth() === st.month.getMonth() && st.focus.getFullYear() === st.month.getFullYear() ? st.focus : st.month;
  const fs = st.featured ? startOfDay(st.featured.start) : null;
  const fe = st.featured ? st.featured.end : null;
  for (let s = 0; s < 6; s++) {
    const row = h('div', { class: 'kl-minical-row', role: 'row' });
    for (const day of days.slice(s * 7, s * 7 + 7)) {
      const chosen = !!st.value && sameDay(day, st.value);
      const inBand = !!fs && day >= fs && day < fe;
      const has = st.checked.has(key(day));
      row.append(h('div', {
        'data-day': key(day),
        'data-kl-mini-day': iso(day),
        role: 'gridcell',
        tabindex: sameDay(day, focus) ? '0' : '-1',
        'aria-selected': chosen ? 'true' : 'false',
        'aria-current': sameDay(day, st.today) ? 'date' : null,
        'aria-label': `${F.longDay.format(day)}${has ? T.withEvents : ''}`,
        class: ['kl-minical-day', day.getMonth() !== st.month.getMonth() && 'is-outside', sameDay(day, st.today) && 'is-today', chosen && 'is-chosen', inBand && 'is-range', inBand && sameDay(day, fs) && 'is-range-start', inBand && sameDay(day, addDays(fe, -1)) && 'is-range-end', has && 'is-checked'].filter(Boolean).join(' '),
      }, h('span', { class: 'kl-minical-num', 'aria-hidden': 'true', text: String(day.getDate()) })));
    }
    grid.append(row);
  }
  el.querySelector('[data-kl-mini-grid]').replaceChildren(grid);
}
function miniSelect(el, day) {
  const st = miniOf(el);
  st.value = day;
  st.focus = day;
  if (day.getMonth() !== st.month.getMonth() || day.getFullYear() !== st.month.getFullYear()) st.month = new Date(day.getFullYear(), day.getMonth(), 1);
  renderMini(el);
  emit(el, 'kl-mini-select', { date: iso(day) });
  // linked calendar: goes to the day
  const cal = st.c.for && doc.getElementById(st.c.for);
  if (cal) goTo(cal, day);
}
/** Minis linked to the calendar (for="…") highlight its visible week. */
function syncMinis(cal) {
  if (!cal.id) return;
  doc.querySelectorAll('[data-kl-mini-calendar]').forEach((el) => {
    const st = miniOf(el);
    if (st.c.for !== cal.id) return;
    const cst = stateOf(cal);
    st.featured = cst.view === 'week' ? cst.period : null;
    if (st.c.checkEvents) st.checked = checkedDays(st, cst);
    renderMini(el);
  });
}
// check-events: the start day of every event (series occurrences too) in the weeks the mini calendar shows
function checkedDays(mini, cst) {
  const grid = monthGrid(mini.month, mini.c.weekStart);
  const period = { start: grid[0], end: addDays(grid[grid.length - 1], 1) };
  return new Set(allEvents(cst, period).filter((e) => e.start >= period.start && e.start < period.end).map((e) => key(e.start)));
}

/* ============================================================
   API, start and events
   ============================================================ */
export function goTo(cal, date) {
  const st = stateOf(cal);
  st.ref = startOfDay(parse(date));
  st.focus = st.ref;
  render(cal);
  syncMinis(cal);
}
export const calendarApi = {
  setEvents(cal, events) {
    stateOf(cal).events = normalize(events);
    render(cal);
    syncMinis(cal);
  },
  setSeries(cal, series) {
    stateOf(cal).series = (series ?? []).map((s) => ({ event: normalize([s.event])[0], rule: s.rule }));
    render(cal);
    syncMinis(cal);
  },
  setDraft(cal, draft) {
    stateOf(cal).draft = draft ? normalize([draft])[0] : null;
    render(cal);
  },
  /** First weekday of the grid: 0 = Sunday, 1 = Monday (e.g. a "week starts on Monday" switch). */
  setWeekStart(cal, weekStart) {
    stateOf(cal).c.weekStart = Number(weekStart) === 1 ? 1 : 0;
    render(cal);
    syncMinis(cal);
  },
  /** The dots of a mini calendar ("YYYY-MM-DD" or dates), when the page computes them (kole-react's `checked`). */
  setChecked(mini, dates) {
    const st = miniOf(mini);
    st.checked = new Set((dates ?? []).map((d) => key(parse(d))));
    renderMini(mini);
  },
  /** The occurrences of a series in a period (kole-react's expandRecurrence), for the page's own lists. */
  expandRecurrence: (event, rule, period) => expandRecurrence(normalize([event])[0], rule, { start: parse(period.start), end: parse(period.end) }).map(plain),
  goTo,
  events: (cal) => stateOf(cal).events.map(plain),
};

export function startCalendars(root = doc) {
  const all = (s) => [...(root instanceof Element && root.matches(s) ? [root] : []), ...root.querySelectorAll(s)];
  all('[data-kl-calendar]').forEach((cal) => render(cal));
  all('[data-kl-mini-calendar]').forEach((el) => renderMini(el));
  all('[data-kl-calendar]').forEach(syncMinis);
}

export function startCalendarEvents() {
  const calOf = (t) => t.closest?.('[data-kl-calendar]');
  doc.addEventListener('click', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const mini = t.closest('[data-kl-mini-calendar]');
    if (mini) {
      const nav = t.closest('[data-kl-mini-step]');
      if (nav) {
        const st = miniOf(mini);
        st.month = new Date(st.month.getFullYear(), st.month.getMonth() + Number(nav.dataset.klMiniStep), 1);
        st.focus = st.month;
        const cal = st.c.for && doc.getElementById(st.c.for);
        if (st.c.checkEvents && cal) st.checked = checkedDays(st, stateOf(cal));
        renderMini(mini);
        emit(mini, 'kl-mini-month', { month: iso(st.month) });
        return;
      }
      const day = t.closest('[data-kl-mini-day]');
      if (day) miniSelect(mini, parse(day.dataset.klMiniDay));
      return;
    }
    const cal = calOf(t);
    if (!cal) return;
    const st = stateOf(cal);
    if (t.closest('[data-kl-cal-today]')) return goTo(cal, st.today);
    if (t.closest('[data-kl-cal-prev]')) return go(cal, -1);
    if (t.closest('[data-kl-cal-next]')) return go(cal, 1);
    const view = t.closest('[data-kl-cal-view]');
    if (view) {
      st.view = view.dataset.klCalView;
      render(cal);
      syncMinis(cal);
      return;
    }
    if (st.suppressClick && Date.now() - st.suppressClick < 300) return;
    const more = t.closest('[data-kl-cal-more]');
    if (more) {
      const day = parse(more.dataset.klCalMore);
      const dialog = cal.querySelector('[data-kl-cal-dialog]');
      const F = fmt();
      dialog.querySelector('.kl-dialog-title').textContent = capitalize(F.longDay.format(day));
      const box = dialog.querySelector('[data-kl-cal-day-all]');
      box.replaceChildren(...(st.map.get(key(day)) ?? []).map((ev) => {
        const b = h('button', { type: 'button', class: `kl-calendar-event kl-calendar-event--${ev.color ?? 'primary'}${ev.allDay ? ' is-all-day' : ''} is-complete`, 'data-kl-cal-event': ev.id, 'data-kl-close': true });
        if (!ev.allDay) b.append(h('span', { class: 'kl-calendar-event-time', text: F.time.format(ev.start) }));
        b.append(h('span', { class: 'kl-calendar-event-text', text: ev.title }));
        return b;
      }));
      window.Kole?.openDialog(dialog.id);
      return;
    }
    const evEl = t.closest('[data-kl-cal-event]');
    if (evEl) {
      e.stopPropagation();
      // the "+N" dialog lives in the calendar: its items close it (data-kl-close) and open the event
      return openEvent(cal, evEl.dataset.klCalEvent);
    }
    const dayBtn = t.closest('[data-kl-cal-day]');
    if (dayBtn) {
      const day = parse(dayBtn.dataset.klCalDay);
      st.focus = day;
      if (st.view === 'month') cal.querySelectorAll('.kl-calendar-day').forEach((c) => {
        const on = c.dataset.klCalDay === dayBtn.dataset.klCalDay;
        c.tabIndex = on ? 0 : -1;
        c.setAttribute('aria-selected', on ? 'true' : 'false');
      });
      emit(cal, 'kl-day-click', { date: iso(day) });
    }
  });

  doc.addEventListener('pointerdown', (e) => {
    if (e.button !== 0) return;
    const t = e.target instanceof Element ? e.target : null;
    const cal = t && calOf(t);
    if (!cal) return;
    const resize = t.closest('[data-kl-cal-resize]');
    const evEl = t.closest('[data-kl-cal-event].is-movable');
    if (resize || evEl) {
      startDrag(e, cal, (resize ?? evEl).closest('[data-kl-cal-event]'), resize ? 'resize' : t.closest('[data-in-hours]') ? 'time' : 'day');
      if (drag) e.preventDefault();
      return;
    }
    const col = t.closest('.kl-calendar-hours-col');
    if (col && t === col) startSelect(e, cal, col);
  });
  doc.addEventListener('pointermove', (e) => {
    if (drag) dragMove(e);
    else if (selecting) selectMove(e);
  });
  doc.addEventListener('pointerup', () => {
    if (drag) dragEnd();
    else if (selecting) selectEnd();
  });

  doc.addEventListener('keydown', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const mini = t.closest('[data-kl-mini-calendar]');
    const miniDay = t.closest('[data-kl-mini-day]');
    if (mini && miniDay) {
      const st = miniOf(mini);
      const day = parse(miniDay.dataset.klMiniDay);
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        return miniSelect(mini, day);
      }
      const target = dayFromKey(e.key, day, st.c.weekStart);
      if (!target) return;
      e.preventDefault();
      st.focus = target;
      if (target.getMonth() !== st.month.getMonth() || target.getFullYear() !== st.month.getFullYear()) st.month = new Date(target.getFullYear(), target.getMonth(), 1);
      renderMini(mini);
      mini.querySelector(`[data-day="${key(target)}"]`)?.focus();
      return;
    }
    const cal = calOf(t);
    if (!cal) return;
    const evEl = t.closest('[data-kl-cal-event]');
    if (evEl && eventKey(e, cal, evEl)) return;
    if (t.matches('[data-kl-cal-cursor]')) return cursorKey(e, cal);
    const dayCell = t.closest('.kl-calendar-day');
    if (dayCell && !evEl && !e.altKey) {
      const st = stateOf(cal);
      const day = parse(dayCell.dataset.klCalDay);
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        return emit(cal, 'kl-day-click', { date: iso(day) });
      }
      const target = dayFromKey(e.key, day, st.c.weekStart);
      if (!target) return;
      e.preventDefault();
      st.focus = target;
      if (target < st.period.start || target >= st.period.end || target.getMonth() !== st.ref.getMonth()) st.ref = new Date(target.getFullYear(), target.getMonth(), 1);
      render(cal);
      syncMinis(cal);
      cal.querySelector(`.kl-calendar-day[data-day="${key(target)}"]`)?.focus();
    }
    // the view tabs
    const tab = t.closest('[data-kl-cal-view]');
    if (tab && (e.key === 'ArrowRight' || e.key === 'ArrowLeft')) {
      const tabs = [...cal.querySelectorAll('[data-kl-cal-view]')];
      const j = (tabs.indexOf(tab) + (e.key === 'ArrowRight' ? 1 : -1) + tabs.length) % tabs.length;
      tabs[j].focus();
    }
  });
}
