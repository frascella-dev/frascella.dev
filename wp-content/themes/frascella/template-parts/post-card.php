<?php
/**
 * An article as a card (design: PostCard), the same on the posts page, a category, the
 * latest articles of another page and the related ones under an article: its category and
 * reading time, the title, the excerpt, the date and «Leggi». The whole card is the link.
 *
 * The featured card is the newest article on the posts page: on Ink, the full row, with its
 * cover — the featured image, or the frame's bracket placeholder until there is one.
 *
 * $args:
 *   post     the article's id
 *   feature  true for the featured card
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$postId = (int) ($args['post'] ?? 0);
if ($postId <= 0 || get_post_status($postId) !== 'publish') {
    return;
}
$feature = !empty($args['feature']);
$cat = frascella_post_category($postId);
$kicker = $cat ? '<span class="fd-kicker">' . frascella_e($cat->name) . '</span>' : '<span></span>';
$excerpt = has_excerpt($postId) ? get_the_excerpt($postId) : '';
?>
<?php if ($feature) : ?>
    <a class="fd-post fd-post--feature fd-on-ink" href="<?= esc_url((string) get_permalink($postId)) ?>">
        <div class="fd-post-col">
            <div class="fd-post-top"><?= $kicker // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?><span class="fd-mono"><?= frascella_e(frascella_s('blog.featured')) ?></span></div>
            <div>
                <h3 class="fd-post-t"><?= frascella_e(get_the_title($postId)) ?></h3>
                <?php if ($excerpt !== '') : ?><p><?= frascella_e($excerpt) ?></p><?php endif; ?>
            </div>
            <div class="fd-post-meta"><span class="fd-mono"><?= frascella_e(frascella_reading_time($postId, true)) ?></span><span class="fd-mono"><?= frascella_post_date($postId) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by the helper. ?></span></div>
        </div>
        <?= frascella_shot((int) get_post_thumbnail_id($postId), frascella_s('blog.cover'), ['bare' => true, 'alt' => '', 'eager' => true, 'sizes' => '(max-width: 960px) 100vw, 45vw']) // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
    </a>
<?php else : ?>
    <a class="fd-post" href="<?= esc_url((string) get_permalink($postId)) ?>">
        <div class="fd-post-top"><?= $kicker // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?><span class="fd-mono"><?= frascella_e(frascella_reading_time($postId)) ?></span></div>
        <div>
            <h3 class="fd-post-t"><?= frascella_e(get_the_title($postId)) ?></h3>
            <?php if ($excerpt !== '') : ?><p><?= frascella_e($excerpt) ?></p><?php endif; ?>
        </div>
        <div class="fd-post-meta"><span class="fd-mono"><?= frascella_post_date($postId) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by the helper. ?></span><span class="fd-link"><?= frascella_e(frascella_s('blog.read')) ?> <?= frascella_arrow('ne') // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup. ?></span></div>
    </a>
<?php endif; ?>
