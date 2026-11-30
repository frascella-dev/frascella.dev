<?php
/**
 * What was done (design: SiteProgetto › 02 Cosa ho fatto): one check per item.
 *
 * $args: project (frascella_work()), num (the section's number).
 */

defined('ABSPATH') || exit;

$p = (array) ($args['project'] ?? []);
$done = (array) ($p['done'] ?? []);
if ($done === []) {
    return;
}
$title = frascella_s('project.done.title');
$headingId = frascella_id($title);
?>
<section class="fd-sec" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <?= frascella_section_head(['num' => (string) ($args['num'] ?? ''), 'label' => frascella_s('project.done.label'), 'title' => $title, 'id' => $headingId]) ?>
        <ul class="fd-checks">
            <?php foreach ($done as $item) : ?>
                <li><?= frascella_doodle('check') ?><span><?= frascella_e($item) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
