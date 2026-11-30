<?php

/**
 * The works: the kinds, the four projects of the design (SiteLavori, SiteProgetto,
 * SiteHome's cards) with their screenshots, and the Lavori page's layout.
 *
 * Facts only: what the design and the owner state. What only the owner can fill in (the
 * year, the results) stays a visible [placeholder]. Skeda is a closed product: its words
 * name what it is for, never what it is built with.
 *
 * The pictures are screenshots of the live sites, in tools/content/, each at the shape of
 * the frames that show it, at twice the density (WebP):
 *   <name>-home     1280×888 CSS px: the cards, the Lavori grid, a case study's cover on a phone
 *   <name>-cover    1440×592: a case study's cover on a screen (16:7)
 *   <name>-loop     the same cover as a ~9 s silent scroll (MP4, WebM when smaller)
 *   sevenink-opere  1280×888: the gallery's browser frame; sevenink-mobile 390×533 @3×: its phone
 * A file replaced by a newer screenshot under the same name is imported again (its hash).
 *
 * Idempotent: a project already there keeps its fields, unless `rebuild` (then the design's
 * fields are written again; its text and order too).
 */

defined('ABSPATH') || exit;

if (!post_type_exists('progetto')) {
    WP_CLI::warning('works: the progetto post type is missing (is the frascella.dev plugin active?).');

    return;
}

/* The kinds: the Lavori filters, in their order. */
$frascella_kinds = [];
foreach (['siti-web' => 'Siti web', 'prodotti' => 'Prodotti', 'app' => 'App'] as $slug => $name) {
    $term = get_term_by('slug', $slug, 'tipologia');
    $id = $term instanceof WP_Term ? (int) $term->term_id : (int) (wp_insert_term($name, 'tipologia', ['slug' => $slug])['term_id'] ?? 0);
    if ($id > 0 && function_exists('pll_set_term_language')) {
        pll_set_term_language($id, 'it');
    }
    $frascella_kinds[$slug] = $id;
}

/**
 * A screenshot (or a loop) from tools/content/ in the media library, once: found again by
 * its file name on the next run. A file whose content changed since (a fresh screenshot) is
 * imported again and the old copy deleted, which also unsets it as a featured image.
 */
$frascella_seed_image = static function (string $file, string $alt): int {
    $source = dirname(__DIR__) . '/content/' . $file;
    $hash = is_file($source) ? (string) md5_file($source) : '';
    $found = get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_frascella_seed_file', 'meta_value' => $file, 'fields' => 'ids', 'numberposts' => 1, 'lang' => '']);
    if ($found !== []) {
        if ($hash === '' || get_post_meta((int) $found[0], '_frascella_seed_hash', true) === $hash) {
            return (int) $found[0];
        }
        wp_delete_attachment((int) $found[0], true);
    }
    if ($hash === '') {
        WP_CLI::warning("works: missing $source");

        return 0;
    }
    require_once ABSPATH . 'wp-admin/includes/file.php';
    require_once ABSPATH . 'wp-admin/includes/media.php';
    require_once ABSPATH . 'wp-admin/includes/image.php';
    $tmp = wp_tempnam($file);
    copy($source, $tmp);
    $id = media_handle_sideload(['name' => $file, 'tmp_name' => $tmp], 0, $alt);
    if (is_wp_error($id)) {
        WP_CLI::warning('works: ' . $id->get_error_message());
        @unlink($tmp); // phpcs:ignore WordPress.PHP.NoSilencedErrors -- the sideload may have moved it already.

        return 0;
    }
    update_post_meta((int) $id, '_frascella_seed_file', $file);
    update_post_meta((int) $id, '_frascella_seed_hash', $hash);
    update_post_meta((int) $id, '_wp_attachment_image_alt', $alt);
    if (function_exists('pll_set_post_language') && function_exists('pll_is_translated_post_type') && pll_is_translated_post_type('attachment')) {
        pll_set_post_language((int) $id, 'it');
    }

    return (int) $id;
};

$frascella_projects = [
    'seveninktattoo' => [
        // The studio's name, as the owner wants it (the address is in the facts and the bar).
        'title' => 'Sevenink Tattoo Taranto',
        'kind' => 'siti-web',
        'excerpt' => 'Un sito per uno studio di tatuaggi di Taranto, pensato per <u>farsi trovare</u> da chi cerca un tatuatore in città e per far parlare i lavori dello studio.',
        // The case study, written but not published yet (the owner: «la realizziamo in un
        // secondo momento»): kept here and not seeded, so the card leads to the live site.
        // To publish it, rename this key back to 'content'.
        'case_draft' => "<p>Lo studio lavorava quasi solo con Instagram e passaparola. Funzionava, ma chi cercava “tatuatore Taranto” su Google trovava altri. Mancava un posto dove raccontare gli stili, il tatuatore e le modalità di prenotazione, e da cui Google potesse capire chi fosse lo studio e dove si trovasse.</p>\n\n<p>L’obiettivo era chiaro: un sito veloce, facile da aggiornare, costruito per la ricerca locale. [Completa con dettagli del cliente.]</p>",
        'image' => ['sevenink-home.webp', 'La home di seveninktattoo.it'],
        'cover' => ['sevenink-cover.webp', 'La home di seveninktattoo.it'],
        'video' => ['sevenink-loop.webm', 'sevenink-loop.mp4'],
        // [address in the bar (none: a phone), picture, its alt, what the frame says without it]
        'gallery' => [
            ['seveninktattoo.it/opere', 'sevenink-opere.webp', 'La pagina Opere di seveninktattoo.it', '[ Pagina Opere, desktop ]'],
            ['', 'sevenink-mobile.webp', 'La home di seveninktattoo.it su telefono', '[ Home su telefono ]'],
        ],
        'meta' => [
            'kind' => 'Sito web e SEO locale — Sevenink Tattoo Studio, Taranto',
            'status' => 'online',
            'url' => 'https://seveninktattoo.it',
            'tags' => 'Design, Sviluppo, SEO locale',
            'client' => 'Sevenink Tattoo Studio, Taranto',
            'year' => '[anno]',
            'role' => 'Design, sviluppo, SEO tecnico',
            'stack' => 'WordPress · Elementor',
            'callout' => 'Dal solo Instagram a un sito che porta richieste da Google, senza cambiare il modo di lavorare dello studio.',
            'done' => implode("\n", [
                'Struttura delle pagine pensata sulle ricerche reali',
                'Design su misura, coerente con l’identità dello studio',
                'Galleria lavori leggera, con immagini ottimizzate',
                'Dati strutturati per attività locale (JSON-LD)',
                'Scheda Google e Search Console configurate',
                'Core Web Vitals in verde su mobile',
                'Pagine per stile di tatuaggio',
                'Piano SEO condiviso con il cliente',
            ]),
            'results' => implode("\n", [
                '[+00%] | clic da Google, primi tre mesi',
                '[00] | ricerche locali in prima pagina',
                '[0,0 s] | caricamento su mobile (LCP)',
                '[00] | richieste di contatto al mese',
            ]),
        ],
    ],
    'cloudground' => [
        'title' => 'Cloudground',
        'kind' => 'prodotti',
        'image' => ['cloudground-home.webp', 'La home di cloudground.it'],
        // Ready for its case study: shown once the project has a text.
        'cover' => ['cloudground-cover.webp', 'La home di cloudground.it'],
        'video' => ['cloudground-loop.webm', 'cloudground-loop.mp4'],
        'meta' => [
            'kind' => 'Pannello di gestione server — Fondatore',
            'status' => 'online',
            'url' => 'https://cloudground.it',
            'tags' => 'Prodotto, Backend, DevOps',
        ],
    ],
    // Third, so the Home's three cards show it (the owner's choice), Skeda after it.
    'roberta-miceli' => [
        'title' => 'Roberta Miceli',
        'kind' => 'siti-web',
        'image' => ['roberta-miceli-home.webp', 'La home di robertamiceli.it'],
        'cover' => ['roberta-miceli-cover.webp', 'La home di robertamiceli.it'],
        'video' => ['roberta-miceli-loop.webm', 'roberta-miceli-loop.mp4'],
        'meta' => [
            'kind' => 'Sito vetrina con video — Microblading e PMU, Massafra',
            // Live: the card leads to the site (no case study yet).
            'status' => 'online',
            'status_label' => '',
            'url' => 'https://robertamiceli.it',
            'tags' => 'Video, GSAP, Motion',
            'shot' => '',
        ],
    ],
    'skeda' => [
        'title' => 'Skeda',
        'kind' => 'app',
        'image' => ['skeda-home.webp', 'La home di skeda.fit'],
        'meta' => [
            'kind' => 'Piattaforma per personal trainer — Cofondatore',
            'status' => 'wip',
            'status_label' => 'In sviluppo',
            'url' => 'https://skeda.fit',
            // A closed product: what it is for, not what it is made of.
            'tags' => 'Prodotto, Personal trainer, Allenamento',
            // The bar shows the domain now that the site is online.
            'bar' => '',
        ],
    ],
];

$order = 0;
foreach ($frascella_projects as $slug => $project) {
    $order++;
    $existing = get_page_by_path($slug, OBJECT, 'progetto');
    // A translation may share the slug: the Italian original is the one seeded here.
    if ($existing instanceof WP_Post && function_exists('pll_get_post')) {
        $existing = get_post((int) (pll_get_post($existing->ID, 'it') ?: $existing->ID));
    }
    $fresh = !$existing instanceof WP_Post;
    $postarr = [
        'post_type' => 'progetto',
        'post_status' => 'publish',
        'post_title' => $project['title'],
        'post_name' => $slug,
        'post_excerpt' => $project['excerpt'] ?? '',
        'post_content' => $project['content'] ?? '',
        'menu_order' => $order,
    ];
    if ($fresh) {
        $id = (int) wp_insert_post($postarr);
    } else {
        $id = (int) $existing->ID;
        if ($rebuild) {
            wp_update_post(['ID' => $id] + $postarr);
        }
    }
    if ($id <= 0) {
        WP_CLI::warning("works: could not create $slug");
        continue;
    }
    if (function_exists('pll_set_post_language')) {
        pll_set_post_language($id, 'it');
    }
    if (!empty($frascella_kinds[$project['kind']])) {
        wp_set_object_terms($id, [$frascella_kinds[$project['kind']]], 'tipologia');
    }
    // The pictures and the loop by attachment ID, as the fields keep them.
    if (isset($project['cover'])) {
        $project['meta']['cover'] = (string) ($frascella_seed_image(...$project['cover']) ?: '');
    }
    if (isset($project['video'])) {
        $videos = array_filter($project['video'], static fn (string $file): bool => is_file(dirname(__DIR__) . '/content/' . $file));
        $project['meta']['video'] = implode(',', array_filter(array_map(static fn (string $file): int => $frascella_seed_image($file, ''), $videos)));
    }
    if (isset($project['gallery'])) {
        $lines = [];
        foreach ($project['gallery'] as [$bar, $file, $alt, $placeholder]) {
            $what = (string) ($frascella_seed_image($file, $alt) ?: $placeholder);
            $lines[] = $bar !== '' ? "$bar | $what" : $what;
        }
        $project['meta']['gallery'] = implode("\n", $lines);
    }
    foreach ($project['meta'] as $name => $value) {
        if ($fresh || $rebuild || get_post_meta($id, '_frascella_' . $name, true) === '') {
            update_post_meta($id, '_frascella_' . $name, $value);
        }
    }
    if (isset($project['image'])) {
        $image = $frascella_seed_image(...$project['image']);
        // Without `rebuild` only where there is none (or the seeded one was just replaced).
        if ($image > 0 && ($rebuild || !has_post_thumbnail($id))) {
            set_post_thumbnail($id, $image);
        }
    }
}

/* The Lavori page: its head, the grid with the filters, and the sentence under it. */
frascella_seed_layout((int) ($GLOBALS['frascella_seed_pages']['lavori'] ?? 0), [
    ['page-head', [
        'title' => 'Lavori <mark>scelti</mark>',
        'lede' => 'Siti per attività locali, prodotti software, app in sviluppo. Per ognuno: il problema da risolvere, le scelte fatte e cosa è cambiato dopo.',
    ]],
    ['works', ['layout' => 'grid']],
    ['statement', [
        // Only «chi deve trovarti,» inks in as it scrolls (the artboard); `~` lines are lit.
        'text' => "~Ogni progetto parte da due domande:\nchi deve trovarti,\n~e cosa deve fare <u>quando ti trova</u>?",
        'num' => '',
        'label' => '',
        't__statement__aria' => 'Metodo',
    ]],
], $rebuild);
