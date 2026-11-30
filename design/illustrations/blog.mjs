// The empty blog: a notebook with only its title written, the marker on the first line,
// two drafts screwed up beside it.
import { Scene, rrect, rrFill, R, rng, rot } from './lib.mjs';

function blob(cx, cy, r, n, rr, j = 0.18) {
  return Array.from({ length: n }, (_, i) => {
    const a = (i / n) * Math.PI * 2, k = 1 + (rr() - 0.5) * j * 2;
    return [cx + Math.cos(a) * r * k, cy + Math.sin(a) * r * k];
  });
}

export function blog(K = 0.7) {
  const s = new Scene('fd-ill-blog-', 23);
  const rr = rng(5);
  const T = (ms) => Math.round(ms * K);

  const N = { x: 128, y: 66, w: 284, h: 296, r: 16 };
  const c = [N.x + N.w / 2, N.y + N.h / 2];
  const tilt = -5;
  const r = R(tilt, c);
  const L = (pts) => pts.map(r);

  // a sheet underneath, then the notebook's page (Bone), its Ink line printed a little off
  s.shape(rrFill(N.x + 4, N.y + 8, N.w, N.h, N.r, { rot: 4, c, rr }), { c: 'paper', d: 0 });
  s.stroke(rrect(N.x + 4, N.y + 8, N.w, N.h, N.r, { over: 0, drift: 0, start: 0.3, rot: 4, rr }), { dense: true, c: 'ink', w: 2.6, d: T(80), t: T(600), res: 8, prof: { a: 0.04, b: 0.06, s: 0.7, e: 0.5 } });
  s.shape(rrFill(N.x, N.y, N.w, N.h, N.r, { rot: tilt, c, rr }), { c: 'bone', d: T(120) });
  s.stroke(rrect(N.x - 4, N.y - 4, N.w, N.h, N.r, { over: 0.06, drift: 5, start: 0.02, rot: tilt, jit: 0.3, rr }), { dense: true, c: 'ink', w: 5.5, d: T(180), t: T(950), res: 7, prof: { a: 0.04, b: 0.08, wob: 0.12 } });

  // the rings of the spiral, crossing the top edge
  for (let i = 0; i < 7; i++) {
    const x = N.x + 30 + i * 37, y = N.y - 2;
    const loop = Array.from({ length: 9 }, (_, k) => { const a = -Math.PI / 2 + (k / 8) * Math.PI * 2.15; return [x + Math.cos(a) * 6.5, y + 4 + Math.sin(a) * 14]; });
    s.stroke(L(loop), { c: 'ink', w: 3.6, d: T(800 + i * 70), t: T(240), res: 4, wob: 0.3, prof: { a: 0.1, b: 0.2 } });
  }

  // the title, already written and underlined; the ruled lines still empty
  s.stroke(L([[160, 116], [246, 113], [334, 115]]), { c: 'ultra', w: 17, d: T(1250), t: T(400), prof: { s: 0.7, e: 0.55, b: 0.16 } });
  s.stroke(L([[156, 142], [214, 146], [282, 145], [330, 141], [344, 135]]), { c: 'ultra', w: 6.5, d: T(1650), t: T(380) });
  for (let i = 0; i < 6; i++) {
    const y = 184 + i * 29;
    s.stroke(L([[156, y], [276, y - 0.5], [392, y]]), { c: 'sand', w: 2.4, wob: 0.2, d: T(1350 + i * 90), t: T(200), res: 10, prof: { s: 0.9, e: 0.8, wob: 0.02 } });
  }
  // the first sentence, started
  s.stroke(L([[158, 180], [196, 178], [232, 180], [246, 179]]), { c: 'ink', w: 4.4, d: T(2050), t: T(320), prof: { e: 0.6 } });

  // the marker, its tip where the sentence stops
  const tip = r([250, 181]);
  const ang = 36;
  const M = (pts) => pts.map(([x, y]) => rot([tip[0] + x, tip[1] + y], ang, tip));
  const rect = (x0, x1, h, rad) => rrFill(tip[0] + x0, tip[1] - h / 2, x1 - x0, h, rad, { c: tip, rr, jit: 0.4 }).map((p) => rot(p, ang, tip));
  s.shape(rect(26, 178, 28, 9).map(([x, y]) => [x + 6, y + 6]), { c: 'ink', d: T(2250) });
  s.shape(rect(20, 178, 28, 9), { c: 'ultra', d: T(2250) });
  s.shape(rect(122, 182, 31, 8), { c: 'ink', d: T(2320) });
  s.shape(M([[1, 0], [21, -10.5], [21, 10.5]]), { c: 'ink', d: T(2250), smooth: false });
  s.stroke(M([[36, -6], [80, -7], [112, -6]]), { c: 'light', w: 3.4, d: T(2450), t: T(220) });

  // two drafts, screwed up: lumpy balls, angular creases
  const zig = (pts) => pts.flatMap((p, i) => (i ? Array.from({ length: 6 }, (_, k) => [pts[i - 1][0] + (p[0] - pts[i - 1][0]) * ((k + 1) / 6), pts[i - 1][1] + (p[1] - pts[i - 1][1]) * ((k + 1) / 6)]) : [p]));
  [
    [82, 322, 31, 2500, [[[-26, -6], [-12, -2], [-6, -14], [6, -8]], [[-8, 22], [-2, 8], [12, 6], [16, -4], [26, -10]], [[4, -27], [8, -18]]]],
    [40, 356, 20, 2680, [[[-17, 2], [-6, 0], [-2, -9]], [[2, 17], [5, 6], [16, 2]]]],
  ].forEach(([x, y, rad, d, creases]) => {
    const n = 15, ring = Array.from({ length: n }, (_, i) => { const a = (i / n) * Math.PI * 2, m = (i % 2 ? 0.9 : 1.04) + (rr() - 0.5) * 0.12; return [x + Math.cos(a) * rad * m, y + Math.sin(a) * rad * m]; });
    s.shape(ring.map(([px, py]) => [px + 4, py + 4]), { c: 'bone', d: T(d) });
    s.stroke([...ring, ring[0], ring[1], ring[2]], { c: 'ink', w: 4, wob: 0.3, d: T(d + 40), t: T(420), res: 4, prof: { a: 0.05, b: 0.1 } });
    creases.forEach((cr, i) => s.stroke(zig(cr.map(([cx, cy]) => [x + cx, y + cy])), { dense: true, c: 'ink', w: 2.4, wob: 0, d: T(d + 320 + i * 70), t: T(160), res: 3, prof: { s: 0.5, e: 0.4, wob: 0.05 } }));
  });

  return s.svg('0 0 520 400', 'frascella.dev · the empty blog: a notebook with only its title. Generated, marker with pressure.');
}
