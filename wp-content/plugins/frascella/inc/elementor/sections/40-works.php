<?php

/**
 * The works: the projects (inc/progetti.php) as the Home's stacked cards or as the Lavori
 * page's grid with its filters (design: ProjectCard).
 *
 * A query, so a widget of the plugin. The projects' own words are the projects'; what the
 * editor chooses here is which layout, how many, and the heading's words.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

return [
    'works' => [
        'title' => __('Works: projects', 'frascella'),
        'icon' => 'eicon-gallery-grid',
        'part' => 'works',
        // The filters' script is in the shared bundle.
        'entry' => 'site',
        'keywords' => ['works', 'projects', 'portfolio', 'lavori', 'progetti', 'cards', 'filters'],
        'controls' => [
            'layout' => [
                'label' => __('Layout', 'frascella'),
                'type' => 'select',
                'default' => 'stack',
                'options' => [
                    'stack' => __('Stacked cards (Home)', 'frascella'),
                    'grid' => __('Grid with filters (Lavori)', 'frascella'),
                ],
                'description' => __('The projects are under Projects, in their order (Page Attributes → Order). In the grid an empty heading title means no heading: the page head above it is the page’s.', 'frascella'),
            ],
            'count' => [
                'label' => __('How many (empty: 3 cards, or every project in the grid)', 'frascella'),
                'type' => 'number',
                'min' => 1,
                'max' => 24,
                'default' => '',
            ],
            ...frascella_heading_controls(),
        ],
        'texts' => [
            'works.all' => [__('Filter: every project', 'frascella'), 't'],
            'works.read' => [__('Link to a case study', 'frascella'), 't'],
            'works.visit' => [__('Link to a live site (grid)', 'frascella'), 't'],
            'works.coming' => [__('No case study yet (grid)', 'frascella'), 't'],
            'works.comingShort' => [__('No case study yet (cards)', 'frascella'), 't'],
        ],
    ],
];
