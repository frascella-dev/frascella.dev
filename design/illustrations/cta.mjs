// «Parliamone»: a speech bubble (talk) turning into a website sketched in marker (build).
import { Scene, rrect, rrFill, R, rng, bubble, lap } from './lib.mjs';

export function cta(K = 0.7) {
  const s = new Scene('fd-ill-cta-', 7);
  const rr = rng(11);
  const T = (ms) => Math.round(ms * K);

  // ── the window, sketched on the band: Ink offset shadow, knockout, Bone line ──
  const W = { x: 140, y: 140, w: 360, h: 262, r: 22 };
  const c = [W.x + W.w / 2, W.y + W.h / 2];
  const tilt = -4;
  const r = R(tilt, c);
  const L = (pts) => pts.map(r);
  s.shape(rrFill(W.x + 13, W.y + 15, W.w, W.h, W.r, { rot: tilt, c, rr }), { c: 'ink', d: T(900) });
  s.shape(rrFill(W.x, W.y, W.w, W.h, W.r, { rot: tilt, c, rr, jit: 0 }), { c: 'ultra', d: T(900) });
  s.stroke(rrect(W.x, W.y, W.w, W.h, W.r, { over: 0.05, drift: 2.2, start: 0.015, rot: tilt, jit: 0.35, rr }), { dense: true, w: 6.5, d: T(950), t: T(1000), res: 7, prof: { s: 0.55, e: 0.25, a: 0.05, b: 0.08, wob: 0.12 } });
  s.stroke(L([[143, 188], [320, 184], [497, 187]]), { w: 4.5, d: T(1800), t: T(320) });
  s.stroke(rrect(242, 155, 168, 19, 9.5, { over: 0.05, drift: 2, rot: tilt, rr }).map((p) => p), { dense: true, w: 3, d: T(2000), t: T(380), res: 5, prof: { a: 0.06, b: 0.1 } });
  [[166, 165], [190, 165], [214, 165]].forEach(([x, y], i) => s.square(...r([x, y]), 11, 15 + tilt, { c: i === 2 ? 'light' : 'bone', d: T(1950 + i * 90) }));
  // it slid in, a little blurred: three speed lines, as the site's own arrivals
  [[[96, 292], [122, 291]], [[64, 316], [122, 315]], [[88, 340], [122, 340]]].forEach((ln, i) => s.stroke(L(ln), { w: 4.4, d: T(1500 + i * 100), t: T(220), prof: { s: 0.35, e: 0.5, a: 0.3 } }));
  // the page being sketched: a headline closed by the square stop, three lines, a button, a picture
  s.stroke(L([[168, 228], [262, 224], [350, 226]]), { w: 17, d: T(2150), t: T(400), prof: { s: 0.7, e: 0.55, b: 0.16 } });
  s.stroke(L([[168, 261], [228, 259], [278, 260]]), { w: 17, d: T(2500), t: T(280), prof: { s: 0.7, e: 0.6, b: 0.18 } });
  s.square(...r([298, 259]), 16, 15 + tilt, { c: 'light', d: T(2780) });
  [[[168, 298], [262, 296], [340, 297]], [[168, 318], [250, 317], [322, 318]], [[168, 338], [222, 337], [262, 338]]].forEach((ln, i) => s.stroke(L(ln), { w: 4.2, d: T(2650 + i * 110), t: T(230) }));
  s.stroke(rrect(364, 216, 110, 124, 11, { over: 0.06, drift: 3, rot: tilt, rr }), { dense: true, w: 4.5, d: T(2450), t: T(500), res: 6 });
  s.shape([[446, 250]].flatMap(([x, y]) => Array.from({ length: 14 }, (_, k) => [x + Math.cos(k / 14 * 6.283) * 11, y + Math.sin(k / 14 * 6.283) * 11])).map(r), { c: 'light', d: T(2900) });
  s.stroke(L([[374, 322], [398, 284], [408, 276], [420, 292], [430, 302], [442, 288], [450, 284], [466, 318]]), { w: 4.2, d: T(2950), t: T(380), res: 4 });
  s.shape(rrFill(168, 357, 122, 34, 17, { rot: tilt - 2, c: [229, 374], rr }), { c: 'bone', d: T(2950) });
  s.stroke(L([[186, 375], [212, 374], [238, 375]]), { w: 4.6, c: 'ink', d: T(3100), t: T(200) });
  s.stroke(L([[253, 381], [259, 374], [266, 367]]), { w: 3.6, c: 'ink', d: T(3250), t: T(130), prof: { e: 0.5 } });
  s.stroke(L([[257, 366], [262, 366], [267, 367], [267, 372], [267, 376]]), { w: 3.6, c: 'ink', d: T(3350), t: T(130), prof: { e: 0.5 } });

  // ── the bubble that starts it: a Bone sticker, its Ink line printed a little off ──
  s.group('fd-ill-tilt', () => {
    const bt = -6;
    const shape = bubble(24, 44, 214, 104, 42, { xa: 104, xb: 64, tip: [34, 186], bend: -4, rot: bt });
    const off = (dx, dy) => shape.map(([x, y]) => [x + dx, y + dy]);
    s.shape(off(10, 11), { c: 'ink', d: 0, smooth: 'rdp' });
    s.shape(shape, { c: 'bone', d: 0, smooth: 'rdp' });
    s.stroke(lap(off(-4, -4), { start: 0.06, over: 0.06, drift: 2.5 }), { dense: true, c: 'ink', w: 5.5, d: T(100), t: T(800), res: 6, prof: { a: 0.04, b: 0.08, wob: 0.14 } });
    const br = R(bt, [131, 96]);
    [[93, 96], [131, 96], [169, 96]].forEach(([x, y], i) => s.square(...br([x, y]), 17, 15 + bt, { c: 'ink', d: T(900 + i * 110) }));
  });

  // ── the answer: a small Ultramarine Light bubble with a check, its tail on the window ──
  const qt = 5;
  const q = bubble(410, 30, 120, 66, 31, { xa: 470, xb: 444, tip: [440, 128], bend: 6, rot: qt });
  s.shape(q, { c: 'light', d: T(3150), smooth: 'rdp' });
  s.stroke(lap(q.map(([x, y]) => [x - 4, y - 3]), { start: 0.1, over: 0.06, drift: 2.5 }), { dense: true, c: 'ink', w: 4.5, d: T(3200), t: T(600), res: 6, prof: { a: 0.05, b: 0.1 } });
  const qr = R(qt, [470, 63]);
  s.stroke([[446, 62], [458, 73], [464, 76], [476, 60], [492, 44]].map(qr), { c: 'ink', w: 7, d: T(3750), t: T(330), prof: { s: 0.6, e: 0.3 } });

  return s.svg('0 0 560 440', 'frascella.dev · «Parliamone»: a talk that becomes a site. Generated, marker with pressure.');
}
