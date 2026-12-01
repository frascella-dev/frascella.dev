/**
 * The kinetic name under the hero (design: KineticName): the surname fitted to 96.5% of the
 * column once the fonts are in, and a lens that follows the pointer through it — each
 * letter near it drops from weight 900 to 140 and widens from 75 to 100, then recovers.
 * With no pointer for 2.5 s the lens drifts along the word by itself. Under reduced motion
 * the word is only fitted.
 */
import { everyFrame, pointer, reducedMotion } from "./pointer.ts";

interface Letter {
    el: HTMLElement;
    f: number;
    last: number;
}

export function initKinetic(root: ParentNode = document): void {
    for (const kin of root.querySelectorAll<HTMLElement>(".fd-kin")) {
        if (kin.dataset.ready === "true") continue;
        const word = kin.querySelector<HTMLElement>(".fd-kin-word");
        if (!word) continue;
        kin.dataset.ready = "true";
        const letters: Letter[] = [...word.querySelectorAll<HTMLElement>(":scope > span")].map((el) => ({ el, f: 0, last: -1 }));

        // The size that fills 96.5% of the column. The letters are measured on a hidden copy
        // of the word at 100px, outside the column: the word's own letters, inside a size
        // container, can report the widths of an earlier size after the size changes (seen
        // under reduced motion, where nothing else touches them), and a fit read from them
        // overflows the column by 20% and more.
        const fit = () => {
            const cs = getComputedStyle(kin);
            const avail = kin.clientWidth - parseFloat(cs.paddingLeft || "0") - parseFloat(cs.paddingRight || "0");
            const copy = word.cloneNode(true) as HTMLElement;
            copy.removeAttribute("id");
            copy.setAttribute("aria-hidden", "true");
            copy.style.cssText = "position:absolute;left:-10000px;top:0;visibility:hidden;font-size:100px;width:auto";
            for (const el of copy.querySelectorAll<HTMLElement>(":scope > span")) el.removeAttribute("style");
            document.body.append(copy);
            let sum = 0;
            for (const el of copy.querySelectorAll<HTMLElement>(":scope > span")) sum += el.getBoundingClientRect().width;
            copy.remove();
            if (sum > 0 && avail > 0) word.style.fontSize = ((100 * avail * 0.965) / sum).toFixed(2) + "px";
        };
        let frame = 0;
        const refit = () => {
            if (!kin.isConnected) {
                window.removeEventListener("resize", refit);
                document.fonts?.removeEventListener("loadingdone", refit);
                return;
            }
            if (!frame) {
                frame = requestAnimationFrame(() => {
                    frame = 0;
                    fit();
                });
            }
        };
        fit();
        // `ready` can settle before the preloaded face is applied to the word: fit again
        // whenever a font finishes loading, too.
        document.fonts?.ready.then(refit);
        document.fonts?.addEventListener("loadingdone", refit);
        window.addEventListener("resize", refit);

        if (reducedMotion() || letters.length === 0) continue;
        let lens: { x: number; y: number } | null = null;
        everyFrame((t) => {
            if (!kin.isConnected) return false;
            const rb = kin.getBoundingClientRect();
            if (rb.bottom < 0 || rb.top > window.innerHeight) return;
            const live = pointer.has && performance.now() - pointer.t < 2500;
            let px = rb.left + rb.width * (0.5 + 0.47 * Math.sin(t / 2100));
            let py = rb.top + rb.height * 0.55;
            if (live) {
                px = pointer.x;
                py = pointer.y;
            }
            lens ??= { x: px, y: py };
            lens.x += (px - lens.x) * 0.12;
            lens.y += (py - lens.y) * 0.12;
            const R = Math.max(150, rb.width * 0.15);
            for (const l of letters) {
                const r = l.el.getBoundingClientRect();
                const dx = r.left + r.width / 2 - lens.x;
                const dy = r.top + r.height / 2 - lens.y;
                let f = Math.max(0, 1 - Math.sqrt(dx * dx + dy * dy) / R);
                f = f * f * (3 - 2 * f);
                l.f += (f - l.f) * 0.2;
                if (Math.abs(l.f - l.last) > 0.003) {
                    l.el.style.fontVariationSettings = `"wght" ${Math.round(900 - 760 * l.f)}, "wdth" ${(75 + 25 * l.f).toFixed(1)}`;
                    l.last = l.f;
                }
            }
        });
    }
}
