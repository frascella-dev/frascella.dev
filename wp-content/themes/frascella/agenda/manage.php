<?php
/**
 * Agenda's private link (`?agenda_manage=…`), dressed by the theme (plugin-in-theme): a
 * link that opens nothing — expired, erased, mistyped — is the site's «link non valido»
 * state, and a link tried too often its «piano, un attimo», both in the site's shell. A
 * link that works is Agenda's own page, unchanged: its forms and states are the plugin's.
 *
 * Agenda has already sent the status (404 for an unknown link, 429 when limited), noindex,
 * no-referrer and no-cache; the state keeps that status. The site's emails carry no such
 * link today ({{manage_url}} is in none of them): this is for a link typed or kept.
 *
 * @var array<string, mixed> $view (see wp-content/plugins/agenda/templates/manage.php)
 */

defined('ABSPATH') || exit;

$frascellaState = (string) ($view['state'] ?? '');
if (in_array($frascellaState, ['unknown', 'limited'], true) && function_exists('frascella_state_page')) {
    frascella_state_page($frascellaState === 'limited' ? 'limited' : 'gone', $frascellaState === 'limited' ? 429 : 404);

    return;
}

include AGENDA_DIR . 'templates/manage.php';
