<?php
/**
 * The posts page, /blog/ (design: SiteBlog), and each category's archive (category.php
 * prints this file): the page head, the category chips, the newest article featured on
 * the posts page's first page (a category is the design's grid filtered: no featured card),
 * the grid, WordPress's pagination; with nothing published there, the empty state
 * (template-parts/blog-empty.php), never fake cards. The closing band comes from footer.php.
 *
 * A category's head is its own name and description (Posts → Categories), the blog's lede
 * while it has none. A Theme Builder archive, when the site has one, takes the place of all
 * of it.
 */

defined('ABSPATH') || exit;

get_header();
$category = is_category() ? get_queried_object() : null;
$pageNum = max(1, (int) get_query_var('paged'));
$listId = frascella_id(frascella_s('blog.list'));
?>
<main id="contenuto">
    <?php if (!frascella_location('archive')) : ?>
        <?php
        get_template_part('template-parts/page-head', null, [
            'title' => $category instanceof WP_Term ? esc_html($category->name) : frascella_s('blog.title'),
            'lede' => $category instanceof WP_Term && trim($category->description) !== '' ? esc_html(wp_strip_all_tags($category->description)) : frascella_s('blog.lede'),
        ]);
        ?>
        <?php
        // Nothing published (yet, or in this category): the empty state is the section, its
        // visible title the section's name, so the hidden «Articoli» heading is left out.
        $emptyId = have_posts() ? '' : frascella_id('blog-vuoto');
        ?>
        <section class="fd-sec fd-sec--tight" aria-labelledby="<?= esc_attr($emptyId ?: $listId) ?>">
            <div class="fd-wrap">
                <?php if ($emptyId === '') : ?>
                    <h2 class="screen-reader-text" id="<?= esc_attr($listId) ?>"><?= frascella_e(frascella_s('blog.list')) ?></h2>
                <?php endif; ?>
                <?= frascella_blog_filters() // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
                <?php if (have_posts()) : ?>
                    <div class="fd-posts">
                        <?php
                        $first = $pageNum === 1 && !is_category();
                        while (have_posts()) {
                            the_post();
                            get_template_part('template-parts/post-card', null, ['post' => get_the_ID(), 'feature' => $first]);
                            $first = false;
                        }
                        ?>
                    </div>
                    <?php
                    the_posts_pagination([
                        'mid_size' => 1,
                        'prev_text' => frascella_arrow('e') . '<span class="screen-reader-text">' . frascella_e(frascella_s('blog.prev')) . '</span>',
                        'next_text' => '<span class="screen-reader-text">' . frascella_e(frascella_s('blog.next')) . '</span>' . frascella_arrow('e'),
                        'screen_reader_text' => frascella_s('blog.pages'),
                        'aria_label' => frascella_s('blog.pages'),
                        'class' => 'fd-pages',
                    ]);
                    ?>
                <?php else : ?>
                    <?php get_template_part('template-parts/blog-empty', null, ['kind' => $category instanceof WP_Term ? 'category' : 'blog', 'id' => $emptyId]); ?>
                <?php endif; ?>
            </div>
        </section>
    <?php endif; ?>
</main>
<?php
get_footer();
