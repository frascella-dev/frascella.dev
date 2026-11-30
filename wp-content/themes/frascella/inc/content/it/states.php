<?php

/**
 * The pages that show a state instead of a document (design: States): the 404, WordPress's
 * own stops in the site's shell (403 «Eh, volevi», a link that no longer works, too many
 * tries, any other error), a page with a password, and the two pages shown while
 * WordPress itself is away (maintenance, database), which read this file without it.
 *
 * Each state: `label` (the mono line, after «Errore N ·» when there is a status), `title`
 * (the H1, one doodled word or the square stop), `lede`, `crumb` (the breadcrumb and the
 * browser tab, unless `tab` says otherwise).
 */

declare(strict_types=1);

return [
    'notFound' => [
        'label' => 'Pagina non trovata',
        'title' => 'Questa pagina <u>non c’è</u>',
        'lede' => 'Forse l’indirizzo è cambiato, o non è mai esistito. Capita anche ai siti fatti bene: riparti da una di queste.',
        'crumb' => 'Pagina non trovata',
    ],

    'states' => [
        // «Errore 403 · Non autorizzato»
        'code' => 'Errore %d',

        // The ways out, under every state: no search box, four pages that answer.
        'ways' => [
            'label' => 'Da dove ripartire',
            'home' => ['name' => 'Home', 'text' => 'Chi sono e cosa faccio, in breve'],
            'works' => ['name' => 'Lavori', 'text' => 'I siti e le app che ho costruito'],
            'services' => ['name' => 'Servizi', 'text' => 'Cosa posso fare per te'],
            'contact' => ['name' => 'Contatti', 'text' => 'Scrivimi due righe: ti rispondo io'],
        ],

        // 401, 403: the catchphrase, closed by the square stop instead of its full stop.
        'forbidden' => [
            'label' => 'Non autorizzato',
            'title' => 'Eh, volevi■',
            'tab' => 'Eh, volevi.',
            'lede' => 'Questa porta è chiusa, e non per cattiveria: serve un permesso che da qui non vedo. Se pensi di averne diritto, scrivimi e ne parliamo.',
            'crumb' => 'Accesso negato',
        ],

        // 410, an expired WordPress link, a private link that opens nothing.
        'gone' => [
            'label' => 'Link non valido',
            'title' => 'Questo link <u>non vale più</u>',
            'lede' => 'Forse è scaduto, o è arrivato a metà: i link che aprono qualcosa di privato durano poco, apposta. Se ti serve ancora, scrivimi e lo sistemiamo.',
            'crumb' => 'Link non valido',
        ],

        // A private link tried too many times in an hour (Agenda's limit).
        'limited' => [
            'label' => 'Troppi tentativi',
            'title' => 'Piano, <u>un attimo</u>',
            'lede' => 'Troppi tentativi in poco tempo: per sicurezza mi fermo per un po’. Poi riprova, e se il link è giusto si apre.',
            'crumb' => 'Troppi tentativi',
        ],

        // 500 and every other stop.
        'error' => [
            'label' => 'Qualcosa non va',
            'title' => 'Qualcosa si è <u>inceppato</u>',
            'lede' => 'Qualcosa non ha funzionato come doveva, e mi dispiace. Riprova tra un minuto; se succede ancora, scrivimi due righe e lo sistemo.',
            'detail' => 'Il messaggio tecnico: %s',
            'crumb' => 'Errore',
        ],

        // A page with a password (WordPress's own protection).
        'locked' => [
            'label' => 'Pagina protetta',
            'title' => 'Questa pagina ha una <u>chiave</u>',
            'lede' => 'La vede solo chi ha la password. Se te l’ho data io, scrivila qui sotto.',
            'field' => 'Password',
            'submit' => 'Apri la pagina',
            'crumb' => 'Pagina protetta',
        ],

        // While WordPress updates itself (wp-content/maintenance.php): 503.
        'maintenance' => [
            'label' => 'Manutenzione in corso',
            'title' => 'Torno <u>subito</u>',
            'lede' => 'Sto aggiornando il sito: qualche minuto e riapre, un po’ più in ordine di prima. Il tempo di un caffè.',
            'reload' => 'Ricarica la pagina',
            'tab' => 'Torno subito',
        ],

        // When the database does not answer (wp-content/db-error.php): 503.
        'database' => [
            'label' => 'Database non raggiungibile',
            'title' => 'Ho perso <u>il filo</u>',
            'lede' => 'Il sito c’è, ma non riesce a parlare con il suo database. Di solito si sistema da solo in pochi minuti: riprova tra poco.',
            'reload' => 'Riprova',
            'tab' => 'Ho perso il filo',
        ],
    ],
];
