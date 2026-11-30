/**
 * Screenshots of the site's pages at desktop and phone width, to look at against the
 * design's artboards (canvas «Emanuele Frascella • Brand Identity», page «Sito web»).
 *
 *   node tests/e2e/shots.mjs [path …]       → tests/shots/<name>-<width>.png
 *
 * Reduced motion, so every animation is at its end and the page is what it settles to.
 */
import { chromium } from 'playwright';
import { mkdirSync } from 'node:fs';
import path from 'node:path';

const BASE = process.env.BASE || 'http://localhost:8120';
const OUT = path.resolve( import.meta.dirname, '../shots' );
mkdirSync( OUT, { recursive: true } );

const paths = process.argv.slice( 2 ).length ? process.argv.slice( 2 ) : [ '/', '/lavori/', '/servizi/', '/servizi/siti-web-taranto/', '/blog/', '/chi-sono/', '/contatti/' ];
const widths = ( process.env.WIDTHS || '1440,390' ).split( ',' ).map( Number );

const browser = await chromium.launch();
const errors = [];
for ( const width of widths ) {
	const page = await browser.newPage( { viewport: { width, height: 900 }, reducedMotion: process.env.MOTION ? 'no-preference' : 'reduce' } );
	page.on( 'pageerror', ( e ) => errors.push( `${ page.url() }: ${ e.message }` ) );
	page.on( 'console', ( m ) => m.type() === 'error' && errors.push( `${ page.url() }: ${ m.text() }` ) );
	for ( const p of paths ) {
		await page.goto( BASE + p, { waitUntil: 'networkidle' } );
		await page.evaluate( () => document.fonts.ready );
		const name = ( p.replace( /\//g, '-' ).replace( /^-|-$/g, '' ) || 'home' ) + `-${ width }`;
		await page.screenshot( { path: path.join( OUT, name + '.png' ), fullPage: true } );
		console.log( '✓', name );
	}
	await page.close();
}
await browser.close();
if ( errors.length ) {
	console.log( errors.join( '\n' ) );
	process.exitCode = 1;
}
