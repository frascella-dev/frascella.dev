/**
 * The panel (frascella.dev → Lavori, Dati) and what an assistant does through Concierge.
 *
 * Lavori lists the projects in their order; a project's page saves what every language
 * shares on every translation and a language's words on that language only; a new project
 * gets its English translation from its English name, and goes to the trash in both. Dati
 * saves the facts and refuses an email that is not one. The old addresses lead to the
 * panel, and axe finds nothing serious in it. With Concierge on, a project's private field
 * is written through its MCP tool and follows to the translation.
 *
 * Everything it changes is put back: the projects' fields and order, the facts, the
 * projects it made.
 *
 *   npm run test:panel
 */
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import path from 'node:path';
import { chromium } from 'playwright';
import { BASE, ROOT, check, finish, login, php, phpValue } from './_harness.mjs';

const AXE = readFileSync( createRequire( import.meta.url ).resolve( 'axe-core/axe.min.js' ), 'utf8' );
// By slug, Polylang does not filter the language (the slug is the same in both): pick the Italian one.
const sevenink = Number( php( "foreach (get_posts(['post_type' => 'progetto', 'name' => 'seveninktattoo', 'lang' => '', 'post_status' => 'any', 'numberposts' => -1, 'fields' => 'ids']) as $id) { if (pll_get_post_language($id) === 'it') { echo $id; break; } }" ) );
const english = Number( php( `echo function_exists('pll_get_post') ? (int) pll_get_post(${ sevenink }, 'en') : 0;` ) );
const meta = ( id, key ) => php( `echo get_post_meta(${ id }, '${ key }', true);` );

// What the test may change, to put back.
const projects = JSON.parse( php( `$out = []; foreach (get_posts(['post_type' => 'progetto', 'lang' => '', 'post_status' => 'any', 'numberposts' => -1]) as $p) { $m = []; foreach (get_post_meta($p->ID) as $k => $v) { if (str_starts_with($k, '_frascella_')) { $m[$k] = $v[0]; } } $out[$p->ID] = ['meta' => $m, 'order' => (int) $p->menu_order]; } echo json_encode($out);` ) );
const facts = php( "echo json_encode(get_option('frascella_facts'));" );
const picture = Number( php( `echo (int) get_post_thumbnail_id(${ sevenink });` ) );
const pictureAlts = php( `echo json_encode(frascella_attachment_alts(${ picture }));` );
const alts = () => JSON.parse( php( `echo json_encode(frascella_attachment_alts(${ picture }));` ) );
const restore = () => {
	php( `foreach (${ phpValue( projects ) } as $id => $p) {
		foreach (get_post_meta($id) as $k => $v) { if (str_starts_with($k, '_frascella_') && !array_key_exists($k, $p['meta'])) { delete_post_meta($id, $k); } }
		foreach ($p['meta'] as $k => $v) { if (get_post_meta($id, $k, true) !== $v) { update_post_meta($id, $k, wp_slash($v)); } }
		if ((int) get_post_field('menu_order', $id) !== $p['order']) { wp_update_post(['ID' => $id, 'menu_order' => $p['order']]); }
	}
	update_option('frascella_facts', ${ phpValue( JSON.parse( facts ) ) });
	foreach (${ phpValue( JSON.parse( pictureAlts ) ) } as $lang => $alt) { frascella_set_attachment_alt(${ picture }, $lang, $alt); }
	foreach (get_posts(['post_type' => 'progetto', 'lang' => '', 'post_status' => ['draft', 'trash', 'publish'], 'numberposts' => -1]) as $p) { if (in_array($p->post_title, ['Progetto e2e', 'E2E project'], true)) { wp_delete_post($p->ID, true); } }` );
};

const axe = async ( page, name ) => {
	await page.addScriptTag( { content: AXE } );
	const result = await page.evaluate( async () => window.axe.run( '#frs-app', { runOnly: [ 'wcag2a', 'wcag2aa', 'wcag21aa', 'best-practice' ] } ) );
	const bad = result.violations.filter( ( v ) => [ 'serious', 'critical' ].includes( v.impact ) );
	check( `a11y: ${ name }`, bad.length === 0, bad.map( ( v ) => `${ v.id }: ${ v.nodes[ 0 ].target.join( ' ' ) }` ).join( ' | ' ) );
};
const save = async ( page ) => {
	await page.getByRole( 'button', { name: 'Salva le modifiche' } ).click();
	await page.waitForSelector( '.banco-notice:has-text("Salvato")' );
};

check( 'the projects are there', sevenink > 0 && english > 0 && sevenink !== english, `${ sevenink } / ${ english }` );
const browser = await chromium.launch();
try {
	const page = await login( browser );
	const errors = [];
	page.on( 'pageerror', ( e ) => errors.push( String( e ) ) );
	page.on( 'console', ( m ) => m.type() === 'error' && errors.push( m.text() ) );

	// Lavori: the list, in the site's order.
	await page.goto( `${ BASE }/wp-admin/admin.php?page=frascella`, { waitUntil: 'networkidle' } );
	await page.waitForSelector( '.frs-showcase li' );
	const rows = await page.$$eval( '.frs-showcase li .frs-link', ( links ) => links.map( ( a ) => a.textContent ) );
	const order = php( "echo implode('|', array_map(fn ($p) => $p->post_title, get_posts(['post_type' => 'progetto', 'lang' => 'it', 'post_status' => ['publish', 'draft', 'pending', 'future', 'private'], 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'], 'numberposts' => -1])));" );
	check( 'Lavori lists the projects in their order', rows.join( '|' ) === order, rows.join( ' · ' ) );
	await axe( page, 'Lavori' );

	// A project: a shared field goes to every language, a language's word to that one only.
	await page.click( 'text=Sevenink Tattoo Taranto' );
	await page.waitForSelector( '.banco-side' );
	check( 'a project opens on its own address', page.url().endsWith( `#progetto-${ sevenink }` ), page.url() );
	await page.getByLabel( 'Anno', { exact: true } ).fill( '2031' );
	await save( page );
	check( 'the year, saved once, is the same in both languages', meta( sevenink, '_frascella_year' ) === '2031' && meta( english, '_frascella_year' ) === '2031' );
	await page.click( '.banco-side__item:has-text("Caso studio")' );
	await page.click( '.banco-filter:has-text("EN")' );
	const clientIt = meta( sevenink, '_frascella_client' );
	await page.getByLabel( 'Cliente', { exact: true } ).fill( 'Client e2e' );
	await save( page );
	check( 'the English client changes the English project only', meta( english, '_frascella_client' ) === 'Client e2e' && meta( sevenink, '_frascella_client' ) === clientIt );
	await axe( page, 'a project' );

	// The lists as the panel sends them: rows into the lines the theme reads.
	await page.evaluate( ( id ) => window.wp.apiFetch( { path: `/frascella/v1/admin/projects/${ id }`, method: 'PATCH', data: { languages: { it: { fields: { results: [ { value: '[+1%]', label: 'clic' }, { value: '', label: '' } ], done: [ 'Uno', ' Due ' ], gallery: [ { bar: 'a.it | b', image: 0, placeholder: '[ Pagina ]' } ] } } } } } ), sevenink );
	check( 'results, list and gallery are stored as the theme reads them', meta( sevenink, '_frascella_results' ) === '[+1%] | clic' && meta( sevenink, '_frascella_done' ) === 'Uno\nDue' && meta( sevenink, '_frascella_gallery' ) === 'a.it / b | [ Pagina ]', JSON.stringify( [ meta( sevenink, '_frascella_results' ), meta( sevenink, '_frascella_done' ), meta( sevenink, '_frascella_gallery' ) ] ) );

	// A picture's alt text, per language, from the panel.
	await page.evaluate( ( [ id, pic ] ) => window.wp.apiFetch( { path: `/frascella/v1/admin/projects/${ id }`, method: 'PATCH', data: { alts: { [ pic ]: { it: 'Alt e2e', en: 'Alt e2e EN' } } } } ), [ sevenink, picture ] );
	check( 'the panel saves a picture’s alt text in both languages', alts().it === 'Alt e2e' && alts().en === 'Alt e2e EN', JSON.stringify( alts() ) );

	// The order: second to first, in both languages.
	const second = Number( php( "$p = get_posts(['post_type' => 'progetto', 'lang' => 'it', 'post_status' => ['publish', 'draft'], 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'], 'numberposts' => 2]); echo $p[1]->ID ?? 0;" ) );
	await page.evaluate( ( id ) => window.wp.apiFetch( { path: `/frascella/v1/admin/projects/${ id }/place`, method: 'POST', data: { position: 1 } } ), second );
	const firstNow = Number( php( "$p = get_posts(['post_type' => 'progetto', 'lang' => 'it', 'post_status' => ['publish', 'draft'], 'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'], 'numberposts' => 1]); echo $p[0]->ID ?? 0;" ) );
	const sameOrder = php( `echo (int) get_post_field('menu_order', ${ second }) === (int) get_post_field('menu_order', (int) pll_get_post(${ second }, 'en')) ? 'yes' : 'no';` );
	check( 'a project moved to first is first, in both languages', firstNow === second && sameOrder === 'yes' );

	// A new project, its English name, its English translation; then the trash.
	await page.goto( `${ BASE }/wp-admin/admin.php?page=frascella`, { waitUntil: 'networkidle' } );
	await page.getByRole( 'button', { name: 'Nuovo progetto' } ).click();
	await page.getByLabel( 'Nome del progetto' ).fill( 'Progetto e2e' );
	await page.getByRole( 'button', { name: 'Crea', exact: true } ).click();
	await page.waitForSelector( '.banco-side' );
	await page.click( '.banco-side__item:has-text("Testi")' );
	await page.click( '.banco-filter:has-text("EN")' );
	await page.getByLabel( 'Nome', { exact: true } ).fill( 'E2E project' );
	await save( page );
	const created = JSON.parse( php( "$p = get_posts(['post_type' => 'progetto', 'lang' => 'it', 'post_status' => 'any', 'title' => 'Progetto e2e', 'numberposts' => 1]); $id = $p ? $p[0]->ID : 0; $en = $id && function_exists('pll_get_post') ? (int) pll_get_post($id, 'en') : 0; echo json_encode(['it' => $id, 'en' => $en, 'enTitle' => $en ? get_the_title($en) : '', 'status' => $id ? get_post_status($id) : '', 'enStatus' => $en ? get_post_status($en) : '']);" ) );
	check( 'a new project is an Italian draft, its English name makes its translation', created.it > 0 && created.en > 0 && created.enTitle === 'E2E project' && created.status === 'draft' && created.enStatus === 'draft', JSON.stringify( created ) );
	await page.getByRole( 'button', { name: 'Nel cestino' } ).click();
	await page.waitForSelector( '.frs-showcase li' );
	check( 'to the trash, in both languages', php( `echo get_post_status(${ created.it }) . ' ' . get_post_status(${ created.en });` ) === 'trash trash' );

	// Dati.
	await page.goto( `${ BASE }/wp-admin/admin.php?page=frascella-dati`, { waitUntil: 'networkidle' } );
	await page.waitForSelector( '.banco-fields' );
	await axe( page, 'Dati' );
	await page.getByLabel( 'Ruolo' ).fill( 'Ruolo e2e' );
	await page.getByLabel( 'Email' ).fill( 'non-una-email' );
	await page.getByRole( 'button', { name: 'Salva le modifiche' } ).click();
	await page.waitForSelector( '.banco-notice' );
	const saved = JSON.parse( php( "echo json_encode(get_option('frascella_facts'));" ) );
	check( 'Dati saves the facts, and an email that is not one is saved empty', saved.role === 'Ruolo e2e' && saved.email === '', JSON.stringify( { role: saved.role, email: saved.email } ) );
	check( '… and says so', ( await page.textContent( '.banco-notice' ) ).includes( 'Email' ) );

	// The old addresses.
	await page.goto( `${ BASE }/wp-admin/options-general.php?page=frascella` );
	check( 'Settings → frascella.dev leads to Dati', page.url().includes( 'page=frascella-dati' ), page.url() );
	await page.goto( `${ BASE }/wp-admin/edit.php?post_type=progetto` );
	check( 'the list of projects leads to Lavori', /page=frascella$/.test( page.url() ), page.url() );
	check( 'no script errors in the panel', errors.length === 0, errors.join( ' | ' ) );
} finally {
	await browser.close();
	restore();
}

// Concierge: a project's private field through its MCP tool, and on to the translation.
if ( php( "echo defined('CONCIERGE_VERSION') ? 'yes' : 'no';" ) === 'yes' ) {
	try {
		execFileSync( path.join( ROOT, 'bin/wp' ), [ 'concierge', 'call', 'content_meta_update', '--user=admin', `--input=${ JSON.stringify( { id: sevenink, meta: { _frascella_url: 'https://example.com/e2e' } } ) }` ], { cwd: ROOT, stdio: 'ignore' } );
		check( 'Concierge writes a project’s field, and it follows to the translation', meta( sevenink, '_frascella_url' ) === 'https://example.com/e2e' && meta( english, '_frascella_url' ) === 'https://example.com/e2e' );
		execFileSync( path.join( ROOT, 'bin/wp' ), [ 'concierge', 'call', 'media_alt_languages', '--user=admin', `--input=${ JSON.stringify( { id: picture, alt: { it: 'Alt via MCP', en: 'Alt via MCP EN' } } ) }` ], { cwd: ROOT, stdio: 'ignore' } );
		check( 'Concierge writes a picture’s alt text in every language', alts().it === 'Alt via MCP' && alts().en === 'Alt via MCP EN', JSON.stringify( alts() ) );
		const instructions = php( "echo \\Concierge\\Mcp\\Instructions::build();" );
		check( 'Concierge tells an assistant how a project is written here', instructions.includes( 'Projects on this site' ) );
	} finally {
		restore();
	}
} else {
	console.log( '— Concierge is not active: its checks are skipped' );
}
check( 'everything is put back', meta( sevenink, '_frascella_year' ) === projects[ sevenink ].meta._frascella_year && meta( english, '_frascella_client' ) === ( projects[ english ].meta._frascella_client ?? '' ) && JSON.stringify( alts() ) === pictureAlts );
finish();
