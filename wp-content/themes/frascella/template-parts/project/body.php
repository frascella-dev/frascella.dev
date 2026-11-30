<?php
/**
 * A case study's sections, in the design's order. Each part prints nothing when its
 * field is empty, so a shorter case study is a shorter page, not a page of empty frames;
 * the numbers of the headings follow the sections that are there.
 */

defined('ABSPATH') || exit;

if (!function_exists('frascella_work')) {
    get_template_part('template-parts/page-body');

    return;
}

$project = frascella_work((int) get_the_ID());
$num = 0;
get_template_part('template-parts/project/head', null, ['project' => $project]);
foreach (['context', 'done', 'results'] as $part) {
    // A section that prints takes the next number: 01, 02, 03.
    ob_start();
    get_template_part('template-parts/project/' . $part, null, ['project' => $project, 'num' => sprintf('%02d', $num + 1)]);
    $html = (string) ob_get_clean();
    if (trim($html) !== '') {
        $num++;
        echo $html; // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by the part.
    }
}
get_template_part('template-parts/project/gallery', null, ['project' => $project]);
get_template_part('template-parts/project/next', null, ['project' => $project]);
