<?php

/**
 * The Home and Chi sono, laid out (design: SiteHome, SiteChiSono).
 *
 * Each widget says the theme's words when its fields are empty, so only what a page says
 * differently is set here: the statement's kicker (the widget is used without one on
 * Lavori), Chi sono's title and lede, and its three principles.
 */

defined('ABSPATH') || exit;

$pages = $GLOBALS['frascella_seed_pages'] ?? [];

frascella_seed_layout((int) ($pages['home'] ?? 0), [
    ['hero', []],
    ['statement', ['num' => frascella_s('statement.num'), 'label' => frascella_s('statement.label')]],
    ['works', ['layout' => 'stack', 'count' => 3]],
    ['services', ['layout' => 'rows']],
    ['posts', ['count' => 3]],
    ['stack', []],
], $rebuild);

frascella_seed_layout((int) ($pages['chi'] ?? 0), [
    ['page-head', [
        'title' => 'Ciao, sono <mark>Emanuele</mark>',
        'lede' => 'Software engineer a Taranto. Scrivo codice ogni giorno, e il pomeriggio lo uso per costruire siti e prodotti che funzionano davvero.',
    ]],
    ['about', []],
    ['cards', [
        'h_num' => '01',
        'h_label' => 'Principi',
        'h_title' => 'Tre cose in cui <mark>credo</mark>',
        'min' => '280',
        'items' => [
            ['title' => 'Veloce, poi bello', 'text' => 'Un sito che si carica in un attimo vende più di uno che stupisce dopo cinque secondi. Le animazioni arrivano dopo, e solo se aiutano.'],
            ['title' => 'Niente scatole nere', 'text' => 'Dominio, hosting, codice e accessi sono tuoi. Ti spiego cosa ho fatto e perché, anche se poi decidi di lavorare con altri.'],
            ['title' => 'Parlo chiaro', 'text' => 'Preventivi a voci, tempi realistici, nessun gergo quando non serve. Se una cosa non ti conviene, te lo dico.'],
        ],
    ]],
    ['toolset', []],
], $rebuild);
