<?php
/**
 * The context (design: SiteProgetto › 01 Contesto): the case study's text beside the
 * project in one line («In una riga»).
 *
 * $args: project (frascella_work()), num (the section's number).
 */

defined('ABSPATH') || exit;

$p = (array) ($args['project'] ?? []);
$content = (string) apply_filters('the_content', (string) get_post_field('post_content', (int) ($p['id'] ?? 0)));
if (trim(wp_strip_all_tags($content)) === '' && ($p['callout'] ?? '') === '') {
    return;
}
$title = frascella_s('project.context.title');
$headingId = frascella_id($title);
?>
<section class="fd-sec" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <?= frascella_section_head(['num' => (string) ($args['num'] ?? ''), 'label' => frascella_s('project.context.label'), 'title' => $title, 'id' => $headingId]) ?>
        <div class="fd-split">
            <div class="fd-prose"><?= $content // phpcs:ignore WordPress.Security.EscapeOutput -- the post's own content, through the_content. ?></div>
            <?php if (($p['callout'] ?? '') !== '') : ?>
                <div class="fd-callout"><span class="fd-label"><?= frascella_e(frascella_s('project.context.callout')) ?></span><p><?= frascella_e($p['callout']) ?></p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
