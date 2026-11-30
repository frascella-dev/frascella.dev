<?php
/**
 * An article (design: SiteArticolo, Article): the reading-progress bar, the head (category,
 * the title with its doodled words, the excerpt, author, date, reading time), the cover,
 * the table of contents beside the text, the questions of its Chiaro group, the author,
 * two articles to read next. The closing band comes from footer.php.
 *
 * The text is written in the block editor; inc/area-blog.php dresses its blocks as the
 * design's prose and gives every H2 the id the table of contents links to. A Theme Builder
 * single, when the site has one, takes the place of all of it.
 */

defined('ABSPATH') || exit;

get_header();
the_post();
$articleId = (int) get_the_ID();
$who = frascella_who();
$section = frascella_post_category($articleId);
?>
<main id="contenuto">
    <?php if (!frascella_location('single')) : ?>
        <div class="fd-progress" aria-hidden="true"></div>
        <?php
        $body = frascella_article_body();
        $portrait = frascella_img('ritratto-bn.webp');

        get_template_part('template-parts/page-head', null, [
            'size' => 'article',
            'kicker' => $section ? $section->name : '',
            'title' => frascella_post_title($articleId),
            'lede' => has_excerpt($articleId) ? esc_html(get_the_excerpt($articleId)) : '',
            'meta' => '<div class="fd-article-meta">'
                . '<span class="fd-author-mini"><img src="' . esc_url($portrait) . '" alt="" width="40" height="40"><span><b>' . frascella_e($who['name']) . '</b></span></span>'
                . '<span class="fd-mono">' . frascella_post_date($articleId, true) . '</span>'
                . '<span class="fd-mono">' . frascella_e(frascella_reading_time($articleId, true)) . '</span>'
                . '</div>',
            'after' => '<div class="fd-cover">' . frascella_shot((int) get_post_thumbnail_id($articleId), frascella_s('blog.coverArticle'), ['bare' => true, 'eager' => true, 'size' => 'full', 'sizes' => '100vw']) . '</div>',
        ]);
        ?>
        <section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(frascella_s('blog.article')) ?>">
            <div class="fd-wrap">
                <div class="fd-article">
                    <div class="fd-article-side">
                        <?php if ($body['toc'] !== []) : ?>
                            <nav class="fd-toc" aria-label="<?= esc_attr(frascella_s('blog.toc')) ?>">
                                <span class="fd-label"><?= frascella_e(frascella_s('blog.tocLabel')) ?></span>
                                <ol>
                                    <?php foreach ($body['toc'] as $entry) : ?>
                                        <li><a href="#<?= esc_attr($entry['id']) ?>" data-toc="<?= esc_attr($entry['id']) ?>"><?= frascella_e($entry['label']) ?></a></li>
                                    <?php endforeach; ?>
                                </ol>
                            </nav>
                        <?php endif; ?>
                    </div>
                    <article class="fd-prose">
                        <?= $body['html'] // phpcs:ignore WordPress.Security.EscapeOutput -- the post's content, filtered by WordPress. ?>
                    </article>
                </div>
            </div>
        </section>
        <?php
        $faq = trim((string) get_post_meta($articleId, '_frascella_faq', true));
        if ($faq !== '') {
            get_template_part('template-parts/faq', null, ['group' => $faq, 'layout' => 'split', 'h_title' => frascella_s('blog.faq')]);
        }
        ?>
        <section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(frascella_s('blog.author.section')) ?>">
            <div class="fd-wrap">
                <div class="fd-author fd-rv">
                    <img src="<?= esc_url($portrait) ?>" alt="" width="72" height="72" loading="lazy" decoding="async">
                    <div>
                        <span class="fd-label"><?= frascella_e(frascella_s('blog.author.label')) ?></span>
                        <h2 class="fd-step-t fd-author-name"><?= frascella_e($who['name']) ?></h2>
                        <p class="fd-author-bio"><?= frascella_e(frascella_s('blog.author.bio')) ?></p>
                        <div class="fd-author-links">
                            <?= frascella_link(frascella_s('blog.author.about'), frascella_page_url('chi-sono')) ?>
                            <?= frascella_link(frascella_s('blog.author.linkedin'), $who['linkedin']) ?>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <?php
        $related = frascella_related_posts($articleId);
        if ($related !== []) :
            $relatedHead = frascella_section_head([
                'label' => frascella_s('blog.related.label'),
                'title' => frascella_s('blog.related.title'),
                'link' => frascella_s('blog.related.link'),
                'url' => frascella_blog_url(),
                'id' => $relatedId = frascella_id(frascella_s('blog.related.title')),
            ]);
            ?>
            <section class="fd-sec" aria-labelledby="<?= esc_attr($relatedId) ?>">
                <div class="fd-wrap">
                    <?= $relatedHead // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
                    <div class="fd-related">
                        <?php foreach ($related as $next) : ?>
                            <?php get_template_part('template-parts/post-card', null, ['post' => $next->ID]); ?>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php else : ?>
            <?php // The only article so far: a quiet row on a rule instead of the cards. ?>
            <section class="fd-sec" aria-labelledby="<?= esc_attr($relatedId = frascella_id('blog-prossimo')) ?>">
                <div class="fd-wrap">
                    <?php get_template_part('template-parts/blog-empty', null, ['kind' => 'related', 'id' => $relatedId]); ?>
                </div>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>
<?php
get_footer();
