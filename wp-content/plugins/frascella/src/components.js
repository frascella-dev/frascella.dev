/**
 * Pieces shared by the views: the same header, cards and states as the workspace's other
 * panels (Agenda, Chiaro, Postino, Sevenink).
 */
import { Button, Spinner, TextControl } from '@wordpress/components';

import { config, pageUrl } from './api';

const tabList = [
	[ 'lavori', 'Lavori' ],
	[ 'dati', 'Dati' ],
];

/** The header: icon, name, and the views as tabs. */
export function Header( { view, title, actions } ) {
	// Only the views this user may open: the server lists them in config.pages.
	const tabs = tabList.filter( ( [ key ] ) => config.pages?.[ key ] );

	return (
		<header className="banco-header">
			<div className="banco-header__top">
				<div className="banco-brand">
					<img src={ config.icon } alt="" width="44" height="44" />
					<div>
						<span className="banco-brand__kicker">{ `Pannello · ${ config.site || 'frascella.dev' }` }</span>
						<h1 className="banco-brand__title">{ title }</h1>
					</div>
				</div>
				{ actions && <div className="banco-header__actions">{ actions }</div> }
			</div>
			<nav className="banco-tabs" aria-label="Sezioni di frascella.dev">
				{ tabs.map( ( [ key, label ] ) => (
					<a
						key={ key }
						href={ pageUrl( key ) }
						className={ 'banco-tab' + ( key === view ? ' is-active' : '' ) }
						aria-current={ key === view ? 'page' : undefined }
					>
						{ label }
					</a>
				) ) }
			</nav>
		</header>
	);
}

export function Card( { title, subtitle, actions, children, className = '', flush = false } ) {
	return (
		<section className={ `banco-card ${ className }` }>
			{ ( title || actions ) && (
				<div className="banco-card__head">
					<div>
						{ title && <h2 className="banco-card__title">{ title }</h2> }
						{ subtitle && <p className="banco-card__subtitle">{ subtitle }</p> }
					</div>
					{ actions && <div className="banco-card__actions">{ actions }</div> }
				</div>
			) }
			<div className={ flush ? 'banco-card__body is-flush' : 'banco-card__body' }>{ children }</div>
		</section>
	);
}

export function Loading( { label = 'Caricamento…' } ) {
	return (
		<div className="banco-loading">
			<Spinner />
			<span>{ label }</span>
		</div>
	);
}

export function Empty( { title, children, action } ) {
	return (
		<div className="banco-empty">
			<p className="banco-empty__title">{ title }</p>
			{ children && <p className="banco-empty__text">{ children }</p> }
			{ action && <div className="banco-empty__actions">{ action }</div> }
		</div>
	);
}

/** A project's languages: filled when published, hollow when a draft, dashed when missing. */
export function LangPills( { languages, have } ) {
	return (
		<span className="frs-langs">
			{ languages.map( ( l ) => {
				const on = have[ l ];
				const title = on ? ( on.status === 'publish' ? 'Pubblicata' : 'Bozza' ) : 'Non ancora tradotto';
				const cls = 'frs-lang' + ( on ? ( on.status === 'publish' ? ' is-published' : ' is-draft' ) : ' is-missing' );
				return (
					<span key={ l } className={ cls } title={ title }>
						{ l.toUpperCase() }
						<span className="screen-reader-text"> — { title }</span>
					</span>
				);
			} ) }
		</span>
	);
}

/** Previous / next for a paged list, with where you are. Nothing when there is one page. */
export function Pager( { page, pages, onChange } ) {
	if ( ! pages || pages <= 1 ) {
		return null;
	}
	return (
		<div className="banco-pager">
			<span>{ `Pagina ${ page } di ${ pages }` }</span>
			<div>
				<Button variant="secondary" size="small" disabled={ page <= 1 } onClick={ () => onChange( page - 1 ) }>Indietro</Button>
				<Button variant="secondary" size="small" disabled={ page >= pages } onClick={ () => onChange( page + 1 ) }>Avanti</Button>
			</div>
		</div>
	);
}

/** A list of single-line values, one field each, with «Aggiungi» and a way to remove one. */
export function ListField( { label, help, values, onChange, placeholder, add = 'Aggiungi' } ) {
	const list = values || [];
	return (
		<fieldset className="frs-listfield">
			<legend>{ label }</legend>
			{ list.map( ( v, i ) => (
				<div key={ i } className="frs-listfield__row">
					<TextControl __nextHasNoMarginBottom __next40pxDefaultSize label={ `${ label } ${ i + 1 }` } hideLabelFromVision value={ v } placeholder={ placeholder } onChange={ ( nv ) => onChange( list.map( ( x, j ) => ( j === i ? nv : x ) ) ) } />
					<Button size="small" icon="trash" isDestructive label={ `Togli ${ v || `${ label } ${ i + 1 }` }` } onClick={ () => onChange( list.filter( ( _, j ) => j !== i ) ) } />
				</div>
			) ) }
			<Button variant="secondary" size="small" icon="plus" onClick={ () => onChange( [ ...list, '' ] ) }>{ add }</Button>
			{ help && <p className="banco-hint">{ help }</p> }
		</fieldset>
	);
}
