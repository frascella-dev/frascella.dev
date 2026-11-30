<?php

/**
 * The services area: the services (Home's rows, Servizi's cards), the process, the cards
 * that are not links, what is included, the price and a page's questions (Chiaro).
 *
 * A list is a repeater whose first rows are the theme's words in the page's language; an
 * empty repeater says them too. Every widget takes the section heading's fields
 * (frascella_heading_controls()), each empty one saying the tree's.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** A list's first rows: the theme's, cleaned by its own reader; none with the theme off. */
$rows = static fn (string $tree, array $keys): Closure => static fn (): array => function_exists('frascella_rows') ? frascella_rows([], 'items', $tree, $keys) : [];

$marks = __('<mark>word</mark> circles a word, <u>word</u> underlines it.', 'frascella');
$heading = frascella_heading_controls();

return [
    'services' => [
        'title' => __('Services', 'frascella'),
        'icon' => 'eicon-bullet-list',
        'part' => 'services',
        'entry' => 'site',
        'keywords' => ['services', 'servizi', 'rows', 'cards'],
        'controls' => [
            'layout' => ['label' => __('Shape', 'frascella'), 'type' => 'select', 'default' => 'rows', 'options' => [
                'rows' => __('Rows, with the heading (Home)', 'frascella'),
                'cards' => __('Cards with tags (Servizi)', 'frascella'),
            ]],
            'items' => [
                'label' => __('Services (empty: the site’s four)', 'frascella'),
                'type' => 'repeater',
                'title_field' => '{{{ title }}}',
                'fields' => [
                    ['name' => 'title', 'label' => __('Name', 'frascella'), 'type' => 'text', 'label_block' => true, 'default' => ''],
                    ['name' => 'text', 'label' => __('Line on its row (Home)', 'frascella'), 'type' => 'textarea', 'rows' => 2, 'default' => ''],
                    ['name' => 'card_text', 'label' => __('Line on its card (Servizi; empty: the row’s)', 'frascella'), 'type' => 'textarea', 'rows' => 3, 'default' => ''],
                    ['name' => 'tags', 'label' => __('Tags on its card, separated by commas', 'frascella'), 'type' => 'text', 'label_block' => true, 'default' => ''],
                    ['name' => 'url', 'label' => __('Its page (empty: none yet — the card says «Pagina dedicata in arrivo», the row leads to Servizi)', 'frascella'), 'type' => 'url', 'default' => ['url' => '']],
                    ['name' => 'link', 'label' => __('Link words on its card (empty: «Scopri il servizio»)', 'frascella'), 'type' => 'text', 'default' => ''],
                ],
                // The tree's rows, with each page's path turned into its address.
                'default' => static fn (): array => function_exists('frascella_services_items')
                    ? array_map(static fn (array $row): array => ['url' => ['url' => $row['url']]] + $row, frascella_services_items())
                    : [],
            ],
        ] + $heading,
        'texts' => [
            'services.soon' => [__('A card without its page yet', 'frascella'), 't'],
        ],
    ],

    'steps' => [
        'title' => __('Process (steps)', 'frascella'),
        'icon' => 'eicon-number-field',
        'part' => 'steps',
        'entry' => 'site',
        'keywords' => ['process', 'steps', 'metodo', 'how'],
        'controls' => [
            'items' => [
                'label' => __('Steps (empty: the site’s four)', 'frascella'),
                'type' => 'repeater',
                'title_field' => '{{{ title }}}',
                'fields' => [
                    ['name' => 'title', 'label' => __('Title', 'frascella'), 'type' => 'text', 'label_block' => true, 'default' => ''],
                    ['name' => 'text', 'label' => __('Text', 'frascella'), 'type' => 'textarea', 'rows' => 3, 'default' => ''],
                ],
                'default' => $rows('steps.items', ['title', 'text']),
            ],
        ] + $heading,
    ],

    'cards' => [
        'title' => __('Cards (not links)', 'frascella'),
        'icon' => 'eicon-gallery-grid',
        'part' => 'cards',
        'entry' => 'site',
        'keywords' => ['cards', 'audience', 'principles', 'per chi'],
        'controls' => [
            'items' => [
                'label' => __('Cards', 'frascella'),
                'type' => 'repeater',
                'title_field' => '{{{ title }}}',
                'fields' => [
                    ['name' => 'title', 'label' => __('Title', 'frascella'), 'type' => 'text', 'label_block' => true, 'default' => ''],
                    ['name' => 'text', 'label' => __('Text', 'frascella'), 'type' => 'textarea', 'rows' => 3, 'default' => '', 'description' => $marks],
                ],
                'default' => $rows('cards.items', ['title', 'text']),
            ],
            'min' => ['label' => __('Cards’ least height (px; 0: their content’s)', 'frascella'), 'type' => 'number', 'min' => 0, 'max' => 600, 'step' => 10, 'default' => 260],
        ] + $heading,
    ],

    'checks' => [
        'title' => __('Checklist (what is included)', 'frascella'),
        'icon' => 'eicon-check-circle',
        'part' => 'checks',
        'entry' => 'site',
        'keywords' => ['checks', 'included', 'list', 'include'],
        'controls' => [
            'items' => [
                'label' => __('Lines', 'frascella'),
                'type' => 'repeater',
                'title_field' => '{{{ text }}}',
                'fields' => [
                    ['name' => 'text', 'label' => __('Line', 'frascella'), 'type' => 'text', 'label_block' => true, 'default' => ''],
                ],
                'default' => $rows('checks.items', ['text']),
            ],
        ] + $heading,
    ],

    'price' => [
        'title' => __('Price', 'frascella'),
        'icon' => 'eicon-price-table',
        'part' => 'price',
        'entry' => 'site',
        'keywords' => ['price', 'prezzo', 'cost', 'quote'],
        'controls' => $heading,
        'texts' => [
            'price.text' => [__('How the price is made (left)', 'frascella'), 'p'],
            'price.name' => [__('Card: the offer', 'frascella'), 't'],
            'price.amount' => [__('Card: the price («Da [prezzo] €» until there is one)', 'frascella'), 't'],
            'price.note' => [__('Card: payment', 'frascella'), 'a'],
            'price.button' => [__('Card: button to Contatti', 'frascella'), 't'],
        ],
    ],

    'faq' => [
        'title' => __('Questions (Chiaro)', 'frascella'),
        'icon' => 'eicon-accordion',
        'part' => 'faq',
        'entry' => 'site',
        'keywords' => ['faq', 'questions', 'domande', 'chiaro'],
        'controls' => [
            'group' => [
                'label' => __('Chiaro group', 'frascella'),
                'type' => 'select',
                'default' => '',
                'options' => static fn (): array => ['' => __('— choose —', 'frascella')] + (function_exists('frascella_chiaro_group_options') ? frascella_chiaro_group_options() : []),
                'description' => __('Its published questions in the page’s language, in Chiaro’s order (Chiaro → Questions). Chiaro adds their FAQPage structured data.', 'frascella'),
            ],
            'layout' => ['label' => __('Shape', 'frascella'), 'type' => 'select', 'default' => 'full', 'options' => [
                'full' => __('Heading above (service pages)', 'frascella'),
                'split' => __('Title on the left (articles)', 'frascella'),
            ]],
        ] + $heading,
    ],
];
