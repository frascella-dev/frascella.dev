/**
 * The pages that show a state (design: States, theme inc/states.php): each keeps its
 * status, says noindex, has one H1, its drawn scene, the four ways out and no closing band.
 * WordPress's stops are forced through `?frascella_state=…`, which only a local site
 * answers. Then the standalone pages (maintenance, database): over HTTP with their 503 and
 * Retry-After, and through the drop-ins themselves, run by PHP with no WordPress at all.
 *
 *   npm run test:states
 */
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import path from 'node:path';
import { BASE, ROOT, check, finish } from './_harness.mjs';

const get = async ( url ) => {
	const r = await fetch( BASE + url, { redirect: 'manual' } );
	return { status: r.status, headers: r.headers, html: await r.text() };
};
const count = ( html, re ) => ( html.match( re ) || [] ).length;

// [address, status, scene (its mask-id prefix), words of the H1]
const states = [
	[ '/not-a-page/', 404, 'fd-ill-404-', 'Questa pagina' ],
	[ '/en/not-a-page/', 404, 'fd-ill-404-', 'This page' ],
	[ '/?frascella_state=403', 403, 'fd-ill-403-', 'Eh, volevi' ],
	[ '/en/?frascella_state=403', 403, 'fd-ill-403-', 'Nice try' ],
	[ '/?frascella_state=401', 401, 'fd-ill-403-', 'Eh, volevi' ],
	[ '/?frascella_state=410', 410, 'fd-ill-410-', 'Questo link' ],
	[ '/?frascella_state=500', 500, 'fd-ill-500-', 'Qualcosa si è' ],
	[ '/?frascella_state=locked', 200, 'fd-ill-key-', 'Questa pagina ha una' ],
];
for ( const [ url, status, scene, words ] of states ) {
	const { status: got, html } = await get( url );
	check( `${ url }: status ${ status }`, got === status, String( got ) );
	check( `${ url }: noindex`, /<meta name='robots' content='[^']*noindex/.test( html ) );
	check( `${ url }: one h1, the state's`, count( html, /<h1[\s>]/g ) === 1 && new RegExp( `<h1[^>]*>(?:<[^>]+>)*${ words }` ).test( html ) );
	check( `${ url }: its scene`, html.includes( `id="${ scene }1"` ) );
	check( `${ url }: four ways out, no search`, count( html, /class="fd-state-way"/g ) === 4 && ! /type="search"|name="s"/.test( html ) );
	check( `${ url }: no closing band`, ! html.includes( 'fd-cta fd-on-ultra' ) );
	check( `${ url }: the tab`, /<title>[^<]+ \| frascella\.dev<\/title>/.test( html ) );
}

// The form of a page with a password posts to WordPress's own handler.
const locked = ( await get( '/?frascella_state=locked' ) ).html;
check( 'the password form', /<form class="fd-state-form" action="[^"]*wp-login\.php\?action=postpass"/.test( locked ) && locked.includes( 'name="post_password"' ) );

// Agenda's private link that opens nothing: the «link non valido» state (or, after many
// misses from this machine in an hour, Agenda's limit: «piano, un attimo»).
{
	const { status, headers, html } = await get( '/?agenda_manage=' + 'x'.repeat( 32 ) );
	const ok = ( status === 404 && html.includes( 'id="fd-ill-410-1"' ) ) || ( status === 429 && html.includes( 'id="fd-ill-403-1"' ) );
	check( 'an unknown Agenda link is a state in the shell', ok && html.includes( 'class="fd-state-ways"' ), String( status ) );
	check( 'an unknown Agenda link keeps Agenda\'s headers', ( headers.get( 'x-robots-tag' ) || '' ).includes( 'noindex' ) && headers.get( 'referrer-policy' ) === 'no-referrer' );
}

// The standalone pages, over HTTP.
for ( const [ url, retry, scene, title ] of [
	[ '/?frascella_state=maintenance', '600', 'fd-ill-wip-', 'Torno subito' ],
	[ '/en/?frascella_state=database', '300', 'fd-ill-500-', 'Lost the thread' ],
] ) {
	const { status, headers, html } = await get( url );
	check( `${ url }: 503 with Retry-After ${ retry }`, status === 503 && headers.get( 'retry-after' ) === retry, `${ status } ${ headers.get( 'retry-after' ) }` );
	check( `${ url }: noindex, its title and scene`, html.includes( 'content="noindex, nofollow"' ) && html.includes( `<title>${ title } | frascella.dev</title>` ) && html.includes( `id="${ scene }1"` ) );
	const fonts = [ ...html.matchAll( /url\("([^"]+\.woff2)"\)/g ) ].map( ( m ) => m[ 1 ] );
	const served = await Promise.all( fonts.map( ( f ) => fetch( BASE + f ).then( ( r ) => r.status ) ) );
	check( `${ url }: the theme's fonts`, fonts.length === 2 && served.every( ( s ) => s === 200 ), served.join( ' ' ) );
}

// The drop-ins, as WordPress includes them (ABSPATH and WP_CONTENT_DIR, nothing else):
// PHP in the site's container, the file on stdin, no WordPress function defined.
for ( const [ file, words, scene ] of [ [ 'maintenance.php', 'Torno ', 'fd-ill-wip-' ], [ 'db-error.php', 'Ho perso ', 'fd-ill-500-' ] ] ) {
	const prelude = "<?php define('ABSPATH', '/var/www/html/'); define('WP_CONTENT_DIR', '/var/www/html/wp-content'); $_SERVER['REQUEST_URI'] = '/'; $_SERVER['DOCUMENT_ROOT'] = '/var/www/html';"
		+ " register_shutdown_function(static function () { echo \"\\nSTATUS:\" . http_response_code() . ' WP:' . (function_exists('add_action') ? 'yes' : 'no'); }); ?>";
	let out = '';
	try {
		out = execFileSync( 'docker', [ 'compose', 'exec', '-T', 'wp', 'php', '-d', 'display_errors=1', '-d', 'error_reporting=-1' ], { cwd: ROOT, encoding: 'utf8', input: prelude + readFileSync( path.join( ROOT, 'wp-content', file ), 'utf8' ), stdio: [ 'pipe', 'pipe', 'ignore' ] } );
	} catch ( e ) {
		out = String( e.stdout || e.message );
	}
	check( `wp-content/${ file } renders without WordPress`, out.includes( `<h1>${ words }` ) && out.includes( `id="${ scene }1"` ) && /STATUS:503 WP:no\s*$/.test( out ), out.slice( -160 ).replace( /\s+/g, ' ' ) );
	check( `wp-content/${ file }: no PHP notice`, ! /(Warning|Notice|Deprecated|Fatal error):/.test( out ) );
}

finish();
