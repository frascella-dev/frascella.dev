<?php
/**
 * The tools by kind (design: SiteChiSono › Strumenti): the heading with the link to the
 * Home's playground, then one column per kind — the coloured dot of the legend, the kind,
 * its tools. The list is the playground's own (stack.balls), the grin left out.
 *
 * $args: the widget's settings (the heading's h_* fields; the kinds' names are fields too).
 * The link's address, empty, is the Home's #stack.
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
[$head, $id] = frascella_home_head($args, 'toolset', frascella_home_url() . '#stack');
$kinds = frascella_stack_by_kind();
if ($kinds === []) {
    return;
}
?>
<section class="fd-sec"<?= $id !== '' ? ' aria-labelledby="' . esc_attr($id) . '"' : '' ?>>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <div class="fd-toolset">
            <?php foreach ($kinds as $kind => $tools) : ?>
                <div class="fd-rv">
                    <h3 class="fd-label"><i class="fd-dot-<?= esc_attr($kind) ?>" aria-hidden="true"></i><?= frascella_e(frascella_s('stack.groups.' . $kind)) ?></h3>
                    <ul>
                        <?php foreach ($tools as $tool) : ?>
                            <li><?= frascella_e($tool) ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
