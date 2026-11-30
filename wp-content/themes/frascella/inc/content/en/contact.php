<?php

/**
 * The contact page, in English (it/contact.php): what the theme says around the form. The
 * form's own words are Agenda's, by language, in tools/agenda/contatti.json.
 */

declare(strict_types=1);

return [
    'contact' => [
        'label' => 'Contact form',

        'next' => 'What happens next',
        'steps' => [
            ['title' => 'I read it and reply', 'text' => 'Within one working day, with a few questions to understand better.'],
            ['title' => 'We talk', 'text' => 'Half an hour on a video call or a coffee in Taranto, with no obligation.'],
            ['title' => 'A clear proposal', 'text' => 'An itemised quote, timings and what I need from you to get started.'],
        ],

        'social' => 'You’ll also find me here',
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',

        // The sent card's way back.
        'again' => 'Write another message',
    ],
];
