<?php
/**
 * The stack as a box of balls (design: SiteHome › Stack, Playground): the heading, then
 * the Sand box with «Rimescola», the canvas the impacts' sparks are drawn on, one ball per
 * tool coloured by its kind (its name as text), and the legend under it. The balls fall in
 * once when the box scrolls into view, then move only when grabbed and thrown or shaken
 * (assets/src/lib/playground.ts). Without the script they sit in rows (wp-home.css).
 *
 * The tools are the theme's list (stack.balls), the same the toolset prints.
 *
 * $args: the widget's settings (the heading's h_* fields; the words are fields too).
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
// The blog section before it leaves itself out while there are no articles (posts.php):
// the stack then takes its number, so the Home counts on without a gap (02 → 03, not 04).
if (frascella_arg($args, 'h_num') === '' && frascella_posts(1) === []) {
    $args['h_num'] = sprintf('%02d', max(0, (int) frascella_s('stack.num') - 1));
}
[$head, $id] = frascella_home_head($args, 'stack');
$balls = array_values(array_filter(frascella_stack_tools(), static fn (array $tool): bool => $tool['ball']));
?>
<section class="fd-sec" id="stack"<?= $id !== '' ? ' aria-labelledby="' . esc_attr($id) . '"' : '' ?>>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-play">
            <div class="fd-play-ui">
                <button class="fd-play-btn" type="button"><svg viewBox="0 0 16 16" aria-hidden="true" focusable="false"><path d="M2 4h3c3 0 3 8 6 8h3M12 10l2 2-2 2M2 12h3c1.2 0 1.9-1.2 2.5-2.6M12 2l2 2-2 2M9.5 6.6C10.1 5.2 10.8 4 12 4h2"></path></svg><?= frascella_e(frascella_s('stack.shake')) ?></button>
            </div>
            <canvas class="fd-play-fx" aria-hidden="true"></canvas>
            <?php foreach ($balls as $ball) : ?>
                <div class="fd-ball" data-c="<?= esc_attr($ball['mask'] ? 'mask' : $ball['c']) ?>" style="width: <?= esc_attr(frascella_em($ball['s'])) ?>; height: <?= esc_attr(frascella_em($ball['s'])) ?>">
                    <?php if ($ball['mask']) : ?>
                        <img src="<?= esc_url(frascella_img('grin-original-bone.svg')) ?>" alt="<?= esc_attr(frascella_s('stack.maskAlt')) ?>" width="112" height="56" loading="lazy" decoding="async" draggable="false">
                    <?php else : ?>
                        <span><?= frascella_e($ball['t']) ?></span>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="fd-legend fd-mono">
            <?php foreach (FRASCELLA_STACK_KINDS as $kind) : ?>
                <span><i class="fd-dot-<?= esc_attr($kind) ?>" aria-hidden="true"></i><?= frascella_e(frascella_s('stack.groups.' . $kind)) ?></span>
            <?php endforeach; ?>
        </div>
    </div>
</section>
