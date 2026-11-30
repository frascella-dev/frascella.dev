<?php

/**
 * The Home and Chi sono (design: SiteHome, SiteChiSono): the hero, the statement, the stack
 * playground, the toolset and the bio.
 *
 * The balls of the playground and the toolset are one list (`stack.balls`), so a tool added
 * here appears in both. A tool that is not a ball (`'ball' => false`) is only in the toolset;
 * `tool` is its name there when it differs from the ball's.
 */

declare(strict_types=1);

return [
    'hero' => [
        'name' => fn (array $who): string => $who['name'],
        'role' => fn (array $who): string => "{$who['role']} — {$who['city']}, IT",
        // One row per line, each in its own mask; the row holding the circled words is
        // left unmasked so the circle can spill out of it.
        'title' => "Siti web e app\n<mark>su misura</mark>■",
        'lede' => 'Sono Emanuele, software engineer a Taranto. Progetto e sviluppo siti e applicazioni veloci, facili da trovare su Google e da aggiornare: dal primo commit alla messa online.',
        'cta' => 'Parliamo del tuo progetto',
        'works' => 'Guarda i lavori',
        'alt' => fn (array $who): string => "{$who['name']}, foto mossa con la maschera graffiti sul viso",
        'badge' => 'Disponibile · nuovi progetti · Taranto · ',
        'hello' => 'ciao',
        // The word set huge under the hero: the surname, in capitals.
        'kinetic' => function (array $who): string {
            $parts = preg_split('/\s+/u', trim($who['name'])) ?: [];

            return mb_strtoupper((string) end($parts));
        },
    ],

    'statement' => [
        'aria' => 'Introduzione',
        'num' => '00',
        'label' => 'Ciao, sono Emanuele',
        // One phrase per line: each lights up on its own as the sentence scrolls in.
        'text' => implode("\n", [
            'Di giorno scrivo backend per il gaming online,',
            'dove ogni millisecondo conta.',
            'Per i miei clienti progetto siti e app',
            'che si caricano <mark>in un attimo</mark>,',
            'si trovano <u>su Google</u>',
            'e restano facili da aggiornare.',
        ]),
    ],

    'stack' => [
        'num' => '04',
        'label' => 'Stack',
        'title' => 'Il mio <mark>stack</mark>',
        'aside' => 'Gli strumenti che uso ogni giorno. Prendine uno e lancialo: rimbalzano, si schiacciano e rotolano.',
        'link' => '',
        'shake' => 'Rimescola',
        'maskAlt' => 'La bocca graffiti',
        // The four kinds, in the legend and as the toolset's columns.
        'groups' => [
            'lang' => 'Linguaggi',
            'fw' => 'Framework e CMS',
            'data' => 'Dati',
            'infra' => 'Infrastruttura',
        ],
        // t: the name · s: the ball's size in em · c: its kind · d: what it is for (kept with
        // the tool, not printed) · mask: the graffiti grin instead of a name.
        'balls' => [
            ['t' => 'Node.js', 's' => 8.2, 'c' => 'lang', 'd' => 'Linguaggi · API, servizi e tooling'],
            ['t' => 'TypeScript', 's' => 9, 'c' => 'lang', 'd' => 'Linguaggi · tipi sicuri, front e back'],
            ['t' => 'Go', 's' => 6.6, 'c' => 'lang', 'd' => 'Linguaggi · servizi veloci e concorrenti'],
            ['t' => 'PHP', 's' => 7, 'c' => 'lang', 'd' => 'Linguaggi · WordPress e Laravel'],
            ['t' => 'WordPress', 's' => 9.2, 'c' => 'fw', 'd' => 'Framework e CMS · temi su misura'],
            ['t' => 'Astro', 's' => 7.2, 'c' => 'fw', 'd' => 'Framework e CMS · siti statici velocissimi'],
            ['t' => 'GSAP', 's' => 7, 'c' => 'fw', 'd' => 'Framework e CMS · animazioni e interazioni'],
            ['t' => 'Flutter', 's' => 8, 'c' => 'fw', 'd' => 'Framework e CMS · app per iOS e Android'],
            ['t' => 'MySQL', 's' => 7.6, 'c' => 'data', 'd' => 'Dati · database relazionali'],
            ['t' => 'PostgreSQL', 's' => 9.6, 'c' => 'data', 'd' => 'Dati · anche geografici, con PostGIS', 'tool' => 'PostgreSQL + PostGIS'],
            ['t' => 'Redis', 's' => 7, 'c' => 'data', 'd' => 'Dati · cache e code'],
            ['t' => 'Docker', 's' => 8.2, 'c' => 'infra', 'd' => 'Infrastruttura · ambienti uguali ovunque'],
            ['t' => 'AWS', 's' => 7, 'c' => 'infra', 'd' => 'Infrastruttura · cloud e deploy'],
            ['t' => 'Linux', 'c' => 'infra', 'ball' => false],
            ['t' => 'Il ghigno', 's' => 9, 'c' => 'mask', 'd' => 'Lui non lo uso, ma c’è sempre', 'mask' => true],
        ],
    ],

    'toolset' => [
        'num' => '02',
        'label' => 'Strumenti',
        'title' => 'Con cosa lavoro',
        'aside' => '',
        'link' => 'Gioca con lo stack',
    ],

    'about' => [
        'aria' => 'Bio',
        'alt' => fn (array $who): string => "Ritratto in bianco e nero di {$who['name']}",
        'name' => fn (array $who): string => $who['name'],
        'place' => fn (array $who): string => "{$who['city']}, IT",
        'lead' => 'Mi piace il lavoro fatto bene, anche dove non si vede: nel codice, nella velocità, in come un sito si fa trovare.',
        'text' => [
            'Di giorno lavoro come software engineer, soprattutto sul backend: API, database, servizi che devono reggere tanto traffico senza fermarsi. È lì che ho imparato a dare peso a ciò che di solito si nota solo quando si rompe.',
            'Come freelance porto lo stesso metodo nei siti per attività e professionisti: design su misura, WordPress leggero e facile da aggiornare, SEO tecnico fatto con cura. Nel tempo libero costruisco prodotti software, come Cloudground, un pannello per gestire server, e Skeda, una piattaforma per personal trainer.',
            'Sto finendo la laurea in Ingegneria informatica. Tutto il resto lo imparo come sempre: costruendo.',
        ],
        // The widget's first rows. The years are counted from 2018, when the owner started
        // writing code: the number grows by itself every January.
        'facts' => [
            ['num' => '1', 'text' => 'interlocutore per design, codice e messa online'],
            ['num' => '13', 'text' => 'tecnologie nel mio stack, dal database al browser'],
            ['num' => '100%', 'text' => 'di codice, dominio e accessi intestati a te'],
            ['num' => (string) ((int) wp_date('Y') - 2018), 'text' => 'anni passati a scrivere codice'],
        ],
    ],
];
