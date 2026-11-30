/**
 * An article: everything every page has, plus the table of contents that follows the
 * reading and the progress bar where CSS cannot drive it.
 */
import "./site.ts";
import { initProgress, initToc } from "../lib/toc.ts";

initToc();
initProgress();
