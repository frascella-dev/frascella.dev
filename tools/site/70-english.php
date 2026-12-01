<?php

/**
 * English, under /en/: a translation of every Italian page, project, the written article,
 * the questions (Chiaro) and the privacy notice; the menus follow at the end
 * (99-english-menus.php). The contact form speaks both
 * languages in its own schema (tools/agenda/contatti.json); the theme's words are
 * inc/content/en/.
 *
 * Runs after the Italian parts, and follows them:
 * - **Layouts are copied, not rewritten.** An English page's Elementor layout is its Italian
 *   page's, with every typed word put through the dictionary below (and the theme's own
 *   words, Italian tree → English tree) and every internal link sent to its English page.
 *   A section added to an Italian page appears here on the next `rebuild`.
 * - **A word the dictionary does not know is reported**, never guessed: the run warns and
 *   leaves it in Italian, visible, until a translation is added here.
 * - The placeholder articles («[Articolo da scrivere]») have no English copy: they are out
 *   of the index anyway, and an English placeholder would be one more empty page.
 *
 * Idempotent: what is already there is left alone; `rebuild` copies the layouts and the
 * projects' fields again and rewrites the article.
 */

defined('ABSPATH') || exit;

if (!function_exists('PLL') || !function_exists('pll_set_post_language') || !function_exists('pll_save_post_translations')) {
    WP_CLI::warning('english: Polylang is not active.');

    return;
}
if (!PLL()->model->get_language('en')) {
    require dirname(__DIR__) . '/setup-languages.php';
}

$it = static fn (string $key): int => (int) ($GLOBALS['frascella_seed_pages'][$key] ?? 0);

/* The dictionary ------------------------------------------------------------------------ */

// The theme's own words: every string of the Italian tree, to the English one at the same key.
$frascella_en = [];
$pair = static function ($a, $b) use (&$pair, &$frascella_en): void {
    if (is_array($a) && is_array($b)) {
        foreach ($a as $k => $v) {
            if (array_key_exists($k, $b)) {
                $pair($v, $b[$k]);
            }
        }
    } elseif (is_string($a) && is_string($b) && $a !== '') {
        $frascella_en[$a] ??= $b;
    }
};
$pair(frascella_tree('it'), frascella_tree('en'));

// What the pages, the projects and the menus type over the tree (tools/site/*.php).
$frascella_en = array_merge($frascella_en, [
    // Chi sono → About (40-home.php)
    'Ciao, sono <mark>Emanuele</mark>' => 'Hello, I’m <mark>Emanuele</mark>',
    'Software engineer a Taranto. Scrivo codice ogni giorno, e il pomeriggio lo uso per costruire siti e prodotti che funzionano davvero.' => 'Software engineer in Taranto. I write code every day, and I spend my afternoons building websites and products that really work.',
    'Principi' => 'Principles',
    'Tre cose in cui <mark>credo</mark>' => 'Three things I <mark>believe</mark> in',
    'Veloce, poi bello' => 'Fast first, then beautiful',
    'Un sito che si carica in un attimo vende più di uno che stupisce dopo cinque secondi. Le animazioni arrivano dopo, e solo se aiutano.' => 'A website that loads in a flash sells more than one that dazzles after five seconds. Animation comes later, and only if it helps.',
    'Niente scatole nere' => 'No black boxes',
    'Dominio, hosting, codice e accessi sono tuoi. Ti spiego cosa ho fatto e perché, anche se poi decidi di lavorare con altri.' => 'The domain, hosting, code and logins are yours. I explain what I did and why, even if you then decide to work with someone else.',
    'Parlo chiaro' => 'I speak plainly',
    'Preventivi a voci, tempi realistici, nessun gergo quando non serve. Se una cosa non ti conviene, te lo dico.' => 'Itemised quotes, realistic timings, no jargon when it isn’t needed. If something isn’t worth it for you, I’ll tell you.',

    // Lavori → Work (20-works.php)
    'Lavori <mark>scelti</mark>' => 'Selected <mark>work</mark>',
    'Siti per attività locali, prodotti software, app in sviluppo. Per ognuno: il problema da risolvere, le scelte fatte e cosa è cambiato dopo.' => 'Websites for local businesses, software products, apps in development. For each one: the problem to solve, the choices made and what changed afterwards.',
    "~Ogni progetto parte da due domande:\nchi deve trovarti,\n~e cosa deve fare <u>quando ti trova</u>?" => "~Every project starts from two questions:\nwho needs to find you,\n~and what should they do <u>when they find you</u>?",

    // Servizi → Services, and the landing page (30-services.php)
    'Siti web, app e backend: cosa posso <mark>fare</mark> per te' => 'Websites, apps and backends: what I can <mark>do</mark> for you',
    'Dal sito vetrina alla piattaforma su misura, con un solo interlocutore per design, codice e messa online.' => 'From a showcase website to a custom platform, with one person for design, code and going live.',
    'Quattro passaggi, sempre gli stessi. Sai in ogni momento cosa sto facendo e cosa serve da te.' => 'Four steps, always the same. At any moment you know what I’m doing and what I need from you.',
    'Siti web su misura a <mark>Taranto</mark>' => 'Custom websites in <mark>Taranto</mark>',
    'Mi occupo della realizzazione di siti web su misura per attività, professionisti e studi della provincia di Taranto: veloci, facili da aggiornare e costruiti per comparire su Google quando qualcuno cerca proprio te.' => 'I’m a web developer based in Taranto, Puglia. I design and build websites for businesses, professionals and practices across the province: fast, easy to update and built to show up on Google when someone is looking for exactly you.',
    'Dalla chiamata al sito online' => 'From the first call to the live website',

    // Contatti → Contact (60-contact.php)
    'Scrivimi due <u>righe</u>' => 'Write me a <u>couple of lines</u>',
    'Raccontami il progetto: ti rispondo entro un giorno lavorativo con qualche domanda precisa e, se ci siamo, con una proposta chiara.' => 'Tell me about the project: I’ll reply within one working day with a few precise questions and, if we’re a good fit, a clear proposal.',

    // The projects (20-works.php): their lines, fields and pictures' alt text.
    'Un sito per uno studio di tatuaggi di Taranto, pensato per <u>farsi trovare</u> da chi cerca un tatuatore in città e per far parlare i lavori dello studio.' => 'A website for a tattoo studio in Taranto, designed to <u>get found</u> by people looking for a tattoo artist in town and to let the studio’s work speak for itself.',
    "<p>Lo studio lavorava quasi solo con Instagram e passaparola. Funzionava, ma chi cercava “tatuatore Taranto” su Google trovava altri. Mancava un posto dove raccontare gli stili, il tatuatore e le modalità di prenotazione, e da cui Google potesse capire chi fosse lo studio e dove si trovasse.</p>\n\n<p>L’obiettivo era chiaro: un sito veloce, facile da aggiornare, costruito per la ricerca locale. [Completa con dettagli del cliente.]</p>" => "<p>The studio worked almost entirely through Instagram and word of mouth. It worked, but people searching Google for “tatuatore Taranto” (tattoo artist, Taranto) found others. There was no place to talk about the styles, the artist and how to book, and nothing from which Google could understand who the studio was and where it was.</p>\n\n<p>The goal was clear: a fast website, easy to update, built for local search. [Add the client’s details.]</p>",
    'Sito web e SEO locale — Sevenink Tattoo Studio, Taranto' => 'Website and local SEO — Sevenink Tattoo Studio, Taranto',
    'Design, Sviluppo, SEO locale' => 'Design, Development, Local SEO',
    '[anno]' => '[year]',
    'Design, sviluppo, SEO tecnico' => 'Design, development, technical SEO',
    'Dal solo Instagram a un sito che porta richieste da Google, senza cambiare il modo di lavorare dello studio.' => 'From Instagram alone to a website that brings enquiries from Google, without changing the way the studio works.',
    'Struttura delle pagine pensata sulle ricerche reali' => 'Page structure based on real searches',
    'Design su misura, coerente con l’identità dello studio' => 'Custom design, consistent with the studio’s identity',
    'Galleria lavori leggera, con immagini ottimizzate' => 'A light gallery of work, with optimised images',
    'Dati strutturati per attività locale (JSON-LD)' => 'Structured data for a local business (JSON-LD)',
    'Scheda Google e Search Console configurate' => 'Google Business Profile and Search Console set up',
    'Core Web Vitals in verde su mobile' => 'Core Web Vitals in the green on mobile',
    'Pagine per stile di tatuaggio' => 'Pages for each tattoo style',
    'Piano SEO condiviso con il cliente' => 'An SEO plan shared with the client',
    '[+00%] | clic da Google, primi tre mesi' => '[+00%] | clicks from Google, first three months',
    '[00] | ricerche locali in prima pagina' => '[00] | local searches on the first page',
    '[0,0 s] | caricamento su mobile (LCP)' => '[0.0 s] | load time on mobile (LCP)',
    '[00] | richieste di contatto al mese' => '[00] | contact requests a month',
    '[ Home su telefono ]' => '[ Home page on a phone ]',
    'Pannello di gestione server — Fondatore' => 'Server management panel — founder',
    'Prodotto, Backend, DevOps' => 'Product, Backend, DevOps',
    'Piattaforma per personal trainer — Cofondatore' => 'Platform for personal trainers — co-founder',
    'In sviluppo' => 'In development',
    'API, PostgreSQL + PostGIS, Flutter' => 'APIs, PostgreSQL + PostGIS, Flutter',
    'Sito vetrina con video — Microblading e PMU, Massafra' => 'Showcase website with video — microblading and PMU, Massafra',
    'In lavorazione' => 'In progress',
    '[ Fotogramma del video ]' => '[ A frame from the video ]',
    'La home di seveninktattoo.it' => 'The home page of seveninktattoo.it',
    'La home di cloudground.it' => 'The home page of cloudground.it',
    'La home di Skeda' => 'The home page of Skeda',

    // The kinds and the categories (20-works.php, 50-blog.php).
    'Siti web' => 'Websites',
    'Prodotti' => 'Products',
    'App' => 'Apps',
    'Prestazioni' => 'Performance',
    'Sviluppo web' => 'Web development',
    // Their descriptions (50-blog.php).
    'WordPress nella pratica: quando conviene sceglierlo, come tenerlo sicuro e aggiornato, cosa fare quando PHP arriva a fine supporto o un plugin ha una falla.' => 'WordPress in practice: when it is the right choice, how to keep it secure and up to date, and what to do when PHP reaches end of life or a plugin has a flaw.',
    'Perché un sito è lento e come si rende più veloce: immagini, cache, hosting e Core Web Vitals, con le correzioni che contano per chi lo visita.' => 'Why a website is slow and how to make it faster: images, caching, hosting and Core Web Vitals, with the fixes that matter to the people visiting it.',
    "Farsi trovare su Google, soprattutto da chi cerca in zona: SEO locale, Search Console, aggiornamenti di Google e come leggere i dati prima di cambiare qualcosa." => 'Getting found on Google, especially by people searching nearby: local SEO, Search Console, Google updates and how to read the data before changing anything.',
    "Quello che sta dietro un sito o un'app: server, API, database e container, con le scelte che faccio nei progetti piccoli e il motivo di ciascuna." => 'What sits behind a website or an app: servers, APIs, databases and containers, with the choices I make on small projects and the reason for each one.',
    "Come nasce un sito o un'app su misura: costi, tempi, accessibilità, obblighi di legge e cosa chiedere a chi lo costruisce prima di firmare un preventivo." => 'How a custom website or app comes together: costs, timelines, accessibility, legal duties and what to ask whoever builds it before you sign a quote.',

    // The footer's Servizi menu (10-basics.php).
    'Siti web a Taranto' => 'Websites in Taranto',
    'Web app' => 'Web apps',
    'Backend e cloud' => 'Backend and cloud',

    // Added with the projects' new pictures and tags.
    'Prodotto, Personal trainer, Allenamento' => 'Product, Personal trainers, Training',
    'La pagina Opere di seveninktattoo.it' => 'The Opere (artwork) page of seveninktattoo.it',
    '[ Pagina Opere, desktop ]' => '[ Opere page, desktop ]',
]);

// The same in both languages: names, addresses, the stack.
foreach (['Sevenink Tattoo Studio, Taranto', 'WordPress · Elementor', 'Video, GSAP, Motion', 'WordPress', 'SEO', 'Backend', 'Blog', 'Stack'] as $same) {
    $frascella_en[$same] ??= $same;
}

// Sentences of a known shape, for the pictures a project adds.
$frascella_en_shapes = [
    '/^La home di (\S+) su telefono$/u' => 'The home page of $1 on a phone',
    '/^La home di (\S+)$/u' => 'The home page of $1',
];

$frascella_missing = [];
/**
 * A typed value in English: whole; else line by line, and a line's `a | b` parts one by
 * one; else by its shape. What needs no translation passes: numbers, ids, addresses,
 * identifiers. Anything else unknown is reported and kept as it is.
 */
$en = static function (string $text, string $where) use (&$frascella_en, &$frascella_en_shapes, &$frascella_missing): string {
    $one = static function (string $part) use (&$frascella_en, &$frascella_en_shapes): ?string {
        $part = trim($part);
        if ($part === '' || isset($frascella_en[$part])) {
            return $frascella_en[$part] ?? '';
        }
        // No words (a number, a [00] placeholder), an address, an identifier.
        if (!preg_match('/\p{L}{2,}/u', $part) || preg_match('#^[\w-]+(\.[\w-]+)+(/[\w./-]*)?$#u', $part) || preg_match('/^[a-z0-9_-]+$/', $part)) {
            return $part;
        }
        foreach ($frascella_en_shapes as $shape => $english) {
            if (preg_match($shape, $part)) {
                return (string) preg_replace($shape, $english, $part);
            }
        }

        return null;
    };
    $whole = $one($text);
    if ($whole !== null) {
        return $whole === '' ? $text : $whole;
    }
    $lines = [];
    foreach (explode("\n", trim($text)) as $line) {
        $done = $one($line);
        if ($done === null && str_contains($line, '|')) {
            $parts = array_map($one, explode('|', $line));
            $done = in_array(null, $parts, true) ? null : implode(' | ', $parts);
        }
        if ($done === null) {
            $frascella_missing[$where . ': ' . mb_substr(trim($line), 0, 90)] = true;

            return $text;
        }
        $lines[] = $done;
    }

    return implode("\n", $lines);
};

/* Posts and terms in English ------------------------------------------------------------- */

/**
 * The English translation of an Italian post, created when missing. A new post gets its
 * slug only once it has a language: before that, WordPress would see the Italian one and
 * add `-2` (inc/polylang.php keeps a slug free within its own language).
 */
$translate = static function (int $from, array $postarr, bool $refresh): int {
    if ($from <= 0) {
        return 0;
    }
    $id = (int) (pll_get_post($from, 'en') ?: 0);
    $fresh = $id <= 0;
    if ($fresh) {
        $id = (int) wp_insert_post(wp_slash(['post_status' => 'publish', 'post_type' => get_post_type($from)] + $postarr));
        if ($id <= 0) {
            WP_CLI::warning('english: could not create «' . ($postarr['post_title'] ?? '') . '».');

            return 0;
        }
        pll_set_post_language($id, 'en');
        pll_save_post_translations(array_merge((array) pll_get_post_translations($from), ['it' => $from, 'en' => $id]));
    }
    if ($fresh || $refresh) {
        wp_update_post(wp_slash(['ID' => $id] + $postarr));
    }

    return $id;
};

/** The English translation of an Italian term, created when missing. */
$translate_term = static function (int $from, string $taxonomy, string $name, string $slug): int {
    if ($from <= 0) {
        return 0;
    }
    $id = (int) (pll_get_term($from, 'en') ?: 0);
    if ($id > 0) {
        return $id;
    }
    $made = wp_insert_term($name, $taxonomy, ['slug' => $slug]);
    if (!is_array($made)) {
        WP_CLI::warning("english: the term «{$name}»: " . $made->get_error_message());

        return 0;
    }
    $id = (int) $made['term_id'];
    pll_set_term_language($id, 'en');
    pll_save_term_translations(array_merge((array) pll_get_term_translations($from), ['it' => $from, 'en' => $id]));

    return $id;
};

/** An address on the site, in English: the page or post it opens, translated. */
$en_url = static function (string $url): string {
    $post = url_to_postid($url);
    $translated = $post > 0 ? (int) (pll_get_post($post, 'en') ?: 0) : 0;

    return $translated > 0 ? (string) get_permalink($translated) : $url;
};

/**
 * An Italian page's Elementor layout as the English page's: every typed word through the
 * dictionary, every internal link to its English page. Copied once; again with `rebuild`.
 */
$copy_layout = static function (int $from, int $to, bool $rebuild) use ($en, $en_url): void {
    if ($from <= 0 || $to <= 0 || (!$rebuild && get_post_meta($to, '_elementor_edit_mode', true) === 'builder')) {
        return;
    }
    $data = json_decode((string) get_post_meta($from, '_elementor_data', true), true);
    if (!is_array($data)) {
        return;
    }
    $where = get_post_field('post_name', $from);
    $settings = static function (array $node, string $path) use (&$settings, $en, $en_url, $where): array {
        foreach ($node as $key => $value) {
            if (is_array($value)) {
                $node[$key] = isset($value['url']) && is_string($value['url'])
                    ? array_merge($value, ['url' => $en_url($value['url'])])
                    : $settings($value, "$path.$key");
            } elseif (is_string($value) && $key !== '_id' && $key !== 'id') {
                $node[$key] = $en($value, "$where $path.$key");
            }
        }

        return $node;
    };
    $walk = static function (array $elements) use (&$walk, $settings): array {
        foreach ($elements as $i => $element) {
            $type = (string) ($element['widgetType'] ?? $element['elType'] ?? '');
            $elements[$i]['settings'] = $settings((array) ($element['settings'] ?? []), $type);
            $elements[$i]['elements'] = $walk((array) ($element['elements'] ?? []));
        }

        return $elements;
    };
    foreach (['_elementor_edit_mode', '_elementor_template_type', '_wp_page_template', '_elementor_version'] as $meta) {
        update_post_meta($to, $meta, get_post_meta($from, $meta, true));
    }
    update_post_meta($to, '_elementor_data', wp_slash((string) wp_json_encode($walk($data))));
    delete_post_meta($to, '_elementor_css');
};

/* The pages ------------------------------------------------------------------------------ */

// key => [title, slug, parent key, excerpt (the description), SEO title phrase]
$frascella_en_pages = [
    'home' => ['Home', 'home', '', 'Custom websites and apps in Taranto, Puglia: I design and build fast websites and apps that are easy to find on Google and easy to update.', ''],
    'lavori' => ['Work', 'work', '', 'Websites for local businesses, software products, apps in development: for each one, the problem to solve, the choices made and what changed afterwards.', 'Work — websites and apps I’ve built'],
    'servizi' => ['Services', 'services', '', 'Custom websites, WordPress, web apps and backends: from a showcase website to a custom platform, with one person for design, code and going live.', 'Website and app development in Taranto'],
    'taranto' => ['Custom websites in Taranto', 'websites-taranto', 'servizi', 'Custom websites for businesses and professionals in the province of Taranto, Puglia: fast, easy to update and built to show up on Google.', 'Custom websites in Taranto, Puglia'],
    'blog' => ['Blog', 'blog', '', 'Practical guides on websites, WordPress, speed and local SEO. Written for the people who have to decide, not only for those who code.', 'Blog — websites, WordPress and local SEO'],
    'chi' => ['About', 'about', '', 'Emanuele Frascella, software engineer in Taranto: who I am, how I work and which tools I use.', 'About — Emanuele Frascella, software engineer in Taranto'],
    'contatti' => ['Contact', 'contact', '', 'Write me a couple of lines about your project: I’ll reply within one working day with a few precise questions and, if we’re a good fit, a clear proposal.', 'Contact — ask for a quote'],
    'privacy' => ['Privacy', 'privacy', '', 'What data this website collects, why and for how long.', 'Privacy notice'],
];
$frascella_en_ids = [];
foreach ($frascella_en_pages as $key => [$title, $slug, $parent, $excerpt, $seo]) {
    $id = $translate($it($key), [
        'post_title' => $title,
        'post_name' => $slug,
        'post_parent' => $parent !== '' ? (int) ($frascella_en_ids[$parent] ?? 0) : 0,
        'post_excerpt' => $excerpt,
        'menu_order' => (int) get_post_field('menu_order', $it($key)),
    ], false);
    $frascella_en_ids[$key] = $id;
    if ($id > 0 && $seo !== '' && get_post_meta($id, '_frascella_seo_title', true) === '') {
        update_post_meta($id, '_frascella_seo_title', $seo);
    }
}
$GLOBALS['frascella_seed_pages_en'] = $frascella_en_ids;

// The landing page: its short name in the breadcrumb and the footer, and its Service.
if (!empty($frascella_en_ids['taranto'])) {
    foreach (['_frascella_short' => 'Custom websites', '_frascella_service' => 'Custom website development', '_frascella_area' => 'Taranto'] as $meta => $value) {
        if ((string) get_post_meta($frascella_en_ids['taranto'], $meta, true) === '') {
            update_post_meta($frascella_en_ids['taranto'], $meta, $value);
        }
    }
}
if (!empty($frascella_en_ids['privacy']) && get_post_meta($frascella_en_ids['privacy'], '_frascella_title', true) === '') {
    update_post_meta($frascella_en_ids['privacy'], '_frascella_title', 'Privacy <u>notice</u>');
}

// The layouts, from the Italian pages (the privacy notice is a text, not a layout).
foreach (['home', 'lavori', 'servizi', 'taranto', 'blog', 'chi', 'contatti'] as $key) {
    $copy_layout($it($key), (int) ($frascella_en_ids[$key] ?? 0), $rebuild);
}

/* The projects --------------------------------------------------------------------------- */

if (post_type_exists('progetto')) {
    // The kinds, in English (the Lavori filters).
    $kinds = [];
    foreach (get_terms(['taxonomy' => 'tipologia', 'hide_empty' => false, 'lang' => 'it']) ?: [] as $term) {
        $name = $en($term->name, 'kind');
        $kinds[$term->term_id] = $translate_term($term->term_id, 'tipologia', $name, sanitize_title($name));
    }
    $fields = function_exists('frascella_project_fields') ? frascella_project_fields() : [];
    foreach (get_posts(['post_type' => 'progetto', 'post_status' => 'publish', 'numberposts' => -1, 'lang' => '', 'orderby' => 'menu_order', 'order' => 'ASC']) as $project) {
        if (pll_get_post_language($project->ID) !== 'it') {
            continue;
        }
        $where = 'project ' . $project->post_name;
        $existing = (int) (pll_get_post($project->ID, 'en') ?: 0);
        // Read before the translation exists: linking a new, empty translation makes Polylang
        // copy its (empty) synced fields onto the original.
        $values = [];
        foreach (array_keys($fields) as $name) {
            $values[$name] = (string) get_post_meta($project->ID, '_frascella_' . $name, true);
        }
        $id = $translate($project->ID, [
            // A project's name is its name in every language.
            'post_title' => $project->post_title,
            'post_name' => $project->post_name,
            'post_excerpt' => $en($project->post_excerpt, "$where excerpt"),
            'post_content' => $en($project->post_content, "$where content"),
            'menu_order' => $project->menu_order,
        ], $rebuild);
        if ($id <= 0) {
            continue;
        }
        $fresh = $existing <= 0;
        foreach ($values as $name => $value) {
            if ($fresh || $rebuild || get_post_meta($id, '_frascella_' . $name, true) === '') {
                update_post_meta($id, '_frascella_' . $name, !empty($fields[$name]['sync']) ? $value : $en($value, "$where $name"));
            }
            // And the original keeps what it had.
            if ($value !== '' && (string) get_post_meta($project->ID, '_frascella_' . $name, true) !== $value) {
                update_post_meta($project->ID, '_frascella_' . $name, $value);
            }
        }
        $terms = array_values(array_filter(array_map(static fn (int $t): int => (int) ($kinds[$t] ?? 0), wp_get_object_terms($project->ID, 'tipologia', ['fields' => 'ids']) ?: [])));
        wp_set_object_terms($id, $terms, 'tipologia');
        $thumb = (int) get_post_thumbnail_id($project->ID);
        if ($thumb > 0) {
            set_post_thumbnail($id, $thumb);
        } else {
            delete_post_thumbnail($id);
        }
        // The title's phrase (90-seo.php names the case studies «Name — caso studio»).
        $seo = (string) get_post_meta($project->ID, '_frascella_seo_title', true);
        if ($seo !== '' && ($fresh || $rebuild || get_post_meta($id, '_frascella_seo_title', true) === '')) {
            update_post_meta($id, '_frascella_seo_title', str_replace(' — caso studio', ' — case study', $seo));
        }
    }
}

// The pictures' alt text in English (the media library's «Alternative text (EN)»).
foreach (get_posts(['post_type' => 'attachment', 'post_status' => 'inherit', 'numberposts' => -1, 'meta_key' => '_frascella_seed_file', 'fields' => 'ids', 'lang' => '']) as $image) {
    $alt = (string) get_post_meta((int) $image, '_wp_attachment_image_alt', true);
    if ($alt !== '' && get_post_meta((int) $image, '_frascella_alt_en', true) === '') {
        $english = $en($alt, 'alt ' . get_post_meta((int) $image, '_frascella_seed_file', true));
        if ($english !== $alt) {
            update_post_meta((int) $image, '_frascella_alt_en', $english);
        }
    }
}

/* The article ---------------------------------------------------------------------------- */

// The categories in English: a slug already taken by the Italian one gets `-en`, as
// Polylang itself would name it.
$cats_en = [];
foreach (get_terms(['taxonomy' => 'category', 'hide_empty' => false, 'lang' => 'it']) ?: [] as $term) {
    if ($term->slug === 'uncategorized') {
        continue;
    }
    $name = $en($term->name, 'category');
    $slug = sanitize_title($name);
    $cats_en[$term->slug] = $translate_term($term->term_id, 'category', $name, get_term_by('slug', $slug, 'category') ? $slug . '-en' : $slug);
    // Its description, translated, when the English one has none yet.
    $english_term = $cats_en[$term->slug] > 0 ? get_term($cats_en[$term->slug], 'category') : null;
    if ($english_term instanceof WP_Term && trim($english_term->description) === '' && trim($term->description) !== '') {
        $description = $en($term->description, 'category description');
        if ($description !== '') {
            wp_update_term($english_term->term_id, 'category', ['description' => $description]);
        }
    }
}

$main = get_page_by_path('wordpress-o-sito-su-misura', OBJECT, 'post');
if ($main instanceof WP_Post && isset($p, $h2, $list, $quote, $table, $code, $callout, $tokens)) {
    // The block helpers and the tokens excerpt of 50-blog.php (the same run).
    $article = implode("\n\n", [
        $h2('a-question', 'The right question isn’t “which technology”', 'The right question'),
        $p('When a client asks me whether to build the website with WordPress or “coded from scratch”, they’re usually trying to work out something else: <strong>how much they’ll spend, how free they’ll be to change it and how long it will last</strong>. The technology comes later.'),
        $p('Both roads can lead to a fast, good-looking website that ranks well on Google. What changes is the cost over time, who can get their hands on the content and how easy it is to add features tomorrow.'),
        $h2('a-wordpress', 'When WordPress is the right choice', 'When to choose WordPress'),
        $p('WordPress runs a huge slice of the web for a simple reason: anyone can update text, images and articles from a dashboard they already know. It’s the right choice when:'),
        $list([
            'you publish content often, such as news, articles or new work;',
            'you want to make changes on your own, without calling me over a comma;',
            'you need standard features like a blog, forms or a small shop, which already exist and are tried and tested.',
        ]),
        $p('The risk isn’t WordPress itself, but how it’s used: themes with thousands of options, heavy page builders and twenty plugins doing things a few lines of code would have handled.'),
        $h2('a-custom', 'When a custom website makes sense', 'When custom makes sense'),
        $p('A website written from scratch, static or with a modern framework, makes sense when the content changes little and the experience is what matters most: unusual animations, interactions, extreme performance. It’s also the right road when the website is really <strong>an application</strong>: bookings with complex rules, members’ areas, integrations with management software.'),
        $quote('I don’t choose the technology I like best: I choose the one that will cost you least three years from now.'),
        $h2('a-comparison', 'The comparison, item by item', 'The comparison, item by item'),
        $table(['Item', 'Custom WordPress', 'Website written from scratch'], [
            ['Updating the content', 'On your own, from the dashboard', 'You need the developer, or an external CMS'],
            ['Initial cost', 'Medium', 'Medium to high'],
            ['Maintenance', 'Regular updates needed', 'Minimal if static'],
            ['Performance', 'Excellent, if the theme is light', 'Excellent'],
            ['Future features', 'Tried-and-tested plugins or custom code', 'Everything to be developed'],
        ]),
        $h2('a-third', 'The third way: WordPress with a custom theme', 'The third way'),
        $p('In most cases I suggest a middle way: <strong>WordPress, but with a theme I write myself</strong>. The client gets the dashboard they know, and I control every line of code that reaches the browser. Colours, fonts and spacing live in a single file, <code>tokens.json</code>, which the editor reads: so it only offers you choices consistent with your brand.'),
        $code('tokens.json · excerpt', $tokens),
        $p('The result is a website you update like any WordPress site, but that loads like a static one. It’s the same approach I used to build this website.'),
        $h2('a-decide', 'How I decide with my clients', 'How I decide with clients'),
        $p('Before choosing, I always ask three questions:'),
        $list([
            '<strong>Who will update the website, and how often?</strong> If the answer is “you, every week”, WordPress starts ahead.',
            '<strong>Does the website only need to inform, or does it need to do something?</strong> The more logic it needs, the more custom code pays off.',
            '<strong>How much do you want to spend every year, not just today?</strong> Hosting, updates and changes count as much as the initial quote.',
        ], true),
        $callout('In short', 'Content that changes often: WordPress with a custom theme. A special experience or a real application: custom code. If in doubt, let’s talk: in half an hour we’ll work out which road costs you less.'),
    ]);
    $existing = (int) (pll_get_post($main->ID, 'en') ?: 0);
    kses_remove_filters();
    $article_id = $translate($main->ID, [
        'post_title' => 'WordPress or a custom website? How to choose without wasting budget',
        'post_name' => 'wordpress-or-custom-website',
        'post_excerpt' => 'The three questions I ask every client before choosing, and what changes over time in cost, speed and freedom.',
        'post_content' => $article,
        'post_date' => $main->post_date,
        'post_category' => array_values(array_filter([(int) ($cats_en[(string) (get_the_category($main->ID)[0]->slug ?? '')] ?? 0)])),
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ], $rebuild);
    kses_init();
    if ($article_id > 0) {
        update_post_meta($article_id, '_frascella_scrib', 'wasting budget');
        // A demo article (50-blog.php, `demo`): its copy goes when the tests delete them.
        update_post_meta($article_id, '_frascella_demo', '1');
        if (get_post_meta($article_id, '_frascella_seo_title', true) === '') {
            update_post_meta($article_id, '_frascella_seo_title', 'WordPress or a custom website? How to choose');
        }
    }
} elseif ($main instanceof WP_Post) {
    WP_CLI::warning('english: the article needs the block helpers of 50-blog.php (run tools/site.php whole).');
}

/* The questions (Chiaro) ------------------------------------------------------------------ */

if (function_exists('chiaro_groups') && function_exists('chiaro_insert_question')) {
    // group slug => [English name, [question, answer]… in the Italian order]
    $faq_en = [
        'servizi' => ['Services', [
            ['How much does a website cost?', 'It depends on the pages, the content and the features. After a first call I send you an itemised quote, with what’s included and what isn’t. No hidden costs, no compulsory subscription.'],
            ['How long does it take?', 'For a showcase website, usually 3–6 weeks from confirmation, content permitting. For web apps and platforms we make a plan in phases.'],
            ['Can I update the content myself?', 'Yes. With WordPress you edit text, images and articles from a simple dashboard; on delivery I leave you a short guide written around your website.'],
            ['Do you only work in Taranto?', 'I’m based in Taranto and I like meeting clients in person, but I’m happy to work remotely too, all over Italy.'],
        ]],
        'siti-web-taranto' => ['Websites in Taranto', [
            ['How much does a website cost in Taranto?', 'A custom showcase website starts from €1,200. The final cost depends on the pages, the content and the features: after a call you get an itemised quote, with no surprises.'],
            ['How soon is it online?', 'Usually between 3 and 6 weeks from confirmation. The timing depends mostly on the content: if the copy and photos are ready, it goes faster.'],
            ['Do you also help with the copy and photos?', 'Yes. I can draft the copy starting from a chat between us and from what your customers search for; for the photos I’ll tell you how to take them or who to ask.'],
            ['Will the website be mine?', 'Yes: the domain, hosting and code are in your name. I hand over all the logins, even if one day you decide to work with someone else.'],
            ['Do you also do maintenance?', 'Yes, with an optional monthly plan: updates, backups, speed checks and small changes. If you don’t need it, you don’t pay for it.'],
        ]],
    ];
    global $wpdb;
    $table_q = chiaro_table('questions');
    foreach (chiaro_groups() as $group) {
        if (!isset($faq_en[$group['slug']])) {
            continue;
        }
        [$name, $questions] = $faq_en[$group['slug']];
        if (($group['names']['en'] ?? '') === '') {
            chiaro_save_group((int) $group['id'], array_merge($group['names'], ['en' => $name]));
        }
        foreach ($questions as $i => [$question, $answer]) {
            $ref = 'frascella:' . $group['slug'] . ':' . ($i + 1);
            $tgroup = (string) $wpdb->get_var($wpdb->prepare("SELECT tgroup FROM $table_q WHERE legacy_ref = %s", $ref)); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Chiaro's own table name.
            if ($tgroup === '') {
                $frascella_missing["Chiaro {$ref}: no Italian question to translate"] = true;
                continue;
            }
            [$row, $errors] = chiaro_clean_question(['question' => $question, 'answer' => '<p>' . $answer . '</p>', 'lang' => 'en', 'status' => 'published']);
            if ($errors !== []) {
                WP_CLI::warning("Chiaro: «{$question}»: " . implode(' ', $errors));
                continue;
            }
            $done = chiaro_insert_question($row, $tgroup, ['legacy_ref' => $ref . ':en']);
            if (is_wp_error($done) && $done->get_error_code() !== 'chiaro_translated') {
                WP_CLI::warning("Chiaro: «{$question}»: " . $done->get_error_message());
            }
        }
    }
}

/* The menus are copied last, once every English page exists: 99-english-menus.php. */

/* The privacy notice in English (tools/privacy-en.html, the twin of tools/privacy.html) ---- */

$privacy_en = (int) ($frascella_en_ids['privacy'] ?? 0);
$source = dirname(__DIR__) . '/privacy-en.html';
if ($privacy_en > 0 && is_file($source)) {
    // The same numbers 60-contact.php reads: the published form, then Agenda's defaults.
    $settings = function_exists('agenda_option') ? (array) agenda_option() : [];
    $schema = function_exists('agenda_get_form') ? (array) ((agenda_get_form('contatti') ?: [])['schema'] ?? []) : [];
    $retention = (int) ($schema['retention']['days'] ?? $settings['retention_days'] ?? 365);
    $copy = false;
    foreach (function_exists('agenda_get_notifications') ? agenda_get_notifications('request_created') : [] as $n) {
        $copy = $copy || ((string) $n['recipient'] === 'customer' && !empty($n['active']));
    }
    $flags = [
        'pll' => !defined('PLL_COOKIE') || PLL_COOKIE !== false,
        'copy' => $copy,
    ];
    $filled = strtr((string) file_get_contents($source), [
        // PHP's own month names, which are English whatever the site's locale.
        '{{updated}}' => (new DateTimeImmutable('now', wp_timezone()))->format('j F Y'),
        '{{retention}}' => $retention > 0 ? sprintf('%d days', $retention) : 'until the controller deletes them',
        '{{cooldown}}' => (string) (int) ($schema['spam']['contact_cooldown_minutes'] ?? 15),
        '{{per_hour}}' => (string) (int) ($schema['spam']['rate']['per_hour'] ?? 5),
        '{{draft_hours}}' => (string) (int) ($schema['draft']['ttl_hours'] ?? $settings['draft_hours'] ?? 24),
        '{{pll_cookie}}' => defined('PLL_COOKIE') ? (string) PLL_COOKIE : 'pll_language',
    ]);
    $filled = (string) preg_replace_callback(
        '#<!--if:(!?)(\w+)-->(.*?)<!--/if-->#s',
        static fn (array $m): string => (bool) ($flags[$m[2]] ?? false) !== ($m[1] === '!') ? $m[3] : '',
        $filled,
    );
    $filled = trim((string) preg_replace('/^\s*<!--.*?-->\s*/s', '', $filled));
    $filled = (string) preg_replace("/\n{3,}/", "\n\n", $filled);

    $now = trim((string) get_post_field('post_content', $privacy_en));
    $written = (string) get_option('frascella_privacy_written_en', '');
    $same = static fn (string $a, string $b): bool => preg_replace('/<p class="fd-note">.*?<\/p>/', '', $a) === preg_replace('/<p class="fd-note">.*?<\/p>/', '', $b);
    if ($now !== '' && $same($now, $filled)) {
        WP_CLI::log('· English privacy notice up to date');
    } elseif ($rebuild || $now === '' || $now === $written) {
        wp_update_post(['ID' => $privacy_en, 'post_content' => $filled]);
        update_option('frascella_privacy_written_en', trim((string) get_post_field('post_content', $privacy_en)), false);
        WP_CLI::log('✓ English privacy notice written from tools/privacy-en.html');
    } else {
        WP_CLI::log('· English privacy notice edited in WordPress: left alone (rebuild writes it again)');
    }
}

/* What is still Italian ------------------------------------------------------------------- */

foreach (array_keys($frascella_missing) as $missing) {
    WP_CLI::warning("english: no translation for {$missing}");
}
WP_CLI::log($frascella_missing === [] ? '✓ English: every page, project and question translated' : '! English: add the translations above to tools/site/70-english.php');
