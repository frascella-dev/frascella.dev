/**
 * Every page: the design system's stylesheet and the header's behaviour (menu, cursor,
 * magnetic buttons), the highlight lines drawn as they come into view, and the chips that
 * filter a list. Kinds of page with more to do
 * import this and add theirs (home.ts, article.ts).
 */
import "../css/site.css";
import { initHeader } from "../lib/header.ts";
import { initFilters } from "../lib/filters.ts";
import { initDraw } from "../lib/draw.ts";
import { onElementorRender } from "../lib/editor.ts";
import { initLoops } from "../lib/loops.ts";

initHeader();
initFilters();
initDraw();
// A case study's cover loop (lib/loops.ts): a few lines, nothing to do on other pages.
initLoops();
onElementorRender((root) => initFilters(root));
