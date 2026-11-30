<?php

/**
 * The work, in English (it/works.php): the Home's stacked cards, the Work grid and its
 * filters, and the case study. A project's own words are the project's English copy.
 */

declare(strict_types=1);

return [
    'works' => [
        'num' => '01',
        'label' => 'Selected work',
        'title' => 'Latest <u>work</u>',
        'aside' => 'Websites for local businesses and products of my own: designed, written and put online by me.',
        'link' => 'All my work',
        'list' => 'List of projects',
        'filters' => 'Filter',
        'all' => 'All',
        'read' => 'See the project',
        'visit' => 'Visit the site',
        'coming' => 'Project coming soon',
        'comingShort' => 'Coming soon',
        'status' => [
            'online' => 'Online',
            'wip' => 'In development',
        ],
        'shot' => [
            'default' => '[ Screenshot of the site ]',
            'prodotti' => '[ Screenshot of the panel ]',
            'app' => '[ Screenshot of the app ]',
            // Keyed by the kind's slug: the English kinds' slugs too (tools/site/70-english.php).
            'products' => '[ Screenshot of the panel ]',
            'apps' => '[ Screenshot of the app ]',
        ],
        'none' => 'No projects to show, for now.',
    ],

    'project' => [
        'meta' => [
            'client' => 'Client',
            'year' => 'Year',
            'role' => 'Role',
            'stack' => 'Stack',
        ],
        'cover' => '[ Screenshot of the home page, desktop ]',
        'context' => [
            'num' => '01',
            'label' => 'Context',
            'title' => 'The starting point',
            'callout' => 'In one line',
        ],
        'done' => [
            'num' => '02',
            'label' => 'What I did',
            'title' => 'From the plan to the <u>first page</u>',
        ],
        'results' => [
            'num' => '03',
            'label' => 'Results',
            'title' => 'What changed',
            'pending' => 'Figures to be completed from Search Console',
        ],
        'gallery' => 'Gallery',
        'next' => 'Next project',
    ],
];
