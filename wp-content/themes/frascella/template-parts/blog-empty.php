<?php
/**
 * The blog with nothing in it yet (design: SiteBlogVuoto, `.fd-empty`): no fake cards, but a
 * Sand panel where they would be — the mono label, a title with its one doodled word drawn
 * as it scrolls in, one line in the first person and a way on, beside the drawn notebook.
 * The way on is the work (or, in an empty category of a blog that has articles, the posts
 * page) and a question through the form, which might become the first article.
 *
 * At the end of an article with no other to suggest, the quiet row instead: no drawing, one
 * line on a rule and the link to the work, before the closing band.
 *
 * $args:
 *   kind  'blog' (the posts page) · 'category' (a category with no articles) · 'related'
 *   id    the title's id, for the section's aria-labelledby
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$kind = (string) ($args['kind'] ?? 'blog');
$id = (string) ($args['id'] ?? frascella_id('blog-empty'));

if ($kind === 'related') : ?>
    <div class="fd-empty fd-empty--quiet">
        <div class="fd-empty-copy">
            <p class="fd-label"><?= frascella_e(frascella_s('blog.related.label')) ?></p>
            <h2 class="fd-h fd-empty-t" id="<?= esc_attr($id) ?>"><?= frascella_words(frascella_s('blog.none.related.title'), 'draw') // phpcs:ignore WordPress.Security.EscapeOutput -- escaped words with their marks. ?></h2>
            <p><?= frascella_e(frascella_s('blog.none.related.text')) ?></p>
        </div>
        <?= frascella_link(frascella_s('blog.none.works'), frascella_works_url(), ['class' => 'fd-link--big']) // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
    </div>
    <?php
    return;
endif;

// An empty category of a blog that has articles sends to them; an empty blog, to the work.
// (A query, not wp_count_posts(): it counts this language's articles only.)
$others = $kind === 'category' && frascella_posts(1) !== [];
$words = $kind === 'category' ? 'blog.none.category' : 'blog.none';
?>
<div class="fd-empty">
    <div class="fd-empty-copy">
        <p class="fd-label"><?= frascella_e(frascella_s('blog.none.label')) ?></p>
        <h2 class="fd-h fd-empty-t" id="<?= esc_attr($id) ?>"><?= frascella_words(frascella_s($words . '.title'), 'draw') // phpcs:ignore WordPress.Security.EscapeOutput -- escaped words with their marks. ?></h2>
        <p><?= frascella_e(frascella_s($words . '.text')) ?></p>
        <div class="fd-empty-ctas">
            <?= $others
                ? frascella_button(frascella_s('blog.none.all'), frascella_blog_url(), ['arrow' => 'e'])
                : frascella_button(frascella_s('blog.none.works'), frascella_works_url(), ['arrow' => 'e']) ?>
            <?= frascella_link(frascella_s('blog.none.ask'), frascella_contact_url()) // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        </div>
    </div>
    <div class="fd-empty-art" aria-hidden="true"><?php get_template_part('template-parts/illustration', null, ['name' => 'blog-vuoto']); ?></div>
</div>
