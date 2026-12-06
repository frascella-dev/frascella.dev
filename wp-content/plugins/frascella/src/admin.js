/**
 * The frascella.dev panel: one view per menu item, chosen by `data-view`. Data comes from
 * `frascella/v1/admin` (inc/admin-rest.php).
 */
import domReady from '@wordpress/dom-ready';
import { mount as bancoMount } from '@frascella-dev/banco-wp-ui-kit';

import Lavori from './views/Lavori';
import Dati from './views/Dati';
import './admin.scss';

const VIEWS = { lavori: Lavori, dati: Dati };

domReady( () => {
	const mount = document.getElementById( 'frs-app' );
	if ( mount ) {
		const View = VIEWS[ mount.dataset.view ] || Lavori;
		bancoMount( mount.id, View, { appClass: false } );
	}
} );
