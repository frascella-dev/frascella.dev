<?php

/**
 * The Home and Chi sono (design: SiteHome, SiteChiSono): the hero with the live clock, the
 * portrait in WebGL and the kinetic name; the statement; the stack playground; the
 * toolset; the bio with its facts.
 *
 * The hero and the stack are behaviour (a clock, a shader, a physics box), so they ask for
 * the `home` bundle; the others are words laid out by the theme and need only `site`.
 * The balls and the toolset read one list from the theme's words (stack.balls): a tool is
 * added there, once, not per widget.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

$groups = [
    'stack.groups.lang' => [__('Kind: languages', 'frascella'), 't'],
    'stack.groups.fw' => [__('Kind: frameworks and CMS', 'frascella'), 't'],
    'stack.groups.data' => [__('Kind: data', 'frascella'), 't'],
    'stack.groups.infra' => [__('Kind: infrastructure', 'frascella'), 't'],
];

return [
    'hero' => [
        'title' => __('Hero: headline, portrait, name', 'frascella'),
        'icon' => 'eicon-call-to-action',
        'part' => 'hero',
        'entry' => 'home',
        'keywords' => ['hero', 'home', 'h1', 'portrait', 'clock', 'name'],
        'texts' => [
            'hero.name' => [__('Top line: name', 'frascella'), 't'],
            'hero.role' => [__('Top line: role and place', 'frascella'), 't'],
            'hero.title' => [__('Title (the page’s one H1): one row per line', 'frascella'), 'a'],
            'hero.lede' => [__('Sentence under it', 'frascella'), 'a'],
            'hero.cta' => [__('Button (to Contatti)', 'frascella'), 't'],
            'hero.works' => [__('Link to the works (#lavori)', 'frascella'), 't'],
            'hero.alt' => [__('Portrait: what the photo shows', 'frascella'), 't'],
            'hero.badge' => [__('Badge: words around the circle', 'frascella'), 't'],
            'hero.hello' => [__('Badge: word in the middle', 'frascella'), 't'],
            'hero.kinetic' => [__('The big name under it', 'frascella'), 't'],
        ],
    ],

    'statement' => [
        'title' => __('Statement: one long sentence', 'frascella'),
        'icon' => 'eicon-blockquote',
        'part' => 'statement',
        'entry' => 'site',
        'keywords' => ['statement', 'intro', 'sentence', 'manifesto'],
        'controls' => [
            'num' => ['label' => __('Number («00»; empty: none)', 'frascella'), 'type' => 'text', 'default' => ''],
            'label' => ['label' => __('Label next to it', 'frascella'), 'type' => 'text', 'default' => ''],
            'text' => [
                'label' => __('Sentence: one phrase per line', 'frascella'),
                'type' => 'textarea',
                'rows' => 8,
                'default' => '',
                'description' => __('Each line lights up on its own as it scrolls in; a line starting with ~ is already lit. <mark>word</mark> circles a word, <u>word</u> underlines it. Empty: the Home’s sentence.', 'frascella'),
            ],
        ],
        'texts' => [
            'statement.aria' => [__('The section’s name for screen readers', 'frascella'), 't'],
        ],
    ],

    'stack' => [
        'title' => __('Stack: the playground', 'frascella'),
        'icon' => 'eicon-gallery-masonry',
        'part' => 'stack',
        'entry' => 'home',
        'keywords' => ['stack', 'tools', 'balls', 'playground', 'physics'],
        'controls' => frascella_heading_controls(),
        'texts' => [
            'stack.shake' => [__('«Rimescola» button', 'frascella'), 't'],
            'stack.maskAlt' => [__('The grin ball: what it shows', 'frascella'), 't'],
        ] + $groups,
        'note' => __('The balls are the theme’s list of tools (inc/content: stack.balls), shared with the toolset. Each field starts from the site’s words; empty, it says them.', 'frascella'),
    ],

    'toolset' => [
        'title' => __('Toolset: tools by kind', 'frascella'),
        'icon' => 'eicon-bullet-list',
        'part' => 'toolset',
        'entry' => 'site',
        'keywords' => ['tools', 'stack', 'toolset', 'technologies'],
        'controls' => frascella_heading_controls(),
        'texts' => $groups,
        'note' => __('The tools are the theme’s list (inc/content: stack.balls), the same as the Home’s playground. The heading’s link leads there when its address is empty.', 'frascella'),
    ],

    'about' => [
        'title' => __('About: portrait, bio, facts', 'frascella'),
        'icon' => 'eicon-person',
        'part' => 'about',
        'entry' => 'site',
        'keywords' => ['about', 'bio', 'portrait', 'facts', 'chi sono'],
        'controls' => [
            'facts' => [
                'label' => __('Facts', 'frascella'),
                'type' => 'repeater',
                'fields' => [
                    ['name' => 'num', 'label' => __('Number', 'frascella'), 'type' => 'text', 'default' => ''],
                    ['name' => 'text', 'label' => __('What it counts', 'frascella'), 'type' => 'textarea', 'rows' => 2, 'default' => ''],
                ],
                // The site's own facts are the first rows; a number the owner has not
                // given stays a visible [00].
                'default' => static fn (): array => function_exists('frascella_t') ? array_values((array) frascella_t('about.facts', [])) : [],
                'title_field' => '{{{ num }}} {{{ text }}}',
            ],
        ],
        'texts' => [
            'about.aria' => [__('The section’s name for screen readers', 'frascella'), 't'],
            'about.alt' => [__('Portrait: what the photo shows', 'frascella'), 't'],
            'about.name' => [__('Caption: name', 'frascella'), 't'],
            'about.place' => [__('Caption: place', 'frascella'), 't'],
            'about.lead' => [__('Opening sentence', 'frascella'), 'a'],
            'about.text' => [__('Paragraphs', 'frascella'), 'p'],
        ],
    ],
];
