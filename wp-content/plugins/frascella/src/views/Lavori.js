/**
 * Lavori: the projects, in the order the site shows them, and each project's page.
 *
 * The list is the order of the Home and of the Lavori page: drag a row, or use the arrows.
 * A project opens on its own page (#progetto-<id>), with sections on the side and one Salva,
 * as the settings of the workspace's other panels: what every language shares, each
 * language's words, the case study's facts, the pictures, the search engines.
 *
 * The case study's text is the project's content, written in the block editor: with a
 * text the project is a case study (its own page); with none, a card that leads to the
 * site. The same fields are what an assistant writes through Concierge (inc/concierge.php).
 */
import { useEffect, useState } from '@wordpress/element';
import { Button, CheckboxControl, Notice, SearchControl, TextControl, TextareaControl, ToggleControl } from '@wordpress/components';
import { Modal, SelectField } from '@frascella-dev/banco-wp-ui-kit';

import { api, config, errorMessage } from '../api';
import { Card, Empty, Header, LangPills, ListField, Loading, Pager } from '../components';
import { pickMedia } from '../media';

const common = { __nextHasNoMarginBottom: true, __next40pxDefaultSize: true };
const PER_PAGE = 50;

/** The project open in the address: #progetto-<id>. */
const openFromHash = () => Number( ( window.location.hash.match( /^#progetto-(\d+)/ ) || [] )[ 1 ] || 0 );

export default function Lavori() {
	const [ open, setOpenState ] = useState( openFromHash );
	const setOpen = ( id ) => {
		window.history.pushState( {}, '', id ? `#progetto-${ id }` : window.location.pathname + window.location.search );
		setOpenState( id );
	};
	useEffect( () => {
		const back = () => setOpenState( openFromHash() );
		window.addEventListener( 'popstate', back );
		return () => window.removeEventListener( 'popstate', back );
	}, [] );

	return open ? <Project id={ open } onBack={ () => setOpen( 0 ) } /> : <List onOpen={ setOpen } />;
}

/* The list ------------------------------------------------------------------------------ */

function List( { onOpen } ) {
	const [ search, setSearch ] = useState( '' );
	const [ page, setPage ] = useState( 1 );
	const [ list, setList ] = useState( null );
	const [ error, setError ] = useState( '' );
	const [ busy, setBusy ] = useState( false );
	const [ creating, setCreating ] = useState( false );
	const [ drag, setDrag ] = useState( null );
	const [ over, setOver ] = useState( null );
	const [ version, setVersion ] = useState( 0 );

	useEffect( () => {
		const params = new URLSearchParams( { page, per_page: PER_PAGE, ...( search ? { search } : {} ) } );
		const timer = setTimeout( () => {
			api( `/projects?${ params }` ).then( ( res ) => {
				setList( res );
				setError( '' );
			}, ( e ) => setError( errorMessage( e ) ) );
		}, search ? 250 : 0 );
		return () => clearTimeout( timer );
	}, [ search, page, version ] );

	const place = async ( id, position ) => {
		setBusy( true );
		try {
			await api( `/projects/${ id }/place`, { method: 'POST', data: { position } } );
			setVersion( ( v ) => v + 1 );
		} catch ( e ) {
			setError( errorMessage( e ) );
		}
		setBusy( false );
	};
	const drop = ( position ) => ( e ) => {
		e.preventDefault();
		const id = drag?.id || Number( e.dataTransfer.getData( 'text/plain' ) );
		setDrag( null );
		setOver( null );
		if ( id && drag?.position !== position ) {
			place( id, position );
		}
	};
	// Moving makes sense on the whole list only: not while a search hides some.
	const sortable = ! search;

	return (
		<div className="banco-app">
			<Header view="lavori" title="Lavori" actions={ <Button variant="primary" onClick={ () => setCreating( true ) }>Nuovo progetto</Button> } />
			{ error && <Notice status="error" onRemove={ () => setError( '' ) } className="banco-notice">{ error }</Notice> }
			{ ! list ? (
				<Loading />
			) : (
				<>
					{ list.all > 8 && (
						<div className="frs-listbar">
							<SearchControl __nextHasNoMarginBottom label="Cerca un progetto" placeholder="Cerca per nome" value={ search } onChange={ ( v ) => { setSearch( v ); setPage( 1 ); } } />
						</div>
					) }
					{ list.items.length === 0 ? (
						<Card><Empty title={ search ? 'Nessun progetto con questo nome' : 'Nessun progetto' }>{ search ? 'Prova con un’altra parola.' : 'Aggiungi il primo con «Nuovo progetto».' }</Empty></Card>
					) : (
						<Card
							title="Nell’ordine del sito"
							subtitle="Così li mostrano la Home e la pagina Lavori, in ogni lingua. Trascina una riga per cambiarne il posto, o usa le frecce."
							flush
							className={ busy ? 'is-busy' : '' }
							actions={ <span className="frs-muted">{ list.all === 1 ? '1 progetto' : `${ list.all } progetti` }</span> }
						>
							<ol className={ 'frs-showcase' + ( sortable ? ' is-sortable' : '' ) }>
								{ list.items.map( ( p ) => (
									<li
										key={ p.id }
										draggable={ sortable }
										onDragStart={ sortable ? ( e ) => { e.dataTransfer.effectAllowed = 'move'; e.dataTransfer.setData( 'text/plain', String( p.id ) ); setDrag( { id: p.id, position: p.position } ); } : undefined }
										onDragEnd={ () => { setDrag( null ); setOver( null ); } }
										onDragOver={ sortable ? ( e ) => { e.preventDefault(); setOver( p.id ); } : undefined }
										onDrop={ sortable ? drop( p.position ) : undefined }
										className={ ( drag?.id === p.id ? 'is-dragging' : '' ) + ( over === p.id && drag?.id !== p.id ? ' is-over' : '' ) }
									>
										{ sortable && <span className="frs-handle" aria-hidden="true">⋮⋮</span> }
										<span className="frs-showcase__n">{ p.position }</span>
										{ p.image ? <img src={ p.image.url } alt="" /> : <span className="frs-showcase__noimg" /> }
										<span className="frs-showcase__title">
											<button type="button" className="frs-link" onClick={ () => onOpen( p.id ) }>{ p.title }</button>
											<span className="frs-project-row__kind">{ p.kind || '—' }</span>
										</span>
										<Leads project={ p } />
										{ list.languages.length > 1 && <LangPills languages={ list.languages } have={ Object.fromEntries( Object.entries( p.languages ).filter( ( [ , v ] ) => v ) ) } /> }
										{ sortable && (
											<span className="frs-order">
												<Button size="small" icon="arrow-up-alt2" label={ `Sposta su «${ p.title }»` } disabled={ busy || p.position === 1 } onClick={ () => place( p.id, p.position - 1 ) } />
												<Button size="small" icon="arrow-down-alt2" label={ `Sposta giù «${ p.title }»` } disabled={ busy || p.position === list.all } onClick={ () => place( p.id, p.position + 1 ) } />
											</span>
										) }
									</li>
								) ) }
							</ol>
							{ list.pages > 1 && <div className="frs-pad"><Pager page={ list.page } pages={ list.pages } onChange={ setPage } /></div> }
						</Card>
					) }
					<p className="banco-hint">
						Un progetto con il testo è un caso studio, con la sua pagina; senza, è una card che porta al sito.
						{ config.concierge && ' Gli stessi campi li può scrivere un assistente collegato con Concierge.' }
					</p>
				</>
			) }
			{ creating && <Create onClose={ () => setCreating( false ) } onDone={ ( p ) => { setCreating( false ); onOpen( p.id ); } } /> }
		</div>
	);
}

/** Where a project's card leads, and whether it is out yet. */
function Leads( { project: p } ) {
	return (
		<span className="frs-chips">
			{ p.status !== 'publish' && <span className="banco-badge is-draft">Bozza</span> }
			{ p.case ? <span className="banco-badge is-sent">Caso studio</span> : p.site ? <span className="banco-badge">Porta al sito</span> : <span className="banco-badge is-cancelled">Senza link</span> }
			{ p.live === 'wip' && <span className="banco-badge is-sending">In sviluppo</span> }
		</span>
	);
}

function Create( { onClose, onDone } ) {
	const [ title, setTitle ] = useState( '' );
	const [ busy, setBusy ] = useState( false );
	const [ error, setError ] = useState( '' );
	const create = async () => {
		setBusy( true );
		try {
			onDone( await api( '/projects', { method: 'POST', data: { title } } ) );
		} catch ( e ) {
			setError( errorMessage( e ) );
			setBusy( false );
		}
	};
	return (
		<Modal title="Nuovo progetto" onRequestClose={ onClose } size="medium">
			{ error && <Notice status="error" onRemove={ () => setError( '' ) }>{ error }</Notice> }
			<div className="banco-fields">
				<TextControl { ...common } label="Nome del progetto" value={ title } onChange={ setTitle } />
				<p className="banco-hint">Nasce come bozza in italiano, in fondo alla lista: lo pubblichi quando ha le sue parole e la sua immagine.</p>
			</div>
			<div className="banco-modal-actions">
				<Button variant="tertiary" onClick={ onClose }>Annulla</Button>
				<Button variant="primary" isBusy={ busy } disabled={ busy || ! title.trim() } onClick={ create }>Crea</Button>
			</div>
		</Modal>
	);
}

/* A project ----------------------------------------------------------------------------- */

const SECTIONS = [
	[ 'progetto', 'Progetto' ],
	[ 'testi', 'Testi' ],
	[ 'caso', 'Caso studio' ],
	[ 'immagini', 'Immagini e video' ],
	[ 'seo', 'Motori di ricerca' ],
];
const EMPTY_FIELDS = { kind: '', status_label: '', tags: '', client: '', role: '', callout: '', done: [], results: [], gallery: [], bar: '', shot: '', coming: '' };

/** The panel's copy of a project: what it edits and compares, and what it sends. */
/** Every picture's alt text, by id: the card's screenshot, the cover, each gallery's. */
function altsOf( project ) {
	const out = {};
	const take = ( m ) => {
		if ( m?.id && m.alt ) {
			out[ m.id ] = { ...m.alt };
		}
	};
	take( project.image );
	take( project.cover );
	Object.values( project.languages ).forEach( ( w ) => ( w?.fields.gallery || [] ).forEach( ( g ) => take( g.image ) ) );
	return out;
}

function toDraft( project, languages ) {
	return {
		alts: altsOf( project ),
		status: project.status,
		image: project.image,
		cover: project.cover,
		video: project.video,
		shared: { ...project.shared },
		kinds: [ ...project.kinds ],
		languages: Object.fromEntries( languages.map( ( l ) => {
			const w = project.languages[ l ];
			return [ l, {
				title: w?.title || '',
				excerpt: w?.excerpt || '',
				slug: w?.slug || '',
				fields: { ...EMPTY_FIELDS, ...( w?.fields || {} ) },
				seo: { title: w?.seo.title || '', description: w?.seo.description || '' },
			} ];
		} ) ),
	};
}

/** Only what changed, in the shape PATCH takes. */
function toPatch( before, draft ) {
	const same = ( a, b ) => JSON.stringify( a ) === JSON.stringify( b );
	const out = {};
	if ( before.status !== draft.status ) {
		out.status = draft.status;
	}
	if ( ! same( before.image, draft.image ) ) {
		out.image = draft.image?.id || 0;
	}
	if ( ! same( before.cover, draft.cover ) ) {
		out.cover = draft.cover?.id || 0;
	}
	if ( ! same( before.video, draft.video ) ) {
		out.video = draft.video.map( ( v ) => v.id );
	}
	if ( ! same( before.shared, draft.shared ) ) {
		out.shared = draft.shared;
	}
	if ( ! same( before.kinds, draft.kinds ) ) {
		out.kinds = draft.kinds;
	}
	const alts = Object.fromEntries( Object.entries( draft.alts ).filter( ( [ id, a ] ) => ! same( before.alts[ id ], a ) ) );
	if ( Object.keys( alts ).length ) {
		out.alts = alts;
	}
	const languages = {};
	Object.entries( draft.languages ).forEach( ( [ l, w ] ) => {
		if ( ! same( before.languages[ l ], w ) ) {
			languages[ l ] = { ...w, fields: { ...w.fields, gallery: w.fields.gallery.map( ( g ) => ( { bar: g.bar, image: g.image?.id || 0, placeholder: g.placeholder } ) ) } };
		}
	} );
	if ( Object.keys( languages ).length ) {
		out.languages = languages;
	}
	return out;
}

function Project( { id, onBack } ) {
	const [ res, setRes ] = useState( null );
	const [ before, setBefore ] = useState( null );
	const [ draft, setDraft ] = useState( null );
	const [ notice, setNotice ] = useState( null );
	const [ busy, setBusy ] = useState( false );
	const [ section, setSection ] = useState( 'progetto' );
	const [ lang, setLang ] = useState( config.languages?.[ 0 ] || 'it' );

	const take = ( project, languages ) => {
		const d = toDraft( project, languages );
		setBefore( d );
		setDraft( JSON.parse( JSON.stringify( d ) ) );
	};
	useEffect( () => {
		api( `/projects/${ id }` ).then( ( r ) => {
			setRes( r );
			take( r.project, r.languages );
		}, ( e ) => setNotice( { status: 'error', text: errorMessage( e ) } ) );
	}, [ id ] );

	if ( ! draft ) {
		return (
			<div className="banco-app">
				<Header view="lavori" title="Lavori" />
				<p className="banco-back"><Button variant="link" onClick={ onBack }>← Tutti i lavori</Button></p>
				{ notice ? <Notice status="error" isDismissible={ false }>{ notice.text }</Notice> : <Loading /> }
			</div>
		);
	}

	const { project, languages, kinds } = res;
	const main = languages[ 0 ];
	const words = draft.languages[ lang ];
	const has = ( l ) => !! project.languages[ l ];
	const patch = toPatch( before, draft );
	const dirty = Object.keys( patch ).length > 0;
	const set = ( p ) => setDraft( { ...draft, ...p } );
	const setShared = ( key ) => ( value ) => set( { shared: { ...draft.shared, [ key ]: value } } );
	const setWords = ( p ) => set( { languages: { ...draft.languages, [ lang ]: { ...words, ...p } } } );
	const setField = ( key ) => ( value ) => setWords( { fields: { ...words.fields, [ key ]: value } } );
	const hint = ( key ) => ( lang !== main ? draft.languages[ main ].fields[ key ] : '' );
	// A picture's alt text is on the picture: only for one the project already has (saved).
	const altFor = ( image ) => ( image?.id && before.alts[ image.id ] ? draft.alts[ image.id ] : null );
	const setAlt = ( id, l, text ) => set( { alts: { ...draft.alts, [ id ]: { ...draft.alts[ id ], [ l ]: text } } } );

	const save = async () => {
		setBusy( true );
		try {
			const project2 = await api( `/projects/${ id }`, { method: 'PATCH', data: patch } );
			setRes( { ...res, project: project2 } );
			take( project2, languages );
			setNotice( { status: 'success', text: 'Salvato.' } );
		} catch ( e ) {
			setNotice( { status: 'error', text: errorMessage( e ) } );
		}
		setBusy( false );
	};
	const remove = async () => {
		// eslint-disable-next-line no-alert
		if ( window.confirm( `Mandare «${ before.languages[ main ].title }» nel cestino, in ogni lingua?` ) ) {
			try {
				await api( `/projects/${ id }`, { method: 'DELETE' } );
				onBack();
			} catch ( e ) {
				setNotice( { status: 'error', text: errorMessage( e ) } );
			}
		}
	};
	const back = () => {
		// eslint-disable-next-line no-alert
		if ( ! dirty || window.confirm( 'Ci sono modifiche non salvate. Tornare alla lista senza salvarle?' ) ) {
			onBack();
		}
	};
	const live = project.languages[ main ]?.status === 'publish' ? project.languages[ main ].link : '';

	const langTabs = languages.length > 1 && (
		<div className="banco-filters" role="tablist" aria-label="Lingua">
			{ languages.map( ( l ) => (
				<button key={ l } type="button" role="tab" aria-selected={ lang === l } className={ 'banco-filter' + ( lang === l ? ' is-active' : '' ) } onClick={ () => setLang( l ) }>
					{ l.toUpperCase() }
					{ ! has( l ) && <span className="banco-filter__count">da tradurre</span> }
				</button>
			) ) }
		</div>
	);
	const missing = ! has( lang ) && (
		<Notice status="info" isDismissible={ false }>
			{ `Non c’è ancora la versione ${ lang.toUpperCase() }: scrivi almeno il nome (in Testi) e salva, e nasce come bozza, con le immagini, l’indirizzo e le tipologie dell’italiano.` }
		</Notice>
	);

	return (
		<div className="banco-app">
			<Header
				view="lavori"
				title={ before.languages[ main ].title || 'Progetto' }
				actions={ <Button variant="primary" onClick={ save } isBusy={ busy } disabled={ busy || ! dirty }>{ dirty ? 'Salva le modifiche' : 'Salvato' }</Button> }
			/>
			{ notice && <Notice status={ notice.status } onRemove={ () => setNotice( null ) } className="banco-notice">{ notice.text }</Notice> }
			<p className="banco-back">
				<Button variant="link" onClick={ back }>← Tutti i lavori</Button>
				<span className="frs-muted">{ `${ project.position }° di ${ project.total } nella lista` }</span>
			</p>
			<div className="banco-settings">
				<nav className="banco-side" aria-label="Sezioni del progetto">
					{ SECTIONS.map( ( [ key, label ] ) => (
						<button key={ key } type="button" className={ 'banco-side__item' + ( section === key ? ' is-active' : '' ) } aria-current={ section === key ? 'true' : undefined } onClick={ () => setSection( key ) }>{ label }</button>
					) ) }
				</nav>
				<div className="banco-settings__main">
					{ section === 'progetto' && (
						<Card title="Uguale in ogni lingua" subtitle="Lo stato, l’indirizzo, l’anno, lo stack e le tipologie valgono per tutte le versioni del progetto: si cambiano qui una volta.">
							<div className="banco-fields banco-fields--grid">
								<ToggleControl __nextHasNoMarginBottom label="Pubblicato" checked={ draft.status === 'publish' } onChange={ ( on ) => set( { status: on ? 'publish' : 'draft' } ) } help="In bozza non compare sul sito, in nessuna lingua." />
								<SelectField { ...common } label="Stato del progetto" value={ draft.shared.status || 'online' } onChange={ setShared( 'status' ) } options={ [ { value: 'online', label: 'Online (il punto che pulsa)' }, { value: 'wip', label: 'In sviluppo (il punto vuoto)' } ] } />
								<TextControl { ...common } type="url" label="Indirizzo del sito o del prodotto" value={ draft.shared.url || '' } placeholder="https://" onChange={ setShared( 'url' ) } help="Dove porta la card quando non c’è un caso studio." />
								<TextControl { ...common } label="Anno" value={ draft.shared.year || '' } onChange={ setShared( 'year' ) } />
								<TextControl { ...common } label="Stack" value={ draft.shared.stack || '' } placeholder="WordPress · Elementor" onChange={ setShared( 'stack' ) } />
								<SelectField { ...common } label="Fondo della card in Home" value={ draft.shared.ground || '' } onChange={ setShared( 'ground' ) } options={ [ { value: '', label: 'A turno (Sand, Ink, Ultramarine)' }, { value: 'sand', label: 'Sand' }, { value: 'ink', label: 'Ink' }, { value: 'ultra', label: 'Ultramarine' } ] } />
							</div>
							<fieldset className="banco-checklist">
								<legend>Tipologie</legend>
								{ kinds.map( ( k ) => (
									<CheckboxControl key={ k.id } __nextHasNoMarginBottom label={ k.names[ main ] + ( languages.length > 1 ? ` · ${ languages.slice( 1 ).map( ( l ) => k.names[ l ] || '—' ).join( ' · ' ) }` : '' ) } checked={ draft.kinds.includes( k.id ) } onChange={ ( on ) => set( { kinds: on ? [ ...draft.kinds, k.id ] : draft.kinds.filter( ( x ) => x !== k.id ) } ) } />
								) ) }
								<p className="banco-hint">Sono i filtri della pagina Lavori. <a href={ res.kindsUrl }>Aggiungi o rinomina una tipologia</a>.</p>
							</fieldset>
						</Card>
					) }

					{ section === 'testi' && (
						<Card title="Le parole della card e della testata" subtitle={ lang === main ? 'Cosa dice il progetto, nella lingua scelta.' : 'Vuoto, un campo mostra in grigio il testo italiano: scrivi la traduzione.' } actions={ langTabs }>
							{ missing }
							<div className="banco-fields">
								<TextControl { ...common } label="Nome" value={ words.title } placeholder={ lang !== main ? draft.languages[ main ].title : '' } onChange={ ( title ) => setWords( { title } ) } />
								<TextareaControl __nextHasNoMarginBottom label="La frase sotto il nome" rows={ 2 } value={ words.excerpt } placeholder={ lang !== main ? draft.languages[ main ].excerpt : '' } onChange={ ( excerpt ) => setWords( { excerpt } ) } help="<u>una parola</u> la sottolinea, disegnata a mano." />
								<TextControl { ...common } label="Una riga sotto il nome" value={ words.fields.kind } placeholder={ hint( 'kind' ) || 'Sito web e SEO locale — Studio, Taranto' } onChange={ setField( 'kind' ) } />
								<div className="banco-fields banco-fields--grid">
									<TextControl { ...common } label="Tag" value={ words.fields.tags } placeholder={ hint( 'tags' ) || 'Design, Sviluppo, SEO locale' } onChange={ setField( 'tags' ) } help="Separati da virgole." />
									<TextControl { ...common } label="Lo stato, come si legge" value={ words.fields.status_label } placeholder={ hint( 'status_label' ) || ( draft.shared.status === 'wip' ? 'In sviluppo' : 'Online' ) } onChange={ setField( 'status_label' ) } help="Vuoto: la parola del sito per lo stato." />
									<TextControl { ...common } label="Indirizzo nella barra dello screenshot" value={ words.fields.bar } placeholder={ hint( 'bar' ) || 'il dominio del sito' } onChange={ setField( 'bar' ) } />
									<TextControl { ...common } label="Senza immagine: cosa mostrerà" value={ words.fields.shot } placeholder={ hint( 'shot' ) || '[ Fotogramma del video ]' } onChange={ setField( 'shot' ) } />
								</div>
								<TextControl { ...common } label="Senza caso studio: la nota al suo posto" value={ words.fields.coming } placeholder={ hint( 'coming' ) || 'Progetto in arrivo' } onChange={ setField( 'coming' ) } />
								{ has( lang ) && <TextControl { ...common } label="Slug" value={ words.slug } onChange={ ( slug ) => setWords( { slug } ) } help="L’ultima parte dell’indirizzo della sua pagina." /> }
							</div>
						</Card>
					) }

					{ section === 'caso' && (
						<>
							<Card title="Il testo" subtitle="Il testo del caso studio («01 Contesto») si scrive nell’editor a blocchi. Con il testo il progetto ha la sua pagina, indicizzata; senza, è solo una card." actions={ langTabs }>
								{ missing }
								{ has( lang ) && (
									<div className="frs-case">
										{ project.languages[ lang ].case ? <span className="banco-badge is-sent">Caso studio · { project.languages[ lang ].words } parole</span> : <span className="banco-badge is-cancelled">Nessun testo: solo la card</span> }
										<Button variant="secondary" href={ project.languages[ lang ].edit }>{ project.languages[ lang ].case ? 'Modifica il testo' : 'Scrivi il testo' }</Button>
									</div>
								) }
							</Card>
							<Card title="I fatti del caso studio" subtitle={ lang === main ? 'Nella testata e nelle sezioni del caso studio. Un risultato ancora da misurare resta tra [parentesi quadre]: la pagina dice che il dato arriverà.' : 'Vuoto, un campo mostra in grigio il testo italiano.' } actions={ lang !== main && has( lang ) && ! words.fields.done.length && ! words.fields.results.length && ! words.fields.gallery.length && (
								<Button variant="secondary" size="small" onClick={ () => setWords( { fields: { ...words.fields, done: [ ...draft.languages[ main ].fields.done ], results: draft.languages[ main ].fields.results.map( ( r ) => ( { ...r } ) ), gallery: draft.languages[ main ].fields.gallery.map( ( g ) => ( { ...g } ) ) } } ) }>Parti dall’italiano</Button>
							) }>
								<div className="banco-fields">
									<div className="banco-fields banco-fields--grid">
										<TextControl { ...common } label="Cliente" value={ words.fields.client } placeholder={ hint( 'client' ) } onChange={ setField( 'client' ) } />
										<TextControl { ...common } label="Ruolo" value={ words.fields.role } placeholder={ hint( 'role' ) || 'Design, sviluppo, SEO tecnico' } onChange={ setField( 'role' ) } />
									</div>
									<TextareaControl __nextHasNoMarginBottom label="In una riga" rows={ 2 } value={ words.fields.callout } placeholder={ hint( 'callout' ) } onChange={ setField( 'callout' ) } help="Il progetto in una frase, accanto al testo." />
									<ListField label="Cosa ho fatto" values={ words.fields.done } onChange={ setField( 'done' ) } add="Aggiungi una voce" help="Una voce per riga: ognuna ha la sua spunta." />
									<Results values={ words.fields.results } onChange={ setField( 'results' ) } />
									<Gallery values={ words.fields.gallery } onChange={ setField( 'gallery' ) } lang={ lang } altFor={ altFor } onAlt={ setAlt } />
								</div>
							</Card>
						</>
					) }

					{ section === 'immagini' && (
						<Card title="Uguali in ogni lingua" subtitle="Lo screenshot della card, la copertina del caso studio e il video che ci gira sopra. Il testo alternativo dice cosa si vede, per chi non lo vede e per la ricerca per immagini: «La home di seveninktattoo.it, …».">
							<div className="frs-media-grid">
								<MediaSlot label="Screenshot della card" help="Sulla card in Home e in Lavori; su telefono prende il posto della copertina." value={ draft.image } onChange={ ( image ) => set( { image } ) } languages={ languages } alts={ altFor( draft.image ) } onAlt={ setAlt } />
								<MediaSlot label="Copertina del caso studio" help="Larga (16:7), l’home del sito in una cornice da schermo. Vuota: lo screenshot della card." value={ draft.cover } onChange={ ( cover ) => set( { cover } ) } languages={ languages } alts={ altFor( draft.cover ) } onAlt={ setAlt } />
							</div>
							<Videos values={ draft.video } onChange={ ( video ) => set( { video } ) } />
						</Card>
					) }

					{ section === 'seo' && (
						<Card title="Nei risultati di ricerca" subtitle="Vale solo per un caso studio: senza testo la pagina del progetto resta fuori dai motori di ricerca." actions={ langTabs }>
							{ missing }
							{ has( lang ) && (
								<div className="banco-fields">
									<TextControl { ...common } label="Titolo" value={ words.seo.title } placeholder={ words.title } onChange={ ( title ) => setWords( { seo: { ...words.seo, title } } ) } help={ `Si legge: «${ words.seo.title || words.title } | frascella.dev». Vuoto: il nome del progetto.` } />
									<TextareaControl __nextHasNoMarginBottom label="Descrizione" rows={ 3 } value={ words.seo.description } placeholder={ words.excerpt.replace( /<\/?u>/g, '' ) } onChange={ ( description ) => setWords( { seo: { ...words.seo, description } } ) } help={ `${ words.seo.description.length } caratteri: tra 120 e 160 è la misura giusta. Vuota: la frase sotto il nome.` } />
								</div>
							) }
						</Card>
					) }

					<div className="banco-modal-actions frs-modal-actions--wrap">
						<span className="frs-stack is-row">
							{ live && <Button variant="link" href={ live } target="_blank">Vedi sul sito</Button> }
							{ has( main ) && <Button variant="link" href={ project.languages[ main ].edit }>Apri nell’editor di WordPress</Button> }
							<Button variant="link" isDestructive onClick={ remove }>Nel cestino</Button>
						</span>
					</div>
				</div>
			</div>
		</div>
	);
}

/** The results: «value | label», one row each. */
function Results( { values, onChange } ) {
	const list = values || [];
	const setRow = ( i, p ) => onChange( list.map( ( r, j ) => ( j === i ? { ...r, ...p } : r ) ) );
	return (
		<fieldset className="frs-listfield">
			<legend>Risultati</legend>
			{ list.map( ( r, i ) => (
				<div key={ i } className="frs-listfield__row frs-result">
					<TextControl { ...common } label={ `Risultato ${ i + 1 }: il valore` } hideLabelFromVision value={ r.value } placeholder="[+00%]" onChange={ ( value ) => setRow( i, { value } ) } />
					<TextControl { ...common } label={ `Risultato ${ i + 1 }: cosa misura` } hideLabelFromVision value={ r.label } placeholder="clic da Google, primi tre mesi" onChange={ ( label ) => setRow( i, { label } ) } />
					<Button size="small" icon="trash" isDestructive label={ `Togli il risultato ${ i + 1 }` } onClick={ () => onChange( list.filter( ( _, j ) => j !== i ) ) } />
				</div>
			) ) }
			<Button variant="secondary" size="small" icon="plus" onClick={ () => onChange( [ ...list, { value: '', label: '' } ] ) }>Aggiungi un risultato</Button>
			<p className="banco-hint">Un valore e cosa misura. Mai un numero inventato: finché non c’è, resta tra [parentesi quadre].</p>
		</fieldset>
	);
}

/** The gallery: pictures (or placeholders), each optionally in a browser bar with an address. */
function Gallery( { values, onChange, lang, altFor, onAlt } ) {
	const list = values || [];
	const setRow = ( i, p ) => onChange( list.map( ( g, j ) => ( j === i ? { ...g, ...p } : g ) ) );
	const move = ( i, d ) => {
		const next = [ ...list ];
		[ next[ i ], next[ i + d ] ] = [ next[ i + d ], next[ i ] ];
		onChange( next );
	};
	const add = () => pickMedia( { title: 'Immagini della galleria', button: 'Aggiungi alla galleria', multiple: true } ).then( ( picked ) => picked && picked.length && onChange( [ ...list, ...picked.map( ( image ) => ( { bar: '', image, placeholder: '' } ) ) ] ) );
	return (
		<fieldset className="frs-listfield">
			<legend>Galleria</legend>
			{ list.map( ( g, i ) => (
				<div key={ i } className="frs-gallery__row">
					{ g.image ? <img src={ g.image.url } alt="" /> : <span className="frs-showcase__noimg" /> }
					<div className="frs-gallery__fields">
						{ g.image ? <span className="frs-muted">{ g.image.name }</span> : <TextControl { ...common } label={ `Immagine ${ i + 1 }: segnaposto` } value={ g.placeholder } placeholder="[ Screenshot della pagina Opere ]" onChange={ ( placeholder ) => setRow( i, { placeholder } ) } /> }
						{ g.image && ( altFor( g.image ) ? (
							<TextControl { ...common } label={ `Immagine ${ i + 1 }: testo alternativo (${ lang.toUpperCase() })` } value={ altFor( g.image )[ lang ] || '' } onChange={ ( text ) => onAlt( g.image.id, lang, text ) } />
						) : <span className="banco-hint">Salva, poi scrivi il suo testo alternativo.</span> ) }
						<TextControl { ...common } label={ `Immagine ${ i + 1 }: indirizzo nella barra` } value={ g.bar } placeholder="vuoto: senza barra (un telefono)" onChange={ ( bar ) => setRow( i, { bar } ) } />
					</div>
					<span className="frs-order">
						<Button size="small" icon="arrow-up-alt2" label={ `Sposta su l’immagine ${ i + 1 }` } disabled={ i === 0 } onClick={ () => move( i, -1 ) } />
						<Button size="small" icon="arrow-down-alt2" label={ `Sposta giù l’immagine ${ i + 1 }` } disabled={ i === list.length - 1 } onClick={ () => move( i, 1 ) } />
						<Button size="small" icon="format-image" label={ `Cambia l’immagine ${ i + 1 }` } onClick={ () => pickMedia( { title: 'Immagine della galleria', button: 'Usa questa' } ).then( ( image ) => image && setRow( i, { image, placeholder: '' } ) ) } />
						<Button size="small" icon="trash" isDestructive label={ `Togli l’immagine ${ i + 1 }` } onClick={ () => onChange( list.filter( ( _, j ) => j !== i ) ) } />
					</span>
				</div>
			) ) }
			<span className="frs-stack is-row">
				<Button variant="secondary" size="small" icon="plus" onClick={ add }>Aggiungi immagini</Button>
				<Button variant="tertiary" size="small" onClick={ () => onChange( [ ...list, { bar: '', image: null, placeholder: '[ ]' } ] ) }>Aggiungi un segnaposto</Button>
			</span>
			<p className="banco-hint">Con un indirizzo, l’immagine è in una finestra del browser; senza, è uno schermo di telefono.</p>
		</fieldset>
	);
}

/** One picture from the media library. */
function MediaSlot( { label, help, value, onChange, languages, alts, onAlt } ) {
	return (
		<div className="frs-media-slot">
			<span className="frs-media-slot__label">{ label }</span>
			{ value ? <img src={ value.url } alt="" /> : <div className="frs-media-slot__empty">Nessuna immagine</div> }
			<span className="frs-stack is-row">
				<Button variant="secondary" size="small" onClick={ () => pickMedia( { title: label, button: 'Usa questa immagine' } ).then( ( img ) => img && onChange( img ) ) }>{ value ? 'Cambia' : 'Scegli' }</Button>
				{ value && <Button variant="tertiary" size="small" isDestructive onClick={ () => onChange( null ) }>Togli</Button> }
			</span>
			{ value && <span className="frs-muted">{ `${ value.name } · ${ value.width } × ${ value.height } px` }</span> }
			<p className="banco-hint">{ help }</p>
			{ value && ( alts ? languages.map( ( l ) => (
				<TextControl key={ l } { ...common } label={ `Testo alternativo (${ l.toUpperCase() })` } value={ alts[ l ] || '' } onChange={ ( text ) => onAlt( value.id, l, text ) } />
			) ) : <p className="banco-hint">Salva, poi scrivi il suo testo alternativo.</p> ) }
		</div>
	);
}

/** The loop on the cover: video files, WebM first, then MP4. */
function Videos( { values, onChange } ) {
	const list = values || [];
	const add = () => pickMedia( { title: 'Il video in loop', button: 'Usa questi video', type: 'video', multiple: true } ).then( ( picked ) => {
		if ( picked && picked.length ) {
			const all = [ ...list, ...picked.filter( ( v ) => ! list.some( ( x ) => x.id === v.id ) ) ];
			// WebM first: the browser takes the first one it can play.
			onChange( [ ...all.filter( ( v ) => v.mime === 'video/webm' ), ...all.filter( ( v ) => v.mime !== 'video/webm' ) ] );
		}
	} );
	return (
		<fieldset className="frs-listfield">
			<legend>Video in loop sulla copertina</legend>
			{ list.length === 0 && <p className="frs-muted">Nessun video: la copertina resta ferma.</p> }
			{ list.map( ( v, i ) => (
				<div key={ v.id } className="frs-listfield__row">
					<span className="frs-video">{ v.name }<span className="frs-muted"> · { v.mime }</span></span>
					<Button size="small" icon="trash" isDestructive label={ `Togli ${ v.name }` } onClick={ () => onChange( list.filter( ( _, j ) => j !== i ) ) } />
				</div>
			) ) }
			<Button variant="secondary" size="small" icon="plus" onClick={ add }>Aggiungi un video</Button>
			<p className="banco-hint">Muto, pochi secondi, della forma della copertina: WebM e, per Safari, MP4. Gira solo quando è sullo schermo, mai con il movimento ridotto o il risparmio dati.</p>
		</fieldset>
	);
}
