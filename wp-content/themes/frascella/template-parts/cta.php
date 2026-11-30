<?php
/**
 * The Ultramarine band that closes every page before the footer (design: CTA): the mono
 * kicker, «Parliamone■», one line and the light button to Contatti; on the right the drawn
 * scene «Parliamone» (a talk that becomes a site), which draws itself as it enters the
 * screen and whose bubble tilts on hover. Never on the contact page.
 */

defined('ABSPATH') || exit;

$headingId = frascella_id('cta');
?>
<section class="fd-sec fd-sec--tight" aria-labelledby="<?= esc_attr($headingId) ?>">
    <div class="fd-wrap">
        <div class="fd-cta fd-on-ultra">
            <div class="fd-cta-copy">
                <p class="fd-label"><?= frascella_e(frascella_s('cta.label')) ?></p>
                <h2 class="fd-h" id="<?= esc_attr($headingId) ?>"><?= frascella_e(frascella_s('cta.title')) ?><span class="fd-stop" aria-hidden="true" style="background: var(--bone)"></span></h2>
                <p><?= frascella_e(frascella_s('cta.text')) ?></p>
                <?= frascella_button(frascella_s('cta.button'), frascella_contact_url(), ['light' => true, 'big' => true]) ?>
            </div>
            <div class="fd-cta-art" aria-hidden="true"><?php get_template_part('template-parts/illustration', null, ['name' => 'parliamone']); ?></div>
        </div>
    </div>
</section>
