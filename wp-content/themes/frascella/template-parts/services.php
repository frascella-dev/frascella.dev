<?php
/**
 * The services (design: ServiceRow), in one of two shapes:
 *   rows   Home: the section's heading, then a full-width row per service, each a link
 *          to its page — or to Servizi while it has none (`fd-svc-list`);
 *   cards  Servizi: a card per service with its tags, right under the page's H1, so no
 *          heading of its own unless one is typed. A service with a page is a link card;
 *          one without is a card that says its page is on the way (`fd-svc-cards`).
 *
 * $args (the widget's settings, or a template's):
 *   layout   'rows' (default) | 'cards'
 *   items    the services: title, text (the row's line), card_text (the card's; empty:
 *            text), tags (one line, comma-separated), url (empty: no page yet), link (the
 *            card's link words; empty: «Scopri il servizio»). Empty: the tree's four
 *   h_num, h_label, h_title, h_aside, h_link, h_url   the heading (frascella_heading_controls());
 *            empty, each says the tree's — in rows only; cards print a heading only when
 *            its title is typed
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$cards = ($args['layout'] ?? '') === 'cards';
$items = frascella_services_items($args);
if ($items === []) {
    return;
}
$servizi = frascella_page_url('servizi');

if ($cards) {
    [$head, $headingId] = trim((string) ($args['h_title'] ?? '')) !== '' ? frascella_services_head($args, '') : ['', ''];
    $tag = $head !== '' ? 'h3' : 'h2';
    echo frascella_services_section('fd-sec fd-sec--tight', $headingId, frascella_s('services.label')); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
    ?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-svc-cards">
            <?php foreach ($items as $i => $item) :
                $text = $item['card_text'] !== '' ? $item['card_text'] : $item['text'];
                $body = sprintf(
                    '<div><span class="fd-svc-n">%1$02d</span><%2$s class="fd-svc-t" style="margin-top: 18px">%3$s</%2$s>%4$s</div>',
                    $i + 1,
                    $tag,
                    frascella_e($item['title']),
                    $text !== '' ? '<p style="margin-top: 16px">' . frascella_html($text) . '</p>' : '',
                );
                $tags = '';
                foreach (frascella_services_tags($item['tags']) as $t) {
                    $tags .= '<li class="fd-tag">' . frascella_e($t) . '</li>';
                }
                $tags = $tags !== '' ? '<ul class="fd-tags">' . $tags . '</ul>' : '';
                ?>
                <?php if ($item['url'] !== '') : ?>
                    <a class="fd-svc-card fd-rv" href="<?= esc_url($item['url']) ?>"<?= frascella_target($item['url']) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped attributes. ?>>
                        <?= $body // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
                        <div class="fd-work-row"><?= $tags // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?><span class="fd-link"><?= frascella_e($item['link'] !== '' ? $item['link'] : frascella_s('services.more')) ?> <?= frascella_arrow(frascella_is_external($item['url']) ? 'ne' : 'e') // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup. ?></span></div>
                    </a>
                <?php else : ?>
                    <div class="fd-svc-card fd-rv">
                        <?= $body // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
                        <div class="fd-work-row"><?= $tags // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?><span class="fd-mono"><?= frascella_e(frascella_s('services.soon')) ?></span></div>
                    </div>
                <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
    <?php
    return;
}

[$head, $headingId] = frascella_services_head($args, 'services', $servizi);
// `#servizi` is Home's anchor for the section (design: SiteHome).
echo frascella_services_section('fd-sec', $headingId, frascella_s('services.label'), ' id="servizi"'); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-svc-list">
            <?php foreach ($items as $i => $item) :
                // A service without a page of its own is still a row to follow: to Servizi.
                $url = $item['url'] !== '' ? $item['url'] : $servizi;
                ?>
                <a class="fd-svc" href="<?= esc_url($url) ?>"<?= frascella_target($url) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped attributes. ?>><span class="fd-svc-n"><?= esc_html(sprintf('%02d', $i + 1)) ?></span><span class="fd-svc-t"><?= frascella_e($item['title']) ?></span><?php if ($item['text'] !== '') : ?><span class="fd-svc-d"><?= frascella_html($item['text']) ?></span><?php endif; ?><span class="fd-arrow-ic" aria-hidden="true"><?= frascella_arrow('e') // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup. ?></span></a>
            <?php endforeach; ?>
        </div>
    </div>
</section>
