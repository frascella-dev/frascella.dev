// The pages that show a state, one scene each, on the Sand panel like the empty blog:
//   404          a window with nothing in it but the number, and a pointer that clicked
//   403          «Eh, volevi»: a closed door, a velvet rope, a finger that wags no
//   riservato    the same door and rope, no finger: a page with a password
//   410          a link (the chain of the link icon) snapped in two
//   500          two cogs jammed by the marker, puffing
//   maintenance  «Torno subito»: a sign on a nail with a clock, a coffee beside it
// Ink lines, Bone fills, Ultramarine for the one thing that tells the story.
import { Scene, rrect, rrFill, R, rng, rot, lap, loop } from './lib.mjs';

const ring = (cx, cy, rx, ry = rx, n = 48, a0 = 0) =>
  Array.from({ length: n }, (_, i) => { const a = a0 + (i / n) * Math.PI * 2; return [cx + Math.cos(a) * rx, cy + Math.sin(a) * ry]; });
// An arc of a circle, angles in degrees (screen: y down).
const arc = (cx, cy, r, from, to, n = 24) =>
  Array.from({ length: n + 1 }, (_, i) => { const a = ((from + ((to - from) * i) / n) * Math.PI) / 180; return [cx + Math.cos(a) * r, cy + Math.sin(a) * r]; });
// A polyline with real corners, made dense so the marker keeps them.
const corners = (pts, step = 2) => pts.flatMap((p, i) => {
  if (!i) return [p];
  const a = pts[i - 1], n = Math.max(1, Math.round(Math.hypot(p[0] - a[0], p[1] - a[1]) / step));
  return Array.from({ length: n }, (_, k) => [a[0] + (p[0] - a[0]) * ((k + 1) / n), a[1] + (p[1] - a[1]) * ((k + 1) / n)]);
});
const timer = (K) => (ms) => Math.round(ms * K);

// The window of a site, as in the «Parliamone» band: an Ink shadow, the Bone sheet, its line
// a little off, the bar with three square dots and the address.
function frame(s, W, tilt, T, rr) {
  const c = [W.x + W.w / 2, W.y + W.h / 2];
  const r = R(tilt, c);
  const L = (pts) => pts.map(r);
  s.shape(rrFill(W.x + 11, W.y + 12, W.w, W.h, W.r, { rot: tilt, c, rr }), { c: 'ink', d: 0 });
  s.shape(rrFill(W.x, W.y, W.w, W.h, W.r, { rot: tilt, c, rr }), { c: 'bone', d: T(80) });
  s.stroke(rrect(W.x - 3, W.y - 3, W.w, W.h, W.r, { over: 0.06, drift: 5, start: 0.02, rot: tilt, jit: 0.3, rr }), { dense: true, c: 'ink', w: 5.5, d: T(150), t: T(950), res: 7, prof: { a: 0.04, b: 0.08, wob: 0.12 } });
  s.stroke(L([[W.x + 4, W.y + 50], [W.x + W.w / 2, W.y + 51], [W.x + W.w - 4, W.y + 49]]), { c: 'ink', w: 3, wob: 0.4, d: T(700), t: T(300), prof: { s: 0.8, e: 0.6 } });
  [0, 1, 2].forEach((i) => s.square(...r([W.x + 28 + i * 19, W.y + 26]), 10, tilt + 15, { c: 'ink', d: T(820 + i * 60) }));
  s.stroke(L(rrect(W.x + 102, W.y + 14, W.w - 150, 24, 12, { over: 0.04, drift: 2, rr })), { dense: true, c: 'ink', w: 2.4, d: T(900), t: T(420), res: 5, prof: { a: 0.05, b: 0.1, s: 0.7, e: 0.6 } });
  return { c, r, L };
}

export function notFound(K = 0.7) {
  const s = new Scene('fd-ill-404-', 404);
  const rr = rng(11);
  const T = timer(K);
  const W = { x: 72, y: 58, w: 376, h: 270, r: 18 };
  const { L } = frame(s, W, -4, T, rr);

  // the address, typed in full, and no page behind it
  s.stroke(L([[W.x + 118, W.y + 26], [W.x + 170, W.y + 25.5], [W.x + 214, W.y + 26]]), { c: 'ink', w: 3, wob: 0.3, d: T(1150), t: T(260), prof: { e: 0.6 } });
  s.stroke(L([[W.x + 222, W.y + 26], [W.x + 248, W.y + 26]]), { c: 'ultra', w: 3.4, wob: 0.2, d: T(1300), t: T(160) });

  // the number, by hand: 4 · 0 · 4
  const top = W.y + 92, h = 128, dw = 74, gap = 24;
  const x0 = W.x + W.w / 2 - (3 * dw + 2 * gap) / 2;
  const four = (x, d) => {
    s.stroke(L(corners([[x + 50, top + 2], [x + 4, top + 88], [x + 76, top + 86]])), { dense: true, c: 'ultra', w: 15, wob: 0.8, d: T(d), t: T(420), prof: { s: 0.6, e: 0.4, a: 0.08, b: 0.14 } });
    s.stroke(L([[x + 54, top + 34], [x + 55, top + 84], [x + 53, top + h]]), { c: 'ultra', w: 15, d: T(d + 380), t: T(260), prof: { s: 0.6, e: 0.4 } });
  };
  four(x0, 1450);
  s.stroke(L(lap(ring(x0 + dw + gap + dw / 2, top + h / 2, dw / 2 - 4, h / 2, 64, -Math.PI / 2), { over: 0.1, drift: 5 })), { dense: true, c: 'ultra', w: 15, d: T(2080), t: T(520), res: 6, prof: { s: 0.6, e: 0.4, a: 0.06, b: 0.12 } });
  four(x0 + 2 * (dw + gap), 2560);

  // the pointer that clicked, and its click
  const tip = [W.x + W.w - 46, W.y + W.h - 40];
  const cur = [[0, 0], [0, 40], [10, 31], [17, 47], [25, 43], [18, 28], [31, 28]].map(([x, y]) => rot([tip[0] + x * 1.25, tip[1] + y * 1.25], -8, tip));
  s.shape(cur.map(([x, y]) => [x + 4, y + 4]), { c: 'bone', d: T(3050), smooth: false });
  s.shape(cur, { c: 'ink', d: T(3050), smooth: false });
  [200, 232, 264].forEach((a, i) => {
    const u = [Math.cos((a * Math.PI) / 180), Math.sin((a * Math.PI) / 180)];
    s.stroke([[tip[0] + u[0] * 12, tip[1] + u[1] * 12], [tip[0] + u[0] * 30, tip[1] + u[1] * 30]], { c: 'ink', w: 3.4, wob: 0, d: T(3250 + i * 60), t: T(140), prof: { s: 0.7, e: 0.5 } });
  });

  return s.svg('0 0 520 400', 'frascella.dev · 404: a window with nothing in it but its number. Generated, marker with pressure.');
}

// 403; without the hand (`hand: false`) the same door and rope, centred: a page with a
// password, where whoever has it is welcome («riservato»).
export function forbidden(K = 0.7, { hand = true } = {}) {
  const s = new Scene(hand ? 'fd-ill-403-' : 'fd-ill-key-', 403);
  const rr = rng(7);
  const T = timer(K);
  if (!hand) s.raw('<g transform="translate(56 0)">');

  // the floor, the door (closed, the square dot on it like a sign)
  s.stroke([[24, 352], [180, 350], [330, 352], [hand ? 496 : 416, 349]], { c: 'ink', w: 3, wob: 0.6, d: 0, t: T(500), prof: { s: 0.7, e: 0.5 } });
  const D = { x: 112, y: 40, w: 184, h: 312, r: 10 };
  s.shape(rrFill(D.x, D.y, D.w, D.h, D.r, { rot: -1.5, rr }), { c: 'bone', d: T(120) });
  s.stroke(rrect(D.x - 3, D.y - 3, D.w, D.h + 2, D.r, { over: 0.05, drift: 4, start: 0.6, rot: -1.5, jit: 0.3, rr }), { dense: true, c: 'ink', w: 5.5, d: T(180), t: T(950), res: 7, prof: { a: 0.04, b: 0.08, wob: 0.12 } });
  const dc = [D.x + D.w / 2, D.y + D.h / 2];
  const P = (pts) => pts.map((p) => rot(p, -1.5, dc));
  s.stroke(P(rrect(D.x + 24, D.y + 28, D.w - 70, 112, 6, { over: 0.03, drift: 2, rr })), { dense: true, c: 'ink', w: 2.4, d: T(950), t: T(420), res: 5, prof: { a: 0.04, b: 0.06, s: 0.7, e: 0.6 } });
  s.stroke(P(rrect(D.x + 24, D.y + 166, D.w - 70, 118, 6, { over: 0.03, drift: 2, rr })), { dense: true, c: 'ink', w: 2.4, d: T(1150), t: T(420), res: 5, prof: { a: 0.04, b: 0.06, s: 0.7, e: 0.6 } });
  s.shape(P(ring(D.x + D.w - 22, D.y + 158, 7.5, 7.5, 14)), { c: 'ink', d: T(1300) });
  s.square(...rot([D.x + D.w / 2 - 23, D.y + 82], -1.5, dc), 30, 15, { c: 'ultra', d: T(1380) });

  // the rope in front: two posts and the velvet between them
  const post = (x, d) => {
    s.shape(ring(x, 352, 30, 8, 24), { c: 'ink', d: T(d) });
    s.stroke([[x, 342], [x + 0.5, 280], [x, 214]], { c: 'ink', w: 8, wob: 0.2, d: T(d + 40), t: T(260), prof: { s: 0.9, e: 0.8, a: 0.05, b: 0.08 } });
    s.shape(ring(x, 206, 11, 11, 18), { c: 'ink', d: T(d + 260) });
  };
  post(64, 1500);
  post(344, 1600);
  s.stroke([[72, 218], [130, 262], [204, 278], [278, 262], [336, 218]], { c: 'ultra', w: 15, wob: 0.6, d: T(1950), t: T(520), prof: { s: 0.75, e: 0.6, a: 0.06, b: 0.1 } });

  if (!hand) {
    s.raw('</g>');
    return s.svg('0 0 520 400', 'frascella.dev · a page with a password: a closed door behind a velvet rope. Generated, marker with pressure.');
  }

  // the hand: one finger up, it wags (.fd-ill-wag). A right hand, palm to us: the index
  // tapers to a round tip with two joint creases; middle, ring and little finger curl into
  // the fist, three knuckles that bulge on its right; the thumb folds across them, its nail
  // showing; the wrist goes into the sweater's cuff, drawn last, so the arm wags with it.
  s.group('fd-ill-wag', () => {
    const hand = loop([
      [415, 138], [427, 141], [431, 156], [432, 200], [433, 232],
      [444, 229], [465, 229], [479, 236], [481, 250], [471, 262],
      [482, 270], [483, 284], [472, 291], [478, 299], [474, 311], [462, 318],
      [460, 334], [410, 336], [403, 318],
      [392, 298], [391, 274], [395, 252], [398, 234], [397, 200], [398, 156], [403, 142],
    ]);
    s.shape(hand.filter((_, i) => i % 2 === 0), { c: 'bone', d: T(2420) });
    // the curled fingers parted, then the index finger's joints
    [[[473, 262], [459, 263.5], [445, 262]], [[474, 291], [462, 292.5], [450, 291]]].forEach((pts, i) =>
      s.stroke(pts, { c: 'ink', w: 3, wob: 0.2, d: T(2900 + i * 80), t: T(160), prof: { s: 0.9, e: 0.4 } }));
    [[[401, 200], [408, 202], [416, 200.5]], [[401, 168], [407, 169.5], [414, 168.5]]].forEach((pts, i) =>
      s.stroke(pts, { c: 'ink', w: 2.4, wob: 0, d: T(3060 + i * 80), t: T(120), prof: { s: 0.7, e: 0.5 } }));
    // the thumb, folded across the fist from the heel of the hand
    const thumb = [[407, 281], [425, 266], [443, 255], [456, 250], [465, 257], [461, 269], [447, 278], [431, 290], [417, 299]];
    s.shape(loop([...thumb, [402, 298]]).filter((_, i) => i % 2 === 0), { c: 'bone', d: T(3150) });
    s.stroke(lap(hand, { start: 0.62, over: 0.04, drift: 1 }), { dense: true, c: 'ink', w: 4.6, d: T(2480), t: T(760), res: 5, prof: { a: 0.04, b: 0.08 } });
    s.stroke(thumb, { c: 'ink', w: 4, wob: 0.3, d: T(3180), t: T(380), prof: { s: 0.3, e: 0.5, a: 0.12, b: 0.12 } });
    s.stroke(rrect(446, 253, 13, 10, 4, { over: 0.08, drift: 1, start: 0.6, rot: -28, rr }), { dense: true, c: 'ink', w: 2.2, d: T(3420), t: T(160), res: 4, prof: { s: 0.7, e: 0.6 } });
    // the cuff over the wrist
    s.shape(rrFill(398, 316, 76, 82, 10, { rot: -3, rr }), { c: 'ink', d: T(2350) });
    s.stroke([[402, 334], [436, 333], [470, 331]], { c: 'sand', w: 2.4, wob: 0.2, d: T(2450), t: T(200), prof: { s: 0.9, e: 0.8 } });
  });

  // the wag, both ways (arcs around the wrist)
  const pivot = [436, 380];
  [[-112, -103, 236], [-112, -104, 260], [-80, -71, 236], [-79, -71, 260]].forEach(([a, b, rad], i) =>
    s.stroke(arc(pivot[0], pivot[1], rad, a, b, 10), { c: 'ultra', w: 4.4, wob: 0, d: T(3450 + i * 70), t: T(200), prof: { s: 0.6, e: 0.4 } }));

  return s.svg('0 0 520 400', 'frascella.dev · 403, «Eh, volevi»: a closed door, a velvet rope, a finger that wags no. Generated, marker with pressure.');
}

export const reserved = (K = 0.7) => forbidden(K, { hand: false });

export function gone(K = 0.7) {
  const s = new Scene('fd-ill-410-', 410);
  const rr = rng(41);
  const T = timer(K);

  // the two loops of the link icon, pulled apart along one axis; each open where it broke
  const ang = -35, u = [Math.cos((ang * Math.PI) / 180), Math.sin((ang * Math.PI) / 180)];
  const M = [262, 204], half = 126, Lw = 204, Lh = 92;
  const loops = [[M[0] - u[0] * half, M[1] - u[1] * half, 0.36], [M[0] + u[0] * half, M[1] + u[1] * half, 0.86]];
  loops.forEach(([cx, cy, open], i) => {
    const opts = { over: -0.11, drift: 0, start: open + 0.055, rot: ang, rr };
    s.stroke(rrect(cx - Lw / 2 + 7, cy - Lh / 2 + 8, Lw, Lh, Lh / 2, opts), { dense: true, c: 'bone', w: 17, d: T(i * 260), t: T(800), res: 6, prof: { a: 0.05, b: 0.08, s: 0.7, e: 0.5 } });
    s.stroke(rrect(cx - Lw / 2, cy - Lh / 2, Lw, Lh, Lh / 2, opts), { dense: true, c: 'ink', w: 15, d: T(120 + i * 260), t: T(800), res: 6, prof: { a: 0.05, b: 0.08, s: 0.7, e: 0.5 } });
  });

  // the snap: rays out of the gap, a chip flying, the square dot dropped
  [[-128, 30], [-62, 34], [28, 30], [118, 26]].forEach(([a, len], i) => {
    const v = [Math.cos(((a + ang) * Math.PI) / 180), Math.sin(((a + ang) * Math.PI) / 180)];
    s.stroke([[M[0] + v[0] * 24, M[1] + v[1] * 24], [M[0] + v[0] * (24 + len), M[1] + v[1] * (24 + len)]], { c: 'ultra', w: 4.6, wob: 0, d: T(1250 + i * 70), t: T(160), prof: { s: 0.7, e: 0.4 } });
  });
  s.square(M[0] + 30, M[1] + 92, 20, 28, { c: 'ultra', d: T(1650) });
  s.stroke([[M[0] + 22, M[1] + 50], [M[0] + 27, M[1] + 64], [M[0] + 29, M[1] + 74]], { c: 'ink', w: 2.4, wob: 0, d: T(1700), t: T(140), prof: { s: 0.5, e: 0.4 } });
  s.stroke([[M[0] + 40, M[1] + 48], [M[0] + 41, M[1] + 60]], { c: 'ink', w: 2.4, wob: 0, d: T(1760), t: T(120), prof: { s: 0.5, e: 0.4 } });

  return s.svg('0 0 520 400', 'frascella.dev · 410: the link icon snapped in two. Generated, marker with pressure.');
}

// A cog's outline: n teeth between radii ri and ro.
function cog(cx, cy, ro, ri, n, phase = 0) {
  const pts = [];
  for (let i = 0; i < n; i++) {
    const a = phase + (i / n) * Math.PI * 2, st = Math.PI / n;
    const at = (aa, rad) => [cx + Math.cos(aa) * rad, cy + Math.sin(aa) * rad];
    pts.push(at(a - st * 0.62, ri), at(a - st * 0.38, ro), at(a + st * 0.38, ro), at(a + st * 0.62, ri));
    for (let k = 1; k < 4; k++) pts.push(at(a + st * 0.62 + (k / 4) * st * 0.76, ri));
  }
  return corners([...pts, pts[0]], 2.5).slice(0, -1);
}

export function error(K = 0.7) {
  const s = new Scene('fd-ill-500-', 500);
  const rr = rng(50);
  const T = timer(K);

  const A = [196, 236], B = [356, 158];
  const big = cog(A[0], A[1], 104, 84, 11, 0.12), small = cog(B[0], B[1], 64, 47, 7, 0.5);
  [[big, A, 26, 0], [small, B, 16, 380]].forEach(([poly, c, hole, d]) => {
    s.shape(poly.map(([x, y]) => [x + 8, y + 9]), { c: 'ink', d: T(d), smooth: 'rdp' });
    s.shape(poly, { c: 'bone', d: T(d + 60), smooth: 'rdp' });
    s.stroke(lap(poly, { over: 0.04, drift: 3, start: 0.1 }), { dense: true, c: 'ink', w: 5, d: T(d + 120), t: T(1000), res: 5, prof: { a: 0.03, b: 0.06, wob: 0.1 } });
    s.shape(ring(c[0], c[1], hole, hole, 24), { c: 'sand', d: T(d + 900) });
    s.stroke(lap(ring(c[0], c[1], hole, hole, 40), { over: 0.1, drift: 2 }), { dense: true, c: 'ink', w: 3.6, d: T(d + 950), t: T(320), res: 4 });
  });

  // the marker, jammed in the teeth where the two meet
  const v = [B[0] - A[0], B[1] - A[1]], l = Math.hypot(...v);
  const tip = [A[0] + (v[0] / l) * 96 + 4, A[1] + (v[1] / l) * 96 - 6];
  const ang = (Math.atan2(v[0], -v[1]) * 180) / Math.PI - 8;
  const M = (pts) => pts.map(([x, y]) => rot([tip[0] + x, tip[1] + y], ang, tip));
  const rect = (x0, x1, h, rad) => rrFill(tip[0] + x0, tip[1] - h / 2, x1 - x0, h, rad, { c: tip, rr, jit: 0.4 }).map((p) => rot(p, ang, tip));
  s.shape(rect(26, 176, 28, 9).map(([x, y]) => [x + 6, y + 6]), { c: 'ink', d: T(1500) });
  s.shape(rect(20, 176, 28, 9), { c: 'ultra', d: T(1500) });
  s.shape(rect(120, 180, 31, 8), { c: 'ink', d: T(1570) });
  s.shape(M([[1, 0], [21, -10.5], [21, 10.5]]), { c: 'ink', d: T(1500), smooth: false });
  s.stroke(M([[36, -6], [80, -7], [110, -6]]), { c: 'light', w: 3.4, d: T(1700), t: T(220) });

  // puffs rising from the jam, and the shake
  [[300, 96, 22, 1900], [340, 58, 16, 2050], [290, 42, 10, 2180]].forEach(([x, y, rad, d]) => {
    const puff = Array.from({ length: 60 }, (_, i) => { const a = (i / 60) * Math.PI * 2, k = 1 + 0.16 * Math.abs(Math.sin(a * 2.5)); return [x + Math.cos(a) * rad * k, y + Math.sin(a) * rad * k]; });
    s.shape(puff, { c: 'bone', d: T(d) });
    s.stroke(lap(puff, { over: 0.08, drift: 2 }), { dense: true, c: 'ink', w: 3, d: T(d + 40), t: T(300), res: 4 });
  });
  [[72, 200, 40], [56, 240, 32], [76, 282, 24]].forEach(([x, y, len], i) =>
    s.stroke([[x, y - len / 2], [x - 5, y], [x, y + len / 2]], { c: 'ink', w: 4, wob: 0, d: T(2350 + i * 70), t: T(160), prof: { s: 0.6, e: 0.4 } }));

  return s.svg('0 0 520 400', 'frascella.dev · 500: two cogs jammed by the marker. Generated, marker with pressure.');
}

// Joined-up writing, as a scribble: loops along a line (a prolate cycloid), uneven.
function writing(x0, y0, len, rr, { step = 15, loop = 6, h = 13 } = {}) {
  const out = [];
  const n = Math.round((len / step) * 24);
  for (let i = 0; i <= n; i++) {
    const t = (i / 24) * Math.PI * 2;
    const k = 1 + 0.25 * Math.sin(t * 0.37 + rr() * 0.3);
    out.push([x0 + (step * t) / (Math.PI * 2) + loop * Math.sin(t), y0 - h * k * (1 - Math.cos(t)) / 2 + 2]);
  }
  return out;
}

export function maintenance(K = 0.7) {
  const s = new Scene('fd-ill-wip-', 503);
  const rr = rng(3);
  const T = timer(K);

  // the nail and the string
  const nail = [262, 40];
  s.stroke([[150, 124], [206, 82], [nail[0], nail[1] + 2]], { c: 'ink', w: 2.6, wob: 0.2, d: 0, t: T(260), prof: { s: 0.8, e: 0.8 } });
  s.stroke([[nail[0], nail[1] + 2], [318, 82], [374, 124]], { c: 'ink', w: 2.6, wob: 0.2, d: T(200), t: T(260), prof: { s: 0.8, e: 0.8 } });
  s.square(nail[0], nail[1], 13, 15, { c: 'ink', d: T(40) });

  // the sign, a little crooked
  const C = { x: 112, y: 112, w: 300, h: 164, r: 14 }, tilt = -4;
  const c = [C.x + C.w / 2, C.y + C.h / 2];
  const r = R(tilt, c);
  const L = (pts) => pts.map(r);
  s.shape(rrFill(C.x + 9, C.y + 10, C.w, C.h, C.r, { rot: tilt, c, rr }), { c: 'ink', d: T(300) });
  s.shape(rrFill(C.x, C.y, C.w, C.h, C.r, { rot: tilt, c, rr }), { c: 'bone', d: T(360) });
  s.stroke(rrect(C.x - 3, C.y - 3, C.w, C.h, C.r, { over: 0.06, drift: 5, start: 0.02, rot: tilt, jit: 0.3, rr }), { dense: true, c: 'ink', w: 5.5, d: T(420), t: T(900), res: 7, prof: { a: 0.04, b: 0.08, wob: 0.12 } });
  [[C.x + 38, C.y + 14], [C.x + C.w - 38, C.y + 14]].forEach((p, i) => s.shape(L(ring(p[0], p[1], 5, 5, 12)), { c: 'ink', d: T(1250 + i * 40) }));

  // the clock: back in a quarter of an hour
  const k = r([C.x + 78, C.y + 88]);
  s.stroke(lap(ring(k[0], k[1], 44, 44, 64, -Math.PI / 2), { over: 0.08, drift: 3 }), { dense: true, c: 'ink', w: 4.2, d: T(1300), t: T(520), res: 5, prof: { a: 0.05, b: 0.1 } });
  [0, 90, 180, 270].forEach((a, i) => {
    const v = [Math.cos(((a + tilt) * Math.PI) / 180), Math.sin(((a + tilt) * Math.PI) / 180)];
    s.stroke([[k[0] + v[0] * 33, k[1] + v[1] * 33], [k[0] + v[0] * 39, k[1] + v[1] * 39]], { c: 'ink', w: 3, wob: 0, d: T(1700 + i * 40), t: T(80), prof: { s: 0.8, e: 0.7 } });
  });
  s.stroke([[k[0], k[1]], rot([k[0], k[1] - 22], tilt + 8, k)], { c: 'ultra', w: 6, wob: 0, d: T(1900), t: T(200), prof: { s: 0.9, e: 0.6 } });
  s.stroke([[k[0], k[1]], rot([k[0] + 30, k[1]], tilt, k)], { c: 'ultra', w: 5, wob: 0, d: T(2050), t: T(200), prof: { s: 0.9, e: 0.6 } });
  s.square(k[0], k[1], 9, 15 + tilt, { c: 'ink', d: T(2150) });

  // «torno subito», in a hurry, the second word underlined
  s.stroke(L(writing(C.x + 150, C.y + 74, 92, rr)), { dense: true, c: 'ink', w: 3.2, wob: 0, d: T(2250), t: T(520), res: 3, prof: { a: 0.04, b: 0.08, s: 0.6, e: 0.5 } });
  s.stroke(L(writing(C.x + 150, C.y + 112, 118, rr)), { dense: true, c: 'ink', w: 3.2, wob: 0, d: T(2650), t: T(560), res: 3, prof: { a: 0.04, b: 0.08, s: 0.6, e: 0.5 } });
  s.stroke(L([[C.x + 146, C.y + 128], [C.x + 214, C.y + 131], [C.x + 268, C.y + 127], [C.x + 280, C.y + 121]]), { c: 'ultra', w: 6.5, d: T(3150), t: T(360) });

  // a coffee, still hot
  const cup = { x: 392, y: 300, w: 72, h: 58 };
  s.stroke([[364, 362], [430, 361], [494, 363]], { c: 'ink', w: 3, wob: 0.4, d: T(3300), t: T(260), prof: { s: 0.7, e: 0.5 } });
  s.shape(rrFill(cup.x, cup.y, cup.w, cup.h, 14, { rr, jit: 0.3 }), { c: 'bone', d: T(3350) });
  s.stroke(corners([[cup.x, cup.y + 2], [cup.x + 3, cup.y + cup.h - 12]]).concat(arc(cup.x + 15, cup.y + cup.h - 12, 12, 180, 90, 10).slice(1), corners([[cup.x + 15, cup.y + cup.h], [cup.x + cup.w - 15, cup.y + cup.h]]).slice(1), arc(cup.x + cup.w - 15, cup.y + cup.h - 12, 12, 90, 0, 10).slice(1), corners([[cup.x + cup.w - 3, cup.y + cup.h - 12], [cup.x + cup.w, cup.y + 2]]).slice(1)), { dense: true, c: 'ink', w: 4.2, d: T(3400), t: T(420), res: 4, prof: { a: 0.05, b: 0.08 } });
  s.stroke([[cup.x - 3, cup.y + 2], [cup.x + cup.w / 2, cup.y], [cup.x + cup.w + 3, cup.y + 2]], { c: 'ink', w: 3.6, wob: 0, d: T(3500), t: T(200) });
  s.stroke(arc(cup.x + cup.w + 2, cup.y + 20, 12, -80, 90, 14), { c: 'ink', w: 3.8, wob: 0, d: T(3600), t: T(220) });
  [[cup.x + 18, 3700], [cup.x + 40, 3800]].forEach(([x, d]) =>
    s.stroke([[x, cup.y - 10], [x - 6, cup.y - 22], [x + 4, cup.y - 34], [x - 3, cup.y - 48]], { c: 'ink', w: 3.4, wob: 0.3, d: T(d), t: T(260), prof: { s: 0.5, e: 0.3 } }));

  return s.svg('0 0 520 400', 'frascella.dev · maintenance, «Torno subito»: a sign on a nail with a clock, and a coffee. Generated, marker with pressure.');
}
