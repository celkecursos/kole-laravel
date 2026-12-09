/* ============================================================
   celke/kole-laravel — the form fields' behavior (imported by kole.js; same
   rules: delegated events, no eval, no inline style attribute, text through
   textContent).

   - input[data-kl-type]         mask + Brazilian validation (cpf, cnpj, phone…)
   - input[data-kl-policy]       password strength meter + policy
   - input[data-kl-match]        password confirmation
   - select[data-kl-select]      native select → kole-react's list (stays underneath, synced)
   - [data-kl-choice]            ChoiceGroup (segmented / radio)
   - [data-kl-search-field]      remote autocomplete (and city by state)
   - [data-kl-picklist]          transfer between two lists
   - [data-kl-attachment]        attachment drop zone + viewer dialog
   - [data-kl-viewer-image]      image zoom / rotate / drag
   Messages show the way kole-react's do: only after the person leaves the field (or tries to
   save); a value that came invalid from the server is a warning, not an error.
   ============================================================ */

import { msg } from './messages.js';

const doc = document;
const TRIANGLE =
  '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3"/><path d="M12 9v4"/><path d="M12 17h.01"/></svg>';
const normalize = (s) =>
  String(s ?? '')
    .normalize('NFD')
    .replace(/[̀-ͯ]/g, '')
    .toLowerCase();
const emit = (el, type = 'change', detail) => el.dispatchEvent(new CustomEvent(type, { bubbles: true, detail }));

/* ---------- field message (error / warning / back to the tooltip) ---------- */
function setMessage(control, kind, text) {
  // an error from the server (setFieldError) stays while the value is the one that was sent: the
  // browser's own check (e.g. on blur) must not wipe it, nor move the layout under the next click
  const server = control.dataset?.klServerError;
  if (kind !== 'error' && server !== undefined) {
    if (sentValue(control) === control.dataset.klServerValue) {
      kind = 'error';
      text = server;
    } else {
      forgetServerError(control);
    }
  }
  // a checkbox-field has no .kl-field: its message goes after the label, inside .kl-check-wrap
  const box = control.closest('.kl-field') ?? control.closest('.kl-check-wrap');
  if (!box) return;
  const ctl = box.querySelector(':scope > .kl-field-ctl, :scope > .kl-check');
  const old = [...box.children].find((c) => c.classList.contains('kl-field-msg') && !c.hasAttribute('data-kl-caps-warning'));
  if (!('klTooltip' in box.dataset)) box.dataset.klTooltip = old?.classList.contains('kl-field-msg--tooltip') ? old.textContent.trim() : '';
  const id = old?.id || (control.id ? `${control.id}-msg` : '');
  old?.remove();
  let node = null;
  if (kind === 'error' || kind === 'warning' || box.dataset.klTooltip) {
    node = doc.createElement('span');
    node.id = id;
    if (kind === 'error') {
      node.className = 'kl-field-msg kl-field-msg--danger';
      node.setAttribute('role', 'alert');
      node.textContent = text;
    } else if (kind === 'warning') {
      node.className = 'kl-field-msg kl-field-msg--warning';
      node.innerHTML = TRIANGLE;
      const s = doc.createElement('span');
      s.textContent = text;
      node.append(s);
    } else {
      node.className = 'kl-field-msg kl-field-msg--tooltip';
      node.textContent = box.dataset.klTooltip;
    }
    ctl?.after(node);
  }
  const frame = control.closest('.kl-ctl-frame, .kl-select, .kl-picklist, .kl-attachment-zone') ?? control.parentElement?.querySelector('.kl-attachment-zone');
  frame?.classList.toggle('is-invalid', kind === 'error');
  if (kind === 'error') control.setAttribute('aria-invalid', 'true');
  else control.removeAttribute('aria-invalid');
  if (node && id) control.setAttribute('aria-describedby', id);
  else control.removeAttribute('aria-describedby');
}

/* ---------- errors from the server (fetch/AJAX): same look as the validation ---------- */
const sentValue = (control) => (control.type === 'checkbox' || control.type === 'radio' ? String(control.checked) : String(control.value ?? ''));
function forgetServerError(control) {
  delete control.dataset.klServerError;
  delete control.dataset.klServerValue;
}

// Laravel's key (items.0.name) → the input's name (items[0][name])
const fieldName = (key) => String(key).replace(/\.([^.]+)/g, '[$1]');

function fieldControl(form, key) {
  const name = fieldName(key);
  const found = form.querySelectorAll(`[name="${CSS.escape(name)}"], [name="${CSS.escape(name)}[]"]`);
  // a checkbox-field also has the hidden input with the same name: the visible control wins; only
  // a hidden input (e.g. a captcha token) has nowhere to show the message, so it counts as missing
  return [...found].find((el) => el.type !== 'hidden') ?? null;
}

/**
 * Shows (or clears, with an empty message) the error of one field, like kole's own validation:
 * red frame, aria-invalid and the message below. The message goes away when the person edits it.
 */
export function setFieldError(control, message) {
  if (!control) return;
  const text = Array.isArray(message) ? message[0] : message;
  forgetServerError(control);
  if (!text) {
    setMessage(control, null);
    return;
  }
  setMessage(control, 'error', text);
  control.dataset.klServerError = text;
  control.dataset.klServerValue = sentValue(control);
  // the person changed the value: the server's message no longer applies (kole's own check stays)
  const changed = () => {
    if (control.dataset.klServerError === undefined) return;
    const shown = control.getAttribute('aria-invalid') === 'true';
    forgetServerError(control);
    if (shown) setMessage(control, null);
  };
  control.addEventListener(control.type === 'checkbox' || control.type === 'radio' ? 'change' : 'input', changed, { once: true });
}

/**
 * The `errors` of a Laravel 422 response ({ email: ['…'], 'items.0.name': ['…'] }) on the form's
 * fields. Errors of the previous attempt are cleared first. Returns the keys without a field in
 * the form (to show elsewhere, e.g. in an alert).
 */
export function setFieldErrors(form, errors = {}) {
  form.querySelectorAll('[data-kl-server-error]').forEach(forgetServerError);
  form.querySelectorAll('[aria-invalid="true"]').forEach((el) => setMessage(el, null));
  const missing = [];
  let first = null;
  for (const [key, message] of Object.entries(errors ?? {})) {
    const control = fieldControl(form, key);
    if (!control) {
      missing.push(key);
      continue;
    }
    setFieldError(control, message);
    first ??= control;
  }
  first?.focus({ preventScroll: false });
  return missing;
}

/* ---------- masks and the Brazilian rules (same as kole-react's validators.ts) ---------- */
const WILD = { 0: /\d/, A: /[a-zA-Z]/, S: /[a-zA-Z0-9]/, '*': /./ };
const capacity = (m) => [...m].filter((c) => c in WILD).length;
export function applyMask(value, masks) {
  const list = [...masks].sort((a, b) => capacity(a) - capacity(b));
  const raw = String(value).replace(/[^a-zA-Z0-9]/g, '');
  const pattern = list.find((p) => capacity(p) >= raw.length) ?? list[list.length - 1];
  let out = '';
  let i = 0;
  for (const c of pattern) {
    if (i >= raw.length) break;
    const w = WILD[c];
    if (!w) {
      out += c;
      continue;
    }
    while (i < raw.length && !w.test(raw[i])) i++;
    if (i >= raw.length) break;
    out += raw[i++];
  }
  return out;
}

const digits = (v) => String(v ?? '').replace(/\D/g, '');
const repeated = (d) => /^(\d)\1*$/.test(d);
const mod11 = (base, weights) => {
  const rest = [...base].reduce((s, c, i) => s + Number(c) * weights[i], 0) % 11;
  return rest < 2 ? 0 : 11 - rest;
};
const isCpf = (v) => {
  const d = digits(v);
  return d.length === 11 && !repeated(d) && mod11(d.slice(0, 9), [10, 9, 8, 7, 6, 5, 4, 3, 2]) === +d[9] && mod11(d.slice(0, 10), [11, 10, 9, 8, 7, 6, 5, 4, 3, 2]) === +d[10];
};
const isCnpj = (v) => {
  const d = digits(v);
  return d.length === 14 && !repeated(d) && mod11(d.slice(0, 12), [5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]) === +d[12] && mod11(d.slice(0, 13), [6, 5, 4, 3, 2, 9, 8, 7, 6, 5, 4, 3, 2]) === +d[13];
};
function isCnh(v) {
  const d = digits(v);
  if (d.length !== 11 || repeated(d)) return false;
  let sum = 0;
  for (let i = 0, w = 9; i < 9; i++, w--) sum += +d[i] * w;
  let dv1 = sum % 11;
  let shift = 0;
  if (dv1 >= 10) {
    dv1 = 0;
    shift = 2;
  }
  sum = 0;
  for (let i = 0, w = 1; i < 9; i++, w++) sum += +d[i] * w;
  const rest = sum % 11;
  let dv2 = rest >= 10 ? 0 : rest - shift;
  if (dv2 < 0) dv2 += 11;
  if (dv2 >= 10) dv2 = 0;
  return dv1 === +d[9] && dv2 === +d[10];
}
function isImei(v) {
  const d = digits(v);
  if (d.length !== 15 || repeated(d)) return false;
  let sum = 0;
  for (let i = 0; i < 15; i++) {
    let n = +d[i];
    if (i % 2 === 1) {
      n *= 2;
      if (n > 9) n -= 9;
    }
    sum += n;
  }
  return sum % 10 === 0;
}
const isTime = (v) => {
  const m = /^(\d{2}):(\d{2})$/.exec(v.trim());
  return !!m && +m[1] <= 23 && +m[2] <= 59;
};
const isDate = (v) => {
  const m = /^(\d{2})\/(\d{2})\/(\d{4})$/.exec(v.trim());
  if (!m) return false;
  const dt = new Date(+m[3], +m[2] - 1, +m[1]);
  return dt.getFullYear() === +m[3] && dt.getMonth() === +m[2] - 1 && dt.getDate() === +m[1];
};

export function validateType(type, value, phone) {
  const v = String(value ?? '').trim();
  if (!v) return '';
  const n = digits(v).length;
  const t = (k) => msg(`validation.${k}`);
  switch (type) {
    case 'cpf':
      return n < 11 ? t('incompleteCpf') : isCpf(v) ? '' : t('invalidCpf');
    case 'cnpj':
      return n < 14 ? t('incompleteCnpj') : isCnpj(v) ? '' : t('invalidCnpj');
    case 'cpfCnpj':
      if (n < 11) return t('incompleteCpfCnpj');
      if (n === 11) return isCpf(v) ? '' : t('invalidCpf');
      if (n < 14) return t('incompleteCnpj');
      return isCnpj(v) ? '' : t('invalidCnpj');
    case 'email':
      return /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(v) ? '' : t('invalidEmail');
    case 'cep':
      return n === 8 ? '' : t('incompleteCep');
    case 'phone':
      if (phone === 'fixed') return n === 10 ? '' : t('landlinePhone');
      if (phone === 'mobile') return n === 11 ? '' : t('mobilePhone');
      return n === 10 || n === 11 ? '' : t('incompletePhone');
    case 'licensePlate':
      return /^[A-Z]{3}\d[A-Z0-9]\d{2}$/.test(v.replace(/[^a-zA-Z0-9]/g, '').toUpperCase()) ? '' : t('invalidLicensePlate');
    case 'renavam':
      return n >= 9 && n <= 11 && n === v.replace(/\s/g, '').length ? '' : t('renavam');
    case 'chassis':
      return v.replace(/\s/g, '').length < 17 ? t('incompleteChassis') : /^[A-HJ-NPR-Z0-9]{17}$/.test(v.toUpperCase()) ? '' : t('invalidChassis');
    case 'cnh':
      return n < 11 ? t('incompleteCnh') : isCnh(v) ? '' : t('invalidCnh');
    case 'imei':
      return n < 15 ? t('incompleteImei') : isImei(v) ? '' : t('invalidImei');
    case 'time':
      return isTime(v) ? '' : t('invalidTime');
    case 'date':
      return isDate(v) ? '' : t('invalidDate');
    case 'dateTime': {
      const [a, b, ...rest] = v.split(/\s+/);
      return !rest.length && isDate(a ?? '') && isTime(b ?? '') ? '' : t('invalidDateTime');
    }
  }
  return '';
}

/* ---------- password: policy and strength ---------- */
const CLASSES = [/[a-z]/, /[A-Z]/, /\d/, /[^a-zA-Z0-9]/];
const escapeClass = (symbols) => symbols.replace(/[\\\]\[^-]/g, '\\$&');
const hasSymbol = (p, policy) => (policy.symbols ? new RegExp(`[${escapeClass(policy.symbols)}]`).test(p) : CLASSES[3].test(p));
const onlyAllowed = (p, policy) => !policy.symbols || new RegExp(`^[A-Za-z0-9${escapeClass(policy.symbols)}]*$`).test(p);
// same rules as kole-react's passwordRequirements
function passwordRequirements(p, policy) {
  return {
    length: p.length >= policy.min && (!policy.max || p.length <= policy.max),
    lowercase: CLASSES[0].test(p),
    uppercase: CLASSES[1].test(p),
    digit: CLASSES[2].test(p),
    symbol: hasSymbol(p, policy) && onlyAllowed(p, policy),
    latin: p.length > 0 && onlyAllowed(p, policy),
  };
}
function paintRequirements(input) {
  const list = doc.querySelector(`[data-kl-reqs="${CSS.escape(input.id)}"]`);
  if (!list) return;
  const met = passwordRequirements(input.value, readPolicy(input));
  list.querySelectorAll('[data-kl-req]').forEach((li) => {
    const ok = !!met[li.getAttribute('data-kl-req')];
    li.classList.toggle('is-met', ok);
    const state = li.querySelector('[data-kl-req-state]');
    if (state) state.textContent = ` (${msg(ok ? 'password.met' : 'password.unmet')})`;
  });
}
function validatePassword(p, policy) {
  if (!p) return '';
  if (p.length < policy.min) return msg('password.minLength', { n: policy.min });
  if (policy.max && p.length > policy.max) return msg('password.maxLength', { n: policy.max });
  if (policy.requireLowercase && !CLASSES[0].test(p)) return msg('password.lowercase');
  if (policy.requireUppercase && !CLASSES[1].test(p)) return msg('password.uppercase');
  if (policy.requireDigit && !CLASSES[2].test(p)) return msg('password.digit');
  if (policy.requireSymbol && !hasSymbol(p, policy)) return policy.symbols ? msg('password.symbolOf', { symbols: policy.symbols }) : msg('password.symbol');
  if (!onlyAllowed(p, policy)) return msg('password.latin', { symbols: policy.symbols ?? '' });
  return '';
}
function paintStrength(input) {
  const meter = doc.querySelector(`[data-kl-strength="${CSS.escape(input.id)}"]`);
  if (!meter) return;
  const policy = readPolicy(input);
  const p = input.value;
  let score = 0;
  if (p) {
    score = p.length < policy.min ? 1 : CLASSES.filter((re) => re.test(p)).length + (p.length >= policy.min + 4 ? 1 : 0);
    score = Math.max(1, Math.min(4, score));
  }
  const level = !p ? 'empty' : score >= 3 ? 'strong' : score === 2 ? 'medium' : 'weak';
  meter.dataset.level = level;
  meter.querySelectorAll('.kl-password-bar').forEach((b, i) => b.classList.toggle('is-on', i < score));
  const label = meter.querySelector('.kl-password-level');
  if (label) {
    label.hidden = level === 'empty';
    label.textContent = level === 'empty' ? '' : msg('password.strength', { level: msg(`password.${level}`) });
  }
}
function readPolicy(input) {
  try {
    return { min: 8, ...JSON.parse(input.getAttribute('data-kl-policy') || '{}') };
  } catch {
    return { min: 8 };
  }
}

/* ---------- validation state of an <input> (touched / revealed) ---------- */
const state = new WeakMap();
const stateOf = (el) => {
  if (!state.has(el)) state.set(el, { touched: false, revealed: false, server: el.getAttribute('aria-invalid') === 'true' });
  return state.get(el);
};
const validated = (el) => el.matches?.('input[data-kl-type], input[data-kl-mask], input[data-kl-digits], input[data-kl-policy], input[data-kl-match], .kl-field input[required], .kl-field textarea[required]');

function formatError(input) {
  if (input.dataset.klType) return validateType(input.dataset.klType, input.value, input.dataset.klPhone);
  let error = '';
  if (input.hasAttribute('data-kl-policy')) error = validatePassword(input.value, readPolicy(input));
  if (!error && input.dataset.klMatch && input.value) {
    const other = doc.getElementById(input.dataset.klMatch);
    if (other && other.value !== input.value) error = input.dataset.klMatchMessage || msg('passwordMismatch');
  }
  return error;
}

function refresh(input) {
  const st = stateOf(input);
  if (st.server && !st.touched) return; // the server's message stays until the person changes the value
  const empty = !input.value.trim();
  const format = empty ? '' : formatError(input);
  const visible = st.revealed;
  input.setCustomValidity(format && st.touched ? format : '');
  if (empty && input.required && visible) setMessage(input, 'error', msg('common.requiredField'));
  else if (format && st.touched && visible) setMessage(input, 'error', format);
  else if (format && !st.touched) setMessage(input, 'warning', msg('validation.kept', { message: format }));
  else setMessage(input, null);
}

function onTyping(input) {
  const masks = input.getAttribute('data-kl-mask');
  if (masks) {
    const caret = input.selectionStart === input.value.length;
    let v = applyMask(input.value, JSON.parse(masks));
    if (input.dataset.klUppercase === 'true') v = v.toUpperCase();
    if (v !== input.value) {
      input.value = v;
      if (caret) input.setSelectionRange(v.length, v.length);
    }
  } else if (input.dataset.klUppercase === 'true') input.value = input.value.toUpperCase();
  // IntegerField: digits only
  if (input.hasAttribute('data-kl-digits') && /\D/.test(input.value)) input.value = input.value.replace(/\D/g, '');
  const st = stateOf(input);
  st.touched = true;
  st.server = false;
  if (input.hasAttribute('data-kl-policy')) {
    paintStrength(input);
    paintRequirements(input);
  }
  refresh(input);
  // the confirmation depends on this one
  doc.querySelectorAll(`input[data-kl-match="${CSS.escape(input.id)}"]`).forEach((c) => stateOf(c).touched && refresh(c));
}

/* ============================================================
   Select: the native <select> becomes kole-react's list
   ============================================================ */
const selects = new WeakMap();

function enhanceSelect(sel) {
  if (selects.has(sel)) return;
  const frame = sel.closest('.kl-select');
  if (!frame) return;
  const multi = sel.multiple;
  // data-kl-select-search: "true" = typing in the field · "panel" = search box at the top of the list
  const search = sel.dataset.klSelectSearch === 'true';
  const inPanel = sel.dataset.klSelectSearch === 'panel';
  const id = sel.id;
  const listId = `${id}-list`;
  const s = { sel, frame, multi, search, inPanel, id, listId, open: false, active: -1, term: '', panel: null };
  selects.set(sel, s);

  sel.id = `${id}-native`;
  sel.tabIndex = -1;
  sel.setAttribute('aria-hidden', 'true');
  sel.classList.add('kl-sr');
  frame.classList.add('kl-select--list');
  frame.querySelector(':scope > .kl-select-arrow')?.remove();

  const trigger = doc.createElement(search ? 'input' : 'div');
  if (search) {
    trigger.className = 'kl-input kl-input--bare kl-select-input';
    trigger.setAttribute('aria-autocomplete', 'list');
    trigger.autocomplete = 'off';
  } else {
    trigger.className = 'kl-select-trigger';
    trigger.tabIndex = sel.disabled ? -1 : 0;
    trigger.innerHTML = '<span class="kl-select-text"></span>';
  }
  trigger.id = id;
  trigger.setAttribute('role', 'combobox');
  trigger.setAttribute('aria-expanded', 'false');
  trigger.setAttribute('aria-controls', listId);
  trigger.setAttribute('aria-haspopup', 'listbox');
  for (const a of ['aria-required', 'aria-invalid', 'aria-describedby']) if (sel.hasAttribute(a)) trigger.setAttribute(a, sel.getAttribute(a));
  if (sel.disabled) {
    trigger.setAttribute('aria-disabled', 'true');
    if (search) trigger.disabled = true;
  }
  s.trigger = trigger;
  frame.insertBefore(trigger, sel);

  if (sel.dataset.klClear === 'true') {
    const clear = doc.createElement('button');
    clear.type = 'button';
    clear.className = 'kl-ctl-suffix';
    clear.setAttribute('aria-label', msg('common.clearSelection'));
    clear.innerHTML = ICON_X;
    clear.addEventListener('click', (e) => {
      e.stopPropagation();
      [...sel.options].forEach((o) => (o.selected = false));
      if (!multi) sel.value = '';
      emit(sel, 'change');
      paintSelect(s);
    });
    s.clear = clear;
    frame.append(clear);
  }
  const arrow = doc.createElement('button');
  arrow.type = 'button';
  arrow.className = 'kl-ctl-suffix kl-select-arrow';
  arrow.tabIndex = -1;
  arrow.setAttribute('aria-hidden', 'true');
  arrow.disabled = sel.disabled;
  arrow.innerHTML = CHEVRON_DOWN;
  s.arrow = arrow;
  frame.append(arrow);

  arrow.addEventListener('click', (e) => {
    e.stopPropagation();
    s.open ? closeSelect(s) : openSelect(s);
    if (!s.searchInput) trigger.focus();
  });
  frame.addEventListener('click', (e) => {
    if (sel.disabled) return;
    if (e.target === frame || (!search && trigger.contains(e.target))) {
      s.open ? closeSelect(s) : openSelect(s);
      if (!s.searchInput) trigger.focus();
    } else if (search && e.target === trigger && !s.open) openSelect(s);
  });
  trigger.addEventListener('keydown', (e) => selectKey(s, e));
  if (search) {
    trigger.addEventListener('input', () => {
      s.term = trigger.value;
      s.active = 0;
      if (!s.open) openSelect(s, true);
      else renderPanel(s);
    });
  }
  trigger.addEventListener('blur', () => {
    setTimeout(() => {
      if (s.open && !s.panel?.contains(doc.activeElement) && doc.activeElement !== trigger) closeSelect(s);
    });
  });
  sel.addEventListener('change', () => {
    paintSelect(s);
    if (sel.required && trigger.getAttribute('aria-invalid') === 'true' && sel.validity.valid) setMessage(trigger, null);
  });
  paintSelect(s);
}

const ICON_X =
  '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>';
const CHEVRON_DOWN =
  '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="m6 9 6 6 6-6"/></svg>';
const CHEVRON_UP =
  '<svg xmlns="http://www.w3.org/2000/svg" width="1em" height="1em" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="kl-ic" aria-hidden="true" focusable="false"><path d="m18 15-6-6-6 6"/></svg>';

/** The real options (the placeholder, value '', is the trigger's text). */
const optionsOf = (s) => [...s.sel.options].filter((o) => !(o.value === '' && !s.multi));
const placeholderOf = (s) => s.sel.dataset.klPlaceholder || [...s.sel.options].find((o) => o.value === '')?.textContent || '';

function paintSelect(s) {
  const chosen = optionsOf(s).filter((o) => o.selected);
  const text = chosen.map((o) => o.textContent).join(', ');
  if (s.search) {
    s.trigger.placeholder = text || placeholderOf(s);
    if (!s.open) s.trigger.value = text;
  } else {
    const span = s.trigger.querySelector('.kl-select-text');
    span.textContent = text || placeholderOf(s);
    span.classList.toggle('kl-select-placeholder', !text);
  }
  if (s.clear) s.clear.hidden = !chosen.length || s.sel.disabled;
  if (s.open) renderPanel(s);
}

const visibleOptions = (s) => {
  const all = optionsOf(s);
  const term = normalize(s.term.trim());
  return (s.search || s.inPanel) && term ? all.filter((o) => normalize(o.textContent).includes(term)) : all;
};

/** Where `term` is in `text` ignoring accents and case, in the original text's positions (or null). */
function matchRange(text, term) {
  const q = normalize((term ?? '').trim());
  if (!q || !text) return null;
  let flat = '';
  const origin = [];
  for (let i = 0; i < text.length; i++) {
    const n = normalize(text[i]);
    for (let k = 0; k < n.length; k++) origin.push(i);
    flat += n;
  }
  const at = flat.indexOf(q);
  if (at < 0) return null;
  let end = origin[at + q.length - 1] + 1;
  while (end < text.length && normalize(text[end]) === '') end++;
  return [origin[at], end];
}

/** The option's text with the searched part underlined. */
function optionLabel(text, term) {
  const span = doc.createElement('span');
  span.className = 'kl-select-label';
  const r = matchRange(text, term);
  if (!r) {
    span.textContent = text;
    return span;
  }
  const mark = doc.createElement('mark');
  mark.className = 'kl-select-match';
  mark.textContent = text.slice(r[0], r[1]);
  span.append(text.slice(0, r[0]), mark, text.slice(r[1]));
  return span;
}

/** The search box at the top of the list (withSearch="panel"). */
function panelSearch(s) {
  const box = doc.createElement('div');
  box.className = 'kl-select-search';
  const input = doc.createElement('input');
  input.type = 'text';
  input.className = 'kl-input';
  input.autocomplete = 'off';
  input.setAttribute('aria-label', msg('search.placeholder'));
  input.setAttribute('aria-controls', s.listId);
  input.setAttribute('aria-autocomplete', 'list');
  input.addEventListener('input', () => {
    s.term = input.value;
    s.active = 0;
    renderPanel(s);
  });
  input.addEventListener('keydown', (e) => selectKey(s, e));
  input.addEventListener('blur', () => {
    setTimeout(() => {
      if (s.open && !s.panel?.contains(doc.activeElement) && doc.activeElement !== s.trigger) closeSelect(s);
    });
  });
  box.append(input);
  s.searchInput = input;
  return box;
}

function openSelect(s, keepTerm = false) {
  if (s.sel.disabled || s.open) return;
  closeAllFloating();
  s.open = true;
  if (!keepTerm) s.term = '';
  const list = visibleOptions(s);
  const i = list.findIndex((o) => o.selected);
  s.active = i >= 0 ? i : 0;
  s.panel = doc.createElement('div');
  s.panel.className = 'kl-select-panel';
  s.panel.addEventListener('mousedown', (e) => {
    if (e.target !== s.searchInput) e.preventDefault();
  });
  if (s.inPanel) s.panel.append(panelSearch(s));
  doc.body.append(s.panel);
  s.trigger.setAttribute('aria-expanded', 'true');
  s.arrow.innerHTML = CHEVRON_UP;
  if (s.search && !keepTerm) s.trigger.value = '';
  renderPanel(s);
  place(s.frame, s.panel);
  floating.add(s);
  s.searchInput?.focus({ preventScroll: true });
}

function closeSelect(s) {
  if (!s.open) return;
  s.open = false;
  s.term = '';
  s.panel?.remove();
  s.panel = null;
  s.searchInput = null;
  s.trigger.setAttribute('aria-expanded', 'false');
  s.trigger.removeAttribute('aria-activedescendant');
  s.arrow.innerHTML = CHEVRON_DOWN;
  floating.delete(s);
  paintSelect(s);
}

function renderPanel(s) {
  const list = visibleOptions(s);
  s.active = Math.min(Math.max(s.active, 0), list.length - 1);
  const ul = doc.createElement('ul');
  ul.id = s.listId;
  ul.setAttribute('role', 'listbox');
  ul.className = 'kl-select-list';
  if (s.multi) ul.setAttribute('aria-multiselectable', 'true');
  list.forEach((o, i) => {
    const li = doc.createElement('li');
    li.id = `${s.id}-op-${i}`;
    li.setAttribute('role', 'option');
    li.setAttribute('aria-selected', o.selected ? 'true' : 'false');
    if (o.disabled) li.setAttribute('aria-disabled', 'true');
    if (i === s.active) li.setAttribute('data-active', '');
    li.className = 'kl-select-option';
    if (s.multi) {
      const check = doc.createElement('span');
      check.className = 'kl-select-check';
      check.setAttribute('aria-hidden', 'true');
      li.append(check);
    }
    li.append(optionLabel(o.textContent, s.search || s.inPanel ? s.term : ''));
    li.addEventListener('mouseenter', () => {
      s.active = i;
      s.panel?.querySelectorAll('[data-active]').forEach((x) => x.removeAttribute('data-active'));
      li.setAttribute('data-active', '');
    });
    li.addEventListener('click', () => chooseOption(s, o));
    ul.append(li);
  });
  // the search box (withSearch="panel") stays: taking it out would lose the focus
  [...s.panel.children].forEach((c) => c.classList.contains('kl-select-search') || c.remove());
  s.panel.append(ul);
  if (!list.length) {
    const none = doc.createElement('div');
    none.className = 'kl-select-none';
    none.setAttribute('role', 'status');
    none.textContent = msg('search.noResults');
    s.panel.append(none);
  }
  s.searchInput?.removeAttribute('aria-activedescendant');
  if (s.active >= 0 && list.length) {
    s.trigger.setAttribute('aria-activedescendant', `${s.id}-op-${s.active}`);
    s.searchInput?.setAttribute('aria-activedescendant', `${s.id}-op-${s.active}`);
    doc.getElementById(`${s.id}-op-${s.active}`)?.scrollIntoView({ block: 'nearest' });
  }
}

function chooseOption(s, o) {
  if (o.disabled) return;
  if (s.multi) o.selected = !o.selected;
  else s.sel.value = o.value;
  emit(s.sel, 'change');
  emit(s.sel, 'input');
  if (!s.multi) {
    closeSelect(s);
    s.trigger.focus();
  } else {
    s.term = '';
    if (s.search) s.trigger.value = '';
    if (s.searchInput) s.searchInput.value = '';
    renderPanel(s);
  }
}

function selectKey(s, e) {
  const list = visibleOptions(s);
  const move = (step) => {
    if (!list.length) return;
    let i = s.active;
    for (let n = 0; n < list.length; n++) {
      i = (i + step + list.length) % list.length;
      if (!list[i].disabled) break;
    }
    s.active = i;
    renderPanel(s);
  };
  switch (e.key) {
    case 'ArrowDown':
    case 'ArrowUp':
      e.preventDefault();
      s.open ? move(e.key === 'ArrowDown' ? 1 : -1) : openSelect(s);
      break;
    case 'Home':
    case 'End':
      if (s.open) {
        e.preventDefault();
        s.active = e.key === 'Home' ? 0 : list.length - 1;
        renderPanel(s);
      }
      break;
    case 'Enter':
      e.preventDefault();
      if (s.open && list[s.active]) chooseOption(s, list[s.active]);
      else if (!s.open) openSelect(s);
      break;
    case ' ':
      if (s.search || e.target === s.searchInput) break;
      e.preventDefault();
      if (s.open && list[s.active]) chooseOption(s, list[s.active]);
      else openSelect(s);
      break;
    case 'Escape':
      if (s.open) {
        e.preventDefault();
        e.stopPropagation();
        closeSelect(s);
        if (s.inPanel) s.trigger.focus();
      }
      break;
    case 'Tab':
      if (s.inPanel && e.target === s.searchInput) {
        e.preventDefault();
        closeSelect(s);
        s.trigger.focus();
        break;
      }
      closeSelect(s);
      break;
  }
}

/* ---------- floating panels: position, outside click, scroll ---------- */
const floating = new Set();
function place(anchor, panel) {
  const r = anchor.getBoundingClientRect();
  const h = panel.offsetHeight;
  const above = r.bottom + h + 8 > window.innerHeight && r.top > window.innerHeight - r.bottom;
  panel.style.left = `${r.left}px`;
  panel.style.width = `${r.width}px`;
  panel.style.top = above ? `${r.top - 4}px` : `${r.bottom + 4}px`;
  panel.style.transform = above ? 'translateY(-100%)' : '';
}
function closeAllFloating(except) {
  for (const f of [...floating]) if (f !== except) (f.sel ? closeSelect : closeSearch)(f);
}
function repositionAll() {
  for (const f of floating) if (f.panel) place(f.frame, f.panel);
}

/* ============================================================
   ChoiceGroup
   ============================================================ */
function choose(group, button) {
  if (!button || button.disabled) return;
  const buttons = [...group.querySelectorAll('.kl-choice-option')];
  buttons.forEach((b) => {
    const on = b === button;
    b.classList.toggle('is-on', on);
    b.setAttribute('aria-checked', on ? 'true' : 'false');
    b.tabIndex = on ? 0 : -1;
  });
  const hidden = group.querySelector('[data-kl-choice-value]');
  if (hidden) {
    hidden.value = button.dataset.value;
    emit(hidden, 'change');
  }
  emit(group, 'kl-choice', button.dataset.value);
  const st = stateOf(group);
  st.revealed = true;
  checkChoice(group);
}
function checkChoice(group) {
  if (group.getAttribute('aria-required') !== 'true') return true;
  const ok = !!group.querySelector('.kl-choice-option.is-on');
  if (stateOf(group).revealed) setMessage(group, ok ? null : 'error', msg('common.requiredField'));
  return ok;
}

/* ============================================================
   SearchField (remote) and CityField (by state)
   ============================================================ */
const searches = new WeakMap();
function searchOf(frame) {
  if (searches.has(frame)) return searches.get(frame);
  const s = {
    frame,
    input: frame.querySelector('[data-kl-search-input]'),
    hidden: frame.querySelector('[data-kl-search-value]'),
    loading: frame.querySelector('[data-kl-search-loading]'),
    clear: frame.querySelector('[data-kl-search-clear]'),
    results: [],
    active: 0,
    editing: false,
    seq: 0,
    timer: 0,
    panel: null,
    busy: false,
    cities: null,
  };
  s.id = s.input.id;
  searches.set(frame, s);
  return s;
}

function startSearch(frame) {
  const s = searchOf(frame);
  if (frame.dataset.klCityState) startCity(s);
}

async function runSearch(s) {
  const term = s.input.value.trim();
  const min = Number(s.frame.dataset.min || 1);
  if (term.length < min) {
    closeSearch(s);
    return;
  }
  const seq = ++s.seq;
  if (s.cities) {
    const t = normalize(term);
    s.results = s.cities.filter((c) => normalize(c.label).includes(t)).slice(0, 50);
    s.active = 0;
    openSearch(s);
    return;
  }
  const url = s.frame.dataset.url;
  if (!url) return;
  s.busy = true;
  s.loading.hidden = false;
  openSearch(s);
  try {
    const res = await fetch(`${url}${url.includes('?') ? '&' : '?'}q=${encodeURIComponent(term)}`, { headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
    const data = res.ok ? await res.json() : [];
    if (seq !== s.seq) return; // a newer search already went out: this answer is stale
    s.results = toItems(data);
  } catch {
    if (seq !== s.seq) return;
    s.results = [];
  }
  s.busy = false;
  s.loading.hidden = true;
  s.active = 0;
  if (s.editing) openSearch(s);
}

const toItems = (data) =>
  (Array.isArray(data) ? data : data?.data ?? []).map((r) => ({
    value: String(r.value ?? r.id ?? ''),
    label: String(r.label ?? r.name ?? ''),
    detail: r.detail ?? '',
    record: r,
  }));

function openSearch(s) {
  if (!s.panel) {
    closeAllFloating(s);
    s.panel = doc.createElement('div');
    s.panel.className = 'kl-select-panel';
    s.panel.addEventListener('mousedown', (e) => e.preventDefault());
    doc.body.append(s.panel);
    floating.add(s);
  }
  const ul = doc.createElement('ul');
  ul.id = `${s.id}-list`;
  ul.setAttribute('role', 'listbox');
  ul.className = 'kl-select-list';
  if (s.busy) ul.setAttribute('aria-busy', 'true');
  s.results.forEach((item, i) => {
    const li = doc.createElement('li');
    li.id = `${s.id}-op-${i}`;
    li.setAttribute('role', 'option');
    li.setAttribute('aria-selected', i === s.active ? 'true' : 'false');
    if (i === s.active) li.setAttribute('data-active', '');
    li.className = 'kl-select-option kl-search-field-option';
    const label = doc.createElement('span');
    label.textContent = item.label;
    li.append(label);
    if (item.detail) {
      const d = doc.createElement('span');
      d.className = 'kl-search-field-detail';
      d.textContent = item.detail;
      li.append(d);
    }
    li.addEventListener('mouseenter', () => {
      s.active = i;
      ul.querySelectorAll('[data-active]').forEach((x) => {
        x.removeAttribute('data-active');
        x.setAttribute('aria-selected', 'false');
      });
      li.setAttribute('data-active', '');
      li.setAttribute('aria-selected', 'true');
      s.input.setAttribute('aria-activedescendant', li.id);
    });
    li.addEventListener('click', () => pickResult(s, item));
    ul.append(li);
  });
  s.panel.replaceChildren(ul);
  if (!s.results.length) {
    const none = doc.createElement('div');
    none.className = 'kl-select-none';
    none.setAttribute('role', 'status');
    none.textContent = s.busy ? msg('common.searchingEllipsis') : s.frame.dataset.empty || msg('search.noResults');
    s.panel.append(none);
  }
  s.input.setAttribute('aria-expanded', 'true');
  if (s.results.length) s.input.setAttribute('aria-activedescendant', `${s.id}-op-${s.active}`);
  else s.input.removeAttribute('aria-activedescendant');
  place(s.frame, s.panel);
  doc.getElementById(`${s.id}-op-${s.active}`)?.scrollIntoView({ block: 'nearest' });
}

function closeSearch(s) {
  s.panel?.remove();
  s.panel = null;
  floating.delete(s);
  s.input.setAttribute('aria-expanded', 'false');
  s.input.removeAttribute('aria-activedescendant');
}

function setSearchValue(s, item) {
  s.hidden.value = item ? item.value : '';
  s.hidden.dataset.label = item ? item.label : '';
  s.input.value = item ? item.label : s.editing ? s.input.value : '';
  s.clear.hidden = !item || s.input.disabled;
  s.hidden.dispatchEvent(new CustomEvent('change', { bubbles: true, detail: item ? item.record ?? item : null }));
}

function pickResult(s, item) {
  s.editing = false;
  clearTimeout(s.timer);
  s.seq++;
  setSearchValue(s, item);
  closeSearch(s);
  s.input.focus();
  checkSearch(s);
}

function checkSearch(s) {
  if (!s.hidden.hasAttribute('data-kl-required')) return true;
  const ok = !!s.hidden.value;
  if (stateOf(s.frame).revealed) setMessage(s.input, ok ? null : 'error', msg('common.requiredField'));
  return ok;
}

function searchKey(s, e) {
  const open = !!s.panel;
  if (e.key === 'ArrowDown' && open) {
    e.preventDefault();
    s.active = Math.min(s.active + 1, s.results.length - 1);
    openSearch(s);
  } else if (e.key === 'ArrowUp' && open) {
    e.preventDefault();
    s.active = Math.max(s.active - 1, 0);
    openSearch(s);
  } else if (e.key === 'Enter' && open && s.results[s.active]) {
    e.preventDefault();
    pickResult(s, s.results[s.active]);
  } else if (e.key === 'Escape' && (open || s.editing)) {
    e.preventDefault();
    e.stopPropagation();
    leaveSearch(s);
  } else if (e.key === 'Tab') leaveSearch(s);
}

function leaveSearch(s) {
  closeSearch(s);
  if (s.editing) {
    s.editing = false;
    s.seq++;
    s.loading.hidden = true;
    s.input.value = s.hidden.dataset.label || '';
  }
}

/* city: the state's list comes once, typing filters it; changing the state clears the city */
function startCity(s) {
  const stateId = s.frame.dataset.klCityState;
  const stateSel = doc.getElementById(`${stateId}-native`) ?? doc.getElementById(stateId);
  if (!stateSel) return;
  s.cities = [];
  const load = async (clearValue) => {
    const uf = stateSel.value;
    if (clearValue && s.hidden.value) setSearchValue(s, null);
    s.input.disabled = !uf;
    s.frame.classList.toggle('is-disabled', !uf);
    s.input.placeholder = uf ? s.frame.dataset.klCityPlaceholder : s.frame.dataset.klCityChoose;
    s.cities = [];
    if (!uf) return;
    const url = s.frame.dataset.klCityUrl;
    try {
      const res = await fetch(`${url}${url.includes('?') ? '&' : '?'}uf=${encodeURIComponent(uf)}`, { headers: { Accept: 'application/json' } });
      if (stateSel.value === uf) s.cities = toItems(res.ok ? await res.json() : []);
    } catch {
      s.cities = [];
    }
  };
  stateSel.addEventListener('change', () => load(true));
  load(false);
}

function startFreeCity(input) {
  const stateId = input.dataset.klCityState;
  const stateSel = doc.getElementById(`${stateId}-native`) ?? doc.getElementById(stateId);
  stateSel?.addEventListener('change', () => {
    if (input.value) {
      input.value = '';
      emit(input, 'input');
    }
  });
}

/* ============================================================
   Picklist
   ============================================================ */
const lists = (root) => ({ source: root.querySelector('[data-side="source"] .kl-picklist-list'), target: root.querySelector('[data-side="target"] .kl-picklist-list') });
const itemsOf = (ul, onlyVisible = true) => [...ul.querySelectorAll('.kl-picklist-item')].filter((li) => !onlyVisible || !li.hidden);
const sideOf = (el) => el.closest('[data-side]')?.dataset.side;

function paintPicklist(root, announce) {
  const { source, target } = lists(root);
  for (const ul of [source, target]) {
    const all = itemsOf(ul, false);
    const visible = itemsOf(ul);
    const col = ul.closest('.kl-picklist-col');
    col.querySelector('[data-kl-picklist-count]').textContent = String(all.length);
    const empty = ul.querySelector('[data-kl-picklist-empty]');
    empty.hidden = visible.length > 0;
    empty.textContent = all.length ? empty.dataset.nothing : empty.dataset.none;
    ul.append(empty);
    let active = Number(ul.dataset.active || 0);
    active = Math.max(0, Math.min(active, visible.length - 1));
    ul.dataset.active = String(active);
    visible.forEach((li, i) => {
      li.id = `${ul.id}-${i}`;
      li.toggleAttribute('data-active', i === active);
    });
    itemsOf(ul, false).filter((li) => li.hidden).forEach((li) => li.removeAttribute('data-active'));
    if (visible.length) ul.setAttribute('aria-activedescendant', `${ul.id}-${active}`);
    else ul.removeAttribute('aria-activedescendant');
  }
  const disabled = root.classList.contains('is-disabled');
  const btn = (a) => root.querySelector(`[data-kl-picklist-move="${a}"]`);
  const marked = (ul) => itemsOf(ul).some((li) => li.getAttribute('aria-selected') === 'true');
  btn('source-marked').disabled = disabled || !marked(source);
  btn('source-all').disabled = disabled || !itemsOf(source).length;
  btn('target-marked').disabled = disabled || !marked(target);
  btn('target-all').disabled = disabled || !itemsOf(target).length;
  const inputs = root.querySelector('[data-kl-picklist-inputs]');
  inputs.replaceChildren(
    ...itemsOf(target, false).map((li) => {
      const i = doc.createElement('input');
      i.type = 'hidden';
      i.name = `${root.dataset.name}[]`;
      i.value = li.dataset.value;
      return i;
    }),
  );
  if (announce !== undefined) root.querySelector('[data-kl-picklist-live]').textContent = announce;
  if (stateOf(root).revealed) checkPicklist(root);
}

function checkPicklist(root) {
  if (!root.hasAttribute('data-kl-required')) return true;
  const ok = itemsOf(lists(root).target, false).length > 0;
  setMessage(root, ok ? null : 'error', msg('common.requiredField'));
  return ok;
}

function transfer(root, from, items) {
  if (!items.length || root.classList.contains('is-disabled')) return;
  const l = lists(root);
  const dest = from === 'source' ? l.target : l.source;
  for (const li of items) {
    li.setAttribute('aria-selected', 'false');
    li.hidden = false;
    dest.append(li);
  }
  // the destination's filter still applies to what arrived
  applyFilter(dest);
  const title = dest.closest('.kl-picklist-col').querySelector('.kl-picklist-head span').textContent;
  stateOf(root).revealed = true;
  paintPicklist(root, items.length === 1 ? msg('picklist.moved', { name: items[0].textContent.trim(), target: title }) : msg('picklist.movedMany', { n: items.length, target: title }));
  emit(root, 'change');
}

function applyFilter(ul) {
  const input = ul.closest('.kl-picklist-col').querySelector('[data-kl-picklist-filter]');
  const term = normalize(input?.value.trim() ?? '');
  itemsOf(ul, false).forEach((li) => (li.hidden = !!term && !normalize(li.textContent).includes(term)));
}

function picklistKey(ul, e) {
  const root = ul.closest('[data-kl-picklist]');
  const side = sideOf(ul);
  const list = itemsOf(ul);
  const i = Math.min(Number(ul.dataset.active || 0), list.length - 1);
  const item = list[i];
  const focusTo = (n) => {
    ul.dataset.active = String(Math.max(0, Math.min(list.length - 1, n)));
    paintPicklist(root);
    doc.getElementById(`${ul.id}-${ul.dataset.active}`)?.scrollIntoView({ block: 'nearest' });
  };
  const filtered = !!ul.closest('.kl-picklist-col').querySelector('[data-kl-picklist-filter]')?.value;
  if (e.altKey && root.dataset.reorder === 'true' && item && (e.key === 'ArrowUp' || e.key === 'ArrowDown')) {
    e.preventDefault();
    if (filtered) return; // reordering with an active filter would scramble the real position
    const step = e.key === 'ArrowUp' ? -1 : 1;
    const other = list[i + step];
    if (!other) return;
    step < 0 ? other.before(item) : other.after(item);
    ul.dataset.active = String(i + step);
    paintPicklist(root, msg('picklist.position', { name: item.textContent.trim(), n: i + step + 1 }));
    emit(root, 'change');
    return;
  }
  switch (e.key) {
    case 'ArrowDown':
    case 'ArrowUp':
      e.preventDefault();
      focusTo(i + (e.key === 'ArrowDown' ? 1 : -1));
      break;
    case 'Home':
      e.preventDefault();
      focusTo(0);
      break;
    case 'End':
      e.preventDefault();
      focusTo(list.length - 1);
      break;
    case ' ':
      e.preventDefault();
      if (item) {
        item.setAttribute('aria-selected', item.getAttribute('aria-selected') === 'true' ? 'false' : 'true');
        paintPicklist(root);
      }
      break;
    case 'Enter': {
      e.preventDefault();
      const checked = list.filter((li) => li.getAttribute('aria-selected') === 'true');
      transfer(root, side, checked.length ? checked : item ? [item] : []);
      break;
    }
  }
}

let dragged = null;
function startPicklist(root) {
  root.addEventListener('dragstart', (e) => {
    const li = e.target.closest?.('.kl-picklist-item');
    if (!li || root.dataset.dragdrop !== 'true') return;
    dragged = li;
    e.dataTransfer.effectAllowed = 'move';
    e.dataTransfer.setData('text/plain', li.dataset.value);
  });
  root.addEventListener('dragover', (e) => {
    if (dragged && root.contains(dragged) && e.target.closest?.('.kl-picklist-list')) e.preventDefault();
  });
  root.addEventListener('drop', (e) => {
    const ul = e.target.closest?.('.kl-picklist-list');
    if (!dragged || !ul || !root.contains(dragged)) return;
    e.preventDefault();
    const li = dragged;
    dragged = null;
    const from = sideOf(li);
    if (from !== sideOf(ul)) {
      transfer(root, from, [li]);
      return;
    }
    const before = e.target.closest('.kl-picklist-item');
    if (root.dataset.reorder !== 'true' || !before || before === li) return;
    before.before(li);
    paintPicklist(root, msg('picklist.reordered', { name: li.textContent.trim() }));
    emit(root, 'change');
  });
  paintPicklist(root);
}

/* ============================================================
   AttachmentField + viewer
   ============================================================ */
const attachments = new WeakMap();
const keyOf = (f) => `${f.name}|${f.size}`;

export function formatBytes(bytes) {
  if (!bytes || bytes < 0) return '0 B';
  const units = ['B', 'KB', 'MB', 'GB', 'TB'];
  let v = bytes;
  let i = 0;
  while (v >= 1024 && i < units.length - 1) {
    v /= 1024;
    i++;
  }
  if (i === 0) return `${v} B`;
  return `${v < 10 ? v.toFixed(1) : Math.round(v)} ${units[i]}`;
}

const ext = (name) => /\.([a-z0-9]+)$/i.exec(name ?? '')?.[1]?.toLowerCase() ?? '';
export function fileKind(type, name = '') {
  const t = (type ?? '').toLowerCase();
  const e = ext(name);
  if (t.startsWith('image/') || /^(png|jpe?g|gif|webp|svg|bmp|avif)$/.test(e)) return 'image';
  if (t === 'application/pdf' || e === 'pdf') return 'pdf';
  if (t.startsWith('video/') || /^(mp4|webm|ogv|mov|mkv|avi)$/.test(e)) return 'video';
  if (t.startsWith('audio/') || /^(mp3|wav|ogg|m4a|aac|flac)$/.test(e)) return 'audio';
  return 'other';
}

function attachmentOf(root) {
  if (!attachments.has(root)) attachments.set(root, { dt: new DataTransfer(), urls: new Map(), index: 0, rejected: '' });
  return attachments.get(root);
}

function addFiles(root, fileList) {
  const a = attachmentOf(root);
  const input = root.querySelector('[data-kl-attachment-input]');
  if (!fileList?.length || input.disabled) return;
  stateOf(root).touched = true;
  const max = Number(root.dataset.maxSize || 0);
  const multiple = root.dataset.multiple === 'true';
  const tooLarge = [];
  const accepted = [];
  for (const f of fileList) {
    if (max && f.size > max) tooLarge.push(f.name);
    else accepted.push(f);
  }
  a.rejected = tooLarge.length ? msg('attachment.exceeds', { n: tooLarge.length, names: joinNames(tooLarge), size: root.dataset.maxLabel }) : '';
  const list = root.querySelector('[data-kl-attachment-list]');
  if (accepted.length) {
    if (!multiple) {
      a.dt = new DataTransfer();
      list.replaceChildren();
    }
    const existing = new Set([...list.children].map((li) => keyOf(JSON.parse(li.dataset.file))));
    for (const f of multiple ? accepted : accepted.slice(0, 1)) {
      if (existing.has(keyOf(f))) continue;
      a.dt.items.add(f);
      let url = a.urls.get(keyOf(f));
      if (!url) {
        url = URL.createObjectURL(f);
        a.urls.set(keyOf(f), url);
      }
      list.append(attachmentItem(root, { name: f.name, size: f.size, type: f.type, url }));
    }
    input.files = a.dt.files;
  }
  list.hidden = !list.children.length;
  checkAttachment(root);
  emit(root, 'change');
}

function joinNames(names) {
  if (names.length < 2) return names.join('');
  return `${names.slice(0, -1).join(', ')} ${msg('join.and')} ${names[names.length - 1]}`;
}

function attachmentItem(root, f) {
  const li = doc.createElement('li');
  li.className = 'kl-attachment-item';
  li.dataset.file = JSON.stringify(f);
  li.dataset.session = 'true';
  const open = doc.createElement('button');
  open.type = 'button';
  open.className = 'kl-attachment-open';
  open.setAttribute('data-kl-attachment-open', '');
  open.title = msg('attachment.view', { name: f.name });
  const thumb = doc.createElement('span');
  thumb.className = 'kl-attachment-thumb';
  if (fileKind(f.type, f.name) === 'image' && f.url) {
    const img = doc.createElement('img');
    img.src = f.url;
    img.alt = '';
    thumb.append(img);
  } else thumb.append(iconFor(root, f));
  const text = doc.createElement('span');
  text.className = 'kl-attachment-text';
  const name = doc.createElement('span');
  name.className = 'kl-attachment-name';
  name.textContent = f.name;
  const size = doc.createElement('span');
  size.className = 'kl-attachment-size';
  size.textContent = formatBytes(f.size);
  text.append(name, size);
  open.append(thumb, text);
  const remove = doc.createElement('button');
  remove.type = 'button';
  remove.className = 'kl-row-action kl-row-action--danger';
  remove.setAttribute('data-kl-attachment-remove', '');
  remove.setAttribute('aria-label', msg('attachment.removeName', { name: f.name }));
  remove.title = remove.getAttribute('aria-label');
  remove.innerHTML = ICON_X;
  li.append(open, remove);
  return li;
}

/** Lucide icons the attachment list and the viewer need, from the <template> the Blade prints. */
function iconFor(root, f) {
  const kind = fileKind(f.type, f.name);
  const t = (f.type ?? '').toLowerCase();
  const e = ext(f.name);
  const name =
    kind === 'image' ? 'image' : kind === 'pdf' ? 'file-text' : kind === 'video' ? 'video' : kind === 'audio' ? 'volume-2'
      : t.includes('word') || /^docx?$/.test(e) ? 'file-type'
        : t.includes('excel') || t.includes('spreadsheet') || /^(xlsx?|csv)$/.test(e) ? 'file-spreadsheet'
          : t.includes('zip') || t.includes('compressed') || /^(zip|rar|7z)$/.test(e) ? 'package' : 'file';
  const tpl = doc.querySelector('template[data-kl-file-icons]');
  const icon = tpl?.content.querySelector(`[data-icon="${name}"] svg`) ?? tpl?.content.querySelector('[data-icon="file"] svg');
  return icon ? icon.cloneNode(true) : doc.createTextNode('');
}

function removeAttachment(root, li) {
  const a = attachmentOf(root);
  const f = JSON.parse(li.dataset.file);
  if (li.dataset.session) {
    const dt = new DataTransfer();
    for (const file of a.dt.files) if (keyOf(file) !== keyOf(f)) dt.items.add(file);
    a.dt = dt;
    root.querySelector('[data-kl-attachment-input]').files = dt.files;
  }
  li.remove();
  const list = root.querySelector('[data-kl-attachment-list]');
  list.hidden = !list.children.length;
  stateOf(root).touched = true;
  checkAttachment(root);
  emit(root, 'change');
}

function checkAttachment(root) {
  const a = attachmentOf(root);
  const st = stateOf(root);
  const count = root.querySelector('[data-kl-attachment-list]').children.length;
  const min = Number(root.dataset.min || 0);
  const input = root.querySelector('[data-kl-attachment-input]');
  const missing = min > 0 && count < min && (st.touched || st.revealed);
  const error = a.rejected || (missing ? msg('attachment.minFiles', { n: min }) : '');
  root.querySelector('[data-kl-attachment-zone]').classList.toggle('is-invalid', !!error);
  setMessage(input, error ? 'error' : null, error);
  return !(min > 0 && count < min);
}

/** The files of the field, in order (for the viewer). */
const filesOf = (root) => [...root.querySelector('[data-kl-attachment-list]').children].map((li) => JSON.parse(li.dataset.file));

function showAttachment(root, index) {
  const files = filesOf(root);
  if (!files.length) return;
  const a = attachmentOf(root);
  a.index = Math.max(0, Math.min(index, files.length - 1));
  const f = files[a.index];
  const dialog = doc.getElementById(root.dataset.viewer);
  const box = dialog.querySelector('[data-kl-attachment-dialog]') ?? dialog;
  box.querySelector('.kl-dialog-title').textContent = f.name || msg('attachment.attachment');
  const sub = box.querySelector('.kl-dialog-sub');
  if (sub) sub.textContent = f.size ? formatBytes(f.size) : '';
  const stage = box.querySelector('[data-kl-attachment-stage]');
  stage.replaceChildren(...buildViewer(root, f).childNodes);
  stage.querySelectorAll('[data-kl-viewer-image]').forEach(resetImage);
  const footer = box.querySelector('.kl-dialog-footer');
  if (footer) footer.hidden = files.length < 2;
  const pos = box.querySelector('[data-kl-gallery-pos]');
  if (pos) pos.textContent = (box.getAttribute('data-kl-gallery-counter') || '{n} / {total}').replace('{n}', String(a.index + 1)).replace('{total}', String(files.length));
  const [prev, next] = box.querySelectorAll('[data-kl-attachment-step]');
  if (prev) prev.disabled = a.index === 0;
  if (next) next.disabled = a.index === files.length - 1;
}

/** The FileViewer markup for one attachment (same as <x-kole::file-viewer>). */
function buildViewer(root, f) {
  const wrap = doc.createElement('div');
  const kind = fileKind(f.type, f.name);
  const url = (f.url ?? '').trim();
  if (!url || kind === 'other') {
    const box = doc.createElement('div');
    box.className = 'kl-viewer-unavailable';
    const empty = doc.createElement('div');
    empty.className = 'kl-empty';
    const icon = doc.createElement('div');
    icon.className = 'kl-empty-icon';
    icon.append(iconFor(root, f));
    const title = doc.createElement('div');
    title.className = 'kl-empty-title';
    title.textContent = url ? msg('attachment.previewUnavailable') : msg('attachment.fileUnavailable');
    empty.append(icon, title);
    const detail = [f.name, f.size ? formatBytes(f.size) : ''].filter(Boolean).join(' · ');
    if (detail) {
      const d = doc.createElement('div');
      d.className = 'kl-empty-desc';
      d.textContent = detail;
      empty.append(d);
    }
    if (url) {
      const actions = doc.createElement('div');
      actions.className = 'kl-empty-actions';
      const link = doc.createElement('a');
      link.className = 'kl-viewer-download';
      link.href = url;
      link.download = f.name;
      link.target = '_blank';
      link.rel = 'noreferrer';
      const dl = doc.querySelector('template[data-kl-file-icons]')?.content.querySelector('[data-icon="download"] svg');
      if (dl) link.append(dl.cloneNode(true));
      link.append(msg('download'));
      actions.append(link);
      empty.append(actions);
    }
    box.append(empty);
    wrap.append(box);
  } else if (kind === 'image') {
    const tpl = doc.querySelector('template[data-kl-viewer-image-tpl]');
    const node = tpl.content.querySelector('[data-kl-viewer-image]').cloneNode(true);
    node.querySelector('img').src = url;
    node.querySelector('.kl-viewer-stage').setAttribute('aria-label', f.name ? msg('attachment.imageOf', { name: f.name }) : msg('attachment.image'));
    wrap.append(node);
  } else if (kind === 'pdf') {
    const frame = doc.createElement('iframe');
    frame.className = 'kl-viewer-pdf';
    frame.src = url;
    frame.title = f.name || msg('attachment.pdf');
    wrap.append(frame);
  } else if (kind === 'video') {
    const v = doc.createElement('video');
    v.className = 'kl-viewer-video';
    v.src = url;
    v.controls = true;
    v.preload = 'metadata';
    wrap.append(v);
  } else {
    const box = doc.createElement('div');
    box.className = 'kl-viewer-audio';
    const name = doc.createElement('span');
    name.className = 'kl-viewer-audio-name';
    name.textContent = f.name;
    const audio = doc.createElement('audio');
    audio.src = url;
    audio.controls = true;
    audio.preload = 'metadata';
    box.append(iconFor(root, f), name, audio);
    wrap.append(box);
  }
  return wrap;
}

/* ---------- image viewer: zoom, rotate, drag ---------- */
const LEVELS = [1, 1.5, 2, 3, 4];
const images = new WeakMap();
function imageOf(box) {
  if (!images.has(box)) images.set(box, { level: 0, rotation: 0, x: 0, y: 0, drag: null });
  return images.get(box);
}
function resetImage(box) {
  images.delete(box);
  paintImage(box);
}
function paintImage(box) {
  const st = imageOf(box);
  const zoom = LEVELS[st.level];
  const img = box.querySelector('.kl-viewer-stage img');
  if (img) img.style.transform = `translate(${st.x}px, ${st.y}px) scale(${zoom}) rotate(${st.rotation}deg)`;
  box.querySelector('.kl-viewer-stage')?.classList.toggle('is-zoomed', zoom > 1);
  const label = box.querySelector('[data-kl-viewer-zoom]');
  if (label) label.textContent = `${Math.round(zoom * 100)}%`;
  const out = box.querySelector('[data-kl-viewer-action="out"]');
  const inn = box.querySelector('[data-kl-viewer-action="in"]');
  if (out) out.disabled = st.level === 0;
  if (inn) inn.disabled = st.level === LEVELS.length - 1;
}
function clampPan(box, x, y) {
  const st = imageOf(box);
  const r = box.querySelector('.kl-viewer-stage').getBoundingClientRect();
  const zoom = LEVELS[st.level];
  // the image never leaves the visible area completely
  const mx = (r.width * (zoom - 1)) / 2 + r.width * 0.25;
  const my = (r.height * (zoom - 1)) / 2 + r.height * 0.25;
  return [Math.max(-mx, Math.min(mx, x)), Math.max(-my, Math.min(my, y))];
}
function imageAction(box, action) {
  const st = imageOf(box);
  if (action === 'in' || action === 'out') {
    st.level = Math.max(0, Math.min(LEVELS.length - 1, st.level + (action === 'in' ? 1 : -1)));
    if (st.level === 0) st.x = st.y = 0;
  } else if (action === 'fit') {
    st.level = 0;
    st.x = st.y = 0;
  } else if (action === 'rotate') {
    st.rotation = (st.rotation + 90) % 360;
    st.x = st.y = 0;
  } else if (action === 'toggle') {
    st.level = st.level === 0 ? LEVELS.indexOf(2) : 0;
    st.x = st.y = 0;
  }
  paintImage(box);
}

/* ============================================================
   Form: trying to save reveals every message (like kole-react's Form)
   ============================================================ */
function revealForm(form) {
  let first = null;
  const mark = (el, ok) => {
    if (!ok && !first) first = el;
  };
  form.querySelectorAll('input, textarea').forEach((el) => {
    if (!validated(el)) return;
    const st = stateOf(el);
    st.revealed = true;
    st.server = false;
    refresh(el);
    mark(el, el.validity.valid); // checkValidity() would fire `invalid` again
  });
  form.querySelectorAll('select[data-kl-select][required]').forEach((sel) => {
    const s = selects.get(sel);
    const ok = sel.validity.valid;
    if (s) setMessage(s.trigger, ok ? null : 'error', sel.dataset.klRequiredMessage || msg('common.requiredField'));
    mark(s?.trigger ?? sel, ok);
  });
  form.querySelectorAll('[data-kl-choice][aria-required="true"]').forEach((g) => {
    stateOf(g).revealed = true;
    mark(g.querySelector('.kl-choice-option'), checkChoice(g));
  });
  form.querySelectorAll('[data-kl-search-field]').forEach((f) => {
    const s = searchOf(f);
    stateOf(f).revealed = true;
    mark(s.input, checkSearch(s));
  });
  form.querySelectorAll('[data-kl-picklist]').forEach((root) => {
    stateOf(root).revealed = true;
    mark(lists(root).source, checkPicklist(root));
  });
  form.querySelectorAll('[data-kl-attachment]').forEach((root) => {
    stateOf(root).revealed = true;
    mark(root.querySelector('[data-kl-attachment-zone]'), checkAttachment(root));
  });
  form.querySelectorAll('.kl-check-wrap input.kl-check-in[aria-required="true"]').forEach((box) => {
    stateOf(box).revealed = true;
    mark(box, checkBox(box));
  });
  return first;
}

/* ---------- required checkbox (e.g. "I accept the terms"): its message sits below the box ---------- */
function checkBox(box) {
  const wrap = box.closest('.kl-check-wrap');
  const ok = box.checked;
  const old = [...wrap.children].find((c) => c.classList.contains('kl-field-msg--danger'));
  if (ok) {
    old?.remove();
    box.removeAttribute('aria-invalid');
    box.removeAttribute('aria-describedby');
    return true;
  }
  if (!old) {
    const node = doc.createElement('span');
    node.className = 'kl-field-msg kl-field-msg--danger';
    node.setAttribute('role', 'alert');
    node.id = `${box.id}-msg`;
    node.textContent = box.dataset.klRequiredMessage || msg('common.requiredField');
    wrap.append(node);
  }
  box.setAttribute('aria-invalid', 'true');
  box.setAttribute('aria-describedby', `${box.id}-msg`);
  return false;
}

/* ---------- inline field: the label overlaps, the value is indented by its measured width ---------- */
const labelObserver = typeof ResizeObserver === 'function'
  ? new ResizeObserver((entries) => {
      for (const e of entries) e.target.parentElement?.style.setProperty('--rotulo-w', `${e.target.offsetWidth}px`);
    })
  : null;
function measureInline(field) {
  const label = field.querySelector(':scope > .kl-field-label-inline');
  if (!label) return;
  field.style.setProperty('--rotulo-w', `${label.offsetWidth}px`);
  labelObserver?.observe(label);
}

/* ============================================================
   Start (the page, or HTML that arrived later through Kole.start)
   ============================================================ */
export function startFields(root = doc) {
  const all = (selector) => [...(root instanceof Element && root.matches(selector) ? [root] : []), ...root.querySelectorAll(selector)];
  all('.kl-field--inline').forEach(measureInline);
  all('select[data-kl-select]').forEach(enhanceSelect);
  all('[data-kl-search-field]').forEach(startSearch);
  all('input[data-kl-city-state]').forEach(startFreeCity);
  all('[data-kl-picklist]').forEach(startPicklist);
  all('input[data-kl-policy]').forEach((input) => {
    paintStrength(input);
    paintRequirements(input);
  });
  all('[data-kl-viewer-image]').forEach(paintImage);
  all('input[data-kl-type]').forEach((i) => {
    // a value that came from the server already shows its warning (Blade); the state starts here
    stateOf(i);
  });
}

export function startFieldEvents() {
  doc.addEventListener('input', (e) => {
    const t = e.target;
    if (t.matches?.('[data-kl-search-input]')) {
      const s = searchOf(t.closest('[data-kl-search-field]'));
      s.editing = true;
      if (s.hidden.value) setSearchValue(s, null); // the typed text no longer matches the chosen record
      s.clear.hidden = true;
      clearTimeout(s.timer);
      const delay = Number(s.frame.dataset.delay ?? 300);
      if (t.value.trim().length < Number(s.frame.dataset.min || 1)) {
        s.seq++;
        s.loading.hidden = true;
        closeSearch(s);
      } else s.timer = setTimeout(() => runSearch(s), delay);
      return;
    }
    if (t.matches?.('[data-kl-picklist-filter]')) {
      const ul = t.closest('.kl-picklist-col').querySelector('.kl-picklist-list');
      applyFilter(ul);
      ul.dataset.active = '0';
      paintPicklist(t.closest('[data-kl-picklist]'));
      return;
    }
    if (validated(t)) onTyping(t);
  });

  doc.addEventListener('focusout', (e) => {
    const t = e.target;
    if (validated(t)) {
      const st = stateOf(t);
      if (st.touched) {
        st.revealed = true;
        refresh(t);
      }
    } else if (t.matches?.('[data-kl-search-input]')) {
      const frame = t.closest('[data-kl-search-field]');
      const s = searchOf(frame);
      setTimeout(() => {
        if (doc.activeElement === t) return;
        leaveSearch(s);
        stateOf(frame).revealed = true;
        checkSearch(s);
      });
    }
  });

  doc.addEventListener('keydown', (e) => {
    const t = e.target;
    if (!(t instanceof Element)) return;
    if (t.matches('[data-kl-search-input]')) searchKey(searchOf(t.closest('[data-kl-search-field]')), e);
    else if (t.matches('.kl-picklist-list')) picklistKey(t, e);
    else if (t.matches('.kl-choice-option')) {
      const step = e.key === 'ArrowRight' || e.key === 'ArrowDown' ? 1 : e.key === 'ArrowLeft' || e.key === 'ArrowUp' ? -1 : 0;
      if (!step) return;
      e.preventDefault();
      const group = t.closest('[data-kl-choice]');
      const buttons = [...group.querySelectorAll('.kl-choice-option')];
      let j = buttons.indexOf(t);
      for (let n = 0; n < buttons.length; n++) {
        j = (j + step + buttons.length) % buttons.length;
        if (!buttons[j].disabled) break;
      }
      choose(group, buttons[j]);
      buttons[j].focus();
    } else if (t.matches('[data-kl-viewer-image] .kl-viewer-stage')) {
      const box = t.closest('[data-kl-viewer-image]');
      const map = { '+': 'in', '=': 'in', '-': 'out', _: 'out', 0: 'fit', r: 'rotate', R: 'rotate' };
      if (!map[e.key]) return;
      e.preventDefault();
      imageAction(box, map[e.key]);
    } else if ((e.key === 'ArrowLeft' || e.key === 'ArrowRight') && !t.closest('video, audio, input, textarea, select, [contenteditable]')) {
      // ← → page through the open attachment viewer
      const box = doc.querySelector('.kl-overlay:not([hidden]) [data-kl-attachment-dialog]');
      const root = box && doc.querySelector(`[data-kl-attachment][data-viewer="${CSS.escape(box.closest('.kl-overlay').id)}"]`);
      if (root) showAttachment(root, attachmentOf(root).index + (e.key === 'ArrowLeft' ? -1 : 1));
    }
  });

  doc.addEventListener('click', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    // outside click closes the floating panels
    for (const f of [...floating]) if (!f.frame.contains(t) && !f.panel?.contains(t)) (f.sel ? closeSelect : closeSearch)(f);

    const option = t.closest('[data-kl-choice] .kl-choice-option');
    if (option) return choose(option.closest('[data-kl-choice]'), option);

    const clear = t.closest('[data-kl-search-clear]');
    if (clear) {
      const s = searchOf(clear.closest('[data-kl-search-field]'));
      setSearchValue(s, null);
      s.input.focus();
      return checkSearch(s);
    }

    const item = t.closest('.kl-picklist-item');
    if (item) {
      const root = item.closest('[data-kl-picklist]');
      if (root.classList.contains('is-disabled')) return;
      const ul = item.closest('.kl-picklist-list');
      const additive = e.ctrlKey || e.metaKey;
      if (!additive) itemsOf(ul).forEach((li) => li !== item && li.setAttribute('aria-selected', 'false'));
      item.setAttribute('aria-selected', additive && item.getAttribute('aria-selected') === 'true' ? 'false' : 'true');
      ul.dataset.active = String(itemsOf(ul).indexOf(item));
      return paintPicklist(root);
    }
    const move = t.closest('[data-kl-picklist-move]');
    if (move && !move.disabled) {
      const root = move.closest('[data-kl-picklist]');
      const [side, which] = move.dataset.klPicklistMove.split('-');
      const visible = itemsOf(lists(root)[side]);
      return transfer(root, side, which === 'all' ? visible : visible.filter((li) => li.getAttribute('aria-selected') === 'true'));
    }

    const zone = t.closest('[data-kl-attachment-zone]');
    if (zone && !t.matches('input[type="file"]')) return zone.querySelector('input[type="file"]').click();
    const open = t.closest('[data-kl-attachment-open]');
    if (open) {
      const root = open.closest('[data-kl-attachment]');
      const li = open.closest('li');
      window.Kole?.openDialog(root.dataset.viewer);
      return showAttachment(root, [...li.parentElement.children].indexOf(li));
    }
    const remove = t.closest('[data-kl-attachment-remove]');
    if (remove) return removeAttachment(remove.closest('[data-kl-attachment]'), remove.closest('li'));
    const step = t.closest('[data-kl-attachment-step]');
    if (step && !step.disabled) {
      const box = step.closest('.kl-overlay');
      const root = doc.querySelector(`[data-kl-attachment][data-viewer="${CSS.escape(box.id)}"]`);
      if (root) showAttachment(root, attachmentOf(root).index + Number(step.dataset.klAttachmentStep));
      return;
    }

    const action = t.closest('[data-kl-viewer-action]');
    if (action && !action.disabled) imageAction(action.closest('[data-kl-viewer-image]'), action.dataset.klViewerAction);
  });

  doc.addEventListener('dblclick', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    const item = t?.closest('.kl-picklist-item');
    if (item) {
      const root = item.closest('[data-kl-picklist]');
      return transfer(root, sideOf(item), [item]);
    }
    const stage = t?.closest('[data-kl-viewer-image] .kl-viewer-stage');
    if (stage) imageAction(stage.closest('[data-kl-viewer-image]'), 'toggle');
  });

  doc.addEventListener('change', (e) => {
    const t = e.target;
    // a required checkbox: once checked, its message goes away (the server's one included)
    if (t.matches?.('.kl-check-wrap input.kl-check-in[aria-required="true"]') && (t.checked || stateOf(t).revealed)) checkBox(t);
    if (t.matches?.('[data-kl-attachment-input]')) {
      const root = t.closest('[data-kl-attachment]');
      const picked = [...t.files];
      // the input now holds only the new choice: put back what was already in the session
      t.files = attachmentOf(root).dt.files;
      addFiles(root, picked);
    }
  });

  // drag files onto the zone
  doc.addEventListener('dragover', (e) => {
    const zone = e.target.closest?.('[data-kl-attachment-zone]');
    if (!zone || !e.dataTransfer?.types.includes('Files')) return;
    e.preventDefault();
    if (!zone.classList.contains('is-disabled')) zone.classList.add('is-over');
  });
  doc.addEventListener('dragleave', (e) => e.target.closest?.('[data-kl-attachment-zone]')?.classList.remove('is-over'));
  doc.addEventListener('drop', (e) => {
    const zone = e.target.closest?.('[data-kl-attachment-zone]');
    if (!zone || !e.dataTransfer?.files.length) return;
    e.preventDefault();
    zone.classList.remove('is-over');
    addFiles(zone.closest('[data-kl-attachment]'), [...e.dataTransfer.files]);
  });

  // image viewer: drag when zoomed
  doc.addEventListener('pointerdown', (e) => {
    const stage = e.target.closest?.('[data-kl-viewer-image] .kl-viewer-stage');
    if (!stage) return;
    const box = stage.closest('[data-kl-viewer-image]');
    const st = imageOf(box);
    if (st.level === 0) return;
    stage.setPointerCapture(e.pointerId);
    st.drag = { x: e.clientX, y: e.clientY, px: st.x, py: st.y, box };
    images.set(stage, st);
  });
  doc.addEventListener('pointermove', (e) => {
    const stage = e.target.closest?.('.kl-viewer-stage');
    const st = stage && images.get(stage);
    if (!st?.drag) return;
    [st.x, st.y] = clampPan(st.drag.box, st.drag.px + e.clientX - st.drag.x, st.drag.py + e.clientY - st.drag.y);
    paintImage(st.drag.box);
  });
  const endDrag = (e) => {
    const stage = e.target.closest?.('.kl-viewer-stage');
    const st = stage && images.get(stage);
    if (st) st.drag = null;
  };
  doc.addEventListener('pointerup', endDrag);
  doc.addEventListener('pointercancel', endDrag);

  // trying to save: the browser's own bubble gives way to the field's message
  doc.addEventListener(
    'invalid',
    (e) => {
      const el = e.target;
      if (!el.closest?.('.kl-field')) return;
      e.preventDefault();
      const form = el.form;
      if (form && !form._klRevealing) {
        form._klRevealing = true;
        setTimeout(() => {
          revealForm(form)?.focus();
          form._klRevealing = false;
        });
      }
    },
    true,
  );
  doc.addEventListener(
    'submit',
    (e) => {
      const form = e.target;
      const first = revealForm(form);
      if (first) {
        e.preventDefault();
        e.stopImmediatePropagation();
        first.focus();
      }
    },
    true,
  );

  // form.reset(): the fields go back to their initial state, messages included
  doc.addEventListener('reset', (e) => {
    const form = e.target;
    setTimeout(() => {
      form.querySelectorAll('input, textarea').forEach((el) => {
        if (!validated(el)) return;
        state.delete(el);
        el.setCustomValidity('');
        setMessage(el, null);
      });
      form.querySelectorAll('[data-kl-search-field]').forEach((f) => {
        const s = searchOf(f);
        state.delete(f);
        s.hidden.dataset.label = s.hidden.defaultValue ? s.hidden.dataset.label : '';
        s.input.value = s.hidden.dataset.label;
        s.clear.hidden = !s.hidden.value;
        setMessage(s.input, null);
      });
      form.querySelectorAll('[data-kl-attachment]').forEach((root) => {
        attachments.delete(root);
        state.delete(root);
        root.querySelectorAll('[data-kl-attachment-list] li[data-session]').forEach((li) => li.remove());
        const list = root.querySelector('[data-kl-attachment-list]');
        list.hidden = !list.children.length;
        setMessage(root.querySelector('[data-kl-attachment-input]'), null);
        root.querySelector('[data-kl-attachment-zone]').classList.remove('is-invalid');
      });
      form.querySelectorAll('select[data-kl-select]').forEach((sel) => {
        const s = selects.get(sel);
        if (s) {
          paintSelect(s);
          setMessage(s.trigger, null);
        }
      });
    });
  });

  window.addEventListener('resize', repositionAll);
  doc.addEventListener('scroll', repositionAll, true);
}
