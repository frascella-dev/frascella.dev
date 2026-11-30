<?php
/**
 * The footer on every page (design: SiteFooter, components/Footer): an Ink block with
 * rounded top corners, in three bands. On top the EF mark (Bone, its dot Ultramarine Light),
 * leading home, and «Torna su» at the other end; then the claim with its drawn underline and
 * three columns of links — every page, every service landing page (internal links), the two
 * profiles — their labels level with the claim's first line; last the mono bottom line.
 *
 * No email and no telephone: contact goes through the form.
 */

defined('ABSPATH') || exit;

$who = frascella_who();
$pages = array_merge(frascella_menu('primary'), [['label' => frascella_s('nav.contact'), 'url' => frascella_contact_url(), 'current' => false]]);
$services = frascella_menu('services');
$privacy = frascella_privacy_url();
$cookie = function_exists('frascella_cookie_url') ? frascella_cookie_url() : '';
?>
<footer class="fd-footer fd-on-ink">
    <div class="fd-wrap">
        <div class="fd-foot-head">
            <a class="fd-foot-brand" href="<?= esc_url(home_url('/')) ?>" aria-label="<?= esc_attr(frascella_s('nav.home')) ?>"><?= frascella_mark('ink') // phpcs:ignore WordPress.Security.EscapeOutput -- built from the tokens. ?></a>
            <a class="fd-btn fd-btn--light fd-magnet" href="#top"><?= frascella_e(frascella_s('footer.top')) ?> <?= frascella_arrow('n') ?></a>
        </div>
        <div class="fd-foot-top">
            <div class="fd-foot-claim">
                <p><?= frascella_words(frascella_s('footer.claim')) ?></p>
            </div>
            <div class="fd-foot-col">
                <h3><?= frascella_e(frascella_s('footer.pages')) ?></h3>
                <ul>
                    <?php foreach ($pages as $link) : ?>
                        <li><a href="<?= esc_url($link['url']) ?>"><span class="fd-roll"><span><?= frascella_e($link['label']) ?></span></span></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <?php if ($services !== []) : ?>
                <div class="fd-foot-col">
                    <h3><?= frascella_e(frascella_s('footer.services')) ?></h3>
                    <ul>
                        <?php foreach ($services as $link) : ?>
                            <li><a href="<?= esc_url($link['url']) ?>"><span class="fd-roll"><span><?= frascella_e($link['label']) ?></span></span></a></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <?php if ($who['linkedin'] !== '' || $who['github'] !== '') : ?>
                <div class="fd-foot-col">
                    <h3><?= frascella_e(frascella_s('footer.follow')) ?></h3>
                    <ul>
                        <?php foreach (['linkedin' => 'LinkedIn', 'github' => 'GitHub'] as $key => $name) : ?>
                            <?php if ($who[$key] !== '') : ?>
                                <li><a href="<?= esc_url($who[$key]) ?>" target="_blank" rel="noopener"><?= frascella_e($name) ?> <?= frascella_arrow('ne') ?></a></li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
        </div>
        <div class="fd-foot-bottom fd-mono">
            <span><?= frascella_e(frascella_s('footer.legal')) ?></span>
            <?php if ($privacy !== '' || $cookie !== '') : ?>
                <span>
                    <?php if ($privacy !== '') : ?><a href="<?= esc_url($privacy) ?>"><?= frascella_e(frascella_s('footer.privacy')) ?></a><?php endif; ?>
                    <?php if ($privacy !== '' && $cookie !== '') : ?> · <?php endif; ?>
                    <?php if ($cookie !== '') : ?><a href="<?= esc_url($cookie) ?>"><?= frascella_e(frascella_s('footer.cookie')) ?></a><?php endif; ?>
                </span>
            <?php endif; ?>
        </div>
    </div>
</footer>
