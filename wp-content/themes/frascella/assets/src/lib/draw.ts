/**
 * Highlight lines (design: Doodle, «drawn on scroll»): a circle or an underline drawn by
 * marker the first time it comes into view, and then left drawn — scrolling back up does
 * not undraw it. The stylesheet does the drawing; this only says when: every `.fd-draw`
 * waits as `data-drawn="false"` and turns `"true"`, once, when most of it is on screen.
 *
 * Without a script, under reduced motion and in Elementor's editor the lines are simply
 * there (the stylesheet's default).
 */
export function initDraw(root: ParentNode = document): void {
    const html = document.documentElement;
    if (!html.classList.contains("motion") || html.classList.contains("editing")) return;
    if (!("IntersectionObserver" in window)) return;

    const seen = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                if (!entry.isIntersecting) continue;
                (entry.target as Element).setAttribute("data-drawn", "true");
                seen.unobserve(entry.target);
            }
        },
        // Drawn when it is well inside the screen, not as it peeks in at the bottom edge.
        { rootMargin: "0px 0px -12% 0px", threshold: 0.6 },
    );

    root.querySelectorAll(".fd-draw:not([data-drawn])").forEach((el) => {
        el.setAttribute("data-drawn", "false");
        seen.observe(el);
    });
}
