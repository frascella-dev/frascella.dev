<?php
/**
 * A page — the front page too: a page built in Elementor prints its layout, any other
 * page (the privacy notice, a page of text) prints its text on the article's reading layout
 * (template-parts/page-body.php).
 */

defined('ABSPATH') || exit;

get_header();
the_post();
?>
<main id="contenuto">
    <?php frascella_document('single', 'page-body'); ?>
</main>
<?php
get_footer();
