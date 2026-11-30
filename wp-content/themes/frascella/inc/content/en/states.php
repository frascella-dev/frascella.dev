<?php

/**
 * The pages that show a state, in English (see it/states.php): the same keys, the same
 * register — first person, warm, a touch of self-irony, no exclamation marks.
 */

declare(strict_types=1);

return [
    'notFound' => [
        'label' => 'Page not found',
        'title' => 'This page <u>isn’t here</u>',
        'lede' => 'Maybe the address has changed, or it never existed. It happens to well-made sites too: start again from one of these.',
        'crumb' => 'Page not found',
    ],

    'states' => [
        'code' => 'Error %d',

        'ways' => [
            'label' => 'Where to start again',
            'home' => ['name' => 'Home', 'text' => 'Who I am and what I do, in short'],
            'works' => ['name' => 'Work', 'text' => 'The websites and apps I’ve built'],
            'services' => ['name' => 'Services', 'text' => 'What I can do for you'],
            'contact' => ['name' => 'Contact', 'text' => 'Drop me a line: I’ll reply myself'],
        ],

        'forbidden' => [
            'label' => 'Not authorised',
            'title' => 'Nice try■',
            'tab' => 'Nice try.',
            'lede' => 'This door stays shut, and not out of spite: it needs a permission I can’t see from here. If you think you should have it, write to me and we’ll talk.',
            'crumb' => 'Access denied',
        ],

        'gone' => [
            'label' => 'Link not valid',
            'title' => 'This link <u>no longer works</u>',
            'lede' => 'Maybe it has expired, or it arrived cut in half: links that open something private don’t last long, on purpose. If you still need it, write to me and we’ll sort it out.',
            'crumb' => 'Link not valid',
        ],

        'limited' => [
            'label' => 'Too many tries',
            'title' => 'Easy, <u>hold on</u>',
            'lede' => 'Too many tries in a short time: to be safe, I’m pausing for a while. Then try again, and if the link is right it will open.',
            'crumb' => 'Too many tries',
        ],

        'error' => [
            'label' => 'Something’s wrong',
            'title' => 'Something <u>jammed</u>',
            'lede' => 'Something didn’t work as it should, and I’m sorry. Try again in a minute; if it happens again, drop me a line and I’ll fix it.',
            'detail' => 'The technical message: %s',
            'crumb' => 'Error',
        ],

        'locked' => [
            'label' => 'Protected page',
            'title' => 'This page has a <u>key</u>',
            'lede' => 'Only people with the password can see it. If I gave it to you, type it below.',
            'field' => 'Password',
            'submit' => 'Open the page',
            'crumb' => 'Protected page',
        ],

        'maintenance' => [
            'label' => 'Maintenance under way',
            'title' => 'Back in a <u>minute</u>',
            'lede' => 'I’m updating the site: a few minutes and it reopens, a little tidier than before. Just long enough for a coffee.',
            'reload' => 'Reload the page',
            'tab' => 'Back in a minute',
        ],

        'database' => [
            'label' => 'Database unreachable',
            'title' => 'I’ve lost <u>the thread</u>',
            'lede' => 'The site is here, but it can’t reach its database. It usually sorts itself out within a few minutes: try again shortly.',
            'reload' => 'Try again',
            'tab' => 'Lost the thread',
        ],
    ],
];
