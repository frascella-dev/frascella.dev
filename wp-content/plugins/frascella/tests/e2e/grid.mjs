/**
 * The article cards' grids leave no hole (theme wp-blog.css): on the Home («Dal blog», three
 * cards) and the posts page (the featured card and five more), on a tablet, a desktop and a
 * wide screen, every row of cards fills the grid's width, and never more than three share
 * a row.
 *
 *   npm run test:grid
 */
import { chromium } from 'playwright';
import { BASE, check, finish } from './_harness.mjs';

const browser = await chromium.launch();
try {
	for ( const width of [ 1000, 1440, 1728 ] ) {
		const page = await ( await browser.newContext( { viewport: { width, height: 900 }, reducedMotion: 'reduce' } ) ).newPage();
		for ( const url of [ '/', '/blog/' ] ) {
			await page.goto( BASE + url, { waitUntil: 'networkidle' } );
			// Each row: the cards' widths and gaps against the grid's own width.
			const rows = await page.$eval( '.fd-posts', ( grid ) => {
				const gap = parseFloat( getComputedStyle( grid ).columnGap );
				const byTop = {};
				for ( const card of grid.querySelectorAll( ':scope > .fd-post' ) ) {
					const box = card.getBoundingClientRect();
					( byTop[ Math.round( box.top ) ] ??= [] ).push( box.width );
				}
				return Object.values( byTop ).map( ( widths ) => ( {
					cards: widths.length,
					hole: Math.round( grid.clientWidth - widths.reduce( ( a, b ) => a + b, 0 ) - gap * ( widths.length - 1 ) ),
				} ) );
			} );
			const bad = rows.filter( ( row ) => Math.abs( row.hole ) > 1 || row.cards > 3 );
			check( `${ url } at ${ width }px: ${ rows.map( ( row ) => row.cards ).join( '+' ) } cards, no row with a hole`, rows.length > 0 && bad.length === 0, JSON.stringify( bad ) );
		}
		await page.close();
	}
} finally {
	await browser.close();
}
finish();
