<?php
/**
 * Everything below the page: the Ultramarine band that closes it (not on the contact
 * page), then the Theme Builder's footer where the site has built one, the theme's own
 * otherwise. A template that wants no footer (a step of a form) sets
 * $GLOBALS['frascella_no_footer'].
 */

defined('ABSPATH') || exit;

if (frascella_wants_cta()) {
    get_template_part('template-parts/cta');
}
if (empty($GLOBALS['frascella_no_footer']) && !frascella_location('footer')) {
    get_template_part('template-parts/footer');
}
?>
        </div>
        <?php wp_footer(); ?>
    </body>
</html>
