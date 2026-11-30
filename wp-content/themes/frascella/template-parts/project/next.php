<?php
/**
 * The next project (design: SiteProgetto › Prossimo lavoro): its name, big, and its line;
 * it leads to its case study, or to Lavori when it has none yet.
 *
 * $args: project (frascella_work()).
 */

defined('ABSPATH') || exit;

$p = (array) ($args['project'] ?? []);
$next = frascella_works_next((int) ($p['id'] ?? 0));
if ($next === null) {
    return;
}
$url = $next['to'] === 'case' ? (string) $next['href'] : frascella_works_url();
// «Pannello di gestione server — Prodotto mio» reads, small and mono, as one line with a dot.
$parts = array_map('trim', explode('—', (string) $next['kind'], 2));
$line = implode(' · ', array_merge([$parts[0]], isset($parts[1]) ? [mb_strtolower(mb_substr($parts[1], 0, 1)) . mb_substr($parts[1], 1)] : []));
?>
<section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(frascella_s('project.next')) ?>">
    <div class="fd-wrap">
        <a class="fd-next" href="<?= esc_url($url) ?>"><span class="fd-mono"><?= frascella_e(frascella_s('project.next')) ?></span><b><?= frascella_e($next['name']) ?> <?= frascella_arrow('e') ?></b><?php if ($line !== '') : ?><span class="fd-mono"><?= frascella_e($line) ?></span><?php endif; ?></a>
    </div>
</section>
