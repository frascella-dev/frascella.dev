/**
 * frascella.dev's icons and sharing cards, from their sources in design/:
 * - the theme's icons (wp-content/themes/frascella/assets/img/icons/): favicon.ico (16, 32,
 *   48), favicon.svg, the Apple touch icon, the web app manifest's 192, 512 (rounded, "any")
 *   and 512 maskable (full bleed);
 * - the README's icon (.github/assets/icon-512.png), and from design/repo.html its banner,
 *   light and dark (banner-light.png, banner-dark.png, 1280 × 400 at 2×), and GitHub's social
 *   preview (social-preview.png, 1280 × 640: uploaded by hand, Settings → Social preview);
 * - the sharing cards (Open Graph, 1200 × 630) from design/og.html, one per language and per
 *   page: the theme's assets/img/og/<key>.png, what each one says in og/cards.json (its
 *   og:image:alt), and assets/img/og.png (the Italian site card, also the business's picture
 *   in the structured data).
 *
 * Run after changing a source (Playwright comes from the plugin's test dependencies):
 *
 *   node bin/export-assets.mjs            everything (the cards need the local site running)
 *   node bin/export-assets.mjs --cards    the cards only: after adding a page, a project or
 *                                         an article; they ship with the theme
 *
 * The list of cards is the site's (`wp frascella og-cards`, inc/head.php) and each card's H1
 * is read from its page, so a card says what its page says. OG_WP names another WP-CLI to
 * read the list from — production, to draw the articles published there (read-only: WP-CLI
 * lists, the pages are only fetched):
 *
 *   OG_WP="ssh user@host wp --path=/path/to/site" node bin/export-assets.mjs --cards
 *
 * A server has no Node or browser, so cards are never drawn there: until the next theme
 * release, a page without a card of its own shares its language's site card — or, for an
 * article, its featured image when that is already card-shaped (1200 × 630).
 */
import { execSync } from 'node:child_process';
import { createRequire } from 'node:module';
import { copyFileSync, mkdirSync, readdirSync, readFileSync, rmSync, writeFileSync } from 'node:fs';
import { fileURLToPath, pathToFileURL } from 'node:url';
import path from 'node:path';

const root = path.resolve( path.dirname( fileURLToPath( import.meta.url ) ), '..' );
const require = createRequire( path.join( root, 'wp-content/plugins/frascella/package.json' ) );
const { chromium } = require( 'playwright' );

const icons = 'wp-content/themes/frascella/assets/img/icons';
const jobs = [
	[ 'icon.svg', '.github/assets/icon-512.png', 512, 512 ],
	[ 'icon.svg', `${ icons }/icon-192.png`, 192, 192 ],
	[ 'icon.svg', `${ icons }/icon-512.png`, 512, 512 ],
	[ 'icon-square.svg', `${ icons }/icon-maskable-512.png`, 512, 512 ],
	// iOS rounds the corners itself, and fills transparency with black.
	[ 'icon-square.svg', `${ icons }/apple-touch-icon.png`, 180, 180 ],
];
const ico = [ 16, 32, 48 ];

/** An .ico holding PNGs, one per size: what every browser since Vista reads. */
function icoFrom( pngs ) {
	const header = Buffer.alloc( 6 );
	header.writeUInt16LE( 1, 2 );
	header.writeUInt16LE( pngs.length, 4 );
	let offset = 6 + 16 * pngs.length;
	const entries = pngs.map( ( { size, data } ) => {
		const e = Buffer.alloc( 16 );
		e.writeUInt8( size >= 256 ? 0 : size, 0 );
		e.writeUInt8( size >= 256 ? 0 : size, 1 );
		e.writeUInt16LE( 1, 4 );
		e.writeUInt16LE( 32, 6 );
		e.writeUInt32LE( data.length, 8 );
		e.writeUInt32LE( offset, 12 );
		offset += data.length;
		return e;
	} );
	return Buffer.concat( [ header, ...entries, ...pngs.map( ( p ) => p.data ) ] );
}

const browser = await chromium.launch();
const page = await browser.newPage();
const svgPage = async ( file, w, h ) => {
	const svg = readFileSync( path.join( root, 'design', file ), 'utf8' );
	await page.setViewportSize( { width: w, height: h } );
	await page.setContent( `<style>html,body{margin:0;background:transparent}svg{display:block;width:${ w }px;height:${ h }px}</style>${ svg }` );
	return page.screenshot( { omitBackground: true } );
};

if ( ! process.argv.includes( '--cards' ) ) {
	mkdirSync( path.join( root, icons ), { recursive: true } );
	mkdirSync( path.join( root, '.github/assets' ), { recursive: true } );
	for ( const [ file, out, w, h ] of jobs ) {
		writeFileSync( path.join( root, out ), await svgPage( file, w, h ) );
		console.log( '✓', out );
	}
	const pngs = [];
	for ( const size of ico ) {
		pngs.push( { size, data: await svgPage( 'icon.svg', size, size ) } );
	}
	writeFileSync( path.join( root, icons, 'favicon.ico' ), icoFrom( pngs ) );
	copyFileSync( path.join( root, 'design/icon.svg' ), path.join( root, icons, 'favicon.svg' ) );
	console.log( '✓', `${ icons }/favicon.ico, favicon.svg` );

	// The README's banner at 2×, for the screens that read it; the social preview at its size.
	for ( const [ id, out, scale ] of [ [ 'banner-light', 'banner-light.png', 2 ], [ 'banner-dark', 'banner-dark.png', 2 ], [ 'social', 'social-preview.png', 1 ] ] ) {
		const sheet = await browser.newPage( { viewport: { width: 1280, height: 640 }, deviceScaleFactor: scale } );
		await sheet.goto( pathToFileURL( path.join( root, 'design/repo.html' ) ).href, { waitUntil: 'networkidle' } );
		await sheet.evaluate( () => document.fonts.ready );
		await sheet.locator( `#${ id }` ).screenshot( { path: path.join( root, '.github/assets', out ) } );
		await sheet.close();
		console.log( '✓', `.github/assets/${ out }` );
	}
}

// The sharing cards: the list from WP-CLI.
const img = 'wp-content/themes/frascella/assets/img';
const og = `${ img }/og`;
let cards;
try {
	const wp = process.env.OG_WP || 'docker compose run --rm -T cli';
	const out = execSync( `${ wp } frascella og-cards`, { cwd: root, encoding: 'utf8', stdio: [ 'ignore', 'pipe', 'ignore' ], env: { ...process.env, MSYS_NO_PATHCONV: '1' } } );
	cards = JSON.parse( out.slice( out.indexOf( '[' ) ) );
} catch ( e ) {
	console.error( '✗ cards: no list from WP-CLI (is the local site running?); the cards stay as they are.' );
	await browser.close();
	process.exit( 1 );
}

/**
 * A page's H1 as [words, doodle] pieces (doodle: 'circle', 'under' or false): the card
 * draws the same mark on the same word. Null when the address answers with another page (a
 * project with no case study redirects to the list): the card then says the WP-CLI title.
 */
const reader = await browser.newPage();
async function headline( url ) {
	const res = await reader.goto( url, { waitUntil: 'domcontentloaded' } ).catch( () => null );
	const same = ( a ) => a.replace( /\/$/, '' );
	if ( ! res || ! res.ok() || same( reader.url() ) !== same( url ) ) {
		return null;
	}
	return reader.evaluate( () => {
		const h1 = document.querySelector( 'h1' );
		const pieces = [];
		const walk = ( node, doodled ) => {
			for ( const child of node.childNodes ) {
				if ( child.nodeType === Node.TEXT_NODE ) {
					const last = pieces[ pieces.length - 1 ];
					if ( last && last[ 1 ] === doodled ) {
						last[ 0 ] += child.textContent;
					} else {
						pieces.push( [ child.textContent, doodled ] );
					}
				} else if ( child.nodeType === Node.ELEMENT_NODE && child.localName !== 'svg' && child.getAttribute( 'aria-hidden' ) !== 'true' ) {
					walk( child, doodled || ( child.matches( '.fd-scrib, mark, u' ) && ( child.querySelector( '.fd-doodle--under' ) || child.localName === 'u' ? 'under' : 'circle' ) ) );
				}
			}
		};
		if ( h1 ) {
			walk( h1, false );
		}
		const clean = pieces.map( ( [ w, d ] ) => [ w.replace( /\s+/g, ' ' ).replace( '■', '' ), d ] ).filter( ( [ w ] ) => w !== '' );
		if ( ! clean.length ) {
			return null;
		}
		clean[ 0 ][ 0 ] = clean[ 0 ][ 0 ].trimStart();
		clean[ clean.length - 1 ][ 0 ] = clean[ clean.length - 1 ][ 0 ].trimEnd();
		return clean;
	} );
}

// OG_ONLY=site-it,blog draws only those (while designing): the others and the list stay.
const only = process.env.OG_ONLY ? process.env.OG_ONLY.split( ',' ) : null;
const list = path.join( root, og, 'cards.json' );
mkdirSync( path.join( root, og ), { recursive: true } );
await page.setViewportSize( { width: 1200, height: 630 } );
const alts = only ? JSON.parse( readFileSync( list, 'utf8' ) ) : {};
for ( const card of cards.filter( ( c ) => ! only || only.includes( c.key ) ) ) {
	const title = ( card.kind !== 'project' && await headline( card.url ) ) || [ [ card.title, false ] ];
	await page.goto( pathToFileURL( path.join( root, 'design/og.html' ) ).href, { waitUntil: 'networkidle' } );
	await page.evaluate( () => document.fonts.ready );
	const size = await page.evaluate( ( c ) => window.drawCard( c ), { ...card, title } );
	await page.waitForLoadState( 'networkidle' );
	await page.waitForFunction( () => [ ...document.images ].every( ( i ) => i.complete ) );
	await page.locator( '.og' ).screenshot( { path: path.join( root, og, `${ card.key }.png` ) } );
	alts[ card.key ] = `${ title.map( ( [ w ] ) => w ).join( '' ) } — ${ card.section || card.byline }`;
	console.log( '✓', `og/${ card.key }.png`, `${ size }px` );
}
// The card of a page that is gone goes with it.
for ( const file of only ? [] : readdirSync( path.join( root, og ) ) ) {
	if ( file.endsWith( '.png' ) && ! ( file.slice( 0, -4 ) in alts ) ) {
		rmSync( path.join( root, og, file ) );
		console.log( '−', `og/${ file }` );
	}
}
writeFileSync( list, JSON.stringify( alts, null, '\t' ) + '\n' );
if ( 'site-it' in alts ) {
	copyFileSync( path.join( root, og, 'site-it.png' ), path.join( root, img, 'og.png' ) );
	console.log( '✓ og.png' );
}

await browser.close();
