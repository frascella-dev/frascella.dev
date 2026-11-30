/**
 * The pointer and the frame the Home's moving parts share (design: SiteHome's script): the
 * kinetic name, the portrait and the playground each run a step per animation frame and
 * read where the pointer is, so there is one `pointermove` listener and one
 * requestAnimationFrame loop for all of them, in the artboard's order — and none at all on
 * a page without them.
 *
 * A step returns `false` to leave the loop: each does so once its element has left the
 * page, which is what happens to the old markup when Elementor redraws a widget.
 */

export interface Pointer {
    x: number;
    y: number;
    /** Whether the pointer has moved over the window yet. */
    has: boolean;
    /** When it last moved (performance.now()). */
    t: number;
    vx: number;
    vy: number;
}

export const pointer: Pointer = { x: 0, y: 0, has: false, t: 0, vx: 0, vy: 0 };

/** One step: the frame's time and the seconds since the last one (at most 1/30). */
type Step = (t: number, dt: number) => boolean | void;

const steps = new Set<Step>();
let raf = 0;
let last = 0;
let listening = false;

function listen(): void {
    if (listening) return;
    listening = true;
    window.addEventListener(
        "pointermove",
        (e) => {
            const now = performance.now();
            if (pointer.has) {
                const dt = Math.max(8, now - pointer.t) / 1000;
                pointer.vx = (e.clientX - pointer.x) / dt;
                pointer.vy = (e.clientY - pointer.y) / dt;
            }
            pointer.x = e.clientX;
            pointer.y = e.clientY;
            pointer.has = true;
            pointer.t = now;
        },
        { passive: true },
    );
}

function loop(t: number): void {
    raf = steps.size > 0 ? requestAnimationFrame(loop) : 0;
    const dt = Math.min(1 / 30, Math.max(0.001, (t - (last || t)) / 1000));
    last = t;
    pointer.vx *= 0.9;
    pointer.vy *= 0.9;
    for (const step of [...steps]) {
        if (step(t, dt) === false) steps.delete(step);
    }
}

/** Run a step on every frame, until it returns `false`. */
export function everyFrame(step: Step): void {
    listen();
    steps.add(step);
    if (!raf) {
        last = 0;
        raf = requestAnimationFrame(loop);
    }
}

/** Whether the reader asked for less motion (the artboard reads it once, at start). */
export function reducedMotion(): boolean {
    return matchMedia("(prefers-reduced-motion: reduce)").matches;
}
