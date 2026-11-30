<?php
/**
 * A page not built in Elementor — the privacy notice, the cookie list, legal notes: any page
 * of text, in any language (design: SitePrivacy, on PageHead and Article).
 *
 * The article's head: the breadcrumb, a mono label, the title with its doodled word, the
 * excerpt, the day the text was last updated and its reading time. Then the article's
 * reading layout: the table of contents that follows the reading, beside the prose.
 * frascella_text_body() (inc/area-contact.php) dresses the text without changing a word.
 */

defined('ABSPATH') || exit;

$pageId = (int) get_the_ID();
$body = frascella_text_body();
// The text's own date line (the notice's «Aggiornata il …»), else the day it was last changed.
$updated = $body['note'] !== ''
    ? $body['note']
    : sprintf(frascella_e(frascella_s('page.updated')), '<time datetime="' . esc_attr((string) get_the_modified_date('c', $pageId)) . '">' . frascella_e(get_the_modified_date('', $pageId)) . '</time>');
?>
<div class="fd-progress" aria-hidden="true"></div>
<?php
get_template_part('template-parts/page-head', null, [
    'size' => 'article',
    // Pages of text are the legal ones; a case study falling back here (plugin off) has none.
    'kicker' => get_post_type($pageId) === 'page' ? frascella_s('page.kicker') : '',
    'title' => (string) get_post_meta($pageId, '_frascella_title', true) ?: get_the_title(),
    'lede' => has_excerpt() ? get_the_excerpt() : '',
    'meta' => '<div class="fd-article-meta">'
        . '<span class="fd-mono">' . $updated . '</span>'
        . '<span class="fd-mono">' . frascella_e(frascella_reading_time($pageId, true)) . '</span>'
        . '</div>',
]);
?>
<section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(get_the_title()) ?>">
    <div class="fd-wrap">
        <div class="fd-article">
            <div class="fd-article-side">
                <?php if (count($body['toc']) > 1) : ?>
                    <nav class="fd-toc" aria-label="<?= esc_attr(frascella_s('page.toc')) ?>">
                        <span class="fd-label"><?= frascella_e(frascella_s('page.tocLabel')) ?></span>
                        <ol>
                            <?php foreach ($body['toc'] as $entry) : ?>
                                <li><a href="#<?= esc_attr($entry['id']) ?>" data-toc="<?= esc_attr($entry['id']) ?>"><?= frascella_e($entry['label']) ?></a></li>
                            <?php endforeach; ?>
                        </ol>
                    </nav>
                <?php endif; ?>
            </div>
            <article class="fd-prose">
                <?= $body['html'] // phpcs:ignore WordPress.Security.EscapeOutput -- the page's content, filtered by WordPress. ?>
            </article>
        </div>
    </div>
</section>
