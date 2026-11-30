/**
 * The header's behaviour on every page (design: SiteHeader's script): the glass after 24 px
 * of scroll, the menu sheet below 960 px, the magnetic primary buttons and the custom
 * cursor. One requestAnimationFrame loop, only while a fine pointer moves.
 *
 * The cursor is a 12 px Ultramarine dot that trails the pointer (lerp 0.24); over a large
 * clickable area it opens into a ring — never with a word: the owner wants no label under
 * the pointer; over buttons, links, chips, fields and menus it disappears, so it never
 * covers their words. The system
 * pointer stays. Off on touch and under reduced motion (the stylesheet hides it too).
 */

const PRESS = ".fd-btn, .fd-chip, .fd-play-btn, .fd-link, .fd-menu-btn, .fd-brand, .fd-nav a, .fd-lang a, .fd-menu a, .fd-foot-col a, .fd-social a, .fd-crumbs a, .fd-toc a, summary, label, button";

export function initHeader(): void {
    const header = document.querySelector<HTMLElement>(".fd-header");
    if (header) {
        const onScroll = () => header.setAttribute("data-scrolled", window.scrollY > 24 ? "true" : "false");
        onScroll();
        window.addEventListener("scroll", onScroll, { passive: true });
    }
    initMenu();
    initPointer();
}

/**
 * The sheet: opens with a circular reveal, closes on a choice, on Esc, past 960 px. While it
 * is open it is the page: what lies behind is inert (no focus, no reading), the page does not
 * scroll under it, and Tab goes round the sheet and the bar above it (mark, Menu pill).
 */
function initMenu(): void {
    const button = document.querySelector<HTMLButtonElement>(".fd-menu-btn");
    const sheet = document.getElementById("menu");
    const header = button?.closest<HTMLElement>(".fd-header");
    if (!button || !sheet || !header) return;
    const label = button.querySelector("span");
    const isOpen = () => button.getAttribute("aria-expanded") === "true";
    // Everything beside the bar and the sheet: main, footer, the skip link, Elementor's parts.
    const behind = () => [...(sheet.parentElement?.children ?? [])].filter((el): el is HTMLElement => el instanceof HTMLElement && el !== sheet && el !== header && !el.classList.contains("fd-cursor"));
    const focusables = () => [...header.querySelectorAll<HTMLElement>(".fd-brand, .fd-menu-btn"), ...sheet.querySelectorAll<HTMLElement>("a[href], button")].filter((el) => el.getClientRects().length > 0);
    const set = (open: boolean, focusBack = false) => {
        button.setAttribute("aria-expanded", open ? "true" : "false");
        sheet.setAttribute("data-open", open ? "true" : "false");
        if (label) label.textContent = (open ? button.dataset.closeLabel : button.dataset.openLabel) ?? "";
        document.documentElement.style.overflow = open ? "hidden" : "";
        for (const el of behind()) el.inert = open;
        if (open) {
            sheet.scrollTop = 0;
            // After the frame that shows it: a sheet still hidden cannot take focus.
            requestAnimationFrame(() => sheet.querySelector<HTMLElement>("a")?.focus({ preventScroll: true }));
        } else if (focusBack) button.focus({ preventScroll: true });
    };
    button.addEventListener("click", () => set(!isOpen()));
    sheet.addEventListener("click", (e) => {
        if ((e.target as Element).closest("a")) set(false);
    });
    document.addEventListener("keydown", (e) => {
        if (!isOpen()) return;
        if (e.key === "Escape") {
            set(false, true);
            return;
        }
        if (e.key !== "Tab") return;
        const list = focusables();
        const at = list.indexOf(document.activeElement as HTMLElement);
        const next = e.shiftKey ? (at <= 0 ? list.length - 1 : at - 1) : at === list.length - 1 ? 0 : at + 1;
        e.preventDefault();
        list[next]?.focus();
    });
    matchMedia("(min-width: 961px)").addEventListener("change", (e) => {
        if (e.matches) set(false);
    });
}

function initPointer(): void {
    const reduce = matchMedia("(prefers-reduced-motion: reduce)").matches;
    const fine = matchMedia("(hover: hover) and (pointer: fine)").matches;
    if (reduce || !fine) return;

    const cursor = document.querySelector<HTMLElement>(".fd-cursor");
    const m = { x: 0, y: 0, has: false };
    const at = { x: 0, y: 0 };
    let magnet: HTMLElement | null = null;
    let raf = 0;
    let idle = 0;

    const loop = () => {
        raf = 0;
        if (!cursor) return;
        at.x += (m.x - at.x) * 0.24;
        at.y += (m.y - at.y) * 0.24;
        cursor.style.transform = `translate3d(${at.x.toFixed(1)}px,${at.y.toFixed(1)}px,0)`;
        if (cursor.dataset.on !== "true") cursor.dataset.on = "true";
        // Keep drawing until the dot has caught up, then rest.
        if (Math.abs(m.x - at.x) + Math.abs(m.y - at.y) > 0.3 || idle++ < 4) raf = requestAnimationFrame(loop);
    };

    window.addEventListener(
        "pointermove",
        (e) => {
            if (e.pointerType !== "mouse") return;
            if (!m.has) {
                at.x = e.clientX;
                at.y = e.clientY;
            }
            m.x = e.clientX;
            m.y = e.clientY;
            m.has = true;
            idle = 0;
            if (!raf) raf = requestAnimationFrame(loop);

            // Primary buttons lean towards the pointer: 25% across, 40% down.
            const target = (e.target as Element | null)?.closest<HTMLElement>(".fd-magnet") ?? null;
            if (magnet && magnet !== target) magnet.style.transform = "";
            magnet = target;
            if (magnet) {
                const r = magnet.getBoundingClientRect();
                const x = e.clientX - r.left - r.width / 2;
                const y = e.clientY - r.top - r.height / 2;
                magnet.style.transform = `translate(${(x * 0.25).toFixed(1)}px,${(y * 0.4).toFixed(1)}px)`;
            }
        },
        { passive: true },
    );

    document.addEventListener(
        "pointerover",
        (e) => {
            if (!cursor) return;
            const t = e.target as Element | null;
            const a = t?.closest?.(".fd-ball, a, button, label, summary, input, textarea, select");
            let state = "idle";
            if (a) {
                // A ball only says it can be grabbed: the ring, no word.
                if (a.classList.contains("fd-ball")) state = "grab";
                else if (a.matches('input:not([type="checkbox"]), textarea, select')) state = "text";
                else if (a.matches(PRESS)) state = "press";
                else state = "link";
            }
            cursor.dataset.state = state;
        },
        { passive: true },
    );

    document.documentElement.addEventListener("pointerleave", () => cursor?.removeAttribute("data-on"));
}
