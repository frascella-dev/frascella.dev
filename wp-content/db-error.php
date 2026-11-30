<?php
/**
 * WordPress's database-error drop-in: shown when the site cannot reach its database.
 *
 * The page is the theme's (themes/frascella/standalone/state.php: «Ho perso il filo», 503
 * with Retry-After — a database that does not answer is temporary, and search engines
 * should come back rather than drop the pages); this file only points at it, and is copied
 * to the server's wp-content/ once (docs/guidelines/10-release-and-deploy.md). Without the
 * theme's file, a plain 503 in two lines.
 */

defined('ABSPATH') || exit;

$frascella_standalone = 'database';
$frascella_page = WP_CONTENT_DIR . '/themes/frascella/standalone/state.php';
if (is_readable($frascella_page)) {
    require $frascella_page;
    return;
}
if (!headers_sent()) {
    http_response_code(503);
    header('Retry-After: 300');
    header('Content-Type: text/html; charset=utf-8');
}
echo '<!doctype html><meta charset="utf-8"><meta name="robots" content="noindex"><title>frascella.dev</title>'
    . '<p style="font:18px/1.5 system-ui,sans-serif;margin:15vh auto;max-width:32em;padding:0 20px">Il sito non raggiunge il suo database: riprova tra qualche minuto.<br>The site cannot reach its database: try again in a few minutes.</p>';
