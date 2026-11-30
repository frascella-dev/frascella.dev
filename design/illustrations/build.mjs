/**
 * The site's illustrations, drawn by code in the doodles' marker technique (lib.mjs): the
 * «Parliamone» band (cta.mjs), the empty blog (blog.mjs) and the pages that show a state
 * (states.mjs: 404, 403 «Eh, volevi», a password, 410, 500, maintenance). Run from the repository root:
 *
 *   node design/illustrations/build.mjs
 *
 * It writes the SVGs the theme prints (wp-content/themes/frascella/assets/img/). The design
 * canvas uses the same files, uploaded to it.
 */
import { writeFileSync } from 'node:fs';
import path from 'node:path';
import { cta } from './cta.mjs';
import { blog } from './blog.mjs';
import { notFound, forbidden, reserved, gone, error, maintenance } from './states.mjs';

const img = path.resolve(import.meta.dirname, '../../wp-content/themes/frascella/assets/img');
const files = {
    'ill-parliamone.svg': cta(),
    'ill-blog-vuoto.svg': blog(),
    'ill-404.svg': notFound(),
    'ill-403.svg': forbidden(),
    'ill-riservato.svg': reserved(),
    'ill-410.svg': gone(),
    'ill-500.svg': error(),
    'ill-manutenzione.svg': maintenance(),
};
for (const [name, svg] of Object.entries(files)) {
    writeFileSync(path.join(img, name), svg);
    console.log(`${name}: ${svg.length} bytes`);
}
