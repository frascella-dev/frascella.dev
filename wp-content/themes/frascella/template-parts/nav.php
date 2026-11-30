<?php
/**
 * The header on every page (design: SiteHeader, components/Header): the EF mark alone
 * (no wordmark), the pill nav of four pages centred on the viewport, the availability
 * label and the one filled button; below 960 px an Ink «Menu» pill opens the Ultramarine
 * sheet. It also carries the custom cursor, so every page has it.
 *
 * The links are the «Principale» menu (Appearance → Menus), one per language; the sheet
 * adds Home before them, numbered, the page being read underlined; then the «Servizi»
 * menu (the footer's), the one contact button (so Contatti is not a big link too), and
 * LinkedIn, GitHub and the language selector at its foot. The script (lib/header.ts) sets
 * `data-scrolled`, opens and closes the sheet (keeping focus inside it and the page behind
 * inert), moves the cursor and the magnetic buttons.
 *
 * The language selector («IT · EN», mono labels) stands before the menu button, and at the
 * foot of the sheet, where it takes over while the sheet is open. Each code leads to this
 * page in that language, or to that language's home when the page has no translation
 * (Polylang, through frascella_alternates(): the head's hreflang reads the same list).
 */

defined('ABSPATH') || exit;

$links = frascella_menu('primary');
$services = frascella_menu('services');
$who = frascella_who();
$contact = frascella_contact_url();
// The sheet's big links: Home, then the menu. Contatti is its button, under the services.
$sheet = array_merge(
    [['label' => frascella_s('crumbs.home'), 'url' => home_url('/'), 'current' => is_front_page()]],
    $links,
);
$languages = frascella_alternates();
$selector = static function () use ($languages): string {
    if (count($languages) < 2) {
        return '';
    }
    $links = [];
    foreach ($languages as $language) {
        // The code is what the design shows; the language's own name follows it for
        // screen readers, in that language.
        $links[] = sprintf(
            '<a href="%s" hreflang="%s" lang="%s"%s>%s<span class="fd-sr"> — %s</span></a>',
            esc_url($language['url']),
            esc_attr($language['locale']),
            esc_attr($language['locale']),
            $language['current'] ? ' aria-current="true"' : '',
            frascella_e(strtoupper($language['locale'])),
            frascella_e($language['endonym']),
        );
    }

    return '<div class="fd-lang" role="group" aria-label="' . esc_attr(frascella_s('lang.label')) . '">' . implode('<span aria-hidden="true">·</span>', $links) . '</div>';
};
?>
<a class="fd-btn fd-skip" href="#contenuto"><?= frascella_e(frascella_s('nav.skip')) ?></a>
<header class="fd-header" data-scrolled="false">
    <div class="fd-wrap fd-header-in">
        <a class="fd-brand" href="<?= esc_url(home_url('/')) ?>" aria-label="<?= esc_attr(frascella_s('nav.home')) ?>">
            <?= frascella_mark('bone') // phpcs:ignore WordPress.Security.EscapeOutput -- built from the tokens. ?>
        </a>
        <?php if ($links !== []) : ?>
            <nav class="fd-nav" aria-label="<?= esc_attr(frascella_s('nav.label')) ?>">
                <?php foreach ($links as $link) : ?>
                    <a href="<?= esc_url($link['url']) ?>"<?= $link['current'] ? ' aria-current="page"' : '' ?>><?= frascella_scrib(frascella_e($link['label']), 'circle', '', true) ?></a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>
        <div class="fd-header-end">
            <span class="fd-status"><i aria-hidden="true"></i><?= frascella_e(frascella_s('nav.status')) ?></span>
            <?= $selector() // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
            <a class="fd-btn fd-magnet" href="<?= esc_url($contact) ?>"<?= frascella_is_current($contact) ? ' aria-current="page"' : '' ?>><span class="fd-roll"><span><?= frascella_e(frascella_s('nav.cta')) ?></span></span></a>
            <button class="fd-menu-btn" type="button" aria-expanded="false" aria-controls="menu" data-open-label="<?= esc_attr(frascella_s('nav.open')) ?>" data-close-label="<?= esc_attr(frascella_s('nav.close')) ?>"><span><?= frascella_e(frascella_s('nav.open')) ?></span><i aria-hidden="true"></i></button>
        </div>
    </div>
</header>
<div class="fd-menu" id="menu" data-open="false">
    <nav class="fd-menu-nav" aria-label="<?= esc_attr(frascella_s('nav.sheet')) ?>">
        <?php foreach ($sheet as $i => $link) : ?>
            <?php // The page being read is underlined, drawn as the sheet opens. ?>
            <a href="<?= esc_url($link['url']) ?>"<?= $link['current'] ? ' aria-current="page"' : '' ?>><?= $link['current'] ? frascella_scrib(frascella_e($link['label'])) : frascella_e($link['label']) // phpcs:ignore WordPress.Security.EscapeOutput -- escaped inside. ?><small><?= frascella_e(sprintf('%02d', $i + 1)) ?></small></a>
        <?php endforeach; ?>
    </nav>
    <?php if ($services !== []) : ?>
        <div class="fd-menu-svc">
            <p class="fd-label" id="menu-servizi"><?= frascella_e(frascella_s('footer.services')) ?></p>
            <ul aria-labelledby="menu-servizi">
                <?php foreach ($services as $link) : ?>
                    <li><a href="<?= esc_url($link['url']) ?>"<?= $link['current'] ? ' aria-current="page"' : '' ?>><?= frascella_e($link['label']) ?></a></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>
    <a class="fd-btn fd-btn--light fd-btn--big fd-menu-cta" href="<?= esc_url($contact) ?>"<?= frascella_is_current($contact) ? ' aria-current="page"' : '' ?>><?= frascella_e(frascella_s('nav.sheetCta')) ?> <?= frascella_arrow('ne') // phpcs:ignore WordPress.Security.EscapeOutput -- fixed markup. ?></a>
    <div class="fd-menu-foot">
        <?php if ($who['linkedin'] !== '') : ?><a href="<?= esc_url($who['linkedin']) ?>" target="_blank" rel="noopener">LinkedIn ↗</a><?php endif; ?>
        <?php if ($who['github'] !== '') : ?><a href="<?= esc_url($who['github']) ?>" target="_blank" rel="noopener">GitHub ↗</a><?php endif; ?>
        <?= $selector() // phpcs:ignore WordPress.Security.EscapeOutput -- built from escaped parts. ?>
    </div>
</div>
<div class="fd-cursor" aria-hidden="true"><span class="fd-cursor-dot"></span></div>
