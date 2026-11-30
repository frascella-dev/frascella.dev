<?php

/**
 * The facts, the addresses, the pages and the menus.
 *
 * Every fact is one the owner gave (the previous site, approved: src/i18n.ts at 2.0.0) or
 * the design states; nothing else. The email is never printed on the pages (the design:
 * contact goes through the form); the privacy notice names it as the controller's address,
 * and Agenda sends new requests to it.
 */

defined('ABSPATH') || exit;

update_option('frascella_facts', array_merge([
    'name' => 'Emanuele Frascella',
    'role' => 'Software engineer',
    'city' => 'Taranto',
    'region' => 'Puglia',
    'country' => 'IT',
    'vat' => '03462650734',
    // The business's public address: new requests from the form, the Reply-To of the
    // emails to the people who write, the privacy notice. The owner's own is never published.
    'email' => 'info@frascella.dev',
    'linkedin' => 'https://www.linkedin.com/in/efrascella256/',
    'github' => 'https://github.com/manuto276',
], array_filter((array) get_option('frascella_facts', []))));

update_option('blogname', 'frascella.dev');
update_option('blogdescription', 'Siti web e app su misura a Taranto');
update_option('timezone_string', 'Europe/Rome');
update_option('date_format', 'j F Y');
// Through WP_Rewrite, not update_option: it read both at boot, and the flush at the end of
// tools/site.php writes the rules from what it holds. The category taxonomy took its base at
// init too, so it is registered again (as `wp rewrite structure` does). Without this a first
// run left the categories under /category/ and /blog/categoria/… answered 404.
global $wp_rewrite;
$wp_rewrite->set_permalink_structure('/%postname%/');
// The blog's categories under /blog/: «/blog/categoria/wordpress/» (design: Pages and SEO).
$wp_rewrite->set_category_base('blog/categoria');
create_initial_taxonomies();
update_option('posts_per_page', 9);
// No comments anywhere: the design has none, and a form nobody answers is a spam funnel.
update_option('default_comment_status', 'closed');
update_option('default_ping_status', 'closed');
// An image is an image, not a page of its own (thin pages in the index).
update_option('wp_attachment_pages_enabled', 0);

/** The language of what is created here (Polylang, Italian only). */
$lang = static function (int $id): void {
    if ($id > 0 && function_exists('pll_set_post_language')) {
        pll_set_post_language($id, 'it');
    }
};

$pages = [];
$pages['home'] = frascella_seed_page('Home', 'home', 0, 'Siti web e app su misura a Taranto: progetto e sviluppo siti e applicazioni veloci, facili da trovare su Google e da aggiornare.');
$pages['lavori'] = frascella_seed_page('Lavori', 'lavori', 0, 'Siti per attività locali, prodotti software, app in sviluppo: per ognuno il problema da risolvere, le scelte fatte e cosa è cambiato dopo.');
$pages['servizi'] = frascella_seed_page('Servizi', 'servizi', 0, 'Siti web su misura, WordPress, web app e backend: dal sito vetrina alla piattaforma su misura, con un solo interlocutore per design, codice e messa online.');
$pages['taranto'] = frascella_seed_page('Siti web su misura a Taranto', 'siti-web-taranto', $pages['servizi'], 'Siti web su misura per attività, professionisti e studi della provincia di Taranto: veloci, facili da aggiornare e costruiti per comparire su Google.');
$pages['blog'] = frascella_seed_page('Blog', 'blog', 0, 'Guide pratiche su siti web, WordPress, velocità e SEO locale. Scritte per chi deve decidere, non solo per chi programma.');
$pages['chi'] = frascella_seed_page('Chi sono', 'chi-sono', 0, 'Emanuele Frascella, software engineer a Taranto: chi sono, come lavoro e con quali strumenti.');
$pages['contatti'] = frascella_seed_page('Contatti', 'contatti', 0, 'Scrivimi due righe sul tuo progetto: ti rispondo entro un giorno lavorativo con qualche domanda precisa e, se ci siamo, con una proposta chiara.');
$pages['privacy'] = frascella_seed_page('Privacy', 'privacy', 0, 'Quali dati raccoglie questo sito, perché e per quanto tempo.');
array_map($lang, $pages);
$GLOBALS['frascella_seed_pages'] = $pages;

// The menus' own titles in the breadcrumb and the nav: «Siti web a Taranto» is the
// landing page's short name; its H1 is the full phrase.
update_post_meta($pages['taranto'], '_frascella_short', 'Siti web su misura');

update_option('show_on_front', 'page');
update_option('page_on_front', $pages['home']);
update_option('page_for_posts', $pages['blog']);
update_option('wp_page_for_privacy_policy', $pages['privacy']);

// The sample content WordPress installs with.
foreach (['hello-world' => 'post', 'sample-page' => 'page', 'privacy-policy' => 'page'] as $slug => $type) {
    $sample = get_page_by_path($slug, OBJECT, $type);
    if ($sample instanceof WP_Post && (int) $sample->ID !== $pages['privacy']) {
        wp_delete_post($sample->ID, true);
    }
}

/* The menus: «Principale» (the header's pill nav, the sheet, the footer's Pagine) and
   «Servizi» (the footer's second column: one link per service, internal links help SEO). */
$menu = static function (string $name, string $location, array $items) {
    $menu = wp_get_nav_menu_object($name);
    $id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu($name);
    if (!$menu) {
        foreach ($items as $item) {
            wp_update_nav_menu_item($id, 0, $item + ['menu-item-status' => 'publish']);
        }
    }
    $locations = (array) get_theme_mod('nav_menu_locations', []);
    $locations[$location] = $id;
    set_theme_mod('nav_menu_locations', $locations);
};
$page = static fn (int $id, string $title = ''): array => ['menu-item-object-id' => $id, 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-title' => $title];
$menu('Principale', 'primary', [
    $page($pages['lavori']),
    $page($pages['servizi']),
    $page($pages['blog']),
    $page($pages['chi']),
]);
$menu('Servizi', 'services', [
    $page($pages['taranto'], 'Siti web a Taranto'),
    $page($pages['servizi'], 'WordPress'),
    $page($pages['servizi'], 'Web app'),
    $page($pages['servizi'], 'Backend e cloud'),
]);
