<?php
/**
 * A state (design: States, `.fd-state`): the breadcrumb, then the mono line with the status
 * («Errore 403 · Non autorizzato»), the H1 — one doodled word, or the square stop for
 * «Eh, volevi■» — and one line in the first person, beside the drawn scene, which draws
 * itself once (the 403's finger then wags). Under them the ways out: four pages that
 * answer, numbered, no search box. A page with a password puts its form under the line.
 *
 * $args:
 *   kind  a key of frascella_states() (inc/states.php); its status and detail come from
 *         frascella_state(), set by whoever printed the page (the 404: is_404())
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$states = frascella_states();
$kind = isset($states[$args['kind'] ?? '']) ? (string) $args['kind'] : 'notfound';
$words = $states[$kind]['words'];
$current = frascella_state() ?? [];
$status = (int) ($current['status'] ?? ($kind === 'notfound' && is_404() ? 404 : 0));
$detail = (string) ($current['detail'] ?? '');
$headingId = frascella_id('state');
$waysId = frascella_id('state-ways');

$label = frascella_s("$words.label");
if ($status >= 400) {
    $label = sprintf(frascella_s('states.code'), $status) . ' · ' . $label;
}
$ways = [
    'home' => frascella_home_url(),
    'works' => frascella_works_url(),
    'services' => frascella_page_url('servizi'),
    'contact' => frascella_contact_url(),
];
?>
<section class="fd-state fd-state--<?= esc_attr($kind) ?>" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <nav class="fd-crumbs" aria-label="<?= esc_attr(frascella_s('crumbs.label')) ?>"><a href="<?= esc_url(frascella_home_url()) ?>"><?= frascella_e(frascella_s('crumbs.home')) ?></a><span aria-hidden="true">/</span><span aria-current="page"><?= frascella_e(frascella_s("$words.crumb")) ?></span></nav>
        <div class="fd-state-main">
            <div class="fd-state-copy">
                <p class="fd-label"><?= frascella_e($label) ?></p>
                <h1 class="fd-h fd-state-t" id="<?= esc_attr($headingId) ?>"><span class="fd-line fd-line--free"><span><?= frascella_words(frascella_s("$words.title"), 'load') // phpcs:ignore WordPress.Security.EscapeOutput -- escaped words with their marks. ?></span></span></h1>
                <p class="fd-state-lede"><?= frascella_e(frascella_s("$words.lede")) ?></p>
                <?php if ($detail !== '') : ?>
                    <p class="fd-state-detail"><?= frascella_e(sprintf(frascella_s("$words.detail", '%s'), $detail)) ?></p>
                <?php endif; ?>
                <?php if ($kind === 'locked') : $fieldId = frascella_id('state-password'); ?>
                    <form class="fd-state-form" action="<?= esc_url(site_url('wp-login.php?action=postpass', 'login_post')) ?>" method="post">
                        <div class="fd-field">
                            <label class="fd-label" for="<?= esc_attr($fieldId) ?>"><?= frascella_e(frascella_s("$words.field")) ?></label>
                            <input class="fd-input" id="<?= esc_attr($fieldId) ?>" name="post_password" type="password" autocomplete="current-password" required />
                        </div>
                        <button class="fd-btn fd-magnet" type="submit"><?= frascella_e(frascella_s("$words.submit")) ?> <?= frascella_arrow('e') // phpcs:ignore WordPress.Security.EscapeOutput -- a fixed SVG. ?></button>
                    </form>
                <?php endif; ?>
            </div>
            <div class="fd-state-art" aria-hidden="true"><?php get_template_part('template-parts/illustration', null, ['name' => $states[$kind]['scene']]); ?></div>
        </div>
        <nav class="fd-state-ways" aria-labelledby="<?= esc_attr($waysId) ?>">
            <h2 class="fd-label" id="<?= esc_attr($waysId) ?>"><?= frascella_e(frascella_s('states.ways.label')) ?></h2>
            <ol>
                <?php foreach ($ways as $key => $url) : ?>
                    <li>
                        <a class="fd-state-way" href="<?= esc_url($url) ?>">
                            <span class="fd-state-way-name"><?= frascella_scrib(frascella_e(frascella_s("states.ways.$key.name")), 'under', '', true) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped word and a fixed SVG. ?></span>
                            <span class="fd-state-way-text"><?= frascella_e(frascella_s("states.ways.$key.text")) ?></span>
                            <?= frascella_arrow('e') // phpcs:ignore WordPress.Security.EscapeOutput -- a fixed SVG. ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ol>
        </nav>
    </div>
</section>
