<?php

/**
 * The shell every page shares: the head's defaults, the header and its menu sheet, the
 * breadcrumb, the closing band and the footer (design: SiteHeader, SiteFooter, CTA).
 */

declare(strict_types=1);

return [
    'meta' => [
        // The front page's title: the main phrase first, within 60 characters. Other pages
        // are «Phrase | frascella.dev» (inc/head.php).
        'title' => 'Siti web e app su misura a Taranto | frascella.dev',
        'description' => fn (array $who): string => "{$who['name']}, software engineer a Taranto. Siti web e app su misura, veloci, facili da trovare su Google e da aggiornare, in Puglia e da remoto.",
        // What every inner page's title ends with.
        'brand' => 'frascella.dev',
        'categoryTitle' => 'articoli sul blog',
        // A category with no description of its own (Articoli → Categorie): %s is its name.
        'categoryDescription' => 'Gli articoli su %s del blog di frascella.dev: guide pratiche scritte per chi deve decidere, non solo per chi programma.',
        'page' => 'pagina %d',
        // The country the business serves, in the structured data (inc/schema.php).
        'country' => 'Italia',
    ],

    'nav' => [
        'skip' => 'Vai al contenuto',
        'label' => 'Principale',
        'home' => 'frascella.dev, home',
        'status' => 'Disponibile',
        'cta' => 'Parliamo',
        'open' => 'Menu',
        'close' => 'Chiudi',
        'sheet' => 'Menu',
        // The last page of the sheet and of the footer's Pagine: not in the menu, because
        // the header's button already leads there.
        'contact' => 'Contatti',
        // The sheet's one button, under the services: it leads to Contatti, which is
        // therefore not repeated among the sheet's big links.
        'sheetCta' => 'Parliamo del tuo progetto',
    ],

    // The IT · EN selector in the header and in the menu sheet (template-parts/nav.php).
    'lang' => [
        'label' => 'Lingua',
    ],

    'crumbs' => [
        'label' => 'Percorso',
        'home' => 'Home',
    ],

    // The Ultramarine band that closes every page but Contatti (design: CTA).
    'cta' => [
        'label' => 'Hai un progetto in mente?',
        'title' => 'Parliamone',
        'text' => 'Raccontamelo in due righe: ti rispondo con qualche domanda precisa e, se ci siamo, con un preventivo chiaro.',
        'button' => 'Scrivimi',
    ],

    'footer' => [
        'claim' => 'Un sito fatto bene si vede. <u>E si trova.</u>',
        'top' => 'Torna su',
        'pages' => 'Pagine',
        'services' => 'Servizi',
        'follow' => 'Seguimi',
        'legal' => fn (array $who): string => '© ' . gmdate('Y') . " {$who['name']}" . ($who['vat'] !== '' ? " · P.IVA\u{00A0}{$who['vat']}" : ''), // no break inside «P.IVA 0346…» on a phone
        'privacy' => 'Privacy',
        'cookie' => 'Cookie',
    ],

    // The 404's words are with the other states: states.php.
];
