<?php
/**
 * A list of what is included, each line with a drawn check (design: SiteServizio «Cosa
 * include»; the case studies use the same list).
 *
 * $args (the widget's settings, or a template's):
 *   items   the lines: text. Empty: the tree's (what a site includes)
 *   h_num, h_label, h_title, h_aside, h_link, h_url   the heading; empty, the tree's
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$items = frascella_rows($args, 'items', 'checks.items', ['text']);
if ($items === []) {
    return;
}
[$head, $headingId] = frascella_services_head($args, 'checks');

echo frascella_services_section('fd-sec', $headingId, frascella_s('checks.label')); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <ul class="fd-checks">
            <?php foreach ($items as $line) : ?>
                <li><?= frascella_doodle('check') // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup. ?><span><?= frascella_html($line['text']) ?></span></li>
            <?php endforeach; ?>
        </ul>
    </div>
</section>
