/**
 * What each page says to search engines (design: Pages and SEO): one H1, a title «Phrase |
 * frascella.dev» (the front page its own sentence), a description, a canonical, an Open
 * Graph card, one JSON-LD graph with the person, the business serving Taranto and Puglia,
 * the page and its breadcrumb, plus what the page is (a service, an article, a case study,
 * a profile, a contact page). The sitemap lists the documents and nothing else.
 *
 *   npm run test:seo
 */
import { BASE, check, finish, php, phpValue, text } from './_harness.mjs';

// A project with its case study published (its text written): none for now — every card
// leads to the live site — and the case-study checks run again once one is.
const caseSlug = php( "foreach (get_posts(['post_type' => 'progetto', 'lang' => 'it', 'numberposts' => -1]) as $p) { if (trim(wp_strip_all_tags($p->post_content)) !== '') { echo $p->post_name; break; } }" );
const path = ( type, slug ) => php( `$p = get_page_by_path('${ slug }', OBJECT, '${ type }'); echo $p ? wp_make_link_relative(get_permalink($p)) : '';` );
const pages = [
	[ '/', null, [ 'ProfessionalService', 'Person', 'WebSite' ] ],
	[ '/lavori/', 'Lavori', [ 'CollectionPage', 'BreadcrumbList' ] ],
	[ '/servizi/', 'Sviluppo siti web e app a Taranto', [ 'BreadcrumbList' ] ],
	[ '/servizi/siti-web-taranto/', 'Realizzazione siti web a Taranto', [ 'Service', 'BreadcrumbList' ] ],
	[ '/servizi/wordpress-taranto/', 'Siti WordPress ed e-commerce a Taranto', [ 'Service', 'BreadcrumbList' ] ],
	[ '/servizi/web-app-puglia/', 'Web app e gestionali su misura in Puglia', [ 'Service', 'BreadcrumbList' ] ],
	[ '/servizi/backend-cloud-puglia/', 'Backend, API e cloud in Puglia', [ 'Service', 'BreadcrumbList' ] ],
	[ '/blog/', 'Blog', [ 'CollectionPage', 'BreadcrumbList' ] ],
	[ path( 'post', 'wordpress-o-sito-su-misura' ), 'WordPress o sito su misura', [ 'BlogPosting', 'BreadcrumbList' ] ],
	[ '/chi-sono/', 'Chi sono', [ 'ProfilePage', 'BreadcrumbList' ] ],
	[ '/contatti/', 'Contatti', [ 'ContactPage', 'BreadcrumbList' ] ],
];

// The English twins (tools/site/70-english.php): the same rules, in English. A project's
// title is its name in both languages.
const english = ( type, slug ) => php( `$p = get_page_by_path('${ slug }', OBJECT, '${ type }'); $e = $p ? pll_get_post($p->ID, 'en') : 0; echo $e ? wp_make_link_relative(get_permalink($e)) . '|' . get_the_title($e) : '|';` ).split( '|' );
pages.push(
	[ '/en/', null, [ 'ProfessionalService', 'Person', 'WebSite' ] ],
	[ '/en/work/', 'Work', [ 'CollectionPage', 'BreadcrumbList' ] ],
	[ '/en/services/', 'Website and app development in Taranto', [ 'BreadcrumbList' ] ],
	[ '/en/services/websites-taranto/', 'Custom websites in Taranto', [ 'Service', 'BreadcrumbList' ] ],
	[ '/en/services/wordpress-taranto/', 'WordPress websites and e-commerce in Taranto', [ 'Service', 'BreadcrumbList' ] ],
	[ '/en/services/web-apps-puglia/', 'Web apps and management software in Puglia', [ 'Service', 'BreadcrumbList' ] ],
	[ '/en/services/backend-cloud-puglia/', 'Backend, APIs and cloud in Puglia', [ 'Service', 'BreadcrumbList' ] ],
	[ '/en/blog/', 'Blog', [ 'CollectionPage', 'BreadcrumbList' ] ],
	[ english( 'post', 'wordpress-o-sito-su-misura' )[ 0 ], 'WordPress or a custom website', [ 'BlogPosting', 'BreadcrumbList' ] ],
	[ '/en/about/', 'About', [ 'ProfilePage', 'BreadcrumbList' ] ],
	[ '/en/contact/', 'Contact', [ 'ContactPage', 'BreadcrumbList' ] ],
);
if ( caseSlug ) {
	const [ caseEn, caseName ] = english( 'progetto', caseSlug );
	pages.push( [ path( 'progetto', caseSlug ), php( `echo get_the_title(get_page_by_path('${ caseSlug }', OBJECT, 'progetto'));` ), [ 'CreativeWork', 'BreadcrumbList' ] ], [ caseEn, caseName, [ 'CreativeWork', 'BreadcrumbList' ] ] );
}

/**
 * The sharing card: one, the page's own (named after its address; a front page its
 * language's site card), a real 1200 × 630 PNG, described, never another language's.
 * A page without its card means `node bin/export-assets.mjs --cards` was not run — but for
 * the demo articles (tests/e2e/run.mjs adds them for the tests only): the cards are files in
 * the repository, so theirs is the language's site card, as for any article not yet drawn.
 */
const cards = new Map();
const demoArticles = php( "echo implode(' ', array_map(fn ($id) => wp_make_link_relative(get_permalink($id)), get_posts(['post_type' => 'post', 'numberposts' => -1, 'lang' => '', 'fields' => 'ids', 'meta_key' => '_frascella_demo'])));" ).split( ' ' ).filter( Boolean );
async function sharingCard( url, html ) {
	const images = [ ...html.matchAll( /<meta property="og:image" content="([^"]+)"/g ) ].map( ( m ) => m[ 1 ].replace( /&#0?38;|&amp;/g, '&' ) );
	check( `${ url }: one sharing card`, images.length === 1, images.join( ' ' ) );
	if ( images.length !== 1 ) {
		return;
	}
	const en = url.startsWith( '/en/' );
	const path = url.replace( /^\/|\/$/g, '' );
	// An article with no cover and no card of its own (the demo ones) shares the blog's.
	const own = path === '' || path === 'en' ? `site-${ en ? 'en' : 'it' }` : demoArticles.includes( url ) ? ( en ? 'en-blog' : 'blog' ) : path.replace( /\//g, '-' );
	const file = ( images[ 0 ].match( /\/og\/([^/?]+)\.png\?v=\d+$/ ) || [] )[ 1 ];
	check( `${ url }: its own card, cache-busted`, file === own, images[ 0 ] );
	check( `${ url }: a card in its language`, en ? /^(site-en|en-)/.test( file || '' ) : ! /^(site-en|en-)/.test( file || '' ), file );
	if ( ! cards.has( images[ 0 ] ) ) {
		const res = await fetch( images[ 0 ] );
		const png = Buffer.from( await res.arrayBuffer() );
		// A PNG's size is in its IHDR chunk: width at byte 16, height at 20.
		cards.set( images[ 0 ], res.ok && png.toString( 'latin1', 1, 4 ) === 'PNG' ? [ png.readUInt32BE( 16 ), png.readUInt32BE( 20 ) ] : [ 0, 0 ] );
	}
	const [ w, h ] = cards.get( images[ 0 ] );
	check( `${ url }: the card is a 1200 × 630 PNG`, w === 1200 && h === 630, `${ w } × ${ h }` );
	check( `${ url }: the card's size is declared`, html.includes( '<meta property="og:image:width" content="1200" />' ) && html.includes( '<meta property="og:image:height" content="630" />' ) );
	check( `${ url }: the card is described`, /<meta property="og:image:alt" content="[^"]{10,}"/.test( html ) );
	check( `${ url }: a large card on X`, html.includes( '<meta name="twitter:card" content="summary_large_image" />' ) );
	// Polylang's own hreflang links and Elementor's generator tag stay out of the head.
	check( `${ url }: one set of hreflang links`, ( html.match( /<link rel="alternate"[^>]*hreflang=/g ) || [] ).length === 3 );
	check( `${ url }: no generator tag`, ! html.includes( '<meta name="generator"' ) );
}

for ( const [ url, phrase, types ] of pages ) {
	if ( ! url ) {
		check( `a page for ${ phrase } exists`, false );
		continue;
	}
	const html = await text( url );
	const title = ( html.match( /<title>([^<]*)<\/title>/ ) || [] )[ 1 ] || '';
	check( `${ url }: one h1`, ( html.match( /<h1[\s>]/g ) || [] ).length === 1 );
	check( `${ url }: title`, phrase === null ? title.includes( 'Taranto' ) : title.startsWith( phrase ) && title.endsWith( '| frascella.dev' ), title );
	check( `${ url }: description`, /<meta name="description" content="[^"]{60,}"/.test( html ) );
	check( `${ url }: canonical`, html.includes( `<link rel="canonical" href="${ BASE }${ url }"` ) );
	await sharingCard( url, html );
	const graphs = [ ...html.matchAll( /<script type="application\/ld\+json">(.*?)<\/script>/gs ) ].map( ( m ) => JSON.parse( m[ 1 ] ) );
	const all = JSON.stringify( graphs );
	for ( const type of types ) {
		check( `${ url }: ${ type }`, all.includes( `"@type":"${ type }"` ) );
	}
	check( `${ url }: serves Taranto and Puglia`, all.includes( '"name":"Taranto"' ) && all.includes( '"name":"Puglia"' ) );
	// A landing page's Service: what it is, where (its H1's place) and its description.
	const service = graphs.flatMap( ( g ) => g[ '@graph' ] || [ g ] ).find( ( n ) => n[ '@type' ] === 'Service' );
	if ( service ) {
		const area = /Puglia$/.test( phrase ) ? [ 'Puglia', 'AdministrativeArea' ] : [ 'Taranto', 'City' ];
		check( `${ url }: the Service in ${ area[ 0 ] }`, service.serviceType && service.description && service.areaServed?.name === area[ 0 ] && service.areaServed?.[ '@type' ] === area[ 1 ], JSON.stringify( service.areaServed ) );
	}
}

// Pages that are nobody's document say so, and robots.txt points at the sitemap.
const missing = await text( '/questa-pagina-non-esiste/' );
check( 'a 404 is noindex', /<meta name='robots' content='[^']*noindex/.test( missing ) );
check( 'a 404 has no canonical', ! /rel="canonical"|property="og:url"/.test( missing ) );
// The manifest, with a media type every server knows.
const manifest = ( await text( '/' ) ).match( /<link rel="manifest" href="([^"]+)"/ )?.[ 1 ] ?? '';
const manifestRes = manifest ? await fetch( manifest ) : null;
// Every icon the head names is an image a browser (or a panel listing sites) can draw: an
// SVG in valid UTF-8 (a Latin-1 «» in a comment made it an image nobody could read).
for ( const [ , href ] of ( await text( '/' ) ).matchAll( /<link rel="(?:icon|apple-touch-icon)" href="([^"]+)"/g ) ) {
	const bytes = new Uint8Array( await ( await fetch( href ) ).arrayBuffer() );
	let ok = bytes.length > 0;
	if ( /\.svg$/.test( href ) ) {
		try {
			ok = /^\s*(<\?xml[^>]*>\s*)?<svg[\s>]/.test( new TextDecoder( 'utf-8', { fatal: true } ).decode( bytes ) );
		} catch {
			ok = false;
		}
	}
	check( `icon ${ href.split( '/' ).pop() } is readable`, ok );
}
check( 'the manifest answers as JSON', manifestRes?.ok && /json/.test( manifestRes.headers.get( 'content-type' ) ?? '' ) && ( await manifestRes.json() ).icons?.length > 0, `${ manifest } ${ manifestRes?.headers.get( 'content-type' ) }` );
check( 'robots.txt names the sitemap', ( await text( '/robots.txt' ) ).includes( `Sitemap: ${ BASE }/wp-sitemap.xml` ) );

const sitemap = await text( '/wp-sitemap.xml' );
// Projects only once a case study is published: a card that leads to the live site is no
// page of ours to index.
check( 'the sitemap has pages and posts', [ 'page', 'post' ].every( ( t ) => sitemap.includes( `wp-sitemap-posts-${ t }-1.xml` ) ), sitemap );
check( caseSlug ? 'the sitemap lists the case studies' : 'no projects in the sitemap while none has a case study', sitemap.includes( 'wp-sitemap-posts-progetto-1.xml' ) === Boolean( caseSlug ), sitemap );
check( 'the sitemap leaves authors out', ! sitemap.includes( 'wp-sitemap-users' ) );
const posts = await text( '/wp-sitemap-posts-post-1.xml' );
check( 'placeholder articles are not in the sitemap', ! /perche-il-sito-e-lento|seo-locale-taranto|core-web-vitals|docker-piccoli-progetti|quanto-costa-un-sito-web/.test( posts ), posts );

// Tag and date archives are no pages of this site: each leads to the blog in its language.
const archives = JSON.parse( php( `$out = [];
	foreach (['it', 'en'] as $lang) {
		$p = get_posts(['post_type' => 'post', 'post_status' => 'publish', 'lang' => $lang, 'numberposts' => 1, 'suppress_filters' => false]);
		if (!$p) { continue; }
		$t = wp_insert_term('e2e-tag-' . $lang, 'post_tag');
		$tag = is_wp_error($t) ? (int) (get_term_by('slug', 'e2e-tag-' . $lang, 'post_tag')->term_id ?? 0) : (int) $t['term_id'];
		if (function_exists('pll_set_term_language')) { pll_set_term_language($tag, $lang); }
		wp_set_post_tags($p[0]->ID, [$tag], true);
		$out[$lang] = ['tag' => wp_make_link_relative(get_tag_link($tag)), 'month' => wp_make_link_relative(get_month_link((int) get_the_date('Y', $p[0]), (int) get_the_date('n', $p[0]))), 'blog' => wp_make_link_relative(get_permalink(function_exists('pll_get_post') ? (int) pll_get_post((int) get_option('page_for_posts'), $lang) : (int) get_option('page_for_posts')))];
	}
	echo json_encode($out);` ) );
try {
	for ( const [ lang, a ] of Object.entries( archives ) ) {
		for ( const url of [ a.tag, lang === 'it' ? a.month : '' ].filter( Boolean ) ) {
			const res = await fetch( BASE + url, { redirect: 'manual' } );
			const to = new URL( res.headers.get( 'location' ) || '/', BASE ).pathname;
			check( `${ url } leads to the blog for good`, res.status === 301 && to === a.blog, `${ res.status } → ${ to }` );
		}
	}
} finally {
	php( "foreach (['it', 'en'] as $lang) { $t = get_term_by('slug', 'e2e-tag-' . $lang, 'post_tag'); if ($t) { wp_delete_term($t->term_id, 'post_tag'); } }" );
}

// An article's pictures: WebP sizes (the -scaled copy too), the cover as its sharing image
// and the only one with a high priority, the text's pictures lazy; with no cover, the blog's card.
const pictures = JSON.parse( php( `require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
	$p = get_posts(['post_type' => 'post', 'name' => 'wordpress-o-sito-su-misura', 'lang' => '', 'numberposts' => -1]);
	$post = 0; foreach ($p as $one) { if (!function_exists('pll_get_post_language') || pll_get_post_language($one->ID) === 'it') { $post = $one->ID; } }
	$make = static function (int $w, int $h, string $name): int {
		$im = imagecreatetruecolor($w, $h); imagefill($im, 0, 0, imagecolorallocate($im, 43, 54, 232));
		$tmp = wp_tempnam($name); imagepng($im, $tmp);
		$id = (int) media_handle_sideload(['name' => $name, 'tmp_name' => $tmp], 0, 'e2e');
		update_post_meta($id, '_wp_attachment_image_alt', 'Fondo blu di prova');
		return $id;
	};
	$cover = $make(3000, 1700, 'e2e-cover.png'); $inner = $make(1600, 900, 'e2e-inner.png');
	$before = ['content' => get_post_field('post_content', $post), 'thumb' => (int) get_post_thumbnail_id($post), 'title' => get_post_field('post_title', $post), 'seo' => (string) get_post_meta($post, '_frascella_seo_title', true)];
	set_post_thumbnail($post, $cover);
	$src = wp_get_attachment_image_src($inner, 'large');
	wp_update_post(['ID' => $post, 'post_content' => wp_slash("<!-- wp:image {\\"id\\":$inner,\\"sizeSlug\\":\\"large\\"} -->\\n<figure class=\\"wp-block-image size-large\\"><img src=\\"{$src[0]}\\" alt=\\"\\" class=\\"wp-image-$inner\\"/></figure>\\n<!-- /wp:image -->\\n\\n" . $before['content'])]);
	$m = wp_get_attachment_metadata($cover);
	echo json_encode(['post' => $post, 'cover' => $cover, 'inner' => $inner, 'before' => $before, 'url' => wp_make_link_relative(get_permalink($post)), 'file' => $m['file'], 'original' => wp_basename((string) wp_get_original_image_path($cover)), 'sizes' => array_values(array_unique(array_column($m['sizes'], 'mime-type'))), 'full' => wp_get_attachment_image_url($cover, 'full'), 'placeholder' => wp_make_link_relative((string) get_permalink(get_page_by_path('perche-il-sito-e-lento', OBJECT, 'post')))]);` ) );
try {
	check( 'a big upload is shown as its -scaled WebP, every size WebP, the original kept', /-scaled\.webp$/.test( pictures.file ) && pictures.original.endsWith( '.png' ) && pictures.sizes.join() === 'image/webp', JSON.stringify( [ pictures.file, pictures.original, pictures.sizes ] ) );
	const page = await text( pictures.url );
	const meta = ( name ) => ( page.match( new RegExp( `<meta (?:property|name)="${ name }" content="([^"]*)"` ) ) || [] )[ 1 ] || '';
	check( 'an article shares with its cover (og:image, twitter:image)', meta( 'og:image' ).startsWith( pictures.full ) && meta( 'twitter:image' ) === meta( 'og:image' ) && meta( 'og:image:alt' ) === 'Fondo blu di prova', meta( 'og:image' ) );
	const high = page.match( /<img[^>]*fetchpriority="high"[^>]*>/g ) || [];
	check( 'only the cover has a high priority', high.length === 1 && high[ 0 ].includes( 'fd-shot-img' ), String( high.length ) );
	const inner = ( page.match( new RegExp( `<img[^>]*wp-image-${ pictures.inner }[^>]*>` ) ) || [ '' ] )[ 0 ];
	check( 'a picture in the text loads lazily, with no priority', inner.includes( 'loading="lazy"' ) && ! inner.includes( 'fetchpriority' ), inner.slice( 0, 160 ) );
	const plain = await text( pictures.placeholder );
	check( 'an article with no cover shares the blog’s card', /<meta property="og:image" content="[^"]*\/og\/blog\.png/.test( plain ) );

	// The title: a long one with no SEO title goes alone; a typed SEO title keeps the brand.
	php( `wp_update_post(['ID' => ${ pictures.post }, 'post_title' => 'Un titolo molto lungo per vedere che cosa succede quando supera la misura']); delete_post_meta(${ pictures.post }, '_frascella_seo_title');` );
	const long = ( ( await text( pictures.url ) ).match( /<title>([^<]*)<\/title>/ ) || [] )[ 1 ] || '';
	php( `update_post_meta(${ pictures.post }, '_frascella_seo_title', 'Titolo corto');` );
	const short = ( ( await text( pictures.url ) ).match( /<title>([^<]*)<\/title>/ ) || [] )[ 1 ] || '';
	check( 'a long title with no SEO title goes without the brand; an SEO title keeps it', ! long.includes( '|' ) && short === 'Titolo corto | frascella.dev', `${ long } · ${ short }` );
} finally {
	php( `$b = ${ phpValue( pictures.before ) }; wp_update_post(['ID' => ${ pictures.post }, 'post_content' => wp_slash($b['content']), 'post_title' => wp_slash($b['title'])]);
		$b['seo'] === '' ? delete_post_meta(${ pictures.post }, '_frascella_seo_title') : update_post_meta(${ pictures.post }, '_frascella_seo_title', wp_slash($b['seo']));
		$b['thumb'] > 0 ? set_post_thumbnail(${ pictures.post }, $b['thumb']) : delete_post_thumbnail(${ pictures.post });
		wp_delete_attachment(${ pictures.cover }, true); wp_delete_attachment(${ pictures.inner }, true);` );
}

// A category's description is the sentence under its title and its meta description; one
// with none says what it holds, in its language, instead of repeating the Home's.
const categories = JSON.parse( php( `$out = [];
	foreach (['it', 'en'] as $lang) {
		foreach (get_terms(['taxonomy' => 'category', 'lang' => $lang, 'hide_empty' => true]) as $t) {
			$out[] = ['lang' => $lang, 'id' => $t->term_id, 'url' => wp_make_link_relative(get_term_link($t)), 'name' => $t->name, 'description' => $t->description];
			break;
		}
	}
	echo json_encode($out);` ) );
for ( const c of categories ) {
	try {
		if ( c.description.trim() !== '' ) {
			const html = await text( c.url );
			const meta = ( html.match( /<meta name="description" content="([^"]*)"/ ) || [] )[ 1 ] || '';
			const lede = ( html.match( /<p class="fd-lede">([^<]*)</ ) || [] )[ 1 ] || '';
			// The same words; WordPress curls the meta's apostrophes (wptexturize), the lede keeps them.
			const flat = ( t ) => t.replace( /&#8217;|&#039;|’/g, "'" ).replace( /&amp;/g, '&' ).trim();
			check( `${ c.url }: its description under the title and in the meta`, flat( meta ) === flat( c.description ) && flat( lede ) === flat( c.description ), `${ meta.slice( 0, 60 ) } · ${ lede.slice( 0, 60 ) }` );
		}
		php( `wp_update_term(${ c.id }, 'category', ['description' => '']);` );
		const description = ( ( await text( c.url ) ).match( /<meta name="description" content="([^"]*)"/ ) || [] )[ 1 ] || '';
		check( `${ c.url }: with no description, one in its language`, description.startsWith( c.lang === 'en' ? 'Articles on ' : 'Gli articoli su ' ) && description.includes( c.name ), description );
	} finally {
		php( `wp_update_term(${ c.id }, 'category', ['description' => wp_slash(${ phpValue( c.description ) })]);` );
	}
}

// The English page of an article shows the English alt of a picture the Italian text described.
const alt = JSON.parse( php( `require_once ABSPATH . 'wp-admin/includes/media.php'; require_once ABSPATH . 'wp-admin/includes/file.php'; require_once ABSPATH . 'wp-admin/includes/image.php';
	$it = 0; foreach (get_posts(['post_type' => 'post', 'name' => 'wordpress-o-sito-su-misura', 'lang' => '', 'numberposts' => -1]) as $one) { if (pll_get_post_language($one->ID) === 'it') { $it = $one->ID; } }
	$en = (int) pll_get_post($it, 'en');
	$im = imagecreatetruecolor(800, 450); $tmp = wp_tempnam('e2e-alt.png'); imagepng($im, $tmp);
	$id = (int) media_handle_sideload(['name' => 'e2e-alt.png', 'tmp_name' => $tmp], 0, 'e2e');
	frascella_set_attachment_alt($id, 'it', 'Quadrato nero di prova'); frascella_set_attachment_alt($id, 'en', 'Black test square');
	$before = get_post_field('post_content', $en);
	$src = wp_get_attachment_image_url($id, 'large');
	wp_update_post(['ID' => $en, 'post_content' => wp_slash("<!-- wp:image {\\"id\\":$id} -->\\n<figure class=\\"wp-block-image\\"><img src=\\"$src\\" alt=\\"Quadrato nero di prova\\" class=\\"wp-image-$id\\"/></figure>\\n<!-- /wp:image -->\\n\\n" . $before)]);
	echo json_encode(['en' => $en, 'id' => $id, 'before' => $before, 'url' => wp_make_link_relative(get_permalink($en))]);` ) );
try {
	const img = ( ( await text( alt.url ) ).match( new RegExp( `<img[^>]*wp-image-${ alt.id }[^>]*>` ) ) || [ '' ] )[ 0 ];
	check( 'an English article shows the English alt of its picture', img.includes( 'alt="Black test square"' ), img.slice( 0, 200 ) );
} finally {
	php( `wp_update_post(['ID' => ${ alt.en }, 'post_content' => wp_slash(${ phpValue( alt.before ) })]); wp_delete_attachment(${ alt.id }, true);` );
}

// What holds the first paint: Elementor's and Polylang's small stylesheets are not links of
// their own, jQuery waits at the end, the text's font is asked for at once, and the
// doodles' paths are written once, in a sprite every doodle finds.
for ( const url of [ '/', '/en/', '/blog/' ] ) {
	const html = await text( url );
	const head = html.slice( 0, html.indexOf( '</head>' ) );
	check( `${ url }: no Polylang stylesheet`, ! /id='pll-[a-z-]+-css'/.test( head ) );
	check( `${ url }: jQuery not in the head`, ! /jquery(\.min)?\.js/.test( head ) );
	check( `${ url }: no Elementor script (the preview keeps them)`, ! /id="(elementor-frontend|elementor-pro-frontend|pro-elements-handlers)-js"/.test( html ), ( html.match( /id="[a-z-]*elementor[a-z-]*-js"/g ) || [] ).join( ' ' ) );
	check( `${ url }: Elementor's small stylesheets in the page`, ! /id='(frascella-elementor|elementor-post-\d+)-css'/.test( head ) && head.includes( 'id="frascella-elementor-inline-css"' ) );
	check( `${ url }: the text's font preloaded`, /<link rel="preload" href="[^"]*\/Archivo-Variable-[^"]*\.woff2" as="font" type="font\/woff2" crossorigin \/>/.test( head ) );
	const ids = new Set( [ ...html.matchAll( /<path id="(fd-p-[0-9a-f]{8})"/g ) ].map( ( m ) => m[ 1 ] ) );
	const uses = [ ...html.matchAll( /<use href="#(fd-p-[0-9a-f]{8})"/g ) ].map( ( m ) => m[ 1 ] );
	check( `${ url }: one doodle sprite, every doodle finds its paths`, ( html.match( /class="fd-doodle-defs"/g ) || [] ).length === 1 && uses.length > 0 && uses.every( ( id ) => ids.has( id ) ), `${ uses.length } uses, ${ ids.size } paths` );
}
finish();
