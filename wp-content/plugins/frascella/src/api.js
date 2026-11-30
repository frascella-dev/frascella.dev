import apiFetch from '@wordpress/api-fetch';

const ROOT = '/frascella/v1/admin';

export const config = window.frsAdmin || {};

export function api( path, { method = 'GET', data } = {} ) {
	return apiFetch( { path: ROOT + path, method, data } );
}

/** The API's error message, or a generic one when the server gave none. */
export function errorMessage( error ) {
	return error?.message || 'Qualcosa non è andato. Riprova.';
}

export function pageUrl( view, params = {} ) {
	const url = new URL( config.pages?.[ view ] || window.location.href );
	Object.entries( params ).forEach( ( [ k, v ] ) => url.searchParams.set( k, v ) );
	return url.toString();
}
