/**
 * Accessibility with axe, on every kind of page the site has, on a desktop, a tablet and a
 * phone: WCAG 2.1 AA and best practice, serious and critical violations fail. Then the menu
 * sheet open on a phone, and a question open.
 *
 *   npm run test:a11y
 */
import { chromium } from 'playwright';
import { BASE, audit, finish, php } from './_harness.mjs';

// One page of each kind: the Elementor pages, a case study, the blog, a category, an
// article, the privacy notice, a 404, a 403 (a state forced locally) and the standalone
// maintenance page.
const article = php( "$p = get_page_by_path('wordpress-o-sito-su-misura', OBJECT, 'post'); echo $p ? wp_make_link_relative(get_permalink($p)) : '';" );
// A case study, when one is published (none for now: the cards lead to the live sites).
const project = php( "foreach (get_posts(['post_type' => 'progetto', 'lang' => 'it', 'numberposts' => -1]) as $p) { if (trim(wp_strip_all_tags($p->post_content)) !== '') { echo wp_make_link_relative(get_permalink($p)); break; } }" );
const category = php( "$c = get_category_by_slug('wordpress'); echo $c ? wp_make_link_relative(get_category_link($c)) : '';" );
const urls = [ '/', '/lavori/', project, '/servizi/', '/servizi/siti-web-taranto/', '/blog/', category, article, '/chi-sono/', '/contatti/', '/privacy/', '/not-a-page/', '/?frascella_state=403', '/?frascella_state=maintenance', '/en/', '/en/services/websites-taranto/', '/en/contact/' ].filter( Boolean );

const browser = await chromium.launch();
try {
	for ( const [ width, label ] of [ [ 1440, 'desktop' ], [ 820, 'tablet' ], [ 390, 'phone' ] ] ) {
		const page = await ( await browser.newContext( { viewport: { width, height: 900 }, reducedMotion: 'reduce' } ) ).newPage();
		for ( const url of urls ) {
			await page.goto( BASE + url, { waitUntil: 'networkidle' } );
			await audit( page, `${ url } (${ label })` );
		}
		if ( width < 961 ) {
			await page.goto( BASE + '/', { waitUntil: 'networkidle' } );
			await page.click( '.fd-menu-btn' );
			await page.waitForTimeout( 900 );
			await audit( page, `menu open (${ label })` );
		}
	}
	const page = await ( await browser.newContext( { viewport: { width: 1440, height: 900 }, reducedMotion: 'reduce' } ) ).newPage();
	await page.goto( BASE + '/servizi/', { waitUntil: 'networkidle' } );
	for ( const summary of await page.locator( '.fd-faq summary' ).all() ) {
		await summary.click();
	}
	await audit( page, '/servizi/ with every question open' );
} finally {
	await browser.close();
}
finish();
