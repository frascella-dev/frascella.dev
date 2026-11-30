<?php

/**
 * The shell every page shares, in English (it/shell.php): the head's defaults, the header,
 * its menu sheet and the language selector, the breadcrumb, the closing band, the footer.
 */

declare(strict_types=1);

return [
    'meta' => [
        // The front page's title: the main phrase first, within 60 characters.
        'title' => 'Web developer in Taranto, Puglia | frascella.dev',
        'description' => fn (array $who): string => "{$who['name']}, software engineer in Taranto. Fast, custom websites and apps, easy to find on Google and easy to update, in Puglia and remotely.",
        'brand' => 'frascella.dev',
        'categoryTitle' => 'blog articles',
        'categoryDescription' => 'Articles on %s from the frascella.dev blog: practical guides written for the people who have to decide, not only for those who code.',
        'page' => 'page %d',
        'country' => 'Italy',
    ],

    'nav' => [
        'skip' => 'Skip to content',
        'label' => 'Main',
        'home' => 'frascella.dev, home',
        'status' => 'Available',
        'cta' => 'Let’s talk',
        'open' => 'Menu',
        'close' => 'Close',
        'sheet' => 'Menu',
        'contact' => 'Contact',
        'sheetCta' => 'Tell me about your project',
    ],

    // The IT · EN selector in the header and in the menu sheet.
    'lang' => [
        'label' => 'Language',
    ],

    'crumbs' => [
        'label' => 'Breadcrumb',
        'home' => 'Home',
    ],

    'cta' => [
        'label' => 'Got a project in mind?',
        'title' => 'Let’s talk',
        'text' => 'Tell me about it in a couple of lines: I’ll come back with a few precise questions and, if we’re a good fit, a clear quote.',
        'button' => 'Write to me',
    ],

    'footer' => [
        'claim' => 'A well-made website shows. <u>And gets found.</u>',
        'top' => 'Back to top',
        'pages' => 'Pages',
        'services' => 'Services',
        'follow' => 'Follow me',
        'legal' => fn (array $who): string => '© ' . gmdate('Y') . " {$who['name']}" . ($who['vat'] !== '' ? " · VAT no.\u{00A0}{$who['vat']}" : ''), // kept on one line on a phone
        'privacy' => 'Privacy',
        'cookie' => 'Cookies',
    ],

    // The 404's words are with the other states: states.php.
];
