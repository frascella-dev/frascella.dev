<?php
/**
 * The gallery (design: SiteProgetto): a desktop page in its browser frame and a phone
 * beside it, tilted. A line with an address in the bar is a browser, one without is bare
 * (a phone); a picture not taken yet is its bracket placeholder.
 *
 * $args: project (frascella_work()).
 */

defined('ABSPATH') || exit;

$p = (array) ($args['project'] ?? []);
$gallery = (array) ($p['gallery'] ?? []);
if ($gallery === []) {
    return;
}
?>
<section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(frascella_s('project.gallery')) ?>">
    <div class="fd-wrap">
        <div class="fd-gallery">
            <?php foreach ($gallery as $i => $shot) : ?>
                <?= frascella_shot((int) $shot['image'], (string) $shot['placeholder'], ['bar' => (string) $shot['bar'], 'bare' => $shot['bar'] === '', 'sizes' => $i === 0 ? '(max-width: 960px) 100vw, 60vw' : '(max-width: 960px) 100vw, 40vw']) ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
