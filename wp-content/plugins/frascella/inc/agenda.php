<?php

/**
 * Agenda (the contact form): where a new request goes, and what the people who write see.
 *
 * The form is Agenda's `contatti` (tools/agenda/contatti.json), hosted by the Contatti page;
 * the theme draws it (agenda/forms/contatti/). Two addresses:
 * - the business's public one, typed once in Settings → frascella.dev (the facts' email):
 *   the privacy notice names it, and every email to someone who wrote answers to it;
 * - the inbox a new request goes to, which may be a private one: Agenda's own setting
 *   (Agenda → Settings, the notifications' address), typed on the site and never written in
 *   this repository. Without it, a request goes to the public address.
 * A form that names its own recipient (`notify.to` in its schema) keeps it.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** The private inbox typed in Agenda's settings, lower case; '' when there is none. */
function frascella_agenda_inbox(): string
{
    $inbox = function_exists('agenda_option') ? strtolower(trim((string) agenda_option('notify_email'))) : '';

    return is_email($inbox) ? $inbox : '';
}

add_filter('agenda_notify_to', static function (string $to, array $request, array $schema): string {
    if (trim((string) ($schema['notify']['to'] ?? '')) !== '') {
        return $to;
    }
    if (frascella_agenda_inbox() !== '') {
        return frascella_agenda_inbox();
    }
    $email = (string) (frascella_facts()['email'] ?? '');

    return is_email($email) ? $email : $to;
}, 10, 3);

/*
 * Agenda puts the address a request went to as the Reply-To of its emails to customers, and
 * a reply written in Agenda's screen carries the user's email: neither may show the private
 * inbox to someone who wrote. Such a Reply-To becomes the public address.
 */
add_filter('wp_mail', static function (array $args): array {
    $inbox = frascella_agenda_inbox();
    $public = strtolower(trim((string) (frascella_facts()['email'] ?? '')));
    if ($inbox === '' || !is_email($public) || $public === $inbox) {
        return $args;
    }
    $headers = $args['headers'] ?? [];
    $lines = is_array($headers) ? $headers : (preg_split('/\r\n|\r|\n/', (string) $headers) ?: []);
    $changed = false;
    foreach ($lines as $i => $line) {
        if (preg_match('/^\s*reply-to\s*:(.*)$/i', (string) $line, $m) && str_contains(strtolower($m[1]), $inbox)) {
            $lines[$i] = 'Reply-To: ' . $public;
            $changed = true;
        }
    }
    if ($changed) {
        $args['headers'] = is_array($headers) ? array_values($lines) : implode("\r\n", $lines);
    }

    return $args;
}, 20);
