<?php

/**
 * What each page says to search engines: the title phrase before «| frascella.dev» (the
 * design's `<title>` of each artboard) and, on a service's landing page, the service and
 * the place it serves (its `Service` structured data). Descriptions are the pages'
 * excerpts (10-basics.php); one typed here wins over the excerpt.
 *
 * Runs last, after every page, project and article exists. Only fills an empty field: a
 * title typed later in the editor stays.
 */

defined('ABSPATH') || exit;

$seo = [
    // path => [title phrase, service, area, description]
    'lavori' => ['Lavori — siti web e app realizzati'],
    'servizi' => ['Servizi — siti web, WordPress, web app e backend a Taranto'],
    'servizi/siti-web-taranto' => ['Realizzazione siti web a Taranto', 'Realizzazione di siti web su misura', 'Taranto', 'Realizzazione di siti web su misura per attività, professionisti e studi della provincia di Taranto: veloci, facili da aggiornare e pensati per Google.'],
    'blog' => ['Blog — siti web, WordPress e SEO locale'],
    'chi-sono' => ['Chi sono — Emanuele Frascella, software engineer a Taranto'],
    'contatti' => ['Contatti — richiedi un preventivo'],
    'privacy' => ['Informativa privacy'],
];
foreach ($seo as $path => $fields) {
    $page = get_page_by_path($path);
    if (!$page instanceof WP_Post) {
        continue;
    }
    foreach (['_frascella_seo_title', '_frascella_service', '_frascella_area', '_frascella_description'] as $i => $key) {
        if (isset($fields[$i]) && get_post_meta($page->ID, $key, true) === '') {
            update_post_meta($page->ID, $key, $fields[$i]);
        }
    }
}

$items = [
    ['post', 'wordpress-o-sito-su-misura', 'WordPress o sito su misura? Come scegliere'],
    ['progetto', 'seveninktattoo', 'Sevenink Tattoo Taranto — caso studio'],
];
foreach ($items as [$type, $slug, $title]) {
    $post = get_page_by_path($slug, OBJECT, $type);
    if ($post instanceof WP_Post && get_post_meta($post->ID, '_frascella_seo_title', true) === '') {
        update_post_meta($post->ID, '_frascella_seo_title', $title);
    }
}
