<?php
/**
 * A case study (design: SiteProgetto): the page head with the project's facts and cover,
 * then its context, what was done, the results, the gallery and the next project
 * (template-parts/project/). A Theme Builder single, when there is one, takes its place.
 */

defined('ABSPATH') || exit;

get_header();
the_post();
?>
<main id="contenuto">
    <?php frascella_document('single', 'project/body'); ?>
</main>
<?php
get_footer();
