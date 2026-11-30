<?php

/**
 * The services area (design: SiteServizi, SiteServizio, the services rows of SiteHome;
 * components ServiceRow, Process, FAQ): the four services, the process, what a site
 * includes, who it is for, the price, and the heading of the questions — the questions
 * themselves are Chiaro's (tools/site/30-services.php).
 *
 * Each section's heading is num · label · title · aside · link under its key, read by
 * frascella_widget_head(); a page types its own number and title over them. The defaults
 * are the page the section first appears on: services → Home, steps → Servizi, checks,
 * cards and price → the landing page «Siti web su misura a Taranto».
 *
 * Corrected from the design, with the owner's facts: he builds with WordPress and
 * Elementor, so WordPress is «temi su misura e pochi plugin scelti», never «senza page
 * builder» or «temi a blocchi».
 */

declare(strict_types=1);

return [
    'services' => [
        'num' => '02',
        'label' => 'Servizi',
        'title' => 'Cosa <mark>faccio</mark>',
        'aside' => 'Dal sito vetrina alla piattaforma su misura. Un solo interlocutore per design, codice e messa online.',
        'link' => 'Tutti i servizi',
        // The link at the foot of a card whose service has a page of its own.
        'more' => 'Scopri il servizio',
        // A card whose service has no page yet: a card, not a link.
        'soon' => 'Pagina dedicata in arrivo',
        // Always these four, in this order (design: ServiceRow). `text` is the row's line
        // on Home, `card_text` the card's on Servizi, closed by the service's price (the
        // owner's); `url` a page's path — empty while the service has no page of its own
        // (the rows then lead to Servizi).
        'items' => [
            [
                'title' => 'Siti web su misura',
                'text' => 'Vetrine, landing e portfolio disegnati da zero: veloci, accessibili, facili da trovare.',
                'card_text' => "Vetrine, landing e portfolio disegnati da zero: veloci, accessibili, costruiti per farsi trovare su Google.<br><strong>Landing page da 500\u{00A0}€, siti da 1.200\u{00A0}€</strong>",
                'tags' => 'Design, SEO tecnico, Core Web Vitals',
                'url' => 'servizi/siti-web-taranto',
            ],
            [
                'title' => 'WordPress, fatto bene',
                'text' => 'Temi su misura e pochi plugin scelti: modifichi tu i contenuti, il sito resta leggero.',
                'card_text' => "Temi su misura e pochi plugin scelti: aggiorni tu testi e immagini, il sito resta leggero e sicuro.<br><strong>Siti da 1.500\u{00A0}€, e-commerce da 2.500\u{00A0}€</strong>",
                'tags' => 'Tema su misura, Elementor, WooCommerce',
                'url' => 'servizi/wordpress-taranto',
            ],
            [
                'title' => 'Web app e piattaforme',
                'text' => 'Gestionali, aree riservate, prenotazioni e SaaS, fino alle app mobile in Flutter.',
                'card_text' => "Gestionali, aree riservate, prenotazioni e SaaS. Se serve, anche l’app per iOS e Android in Flutter.<br><strong>A progetto, di solito 4.000–15.000\u{00A0}€</strong>",
                'tags' => 'Node.js, PostgreSQL, Flutter',
                'url' => 'servizi/web-app-puglia',
            ],
            [
                'title' => 'Backend e cloud',
                'text' => 'API in Node.js e Go, database, Docker e AWS, con backup e monitoraggio.',
                'card_text' => "API in Node.js e Go, database, Docker e AWS. Con backup, monitoraggio e un piano se qualcosa va storto.<br><strong>A giornata, 300–350\u{00A0}€</strong>",
                'tags' => 'API, Docker, AWS',
                'url' => 'servizi/backend-cloud-puglia',
            ],
        ],
    ],

    // The process (design: Process). No aside here: Servizi types its own, and the
    // landing page's heading has none.
    'steps' => [
        'num' => '01',
        'label' => 'Metodo',
        'title' => 'Come <u>lavoro</u>',
        'items' => [
            ['title' => 'Ascolto', 'text' => 'Una chiamata di mezz’ora: obiettivi, pubblico, esempi che ti piacciono. Ti rispondo con domande precise, non con un listino.'],
            ['title' => 'Progetto', 'text' => 'Struttura delle pagine, parole chiave e prime schermate. Decidiamo insieme prima di scrivere una riga di codice.'],
            ['title' => 'Sviluppo', 'text' => 'Costruisco il sito in un ambiente di prova che puoi aprire quando vuoi. Ogni settimana vedi a che punto siamo.'],
            ['title' => 'Online', 'text' => 'Messa online, Search Console, misure di velocità e una breve guida per gestire i contenuti da solo.'],
        ],
    ],

    'checks' => [
        'num' => '01',
        'label' => 'Cosa include',
        'title' => 'Tutto quello che serve, <u>niente di più</u>',
        'items' => [
            ['text' => 'Design su misura, niente template comprati'],
            ['text' => 'Versione mobile curata quanto quella desktop'],
            ['text' => 'Testi organizzati per le ricerche dei tuoi clienti'],
            ['text' => 'SEO tecnico: titoli, dati strutturati, sitemap'],
            ['text' => 'Scheda Google e Search Console collegate'],
            ['text' => 'Velocità misurata: Core Web Vitals in verde'],
            ['text' => 'Modulo contatti e privacy a norma GDPR'],
            ['text' => 'Pannello per aggiornare testi e immagini'],
            ['text' => 'Guida alla gestione e un mese di assistenza'],
            ['text' => 'Codice e accessi tuoi, sempre'],
        ],
    ],

    // Three cards that are not links («Per chi è»; Chi sono types its principles).
    'cards' => [
        'num' => '02',
        'label' => 'Per chi è',
        'title' => 'Per chi è pensato',
        'items' => [
            ['title' => 'Attività locali', 'text' => 'Negozi, ristoranti, studi e laboratori che vogliono farsi trovare da chi cerca in zona, non solo da chi li conosce già.'],
            ['title' => 'Professionisti', 'text' => 'Avvocati, medici, consulenti, tatuatori: un sito che spiega cosa fai e porta richieste giuste, non solo visite.'],
            ['title' => 'Chi ha un sito vecchio', 'text' => 'Lento, impossibile da aggiornare o pieno di plugin inutili: si rifà, mantenendo quello che su Google già funziona.'],
        ],
    ],

    // The price of «Siti web su misura a Taranto» (the owner's): a site of 4–6 pages, and the
    // one-page landing. The other landing pages type theirs in the widget
    // (tools/site/30-services.php). How VAT applies is not said, by the owner's choice.
    'price' => [
        'num' => '03',
        'label' => 'Prezzo',
        'title' => 'Quanto costa',
        'text' => [
            'Un sito di 4–6 pagine, con design su misura, SEO tecnico e velocità misurata, parte da 1.200 € e arriva fino a 2.500 €. Il preventivo finale dipende da quante pagine servono, da chi scrive i testi e da eventuali funzioni in più, come prenotazioni o più lingue.',
            'Ti basta una pagina sola? Una landing page con design su misura e modulo di contatto costa tra 500 e 800 €. Se invece vuoi aggiornare tu il sito ogni settimana, o vendere online, guarda <a href="/servizi/wordpress-taranto/">WordPress ed e-commerce</a>.',
            'Ti mando sempre un preventivo a voci: sai cosa paghi, cosa è incluso e cosa costa l’eventuale manutenzione dopo la consegna.',
        ],
        'name' => 'Sito su misura, 4–6 pagine',
        'amount' => "Da 1.200\u{00A0}€",
        'note' => "Landing page di una sola pagina: 500–800\u{00A0}€. Pagamento in due tranche: metà alla conferma, metà alla messa online.",
        'button' => 'Chiedi un preventivo',
    ],

    // The heading of a page's questions; the number is the page's.
    'faq' => [
        'num' => '',
        'label' => 'Domande',
        'title' => 'Domande frequenti',
        // In Elementor only, while the widget has no published question to show.
        'empty' => 'Nessuna domanda pubblicata in questo gruppo di Chiaro.',
    ],
];
