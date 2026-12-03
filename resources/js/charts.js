/* ============================================================
   celke/kole-laravel — charts (kole-react's Cartesian / DonutChart engines, in vanilla JS).
   The Blade (<x-kole::line-chart>, bar-chart, combo-chart, scatter-chart, donut-chart) prints the frame,
   the legend, the "view data" table and the config (JSON); this module draws the SVG at
   the container's width and redraws it when the width changes. No inline style attribute:
   positions go through CSSOM.
   ============================================================ */

const doc = document;
const NS = 'http://www.w3.org/2000/svg';
const lang = () => doc.documentElement.lang || 'pt-BR';

/* ---------- formatting ---------- */
const nf = (opts) => new Intl.NumberFormat(lang(), opts);
const num = (v) => nf({ maximumFractionDigits: 2 }).format(v);
const PRESETS = {
  currency: (v) => nf({ style: 'currency', currency: 'BRL' }).format(v),
  percent: (v) => nf({ style: 'percent', maximumFractionDigits: 1 }).format(v / 100),
  integer: (v) => nf({ maximumFractionDigits: 0 }).format(v),
  currencyWhole: (v) => nf({ style: 'currency', currency: 'BRL', maximumFractionDigits: 0 }).format(v),
  // R$ 12,4 mil (kole-react's formatCurrency with `compact`): the minus sign is the typographic one
  currencyCompact: (v) => `${v < 0 && Math.abs(v) >= 0.05 ? '−' : ''}${nf({ style: 'currency', currency: 'BRL', notation: 'compact', maximumFractionDigits: 1 }).format(Math.abs(v))}`,
};
const formatter = (axis) => (axis?.format && PRESETS[axis.format]) || null;
function formatValue(v, axis, noValue) {
  if (v === null || v === undefined || !Number.isFinite(v)) return noValue;
  const f = formatter(axis);
  const text = f ? f(v) : num(v);
  return axis?.unit ? `${text} ${axis.unit}` : text;
}
function compact(v) {
  return nf({ notation: 'compact', maximumFractionDigits: 1 }).format(v);
}
function formatStep(v, axis) {
  const f = formatter(axis);
  if (f) return f(v);
  return Math.abs(v) >= 10000 ? compact(v) : num(v);
}
const readNumber = (v) => (typeof v === 'number' && Number.isFinite(v) ? v : null);
const textWidth = (t, size = 12) => String(t).length * size * 0.56;

/* ---------- scales ---------- */
function roundStep(raw) {
  if (!(raw > 0)) return 1;
  const base = 10 ** Math.floor(Math.log10(raw));
  const f = raw / base;
  return (f <= 1 ? 1 : f <= 2 ? 2 : f <= 5 ? 5 : 10) * base;
}
function roundDomain(minValue, maxValue, target = 5) {
  let min = minValue;
  let max = maxValue;
  if (min === max) {
    const slack = min === 0 ? 1 : Math.abs(min) * 0.1;
    min -= slack;
    max += slack;
  }
  const step = roundStep((max - min) / Math.max(1, target));
  const decimals = Math.max(0, -Math.floor(Math.log10(step)));
  const from = Math.floor(min / step + 1e-9) * step;
  const until = Math.ceil(max / step - 1e-9) * step;
  const steps = [];
  for (let v = from; v <= until + step / 2; v += step) steps.push(Number(v.toFixed(decimals)));
  return { from: steps[0], until: steps[steps.length - 1], steps };
}
function linearScale(d, p0, p1) {
  const k = d.until === d.from ? 0 : (p1 - p0) / (d.until - d.from);
  const s = (v) => p0 + (v - d.from) * k;
  s.from = d.from;
  s.until = d.until;
  s.steps = d.steps;
  return s;
}
function axisDomain(values, axis, target, withZero) {
  let min = values.length ? Math.min(...values) : 0;
  let max = values.length ? Math.max(...values) : 1;
  if (withZero) {
    min = Math.min(min, 0);
    max = Math.max(max, 0);
  }
  if (axis?.min !== undefined && axis?.min !== null) min = axis.min;
  if (axis?.max !== undefined && axis?.max !== null) max = axis.max;
  const d = roundDomain(min, max, target);
  if ((axis?.min ?? null) === null && (axis?.max ?? null) === null) return d;
  const from = axis.min ?? d.from;
  const until = axis.max ?? d.until;
  return { from, until, steps: d.steps.filter((p) => p >= from - 1e-9 && p <= until + 1e-9) };
}
function bandScale(n, p0, p1, spacing = 0.2) {
  const step = n > 0 ? (p1 - p0) / n : 0;
  const width = step * (1 - spacing);
  return {
    start: (i) => p0 + i * step + (step - width) / 2,
    center: (i) => p0 + i * step + step / 2,
    width,
    step,
    index: (px) => Math.min(n - 1, Math.max(0, Math.floor((px - p0) / (step || 1)))),
  };
}

/* ---------- dates and X labels ---------- */
const MONTHS_PT = ['jan', 'fev', 'mar', 'abr', 'mai', 'jun', 'jul', 'ago', 'set', 'out', 'nov', 'dez'];
function readDate(v) {
  if (typeof v === 'number') return Number.isFinite(v) ? new Date(v) : null;
  if (typeof v !== 'string') return null;
  const m = /^(\d{4})-(\d{2})(?:-(\d{2}))?$/.exec(v);
  if (m) return new Date(Number(m[1]), Number(m[2]) - 1, m[3] ? Number(m[3]) : 1);
  const t = Date.parse(v);
  return Number.isNaN(t) ? null : new Date(t);
}
function granularity(dates) {
  const t = dates.map((d) => d.getTime()).sort((a, b) => a - b);
  let smallest = Infinity;
  for (let i = 1; i < t.length; i++) if (t[i] > t[i - 1]) smallest = Math.min(smallest, t[i] - t[i - 1]);
  const days = smallest / 86400000;
  if (!Number.isFinite(days)) return dates.every((d) => d.getMonth() === 0 && d.getDate() === 1) ? 'year' : 'day';
  return days >= 360 ? 'year' : days >= 28 ? 'month' : 'day';
}
function dateFormatters(dates) {
  const g = granularity(dates);
  if (g === 'year') return { short: (d) => String(d.getFullYear()), full: (d) => String(d.getFullYear()) };
  const ptBR = lang() === 'pt-BR';
  const month = (d) => (ptBR ? MONTHS_PT[d.getMonth()] : new Intl.DateTimeFormat(lang(), { month: 'short' }).format(d).replace('.', ''));
  if (g === 'month') return { short: (d) => `${month(d)}/${String(d.getFullYear()).slice(2)}`, full: (d) => `${month(d)}/${d.getFullYear()}` };
  const two = (n) => String(n).padStart(2, '0');
  if (!ptBR) {
    return {
      short: (d) => new Intl.DateTimeFormat(lang(), { day: '2-digit', month: '2-digit' }).format(d),
      full: (d) => new Intl.DateTimeFormat(lang(), { day: '2-digit', month: '2-digit', year: 'numeric' }).format(d),
    };
  }
  return { short: (d) => `${two(d.getDate())}/${two(d.getMonth() + 1)}`, full: (d) => `${two(d.getDate())}/${two(d.getMonth() + 1)}/${d.getFullYear()}` };
}
function xAxisLabels(values, xAxis) {
  if (xAxis.type === 'date') {
    const dates = values.map(readDate);
    const { short, full } = dateFormatters(dates.filter(Boolean));
    return { short: dates.map((d) => (d ? short(d) : '')), complete: dates.map((d) => (d ? full(d) : '')) };
  }
  if (xAxis.type === 'number') {
    const r = values.map((v) => (typeof v === 'number' ? num(v) : String(v ?? '')));
    return { short: r, complete: r };
  }
  const r = values.map((v) => String(v ?? ''));
  return { short: r, complete: r };
}
const xPosition = (v, type) => (type === 'date' ? readDate(v)?.getTime() ?? null : readNumber(v));
function fittingLabels(positions, labels, slack = 10) {
  const chosen = [];
  let end = -Infinity;
  positions.forEach((p, i) => {
    const half = textWidth(labels[i]) / 2;
    if (!labels[i] || p - half < end + slack) return;
    chosen.push(i);
    end = p + half;
  });
  return chosen;
}
function everyNthLabel(step, labels, slack = 10) {
  const largest = Math.max(0, ...labels.map((r) => textWidth(r)));
  const n = Math.max(1, Math.ceil((largest + slack) / Math.max(1, step)));
  return labels.map((_, i) => i).filter((i) => i % n === 0);
}
function wrapLabel(text, max) {
  if (textWidth(text) <= max) return [text];
  const fits = Math.max(2, Math.floor(max / textWidth('m')));
  const words = text.split(' ');
  let first = '';
  while (words.length && textWidth(first ? `${first} ${words[0]}` : words[0]) <= max) first = first ? `${first} ${words.shift()}` : words.shift();
  if (!first) {
    const word = words.shift() ?? '';
    first = word.length > fits ? `${word.slice(0, fits - 1)}…` : word;
  }
  const rest = words.join(' ');
  if (!rest) return [first];
  return [first, rest.length > fits ? `${rest.slice(0, fits - 1)}…` : rest];
}
function edgeAnchor(x, text, width) {
  const half = textWidth(text) / 2;
  if (x - half < 0) return 'start';
  if (x + half > width) return 'end';
  return 'middle';
}
const seriesColor = (i, color) => color ?? `var(--chart-${(i % 6) + 1})`;

/* ---------- svg helpers ---------- */
function el(name, attrs = {}, text) {
  const node = doc.createElementNS(NS, name);
  for (const [k, v] of Object.entries(attrs)) if (v !== undefined && v !== null && v !== false) node.setAttribute(k, String(v));
  if (text !== undefined) node.textContent = text;
  return node;
}
function pathData(points) {
  let d = '';
  let next = true;
  for (const p of points) {
    if (!p) {
      next = true;
      continue;
    }
    d += `${next ? 'M' : 'L'}${p[0].toFixed(1)} ${p[1].toFixed(1)}`;
    next = false;
  }
  return d;
}
function segments(points) {
  const list = [];
  let current = [];
  for (const p of points) {
    if (p) current.push(p);
    else if (current.length) {
      list.push(current);
      current = [];
    }
  }
  if (current.length) list.push(current);
  return list;
}
function swatch(color, shape, dashed) {
  const svg = el('svg', { class: 'kl-chart-swatch', width: 16, height: 10, viewBox: '0 0 16 10', 'aria-hidden': 'true' });
  if (shape === 'line') svg.append(el('line', { x1: 1, y1: 5, x2: 15, y2: 5, stroke: color, 'stroke-width': 2.5, 'stroke-linecap': 'round', 'stroke-dasharray': dashed ? '3 3' : null }));
  else if (shape === 'point') svg.append(el('circle', { cx: 8, cy: 5, r: 4, fill: color }));
  else svg.append(el('rect', { x: 3, y: 0, width: 10, height: 10, rx: 2, fill: color }));
  return svg;
}
function detailsBox(x, y, width, title, rows) {
  const box = doc.createElement('div');
  box.className = 'kl-chart-box';
  box.setAttribute('aria-hidden', 'true');
  if (x <= width / 2) box.style.left = `${x + 12}px`;
  else box.style.right = `${width - x + 12}px`;
  box.style.top = `${y}px`;
  const t = doc.createElement('div');
  t.className = 'kl-chart-box-title';
  t.textContent = title;
  box.append(t);
  for (const r of rows) {
    const row = doc.createElement('div');
    row.className = 'kl-chart-box-row';
    const label = doc.createElement('span');
    label.className = 'kl-chart-box-label';
    label.textContent = r.label;
    const value = doc.createElement('span');
    value.className = 'kl-chart-box-value';
    value.textContent = r.value;
    row.append(swatch(r.color, r.shape), label, value);
    box.append(row);
  }
  return box;
}

/* ============================================================
   Cartesian (line, bar, combo)
   ============================================================ */
function axisTitle(axis) {
  if (!axis) return '';
  if (axis.label && axis.unit) return `${axis.label} (${axis.unit})`;
  return axis.label ?? axis.unit ?? '';
}

function drawCartesian(c, width) {
  const { data, xAxis, yAxis, rightYAxis, series, messages: tg } = c;
  const hidden = c.hidden;
  const horizontal = c.orientation === 'horizontal';
  const n = data.length;
  const hasRight = !!rightYAxis;
  const sideOf = (s) => (!hasRight ? 'left' : s.axis ?? (s.type === 'bar' ? 'left' : 'right'));
  const axisOf = (side) => (side === 'right' ? rightYAxis : yAxis);
  const colorIndex = new Map(series.map((s, i) => [s.key, i]));
  const visible = series.filter((s) => !hidden.has(s.key));
  const bars = visible.filter((s) => s.type === 'bar');
  const rows = visible.filter((s) => s.type === 'line');
  const usesBand = horizontal || series.some((s) => s.type === 'bar') || xAxis.type === 'category';
  const value = (s, i) => readNumber(data[i][s.key]);
  const colorOf = (s, v) => (c.diverging && s.type === 'bar' ? (v !== null && v !== undefined && v < 0 ? 'var(--chart-neg)' : 'var(--chart-pos)') : seriesColor(colorIndex.get(s.key) ?? 0, s.color));
  const { short, complete } = xAxisLabels(data.map((d) => d[xAxis.key]), xAxis);

  const valuesOf = (side) => {
    const v = [];
    for (const s of visible) {
      if (sideOf(s) !== side) continue;
      for (let i = 0; i < n; i++) {
        const x = value(s, i);
        if (x !== null) v.push(x);
      }
    }
    for (const r of c.references ?? []) if ((r.axis ?? 'left') === side) v.push(r.value);
    return v;
  };
  const firstRow = rows[0];
  const withZero = (side) => bars.some((s) => sideOf(s) === side) || (!!c.area && !!firstRow && sideOf(firstRow) === side);
  const leftTitle = axisTitle(yAxis);
  const rightTitle = axisTitle(rightYAxis);
  const top = leftTitle || rightTitle ? 24 : 10;
  const estimatedStep = (width - 90) / Math.max(1, n);
  const wrapped = !horizontal && xAxis.type === 'category' && short.some((t) => textWidth(t) > estimatedStep - 6) ? short.map((t) => wrapLabel(t, estimatedStep - 6)) : null;
  const wrapFits = !!wrapped && estimatedStep >= textWidth('mmm') + 6;
  const down = wrapFits ? 40 : 26;
  const labelLimit = width * 0.5 - 12;
  const catLabels = horizontal ? short.map((t) => wrapLabel(t, labelLimit)) : [];
  const didWrap = catLabels.some((r) => r.length > 1);
  const height = horizontal ? Math.max(c.height, n * (didWrap ? 36 : 24) + top + down) : c.height;
  const yTarget = Math.max(2, Math.round((height - top - down) / 50));

  let x0;
  let x1;
  const y0 = top;
  const y1 = height - down;
  let leftScale;
  let rightScale = null;
  const leftLabel = [];
  if (horizontal) {
    const widest = Math.max(0, ...catLabels.flat().map((t) => textWidth(t)));
    x0 = Math.min(widest + 12, width * 0.5);
    const values = valuesOf('left');
    const maxValue = c.labelsOnBars ? Math.max(0, ...values.map((v) => textWidth(formatValue(v, { ...yAxis, unit: undefined }, tg.noValue)))) + 8 : 0;
    x1 = width - Math.max(14, maxValue);
    let target = Math.max(2, Math.floor((x1 - x0) / 60));
    let dom = axisDomain(values, yAxis, target, true);
    const wide = (d) => Math.max(...d.steps.map((p) => textWidth(formatStep(p, yAxis))));
    while (target > 2 && (x1 - x0) / Math.max(1, dom.steps.length - 1) < wide(dom) + 16) dom = axisDomain(values, yAxis, --target, true);
    leftScale = linearScale(dom, x0, x1);
  } else {
    const domE = axisDomain(valuesOf('left'), yAxis, yTarget, withZero('left'));
    domE.steps.forEach((p) => leftLabel.push(formatStep(p, yAxis)));
    x0 = Math.max(28, Math.max(...leftLabel.map((r) => textWidth(r))) + 12);
    if (rightYAxis) {
      const domD = axisDomain(valuesOf('right'), rightYAxis, yTarget, withZero('right'));
      const largest = Math.max(...domD.steps.map((p) => textWidth(formatStep(p, rightYAxis))));
      x1 = width - Math.max(28, largest + 12);
      rightScale = linearScale(domD, y1, y0);
    } else x1 = width - 12;
    leftScale = linearScale(domE, y1, y0);
  }
  const scaleOf = (side) => (side === 'right' && rightScale ? rightScale : leftScale);
  const base = (s) => s(Math.min(s.until, Math.max(s.from, 0)));
  const band = horizontal ? bandScale(n, y0, y1, 0.25) : bandScale(n, x0, x1, bars.length ? 0.2 : 0);
  const linearXs = !usesBand ? data.map((d) => xPosition(d[xAxis.key], xAxis.type)) : [];
  const validXs = linearXs.filter((v) => v !== null);
  const xScale = !usesBand && validXs.length ? linearScale({ from: Math.min(...validXs), until: Math.max(...validXs), steps: [] }, x0, x1) : null;
  const posX = (i) => {
    if (usesBand) return band.center(i);
    const v = linearXs[i];
    return v === null || !xScale ? null : xScale.from === xScale.until ? (x0 + x1) / 2 : xScale(v);
  };

  const xTicks = [];
  if (!horizontal) {
    if (wrapFits && wrapped) wrapped.forEach((l, i) => xTicks.push({ x: band.center(i), text: short[i], rows: l }));
    else if (usesBand) for (const i of everyNthLabel(band.step, short)) xTicks.push({ x: band.center(i), text: short[i] });
    else if (xAxis.type === 'number' && xScale) {
      const steps = roundDomain(xScale.from, xScale.until, Math.max(2, Math.floor((x1 - x0) / 80))).steps.filter((p) => p >= xScale.from && p <= xScale.until);
      for (const p of steps) xTicks.push({ x: xScale(p), text: num(p) });
    } else {
      const pos = data.map((_, i) => posX(i) ?? -Infinity);
      for (const i of fittingLabels(pos, short)) xTicks.push({ x: pos[i], text: short[i] });
    }
  }

  const svg = el('svg', { class: horizontal ? 'kl-chart-svg kl-chart-svg--horizontal' : 'kl-chart-svg', width, height, 'aria-hidden': 'true' });
  const highlight = el('g');
  svg.append(highlight);

  // shaded bands
  if (!horizontal) {
    const indexByValue = (v) => data.findIndex((d) => String(d[xAxis.key]) === String(v));
    for (const f of c.bands ?? []) {
      let a;
      let b;
      if (usesBand) {
        const i = indexByValue(f.from);
        const j = indexByValue(f.until);
        if (i < 0 || j < 0) continue;
        a = band.center(Math.min(i, j)) - band.step / 2;
        b = band.center(Math.max(i, j)) + band.step / 2;
      } else {
        const pa = xPosition(f.from, xAxis.type);
        const pb = xPosition(f.until, xAxis.type);
        if (pa === null || pb === null || !xScale) continue;
        a = Math.max(x0, Math.min(xScale(pa), xScale(pb)));
        b = Math.min(x1, Math.max(xScale(pa), xScale(pb)));
        if (b <= a) continue;
      }
      const g = el('g');
      g.append(el('rect', { class: 'kl-chart-band', x: a, y: y0, width: b - a, height: y1 - y0 }));
      if (f.label) g.append(el('text', { class: 'kl-chart-text kl-chart-text--background', x: a + 4, y: y0 + 13 }, f.label));
      svg.append(g);
    }
  }

  // grid + value labels
  if (horizontal) {
    const fit = new Set(fittingLabels(leftScale.steps.map((p) => leftScale(p)), leftScale.steps.map((p) => formatStep(p, yAxis))));
    leftScale.steps.forEach((p, i) => {
      svg.append(el('line', { class: 'kl-chart-grid', x1: leftScale(p), x2: leftScale(p), y1: y0, y2: y1 }));
      if (fit.has(i)) svg.append(el('text', { class: 'kl-chart-text', x: leftScale(p), y: y1 + 17, 'text-anchor': edgeAnchor(leftScale(p), formatStep(p, yAxis), width) }, formatStep(p, yAxis)));
    });
  } else {
    leftScale.steps.forEach((p, i) => {
      svg.append(el('line', { class: 'kl-chart-grid', x1: x0, x2: x1, y1: leftScale(p), y2: leftScale(p) }));
      svg.append(el('text', { class: 'kl-chart-text', x: x0 - 6, y: leftScale(p) + 4, 'text-anchor': 'end' }, leftLabel[i]));
    });
  }
  rightScale?.steps.forEach((p) => svg.append(el('text', { class: 'kl-chart-text', x: x1 + 6, y: rightScale(p) + 4 }, formatStep(p, rightYAxis))));
  if (leftTitle) svg.append(el('text', { class: 'kl-chart-text kl-chart-text--axis', x: 0, y: 12 }, leftTitle));
  if (rightTitle) svg.append(el('text', { class: 'kl-chart-text kl-chart-text--axis', x: width, y: 12, 'text-anchor': 'end' }, rightTitle));

  // category axis
  if (horizontal) {
    svg.append(el('line', { class: 'kl-chart-axis', x1: x0, x2: x0, y1: y0, y2: y1 }));
    catLabels.forEach((lines, i) => {
      const t = el('text', { class: 'kl-chart-text', x: x0 - 6, y: band.center(i) + 4 - (lines.length - 1) * 7, 'text-anchor': 'end' });
      lines.forEach((l, k) => t.append(el('tspan', { x: x0 - 6, dy: k === 0 ? 0 : 14 }, l)));
      svg.append(t);
    });
  } else {
    svg.append(el('line', { class: 'kl-chart-axis', x1: x0, x2: x1, y1, y2: y1 }));
    for (const m of xTicks) {
      if (m.rows) {
        const t = el('text', { class: 'kl-chart-text', x: m.x, y: y1 + 17, 'text-anchor': 'middle' });
        m.rows.forEach((l, k) => t.append(el('tspan', { x: m.x, dy: k === 0 ? 0 : 14 }, l)));
        svg.append(t);
      } else svg.append(el('text', { class: 'kl-chart-text', x: m.x, y: y1 + 17, 'text-anchor': edgeAnchor(m.x, m.text, width) }, m.text));
    }
  }
  if (c.diverging || (leftScale.from < 0 && leftScale.until > 0)) {
    svg.append(horizontal ? el('line', { class: 'kl-chart-zero', x1: leftScale(0), x2: leftScale(0), y1: y0, y2: y1 }) : el('line', { class: 'kl-chart-zero', x1: x0, x2: x1, y1: leftScale(0), y2: leftScale(0) }));
  }

  // bars
  if (bars.length) {
    const k = bars.length;
    const every = band.width / k;
    const slack = k > 1 ? Math.min(2, every * 0.15) : 0;
    bars.forEach((s, j) => {
      const esc = scaleOf(sideOf(s));
      const b0 = base(esc);
      for (let i = 0; i < n; i++) {
        const v = value(s, i);
        if (v === null) continue;
        const pv = esc(v);
        const size = Math.abs(pv - b0);
        const start = band.start(i) + j * every + slack / 2;
        const sw = Math.max(1, every - slack);
        const cls = v < 0 ? 'kl-chart-bar is-neg' : 'kl-chart-bar';
        svg.append(horizontal
          ? el('rect', { class: cls, x: Math.min(b0, pv), y: start, width: size, height: sw, rx: 1.5, fill: colorOf(s, v) })
          : el('rect', { class: cls, x: start, y: Math.min(b0, pv), width: sw, height: size, rx: 1.5, fill: colorOf(s, v) }));
        if (c.labelsOnBars) {
          const tv = formatValue(v, { ...axisOf(sideOf(s)), unit: undefined }, tg.noValue);
          if (horizontal) svg.append(el('text', { class: 'kl-chart-text kl-chart-after', x: v < 0 ? pv - 4 : pv + 4, y: start + sw / 2 + 4, 'text-anchor': v < 0 ? 'end' : 'start' }, tv));
          else if (textWidth(tv) <= every + 6) svg.append(el('text', { class: 'kl-chart-text kl-chart-after', x: start + sw / 2, y: v < 0 ? pv + 14 : pv - 4, 'text-anchor': 'middle' }, tv));
        }
      }
    });
  }

  // lines, area and points
  const strokes = el('g');
  if (c.animation && !c.animated) {
    const id = `kl-rev-${Math.random().toString(36).slice(2)}`;
    const defs = el('defs');
    const clip = el('clipPath', { id });
    clip.append(el('rect', { class: 'kl-chart-reveal', x: 0, y: -20, width, height: height + 40 }));
    defs.append(clip);
    svg.prepend(defs);
    strokes.setAttribute('clip-path', `url(#${id})`);
  }
  const markPoints = c.points ?? n <= 60;
  rows.forEach((s) => {
    const esc = scaleOf(sideOf(s));
    const color = colorOf(s);
    const pts = data.map((_, i) => {
      const v = value(s, i);
      const x = posX(i);
      return v === null || x === null ? null : [x, esc(v)];
    });
    if (c.area && s === firstRow) {
      const b0 = base(esc);
      segments(pts).forEach((t) => {
        if (t.length < 2) return;
        strokes.append(el('path', { class: 'kl-chart-area-series', d: `${pathData(t)}L${t[t.length - 1][0].toFixed(1)} ${b0.toFixed(1)}L${t[0][0].toFixed(1)} ${b0.toFixed(1)}Z`, fill: color }));
      });
    }
    strokes.append(el('path', { class: 'kl-chart-row', d: pathData(pts), stroke: color, 'stroke-dasharray': s.dashed ? '6 4' : null }));
    segments(pts).forEach((t) => {
      if (markPoints || t.length === 1) t.forEach(([x, y]) => strokes.append(el('circle', { class: 'kl-chart-dot', cx: x, cy: y, r: 3, fill: color })));
    });
  });
  svg.append(strokes);

  for (const r of c.references ?? []) {
    const p = scaleOf(r.axis ?? 'left')(r.value);
    const g = el('g', { class: 'kl-chart-after' });
    if (horizontal) {
      g.append(el('line', { class: 'kl-chart-ref', x1: p, x2: p, y1: y0, y2: y1 }));
      g.append(el('text', { class: 'kl-chart-text kl-chart-text--background', x: p + 4, y: y0 - 4 }, r.label));
    } else {
      g.append(el('line', { class: 'kl-chart-ref', x1: x0, x2: x1, y1: p, y2: p }));
      g.append(el('text', { class: 'kl-chart-text kl-chart-text--background', x: x1 - 4, y: p - 5, 'text-anchor': 'end' }, r.label));
    }
    svg.append(g);
  }
  const overlay = el('g');
  svg.append(overlay);

  // interaction
  const detailRows = (i) =>
    visible.map((s) => {
      const v = value(s, i);
      return { label: s.label, color: colorOf(s, v), shape: s.type === 'bar' ? 'bar' : 'line', value: formatValue(v, axisOf(sideOf(s)), tg.noValue) };
    });
  const indexAt = (px, py) => {
    if (!n) return null;
    if (horizontal) return py < y0 || py > y1 ? null : band.index(py);
    if (px < x0 - 4 || px > x1 + 4) return null;
    if (usesBand) return band.index(px);
    let best = -1;
    let dist = Infinity;
    for (let i = 0; i < n; i++) {
      const x = posX(i);
      if (x === null) continue;
      const d = Math.abs(x - px);
      if (d < dist) {
        dist = d;
        best = i;
      }
    }
    return best < 0 ? null : best;
  };
  const paintActive = (plot, live, active) => {
    highlight.replaceChildren();
    overlay.replaceChildren();
    plot.querySelector('.kl-chart-box')?.remove();
    live.textContent = '';
    if (active === null) return;
    if (usesBand) {
      highlight.append(horizontal
        ? el('rect', { class: 'kl-chart-crosshair-band', x: x0, y: band.center(active) - band.step / 2, width: x1 - x0, height: band.step })
        : el('rect', { class: 'kl-chart-crosshair-band', x: band.center(active) - band.step / 2, y: y0, width: band.step, height: y1 - y0 }));
    }
    const ax = horizontal ? null : posX(active);
    if (ax !== null && !usesBand) overlay.append(el('line', { class: 'kl-chart-crosshair', x1: ax, x2: ax, y1: y0, y2: y1 }));
    if (ax !== null) {
      rows.forEach((s) => {
        const v = value(s, active);
        if (v !== null) overlay.append(el('circle', { class: 'kl-chart-dot', cx: ax, cy: scaleOf(sideOf(s))(v), r: 4.5, fill: colorOf(s) }));
      });
    }
    const rowsD = detailRows(active);
    plot.append(detailsBox(horizontal ? x1 : ax ?? x0, horizontal ? Math.min(height - 70, band.center(active) + band.step / 2 + 4) : y0, width, complete[active], rowsD));
    live.textContent = [complete[active], ...rowsD.map((r) => `${r.label}: ${r.value}`)].join('. ');
  };
  return { svg, height, n, indexAt, paintActive };
}

/* ============================================================
   Scatter (kole-react's ScatterChart): one point per item, optional regression line
   ============================================================ */
function linearRegression(points) {
  const valid = points.filter((p) => Number.isFinite(p.x) && Number.isFinite(p.y));
  const n = valid.length;
  if (n < 3) return null;
  const mx = valid.reduce((s, p) => s + p.x, 0) / n;
  const my = valid.reduce((s, p) => s + p.y, 0) / n;
  let sxx = 0;
  let syy = 0;
  let sxy = 0;
  for (const p of valid) {
    sxx += (p.x - mx) ** 2;
    syy += (p.y - my) ** 2;
    sxy += (p.x - mx) * (p.y - my);
  }
  if (sxx === 0 || syy === 0) return null;
  const slope = sxy / sxx;
  const r = sxy / Math.sqrt(sxx * syy);
  return { slope, intercept: my - slope * mx, r, r2: r * r, n };
}

function drawScatter(c, width) {
  const { data, xAxis, yAxis, xKey, yKey, labelKey, accentKey, messages: tg } = c;
  const hidden = c.hidden;
  const height = c.height || 280;
  const all = [];
  data.forEach((d, index) => {
    const x = readNumber(d[xKey]);
    const y = readNumber(d[yKey]);
    if (x === null || y === null) return;
    all.push({ index, x, y, featured: !!(accentKey && d[accentKey]), label: labelKey ? String(d[labelKey] ?? '') : tg.pointN.replace(':n', index + 1) });
  });
  // the keyboard walks from left to right
  all.sort((a, b) => a.x - b.x || a.y - b.y);
  const visible = all.filter((p) => !hidden.has(p.featured ? 'destaque' : 'pontos'));
  const fit = c.regression ? linearRegression(all) : null;

  const xTitle = axisTitle(xAxis);
  const yTitle = axisTitle(yAxis);
  const y0 = yTitle ? 24 : 10;
  const y1 = height - (xTitle ? 42 : 26);
  const domY = axisDomain(all.map((p) => p.y), yAxis, Math.max(2, Math.round((y1 - y0) / 50)), false);
  const yLabels = domY.steps.map((p) => formatStep(p, yAxis));
  const x0 = Math.max(28, Math.max(...yLabels.map((r) => textWidth(r))) + 12);
  const x1 = width - 12;
  const domX = axisDomain(all.map((p) => p.x), xAxis, Math.max(2, Math.floor((x1 - x0) / 80)), false);
  const xs = linearScale(domX, x0, x1);
  const ys = linearScale(domY, y1, y0);

  const svg = el('svg', { class: 'kl-chart-svg', width, height, 'aria-hidden': 'true' });
  domY.steps.forEach((v, i) => {
    const g = el('g');
    g.append(el('line', { class: 'kl-chart-grid', x1: x0, x2: x1, y1: ys(v), y2: ys(v) }));
    g.append(el('text', { class: 'kl-chart-text', x: x0 - 6, y: ys(v) + 4, 'text-anchor': 'end' }, yLabels[i]));
    svg.append(g);
  });
  domX.steps.forEach((v, i) => {
    const g = el('g');
    g.append(el('line', { class: 'kl-chart-grid', x1: xs(v), x2: xs(v), y1: y0, y2: y1 }));
    g.append(el('text', { class: 'kl-chart-text', x: xs(v), y: y1 + 17, 'text-anchor': i === domX.steps.length - 1 ? 'end' : 'middle' }, formatStep(v, xAxis)));
    svg.append(g);
  });
  svg.append(el('line', { class: 'kl-chart-axis', x1: x0, x2: x1, y1, y2: y1 }));
  svg.append(el('line', { class: 'kl-chart-axis', x1: x0, x2: x0, y1: y0, y2: y1 }));
  if (domY.from < 0 && domY.until > 0) svg.append(el('line', { class: 'kl-chart-zero', x1: x0, x2: x1, y1: ys(0), y2: ys(0) }));
  if (yTitle) svg.append(el('text', { class: 'kl-chart-text kl-chart-text--axis', x: 0, y: 12 }, yTitle));
  if (xTitle) svg.append(el('text', { class: 'kl-chart-text kl-chart-text--axis', x: x1, y: height - 4, 'text-anchor': 'end' }, xTitle));

  // line clipped to the chart rectangle
  if (fit && !hidden.has('regressao')) {
    const yAt = (x) => fit.slope * x + fit.intercept;
    const xAt = (y) => (y - fit.intercept) / fit.slope;
    let xa = domX.from;
    let xb = domX.until;
    if (fit.slope !== 0) {
      const xMin = xAt(domY.from);
      const xMax = xAt(domY.until);
      xa = Math.max(xa, Math.min(xMin, xMax));
      xb = Math.min(xb, Math.max(xMin, xMax));
    }
    if (xb > xa) svg.append(el('line', { class: 'kl-chart-ref kl-chart-regression kl-chart-after', x1: xs(xa), y1: ys(yAt(xa)), x2: xs(xb), y2: ys(yAt(xb)) }));
  }
  const dots = visible.map((v, i) => {
    const dot = el('circle', { class: 'kl-chart-dot kl-chart-dot-scatter', cx: xs(v.x), cy: ys(v.y), r: v.featured ? 5 : 4.5, fill: v.featured ? 'var(--chart-2)' : 'var(--chart-1)' });
    // on the animated entrance, points appear from left to right
    if (c.animation && !c.animated) dot.style.animationDelay = `${Math.round((i / Math.max(1, visible.length - 1)) * 350)}ms`;
    svg.append(dot);
    return dot;
  });
  if (fit && !hidden.has('regressao')) {
    const two = (v) => nf({ minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(v);
    svg.append(el('text', { class: 'kl-chart-stats kl-chart-after', x: x1 - 4, y: y0 + 14, 'text-anchor': 'end' }, `r = ${two(fit.r)} · r² = ${two(fit.r2)} · n = ${fit.n}`));
  }

  const detail = (p) => [
    { label: xAxis?.label ?? xKey, color: p.featured ? 'var(--chart-2)' : 'var(--chart-1)', shape: 'point', value: formatValue(p.x, xAxis, tg.noValue) },
    { label: yAxis?.label ?? yKey, color: p.featured ? 'var(--chart-2)' : 'var(--chart-1)', shape: 'point', value: formatValue(p.y, yAxis, tg.noValue) },
  ];
  const indexAt = (px, py) => {
    let best = null;
    let dist = 32 * 32;
    visible.forEach((p, i) => {
      const d = (xs(p.x) - px) ** 2 + (ys(p.y) - py) ** 2;
      if (d < dist) {
        dist = d;
        best = i;
      }
    });
    return best;
  };
  const paintActive = (plot, live, active) => {
    plot.querySelector('.kl-chart-box')?.remove();
    dots.forEach((d, i) => d.setAttribute('r', i === active ? 6 : visible[i].featured ? 5 : 4.5));
    live.textContent = '';
    if (active === null || !visible[active]) return;
    const p = visible[active];
    const rows = detail(p);
    plot.append(detailsBox(xs(p.x), Math.max(4, Math.min(height - 80, ys(p.y) - 30)), width, p.label, rows));
    live.textContent = [p.label, ...rows.map((r) => `${r.label}: ${r.value}`)].join('. ');
  };
  return { svg, height, n: visible.length, indexAt, paintActive };
}

/* ============================================================
   Donut
   ============================================================ */
const TAU = Math.PI * 2;
const point = (cx, cy, r, a) => [cx + r * Math.sin(a), cy - r * Math.cos(a)];
function arc(cx, cy, r0, r1, a0, a1) {
  if (a1 - a0 >= TAU - 1e-6) {
    const m = a0 + Math.PI;
    return `${arc(cx, cy, r0, r1, a0, m)} ${arc(cx, cy, r0, r1, m, a0 + TAU)}`;
  }
  const large = a1 - a0 > Math.PI ? 1 : 0;
  const [x0, y0] = point(cx, cy, r1, a0);
  const [x1, y1] = point(cx, cy, r1, a1);
  const [x2, y2] = point(cx, cy, r0, a1);
  const [x3, y3] = point(cx, cy, r0, a0);
  return `M${x0} ${y0} A${r1} ${r1} 0 ${large} 1 ${x1} ${y1} L${x2} ${y2} A${r0} ${r0} 0 ${large} 0 ${x3} ${y3}Z`;
}

function drawDonut(c, width, root) {
  const fmt = (v) => (PRESETS[c.format] ?? num)(v);
  const pct = (v) => nf({ style: 'percent', minimumFractionDigits: 1, maximumFractionDigits: 1 }).format(v);
  const slices = c.slices.filter((s) => !c.hidden.has(s.key));
  const total = slices.reduce((s, f) => s + f.value, 0);
  const box = root.querySelector('.kl-donut');
  const beside = c.legend && c.legendPosition === 'side' && width >= 460;
  box.classList.toggle('kl-donut--side', beside);
  box.classList.toggle('kl-donut--below', !beside);
  const side = Math.max(120, Math.min(c.height, beside ? width * 0.45 : width));
  const center = side / 2;
  const r1 = center - 6;
  const r0 = r1 * (1 - Math.min(0.9, Math.max(0.1, c.thickness)));
  let acc = 0;
  const arcs = slices.map((f) => {
    const a0 = (acc / total) * TAU;
    acc += f.value;
    return { ...f, a0, a1: (acc / total) * TAU };
  });
  const plot = box.querySelector('.kl-donut-plot');
  plot.style.width = `${side}px`;
  plot.style.height = `${side}px`;
  const svg = el('svg', { class: 'kl-chart-svg kl-donut-svg', width: side, height: side, 'aria-hidden': 'true' });
  const g = el('g', { class: 'kl-donut-slices' });
  g.style.transformOrigin = `${center}px ${center}px`;
  svg.append(g);
  const centerBox = plot.querySelector('.kl-donut-center');
  centerBox.style.width = `${r0 * 1.6}px`;
  const part = (v) => pct(total ? v / total : 0);
  const summary = [c.title, c.description, c.messages.totalOf.replace(':value', fmt(total)), ...arcs.map((a) => `${a.label} ${part(a.value)}`)].filter(Boolean).join('. ');
  plot.setAttribute('aria-label', summary);
  // legend: values and shares
  root.querySelectorAll('[data-kl-slice]').forEach((b) => {
    const s = c.slices.find((x) => x.key === b.dataset.klSlice);
    b.querySelector('.kl-donut-legend-part').textContent = c.hidden.has(s.key) ? '—' : part(s.value);
  });
  const paint = (active) => {
    // the same <path>s change shape: replacing them between mousedown and mouseup would swallow the click
    const attrs = (a, i) => ({ class: `kl-donut-slice${active !== null && i !== active ? ' is-dimmed' : ''}`, d: arc(center, center, i === active ? r0 - 2 : r0, i === active ? r1 + 5 : r1, a.a0, a.a1), fill: a.color });
    if (g.children.length === arcs.length) arcs.forEach((a, i) => Object.entries(attrs(a, i)).forEach(([k, v]) => g.children[i].setAttribute(k, v)));
    else g.replaceChildren(...arcs.map((a, i) => el('path', attrs(a, i))));
    const f = active === null ? null : arcs[active];
    centerBox.querySelector('.kl-donut-center-label').textContent = f ? f.label : c.center?.label ?? c.messages.total;
    centerBox.querySelector('.kl-donut-center-value').textContent = f ? fmt(f.value) : c.center?.value ?? fmt(total);
    const p = centerBox.querySelector('.kl-donut-center-part');
    p.hidden = !f;
    p.textContent = f ? part(f.value) : '';
    root.querySelectorAll('[data-kl-slice]').forEach((b) => b.classList.toggle('is-active', !!f && b.dataset.klSlice === f.key));
    root.querySelector('[data-kl-chart-live]').textContent = f ? `${f.label}: ${fmt(f.value)}, ${part(f.value)}` : '';
    plot.classList.toggle('is-clickable', !!f && c.selectable);
  };
  const indexAt = (x, y) => {
    const dx = x - center;
    const dy = y - center;
    const d = Math.hypot(dx, dy);
    if (d < r0 - 4 || d > r1 + 8) return null;
    let a = Math.atan2(dx, -dy);
    if (a < 0) a += TAU;
    const i = arcs.findIndex((f) => a >= f.a0 && a < f.a1);
    return i < 0 ? null : i;
  };
  plot.querySelector('svg')?.remove();
  plot.prepend(svg);
  return { arcs, paint, indexAt };
}

/* ============================================================
   Start and events
   ============================================================ */
const charts = new WeakMap();

function configOf(fig) {
  if (!charts.has(fig)) {
    const c = JSON.parse(fig.querySelector('script[data-kl-chart-config]').textContent);
    c.hidden = new Set();
    charts.set(fig, { c, active: null, focused: false });
  }
  return charts.get(fig);
}

function render(fig) {
  const st = configOf(fig);
  const { c } = st;
  const plot = fig.querySelector('[data-kl-chart-plot]');
  if (!plot || plot.hidden) return;
  const width = Math.floor(fig.querySelector('.kl-chart-area').clientWidth);
  if (!width) return;
  if (c.kind === 'donut') {
    st.view = drawDonut(c, width, fig);
    st.view.paint(st.active);
  } else {
    const v = c.kind === 'scatter' ? drawScatter(c, width) : drawCartesian(c, width);
    plot.querySelector('svg')?.remove();
    plot.prepend(v.svg);
    st.view = v;
    if (st.active !== null && st.active >= v.n) st.active = null;
    v.paintActive(plot, fig.querySelector('[data-kl-chart-live]'), st.active);
  }
  c.animated = true;
  st.width = width;
}

function setActive(fig, i) {
  const st = configOf(fig);
  if (st.active === i) return;
  st.active = i;
  if (st.c.kind === 'donut') st.view?.paint(i);
  else st.view?.paintActive(fig.querySelector('[data-kl-chart-plot]'), fig.querySelector('[data-kl-chart-live]'), i);
}

const observer = typeof ResizeObserver === 'function'
  ? new ResizeObserver((entries) => {
      for (const e of entries) {
        const fig = e.target.closest('[data-kl-chart]');
        const st = fig && charts.get(fig);
        if (st && Math.floor(e.contentRect.width) !== st.width) render(fig);
      }
    })
  : null;

export function startCharts(root = doc) {
  const all = [...(root instanceof Element && root.matches('[data-kl-chart]') ? [root] : []), ...root.querySelectorAll('[data-kl-chart]')];
  for (const fig of all) {
    if (!fig.querySelector('script[data-kl-chart-config]')) continue;
    render(fig);
    observer?.observe(fig.querySelector('.kl-chart-area'));
  }
}

export function startChartEvents() {
  // only the charts drawn here (the heatmap is plain HTML: it has no config)
  const figOf = (t) => {
    const fig = t.closest?.('[data-kl-chart]');
    return fig && fig.querySelector(':scope > script[data-kl-chart-config]') ? fig : null;
  };
  const pos = (e, plot) => {
    // donut: the circle's own box (with the legend below, it's centered inside the plot)
    const r = (plot.querySelector('.kl-donut-plot') ?? plot).getBoundingClientRect();
    return [e.clientX - r.left, e.clientY - r.top];
  };
  const move = (e) => {
    const plot = e.target.closest?.('[data-kl-chart-plot]');
    const fig = plot && figOf(plot);
    if (!fig) return;
    const st = configOf(fig);
    setActive(fig, st.view?.indexAt(...pos(e, plot)) ?? null);
  };
  doc.addEventListener('pointermove', move);
  doc.addEventListener('pointerdown', move);
  doc.addEventListener('pointerout', (e) => {
    const plot = e.target.closest?.('[data-kl-chart-plot]');
    const fig = plot && figOf(plot);
    if (fig && !plot.contains(e.relatedTarget) && !configOf(fig).focused) setActive(fig, null);
  });
  doc.addEventListener('focusin', (e) => {
    const plot = e.target.closest?.('[data-kl-chart-plot]');
    const fig = plot && figOf(plot);
    if (!fig) return;
    const st = configOf(fig);
    st.focused = true;
    if (st.active === null) setActive(fig, 0);
  });
  doc.addEventListener('focusout', (e) => {
    const plot = e.target.closest?.('[data-kl-chart-plot]');
    const fig = plot && figOf(plot);
    if (!fig) return;
    configOf(fig).focused = false;
    setActive(fig, null);
  });
  doc.addEventListener('keydown', (e) => {
    const plot = e.target.closest?.('[data-kl-chart-plot]');
    const fig = plot && figOf(plot);
    if (!fig) return;
    const st = configOf(fig);
    const total = st.c.kind === 'donut' ? st.view?.arcs.length ?? 0 : st.view?.n ?? 0;
    if (!total) return;
    if (st.c.kind === 'donut' && e.key === 'Enter' && st.active !== null) {
      const a = st.view.arcs[st.active];
      if (a.index >= 0) fig.dispatchEvent(new CustomEvent('kl-slice', { bubbles: true, detail: { ...st.c.data[a.index], index: a.index } }));
      e.preventDefault();
      return;
    }
    const current = st.active ?? -1;
    let next = null;
    if (e.key === 'ArrowRight' || e.key === 'ArrowDown') next = Math.min(total - 1, current + 1);
    else if (e.key === 'ArrowLeft' || e.key === 'ArrowUp') next = Math.max(0, current < 0 ? 0 : current - 1);
    else if (e.key === 'Home') next = 0;
    else if (e.key === 'End') next = total - 1;
    else if (e.key === 'Escape') return setActive(fig, null);
    if (next === null) return;
    e.preventDefault();
    setActive(fig, next);
  });
  doc.addEventListener('click', (e) => {
    const t = e.target instanceof Element ? e.target : null;
    if (!t) return;
    const fig = figOf(t);
    if (!fig) {
      // heatmap: only the data toggle
      const heat = t.closest('[data-kl-chart]');
      const toggle = t.closest('[data-kl-chart-toggle]');
      if (heat && toggle) toggleTable(heat, toggle);
      return;
    }
    const st = configOf(fig);
    // donut: click on a slice
    const plot = t.closest('[data-kl-chart-plot]');
    if (plot && st.c.kind === 'donut' && st.c.selectable) {
      const i = st.view?.indexAt(...pos(e, plot));
      const a = i === null || i === undefined ? null : st.view.arcs[i];
      if (a && a.index >= 0) fig.dispatchEvent(new CustomEvent('kl-slice', { bubbles: true, detail: { ...st.c.data[a.index], index: a.index } }));
      return;
    }
    // legend: hides/shows a series (never the last one)
    const item = t.closest('[data-kl-series], [data-kl-slice]');
    if (item) {
      const key = item.dataset.klSeries ?? item.dataset.klSlice;
      const total = st.c.kind === 'donut' ? st.c.slices.length : st.c.series.length;
      if (st.c.hidden.has(key)) st.c.hidden.delete(key);
      else if (total - st.c.hidden.size > 1) st.c.hidden.add(key);
      else return;
      const on = !st.c.hidden.has(key);
      item.classList.toggle('is-hidden', !on);
      item.setAttribute('aria-pressed', on ? 'true' : 'false');
      item.title = on ? item.dataset.hide : item.dataset.show;
      st.active = null;
      render(fig);
      return;
    }
    // chart × data table
    const toggle = t.closest('[data-kl-chart-toggle]');
    if (toggle) toggleTable(fig, toggle);
  });
  function toggleTable(fig, toggle) {
    {
      const asTable = toggle.getAttribute('aria-pressed') !== 'true';
      toggle.setAttribute('aria-pressed', asTable ? 'true' : 'false');
      toggle.querySelector('.kl-btn-label').textContent = asTable ? toggle.dataset.chart : toggle.dataset.data;
      toggle.querySelectorAll('[data-kl-chart-icon]').forEach((i) => (i.hidden = (i.dataset.klChartIcon === 'table') === asTable));
      fig.querySelector('[data-kl-chart-plot]').hidden = asTable;
      fig.querySelector('[data-kl-chart-table]').hidden = !asTable;
      const legend = fig.querySelector('.kl-chart-legend');
      if (legend) legend.hidden = asTable;
      if (!asTable && fig.querySelector('script[data-kl-chart-config]')) render(fig);
    }
  }
  // heatmap: the cell under the pointer (or the keyboard's) shows its value
  const heatCell = (fig, cell) => {
    fig.querySelectorAll('.kl-chart-map-cell.is-active').forEach((c) => c.classList.remove('is-active'));
    const detail = fig.querySelector('[data-kl-map-detail]');
    if (cell) cell.classList.add('is-active');
    if (detail) detail.textContent = cell ? cell.dataset.klMapCell : '';
  };
  doc.addEventListener('pointerover', (e) => {
    const cell = e.target.closest?.('[data-kl-map-cell]');
    if (cell) heatCell(cell.closest('[data-kl-chart]'), cell);
  });
  doc.addEventListener('pointerout', (e) => {
    const scroll = e.target.closest?.('.kl-chart-map-scroll');
    if (scroll && !scroll.contains(e.relatedTarget)) heatCell(scroll.closest('[data-kl-chart]'), null);
  });
  doc.addEventListener('keydown', (e) => {
    const scroll = e.target.closest?.('.kl-chart-map-scroll');
    if (!scroll) return;
    const fig = scroll.closest('[data-kl-chart]');
    const current = scroll.querySelector('.kl-chart-map-cell.is-active');
    let i = Number(current?.dataset.i ?? 0);
    let j = Number(current?.dataset.j ?? 0);
    const move = { ArrowUp: [-1, 0], ArrowDown: [1, 0], ArrowLeft: [0, -1], ArrowRight: [0, 1] }[e.key];
    if (e.key === 'Escape') return heatCell(fig, null);
    if (!move && e.key !== 'Home' && e.key !== 'End') return;
    e.preventDefault();
    if (current) {
      if (move) [i, j] = [i + move[0], j + move[1]];
      else j = e.key === 'Home' ? 0 : 1e9;
    }
    const cells = [...scroll.querySelectorAll('[data-kl-map-cell]')];
    const rows = Math.max(...cells.map((c) => Number(c.dataset.i))) + 1;
    const cols = Math.max(...cells.map((c) => Number(c.dataset.j))) + 1;
    i = Math.min(rows - 1, Math.max(0, i));
    j = Math.min(cols - 1, Math.max(0, j));
    heatCell(fig, scroll.querySelector(`[data-i="${i}"][data-j="${j}"]`));
  });
  doc.addEventListener('focusin', (e) => {
    const scroll = e.target.closest?.('.kl-chart-map-scroll');
    if (scroll && !scroll.querySelector('.kl-chart-map-cell.is-active')) heatCell(scroll.closest('[data-kl-chart]'), scroll.querySelector('[data-i="0"][data-j="0"]'));
  });

  // donut legend hover highlights the slice
  doc.addEventListener('pointerover', (e) => {
    const item = e.target.closest?.('[data-kl-slice]');
    const fig = item && figOf(item);
    if (!fig) return;
    const st = configOf(fig);
    const i = st.view?.arcs.findIndex((a) => a.key === item.dataset.klSlice);
    if (i >= 0) setActive(fig, i);
  });
}
