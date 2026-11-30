<?php
/**
 * The contact section (design: SiteContatti, component Field): the form's card on the
 * left, and beside it what happens after sending and the two other channels, LinkedIn and
 * GitHub. Never an email address or a phone number: contact goes through the form.
 *
 * The form is Agenda's `contatti`, drawn by the theme's overrides (agenda/forms/contatti/):
 * the card, its fields, its refusals and its sent state all come from there. Without
 * Agenda the section still says what happens next and where else to find the owner.
 *
 * The page holding it is the one place the Ultramarine band does not close: it says so
 * while it renders (`frascella_no_cta`, read by the footer).
 *
 * $args (the widget's settings): no choices; the words are the Texts fields, over the tree
 * `contact.*` (inc/content/it/contact.php).
 */

defined('ABSPATH') || exit;

$GLOBALS['frascella_no_cta'] = true;

$form = function_exists('agenda_form') ? agenda_form('contatti') : '';
$steps = array_values(array_filter((array) frascella_t('contact.steps', []), 'is_array'));
$who = frascella_who();

// A profile's address and the name it is known by there: its last path segment
// (linkedin.com/in/efrascella256 → efrascella256).
$social = [];
foreach (['linkedin', 'github'] as $key) {
    $url = (string) ($who[$key] ?? '');
    $path = trim((string) wp_parse_url($url, PHP_URL_PATH), '/');
    if ($url !== '' && $path !== '') {
        $social[] = ['name' => frascella_s('contact.' . $key), 'handle' => basename($path), 'url' => $url];
    }
}
?>
<section class="fd-sec fd-sec--tight" aria-label="<?= esc_attr(frascella_plain(frascella_s('contact.label'))) ?>">
    <div class="fd-wrap">
        <div class="fd-contact">
            <?= $form /* Agenda's form, through the theme's escaped templates */ ?>
            <div class="fd-contact-aside">
                <?php if ($steps !== []) : ?>
                    <div>
                        <h2 class="fd-label fd-contact-k"><?= frascella_e(frascella_s('contact.next')) ?></h2>
                        <ol class="fd-aside-steps">
                            <?php foreach ($steps as $i => $step) : ?>
                                <li>
                                    <b aria-hidden="true"><?= esc_html(sprintf('%02d', $i + 1)) ?></b>
                                    <div>
                                        <h3 class="fd-step-t"><?= frascella_words((string) ($step['title'] ?? '')) ?></h3>
                                        <p><?= frascella_html((string) ($step['text'] ?? '')) ?></p>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ol>
                    </div>
                <?php endif; ?>
                <?php if ($social !== []) : ?>
                    <div>
                        <h2 class="fd-label fd-contact-k fd-contact-k--tight"><?= frascella_e(frascella_s('contact.social')) ?></h2>
                        <div class="fd-social">
                            <?php foreach ($social as $link) : ?>
                                <a href="<?= esc_url($link['url']) ?>"<?= frascella_target($link['url']) ?>><?= frascella_e($link['name']) ?> <small><?= frascella_e($link['handle']) ?> <?= frascella_arrow('ne') ?></small></a>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
