/**
 * The hero's live clock (design: SiteHome › hero meta): Rome's time to the second and its
 * zone, «14:03:22 CET». The server prints the time the page was made, so it reads right
 * without the script; this keeps it ticking. One timer for every `.fd-clock` on the page,
 * however many times Elementor redraws the hero.
 */

let timer = 0;

function now(): string {
    try {
        const d = new Date();
        const hm = new Intl.DateTimeFormat("it-IT", { timeZone: "Europe/Rome", hour: "2-digit", minute: "2-digit", second: "2-digit", hourCycle: "h23" }).format(d);
        const tz = new Intl.DateTimeFormat("en-GB", { timeZone: "Europe/Rome", timeZoneName: "short" }).formatToParts(d).find((p) => p.type === "timeZoneName");
        return `${hm} ${tz ? tz.value : "CET"}`;
    } catch {
        return "CET";
    }
}

function tick(): void {
    const value = now();
    for (const el of document.querySelectorAll<HTMLElement>(".fd-clock")) {
        if (el.textContent !== value) el.textContent = value;
    }
}

export function initClock(root: ParentNode = document): void {
    if (!root.querySelector(".fd-clock")) return;
    tick();
    if (!timer) timer = window.setInterval(tick, 1000);
}
