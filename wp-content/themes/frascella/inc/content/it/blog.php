<?php

/**
 * The blog: the posts page and its category archives, the article around its text, and
 * the latest articles as a section of another page (design: SiteBlog, SiteArticolo,
 * PostCard, Article).
 */

declare(strict_types=1);

return [
    'blog' => [
        // The posts page's head; a category's head is its own name and description.
        'title' => 'Appunti di <u>mestiere</u>',
        'lede' => 'Guide pratiche su siti web, WordPress, velocità e SEO locale. Scritte per chi deve decidere, non solo per chi programma.',
        'list' => 'Articoli',
        'filters' => 'Categorie',
        'all' => 'Tutti',

        // Nothing published yet (design: SiteBlogVuoto): the posts page, a category, the end
        // of the only article. The Home leaves its «Dal blog» section out instead.
        'none' => [
            'label' => 'Ancora nessun articolo',
            'title' => 'Il primo appunto è in <u>bozza</u>',
            'text' => 'Lo sto rileggendo per la terza volta. Arriveranno guide pratiche su siti web, WordPress, velocità e SEO locale; intanto guarda cosa ho costruito, o mandami una domanda: magari diventa il primo articolo.',
            'works' => 'Guarda i lavori',
            'ask' => 'Fammi una domanda',
            'all' => 'Tutti gli articoli',
            'category' => [
                'title' => 'Su questo non ho ancora <u>scritto</u>',
                'text' => 'È nella lista degli argomenti. Se hai una domanda proprio su questo, mandamela: magari diventa il primo articolo della categoria.',
            ],
            'related' => [
                'title' => 'Il prossimo articolo è in <u>bozza</u>',
                'text' => 'Per ora questo è l’unico. Intanto puoi vedere cosa ho costruito.',
            ],
        ],

        // A card (design: PostCard). What an article not written yet cannot say stays in brackets.
        'featured' => 'In evidenza',
        'minutes' => '%d min',
        'reading' => '%d min di lettura',
        'noMinutes' => '[min]',
        'noReading' => '[min] di lettura',
        'noDate' => '[data]',
        'noPublished' => '[data di pubblicazione]',
        'read' => 'Leggi',
        'cover' => '[ Immagine di copertina ]',
        'coverArticle' => '[ Immagine di copertina dell’articolo ]',

        // The article (design: Article).
        'article' => 'Articolo',
        'toc' => 'Indice',
        'tocLabel' => 'In questo articolo',
        'table' => 'Tabella',
        'faq' => 'Domande frequenti',
        'author' => [
            'section' => 'Autore',
            'label' => 'Scritto da',
            'bio' => 'Software engineer a Taranto. Progetto e sviluppo siti web, WordPress su misura e piattaforme, dal design al server.',
            'about' => 'Chi sono',
            'linkedin' => 'LinkedIn',
        ],
        'related' => [
            'label' => 'Continua a leggere',
            'title' => 'Articoli correlati',
            'link' => 'Tutti gli articoli',
        ],

        // The latest articles on another page (the plugin's «posts» widget, the Home).
        'widget' => [
            'num' => '03',
            'label' => 'Blog',
            'title' => 'Dal <u>blog</u>',
            'aside' => 'Appunti su siti veloci, WordPress, SEO e backend, scritti per chi deve decidere.',
            'link' => 'Tutti gli articoli',
        ],

        // WordPress's pagination under the grid.
        'pages' => 'Pagine degli articoli',
        'prev' => 'Più recenti',
        'next' => 'Meno recenti',
    ],
];
