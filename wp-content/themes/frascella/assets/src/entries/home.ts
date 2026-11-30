/**
 * The home page: everything every page has, plus the hero's clock, the kinetic name, the
 * portrait in WebGL and the stack playground (each starts only if its markup is there,
 * and again on what Elementor redraws in its preview).
 */
import "./site.ts";
import { onElementorRender } from "../lib/editor.ts";
import { initClock } from "../lib/clock.ts";
import { initKinetic } from "../lib/kinetic.ts";
import { initPortrait } from "../lib/portrait.ts";
import { initPlayground } from "../lib/playground.ts";

function initHome(root: ParentNode): void {
    initClock(root);
    initKinetic(root);
    initPortrait(root);
    initPlayground(root);
}

initHome(document);
onElementorRender((root) => initHome(root));
