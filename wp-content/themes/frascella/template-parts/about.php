<?php
/**
 * The bio (design: SiteChiSono › Bio): the black-and-white portrait, which turns
 * Ultramarine on hover, with the name and the place under it; beside it the opening
 * sentence, the paragraphs and the facts in numbers.
 *
 * $args (the widget's settings):
 *   facts  rows of num + text; none: the site's own (about.facts). A number the owner has
 *          not given stays a visible [00]
 * The words are fields (about.*).
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$facts = frascella_rows($args, 'facts', 'about.facts', ['num', 'text']);
$text = frascella_t('about.text', []);
$paragraphs = is_array($text) ? array_values(array_filter(array_map('strval', $text), static fn (string $p): bool => trim($p) !== '')) : [];
?>
<section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(frascella_s('about.aria')) ?>">
    <div class="fd-wrap">
        <div class="fd-about">
            <figure class="fd-bw fd-rv">
                <div class="fd-bw-frame"><img src="<?= esc_url(frascella_img('ritratto-bn.webp')) ?>" alt="<?= esc_attr(frascella_plain(frascella_s('about.alt'))) ?>" width="1280" height="1600" loading="lazy" decoding="async"></div>
                <figcaption class="fd-mono"><span><?= frascella_e(frascella_s('about.name')) ?></span><span><?= frascella_e(frascella_s('about.place')) ?></span></figcaption>
            </figure>
            <div>
                <p class="fd-about-lead"><?= frascella_words(frascella_s('about.lead')) ?></p>
                <?php if ($paragraphs !== []) : ?>
                    <div class="fd-about-text">
                        <?php foreach ($paragraphs as $p) : ?>
                            <p><?= frascella_words($p) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                <?php if ($facts !== []) : ?>
                    <div class="fd-facts">
                        <?php foreach ($facts as $fact) : ?>
                            <div class="fd-fact"><b class="fd-num"><?= frascella_e($fact['num']) ?></b><span><?= frascella_e($fact['text']) ?></span></div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
