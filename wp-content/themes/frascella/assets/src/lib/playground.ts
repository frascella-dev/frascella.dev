/**
 * The stack playground (design: Playground): the tools as rigid discs in a box. Mass goes
 * with area and inertia is a solid disc's, so gravity, restitution and Coulomb friction
 * coupled to spin make them bounce, slide and roll, and rolling resistance brings a rolling
 * ball to rest instead of letting it roll forever.
 *
 * The solver is the soft-step kind (Box2D v3's): a fixed 120 Hz step in four sub-steps;
 * contacts are found once per step, speculatively (a gap that will close within the step is
 * already a contact, so nothing tunnels), and start from the last step's impulses (warm
 * start); each sub-step solves them as soft constraints that also push overlap out, then
 * relaxes them without that push, so a stack rests without jitter or sinking and the push
 * never turns into a bounce. Balls that stay slow together fall asleep; when every ball
 * sleeps, or the box is off screen, the loop stops. Frames are drawn between two steps.
 *
 * The hand is a soft spring on the point it grabbed (a mouse joint): a held ball hangs from
 * that point, shoves the others with a bounded force and never passes through a wall, and
 * leaves at the pointer's speed. An impact squashes a ball a little against what it hit
 * (visual only, keeping its area) and throws sparks and dust in the balls' colours on the
 * canvas over them, as many as the impact's impulse.
 *
 * Lengths are at the design's scale (the box's 15 px font size) and follow it, so the
 * phone's smaller balls behave as the same balls seen from further away.
 *
 * Under reduced motion there is no simulation and no particles: the balls are laid out in
 * rows at the bottom. The artboard's script (SiteHome) runs the same engine, number for number.
 */
import { everyFrame, reducedMotion } from "./pointer.ts";

interface Ball {
    el: HTMLElement;
    i: number;
    r: number;
    /** Inverse mass (mass ∝ area) and inverse moment of inertia (½ m r²). */
    im: number;
    ii: number;
    x: number;
    y: number;
    vx: number;
    vy: number;
    /** Angle and angular velocity (clockwise, as CSS turns). */
    a: number;
    w: number;
    /** The pose before the last step: a frame is drawn between the two. */
    ox: number;
    oy: number;
    oa: number;
    awake: boolean;
    /** How long it has been slow (s). */
    slow: number;
    /** Whether it has entered the box (until then the top is open, so it can fall in). */
    inBox: boolean;
    /** Impact squash: amount (> 0 flattened), its rate, the axis toward what it hit. */
    q: number;
    qv: number;
    ux: number;
    uy: number;
    /** Its sparks' colour, and the transform last written. */
    ink: string;
    drawn: string;
}

interface Soft {
    rate: number;
    mass: number;
    imp: number;
}

interface Contact {
    a: Ball;
    /** The other ball, or null for a wall (the line n·p = off). */
    b: Ball | null;
    off: number;
    nx: number;
    ny: number;
    /** Inverse masses and inertias this step (0 for a sleeping ball), and effective masses. */
    ia: number;
    ib: number;
    ja: number;
    jb: number;
    mn: number;
    mt: number;
    mr: number;
    /** Rolling radius. */
    rr: number;
    /** Accumulated impulses: normal, tangent, rolling (the next step starts from them). */
    pn: number;
    pt: number;
    pr: number;
    /** Normal relative velocity before solving (< 0: closing), largest normal impulse. */
    rel: number;
    max: number;
    soft: Soft;
    /** The step it was last found in. */
    seen: number;
}

interface Hand {
    b: Ball;
    /** The grabbed point in the ball's frame, the pointer, the accumulated impulse. */
    lx: number;
    ly: number;
    tx: number;
    ty: number;
    px: number;
    py: number;
}

interface Sample {
    x: number;
    y: number;
    t: number;
}

const STEP = 1 / 120;
const SUBSTEPS = 4;
const SUB = STEP / SUBSTEPS;

// px and px/s at the design's scale (multiplied by the box's font size / 15). Gravity is
// light on purpose (a toy, not a lab): what depends on speeds follows it, about × √(g ratio).
const GRAVITY = 1600;
const BOUNCE_MIN = 90;
const PUSH_MAX = 600;
const SPECULATIVE = 4;
const SLEEP_SPEED = 6;
const WAKE_SPEED = 15;
const THROW_MAX = 2800;
const FX_MIN = 190;
const FX_FULL = 1000;
/** Sparks fall and dust rises at their own pace (px/s²), whatever the balls' gravity. */
const SPARK_FALL = 1650;
const DUST_RISE = 90;

const RESTITUTION = 0.5;
const FRICTION = 0.45;
/** Rolling resistance, as a fraction of the rolling radius. */
const ROLLING = 0.08;
/** Air drag on motion and on spin, 1/s. */
const AIR = 0.05;
const SPIN_AIR = 0.1;
const SLEEP_TIME = 0.4;

/** Contacts: stiffness (Hz) and damping ratio; walls twice as stiff. */
const CONTACT = soft(30, 10, SUB);
const WALL = soft(60, 10, SUB);
/** The hand: a spring of 7 Hz, nearly critically damped, its pull up to 180 000 px/s². */
const HAND = soft(7, 0.9, SUB);
const HAND_PULL = 180000;
const HAND_SPIN_AIR = 4;

/** The squash: a quick spring (9 Hz, ζ 0.55, so one small rebound) and its deepest squash. */
const SQUASH_K = 3198;
const SQUASH_C = 62;
const SQUASH_MAX = 0.06;

const FX_MAX = 160;
const FX_STRIDE = 8;

/** A soft constraint's coefficients for stiffness hz, damping ratio zeta and step h. */
function soft(hz: number, zeta: number, h: number): Soft {
    const om = 2 * Math.PI * hz;
    const a1 = 2 * zeta + h * om;
    const a2 = h * om * a1;
    const a3 = 1 / (1 + a2);
    return { rate: om / a1, mass: a2 * a3, imp: a3 };
}

export function initPlayground(root: ParentNode = document): void {
    for (const box of root.querySelectorAll<HTMLElement>(".fd-play")) {
        if (box.dataset.ready === "true") continue;
        box.dataset.ready = "true";
        new Playground(box);
    }
}

class Playground {
    private readonly box: HTMLElement;
    private readonly balls: Ball[];
    private readonly reduce = reducedMotion();
    private readonly canvas: HTMLCanvasElement | null;
    private ctx: CanvasRenderingContext2D | null = null;
    private w = 0;
    private h = 0;
    /** The scale: the box's font size / 15 px. */
    private k = 1;
    private dpr = 1;
    private acc = 0;
    private started = false;
    private visible = true;
    private running = false;
    private step = 0;
    private readonly contacts: Contact[] = [];
    /** One contact per pair (and per ball and wall), kept across steps for the warm start. */
    private readonly pairs: (Contact | undefined)[] = [];
    private readonly root: number[] = [];
    private readonly least: number[] = [];
    private hand: Hand | null = null;
    private readonly hist: Sample[] = [];
    private io: IntersectionObserver | null = null;
    /** Particles: x, y, vx, vy, life, ttl, size, kind (0 spark, 1 dust), and colours. */
    private readonly fx = new Float32Array(FX_MAX * FX_STRIDE);
    private readonly fxInk: string[] = [];
    private fxn = 0;
    private fxDrawn = false;
    private dust = "";
    private mass = 1;

    constructor(box: HTMLElement) {
        this.box = box;
        this.canvas = box.querySelector<HTMLCanvasElement>(".fd-play-fx");
        this.balls = [...box.querySelectorAll<HTMLElement>(".fd-ball")].map((el, i) => ({
            el,
            i,
            r: 50,
            im: 0,
            ii: 0,
            x: 0,
            y: 0,
            vx: 0,
            vy: 0,
            a: 0,
            w: 0,
            ox: 0,
            oy: 0,
            oa: 0,
            awake: true,
            slow: 0,
            inBox: false,
            q: 0,
            qv: 0,
            ux: 0,
            uy: 1,
            ink: "",
            drawn: "",
        }));
        if (this.balls.length === 0) return;
        this.size();
        const k = this.k;
        for (const b of this.balls) {
            // Above the box, spread across it, each a little higher than the last.
            b.x = b.r + ((b.i * 0.618034) % 1) * Math.max(1, this.w - 2 * b.r);
            b.y = -b.r - 40 * k - b.i * 50 * k;
            b.vx = (Math.random() - 0.5) * 80 * k;
            // Reduced motion lays them out nearly upright, so every name reads.
            b.a = this.reduce ? (((b.i * 0.618034) % 1) - 0.5) * 0.6 : Math.random() * 6.28;
            b.ox = b.x;
            b.oy = b.y;
            b.oa = b.a;
        }
        if (this.reduce) {
            this.settle();
            window.addEventListener("resize", this.onResize);
            return;
        }
        this.place(1);

        box.addEventListener("pointerdown", this.onDown);
        box.querySelector<HTMLButtonElement>(".fd-play-btn")?.addEventListener("click", () => this.shake());
        window.addEventListener("pointermove", this.onMove, { passive: true });
        window.addEventListener("pointerup", this.onUp);
        window.addEventListener("pointercancel", this.onUp);
        window.addEventListener("resize", this.onResize);
        if ("IntersectionObserver" in window) {
            // They fall in once a quarter of the box is in view; the loop stops off screen.
            this.io = new IntersectionObserver(
                (entries) => {
                    for (const en of entries) {
                        this.visible = en.isIntersecting;
                        if (en.intersectionRatio >= 0.25) this.started = true;
                    }
                    this.wake();
                },
                { threshold: [0, 0.25] },
            );
            this.io.observe(box);
        } else {
            this.started = true;
            this.wake();
        }
    }

    private destroy(): void {
        window.removeEventListener("pointermove", this.onMove);
        window.removeEventListener("pointerup", this.onUp);
        window.removeEventListener("pointercancel", this.onUp);
        window.removeEventListener("resize", this.onResize);
        this.io?.disconnect();
    }

    /** Run the loop again (it stops by itself when there is nothing left to move). */
    private wake(): void {
        if (this.running || this.reduce || !this.started || !this.visible) return;
        this.running = true;
        this.acc = 0;
        everyFrame(this.frame);
    }

    private rouse(b: Ball): void {
        b.awake = true;
        b.slow = 0;
    }

    private readonly frame = (_t: number, dt: number): boolean => {
        if (!this.box.isConnected) {
            this.destroy();
            this.running = false;
            return false;
        }
        if (!this.started || !this.visible) {
            this.running = false;
            return false;
        }
        this.acc = Math.min(this.acc + dt, 4 * STEP);
        while (this.acc >= STEP) {
            this.tick();
            this.acc -= STEP;
        }
        this.place(this.acc / STEP);
        this.particles(dt);
        if (this.hand || this.fxn > 0 || this.balls.some((b) => b.awake || b.q !== 0)) return true;
        this.place(1);
        this.running = false;
        return false;
    };

    /* The hand ---------------------------------------------------------------------- */

    private local(e: PointerEvent): { x: number; y: number } {
        const rc = this.box.getBoundingClientRect();
        return { x: e.clientX - rc.left, y: e.clientY - rc.top };
    }

    private readonly onDown = (e: PointerEvent) => {
        const el = (e.target as Element | null)?.closest(".fd-ball");
        const b = el ? this.balls.find((x) => x.el === el) : undefined;
        if (!b || this.hand) return;
        e.preventDefault();
        const p = this.local(e);
        // The grabbed point, in the ball's own frame (it turns with the ball).
        const dx = p.x - b.x;
        const dy = p.y - b.y;
        const c = Math.cos(b.a);
        const s = Math.sin(b.a);
        this.hand = { b, lx: dx * c + dy * s, ly: -dx * s + dy * c, tx: p.x, ty: p.y, px: 0, py: 0 };
        this.hist.length = 0;
        this.hist.push({ x: p.x, y: p.y, t: performance.now() });
        b.inBox = true;
        b.el.setAttribute("data-grab", "true");
        this.rouse(b);
        this.started = true;
        this.wake();
    };

    private readonly onMove = (e: PointerEvent) => {
        if (!this.hand) return;
        const p = this.local(e);
        const now = performance.now();
        this.hand.tx = Math.max(0, Math.min(this.w, p.x));
        this.hand.ty = Math.max(0, Math.min(this.h, p.y));
        this.hist.push({ x: p.x, y: p.y, t: now });
        while (this.hist.length > 2 && now - this.hist[0].t > 100) this.hist.shift();
    };

    /** Let go: the ball leaves at the pointer's speed over its last 100 ms (capped). */
    private readonly onUp = () => {
        const hand = this.hand;
        if (!hand) return;
        const b = hand.b;
        const h = this.hist;
        const now = performance.now();
        if (h.length > 1 && now - h[h.length - 1].t < 100) {
            const a = h[0];
            const z = h[h.length - 1];
            const dt = Math.max(0.016, (z.t - a.t) / 1000);
            let vx = (z.x - a.x) / dt;
            let vy = (z.y - a.y) / dt;
            const sp = Math.hypot(vx, vy);
            const max = THROW_MAX * this.k;
            if (sp > max) {
                vx *= max / sp;
                vy *= max / sp;
            }
            b.vx = vx;
            b.vy = vy;
        }
        // Otherwise the hand had stopped: the ball keeps what the spring gave it.
        b.el.setAttribute("data-grab", "false");
        this.hand = null;
        this.rouse(b);
        this.wake();
    };

    private readonly onResize = () => {
        this.size();
        if (this.reduce) this.settle();
        else this.wake();
    };

    private size(): void {
        this.w = this.box.clientWidth;
        this.h = this.box.clientHeight;
        this.k = (parseFloat(getComputedStyle(this.box).fontSize) || 15) / 15;
        let m = 0;
        for (const b of this.balls) {
            b.r = b.el.offsetWidth / 2 || b.r;
            const mass = b.r * b.r;
            b.im = 1 / mass;
            b.ii = 2 / (mass * b.r * b.r);
            b.x = Math.max(b.r, Math.min(this.w - b.r, b.x));
            if (b.inBox) b.y = Math.min(this.h - b.r, b.y);
            this.rouse(b);
            m += mass;
        }
        this.mass = m / this.balls.length;
        if (this.canvas && !this.reduce) {
            this.dpr = Math.min(2, window.devicePixelRatio || 1);
            this.canvas.width = Math.round(this.w * this.dpr);
            this.canvas.height = Math.round(this.h * this.dpr);
            this.ctx = this.canvas.getContext("2d");
            this.fxDrawn = false;
        }
    }

    private shake(): void {
        const k = this.k;
        for (const b of this.balls) {
            if (this.hand?.b === b) continue;
            this.rouse(b);
            b.inBox = true;
            b.vy -= (650 + Math.random() * 500) * k;
            b.vx += (Math.random() - 0.5) * 660 * k;
            b.w += (Math.random() - 0.5) * 8;
        }
        this.started = true;
        this.wake();
    }

    /* Drawing ----------------------------------------------------------------------- */

    /**
     * Each ball between its last two poses (t from 0 to 1). A squash scales it along the
     * impact's axis and back across it (area kept), anchored on the side that hit.
     */
    private place(t: number): void {
        for (const b of this.balls) {
            const x = b.ox + (b.x - b.ox) * t - b.r;
            const y = b.oy + (b.y - b.oy) * t - b.r;
            const a = b.oa + (b.a - b.oa) * t;
            let tr: string;
            if (b.q !== 0) {
                const s1 = 1 - b.q;
                const s2 = 1 / s1;
                const ux = b.ux;
                const uy = b.uy;
                const sh = b.r * b.q;
                const m = (s1 - s2) * ux * uy;
                tr =
                    `translate3d(${(x + ux * sh).toFixed(2)}px,${(y + uy * sh).toFixed(2)}px,0) ` +
                    `matrix(${(s1 * ux * ux + s2 * uy * uy).toFixed(4)},${m.toFixed(4)},${m.toFixed(4)},${(s1 * uy * uy + s2 * ux * ux).toFixed(4)},0,0) ` +
                    `rotate(${a.toFixed(4)}rad)`;
            } else {
                tr = `translate3d(${x.toFixed(2)}px,${y.toFixed(2)}px,0) rotate(${a.toFixed(4)}rad)`;
            }
            if (tr !== b.drawn) {
                b.el.style.transform = tr;
                b.drawn = tr;
            }
        }
    }

    /** Reduced motion: rows from the bottom left, each on the tallest ball of the one below. */
    /**
     * Reduced motion: rows from the floor up, each on the tallest ball of the one below. The
     * block is centred and kept 8 px off the walls (a ball flush with the box's edge read as
     * cut off on a phone); every row starts on the block's left edge, so the top row, the
     * shortest, stays away from «Rimescola» on the right.
     */
    private settle(): void {
        const inset = 8 * this.k;
        const room = this.w - 2 * inset;
        const rows: Ball[][] = [[]];
        let x = 0;
        for (const b of this.balls) {
            if (x > 0 && x + 2 * b.r > room) {
                rows.push([]);
                x = 0;
            }
            rows[rows.length - 1].push(b);
            x += 2 * b.r + 4;
        }
        const wide = Math.max(...rows.map((row) => row.reduce((sum, b) => sum + 2 * b.r + 4, -4)));
        let floor = this.h;
        for (const row of rows) {
            let left = inset + (room - wide) / 2;
            let tall = 0;
            for (const b of row) {
                b.x = left + b.r;
                b.y = floor - b.r;
                b.ox = b.x;
                b.oy = b.y;
                tall = Math.max(tall, 2 * b.r);
                left += 2 * b.r + 4;
            }
            floor -= tall;
        }
        this.place(1);
    }

    /* Physics ----------------------------------------------------------------------- */

    private tick(): void {
        const B = this.balls;
        for (const b of B) {
            b.ox = b.x;
            b.oy = b.y;
            b.oa = b.a;
        }
        this.collide();
        const g = GRAVITY * this.k;
        const lin = 1 / (1 + SUB * AIR);
        const ang = 1 / (1 + SUB * SPIN_AIR);
        const held = 1 / (1 + SUB * HAND_SPIN_AIR);
        for (let s = 0; s < SUBSTEPS; s++) {
            for (const b of B) {
                if (!b.awake) continue;
                b.vy += g * SUB;
                b.vx *= lin;
                b.vy *= lin;
                b.w *= this.hand?.b === b ? held : ang;
            }
            this.warm();
            this.solve(true);
            for (const b of B) {
                if (!b.awake) continue;
                b.x += b.vx * SUB;
                b.y += b.vy * SUB;
                b.a += b.w * SUB;
                if (!b.inBox && b.y - b.r > 0) b.inBox = true;
            }
            this.solve(false);
        }
        this.restitute();
        this.rest();
        this.squash();
    }

    /** The contacts of this step: pairs and walls that touch or will within it. */
    private collide(): void {
        const B = this.balls;
        const N = B.length;
        const k = this.k;
        const hb = this.hand?.b;
        const margin = SPECULATIVE * k;
        const wake = WAKE_SPEED * WAKE_SPEED * k * k;
        this.contacts.length = 0;
        this.step += 1;
        for (let i = 0; i < N; i++) {
            const a = B[i];
            for (let j = i + 1; j < N; j++) {
                const b = B[j];
                if (!a.awake && !b.awake) continue;
                const dx = b.x - a.x;
                const dy = b.y - a.y;
                const d = Math.hypot(dx, dy);
                if (d < 1e-6) continue;
                const nx = dx / d;
                const ny = dy / d;
                const close = Math.max(0, (a.vx - b.vx) * nx + (a.vy - b.vy) * ny);
                if (d - a.r - b.r > margin + close * STEP) continue;
                // A sleeping ball wakes when something moving (or held) touches it.
                if (a.awake !== b.awake) {
                    const m = a.awake ? a : b;
                    if (m === hb || m.vx * m.vx + m.vy * m.vy + m.w * m.w * m.r * m.r > wake) this.rouse(a.awake ? b : a);
                }
                this.touch(i * (N + 4) + j, a, b, nx, ny, 0);
            }
        }
        for (let i = 0; i < N; i++) {
            const a = B[i];
            if (!a.awake) continue;
            const base = i * (N + 4) + N;
            if (this.h - a.y - a.r < margin + Math.max(0, a.vy) * STEP) this.touch(base, a, null, 0, 1, this.h);
            if (a.x - a.r < margin + Math.max(0, -a.vx) * STEP) this.touch(base + 1, a, null, -1, 0, 0);
            if (this.w - a.x - a.r < margin + Math.max(0, a.vx) * STEP) this.touch(base + 2, a, null, 1, 0, this.w);
            if (a.inBox && a.y - a.r < margin + Math.max(0, -a.vy) * STEP) this.touch(base + 3, a, null, 0, -1, 0);
        }
    }

    private touch(key: number, a: Ball, b: Ball | null, nx: number, ny: number, off: number): void {
        let c = this.pairs[key];
        if (!c) {
            c = { a, b, off, nx, ny, ia: 0, ib: 0, ja: 0, jb: 0, mn: 0, mt: 0, mr: 0, rr: 0, pn: 0, pt: 0, pr: 0, rel: 0, max: 0, soft: CONTACT, seen: -1 };
            this.pairs[key] = c;
        }
        // A contact that was not there in the last step starts from nothing.
        if (c.seen !== this.step - 1) {
            c.pn = 0;
            c.pt = 0;
            c.pr = 0;
        }
        c.seen = this.step;
        c.off = off;
        c.nx = nx;
        c.ny = ny;
        c.ia = a.awake ? a.im : 0;
        c.ja = a.awake ? a.ii : 0;
        c.ib = b && b.awake ? b.im : 0;
        c.jb = b && b.awake ? b.ii : 0;
        const br = b ? b.r : 0;
        c.mn = 1 / (c.ia + c.ib);
        c.mt = 1 / (c.ia + c.ib + c.ja * a.r * a.r + c.jb * br * br);
        c.mr = c.ja + c.jb > 0 ? 1 / (c.ja + c.jb) : 0;
        c.rr = b ? (a.r * b.r) / (a.r + b.r) : a.r;
        c.rel = ((b ? b.vx : 0) - a.vx) * nx + ((b ? b.vy : 0) - a.vy) * ny;
        c.max = 0;
        c.soft = b ? CONTACT : WALL;
        this.contacts.push(c);
    }

    /** Apply an impulse: n along the normal, t along the tangent, r of rolling. */
    private apply(c: Contact, n: number, t: number, r: number): void {
        const a = c.a;
        const b = c.b;
        const px = n * c.nx - t * c.ny;
        const py = n * c.ny + t * c.nx;
        a.vx -= c.ia * px;
        a.vy -= c.ia * py;
        a.w -= c.ja * (a.r * t + r);
        if (b) {
            b.vx += c.ib * px;
            b.vy += c.ib * py;
            b.w += c.jb * (r - b.r * t);
        }
    }

    /** Each sub-step starts from the impulses the contacts and the hand ended the last one with. */
    private warm(): void {
        for (const c of this.contacts) this.apply(c, c.pn, c.pt, c.pr);
        const hand = this.hand;
        if (hand) {
            const b = hand.b;
            const [rx, ry] = this.arm(hand);
            b.vx += b.im * hand.px;
            b.vy += b.im * hand.py;
            b.w += b.ii * (rx * hand.py - ry * hand.px);
        }
    }

    private arm(hand: Hand): [number, number] {
        const c = Math.cos(hand.b.a);
        const s = Math.sin(hand.b.a);
        return [hand.lx * c - hand.ly * s, hand.lx * s + hand.ly * c];
    }

    /** One pass over the contacts; with bias, overlap is pushed out (and the hand pulls). */
    private solve(bias: boolean): void {
        const push = PUSH_MAX * this.k;
        for (const c of this.contacts) {
            const a = c.a;
            const b = c.b;
            const nx = c.nx;
            const ny = c.ny;
            const s = (b ? b.x * nx + b.y * ny - b.r : c.off) - (a.x * nx + a.y * ny) - a.r;
            // Normal: no overlap, and a gap closes no faster than it can within the sub-step.
            let v = 0;
            let ms = 1;
            let is = 0;
            if (s > 0) v = s / SUB;
            else if (bias) {
                v = Math.max(c.soft.rate * s, -push);
                ms = c.soft.mass;
                is = c.soft.imp;
            }
            const vn = ((b ? b.vx : 0) - a.vx) * nx + ((b ? b.vy : 0) - a.vy) * ny;
            const pn = Math.max(c.pn - c.mn * ms * (vn + v) - is * c.pn, 0);
            const dn = pn - c.pn;
            c.pn = pn;
            if (dn > c.max) c.max = dn;
            // Friction against the contact points' sliding (slide and spin together), up to
            // μ·N. A disc's normal impulse has no torque, so it leaves this sliding as it was.
            const vt = ((b ? b.vx : 0) - a.vx) * -ny + ((b ? b.vy : 0) - a.vy) * nx - (b ? b.w * b.r : 0) - a.w * a.r;
            const lim = FRICTION * c.pn;
            const pt = Math.max(-lim, Math.min(lim, c.pt - c.mt * vt));
            this.apply(c, dn, pt - c.pt, 0);
            c.pt = pt;
            // Rolling resistance: a torque against rolling, up to its share of the load.
            if (c.mr > 0) {
                const wr = (b ? b.w : 0) - a.w;
                const rl = ROLLING * c.rr * c.pn;
                const pr = Math.max(-rl, Math.min(rl, c.pr - c.mr * wr));
                this.apply(c, 0, 0, pr - c.pr);
                c.pr = pr;
            }
        }
        if (bias && this.hand) this.pull(this.hand);
    }

    /** The hand: a soft spring from the grabbed point to the pointer, its force bounded. */
    private pull(hand: Hand): void {
        const b = hand.b;
        const [rx, ry] = this.arm(hand);
        const cx = b.x + rx - hand.tx;
        const cy = b.y + ry - hand.ty;
        const vx = b.vx - b.w * ry;
        const vy = b.vy + b.w * rx;
        const k11 = b.im + b.ii * ry * ry;
        const k12 = -b.ii * rx * ry;
        const k22 = b.im + b.ii * rx * rx;
        const det = k11 * k22 - k12 * k12 || 1;
        const ex = vx + HAND.rate * cx;
        const ey = vy + HAND.rate * cy;
        let ix = hand.px - HAND.mass * ((k22 * ex - k12 * ey) / det) - HAND.imp * hand.px;
        let iy = hand.py - HAND.mass * ((k11 * ey - k12 * ex) / det) - HAND.imp * hand.py;
        const max = (HAND_PULL * this.k * SUB) / b.im;
        const len = Math.hypot(ix, iy);
        if (len > max) {
            ix *= max / len;
            iy *= max / len;
        }
        const dx = ix - hand.px;
        const dy = iy - hand.py;
        hand.px = ix;
        hand.py = iy;
        b.vx += b.im * dx;
        b.vy += b.im * dy;
        b.w += b.ii * (rx * dy - ry * dx);
    }

    /** Bounce: contacts that closed fast enough leave at RESTITUTION × that speed. */
    private restitute(): void {
        const min = -BOUNCE_MIN * this.k;
        for (const c of this.contacts) {
            if (c.rel > min || c.max === 0) continue;
            const b = c.b;
            const vn = ((b ? b.vx : 0) - c.a.vx) * c.nx + ((b ? b.vy : 0) - c.a.vy) * c.ny;
            const pn = Math.max(c.pn - c.mn * (vn + RESTITUTION * c.rel), 0);
            const dn = pn - c.pn;
            c.pn = pn;
            this.apply(c, dn, 0, 0);
            this.impact(c);
        }
    }

    /** Sleep: a group of touching balls that has stayed slow for SLEEP_TIME stops. */
    private rest(): void {
        const B = this.balls;
        const slow = SLEEP_SPEED * SLEEP_SPEED * this.k * this.k;
        const hb = this.hand?.b;
        const root = this.root;
        const least = this.least;
        const find = (i: number): number => {
            while (root[i] !== i) i = root[i] = root[root[i]];
            return i;
        };
        for (const b of B) {
            root[b.i] = b.i;
            least[b.i] = Infinity;
            if (!b.awake) continue;
            const v2 = b.vx * b.vx + b.vy * b.vy + b.w * b.w * b.r * b.r;
            b.slow = b === hb || v2 > slow ? 0 : b.slow + STEP;
        }
        for (const c of this.contacts) {
            if (c.b && c.a.awake && c.b.awake && c.pn > 0) root[find(c.a.i)] = find(c.b.i);
        }
        for (const b of B) {
            if (b.awake) {
                const r = find(b.i);
                least[r] = Math.min(least[r], b.slow);
            }
        }
        for (const b of B) {
            if (b.awake && least[find(b.i)] >= SLEEP_TIME) {
                b.awake = false;
                b.vx = 0;
                b.vy = 0;
                b.w = 0;
            }
        }
    }

    /* Impacts ----------------------------------------------------------------------- */

    /** A hit squashes the balls against each other and throws sparks (and dust off a wall). */
    private impact(c: Contact): void {
        const speed = -c.rel;
        const k = this.k;
        const share = c.ia + c.ib;
        this.kick(c.a, c.nx, c.ny, (2 * speed * c.ia) / share);
        if (c.b) this.kick(c.b, -c.nx, -c.ny, (2 * speed * c.ib) / share);
        if (speed < FX_MIN * k) return;
        this.burst(c, speed);
    }

    private kick(b: Ball, ux: number, uy: number, dv: number): void {
        const k = this.k;
        if (dv < 220 * k) return;
        const peak = Math.min(SQUASH_MAX, dv / (29000 * k));
        if (b.q > peak) return;
        b.ux = ux;
        b.uy = uy;
        b.qv = Math.max(b.qv, peak * 108);
    }

    private squash(): void {
        for (const b of this.balls) {
            if (b.q === 0 && b.qv === 0) continue;
            b.qv += (-SQUASH_K * b.q - SQUASH_C * b.qv) * STEP;
            b.q = Math.max(-SQUASH_MAX, Math.min(SQUASH_MAX, b.q + b.qv * STEP));
            if (Math.abs(b.q) < 1e-4 && Math.abs(b.qv) < 2e-3) {
                b.q = 0;
                b.qv = 0;
            }
        }
    }

    /** A ball's sparks: its own colour, or its ink when the ball is too light to show. */
    private inkOf(b: Ball): string {
        if (!b.ink) {
            const cs = getComputedStyle(b.el);
            const [r, g, bl] = (cs.backgroundColor.match(/[\d.]+/g) ?? ["0", "0", "0"]).map(Number);
            b.ink = 0.2126 * r + 0.7152 * g + 0.0722 * bl > 200 ? cs.color : cs.backgroundColor;
        }
        return b.ink;
    }

    private burst(c: Contact, speed: number): void {
        if (!this.ctx) return;
        const k = this.k;
        const a = c.a;
        const b = c.b;
        // 1 for an average ball hitting a wall at FX_FULL px/s.
        const power = Math.min(1.6, (speed / (c.ia + c.ib)) / (this.mass * FX_FULL * k));
        const x = a.x + c.nx * a.r;
        const y = a.y + c.ny * a.r;
        const tx = -c.ny;
        const ty = c.nx;
        const mx = b ? (a.vx + b.vx) / 2 : 0;
        const my = b ? (a.vy + b.vy) / 2 : 0;
        if (!this.dust) this.dust = getComputedStyle(this.box).getPropertyValue("--ink").trim() || "#12150f";
        const sparks = Math.round(4 + 10 * Math.sqrt(power));
        for (let i = 0; i < sparks; i++) {
            const side = i % 2 ? 1 : -1;
            let dx: number;
            let dy: number;
            if (b) {
                // Between two balls: sideways out of the contact, both ways.
                const t = (Math.random() - 0.5) * 1.1;
                dx = side * (tx * Math.cos(t) - ty * Math.sin(t));
                dy = side * (tx * Math.sin(t) + ty * Math.cos(t));
            } else {
                // Off a wall: back into the box, fanned out along it.
                const t = side * (0.35 + Math.random() * 1.0);
                dx = -(c.nx * Math.cos(t) - c.ny * Math.sin(t));
                dy = -(c.nx * Math.sin(t) + c.ny * Math.cos(t));
            }
            const v = Math.min(1100 * k, speed * (0.18 + Math.random() * 0.4));
            const ink = b && Math.random() < 0.5 ? this.inkOf(b) : this.inkOf(a);
            this.spawn(x, y, dx * v + mx * 0.3, dy * v + my * 0.3, 0.25 + Math.random() * 0.35, (1.6 + Math.random() * 1.6) * Math.sqrt(k), 0, ink);
        }
        if (!b) {
            const puffs = Math.round(2 + 5 * Math.sqrt(power));
            for (let i = 0; i < puffs; i++) {
                const t = (Math.random() - 0.5) * 2.6;
                const v = (40 + Math.random() * 120) * k * (0.6 + 0.6 * power);
                const dx = -(c.nx * Math.cos(t) - c.ny * Math.sin(t));
                const dy = -(c.nx * Math.sin(t) + c.ny * Math.cos(t));
                this.spawn(x, y, dx * v, dy * v, 0.5 + Math.random() * 0.4, (2.5 + Math.random() * 2.5) * k, 1, this.dust);
            }
        }
    }

    private spawn(x: number, y: number, vx: number, vy: number, ttl: number, size: number, kind: number, ink: string): void {
        if (this.fxn >= FX_MAX) return;
        const o = this.fxn * FX_STRIDE;
        const f = this.fx;
        f[o] = x;
        f[o + 1] = y;
        f[o + 2] = vx;
        f[o + 3] = vy;
        f[o + 4] = ttl;
        f[o + 5] = ttl;
        f[o + 6] = size;
        f[o + 7] = kind;
        this.fxInk[this.fxn] = ink;
        this.fxn += 1;
    }

    /** Move and draw the particles: sparks fall and streak, dust drifts up and fades. */
    private particles(dt: number): void {
        const ctx = this.ctx;
        if (!ctx || (this.fxn === 0 && !this.fxDrawn)) return;
        ctx.setTransform(this.dpr, 0, 0, this.dpr, 0, 0);
        ctx.clearRect(0, 0, this.w, this.h);
        ctx.lineCap = "round";
        const f = this.fx;
        const k = this.k;
        let i = 0;
        while (i < this.fxn) {
            const o = i * FX_STRIDE;
            f[o + 4] -= dt;
            if (f[o + 4] <= 0) {
                // Dead: the last one takes its place.
                this.fxn -= 1;
                const l = this.fxn * FX_STRIDE;
                for (let j = 0; j < FX_STRIDE; j++) f[o + j] = f[l + j];
                this.fxInk[i] = this.fxInk[this.fxn];
                continue;
            }
            const spark = f[o + 7] === 0;
            const drag = 1 / (1 + dt * (spark ? 2.5 : 5));
            f[o + 2] *= drag;
            f[o + 3] = f[o + 3] * drag + (spark ? SPARK_FALL : -DUST_RISE) * k * dt;
            f[o] += f[o + 2] * dt;
            f[o + 1] += f[o + 3] * dt;
            const life = f[o + 4] / f[o + 5];
            if (spark) {
                ctx.globalAlpha = Math.sqrt(life);
                ctx.strokeStyle = this.fxInk[i];
                ctx.lineWidth = f[o + 6];
                ctx.beginPath();
                ctx.moveTo(f[o], f[o + 1]);
                ctx.lineTo(f[o] - f[o + 2] * 0.026, f[o + 1] - f[o + 3] * 0.026);
                ctx.stroke();
            } else {
                ctx.globalAlpha = 0.4 * life;
                ctx.fillStyle = this.fxInk[i];
                ctx.beginPath();
                ctx.arc(f[o], f[o + 1], f[o + 6] * (1.8 - 0.8 * life), 0, 6.2832);
                ctx.fill();
            }
            i += 1;
        }
        ctx.globalAlpha = 1;
        this.fxDrawn = this.fxn > 0;
    }
}
