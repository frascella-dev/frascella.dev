/**
 * An article's table of contents follows the reading (design: Article): the H2 crossing
 * the upper part of the screen is the current one, and its link gets the Ultramarine
 * square (`aria-current="true"` on `.fd-toc a[data-toc]`).
 *
 * Without JavaScript the links still lead to their sections; only the marker is missing.
 */
export function initToc(root: ParentNode = document): void {
    const prose = root.querySelector<HTMLElement>(".fd-prose");
    const links = [...root.querySelectorAll<HTMLAnchorElement>(".fd-toc a[data-toc]")];
    if (!prose || links.length === 0) return;
    const set = (id: string) => {
        for (const a of links) a.setAttribute("aria-current", a.dataset.toc === id ? "true" : "false");
    };
    const headings = [...prose.querySelectorAll<HTMLElement>("h2[id]")];
    if (headings.length) set(headings[0].id);
    // A followed link lands its heading above the observed band: mark it at once.
    for (const a of links) a.addEventListener("click", () => set(a.dataset.toc ?? ""));
    if (!("IntersectionObserver" in window)) return;
    const io = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) if (entry.isIntersecting) set((entry.target as HTMLElement).id);
        },
        { rootMargin: "-20% 0px -70% 0px" },
    );
    for (const h of headings) io.observe(h);
}

/**
 * The reading-progress bar where the browser has no scroll-driven animations (the design's
 * CSS drives it with `animation-timeline: scroll(root)` where it can). Only when motion is
 * welcome, as in the stylesheet.
 */
export function initProgress(): void {
    const bar = document.querySelector<HTMLElement>(".fd-progress");
    if (!bar || CSS.supports("animation-timeline: scroll()")) return;
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
    let queued = false;
    const draw = () => {
        queued = false;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        bar.style.transform = `scaleX(${max > 0 ? Math.min(1, window.scrollY / max) : 0})`;
    };
    window.addEventListener(
        "scroll",
        () => {
            if (!queued) {
                queued = true;
                requestAnimationFrame(draw);
            }
        },
        { passive: true },
    );
    draw();
}
