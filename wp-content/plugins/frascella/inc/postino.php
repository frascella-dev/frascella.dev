<?php

/**
 * Postino: only the site's mail server.
 *
 * In production Postino sends the site's email through the owner's SMTP. Its newsletter is
 * off in code, whatever its settings say: with it on, Postino would open a public
 * subscribe route that collects email addresses, and the site has no newsletter (the
 * privacy notice says so). The `postino_newsletter` filter is Postino's own way for a site
 * to decide this.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

add_filter('postino_newsletter', '__return_false', 99);
