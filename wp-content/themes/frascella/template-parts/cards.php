<?php
/**
 * Three cards that are not links (design: ServiceRow › Cards): the landing page's «Per chi
 * è», Chi sono's principles. A mono number, a condensed title, a line.
 *
 * $args (the widget's settings, or a template's):
 *   items   the cards: title, text. Empty: the tree's (the landing page's «Per chi è»)
 *   min     the cards' least height in px, so a row of short cards stays a row of cards
 *           (design: 260 on the landing page, 280 on Chi sono; 0: their content's)
 *   h_num, h_label, h_title, h_aside, h_link, h_url   the heading; empty, the tree's
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$items = frascella_rows($args, 'items', 'cards.items', ['title', 'text']);
if ($items === []) {
    return;
}
[$head, $headingId] = frascella_services_head($args, 'cards');
$min = $args['min'] ?? 260;
$min = (int) (is_array($min) ? ($min['size'] ?? 0) : $min);
// A custom property, not min-height itself: the stylesheet drops it once the cards stack
// one per row, where it would only leave a hole under the words.
$style = $min > 0 ? ' style="--fd-card-min: ' . $min . 'px"' : '';

echo frascella_services_section('fd-sec', $headingId, frascella_s('cards.label')); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-svc-cards fd-svc-cards--3">
            <?php foreach ($items as $i => $card) : ?>
                <div class="fd-svc-card fd-rv"<?= $style // phpcs:ignore WordPress.Security.EscapeOutput -- an integer. ?>><span class="fd-svc-n"><?= esc_html(sprintf('%02d', $i + 1)) ?></span><div><h3 class="fd-svc-t"><?= frascella_e($card['title']) ?></h3><?php if ($card['text'] !== '') : ?><p style="margin-top: 14px"><?= frascella_html($card['text']) ?></p><?php endif; ?></div></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
