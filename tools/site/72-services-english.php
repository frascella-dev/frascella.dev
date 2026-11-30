<?php

/**
 * The service landing pages in English, under /en/services/: the three that 30-services.php
 * adds after the design's «Siti web su misura a Taranto» (which 70-english.php translates).
 *
 * Follows 70-english.php and runs right after it, in the same run: its translator (`$en`),
 * its page and layout copiers (`$translate`, `$copy_layout`) and its dictionary, to which
 * this file adds the words the new pages type. The menus are copied after this
 * (99-english-menus.php), so the footer's «Services» finds these pages.
 *
 * Idempotent: what is already there is left alone; `rebuild` copies the layouts again.
 */

defined('ABSPATH') || exit;

if (!isset($en, $translate, $copy_layout, $frascella_en, $frascella_en_ids) || !is_callable($translate) || !is_callable($copy_layout)) {
    WP_CLI::warning('services english: 70-english.php did not run, so the English service pages wait for it.');

    return;
}

/* The words the Italian pages type (30-services.php), in English ------------------------- */

$frascella_en = array_merge($frascella_en, [
    // Siti WordPress ed e-commerce a Taranto
    'Siti WordPress ed e-commerce a <mark>Taranto</mark>' => 'WordPress websites and e-commerce in <mark>Taranto</mark>',
    'Un tema scritto su misura, Elementor per aggiornarlo da solo e pochi plugin scelti: siti WordPress per attività e professionisti di Taranto e provincia. Se vendi online, anche il negozio, con WooCommerce.' => 'A theme written just for you, Elementor to update it yourself and a few well-chosen plugins: WordPress websites for businesses and professionals in Taranto and its province. If you sell online, the shop too, with WooCommerce.',
    'Guarda un caso studio' => 'See a case study',
    'Un WordPress che resta <u>leggero</u>' => 'A WordPress site that stays <u>light</u>',
    'Tema scritto su misura, niente temi tuttofare comprati' => 'A custom-written theme, no bought do-everything themes',
    'Elementor per cambiare testi, immagini e sezioni da solo' => 'Elementor to change text, images and sections yourself',
    'Pochi plugin, scelti uno per uno' => 'A few plugins, chosen one by one',
    'Pagine curate su telefono quanto su computer' => 'Pages as carefully made for phones as for computers',
    'Titoli, descrizioni e dati strutturati per Google' => 'Titles, descriptions and structured data for Google',
    'Immagini ottimizzate e velocità misurata' => 'Optimised images and measured speed',
    'Mezz’ora di formazione insieme, sul tuo sito' => 'Half an hour of training together, on your own website',
    'Con WooCommerce: catalogo, pagamenti e spedizioni' => 'With WooCommerce: catalogue, payments and shipping',
    'Accessi da amministratore tuoi, dal primo giorno' => 'The administrator logins are yours, from day one',
    'A chi conviene WordPress' => 'Who WordPress suits',
    'Chi aggiorna spesso' => 'People who update often',
    'Ristoranti con il menù che cambia, studi con le novità, associazioni con gli eventi: chi pubblica spesso e vuole farlo da solo.' => 'Restaurants with a changing menu, practices with news, associations with events: anyone who publishes often and wants to do it on their own.',
    'Chi vuole vendere online' => 'Anyone who wants to sell online',
    'Un negozio con catalogo, pagamenti e spedizioni, gestito dallo stesso pannello con cui aggiorni le pagine.' => 'A shop with a catalogue, payments and shipping, managed from the same dashboard you update the pages with.',
    'Chi ha già WordPress' => 'Anyone already on WordPress',
    'Lento, pieno di plugin o con un tema che non si lascia toccare: si rifà il tema, si tolgono i plugin di troppo e i contenuti restano.' => 'Slow, full of plugins or with a theme that won’t let you touch it: the theme is rebuilt, the extra plugins go and the content stays.',
    'Quanto costa un sito WordPress' => 'What a WordPress website costs',
    'Un sito WordPress con tema su misura parte da 1.500 € e arriva fino a 3.000 €: dipende da quante pagine servono, da chi scrive i testi e da cosa deve fare il sito oltre a farsi leggere. Nel prezzo c’è anche mezz’ora di formazione, insieme, sul tuo sito.' => 'A WordPress website with a custom theme starts from €1,500 and goes up to €3,000: it depends on how many pages you need, who writes the copy and what the website has to do besides being read. The price includes half an hour of training, together, on your own website.',
    'Un negozio online con WooCommerce, con catalogo, pagamenti e spedizioni, parte da 2.500 €: il preventivo dipende soprattutto da quanti prodotti caricare e da come vuoi gestire le spedizioni.' => 'An online shop with WooCommerce, with a catalogue, payments and shipping, starts from €2,500: the quote depends mostly on how many products there are to load and how you want to handle shipping.',
    'Se i contenuti cambiano di rado, un <a href="/servizi/siti-web-taranto/">sito su misura</a> può costare meno: parte da 1.200 €.' => 'If your content rarely changes, a <a href="/en/services/websites-taranto/">custom website</a> can cost less: it starts from €1,200.',
    'Sito WordPress su misura' => 'Custom WordPress website',
    "Da 1.500\u{00A0}€" => 'From €1,500',
    "E-commerce WooCommerce da 2.500\u{00A0}€. Pagamento in due tranche: metà alla conferma, metà alla messa online." => 'WooCommerce online shop from €2,500. Payment in two instalments: half on confirmation, half at launch.',
    'Dal tema alla formazione' => 'From the theme to the training',
    'Una chiamata di mezz’ora: cosa vuoi aggiornare da solo, cosa vendi, quali siti ti piacciono.' => 'A half-hour call: what you want to update yourself, what you sell, which websites you like.',
    'Struttura delle pagine, parole chiave e prime schermate del tema. Se c’è un negozio, anche categorie, pagamenti e spedizioni.' => 'Page structure, keywords and the theme’s first screens. If there’s a shop, its categories, payments and shipping too.',
    'Scrivo il tema e preparo le sezioni in Elementor su un sito di prova che puoi aprire quando vuoi.' => 'I write the theme and prepare the sections in Elementor on a test site you can open whenever you like.',
    'Formazione' => 'Training',
    'Messa online, Search Console e mezz’ora insieme su pagine, articoli e, se serve, prodotti e ordini.' => 'Going live, Search Console and half an hour together on pages, posts and, if needed, products and orders.',

    // Web app e gestionali su misura in Puglia
    'Web app e gestionali su misura in <mark>Puglia</mark>' => 'Web apps and management software in <mark>Puglia</mark>',
    'Gestionali, prenotazioni, aree riservate e, se serve, l’app per iOS e Android in Flutter: software costruito sui passaggi della tua azienda, a Taranto e in tutta la Puglia, una fase alla volta.' => 'Management software, bookings, members’ areas and, if you need it, the iOS and Android app in Flutter: software built around the way your company works, in Taranto and across Puglia, one phase at a time.',
    'Dall’idea al software <u>in uso</u>' => 'From the idea to software <u>in use</u>',
    'Analisi di chi userà l’app e di come lavora oggi' => 'A look at who will use the app and how they work today',
    'Prototipo delle schermate prima di scrivere il codice' => 'A prototype of the screens before writing the code',
    'Aree riservate con utenti, ruoli e permessi' => 'Members’ areas with users, roles and permissions',
    'Prenotazioni, calendari e notifiche, se servono' => 'Bookings, calendars and notifications, if you need them',
    'Backend in Node.js con database PostgreSQL' => 'A Node.js backend with a PostgreSQL database',
    'App per iOS e Android in Flutter, quando serve' => 'iOS and Android apps in Flutter, when needed',
    'Ambiente di prova da usare durante lo sviluppo' => 'A test environment to use during development',
    'Rilasci per fasi, con una prima versione da usare presto' => 'Releases in phases, with a first version to use early',
    'Backup, monitoraggio e log degli errori' => 'Backups, monitoring and error logs',
    'Codice, database e accessi tuoi' => 'The code, database and logins are yours',
    'Quando serve una web app' => 'When you need a web app',
    'Chi lavora su fogli Excel' => 'Teams running on spreadsheets',
    'Ordini, turni, magazzino, preventivi: quando il foglio di calcolo condiviso non basta più, un gestionale fatto sui tuoi passaggi.' => 'Orders, shifts, stock, quotes: when the shared spreadsheet isn’t enough any more, management software built around the way you work.',
    'Chi gestisce prenotazioni' => 'Anyone handling bookings',
    'Studi, palestre, noleggi: calendari, disponibilità e promemoria, senza telefonate avanti e indietro.' => 'Practices, gyms, rentals: calendars, availability and reminders, without phone calls back and forth.',
    'Chi lancia un prodotto' => 'Anyone launching a product',
    'Un’idea da portare online: si parte da una prima versione essenziale da far provare, poi si cresce per fasi.' => 'An idea to bring online: you start from an essential first version for people to try, then grow in phases.',
    'Quanto costa una web app' => 'What a web app costs',
    'Una web app non ha un listino: la stimo a giornate di lavoro, dopo aver capito cosa deve fare. Di solito un progetto sta tra 4.000 e 15.000 €, a seconda di funzioni, utenti e integrazioni.' => 'A web app has no price list: I estimate it in working days, once I understand what it has to do. A project usually comes to between €4,000 and €15,000, depending on features, users and integrations.',
    'Ti mando una stima per fasi: sai cosa entra nella prima versione, quanto costa e cosa si può rimandare. Se ti serve solo un’API o un server da sistemare, trovi la tariffa a giornata in <a href="/servizi/backend-cloud-puglia/">Backend e cloud</a>.' => 'I send you an estimate in phases: you know what goes into the first version, what it costs and what can wait. If you only need an API or a server sorted out, you’ll find the day rate under <a href="/en/services/backend-cloud-puglia/">Backend and cloud</a>.',
    'A progetto, stimato a giornate' => 'Per project, estimated by the day',
    "4.000–15.000\u{00A0}€" => '€4,000–15,000',
    'La cifra di solito: la stima precisa, per fasi, arriva dopo la prima chiamata.' => 'The usual figure: the precise estimate, in phases, comes after the first call.',
    'Una fase alla volta' => 'One phase at a time',
    'Analisi' => 'Analysis',
    'Una o più chiamate per capire chi userà l’app, cosa fa oggi e dove perde tempo. Ne esce un elenco di funzioni con le priorità.' => 'One or more calls to understand who will use the app, what they do today and where they lose time. The result is a list of features, in order of priority.',
    'Prototipo' => 'Prototype',
    'Le schermate principali, cliccabili, prima del codice: si cambia idea qui, dove costa poco.' => 'The main screens, clickable, before the code: this is where you change your mind, while it’s cheap.',
    'Una fase alla volta, in un ambiente di prova. A fine fase la usi e mi dici cosa non torna.' => 'One phase at a time, in a test environment. At the end of each phase you use it and tell me what doesn’t add up.',
    'Rilascio' => 'Release',
    'Messa online, backup e monitoraggio. Poi le fasi successive, se e quando servono.' => 'Going live, backups and monitoring. Then the next phases, if and when they’re needed.',

    // Backend, API e cloud in Puglia
    'Backend, API e cloud in <mark>Puglia</mark>' => 'Backend, APIs and cloud in <mark>Puglia</mark>',
    'API in Node.js e Go, Docker, AWS, migrazioni e backup per aziende e agenzie di Taranto, della Puglia e, da remoto, di tutta Italia: il lavoro che non si vede, finché qualcosa non si ferma.' => 'APIs in Node.js and Go, Docker, AWS, migrations and backups for companies and agencies in Taranto, across Puglia and, remotely, all over Italy: the work nobody sees, until something stops.',
    'Quello che sta <u>dietro</u> al sito' => 'What sits <u>behind</u> the website',
    'API in Node.js e Go per collegare siti, app e gestionali' => 'APIs in Node.js and Go to connect websites, apps and management software',
    'Database PostgreSQL progettati sui tuoi dati' => 'PostgreSQL databases designed around your data',
    'Applicazioni in Docker, uguali in prova e online' => 'Applications in Docker, the same in testing and live',
    'Infrastruttura su AWS o su un server tradizionale' => 'Infrastructure on AWS or on a traditional server',
    'Migrazione da un hosting o da un server all’altro' => 'Migration from one hosting provider or server to another',
    'Backup automatici, con una prova di ripristino' => 'Automatic backups, with a restore test',
    'Monitoraggio e un avviso se qualcosa si ferma' => 'Monitoring, and an alert if something stops',
    'HTTPS, aggiornamenti e accessi in ordine' => 'HTTPS, updates and logins in order',
    'Note scritte su quello che ho configurato' => 'Written notes on what I set up',
    'Un piano per quando qualcosa va storto' => 'A plan for when something goes wrong',
    'A chi serve' => 'Who it’s for',
    'Agenzie senza un sistemista' => 'Agencies without a sysadmin',
    'Hai chi disegna e chi scrive il frontend, ma nessuno che segua server, rilasci e backup: posso essere quella persona, a giornata.' => 'You have people who design and people who write the frontend, but nobody looking after servers, releases and backups: I can be that person, by the day.',
    'Aziende con dati da collegare' => 'Companies with data to connect',
    'Dati copiati a mano da un programma all’altro: un’API li fa parlare tra loro, senza copia e incolla.' => 'Data copied by hand from one program to another: an API gets them talking to each other, with no copy and paste.',
    'Chi deve cambiare server' => 'Anyone who needs to change server',
    'Un hosting che costa troppo, un server vecchio o lento: si migra con un backup fresco e un piano per tornare indietro.' => 'Hosting that costs too much, a server that’s old or slow: we migrate with a fresh backup and a plan to roll back.',
    'Quanto costa, a giornata' => 'What it costs, by the day',
    'Il lavoro di backend e cloud lo faccio a giornata: 300–350 € al giorno. Prima di iniziare ti mando una stima delle giornate, voce per voce, così sai l’ordine di grandezza prima di spendere.' => 'I do backend and cloud work by the day: €300–350 a day. Before starting I send you an estimate of the days needed, item by item, so you know the order of magnitude before you spend anything.',
    'Per i lavori che si ripetono c’è un prezzo chiuso: configurare un server nuovo o migrare quello che hai costa tra 300 e 600 €, a seconda di cosa ci gira sopra.' => 'Recurring jobs have a fixed price: setting up a new server or migrating the one you have costs between €300 and €600, depending on what runs on it.',
    'Se devi costruire un’applicazione intera, con le sue schermate, guarda <a href="/servizi/web-app-puglia/">Web app e piattaforme</a>.' => 'If you need to build a whole application, with its own screens, have a look at <a href="/en/services/web-apps-puglia/">Web apps and platforms</a>.',
    'Tariffa a giornata' => 'Day rate',
    "300–350\u{00A0}€" => '€300–350',
    "Al giorno. Configurazione o migrazione di un server: 300–600\u{00A0}€." => 'Per day. Setting up or migrating a server: €300–600.',
    'Dal primo controllo alla consegna' => 'From the first check to the handover',
    'Controllo' => 'Check',
    'Guardo com’è fatto oggi: server, database, rilasci, backup. Ti dico cosa va bene e cosa rischia di rompersi.' => 'I look at how things are set up today: servers, databases, releases, backups. I tell you what’s fine and what’s at risk of breaking.',
    'Stima' => 'Estimate',
    'Le giornate che servono, voce per voce, e cosa si può rimandare. Decidi tu da dove partire.' => 'The days needed, item by item, and what can wait. You decide where to start.',
    'Lavoro' => 'Work',
    'Configuro, migro o sviluppo: prima su un ambiente di prova quando si può, poi online.' => 'I configure, migrate or develop: first in a test environment when possible, then live.',
    'Consegna' => 'Handover',
    'Note scritte su quello che ho fatto, accessi in ordine e un piano per quando qualcosa va storto.' => 'Written notes on what I did, logins in order and a plan for when something goes wrong.',
]);

/* The pages -------------------------------------------------------------------------------- */

// key (30-services.php) => [title, slug, excerpt (the description), meta]; the title is the phrase.
$frascella_services_en = [
    'wordpress' => ['WordPress websites and e-commerce in Taranto', 'wordpress-taranto', 'WordPress websites with a custom theme and WooCommerce online shops for businesses and professionals in Taranto: fast, easy to update yourself, from €1,500.', [
        '_frascella_short' => 'WordPress and e-commerce',
        '_frascella_service' => 'WordPress website and WooCommerce e-commerce development',
        '_frascella_area' => 'Taranto',
    ]],
    'webapp' => ['Web apps and management software in Puglia', 'web-apps-puglia', 'Custom web apps, management software, bookings and members’ areas for companies in Puglia, with a Flutter app if needed: estimated by the day, built in phases.', [
        '_frascella_short' => 'Web apps and platforms',
        '_frascella_service' => 'Custom web app and platform development',
        '_frascella_area' => 'Puglia',
    ]],
    'backend' => ['Backend, APIs and cloud in Puglia', 'backend-cloud-puglia', 'APIs in Node.js and Go, Docker, AWS, migrations and backups for companies and agencies in Puglia and across Italy: €300–350 a day, a server from €300.', [
        '_frascella_short' => 'Backend and cloud',
        '_frascella_service' => 'Backend, API and cloud services development',
        '_frascella_area' => 'Puglia',
    ]],
];
$frascella_missing_before = array_keys($frascella_missing ?? []);
$parent_en = (int) ($frascella_en_ids['servizi'] ?? 0);
foreach ($frascella_services_en as $key => [$title, $slug, $excerpt, $meta]) {
    $from = (int) ($GLOBALS['frascella_seed_pages'][$key] ?? 0);
    if ($from <= 0 || $parent_en <= 0) {
        continue;
    }
    $id = $translate($from, [
        'post_title' => $title,
        'post_name' => $slug,
        'post_parent' => $parent_en,
        'post_excerpt' => $excerpt,
        'menu_order' => (int) get_post_field('menu_order', $from),
    ], false);
    if ($id <= 0) {
        continue;
    }
    $frascella_en_ids[$key] = $id;
    foreach (['_frascella_seo_title' => $title] + $meta as $field => $value) {
        if ((string) get_post_meta($id, $field, true) === '') {
            update_post_meta($id, $field, $value);
        }
    }
    $copy_layout($from, $id, $rebuild);
}
$GLOBALS['frascella_seed_pages_en'] = $frascella_en_ids;

/* The questions (Chiaro) -------------------------------------------------------------------- */

if (function_exists('chiaro_groups') && function_exists('chiaro_insert_question')) {
    // group slug => [English name, [question, answer]… in the Italian order (30-services.php)]
    $faq_services_en = [
        'wordpress-taranto' => ['WordPress in Taranto', [
            ['How much does a WordPress website cost in Taranto?', 'A WordPress website with a custom theme starts from €1,500 and goes up to €3,000; a WooCommerce online shop starts from €2,500. After a call you get an itemised quote, with no surprises.'],
            ['Do you use Elementor?', 'Yes. I write the theme myself, just for you; with Elementor you change text, images and sections without touching the code, and whatever you add takes on the theme’s styles.'],
            ['What does the training cover?', 'Half an hour together, on your own website: how to change text and images, add a page or a post and, if you have a shop, manage products and orders. I also leave you a short written guide.'],
            ['What do I need to open an online shop?', 'From you: photos, descriptions and prices of the products, and your shipping rules. The rest, that is the catalogue, cart and payments with WooCommerce, we set up together.'],
            ['WordPress or a custom website: which should I choose?', 'If you update the content often, WordPress; if it rarely changes and the experience matters most, a custom website.'],
            ['Who updates WordPress and the plugins after delivery?', 'You can do it yourself, or we can agree on an optional monthly plan: updates, backups, speed checks and small changes.'],
        ]],
        'web-app-puglia' => ['Web apps in Puglia', [
            ['How much does a custom web app cost?', 'I estimate it in working days, once I understand what it has to do: a project usually comes to between €4,000 and €15,000. You get an estimate in phases, with what goes into each one.'],
            ['How long does it take?', 'It depends on what it has to do. That’s why we work in phases: a first version to use early, the rest afterwards. The timing of each phase is written in the estimate.'],
            ['Do I need a phone app too?', 'Not always: a well-made web app works in a phone’s browser too. If you need an app to publish in the stores, I build it in Flutter, with one codebase for iOS and Android.'],
            ['Can it connect to the management software I already use?', 'Often, yes, if the software has APIs or lets you export the data. It’s one of the first things we check in the initial call.'],
            ['Will the code be mine?', 'Yes: the code, database and logins are yours. I hand everything over, even if one day you decide to work with someone else.'],
        ]],
        'backend-e-cloud-puglia' => ['Backend and cloud in Puglia', [
            ['How much does backend work cost?', 'I work by the day: €300–350 a day. Setting up or migrating a server costs between €300 and €600. Before starting I send you an estimate of the days needed.'],
            ['Can you move my website to another server?', 'Yes: I prepare the new server, copy the files and database, check that everything works and only at the end move the domain, so the website is down for as little time as possible.'],
            ['AWS or a traditional server: which is better?', 'It depends on how much traffic you have and how much you want to spend each month. I work with both, in Docker, and recommend what you need, not what’s fashionable.'],
            ['How do you handle backups?', 'Automatic, kept away from the server they protect, and with a restore test: a backup that has never been restored is only a hope.'],
            ['Do you work outside Puglia too?', 'Yes. I’m based in Taranto, but this kind of work is almost all done remotely: I’m happy to work with companies and agencies all over Italy.'],
        ]],
    ];
    // Answers an earlier run wrote and the seed has since changed (the Taranto page's first
    // answer with the placeholder the owner filled; the WordPress page's link to the demo
    // article the site no longer has): written again once, while nobody has edited them.
    $priced_en = [
        'frascella:wordpress-taranto:5:en' => [
            'If you update the content often, WordPress; if it rarely changes and the experience matters most, a custom website. I wrote about it here: WordPress or a custom website? How to choose.',
            'If you update the content often, WordPress; if it rarely changes and the experience matters most, a custom website.',
        ],
        'frascella:siti-web-taranto:1:en' => [
            'A custom showcase website starts from € [price]. The final cost depends on the pages, the content and the features: after a call you get an itemised quote, with no surprises.',
            'A custom 4–6 page website starts from €1,200 and goes up to €2,500; a landing page, a single page with a contact form, costs between €500 and €800. After a call you get an itemised quote, with no surprises.',
        ],
    ];
    global $wpdb;
    $table_q = chiaro_table('questions');
    foreach (chiaro_groups() as $group) {
        if (!isset($faq_services_en[$group['slug']])) {
            continue;
        }
        [$name, $questions] = $faq_services_en[$group['slug']];
        if (($group['names']['en'] ?? '') === '') {
            chiaro_save_group((int) $group['id'], array_merge($group['names'], ['en' => $name]));
        }
        foreach ($questions as $i => [$question, $answer]) {
            $ref = 'frascella:' . $group['slug'] . ':' . ($i + 1);
            $tgroup = (string) $wpdb->get_var($wpdb->prepare("SELECT tgroup FROM $table_q WHERE legacy_ref = %s", $ref)); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Chiaro's own table name.
            if ($tgroup === '') {
                WP_CLI::warning("services english: Chiaro {$ref} has no Italian question to translate.");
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
    foreach ($priced_en as $ref => [$old, $new]) {
        $id = (int) $wpdb->get_var($wpdb->prepare("SELECT id FROM $table_q WHERE legacy_ref = %s", $ref)); // phpcs:ignore WordPress.DB.PreparedSQL.InterpolatedNotPrepared -- Chiaro's own table name.
        $now = $id > 0 ? chiaro_get_question($id) : null;
        if ($now !== null && trim(html_entity_decode(wp_strip_all_tags((string) $now['answer']))) === $old) {
            chiaro_update_question($id, ['answer' => '<p>' . $new . '</p>']);
            WP_CLI::log("✓ Chiaro: {$ref} written again");
        }
    }
}

/* What is still Italian: 70-english.php has already reported its own. */
$frascella_missing_new = array_diff(array_keys($frascella_missing ?? []), $frascella_missing_before);
foreach ($frascella_missing_new as $missing) {
    WP_CLI::warning("services english: no translation for {$missing}");
}
WP_CLI::log($frascella_missing_new === [] ? '✓ English: the service pages translated' : '! English: add the translations above to tools/site/72-services-english.php');
