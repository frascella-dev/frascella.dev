<?php
/**
 * The Home's hero (design: SiteHome › hero, Portrait, KineticName): the mono top line with
 * the name, the role and a live clock in Rome's time; the one H1, a row per line, each
 * rising out of its own mask; the lede, the button to Contatti and the link down to the
 * works; the portrait as a tilted sticker, redrawn by WebGL as the pointer moves over it,
 * with its turning «ciao» badge; and the surname across the whole column, which thins out
 * where the pointer passes (assets/src/lib: clock, portrait, kinetic).
 *
 * $args: the widget's settings. Every word is a field (hero.*): see the plugin's
 * inc/elementor/sections/20-home.php.
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$headingId = frascella_id('hero');
$badge = frascella_id('badge');
$photo = frascella_img('ritratto-mosso.webp');

// The rows of the title. The row with the circled words is not masked (`--free`): the
// circle is drawn around them and would be cut by the mask's edge.
$rows = array_values(array_filter(array_map('trim', preg_split('/\R/u', frascella_s('hero.title')) ?: []), static fn (string $row): bool => $row !== ''));

// The time it is in Taranto when the page is made; the script keeps it ticking.
$now = new DateTimeImmutable('now', new DateTimeZone('Europe/Rome'));
$kinetic = frascella_plain(frascella_s('hero.kinetic'));
?>
<section class="fd-hero" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap fd-hero-meta fd-mono">
        <span><?= frascella_e(frascella_s('hero.name')) ?></span>
        <span class="fd-hide-m"><?= frascella_e(frascella_s('hero.role')) ?></span>
        <span class="fd-clock"><?= frascella_e($now->format('H:i:s T')) ?></span>
    </div>
    <div class="fd-wrap fd-hero-grid">
        <div>
            <h1 class="fd-h fd-hero-title" id="<?= esc_attr($headingId) ?>">
                <?php foreach ($rows as $i => $row) : ?>
                    <span class="fd-line<?= preg_match('#<(mark|u)>#', $row) ? ' fd-line--free' : '' ?>"><span><?= frascella_words($row, 'load') . ($i < count($rows) - 1 ? ' ' : '') ?></span></span>
                <?php endforeach; ?>
            </h1>
            <p class="fd-lede fd-hero-lede"><?= frascella_words(frascella_s('hero.lede'), 'load') ?></p>
            <div class="fd-hero-ctas">
                <?= frascella_button(frascella_s('hero.cta'), frascella_contact_url(), ['big' => true]) ?>
                <?= frascella_link(frascella_s('hero.works'), '#lavori', ['arrow' => '']) ?>
            </div>
        </div>
        <div class="fd-portrait-wrap">
            <div class="fd-portrait">
                <img src="<?= esc_url($photo) ?>" alt="<?= esc_attr(frascella_plain(frascella_s('hero.alt'))) ?>" width="512" height="512" fetchpriority="high" decoding="async">
                <canvas data-src="<?= esc_url($photo) ?>" aria-hidden="true"></canvas>
            </div>
            <div class="fd-badge" aria-hidden="true">
                <svg viewBox="0 0 132 132" focusable="false"><defs><path id="<?= esc_attr($badge) ?>" d="M66 66 m-48 0 a48 48 0 1 1 96 0 a48 48 0 1 1 -96 0"></path></defs><text><textPath href="#<?= esc_attr($badge) ?>"><?= frascella_e(frascella_s('hero.badge')) ?></textPath></text></svg>
                <b><?= frascella_e(frascella_s('hero.hello')) ?></b>
            </div>
        </div>
    </div>
    <?php if ($kinetic !== '') : ?>
        <div class="fd-wrap fd-kin" aria-hidden="true">
            <div class="fd-kin-clip"><p class="fd-kin-word"><?php foreach (mb_str_split($kinetic) as $letter) : ?><span><?= frascella_e($letter) ?></span><?php endforeach; ?></p></div>
        </div>
    <?php endif; ?>
</section>
