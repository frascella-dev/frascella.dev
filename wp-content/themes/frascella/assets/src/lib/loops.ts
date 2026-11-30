/**
 * The silent loops on a case study's cover (frascella_work_cover()): a short video of the
 * live site that plays only while it is on screen and pauses when it leaves.
 *
 * Never under reduced motion or Save-Data, nor where the stylesheet hides it (a phone):
 * there the picture under it is the whole cover, and nothing of the video is downloaded
 * (`preload="none"` until the first play).
 */
type SaveData = Navigator & { connection?: { saveData?: boolean } };

export function initLoops(root: ParentNode = document): void {
    const videos = [...root.querySelectorAll<HTMLVideoElement>("video[data-fd-loop]")];
    if (!videos.length || !("IntersectionObserver" in window)) return;
    if ((navigator as SaveData).connection?.saveData) return;
    const still = matchMedia("(prefers-reduced-motion: reduce)");

    const io = new IntersectionObserver(
        (entries) => {
            for (const entry of entries) {
                const video = entry.target as HTMLVideoElement;
                const shown = getComputedStyle(video).display !== "none";
                if (entry.isIntersecting && shown && !still.matches) {
                    video.preload = "auto";
                    // A refused play (a browser's own data saver) leaves the picture.
                    video.play().catch(() => undefined);
                } else {
                    video.pause();
                }
            }
        },
        { threshold: 0.2 },
    );
    for (const video of videos) {
        video.addEventListener("playing", () => video.setAttribute("data-playing", ""), { once: true });
        io.observe(video);
    }
    still.addEventListener("change", () => still.matches && videos.forEach((video) => video.pause()));
}
