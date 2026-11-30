/**
 * The e2e suites (npm test), around the blog's demo articles.
 *
 * The site ships with an empty blog: the owner writes its articles. The suites still need
 * an article, a category with one, a placeholder and the Home's three posts, so this adds
 * the design's article and its five placeholders (`tools/site.php demo`, each marked
 * `_frascella_demo`, its English copy too), runs the suites, deletes every demo post
 * again — also when a suite fails — and then checks the blog as visitors will see it.
 *
 *   node tests/e2e/run.mjs                 every suite
 *   node tests/e2e/run.mjs seo languages   only these (tests/e2e/<name>.mjs)
 */
import { spawnSync } from 'node:child_process';
import { fileURLToPath } from 'node:url';
import path from 'node:path';
import { php, check, finish, text, BASE } from './_harness.mjs';

const here = path.dirname( fileURLToPath( import.meta.url ) );
const ALL = [ 'widgets', 'editor-preview', 'languages', 'seo', 'contact', 'states', 'grid', 'panel', 'a11y' ];
const suites = process.argv.slice( 2 ).length ? process.argv.slice( 2 ) : ALL;

const demoPosts = () => Number( php( "echo count(get_posts(['post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1, 'lang' => '', 'fields' => 'ids', 'meta_key' => '_frascella_demo']));" ) );

console.log( '— demo articles in' );
php( "$args = ['demo']; require '/var/www/html/tools/site.php';" );
check( 'demo articles added', demoPosts() >= 7, `${ demoPosts() } (six Italian, the written one in English)` );

const failed = [];
for ( const suite of suites ) {
	console.log( `\n— ${ suite }` );
	const { status } = spawnSync( process.execPath, [ path.join( here, `${ suite }.mjs` ) ], { stdio: 'inherit' } );
	if ( status !== 0 ) {
		failed.push( suite );
	}
}

console.log( '\n— demo articles out' );
php( "foreach (get_posts(['post_type' => 'post', 'post_status' => 'any', 'numberposts' => -1, 'lang' => '', 'fields' => 'ids', 'meta_key' => '_frascella_demo']) as $id) { wp_delete_post($id, true); }" );
check( 'no demo article left', demoPosts() === 0 );

// The blog as it ships: the empty state, no blog section on the Home, nothing in the sitemap.
for ( const url of [ '/blog/', '/en/blog/' ] ) {
	const html = await text( url );
	check( `${ url }: the empty blog`, html.includes( 'fd-empty' ) && ! /class="fd-post[ "]/.test( html ) );
}
for ( const url of [ '/', '/en/' ] ) {
	check( `${ url }: no blog section without articles`, ! /class="fd-post[ "]/.test( await text( url ) ) );
}
const sitemap = await fetch( BASE + '/wp-sitemap.xml' ).then( ( r ) => r.text() );
check( 'the sitemap lists no posts', ! sitemap.includes( 'wp-sitemap-posts-post-' ) );

check( 'every suite passed', failed.length === 0, failed.join( ', ' ) );
finish();
