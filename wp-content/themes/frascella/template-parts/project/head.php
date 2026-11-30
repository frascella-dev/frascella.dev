<?php
/**
 * A case study's head (design: SiteProgetto): the breadcrumb Home / Lavori / name, the name
 * as the H1 with the excerpt under it (its <u> drawn after load), the facts in a row
 * (client, year, role, stack, the live address) and the cover (frascella_work_cover()).
 *
 * $args: project (frascella_work()).
 */

defined('ABSPATH') || exit;

$p = (array) ($args['project'] ?? []);
$facts = [];
foreach (['client', 'year', 'role', 'stack'] as $key) {
    if (($p[$key] ?? '') !== '') {
        $facts[] = '<div><dt class="fd-label">' . frascella_e(frascella_s('project.meta.' . $key)) . '</dt><dd>' . frascella_e($p[$key]) . '</dd></div>';
    }
}
if (($p['site'] ?? '') !== '') {
    // The status names the address: «Online» seveninktattoo.it ↗.
    $facts[] = '<div><dt class="fd-label">' . frascella_e($p['status_label']) . '</dt><dd>' . frascella_link($p['host'], $p['site']) . '</dd></div>';
}
$after = ($facts !== [] ? '<dl class="fd-meta">' . implode('', $facts) . '</dl>' : '')
    . '<div class="fd-cover">' . frascella_work_cover($p) . '</div>';

get_template_part('template-parts/page-head', null, [
    'title' => (string) ($p['name'] ?? get_the_title()),
    'lede' => (string) ($p['excerpt'] ?? ''),
    'stack' => 'yes',
    'after' => $after,
]);
