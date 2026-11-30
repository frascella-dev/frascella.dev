/**
 * Two languages: Italian on the root, English under /en/ (tools/site/70-english.php).
 *
 * - Every Italian page has its English twin, and each names the other: `<html lang>`, the
 *   canonical, the same hreflang set (it, en, x-default), og:locale, inLanguage.
 * - The selector «IT · EN» in the header and in the menu sheet marks the current language
 *   and leads to this page in the other one, or to the other language's home when the page
 *   has no translation (a placeholder article; hreflang then names no alternate).
 * - The English words mirror the Italian ones key by key (inc/content/en/ ↔ it/).
 * - No language cookie anywhere (the notice says there are no cookies).
 *
 *   npm run test:languages
 */
import { BASE, check, finish, php, text } from './_harness.mjs';

check( 'Polylang has Italian and English, Italian by default', php( "echo implode(',', pll_languages_list()) . '|' . pll_default_language();" ) === 'it,en|it' );

const pick = ( html, re ) => ( html.match( re ) || [] )[ 1 ] || '';
const alternates = ( html ) => [ ...html.matchAll( /<link rel="alternate" hreflang="([^"]+)" href="([^"]+)"/g ) ].map( ( m ) => `${ m[ 1 ] }=${ m[ 2 ].replace( BASE, '' ) }` ).sort().join( ' ' );
const selectors = ( html ) => [ ...html.matchAll( /<div class="fd-lang"[^>]*>([\s\S]*?)<\/div>/g ) ].map( ( m ) => [ ...m[ 1 ].matchAll( /<a href="([^"]+)" hreflang="([a-z]+)" lang="[a-z]+"( aria-current="true")?>([A-Z]+)<span class="fd-sr">/g ) ].map( ( a ) => `${ a[ 4 ] }${ a[ 3 ] ? '*' : '' }=${ a[ 1 ].replace( BASE, '' ) }` ).join( ' ' ) );

// Italian page → its English twin.
const pairs = [
	[ '/', '/en/' ],
	[ '/lavori/', '/en/work/' ],
	[ '/servizi/', '/en/services/' ],
	[ '/servizi/siti-web-taranto/', '/en/services/websites-taranto/' ],
	[ '/blog/', '/en/blog/' ],
	[ '/wordpress-o-sito-su-misura/', '/en/wordpress-or-custom-website/' ],
	[ '/blog/categoria/wordpress/', '/en/blog/category/wordpress-en/' ],
	[ '/chi-sono/', '/en/about/' ],
	[ '/contatti/', '/en/contact/' ],
	[ '/privacy/', '/en/privacy/' ],
];
for ( const [ it, en ] of pairs ) {
	const [ itHtml, enHtml ] = await Promise.all( [ text( it ), text( en ) ] );
	const set = `en=${ en } it=${ it } x-default=${ it }`;
	check( `${ it }: Italian`, /<html lang="it-IT"/.test( itHtml ) && pick( itHtml, /og:locale" content="([^"]+)"/ ) === 'it_IT' );
	check( `${ en }: English`, /<html lang="en-GB"/.test( enHtml ) && pick( enHtml, /og:locale" content="([^"]+)"/ ) === 'en_GB' && pick( enHtml, /og:locale:alternate" content="([^"]+)"/ ) === 'it_IT' );
	check( `${ en }: its own canonical`, enHtml.includes( `<link rel="canonical" href="${ BASE }${ en }"` ) );
	check( `${ it } ↔ ${ en }: the same hreflang set`, alternates( itHtml ) === set && alternates( enHtml ) === set, `${ alternates( itHtml ) } | ${ alternates( enHtml ) }` );
	check( `${ en }: the selector marks EN and leads to ${ it }`, selectors( enHtml ).every( ( s ) => s === `IT=${ it } EN*=${ en }` ) && selectors( enHtml ).length === 2, selectors( enHtml ).join( ' | ' ) );
	check( `${ it }: the selector marks IT and leads to ${ en }`, selectors( itHtml ).every( ( s ) => s === `IT*=${ it } EN=${ en }` ) && selectors( itHtml ).length === 2 );
	const ld = [ ...enHtml.matchAll( /"inLanguage":"([^"]+)"/g ) ].map( ( m ) => m[ 1 ] );
	check( `${ en }: structured data in English`, ld.length > 0 && ld.every( ( l ) => l === 'en-GB' ) );
}

// A page with no English copy: the selector falls back to the English home, hreflang is silent.
const placeholder = php( "$p = get_page_by_path('perche-il-sito-e-lento', OBJECT, 'post'); echo $p ? wp_make_link_relative(get_permalink($p)) : '';" );
if ( placeholder ) {
	const html = await text( placeholder );
	check( 'an untranslated page leads to the English home', selectors( html ).every( ( s ) => s === `IT*=${ placeholder } EN=/en/` ) );
	check( 'an untranslated page names no alternate', alternates( html ) === '' );
}

// What the English pages say.
const home = await text( '/en/' );
check( 'the English menu', /<nav class="fd-nav"[^>]*>[\s\S]*?Work[\s\S]*?Services[\s\S]*?Blog[\s\S]*?About[\s\S]*?<\/nav>/.test( home ) );
check( 'the selector is labelled in English', home.includes( 'class="fd-lang" role="group" aria-label="Language"' ) );
const contact = await text( '/en/contact/' );
check( 'the form speaks English', /<form[^>]+action="[^"]*\/en\/contact\/write\/"/.test( contact ) && contact.includes( '>Name' ) && contact.includes( `href="${ BASE }/en/privacy/"` ) );
check( 'the questions speak English', ( await text( '/en/services/' ) ).includes( '<summary>How much does a website cost?</summary>' ) );
check( 'an English 404', /<html lang="en-GB"/.test( await text( '/en/no-such-page/' ) ) );

// The words: every key of it/*.php has its English twin.
const missing = php( `$dir = get_template_directory() . '/inc/content';
$paths = function ($n, $p = '') use (&$paths) { $o = []; if (is_array($n)) { foreach ($n as $k => $v) { $q = $p === '' ? (string) $k : "$p.$k"; $o[] = $q; $o = array_merge($o, $paths($v, $q)); } } return $o; };
$out = [];
foreach (glob("$dir/it/*.php") as $f) { $en = "$dir/en/" . basename($f); $out = array_merge($out, is_file($en) ? array_map(fn ($k) => basename($f) . ":$k", array_diff($paths(require $f), $paths(require $en))) : [basename($f)]); }
echo implode(' ', $out);` );
check( 'the English words mirror the Italian ones', missing === '', missing );

// The sitemap: one per language.
const index = await text( '/wp-sitemap.xml' );
check( 'the sitemap lists the English pages', index.includes( '/en/wp-sitemap-posts-page-1.xml' ) && ( await text( '/en/wp-sitemap-posts-page-1.xml' ) ).includes( `${ BASE }/en/services/websites-taranto/` ) );

for ( const url of [ '/', '/en/', '/privacy/', '/en/privacy/' ] ) {
	check( `no cookie on ${ url }`, ! ( await fetch( `${ BASE }${ url }` ) ).headers.get( 'set-cookie' ) );
}
finish();
