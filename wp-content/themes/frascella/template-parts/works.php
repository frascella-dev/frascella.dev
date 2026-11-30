<?php
/**
 * The works (design: ProjectCard), in one of two layouts:
 *
 * - `stack` (the Home): the first projects as big cards that stack as the page scrolls,
 *   each on its ground (Sand, Ink, Ultramarine by order, or the project's own), under the
 *   section's heading with «Tutti i lavori».
 * - `grid` (Lavori): every project, two to a row, with the chips that filter them by kind
 *   (lib/filters.ts; without JavaScript every project shows).
 *
 * A project with a case study leads to it, one with only a live site leads there, and one
 * with neither says it is on its way. A screenshot is the featured image, or the frame's
 * bracket placeholder until there is one.
 *
 * $args (the widget's settings):
 *   layout   'stack' | 'grid'
 *   count    how many (empty: 3 cards, every project in the grid)
 *   h_*      the heading (frascella_widget_head()); in the grid an empty title is no heading
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$grid = ($args['layout'] ?? 'stack') === 'grid';
$count = (int) frascella_arg($args, 'count', $grid ? 0 : 3);
$works = frascella_works(max(0, $count));
$head = frascella_widget_head($args, $grid ? '' : 'works', frascella_works_url());
// The heading's id, for the section's aria-labelledby: the one the heading was printed with.
$headId = preg_match('/ id="([^"]+)"/', $head, $m) ? $m[1] : '';
$labelled = $headId !== '' ? ' aria-labelledby="' . esc_attr($headId) . '"' : ' aria-label="' . esc_attr(frascella_s('works.list')) . '"';
$grounds = ['sand' => '', 'ink' => ' fd-card--ink', 'ultra' => ' fd-card--ultra'];
$order = array_keys($grounds);

/** The status pill: the pulsing dot when online, the empty one while in progress. */
$status = static fn (array $p): string => '<span class="fd-status"><i' . ($p['status'] === 'wip' ? ' data-s="wip"' : '') . ' aria-hidden="true"></i>' . frascella_e($p['status_label']) . '</span>';
$tags = static fn (array $p): string => $p['tags'] === [] ? '' : '<ul class="fd-tags">' . implode('', array_map(static fn (string $t): string => '<li class="fd-tag">' . frascella_e($t) . '</li>', $p['tags'])) . '</ul>';
?>
<?php if (!$grid) : ?>
<section class="fd-sec fd-sec--tight" id="lavori"<?= $labelled // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <?php if ($works === []) : ?>
            <p class="fd-mono"><?= frascella_e(frascella_s('works.none')) ?></p>
        <?php else : ?>
            <div class="fd-cards">
                <?php foreach ($works as $i => $p) :
                    $ground = isset($grounds[$p['ground']]) ? $p['ground'] : $order[$i % count($order)];
                    $desc = $p['kind'] !== '' && !preg_match('/[.!?…]$/u', $p['kind']) ? $p['kind'] . '.' : $p['kind'];
                    ?>
                    <article class="fd-card<?= esc_attr($grounds[$ground]) ?>">
                        <div class="fd-card-info">
                            <div>
                                <div class="fd-card-top"><span class="fd-mono"><?= frascella_e(sprintf('%02d / %02d', $i + 1, count($works))) ?></span><?= $status($p) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the closure. ?></div>
                                <?php // A long name one step down: a domain holds on one line, a name of a few words on two. ?>
                                <h3 class="fd-card-name"<?= mb_strlen($p['name']) > 12 ? ' style="font-size: min(var(--fs-t4), 10.5cqi)"' : '' ?>><?= frascella_e($p['name']) ?></h3>
                                <?php if ($desc !== '') : ?><p class="fd-card-desc"><?= frascella_e($desc) ?></p><?php endif; ?>
                            </div>
                            <div class="fd-card-foot">
                                <?= $tags($p) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the closure. ?>
                                <?php if ($p['to'] === 'case') : ?>
                                    <?= frascella_link(frascella_s('works.read'), $p['href'], ['arrow' => 'ne']) ?>
                                <?php elseif ($p['to'] === 'site') : ?>
                                    <?= frascella_link($p['host'], $p['href']) ?>
                                <?php else : ?>
                                    <span class="fd-mono"><?= frascella_e($p['coming'] ?: frascella_s('works.comingShort')) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?= frascella_shot((int) $p['image'], $p['shot'], ['bar' => $p['bar'], 'alt' => '']) ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php else :
    $kinds = frascella_works_kinds($works);
    $list = frascella_id('lavori-elenco');
    // Under a heading of its own the projects' names are one level down.
    $tag = $head !== '' ? 'h3' : 'h2';
    ?>
<section class="fd-sec fd-sec--tight"<?= $labelled // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>>
    <div class="fd-wrap">
        <?= $head // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
        <?php if ($works === []) : ?>
            <p class="fd-mono"><?= frascella_e(frascella_s('works.none')) ?></p>
        <?php else : ?>
            <?php if (count($kinds) > 1) : ?>
                <div class="fd-filters" role="group" aria-label="<?= esc_attr(frascella_s('works.filters')) ?>" data-for="<?= esc_attr($list) ?>">
                    <button class="fd-chip" type="button" data-filter="all" aria-pressed="true"><?= frascella_e(frascella_s('works.all')) ?><span class="fd-chip-n"><?= count($works) ?></span></button>
                    <?php foreach ($kinds as $kind) : ?>
                        <button class="fd-chip" type="button" data-filter="<?= esc_attr($kind['slug']) ?>" aria-pressed="false"><?= frascella_e($kind['name']) ?><span class="fd-chip-n"><?= (int) $kind['count'] ?></span></button>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
            <div class="fd-works-grid" id="<?= esc_attr($list) ?>">
                <?php foreach ($works as $p) :
                    $el = $p['href'] !== '' ? 'a' : 'div';
                    $attrs = ' data-kinds="' . esc_attr(implode(' ', array_column($p['kinds'], 'slug'))) . '"';
                    if ($el === 'a') {
                        $attrs .= ' href="' . esc_url($p['href']) . '"' . frascella_target($p['href']);
                    }
                    ?>
                    <<?= $el ?> class="fd-work fd-rv"<?= $attrs // phpcs:ignore WordPress.Security.EscapeOutput -- escaped above. ?>>
                        <?= frascella_shot((int) $p['image'], $p['shot'], ['bar' => $p['bar'], 'alt' => '', 'sizes' => '(max-width: 1100px) 100vw, 50vw']) ?>
                        <div class="fd-work-row">
                            <div>
                                <<?= $tag ?> class="fd-work-name"><?= frascella_e($p['name']) ?></<?= $tag ?>>
                                <?php if ($p['kind'] !== '') : ?><p class="fd-work-kind"><?= frascella_e($p['kind']) ?></p><?php endif; ?>
                            </div>
                            <?= $status($p) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the closure. ?>
                        </div>
                        <div class="fd-work-row">
                            <?= $tags($p) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in the closure. ?>
                            <?php if ($p['to'] === 'case') : ?>
                                <span class="fd-link"><?= frascella_e(frascella_s('works.read')) ?> <?= frascella_arrow('e') ?></span>
                            <?php elseif ($p['to'] === 'site') : ?>
                                <span class="fd-link"><?= frascella_e(frascella_s('works.visit')) ?> <?= frascella_arrow('ne') ?></span>
                            <?php else : ?>
                                <span class="fd-mono"><?= frascella_e($p['coming'] ?: frascella_s('works.coming')) ?></span>
                            <?php endif; ?>
                        </div>
                    </<?= $el ?>>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php endif; ?>
