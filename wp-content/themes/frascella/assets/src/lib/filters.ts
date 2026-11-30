/**
 * Chips that filter a list on the page itself (design: Lavori): `button.fd-chip` with
 * `data-filter` and `aria-pressed` inside `.fd-filters[data-for="<list id>"]`; each item of
 * the list names its kinds in `data-kinds` (space-separated). A hidden item gets
 * `data-hide="true"`, which the stylesheet takes out of the grid.
 *
 * The chips are only a convenience: without JavaScript they do nothing and every item shows.
 */
export function initFilters(root: ParentNode = document): void {
    for (const group of root.querySelectorAll<HTMLElement>(".fd-filters[data-for]")) {
        if (group.dataset.ready === "true") continue;
        group.dataset.ready = "true";
        const list = document.getElementById(group.dataset.for ?? "");
        if (!list) continue;
        const chips = [...group.querySelectorAll<HTMLButtonElement>("button.fd-chip[data-filter]")];
        const pick = (kind: string) => {
            for (const chip of chips) chip.setAttribute("aria-pressed", chip.dataset.filter === kind ? "true" : "false");
            for (const item of list.querySelectorAll<HTMLElement>("[data-kinds]")) {
                const show = kind === "all" || (item.dataset.kinds ?? "").split(" ").includes(kind);
                item.setAttribute("data-hide", show ? "false" : "true");
            }
        };
        for (const chip of chips) chip.addEventListener("click", () => pick(chip.dataset.filter ?? "all"));
    }
}
