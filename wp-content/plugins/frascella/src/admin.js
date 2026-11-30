/**
 * The frascella.dev panel: one view per menu item, chosen by `data-view`. Data comes from
 * `frascella/v1/admin` (inc/admin-rest.php).
 */
import { createRoot } from '@wordpress/element';
import domReady from '@wordpress/dom-ready';

import Lavori from './views/Lavori';
import Dati from './views/Dati';
import './admin.scss';

const VIEWS = { lavori: Lavori, dati: Dati };

domReady( () => {
	const mount = document.getElementById( 'frs-app' );
	if ( mount ) {
		const View = VIEWS[ mount.dataset.view ] || Lavori;
		createRoot( mount ).render( <View /> );
	}
} );
