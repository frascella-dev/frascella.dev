<?php

/**
 * Agenda (the contact form): who is told of a new request.
 *
 * The form is Agenda's `contatti` (tools/agenda/contatti.json), hosted by the Contatti page;
 * the theme draws it (agenda/forms/contatti/). The business's address is typed once, in
 * Settings → frascella.dev, and that is where a new request goes: Agenda's own setting
 * would be a second place to change it, and the two would drift. A form that names its own
 * recipient (`notify.to` in its schema) keeps it; with no address in the facts, Agenda's
 * own choice stands (its setting, then the site admin).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

add_filter('agenda_notify_to', static function (string $to, array $request, array $schema): string {
    if (trim((string) ($schema['notify']['to'] ?? '')) !== '') {
        return $to;
    }
    $email = (string) (frascella_facts()['email'] ?? '');

    return is_email($email) ? $email : $to;
}, 10, 3);
