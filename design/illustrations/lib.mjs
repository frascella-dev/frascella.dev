// Marker-with-pressure illustration kit: centerlines in, filled outlines + reveal masks out.
// Same technique as the DS doodles: each stroke is a filled shape under a <mask> whose white
// centerline (.fd-ink, pathLength 1) the page's CSS draws.

export function rng(seed) {
  let a = seed >>> 0;
  return () => {
    a |= 0; a = (a + 0x6d2b79f5) | 0;
    let t = Math.imul(a ^ (a >>> 15), 1 | a);
    t = (t + Math.imul(t ^ (t >>> 7), 61 | t)) ^ t;
    return ((t ^ (t >>> 14)) >>> 0) / 4294967296;
  };
}

const f1 = (n) => {
  const s = (Math.round(n * 10) / 10).toFixed(1);
  return s.endsWith('.0') ? s.slice(0, -2) : s;
};
const P = (p) => `${f1(p[0])} ${f1(p[1])}`;
const mid = (a, b) => [(a[0] + b[0]) / 2, (a[1] + b[1]) / 2];
const q1 = (n) => Math.round(n * 10) / 10;
const num = (n) => { let t = q1(n).toFixed(1).replace(/\.0$/, ''); t = t.replace(/^(-?)0\./, '$1.'); return t === '-0' ? '0' : t; };
// numbers joined with the fewest separators SVG path syntax allows
function nums(list) {
  let out = '', prev = '';
  for (const v of list) {
    const t = num(v);
    if (prev && !t.startsWith('-') && !(t.startsWith('.') && prev.includes('.'))) out += ' ';
    out += t; prev = t;
  }
  return out;
}
// Ramer–Douglas–Peucker on an open polyline
export function rdp(pts, eps) {
  if (pts.length < 3) return pts;
  const [a, b] = [pts[0], pts[pts.length - 1]];
  const dx = b[0] - a[0], dy = b[1] - a[1], l = Math.hypot(dx, dy) || 1;
  let max = 0, at = 0;
  for (let i = 1; i < pts.length - 1; i++) {
    const d = Math.abs(dy * pts[i][0] - dx * pts[i][1] + b[0] * a[1] - b[1] * a[0]) / l;
    if (d > max) { max = d; at = i; }
  }
  if (max <= eps) return [a, b];
  return [...rdp(pts.slice(0, at + 1), eps).slice(0, -1), ...rdp(pts.slice(at), eps)];
}

export function rot(p, deg, c) {
  const r = (deg * Math.PI) / 180, cs = Math.cos(r), sn = Math.sin(r);
  const x = p[0] - c[0], y = p[1] - c[1];
  return [c[0] + x * cs - y * sn, c[1] + x * sn + y * cs];
}

// Catmull-Rom through control points → dense polyline.
export function spline(pts, n = 16) {
  if (pts.length < 3) {
    const out = [];
    for (let i = 0; i <= n * 4; i++) {
      const t = i / (n * 4);
      out.push([pts[0][0] + (pts[1][0] - pts[0][0]) * t, pts[0][1] + (pts[1][1] - pts[0][1]) * t]);
    }
    return out;
  }
  const out = [];
  const g = (i) => pts[Math.max(0, Math.min(pts.length - 1, i))];
  for (let i = 0; i < pts.length - 1; i++) {
    const p0 = g(i - 1), p1 = g(i), p2 = g(i + 1), p3 = g(i + 2);
    for (let k = 0; k < n; k++) {
      const t = k / n, t2 = t * t, t3 = t2 * t;
      out.push([0, 1].map((j) => 0.5 * (2 * p1[j] + (-p0[j] + p2[j]) * t + (2 * p0[j] - 5 * p1[j] + 4 * p2[j] - p3[j]) * t2 + (-p0[j] + 3 * p1[j] - 3 * p2[j] + p3[j]) * t3)));
    }
  }
  out.push(pts[pts.length - 1]);
  return out;
}

// Catmull-Rom through control points that close on themselves → dense closed loop (the
// first point not repeated): an outline with no seam, for a fill and for lap(). Centripetal
// (alpha 0.5): with control points unevenly spaced, a tight concave corner (between two
// fingers) neither overshoots nor loops on itself, which would leave a hole in the fill.
export function loop(pts, n = 10) {
  const N = pts.length, g = (i) => pts[((i % N) + N) % N], out = [];
  const knot = (a, b) => Math.sqrt(Math.hypot(b[0] - a[0], b[1] - a[1])) || 1e-4;
  const lerp = (a, b, ta, tb, t) => [0, 1].map((j) => ((tb - t) * a[j] + (t - ta) * b[j]) / (tb - ta));
  for (let i = 0; i < N; i++) {
    const p0 = g(i - 1), p1 = g(i), p2 = g(i + 1), p3 = g(i + 2);
    const t1 = knot(p0, p1), t2 = t1 + knot(p1, p2), t3 = t2 + knot(p2, p3);
    for (let k = 0; k < n; k++) {
      const t = t1 + ((t2 - t1) * k) / n;
      const a1 = lerp(p0, p1, 0, t1, t), a2 = lerp(p1, p2, t1, t2, t), a3 = lerp(p2, p3, t2, t3, t);
      out.push(lerp(lerp(a1, a2, 0, t2, t), lerp(a2, a3, t1, t3, t), t1, t2, t));
    }
  }
  return out;
}

export function resample(poly, step) {
  const out = [poly[0]];
  let acc = 0;
  for (let i = 1; i < poly.length; i++) {
    let a = poly[i - 1], b = poly[i];
    let seg = Math.hypot(b[0] - a[0], b[1] - a[1]);
    while (acc + seg >= step) {
      const t = (step - acc) / seg;
      const p = [a[0] + (b[0] - a[0]) * t, a[1] + (b[1] - a[1]) * t];
      out.push(p);
      a = p; seg = Math.hypot(b[0] - a[0], b[1] - a[1]); acc = 0;
    }
    acc += seg;
  }
  const last = poly[poly.length - 1], l = out[out.length - 1];
  if (Math.hypot(last[0] - l[0], last[1] - l[1]) > step * 0.3) out.push(last); else out[out.length - 1] = last;
  return out;
}

const lengthOf = (poly) => poly.reduce((s, p, i) => (i ? s + Math.hypot(p[0] - poly[i - 1][0], p[1] - poly[i - 1][1]) : 0), 0);

function normals(pts) {
  return pts.map((p, i) => {
    const a = pts[Math.max(0, i - 1)], b = pts[Math.min(pts.length - 1, i + 1)];
    const dx = b[0] - a[0], dy = b[1] - a[1], l = Math.hypot(dx, dy) || 1;
    return [-dy / l, dx / l];
  });
}

// Hand wobble: a smooth sideways drift along the arc length.
export function wobble(poly, amp, r) {
  if (!amp) return poly;
  const ph = [r() * 6.28, r() * 6.28, r() * 6.28];
  const pts = resample(poly, 2);
  const ns = normals(pts);
  let s = 0;
  return pts.map((p, i) => {
    if (i) s += Math.hypot(p[0] - pts[i - 1][0], p[1] - pts[i - 1][1]);
    const d = amp * (Math.sin(s * 0.019 + ph[0]) * 0.6 + Math.sin(s * 0.043 + ph[1]) * 0.3 + Math.sin(s * 0.11 + ph[2]) * 0.12);
    return [p[0] + ns[i][0] * d, p[1] + ns[i][1] * d];
  });
}

// Light start, pressed middle with a small wobble, thin flick at the end.
export function pressure(o = {}) {
  const s = o.s ?? 0.5, e = o.e ?? 0.22, a = o.a ?? 0.12, b = o.b ?? 0.24, wob = o.wob ?? 0.09, f = o.f ?? 2.2, ph = o.ph ?? 0.7;
  return (t) => {
    let p = 1 + wob * Math.sin(2 * Math.PI * f * t + ph);
    if (t < a) { const u = t / a; p *= s + (1 - s) * (1 - (1 - u) * (1 - u)); }
    if (t > 1 - b) { const u = (t - (1 - b)) / b; p *= 1 - (1 - e) * Math.pow(u, 1.5); }
    return p;
  };
}

// Closed outline of a pressure stroke along a dense centerline.
const EPS = 0.35;
function outline(center, width, prof, outStep) {
  const pts = resample(center, 1.5);
  const ns = normals(pts);
  const L = lengthOf(pts);
  let s = 0;
  const ws = pts.map((p, i) => { if (i) s += Math.hypot(p[0] - pts[i - 1][0], p[1] - pts[i - 1][1]); return (width * prof(L ? s / L : 0)) / 2; });
  const k = Math.max(1, Math.round(outStep / 1.5));
  const idx = [];
  for (let i = 0; i < pts.length; i += k) idx.push(i);
  if (idx[idx.length - 1] !== pts.length - 1) idx.push(pts.length - 1);
  const left = rdp(idx.map((i) => [pts[i][0] + ns[i][0] * ws[i], pts[i][1] + ns[i][1] * ws[i]]), EPS);
  const right = rdp(idx.map((i) => [pts[i][0] - ns[i][0] * ws[i], pts[i][1] - ns[i][1] * ws[i]]), EPS);
  const cap = (i, from) => {
    const out = [], n = ns[i], w = ws[i], base = Math.atan2(n[1], n[0]) + from;
    for (let q = 1; q < 5; q++) { const an = base - (Math.PI * q) / 5; out.push([pts[i][0] + Math.cos(an) * w, pts[i][1] + Math.sin(an) * w]); }
    return out;
  };
  const last = pts.length - 1;
  const poly = [...left, ...cap(last, 0), ...right.reverse(), ...cap(0, Math.PI)];
  return { poly, pts, maxW: Math.max(...ws) * 2 };
}

const R1 = (p) => [q1(p[0]), q1(p[1])];
export function closedPath(poly) {
  const n = poly.length;
  let cur = R1(mid(poly[0], poly[1]));
  let d = `M${nums(cur)}q`;
  const seq = [];
  for (let i = 1; i <= n; i++) {
    const c = R1(poly[i % n]), e = R1(mid(poly[i % n], poly[(i + 1) % n]));
    seq.push(c[0] - cur[0], c[1] - cur[1], e[0] - cur[0], e[1] - cur[1]);
    cur = e;
  }
  return d + nums(seq) + 'z';
}

function openPath(pts) {
  let cur = R1(pts[0]);
  let d = `M${nums(cur)}`;
  const seq = [];
  for (let i = 1; i < pts.length - 1; i++) {
    const c = R1(pts[i]), e = R1(mid(pts[i], pts[i + 1]));
    seq.push(c[0] - cur[0], c[1] - cur[1], e[0] - cur[0], e[1] - cur[1]);
    cur = e;
  }
  if (seq.length) d += 'q' + nums(seq);
  const l = R1(pts[pts.length - 1]);
  return d + 'l' + nums([l[0] - cur[0], l[1] - cur[1]]);
}
function polyPath(poly) {
  let cur = R1(poly[0]);
  const seq = [];
  for (let i = 1; i < poly.length; i++) { const p = R1(poly[i]); seq.push(p[0] - cur[0], p[1] - cur[1]); cur = p; }
  return `M${nums(R1(poly[0]))}l${nums(seq)}z`;
}

const HEX = { bone: '#efeae0', ink: '#12150f', light: '#9aa1ff', ultra: '#2b36e8', sand: '#d8cdb8', paper: '#f7f4ee' };

export class Scene {
  constructor(prefix, seed) { this.prefix = prefix; this.r = rng(seed); this.n = 0; this.out = []; this.defs = []; }
  // A marker stroke. pts: control points (spline) or a dense polyline (dense: true).
  stroke(pts, { w = 6, c = 'bone', d = 0, t = 500, wob = 1, dense = false, res = 6, prof = {}, cls = '' } = {}) {
    let line = dense ? pts : spline(pts);
    line = wobble(line, wob, this.r);
    const { poly, pts: cl, maxW } = outline(line, w, pressure({ ph: this.r() * 6, f: 1.6 + this.r() * 1.6, ...prof }), res);
    const id = `${this.prefix}${++this.n}`;
    const mask = rdp(resample(cl, 3), 1.1);
    this.defs.push(`<mask id="${id}"><path class="fd-ink" pathLength="1" stroke-width="${f1(maxW + 5)}" style="--d:${d}ms;--t:${t}ms" d="${openPath(mask)}"/></mask>`);
    this.out.push(`<path class="fd-ill-${c}${cls ? ' ' + cls : ''}" fill="${HEX[c]}" mask="url(#${id})" d="${closedPath(poly)}"/>`);
    return this;
  }
  // A flat shape that pops in (fills, stickers, square dots).
  shape(poly, { c = 'bone', d = 0, cls = 'fd-ill-pop', smooth = true } = {}) {
    const h = Math.floor(poly.length / 2);
    const dd = smooth === 'rdp' ? polyPath([...rdp(poly.slice(0, h + 1), 0.35).slice(0, -1), ...rdp([...poly.slice(h), poly[0]], 0.35).slice(0, -1)]) : smooth ? closedPath(poly) : polyPath(poly);
    this.out.push(`<path class="fd-ill-${c}${cls ? ' ' + cls : ''}" fill="${HEX[c]}" style="--d:${d}ms" d="${dd}"/>`);
    return this;
  }
  square(cx, cy, s, deg, opts = {}) {
    const h = s / 2;
    const poly = [[-h, -h], [h, -h], [h, h], [-h, h]].map((p) => rot([cx + p[0], cy + p[1]], deg, [cx, cy]));
    return this.shape(poly, { smooth: false, ...opts });
  }
  raw(s) { this.out.push(s); return this; }
  group(cls, fn) { this.out.push(`<g class="${cls}">`); fn(); this.out.push('</g>'); return this; }
  svg(vb, label) {
    // The masks inherit their white round marker from <defs>, so the file draws itself
    // complete as an <img>; inline, the page's CSS animates each centreline (.fd-ink).
    const defs = `<defs fill="none" stroke="#fff" stroke-linecap="round" stroke-linejoin="round">${this.defs.join('')}</defs>`;
    return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="${vb}" class="fd-ill fd-draw" aria-hidden="true" focusable="false">\n<!-- ${label} -->\n${defs}\n${this.out.join('\n')}\n</svg>\n`;
  }
}

// Points along a hand-drawn rounded rectangle, clockwise from the top edge just past the
// top-left corner; `over` (0–0.2) laps past the start, drifting outward like the DS circle.
export function rrect(x, y, w, h, r, { over = 0.06, drift = 4, start = 0.03, rot: deg = 0, jit = 0, rr = Math.random } = {}) {
  const radii = [0, 1, 2, 3].map(() => r * (1 + (rr() - 0.5) * jit));
  const segs = [];
  const add = (kind, a) => segs.push({ kind, ...a });
  const [r0, r1, r2, r3] = radii;
  add('l', { a: [x + r0, y], b: [x + w - r1, y] });
  add('c', { c: [x + w - r1, y + r1], r: r1, a0: -Math.PI / 2, a1: 0 });
  add('l', { a: [x + w, y + r1], b: [x + w, y + h - r2] });
  add('c', { c: [x + w - r2, y + h - r2], r: r2, a0: 0, a1: Math.PI / 2 });
  add('l', { a: [x + w - r2, y + h], b: [x + r3, y + h] });
  add('c', { c: [x + r3, y + h - r3], r: r3, a0: Math.PI / 2, a1: Math.PI });
  add('l', { a: [x, y + h - r3], b: [x, y + r0] });
  add('c', { c: [x + r0, y + r0], r: r0, a0: Math.PI, a1: (3 * Math.PI) / 2 });
  const dense = [];
  for (const s of segs) {
    if (s.kind === 'l') for (let i = 0; i < 40; i++) dense.push([s.a[0] + (s.b[0] - s.a[0]) * (i / 40), s.a[1] + (s.b[1] - s.a[1]) * (i / 40)]);
    else for (let i = 0; i < 16; i++) { const an = s.a0 + (s.a1 - s.a0) * (i / 16); dense.push([s.c[0] + Math.cos(an) * s.r, s.c[1] + Math.sin(an) * s.r]); }
  }
  const per = resample([...dense, dense[0]], 2);
  per.pop();
  const N = per.length, i0 = Math.round(start * N), total = Math.round((1 + over) * N);
  const c = [x + w / 2, y + h / 2];
  const out = [];
  for (let i = 0; i <= total; i++) {
    let p = per[(i0 + i) % N];
    const u = i / total;
    // the lap drifts outward over its last stretch
    const k = Math.max(0, (u - (1 - over * 1.6)) / (over * 1.6 || 1));
    if (k > 0) { const dx = p[0] - c[0], dy = p[1] - c[1], l = Math.hypot(dx, dy); p = [p[0] + (dx / l) * drift * k, p[1] + (dy / l) * drift * k]; }
    out.push(deg ? rot(p, deg, c) : p);
  }
  return out;
}

// A closed, slightly irregular rounded rectangle for fills.
export function rrFill(x, y, w, h, r, { rot: deg = 0, c, jit = 0.6, rr = Math.random } = {}) {
  const pts = rrect(x, y, w, h, r, { over: 0, start: 0, rr }).filter((_, i) => i % 6 === 0);
  const cc = c ?? [x + w / 2, y + h / 2];
  return pts.map((p) => { const q = [p[0] + (rr() - 0.5) * jit, p[1] + (rr() - 0.5) * jit]; return deg ? rot(q, deg, cc) : q; });
}

export const R = (deg, c) => (p) => rot(p, deg, c);

// A closed loop walked once from `start` (0–1) and `over` past it, the lap drifting outward.
export function lap(loop, { start = 0, over = 0.07, drift = 4, c } = {}) {
  const per = resample([...loop, loop[0]], 2);
  per.pop();
  const N = per.length, i0 = Math.round(start * N), total = Math.round((1 + over) * N);
  const cc = c ?? [per.reduce((s, p) => s + p[0], 0) / N, per.reduce((s, p) => s + p[1], 0) / N];
  const out = [];
  for (let i = 0; i <= total; i++) {
    let p = per[(i0 + i) % N];
    const k = Math.max(0, (i / total - (1 - over * 1.6)) / (over * 1.6 || 1));
    if (k > 0) { const dx = p[0] - cc[0], dy = p[1] - cc[1], l = Math.hypot(dx, dy); p = [p[0] + (dx / l) * drift * k, p[1] + (dy / l) * drift * k]; }
    out.push(p);
  }
  return out;
}

// A speech bubble's closed outline: a rounded rectangle whose bottom edge opens into a tail
// between xa (right) and xb (left), pointing at `tip`.
export function bubble(x, y, w, h, r, { xa, xb, tip, bend = 0, rot: deg = 0 } = {}) {
  const loop = rrect(x, y, w, h, r, { over: 0, start: 0, rr: () => 0.5 });
  loop.pop();
  const bottom = (p) => Math.abs(p[1] - (y + h)) < 0.6;
  const ia = loop.findIndex((p) => bottom(p) && p[0] <= xa);
  const ib = loop.findIndex((p) => bottom(p) && p[0] <= xb);
  const A = loop[ia], B = loop[ib];
  const m1 = [(A[0] + tip[0]) / 2 + bend, (A[1] + tip[1]) / 2], m2 = [(B[0] + tip[0]) / 2 + bend * 0.6, (B[1] + tip[1]) / 2];
  const tail = [...spline([A, m1, tip], 10).slice(1), ...spline([tip, m2, B], 10).slice(1, -1)];
  const out = [...loop.slice(0, ia + 1), ...tail, ...loop.slice(ib)];
  const c = [x + w / 2, y + h / 2];
  return deg ? out.map((p) => rot(p, deg, c)) : out;
}
