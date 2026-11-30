<?php

/**
 * Chiaro: the questions of each page. Chiaro holds them (one group per page: `servizi`,
 * `siti-web-taranto`, an article's slug), the theme draws them (its chiaro/ templates,
 * template-parts/faq.php) and Chiaro prints their FAQPage JSON-LD; the plugin only lets
 * the `faq` widget choose a group.
 *
 * A group is chosen by its slug, not its id: the seed (tools/site/30-services.php) and an
 * article's template name the same group on every install, whatever id it got there.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * Chiaro's groups for a select: slug => name in the site's language. None while Chiaro
 * is off.
 *
 * @return array<string, string>
 */
function frascella_chiaro_group_options(): array
{
    if (!function_exists('chiaro_groups') || !function_exists('chiaro_group_name')) {
        return [];
    }
    $options = [];
    foreach (chiaro_groups() as $group) {
        if ($group['slug'] !== '') {
            $options[$group['slug']] = chiaro_group_name($group) . ' (' . $group['slug'] . ')';
        }
    }

    return $options;
}
