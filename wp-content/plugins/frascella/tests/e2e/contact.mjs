/**
 * The contact form (Agenda, drawn by the theme), as a visitor uses it: sent empty, it
 * says what is missing; filled in, it shows «Messaggio ricevuto» and exactly one email
 * leaves — to the inbox typed in Agenda's settings, caught by Mailpit — and none to the
 * visitor. With JavaScript off the form still works and shows the same confirmation, but
 * nobody proved to be a person (Agenda's human check): the request waits in Spam and no
 * email leaves — which is what the bots that post the form do. An email to someone who wrote never
 * answers to that inbox, only to the public address (inc/agenda.php). Only @example.com
 * addresses, unique per run (Agenda keeps one request per address every few minutes).
 *
 *   npm run test:contact
 */
import { chromium } from 'playwright';
import { BASE, check, finish, php, phpValue } from './_harness.mjs';

const MAILPIT = process.env.MAILPIT || 'http://localhost:8145';
const messages = async () => ( await ( await fetch( `${ MAILPIT }/api/v1/messages?limit=200` ) ).json() ).messages ?? [];

// Agenda takes 5 requests an hour from one address: a few runs in a row would reach it.
php( "global $wpdb; $wpdb->query(\"DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient%agenda_rl_%'\");" );

// The inbox, as the owner types it in Agenda → Settings; put back afterwards.
const INBOX = 'inbox-test@example.com';
const saved = php( "echo wp_json_encode(get_option(AGENDA_OPTION, []));" );
php( `$o = (array) get_option(AGENDA_OPTION, []); $o['notify_email'] = ${ phpValue( INBOX ) }; update_option(AGENDA_OPTION, $o);` );

const browser = await chromium.launch();
try {
	for ( const javaScriptEnabled of [ true, false ] ) {
		const label = javaScriptEnabled ? 'with JavaScript' : 'without JavaScript';
		const page = await ( await browser.newContext( { javaScriptEnabled, viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' } ) ).newPage();
		await page.goto( `${ BASE }/contatti/`, { waitUntil: 'networkidle' } );

		// Agenda refuses a form sent faster than a person can fill it in (spam.min_seconds: 5).
		await page.waitForTimeout( 5500 );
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
		await page.waitForTimeout( 5500 );
		await page.getByRole( 'button', { name: /Invia il messaggio/ } ).click();
		await page.waitForLoadState( 'networkidle' );
		check( `${ label }: «Messaggio ricevuto»`, await page.locator( '.fd-sent' ).isVisible() );

		await page.waitForTimeout( 1500 );
		const after = await messages();
		const fresh = after.filter( ( m ) => ! before.some( ( b ) => b.ID === m.ID ) );
		const status = php( `global $wpdb; echo (string) $wpdb->get_var($wpdb->prepare('SELECT status FROM ' . agenda_table('requests') . ' WHERE email = %s', ${ phpValue( email ) }));` );
		if ( javaScriptEnabled ) {
			check( `${ label }: a new request`, status === 'new', status );
			check( `${ label }: one email to the site`, fresh.length === 1, fresh.map( ( m ) => m.Subject ).join( ' | ' ) );
			check( `${ label }: to the inbox in Agenda's settings`, fresh.length === 1 && ( fresh[ 0 ].To ?? [] ).some( ( t ) => t.Address === INBOX ), fresh.map( ( m ) => ( m.To ?? [] ).map( ( t ) => t.Address ).join( ',' ) ).join( ' | ' ) );
		} else {
			check( `${ label }: kept in Spam`, status === 'spam', status );
			check( `${ label }: no email`, fresh.length === 0, fresh.map( ( m ) => m.Subject ).join( ' | ' ) );
		}
		check( `${ label }: none to the visitor`, ! fresh.some( ( m ) => ( m.To ?? [] ).some( ( t ) => t.Address === email ) ) );
	}
	// What the people who write see: an email to them answering to the inbox answers to the
	// public address instead; the owner's own notification still answers to the visitor.
	const headers = ( replyTo ) => php( `$a = apply_filters('wp_mail', ['to' => 'someone@example.com', 'subject' => 's', 'message' => 'm', 'headers' => ['Reply-To: ' . ${ phpValue( replyTo ) }], 'attachments' => []]); echo implode('|', (array) $a['headers']);` );
	const publicEmail = php( "echo (string) (frascella_facts()['email'] ?? '');" );
	check( 'to someone who wrote: Reply-To the public address, never the inbox', headers( INBOX ) === `Reply-To: ${ publicEmail }`, headers( INBOX ) );
	check( 'to the owner: Reply-To the visitor, untouched', headers( 'visitor@example.com' ) === 'Reply-To: visitor@example.com' );
} finally {
	await browser.close();
	php( `update_option(AGENDA_OPTION, json_decode(${ phpValue( saved ) }, true));` );
}
finish();
