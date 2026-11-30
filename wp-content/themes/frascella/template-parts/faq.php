<?php
/**
 * A page's questions (design: FAQ): one Chiaro group, drawn by the theme's chiaro/list.php
 * and chiaro/item.php as native `<details>` in `.fd-faq` — no script, every answer has its
 * own address (#its-slug). Chiaro prints the FAQPage JSON-LD for the questions it rendered,
 * once, in the footer; nothing is added here, so there is never a second copy.
 *
 * $args (the widget's settings, or a template's — the article calls it with
 * ['group' => '<slug>', 'layout' => 'split', 'h_title' => 'Domande frequenti']):
 *   group    the Chiaro group's slug. Empty, unknown, or with no published question in
 *            this language: nothing is printed (a note in Elementor's editor)
 *   layout   'full' (default: a section heading, then the questions) | 'split' (an
 *            article's: the title on the left, the questions on the right)
 *   open     'first' | 'none' — default 'first' in full (service pages), 'none' in split
 *   h_num, h_label, h_title, h_aside, h_link, h_url   the heading; empty, the tree's
 *            (Domande · «Domande frequenti»). Split reads only h_title
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$group = sanitize_title((string) ($args['group'] ?? ''));
$split = ($args['layout'] ?? '') === 'split';
$open = in_array($args['open'] ?? '', ['first', 'none'], true) ? (string) $args['open'] : ($split ? 'none' : 'first');

// Search and «Ask us» stay off: a page's questions are a short list, and contact is Agenda's.
$list = $group !== '' && function_exists('chiaro_render')
    ? chiaro_render(['group' => $group, 'search' => false, 'ask' => false, 'heading' => '', 'open' => $open])
    : '';
if ($list === '') {
    if (!frascella_services_editing()) {
        return;
    }
    $list = '<p class="fd-mono">' . frascella_e(frascella_s('faq.empty')) . ($group !== '' ? ' (' . frascella_e($group) . ')' : '') . '</p>';
}

if ($split) {
    $title = (string) frascella_arg($args, 'h_title', frascella_s('faq.title'));
    $headingId = frascella_id($title);
    ?>
<section class="fd-sec fd-sec--tight" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <div class="fd-split"><div><h2 class="fd-h fd-h-3" id="<?= esc_attr($headingId) ?>"><?= frascella_words($title) ?></h2></div><div><?= $list // phpcs:ignore WordPress.Security.EscapeOutput -- Chiaro's templates (the theme's chiaro/) escape. ?></div></div>
    </div>
</section>
    <?php
    return;
}

[$head, $headingId] = frascella_services_head($args, 'faq');
echo frascella_services_section('fd-sec', $headingId, frascella_s('faq.title')); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <?= $list // phpcs:ignore WordPress.Security.EscapeOutput -- Chiaro's templates (the theme's chiaro/) escape. ?>
    </div>
</section>
