<?php

/**
 * The pieces every inner page starts with: the page head, and a section's heading for a
 * section built from Elementor's own widgets.
 *
 * Their words are typed per page (no tree default can know which page it is on), so they
 * are plain controls; the part falls back to the page's own title.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

$marks = __('<mark>word</mark> circles a word, <u>word</u> underlines it — one per title. ■ closes a headline with the square stop.', 'frascella');

return [
    'page-head' => [
        'title' => __('Page head: breadcrumb, title, lede', 'frascella'),
        'icon' => 'eicon-header',
        'part' => 'page-head',
        'entry' => 'site',
        'keywords' => ['title', 'head', 'h1', 'breadcrumb', 'intro'],
        'controls' => [
            'title' => ['label' => __('Title (the page’s one H1: its main search phrase)', 'frascella'), 'type' => 'textarea', 'rows' => 2, 'default' => '', 'description' => $marks . ' ' . __('Empty: the page’s title.', 'frascella')],
            'lede' => ['label' => __('Sentence beside it', 'frascella'), 'type' => 'textarea', 'rows' => 3, 'default' => ''],
            'stack' => ['label' => __('Long title: put the sentence under it', 'frascella'), 'type' => 'switcher', 'default' => ''],
            'primary' => ['label' => __('Button (empty: none)', 'frascella'), 'type' => 'text', 'default' => ''],
            'primary_url' => ['label' => __('Button’s address (empty: Contatti)', 'frascella'), 'type' => 'url', 'default' => ['url' => '']],
            'secondary' => ['label' => __('Link next to it (empty: none)', 'frascella'), 'type' => 'text', 'default' => ''],
            'secondary_url' => ['label' => __('Link’s address', 'frascella'), 'type' => 'url', 'default' => ['url' => '']],
        ],
    ],

    'heading' => [
        'title' => __('Section heading', 'frascella'),
        'icon' => 'eicon-t-letter',
        'part' => 'heading',
        'entry' => 'site',
        'keywords' => ['title', 'heading', 'h2', 'section'],
        'controls' => [
            'num' => ['label' => __('Number («01»)', 'frascella'), 'type' => 'text', 'default' => ''],
            'label' => ['label' => __('Label («Metodo»)', 'frascella'), 'type' => 'text', 'default' => ''],
            'title' => ['label' => __('Title', 'frascella'), 'type' => 'textarea', 'rows' => 2, 'default' => '', 'description' => $marks],
            'aside' => ['label' => __('Sentence on the right (empty: the title spans the row)', 'frascella'), 'type' => 'textarea', 'rows' => 3, 'default' => ''],
            'mono' => ['label' => __('Or a small mono note on the right', 'frascella'), 'type' => 'text', 'default' => ''],
            'link' => ['label' => __('Link under it', 'frascella'), 'type' => 'text', 'default' => ''],
            'url' => ['label' => __('Link’s address', 'frascella'), 'type' => 'url', 'default' => ['url' => '']],
        ],
    ],
];
