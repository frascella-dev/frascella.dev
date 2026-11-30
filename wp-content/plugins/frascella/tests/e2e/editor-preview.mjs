/**
 * What the editor shows: in Elementor's preview the page is being written, not read —
 * `html.editing`, every section visible, the doodles there, the home page's scripts
 * running on what Elementor drew (the portrait's canvas, the kinetic name, the balls) and
 * no script error. A visitor with reduced motion gets every animation at its end.
 *
 *   npm run test:editor
 */
import { chromium } from 'playwright';
import { BASE, check, finish, home, login, openEditor } from './_harness.mjs';

const browser = await chromium.launch();
try {
	const page = await login( browser );
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( e.message ) );
	const frame = await openEditor( page, home() );
	check( 'the preview opens', !! frame );
	if ( frame ) {
		frame.on?.( 'pageerror', ( e ) => errors.push( e.message ) );
		check( 'the preview is marked as editing', await frame.evaluate( () => document.documentElement.classList.contains( 'editing' ) ) );
		check( 'every section is there', await frame.evaluate( () => [ '.fd-hero-title', '.fd-statement', '.fd-cards', '.fd-svc-list', '.fd-posts', '.fd-play' ].every( ( s ) => document.querySelector( s ) ) ) );
		check( 'the title is visible', await frame.locator( '.fd-hero-title' ).isVisible() );
		await frame.waitForTimeout( 2500 );
		check( 'the kinetic name is fitted', await frame.evaluate( () => ( document.querySelector( '.fd-kin-word' )?.style.fontSize ?? '' ) !== '' ) );
		check( 'the balls are placed', await frame.evaluate( () => [ ...document.querySelectorAll( '.fd-ball' ) ].some( ( b ) => b.style.transform !== '' ) ) );
	}
	check( 'no script errors in the editor', errors.length === 0, errors.join( ' | ' ) );

	const visitor = await ( await browser.newContext( { viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' } ) ).newPage();
	const visitorErrors = [];
	visitor.on( 'pageerror', ( e ) => visitorErrors.push( e.message ) );
	await visitor.goto( BASE + '/', { waitUntil: 'networkidle' } );
	check( 'reduced motion: the headline is in place', await visitor.evaluate( () => {
		const line = document.querySelector( '.fd-hero-title .fd-line > span' );
		return !! line && getComputedStyle( line ).transform === 'none' || /matrix\(1, 0, 0, 1, 0, 0\)/.test( getComputedStyle( line ).transform );
	} ) );
	check( 'reduced motion: no custom cursor', await visitor.evaluate( () => getComputedStyle( document.querySelector( '.fd-cursor' ) ).display === 'none' ) );
	check( 'no script errors for a visitor', visitorErrors.length === 0, visitorErrors.join( ' | ' ) );
} finally {
	await browser.close();
}
finish();
