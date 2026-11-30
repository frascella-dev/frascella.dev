<?php
/**
 * Not found (design: States): the state says so, draws it and offers four ways out; the
 * footer stays, so every page of the site is still one click away. No closing band: this
 * is nobody's document (noindex, inc/head.php). The other states are inc/states.php.
 */

defined('ABSPATH') || exit;

get_header();
?>
<main id="contenuto">
    <?php if (!frascella_location('single')) : ?>
        <?php get_template_part('template-parts/not-found'); ?>
    <?php endif; ?>
</main>
<?php
get_footer();
