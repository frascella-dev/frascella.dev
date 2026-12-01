<?php

/**
 * The services area: the questions (Chiaro), Servizi and the landing pages, one per
 * service and place (design: SiteServizi, SiteServizio; the article's questions from
 * SiteArticolo):
 *   /servizi/siti-web-taranto/      siti su misura and landing pages (the design's page)
 *   /servizi/wordpress-taranto/     WordPress with its own theme, and WooCommerce shops
 *   /servizi/web-app-puglia/        web apps, management software, Flutter apps
 *   /servizi/backend-cloud-puglia/  APIs, Docker, AWS, migrations, by the day
 * Each new page has the design's sections in the same order, with words of its own: a
 * search engine sees one page per search, not the same page with another noun.
 *
 * The prices are the owner's (November 2026); nothing says how VAT applies, by his choice.
 * The questions are the design's and the owner's facts. Each has a `legacy_ref`, so a
 * second run finds it instead of adding it again — and an answer edited in Chiaro is never
 * overwritten.
 */

defined('ABSPATH') || exit;

$pages = $GLOBALS['frascella_seed_pages'] ?? [];

/* The questions: one Chiaro group per page, named so its slug is the one the pages ask for. */
if (function_exists('chiaro_save_group') && function_exists('chiaro_insert_question')) {
    $faq = [
        // slug => [name, [question, answer]…]
        'servizi' => ['Servizi', [
            ['Quanto costa un sito?', 'Dipende da pagine, contenuti e funzioni. Dopo una prima chiamata ti mando un preventivo a voci, con cosa è incluso e cosa no. Nessun costo nascosto, nessun abbonamento obbligatorio.'],
            ['Quanto tempo serve?', 'Per un sito vetrina di solito 3–6 settimane dalla conferma, contenuti permettendo. Per web app e piattaforme facciamo un piano per fasi.'],
            ['Posso aggiornare i contenuti da solo?', 'Sì. Con WordPress modifichi testi, immagini e articoli da un pannello semplice; alla consegna ti lascio una breve guida pensata sul tuo sito.'],
            ['Lavori solo a Taranto?', 'Sono a Taranto e mi piace incontrare i clienti di persona, ma lavoro volentieri anche da remoto in tutta Italia.'],
        ]],
        'siti-web-taranto' => ['Siti web Taranto', [
            ['Quanto costa un sito web a Taranto?', 'Un sito su misura di 4–6 pagine parte da 1.200 € e arriva fino a 2.500 €; una landing page, una sola pagina con il modulo di contatto, costa tra 500 e 800 €. Dopo una chiamata ricevi un preventivo a voci, senza sorprese.'],
            ['In quanto tempo è online?', 'Di solito tra 3 e 6 settimane dalla conferma. I tempi dipendono soprattutto dai contenuti: se testi e foto sono pronti, si va più veloci.'],
            ['Mi aiuti anche con i testi e le foto?', 'Sì. Posso impostare i testi partendo da una nostra chiacchierata e da quello che cercano i tuoi clienti; per le foto ti indico come farle o a chi rivolgerti.'],
            ['Il sito sarà mio?', 'Sì: dominio, hosting e codice sono intestati a te. Ti consegno tutti gli accessi, anche se in futuro decidessi di lavorare con qualcun altro.'],
            ['Fai anche la manutenzione?', 'Sì, con un piano mensile opzionale: aggiornamenti, backup, controllo della velocità e piccole modifiche. Se non ti serve, non lo paghi.'],
        ]],
        'wordpress-taranto' => ['WordPress Taranto', [
            ['Quanto costa un sito WordPress a Taranto?', 'Un sito WordPress con tema su misura parte da 1.500 € e arriva fino a 3.000 €; un e-commerce con WooCommerce parte da 2.500 €. Dopo una chiamata ricevi un preventivo a voci, senza sorprese.'],
            ['Usi Elementor?', 'Sì. Il tema lo scrivo io, su misura; con Elementor cambi testi, immagini e sezioni senza toccare il codice, e quello che aggiungi prende gli stili del tema.'],
            ['Cosa comprende la formazione?', 'Mezz’ora insieme, sul tuo sito: come cambiare testi e immagini, aggiungere una pagina o un articolo e, se hai un negozio, gestire prodotti e ordini. Ti lascio anche una breve guida scritta.'],
            ['Cosa serve per aprire un e-commerce?', 'Da parte tua foto, descrizioni e prezzi dei prodotti, e le regole di spedizione. Il resto, cioè catalogo, carrello e pagamenti con WooCommerce, lo configuriamo insieme.'],
            ['WordPress o sito su misura: quale scelgo?', 'Se aggiorni spesso i contenuti, WordPress; se cambiano di rado e conta soprattutto l’esperienza, un sito su misura.'],
            ['Chi aggiorna WordPress e i plugin dopo la consegna?', 'Puoi farlo tu, oppure possiamo concordare un piano mensile opzionale: aggiornamenti, backup, controllo della velocità e piccole modifiche.'],
        ]],
        'web-app-puglia' => ['Web app Puglia', [
            ['Quanto costa una web app su misura?', 'La stimo a giornate di lavoro, dopo aver capito cosa deve fare: di solito un progetto sta tra 4.000 e 15.000 €. Ricevi una stima per fasi, con cosa entra in ciascuna.'],
            ['Quanto tempo serve?', 'Dipende da cosa deve fare. Per questo lavoriamo per fasi: una prima versione da usare presto, il resto dopo. I tempi di ogni fase sono scritti nella stima.'],
            ['Serve anche l’app per telefono?', 'Non sempre: una web app fatta bene si usa anche dal browser del telefono. Se serve un’app da pubblicare negli store, la sviluppo in Flutter, con un solo codice per iOS e Android.'],
            ['Si può collegare al gestionale che uso già?', 'Spesso sì, se il gestionale ha delle API o permette di esportare i dati. È una delle prime cose che verifichiamo nella chiamata iniziale.'],
            ['Il codice sarà mio?', 'Sì: codice, database e accessi sono tuoi. Ti consegno tutto, anche se in futuro decidessi di lavorare con qualcun altro.'],
        ]],
        'backend-e-cloud-puglia' => ['Backend e cloud Puglia', [
            ['Quanto costa il lavoro di backend?', 'Lavoro a giornata: 300–350 € al giorno. Configurare o migrare un server costa tra 300 e 600 €. Prima di iniziare ti mando una stima delle giornate che servono.'],
            ['Puoi spostare il mio sito su un altro server?', 'Sì: preparo il nuovo server, copio file e database, controllo che tutto funzioni e solo alla fine sposto il dominio, così il sito resta fermo il meno possibile.'],
            ['Meglio AWS o un server tradizionale?', 'Dipende da quanto traffico hai e da quanto vuoi spendere ogni mese. Lavoro con entrambi, in Docker, e ti consiglio quello che ti serve, non quello di moda.'],
            ['Come gestisci i backup?', 'Automatici, conservati lontano dal server che proteggono, e con una prova di ripristino: un backup mai ripristinato è solo una speranza.'],
            ['Lavori anche fuori dalla Puglia?', 'Sì. Sono a Taranto, ma questo lavoro si fa quasi tutto da remoto: lavoro volentieri con aziende e agenzie di tutta Italia.'],
        ]],
    ];
    // Answers an earlier run wrote and the seed has since changed (a placeholder the owner
    // filled, a link to the demo article the site no longer has): written again once, and
    // only while nobody has edited them in Chiaro.
    $was = [
        'frascella:siti-web-taranto:1' => 'Un sito vetrina su misura parte da [prezzo] €. Il costo finale dipende da pagine, contenuti e funzioni: dopo una chiamata ricevi un preventivo a voci, senza sorprese.',
        'frascella:wordpress-taranto:5' => 'Se aggiorni spesso i contenuti, WordPress; se cambiano di rado e conta soprattutto l’esperienza, un sito su misura. Ne ho scritto qui: WordPress o sito su misura? Come scegliere.',
    ];
    foreach ($faq as $slug => [$name, $questions]) {
        $found = array_values(array_filter(chiaro_groups(), static fn (array $g): bool => $g['slug'] === $slug));
        $group = $found !== [] ? (int) $found[0]['id'] : chiaro_save_group(0, ['it' => $name]);
        if (!is_int($group) || $group <= 0) {
            WP_CLI::warning("Chiaro: the group «{$name}» could not be created.");
            continue;
        }
        foreach ($questions as $i => [$question, $answer]) {
            [$row, $errors] = chiaro_clean_question([
                'question' => $question,
                'answer' => '<p>' . $answer . '</p>',
                'lang' => 'it',
                'group_id' => $group,
                'status' => 'published',
            ]);
            if ($errors !== []) {
                WP_CLI::warning("Chiaro: «{$question}»: " . implode(' ', $errors));
                continue;
            }
            $ref = 'frascella:' . $slug . ':' . ($i + 1);
            $id = chiaro_insert_question($row, null, ['legacy_ref' => $ref]);
            $now = is_int($id) && isset($was[$ref]) ? chiaro_get_question($id) : null;
            if ($now !== null && trim(html_entity_decode(wp_strip_all_tags((string) $now['answer']))) === $was[$ref]) {
                chiaro_update_question($id, ['answer' => $row['answer']]);
                WP_CLI::log("✓ Chiaro: «{$question}» written again");
            }
        }
    }
}

/* Servizi: the four services as cards, the process, the questions. */
if (!empty($pages['servizi'])) {
    frascella_seed_layout((int) $pages['servizi'], [
        ['page-head', [
            'title' => 'Siti web, app e backend: cosa posso <mark>fare</mark> per te',
            'lede' => 'Dal sito vetrina alla piattaforma su misura, con un solo interlocutore per design, codice e messa online.',
        ]],
        ['services', ['layout' => 'cards']],
        ['steps', [
            'h_aside' => 'Quattro passaggi, sempre gli stessi. Sai in ogni momento cosa sto facendo e cosa serve da te.',
        ]],
        ['faq', ['group' => 'servizi', 'h_num' => '02']],
    ], $rebuild);
}

/** A landing page's `Service` (inc/schema.php), its short name and its title phrase; an edited field stays. */
$frascella_landing_meta = static function (int $id, array $meta): void {
    foreach ($meta as $key => $value) {
        if ($id > 0 && (string) get_post_meta($id, $key, true) === '') {
            update_post_meta($id, $key, $value);
        }
    }
};

/* «Siti web su misura a Taranto»: the design's landing page. Its checks, cards and price are
   the words' defaults (inc/content/it/services.php). */
if (!empty($pages['taranto'])) {
    $taranto = (int) $pages['taranto'];
    frascella_seed_layout($taranto, [
        ['page-head', [
            'title' => 'Siti web su misura a <mark>Taranto</mark>',
            'lede' => 'Mi occupo della realizzazione di siti web su misura per attività, professionisti e studi della provincia di Taranto: veloci, facili da aggiornare e costruiti per comparire su Google quando qualcuno cerca proprio te.',
            'primary' => 'Chiedi un preventivo',
            'secondary' => 'Guarda i lavori',
            'secondary_url' => ['url' => frascella_page_url('lavori')],
        ]],
        ['checks', []],
        ['cards', []],
        ['price', []],
        ['steps', ['h_num' => '04', 'h_title' => 'Dalla chiamata al sito online']],
        ['faq', ['group' => 'siti-web-taranto', 'h_num' => '05']],
    ], $rebuild);
    // «Realizzazione siti web» is how people search for this service: the title, the
    // description and the lede say it (the design's H1 stays).
    $frascella_landing_meta($taranto, ['_frascella_service' => 'Realizzazione di siti web su misura', '_frascella_area' => 'Taranto']);
}

/* The other services' landing pages, on the same sections as Taranto's. */
if (!empty($pages['servizi'])) {
    $lines = static fn (array $texts): array => array_map(static fn (string $text): array => ['text' => $text], $texts);
    $pairs = static fn (array $items): array => array_map(static fn (string $title, string $text): array => ['title' => $title, 'text' => $text], array_keys($items), $items);
    // A case study only once it is written: until then the project's page leads back to the
    // work with a redirect, and a button should not point at a redirect.
    $case = get_page_by_path('seveninktattoo', OBJECT, 'progetto');
    $case = $case instanceof WP_Post && trim(wp_strip_all_tags((string) $case->post_content)) !== '' ? $case : null;

    // key => page, its `Service`, its sections' words
    $frascella_landings = [
        'wordpress' => [
            'title' => 'Siti WordPress ed e-commerce a Taranto',
            'slug' => 'wordpress-taranto',
            'excerpt' => 'Siti WordPress con tema su misura ed e-commerce WooCommerce per attività e professionisti di Taranto: veloci e facili da aggiornare da soli, da 1.500 €.',
            'meta' => ['_frascella_short' => 'WordPress ed e-commerce', '_frascella_service' => 'Realizzazione di siti WordPress ed e-commerce WooCommerce', '_frascella_area' => 'Taranto'],
            'head' => [
                'title' => 'Siti WordPress ed e-commerce a <mark>Taranto</mark>',
                'lede' => 'Un tema scritto su misura, Elementor per aggiornarlo da solo e pochi plugin scelti: siti WordPress per attività e professionisti di Taranto e provincia. Se vendi online, anche il negozio, con WooCommerce.',
                'primary' => 'Chiedi un preventivo',
                'secondary' => $case ? 'Guarda un caso studio' : 'Guarda i lavori',
                'secondary_url' => ['url' => $case ? (string) get_permalink($case) : frascella_page_url('lavori')],
            ],
            'checks' => ['Un WordPress che resta <u>leggero</u>', [
                'Tema scritto su misura, niente temi tuttofare comprati',
                'Elementor per cambiare testi, immagini e sezioni da solo',
                'Pochi plugin, scelti uno per uno',
                'Pagine curate su telefono quanto su computer',
                'Titoli, descrizioni e dati strutturati per Google',
                'Immagini ottimizzate e velocità misurata',
                'Modulo contatti e privacy a norma GDPR',
                'Mezz’ora di formazione insieme, sul tuo sito',
                'Con WooCommerce: catalogo, pagamenti e spedizioni',
                'Accessi da amministratore tuoi, dal primo giorno',
            ]],
            'cards' => ['A chi conviene WordPress', [
                'Chi aggiorna spesso' => 'Ristoranti con il menù che cambia, studi con le novità, associazioni con gli eventi: chi pubblica spesso e vuole farlo da solo.',
                'Chi vuole vendere online' => 'Un negozio con catalogo, pagamenti e spedizioni, gestito dallo stesso pannello con cui aggiorni le pagine.',
                'Chi ha già WordPress' => 'Lento, pieno di plugin o con un tema che non si lascia toccare: si rifà il tema, si tolgono i plugin di troppo e i contenuti restano.',
            ]],
            'price' => [
                'h_title' => 'Quanto costa un sito WordPress',
                'text' => [
                    'Un sito WordPress con tema su misura parte da 1.500 € e arriva fino a 3.000 €: dipende da quante pagine servono, da chi scrive i testi e da cosa deve fare il sito oltre a farsi leggere. Nel prezzo c’è anche mezz’ora di formazione, insieme, sul tuo sito.',
                    'Un negozio online con WooCommerce, con catalogo, pagamenti e spedizioni, parte da 2.500 €: il preventivo dipende soprattutto da quanti prodotti caricare e da come vuoi gestire le spedizioni.',
                    'Se i contenuti cambiano di rado, un <a href="/servizi/siti-web-taranto/">sito su misura</a> può costare meno: parte da 1.200 €.',
                ],
                'name' => 'Sito WordPress su misura',
                'amount' => "Da 1.500\u{00A0}€",
                'note' => "E-commerce WooCommerce da 2.500\u{00A0}€. Pagamento in due tranche: metà alla conferma, metà alla messa online.",
            ],
            'steps' => ['Dal tema alla formazione', [
                'Ascolto' => 'Una chiamata di mezz’ora: cosa vuoi aggiornare da solo, cosa vendi, quali siti ti piacciono.',
                'Progetto' => 'Struttura delle pagine, parole chiave e prime schermate del tema. Se c’è un negozio, anche categorie, pagamenti e spedizioni.',
                'Sviluppo' => 'Scrivo il tema e preparo le sezioni in Elementor su un sito di prova che puoi aprire quando vuoi.',
                'Formazione' => 'Messa online, Search Console e mezz’ora insieme su pagine, articoli e, se serve, prodotti e ordini.',
            ]],
            'faq' => 'wordpress-taranto',
        ],
        'webapp' => [
            'title' => 'Web app e gestionali su misura in Puglia',
            'slug' => 'web-app-puglia',
            'excerpt' => 'Web app, gestionali, prenotazioni e aree riservate su misura per aziende e studi in Puglia, con l’app in Flutter se serve: stima a giornate, lavoro per fasi.',
            'meta' => ['_frascella_short' => 'Web app e piattaforme', '_frascella_service' => 'Sviluppo di web app e piattaforme su misura', '_frascella_area' => 'Puglia'],
            'head' => [
                'title' => 'Web app e gestionali su misura in <mark>Puglia</mark>',
                'lede' => 'Gestionali, prenotazioni, aree riservate e, se serve, l’app per iOS e Android in Flutter: software costruito sui passaggi della tua azienda, a Taranto e in tutta la Puglia, una fase alla volta.',
                'primary' => 'Chiedi un preventivo',
                'secondary' => 'Guarda i lavori',
                'secondary_url' => ['url' => frascella_page_url('lavori')],
            ],
            'checks' => ['Dall’idea al software <u>in uso</u>', [
                'Analisi di chi userà l’app e di come lavora oggi',
                'Prototipo delle schermate prima di scrivere il codice',
                'Aree riservate con utenti, ruoli e permessi',
                'Prenotazioni, calendari e notifiche, se servono',
                'Backend in Node.js con database PostgreSQL',
                'App per iOS e Android in Flutter, quando serve',
                'Ambiente di prova da usare durante lo sviluppo',
                'Rilasci per fasi, con una prima versione da usare presto',
                'Backup, monitoraggio e log degli errori',
                'Codice, database e accessi tuoi',
            ]],
            'cards' => ['Quando serve una web app', [
                'Chi lavora su fogli Excel' => 'Ordini, turni, magazzino, preventivi: quando il foglio di calcolo condiviso non basta più, un gestionale fatto sui tuoi passaggi.',
                'Chi gestisce prenotazioni' => 'Studi, palestre, noleggi: calendari, disponibilità e promemoria, senza telefonate avanti e indietro.',
                'Chi lancia un prodotto' => 'Un’idea da portare online: si parte da una prima versione essenziale da far provare, poi si cresce per fasi.',
            ]],
            'price' => [
                'h_title' => 'Quanto costa una web app',
                'text' => [
                    'Una web app non ha un listino: la stimo a giornate di lavoro, dopo aver capito cosa deve fare. Di solito un progetto sta tra 4.000 e 15.000 €, a seconda di funzioni, utenti e integrazioni.',
                    'Ti mando una stima per fasi: sai cosa entra nella prima versione, quanto costa e cosa si può rimandare. Se ti serve solo un’API o un server da sistemare, trovi la tariffa a giornata in <a href="/servizi/backend-cloud-puglia/">Backend e cloud</a>.',
                ],
                'name' => 'A progetto, stimato a giornate',
                'amount' => "4.000–15.000\u{00A0}€",
                'note' => 'La cifra di solito: la stima precisa, per fasi, arriva dopo la prima chiamata.',
            ],
            'steps' => ['Una fase alla volta', [
                'Analisi' => 'Una o più chiamate per capire chi userà l’app, cosa fa oggi e dove perde tempo. Ne esce un elenco di funzioni con le priorità.',
                'Prototipo' => 'Le schermate principali, cliccabili, prima del codice: si cambia idea qui, dove costa poco.',
                'Sviluppo' => 'Una fase alla volta, in un ambiente di prova. A fine fase la usi e mi dici cosa non torna.',
                'Rilascio' => 'Messa online, backup e monitoraggio. Poi le fasi successive, se e quando servono.',
            ]],
            'faq' => 'web-app-puglia',
        ],
        'backend' => [
            'title' => 'Backend, API e cloud in Puglia',
            'slug' => 'backend-cloud-puglia',
            'excerpt' => 'API in Node.js e Go, Docker, AWS, migrazioni e backup per aziende e agenzie in Puglia e in tutta Italia: 300–350 € al giorno, un server da 300 €.',
            'meta' => ['_frascella_short' => 'Backend e cloud', '_frascella_service' => 'Sviluppo backend, API e servizi cloud', '_frascella_area' => 'Puglia'],
            'head' => [
                'title' => 'Backend, API e cloud in <mark>Puglia</mark>',
                'lede' => 'API in Node.js e Go, Docker, AWS, migrazioni e backup per aziende e agenzie di Taranto, della Puglia e, da remoto, di tutta Italia: il lavoro che non si vede, finché qualcosa non si ferma.',
                'primary' => 'Chiedi un preventivo',
                'secondary' => 'Guarda i lavori',
                'secondary_url' => ['url' => frascella_page_url('lavori')],
            ],
            'checks' => ['Quello che sta <u>dietro</u> al sito', [
                'API in Node.js e Go per collegare siti, app e gestionali',
                'Database PostgreSQL progettati sui tuoi dati',
                'Applicazioni in Docker, uguali in prova e online',
                'Infrastruttura su AWS o su un server tradizionale',
                'Migrazione da un hosting o da un server all’altro',
                'Backup automatici, con una prova di ripristino',
                'Monitoraggio e un avviso se qualcosa si ferma',
                'HTTPS, aggiornamenti e accessi in ordine',
                'Note scritte su quello che ho configurato',
                'Un piano per quando qualcosa va storto',
            ]],
            'cards' => ['A chi serve', [
                'Agenzie senza un sistemista' => 'Hai chi disegna e chi scrive il frontend, ma nessuno che segua server, rilasci e backup: posso essere quella persona, a giornata.',
                'Aziende con dati da collegare' => 'Dati copiati a mano da un programma all’altro: un’API li fa parlare tra loro, senza copia e incolla.',
                'Chi deve cambiare server' => 'Un hosting che costa troppo, un server vecchio o lento: si migra con un backup fresco e un piano per tornare indietro.',
            ]],
            'price' => [
                'h_title' => 'Quanto costa, a giornata',
                'text' => [
                    'Il lavoro di backend e cloud lo faccio a giornata: 300–350 € al giorno. Prima di iniziare ti mando una stima delle giornate, voce per voce, così sai l’ordine di grandezza prima di spendere.',
                    'Per i lavori che si ripetono c’è un prezzo chiuso: configurare un server nuovo o migrare quello che hai costa tra 300 e 600 €, a seconda di cosa ci gira sopra.',
                    'Se devi costruire un’applicazione intera, con le sue schermate, guarda <a href="/servizi/web-app-puglia/">Web app e piattaforme</a>.',
                ],
                'name' => 'Tariffa a giornata',
                'amount' => "300–350\u{00A0}€",
                'note' => "Al giorno. Configurazione o migrazione di un server: 300–600\u{00A0}€.",
            ],
            'steps' => ['Dal primo controllo alla consegna', [
                'Controllo' => 'Guardo com’è fatto oggi: server, database, rilasci, backup. Ti dico cosa va bene e cosa rischia di rompersi.',
                'Stima' => 'Le giornate che servono, voce per voce, e cosa si può rimandare. Decidi tu da dove partire.',
                'Lavoro' => 'Configuro, migro o sviluppo: prima su un ambiente di prova quando si può, poi online.',
                'Consegna' => 'Note scritte su quello che ho fatto, accessi in ordine e un piano per quando qualcosa va storto.',
            ]],
            'faq' => 'backend-e-cloud-puglia',
        ],
    ];

    foreach ($frascella_landings as $key => $landing) {
        $id = frascella_seed_page($landing['title'], $landing['slug'], (int) $pages['servizi'], $landing['excerpt']);
        if ($id <= 0) {
            WP_CLI::warning("services: the page «{$landing['title']}» could not be created.");
            continue;
        }
        if (function_exists('pll_set_post_language') && function_exists('pll_get_post_language') && !pll_get_post_language($id)) {
            pll_set_post_language($id, 'it');
        }
        $GLOBALS['frascella_seed_pages'][$key] = $id;
        $frascella_landing_meta($id, ['_frascella_seo_title' => $landing['title']] + $landing['meta']);

        [$checksTitle, $checks] = $landing['checks'];
        [$cardsTitle, $cards] = $landing['cards'];
        [$stepsTitle, $steps] = $landing['steps'];
        $price = $landing['price'];
        frascella_seed_layout($id, [
            ['page-head', $landing['head']],
            ['checks', ['h_title' => $checksTitle, 'items' => $lines($checks)]],
            ['cards', ['h_title' => $cardsTitle, 'items' => $pairs($cards)]],
            // The price card's words are the widget's own fields (its «Texts»), over the tree's.
            ['price', [
                'h_title' => $price['h_title'],
                't__price__text' => implode("\n\n", $price['text']),
                't__price__name' => $price['name'],
                't__price__amount' => $price['amount'],
                't__price__note' => $price['note'],
            ]],
            ['steps', ['h_num' => '04', 'h_title' => $stepsTitle, 'items' => $pairs($steps)]],
            ['faq', ['group' => $landing['faq'], 'h_num' => '05']],
        ], $rebuild);
    }

    /* The footer's «Servizi» menu (10-basics.php) led three services to Servizi while they
       had no page: each such item now leads to its page. An item edited or moved in
       Appearance → Menus is not one of them, and stays as it is. */
    $menu = (int) (get_nav_menu_locations()['services'] ?? 0);
    $to = [
        'WordPress' => (int) ($GLOBALS['frascella_seed_pages']['wordpress'] ?? 0),
        'Web app' => (int) ($GLOBALS['frascella_seed_pages']['webapp'] ?? 0),
        'Backend e cloud' => (int) ($GLOBALS['frascella_seed_pages']['backend'] ?? 0),
    ];
    foreach ($menu > 0 ? (wp_get_nav_menu_items($menu) ?: []) : [] as $item) {
        $title = (string) get_post_field('post_title', (int) $item->ID);
        $page = $to[$title] ?? 0;
        if ($page > 0 && $item->type === 'post_type' && (int) $item->object_id === (int) $pages['servizi']) {
            wp_update_nav_menu_item($menu, (int) $item->ID, [
                'menu-item-object-id' => $page,
                'menu-item-object' => 'page',
                'menu-item-type' => 'post_type',
                'menu-item-title' => $title,
                'menu-item-position' => (int) $item->menu_order,
                'menu-item-status' => 'publish',
            ]);
            WP_CLI::log("✓ Menu «Servizi»: «{$title}» leads to its page");
        }
    }
}
