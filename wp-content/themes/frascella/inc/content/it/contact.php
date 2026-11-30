<?php

/**
 * The contact page (design: SiteContatti, component Field): what the theme says around the
 * form. The form's own words — labels, placeholders, refusals, the confirmation — are
 * Agenda's, in its schema (tools/agenda/contatti.json): the consent sentence is recorded
 * word for word, and the owner changes the rest in Agenda's builder, in one place.
 */

declare(strict_types=1);

return [
    'contact' => [
        // The section has no heading of its own: its name for screen readers.
        'label' => 'Modulo contatti',

        'next' => 'Cosa succede dopo',
        'steps' => [
            ['title' => 'Leggo e ti rispondo', 'text' => 'Entro un giorno lavorativo, con qualche domanda per capire meglio.'],
            ['title' => 'Ci sentiamo', 'text' => 'Mezz’ora in videochiamata o un caffè a Taranto, senza impegno.'],
            ['title' => 'Proposta chiara', 'text' => 'Preventivo a voci, tempi e cosa serve da te per partire.'],
        ],

        'social' => 'Mi trovi anche qui',
        'linkedin' => 'LinkedIn',
        'github' => 'GitHub',

        // The sent card's way back.
        'again' => 'Scrivi un altro messaggio',
    ],
];
