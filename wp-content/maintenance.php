<?php
/**
 * WordPress's maintenance drop-in: shown, instead of the site, while a `.maintenance` file
 * sits in the web root (WordPress writes one while it updates itself, a plugin or a theme).
 *
 * The page is the theme's (themes/frascella/standalone/state.php: «Torno subito», 503 with
 * Retry-After), so it ships and changes with the theme; this file only points at it, and
 * is copied to the server's wp-content/ once (docs/guidelines/10-release-and-deploy.md).
 * While the theme itself is being replaced its folder can be missing for a moment: then a
 * plain 503 says the same thing in two lines.
 */

defined('ABSPATH') || exit;

$frascella_standalone = 'maintenance';
$frascella_page = WP_CONTENT_DIR . '/themes/frascella/standalone/state.php';
if (is_readable($frascella_page)) {
    require $frascella_page;
    return;
}
if (!headers_sent()) {
    http_response_code(503);
    header('Retry-After: 600');
    header('Content-Type: text/html; charset=utf-8');
}
echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>Torno subito | frascella.dev</title>'
    . '<p style="font:18px/1.5 system-ui,sans-serif;margin:15vh auto;max-width:32em;padding:0 20px">Sto aggiornando il sito: torno tra qualche minuto.<br>Updating the site: back in a few minutes.</p>';
