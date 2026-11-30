<?php
/**
 * The results (design: SiteProgetto › 03 Risultati): one figure per tile. While a value is
 * still a [placeholder], the heading says the data is to come: a bracket stays a bracket,
 * never a plausible number.
 *
 * $args: project (frascella_work()), num (the section's number).
 */

defined('ABSPATH') || exit;

$p = (array) ($args['project'] ?? []);
$results = (array) ($p['results'] ?? []);
if ($results === []) {
    return;
}
$pending = false;
foreach ($results as $result) {
    $pending = $pending || str_contains((string) $result['value'], '[');
}
$title = frascella_s('project.results.title');
$headingId = frascella_id($title);
?>
<section class="fd-sec" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <?= frascella_section_head(['num' => (string) ($args['num'] ?? ''), 'label' => frascella_s('project.results.label'), 'title' => $title, 'id' => $headingId, 'mono' => $pending ? frascella_s('project.results.pending') : '']) ?>
        <div class="fd-results">
            <?php foreach ($results as $result) : ?>
                <div class="fd-result fd-rv"><b><?= frascella_e($result['value']) ?></b><span><?= frascella_e($result['label']) ?></span></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
