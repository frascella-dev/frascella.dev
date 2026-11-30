<?php
/**
 * The top of every inner page (design: PageHead): the breadcrumb, one H1 with its page's
 * main search phrase and one doodled word, the lede set against it on the site's right
 * axis, then optional actions — or, from a template, whatever the page puts under it
 * (the meta of a case study, a cover).
 *
 * $args (the widget's settings, or a template's):
 *   title        the H1; <mark>/<u> draw their doodle 700 ms after load. Empty: the page's title
 *   lede         the sentence beside it (marks allowed)
 *   stack        'yes': a long title above the lede rather than beside it
 *   primary      the button's words, primary_url its address (default: Contatti)
 *   secondary    the scribble link's words, secondary_url its address
 *   kicker       a category label above the title (articles)
 *   size         'article': the title one step down (t5), for long questions
 *   after        markup printed under the intro, already escaped by the template
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$title = (string) frascella_arg($args, 'title', is_singular() ? get_the_title() : '');
$lede = (string) frascella_arg($args, 'lede', '');
$headingId = frascella_id('page'); // not $id: inside load_template() that is WordPress's global
$stack = ($args['stack'] ?? '') === 'yes';
$primary = (string) frascella_arg($args, 'primary', '');
$primaryUrl = frascella_url_arg($args, 'primary_url') ?: frascella_contact_url();
$secondary = (string) frascella_arg($args, 'secondary', '');
$secondaryUrl = frascella_url_arg($args, 'secondary_url');
$kicker = (string) frascella_arg($args, 'kicker', '');
$article = ($args['size'] ?? '') === 'article';
?>
<section class="fd-page-head" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <?= frascella_crumbs() ?>
        <?php if ($article) : ?>
            <div class="fd-article-head">
                <?php if ($kicker !== '') : ?><span class="fd-kicker"><?= frascella_e($kicker) ?></span><?php endif; ?>
                <h1 class="fd-h fd-page-title" id="<?= esc_attr($headingId) ?>" style="margin-top: 20px; font-size: var(--fs-t5)"><span class="fd-line fd-line--free"><span><?= frascella_words($title, 'load') ?></span></span></h1>
                <?php if ($lede !== '') : ?><p class="fd-lede" style="margin-top: 40px; max-width: 52ch"><?= frascella_words($lede, 'load') ?></p><?php endif; ?>
                <?= (string) ($args['meta'] ?? '') // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by the template that built it. ?>
            </div>
        <?php else : ?>
            <div class="fd-page-intro<?= $stack ? ' fd-page-intro--stack' : '' ?>">
                <h1 class="fd-h fd-page-title" id="<?= esc_attr($headingId) ?>"><span class="fd-line fd-line--free"><span><?= frascella_words($title, 'load') ?></span></span></h1>
                <?php if ($lede !== '') : ?><p class="fd-lede"><?= frascella_words($lede, 'load') ?></p><?php endif; ?>
            </div>
        <?php endif; ?>
        <?php if ($primary !== '' || $secondary !== '') : ?>
            <div class="fd-hero-ctas">
                <?= frascella_button($primary, $primaryUrl, ['big' => true]) ?>
                <?= frascella_link($secondary, $secondaryUrl) ?>
            </div>
        <?php endif; ?>
        <?= (string) ($args['after'] ?? '') // phpcs:ignore WordPress.Security.EscapeOutput -- escaped by the template that built it. ?>
    </div>
</section>
