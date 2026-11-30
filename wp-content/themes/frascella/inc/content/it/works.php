<?php

/**
 * The works: the Home's stacked cards, the Lavori grid and its filters, and the case study
 * (design: SiteHome, SiteLavori, SiteProgetto, ProjectCard).
 *
 * A project's own words (its name, its line, its tags, its results) are the project's, in
 * the plugin's post type; these are the words around them.
 */

declare(strict_types=1);

return [
    'works' => [
        // The Home's section heading (the widget's h_* fields start from these).
        'num' => '01',
        'label' => 'Lavori selezionati',
        'title' => 'Ultimi <u>lavori</u>',
        'aside' => 'Siti per attività del territorio e prodotti software: progettati, scritti e messi online da me.',
        'link' => 'Tutti i lavori',
        // The grid has no heading of its own: the page head above it is the page's.
        'list' => 'Elenco dei lavori',
        'filters' => 'Filtra',
        'all' => 'Tutti',
        'read' => 'Guarda il progetto',
        'visit' => 'Visita il sito',
        'coming' => 'Progetto in arrivo',
        // On a card, where the line is shorter.
        'comingShort' => 'In arrivo',
        'status' => [
            'online' => 'Online',
            'wip' => 'In sviluppo',
        ],
        // While a project has no picture: what the frame will hold, by kind of project.
        'shot' => [
            'default' => '[ Screenshot del sito ]',
            'prodotti' => '[ Screenshot del pannello ]',
            'app' => '[ Screenshot dell’app ]',
        ],
        'none' => 'Nessun lavoro da mostrare, per ora.',
    ],

    // The case study (single-progetto.php).
    'project' => [
        'meta' => [
            'client' => 'Cliente',
            'year' => 'Anno',
            'role' => 'Ruolo',
            'stack' => 'Stack',
        ],
        'cover' => '[ Screenshot della home, desktop ]',
        'context' => [
            'num' => '01',
            'label' => 'Contesto',
            'title' => 'Il punto di partenza',
            'callout' => 'In una riga',
        ],
        'done' => [
            'num' => '02',
            'label' => 'Cosa ho fatto',
            'title' => 'Dal progetto alla <u>prima pagina</u>',
        ],
        'results' => [
            'num' => '03',
            'label' => 'Risultati',
            'title' => 'Cosa è cambiato',
            // Beside the title while a value is still a [placeholder].
            'pending' => 'Dati da completare con Search Console',
        ],
        'gallery' => 'Galleria',
        'next' => 'Prossimo lavoro',
    ],
];
