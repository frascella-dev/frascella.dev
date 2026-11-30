<?php
/**
 * A section's heading on its own, for a section built from Elementor's own widgets: the
 * container is the `fd-sec` > `fd-wrap`, this is its first widget, the words come after.
 *
 * $args: num, label, title, aside, mono, link, url (the widget's settings).
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
echo frascella_section_head([ // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts.
    'num' => (string) frascella_arg($args, 'num'),
    'label' => (string) frascella_arg($args, 'label'),
    'title' => (string) frascella_arg($args, 'title'),
    'aside' => (string) frascella_arg($args, 'aside'),
    'mono' => (string) frascella_arg($args, 'mono'),
    'link' => (string) frascella_arg($args, 'link'),
    'url' => frascella_url_arg($args, 'url'),
    'id' => frascella_id((string) frascella_arg($args, 'title')),
]);
