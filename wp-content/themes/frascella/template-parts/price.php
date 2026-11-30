<?php
/**
 * What it costs (design: SiteServizio «Quanto costa»): how the price is made, on the left;
 * on the right the Ink card with the offer, its starting price and the light button to
 * Contatti. The amount stays the visible [prezzo] until the owner gives one.
 *
 * Words (fields of the widget, the tree's when empty): price.text (paragraphs), price.name,
 * price.amount, price.note, price.button.
 *
 * $args (the widget's settings, or a template's):
 *   h_num, h_label, h_title, h_aside, h_link, h_url   the heading; empty, the tree's
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
[$head, $headingId] = frascella_services_head($args, 'price');
$text = frascella_t('price.text', []);
$text = is_array($text) ? $text : [(string) $text];
$note = frascella_s('price.note');

echo frascella_services_section('fd-sec', $headingId, frascella_s('price.label')); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-split">
            <div class="fd-prose">
                <?php foreach ($text as $p) : ?>
                    <p><?= frascella_html((string) $p) ?></p>
                <?php endforeach; ?>
            </div>
            <div class="fd-price fd-rv">
                <span class="fd-mono"><?= frascella_e(frascella_s('price.name')) ?></span>
                <b><?= frascella_e(frascella_s('price.amount')) ?></b>
                <?php if ($note !== '') : ?><p><?= frascella_html($note) ?></p><?php endif; ?>
                <?= frascella_button(frascella_s('price.button'), frascella_contact_url(), ['light' => true]) // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
            </div>
        </div>
    </div>
</section>
