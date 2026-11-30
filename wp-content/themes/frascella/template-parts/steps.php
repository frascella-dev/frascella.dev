<?php
/**
 * The process (design: Process): a timeline — one rule through the row, a square stop where
 * each step starts, its number in mono, a condensed title and two lines. The stops are the
 * stylesheet's (::before), and fill the first time the row is in view: each step is an
 * `.fd-draw`, so the highlight lines' observer marks it (assets/src/lib/draw.ts). The numbers
 * and the stops are decoration: the order is the list's.
 *
 * $args (the widget's settings, or a template's):
 *   items   the steps: title, text. Empty: the tree's four (Ascolto · Progetto · Sviluppo · Online)
 *   h_num, h_label, h_title, h_aside, h_link, h_url   the heading; empty, the tree's
 *           (01 · Metodo · «Come lavoro», no aside)
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$items = frascella_rows($args, 'items', 'steps.items', ['title', 'text']);
if ($items === []) {
    return;
}
[$head, $id] = frascella_services_head($args, 'steps');

echo frascella_services_section('fd-sec', $id, frascella_s('steps.label')); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside.
?>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <ol class="fd-steps">
            <?php foreach ($items as $i => $step) : ?>
                <li class="fd-step fd-rv fd-draw"><span class="fd-step-n" aria-hidden="true"><?= esc_html(sprintf('%02d', $i + 1)) ?></span><h3 class="fd-step-t"><?= frascella_e($step['title']) ?></h3><?php if ($step['text'] !== '') : ?><p><?= frascella_html($step['text']) ?></p><?php endif; ?></li>
            <?php endforeach; ?>
        </ol>
    </div>
</section>
