/**
 * Dati: what the site says about the business, in one place (inc/facts.php). The footer,
 * the contact card, the dynamic tags and the structured data read it from here. One Salva,
 * as in Sevenink's Studio.
 */
import { useEffect, useState } from '@wordpress/element';
import { Button, Notice, TextControl } from '@wordpress/components';

import { api, errorMessage } from '../api';
import { Card, Header, Loading } from '../components';

const common = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };

// The facts in the order of the form, with what each one is for.
const FIELDS = [
	[ 'name', 'Nome', 'Come si firma il sito: il piè di pagina, i dati strutturati. Vuoto: il titolo del sito.', 'text' ],
	[ 'role', 'Ruolo', 'Come lo scrive il sito: «Software engineer».', 'text' ],
	[ 'city', 'Città', '', 'text' ],
	[ 'region', 'Regione', '', 'text' ],
	[ 'country', 'Paese', 'Due lettere: IT.', 'text' ],
	[ 'vat', 'Partita IVA', 'Nel piè di pagina di ogni pagina.', 'text' ],
	[ 'email', 'Email', 'Solo nell’informativa privacy, come indirizzo del titolare: mai stampata nelle pagine. Un indirizzo non valido non viene salvato.', 'email' ],
	[ 'linkedin', 'Profilo LinkedIn', 'L’indirizzo completo, https://…', 'url' ],
	[ 'github', 'Profilo GitHub', 'L’indirizzo completo, https://…', 'url' ],
];

export default function Dati() {
	const [ data, setData ] = useState( null );
	const [ draft, setDraft ] = useState( null );
	const [ notice, setNotice ] = useState( null );
	const [ busy, setBusy ] = useState( false );
	const take = ( res ) => {
		setData( res );
		setDraft( { ...res.facts } );
	};
	useEffect( () => {
		api( '/facts' ).then( take, ( e ) => setNotice( { status: 'error', text: errorMessage( e ) } ) );
	}, [] );

	const dirty = !! data && JSON.stringify( data.facts ) !== JSON.stringify( draft );
	const save = async () => {
		setBusy( true );
		try {
			const res = await api( '/facts', { method: 'POST', data: { facts: draft } } );
			take( res );
			// A value the server could not keep (an email that is not one) comes back empty.
			const dropped = FIELDS.filter( ( [ key ] ) => ( draft[ key ] || '' ).trim() !== '' && ! res.facts[ key ] ).map( ( [ , label ] ) => label );
			setNotice( dropped.length ? { status: 'warning', text: `Salvato, ma non ${ dropped.join( ', ' ) }: il valore non era valido.` } : { status: 'success', text: 'Salvato.' } );
		} catch ( e ) {
			setNotice( { status: 'error', text: errorMessage( e ) } );
		}
		setBusy( false );
	};

	if ( ! draft ) {
		return (
			<div className="banco-app">
				<Header view="dati" title="Dati" />
				{ notice ? <Notice status="error" isDismissible={ false }>{ notice.text }</Notice> : <Loading /> }
			</div>
		);
	}

	return (
		<div className="banco-app">
			<Header view="dati" title="Dati" actions={ <Button variant="primary" onClick={ save } isBusy={ busy } disabled={ busy || ! dirty }>{ dirty ? 'Salva le modifiche' : 'Salvato' }</Button> } />
			{ notice && <Notice status={ notice.status } onRemove={ () => setNotice( null ) } className="banco-notice">{ notice.text }</Notice> }
			<Card title="Chi c’è dietro il sito" subtitle="Quello che il sito dice dell’attività, in un posto solo: il piè di pagina, la scheda dei contatti, i tag dinamici e i dati strutturati lo leggono da qui. Meglio un campo vuoto che un dato inventato: vuoto, il sito lascia fuori quella riga.">
				<div className="banco-fields banco-fields--grid">
					{ FIELDS.map( ( [ key, label, help, type ] ) => (
						<TextControl key={ key } { ...common } type={ type } label={ label } help={ help || undefined } value={ draft[ key ] || '' } placeholder={ key === 'name' ? data.site : '' } onChange={ ( value ) => setDraft( { ...draft, [ key ]: value } ) } />
					) ) }
				</div>
			</Card>
		</div>
	);
}
