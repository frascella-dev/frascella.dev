/**
 * WordPress's media library, as a promise: what was chosen ({ id, url, name, mime, width,
 * height }), a list when `multiple`, or null when the dialog is closed.
 */
export function pickMedia( { title, button, type = 'image', multiple = false } ) {
	return new Promise( ( resolve ) => {
		const frame = window.wp?.media?.( { title, button: { text: button }, library: { type }, multiple } );
		if ( ! frame ) {
			resolve( null );
			return;
		}
		let chosen = null;
		frame.on( 'select', () => {
			const all = frame.state().get( 'selection' ).toJSON().map( ( a ) => {
				const size = a.sizes?.medium || a.sizes?.full || a;
				return { id: a.id, url: size.url || a.url, name: a.filename, mime: a.mime, width: a.width, height: a.height };
			} );
			chosen = multiple ? all : all[ 0 ] || null;
		} );
		frame.on( 'close', () => setTimeout( () => resolve( chosen ), 0 ) );
		frame.open();
	} );
}
