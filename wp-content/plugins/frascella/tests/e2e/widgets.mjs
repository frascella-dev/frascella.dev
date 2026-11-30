/**
 * The plugin's widgets, as a visitor gets them: every page of the design prints its
 * sections with the design system's markup, from the site's words and data, and a field
 * typed in a widget wins over the site's words — then the page is put back.
 *
 *   npm run test:widgets
 */
import { BASE, check, finish, home, php, setWidget, snapshot, text } from './_harness.mjs';

const count = ( html, re ) => ( html.match( re ) || [] ).length;
// The log as it is now: only what this run adds to it counts.
const logFrom = Number( php( "$f = WP_CONTENT_DIR . '/debug.log'; echo is_file($f) ? count(file($f)) : 0;" ) );

const front = await text( '/' );
check( 'home: the hero with its H1, portrait and kinetic name', front.includes( 'fd-hero-title' ) && front.includes( 'fd-portrait' ) && front.includes( 'fd-kin-word' ) );
check( 'home: the statement, phrase by phrase', count( front, /class="fd-ph"/g ) >= 4 );
check( 'home: three stacked project cards', count( front, /<article class="fd-card/g ) === 3 );
check( 'home: four service rows', count( front, /class="fd-svc"/g ) === 4 );
check( 'home: three posts', count( front, /class="fd-post[ "]/g ) === 3 );
check( 'home: the stack playground with its balls', front.includes( 'fd-play' ) && count( front, /class="fd-ball"/g ) >= 13 );
check( 'home: the closing band', front.includes( 'fd-cta fd-on-ultra' ) );
check( 'home: one mask id per doodle', ( () => {
	const ids = [ ...front.matchAll( /<mask id="([^"]+)"/g ) ].map( ( m ) => m[ 1 ] );
	return ids.length > 0 && new Set( ids ).size === ids.length;
} )() );

const works = await text( '/lavori/' );
check( 'lavori: four works with filters', count( works, /class="fd-work[ "]/g ) === 4 && works.includes( 'fd-filters' ) );

const services = await text( '/servizi/' );
check( 'servizi: four service cards', count( services, /class="fd-svc-card[ "]/g ) === 4 );
check( 'servizi: four steps', count( services, /class="fd-step[ "]/g ) === 4 );
check( 'servizi: the questions from Chiaro', count( services, /<details/g ) >= 4 );

const landing = await text( '/servizi/siti-web-taranto/' );
check( 'landing: ten checks, a price card, five questions', count( landing, /<li><svg class="fd-doodle fd-doodle--check/g ) === 10 && landing.includes( 'fd-price' ) && count( landing, /<details/g ) === 5 );

// Every service has its landing page (tools/site/30-services.php): Home's rows, Servizi's
// cards and the footer's «Servizi» lead there, and each card says the service's price.
const landings = [
	// path, questions, a price it shows, the other service it links to
	[ '/servizi/siti-web-taranto/', 5, 'Da 1.200', '/servizi/wordpress-taranto/' ],
	[ '/servizi/wordpress-taranto/', 6, 'Da 1.500', '/servizi/siti-web-taranto/' ],
	[ '/servizi/web-app-puglia/', 5, '4.000–15.000', '/servizi/backend-cloud-puglia/' ],
	[ '/servizi/backend-cloud-puglia/', 5, '300–350', '/servizi/web-app-puglia/' ],
];
const svcLinks = ( html, re ) => [ ...html.matchAll( re ) ].map( ( m ) => new URL( m[ 1 ] ).pathname );
check( 'home: each service row leads to its page', JSON.stringify( svcLinks( front, /<a class="fd-svc" href="([^"]+)"/g ) ) === JSON.stringify( landings.map( ( l ) => l[ 0 ] ) ) );
check( 'servizi: each card leads to its page and says its price', JSON.stringify( svcLinks( services, /<a class="fd-svc-card[^"]*" href="([^"]+)"/g ) ) === JSON.stringify( landings.map( ( l ) => l[ 0 ] ) ) && count( services, /€<\/strong>/g ) === 4 );
const footerLinks = ( front.match( /<footer[\s\S]*<\/footer>/ ) || [ '' ] )[ 0 ];
check( 'footer: the «Servizi» menu leads to the four pages', landings.every( ( [ url ] ) => footerLinks.includes( `href="${ BASE }${ url }"` ) ) );
let pagesHtml = '';
for ( const [ url, questions, price, other ] of landings ) {
	const html = await text( url );
	pagesHtml += html;
	const amount = ( html.match( /<div class="fd-price[^"]*">[\s\S]*?<b>([^<]*)<\/b>/ ) || [] )[ 1 ] || '';
	check( `${ url }: ten checks, three cards, a price, four steps, ${ questions } questions`, count( html, /<li><svg class="fd-doodle fd-doodle--check/g ) === 10 && count( html, /class="fd-svc-card[ "]/g ) === 3 && amount.includes( price ) && count( html, /class="fd-step[ "]/g ) === 4 && count( html, /<details/g ) === questions, amount );
	check( `${ url }: links to ${ other }`, html.includes( `href="${ other }"` ) );
}
check( 'no price left as a placeholder, no VAT regime named', ! /\[prezzo\]|forfettari/i.test( services + pagesHtml ) );

const about = await text( '/chi-sono/' );
check( 'chi sono: portrait, facts, principles, tools', about.includes( 'fd-about' ) && count( about, /class="fd-fact"/g ) === 4 && about.includes( 'fd-toolset' ) );

const contact = await text( '/contatti/' );
check( 'contatti: the form, and no closing band', contact.includes( 'fd-form' ) && ! contact.includes( 'fd-cta fd-on-ultra' ) );
check( 'no email address or phone number on the pages', ! /[\w.+-]+@frascella\.dev|tel:/.test( front + works + services + landing + about + contact ) );
// The privacy notice names one address, the business's public one (the facts' email): the
// owner's own is never published.
const publicEmail = php( "echo (string) (frascella_facts()['email'] ?? '');" );
const named = [ ...( await text( '/privacy/' ) + await text( '/en/privacy/' ) ).matchAll( /[\w.+-]+@frascella\.dev/g ) ].map( ( m ) => m[ 0 ] );
check( 'the privacy notice names only the public address', named.length > 0 && named.every( ( a ) => a === publicEmail ), [ ...new Set( named ) ].join( ' ' ) );

// A field typed in a widget wins over the site's words; empty, the words come back.
const id = home();
const restore = snapshot( id );
try {
	setWidget( id, 'frascella-services', { h_title: 'Un titolo <mark>di prova</mark>' } );
	const edited = await text( '/' );
	check( 'a typed title replaces the site’s words, with its doodle', edited.includes( 'Un titolo <span class="fd-scrib">di prova<svg class="fd-doodle fd-doodle--circle' ) );
} finally {
	restore();
}
check( 'and the page is back', ( await text( '/' ) ).includes( 'Cosa <span class="fd-scrib">faccio' ) );

const logged = php( `$f = WP_CONTENT_DIR . '/debug.log'; echo is_file($f) ? implode('', array_slice(file($f), ${ logFrom })) : '';` );
check( 'no PHP warnings from the theme or the plugin', ! /themes\/frascella|plugins\/frascella/.test( logged ), logged.slice( 0, 400 ) );
finish();
