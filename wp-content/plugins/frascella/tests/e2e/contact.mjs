/**
 * The contact form (Agenda, drawn by the theme), as a visitor uses it: sent empty, it
 * says what is missing; filled in, it shows «Messaggio ricevuto» and exactly one email
 * leaves — to the site, caught by Mailpit — and none to the visitor. With JavaScript off
 * too: the form is a form. Only @example.com addresses, unique per run (Agenda keeps one
 * request per address every few minutes).
 *
 *   npm run test:contact
 */
import { chromium } from 'playwright';
import { BASE, check, finish } from './_harness.mjs';

const MAILPIT = process.env.MAILPIT || 'http://localhost:8145';
const messages = async () => ( await ( await fetch( `${ MAILPIT }/api/v1/messages?limit=200` ) ).json() ).messages ?? [];

const browser = await chromium.launch();
try {
	for ( const javaScriptEnabled of [ true, false ] ) {
		const label = javaScriptEnabled ? 'with JavaScript' : 'without JavaScript';
		const page = await ( await browser.newContext( { javaScriptEnabled, viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' } ) ).newPage();
		await page.goto( `${ BASE }/contatti/`, { waitUntil: 'networkidle' } );

		// Agenda refuses a form sent faster than a person can fill it in.
		await page.waitForTimeout( 2500 );
		await page.getByRole( 'button', { name: /Invia il messaggio/ } ).click();
		await page.waitForLoadState( 'networkidle' );
		check( `${ label }: sent empty, it says what is missing`, ( await page.locator( '[aria-invalid="true"], .fd-field-error, [role="alert"]' ).count() ) > 0 );

		const email = `prova-${ Date.now() }-${ javaScriptEnabled ? 'js' : 'nojs' }@example.com`;
		const before = await messages();
		await page.getByLabel( 'Nome' ).fill( 'Prova automatica' );
		await page.getByLabel( 'Email' ).fill( email );
		await page.getByText( 'Sito web', { exact: true } ).first().click();
		await page.getByText( 'Non lo so ancora' ).first().click();
		await page.getByLabel( 'Il progetto' ).fill( 'Un messaggio di prova del test automatico: va ignorato.' );
		// The box itself: the label also holds the link to the notice, and a click on the
		// label's middle can land on the link.
		await page.locator( '.fd-check input[type="checkbox"]' ).first().check( { force: true } );
		await page.waitForTimeout( 2500 );
		await page.getByRole( 'button', { name: /Invia il messaggio/ } ).click();
		await page.waitForLoadState( 'networkidle' );
		check( `${ label }: «Messaggio ricevuto»`, await page.locator( '.fd-sent' ).isVisible() );

		await page.waitForTimeout( 1500 );
		const after = await messages();
		const fresh = after.filter( ( m ) => ! before.some( ( b ) => b.ID === m.ID ) );
		check( `${ label }: one email to the site`, fresh.length === 1, fresh.map( ( m ) => m.Subject ).join( ' | ' ) );
		check( `${ label }: none to the visitor`, ! fresh.some( ( m ) => ( m.To ?? [] ).some( ( t ) => t.Address === email ) ) );
	}
} finally {
	await browser.close();
}
finish();
