<?php
/**
 * The newest articles as a section of another page (design: SiteHome, «Dal blog»): the
 * section's heading with «Tutti gli articoli» to the posts page, then the cards
 * (template-parts/post-card.php, the same the posts page prints). No articles yet: no
 * section — an empty state here would be a dead end on the page that sells; the posts page
 * has one (template-parts/blog-empty.php).
 *
 * $args (the widget's settings):
 *   count    how many (empty: 3)
 *   h_*      the heading (frascella_widget_head()), from the tree's blog.widget
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$latest = frascella_posts(max(1, (int) frascella_arg($args, 'count', 3)));
if ($latest === []) {
    return;
}
$head = frascella_widget_head($args, 'blog.widget', frascella_blog_url());
// The heading's id, for the section's aria-labelledby: the one the heading was printed with.
$headId = preg_match('/ id="([^"]+)"/', $head, $m) ? $m[1] : '';
$labelled = $headId !== '' ? ' aria-labelledby="' . esc_attr($headId) . '"' : ' aria-label="' . esc_attr(frascella_s('blog.list')) . '"';
?>
<section class="fd-sec fd-sec--tight"<?= $labelled // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-posts">
            <?php foreach ($latest as $item) : ?>
                <?php get_template_part('template-parts/post-card', null, ['post' => $item->ID]); ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
