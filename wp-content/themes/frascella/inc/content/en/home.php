<?php

/**
 * The Home and About, in English (it/home.php): the hero, the statement, the stack
 * playground, the toolset and the bio. The tools' names are the same in every language;
 * what each is for is translated.
 */

declare(strict_types=1);

return [
    'hero' => [
        'name' => fn (array $who): string => $who['name'],
        'role' => fn (array $who): string => "{$who['role']} — {$who['city']}, IT",
        'title' => "Websites and apps\n<mark>tailor-made</mark>■",
        'lede' => 'I’m Emanuele, a software engineer in Taranto. I design and build fast websites and apps that are easy to find on Google and easy to update: from the first commit to going live.',
        'cta' => 'Tell me about your project',
        'works' => 'See my work',
        'alt' => fn (array $who): string => "{$who['name']}, a blurred photo with the graffiti mask on his face",
        'badge' => 'Available · new projects · Taranto · ',
        'hello' => 'hello',
        'kinetic' => function (array $who): string {
            $parts = preg_split('/\s+/u', trim($who['name'])) ?: [];

            return mb_strtoupper((string) end($parts));
        },
    ],

    'statement' => [
        'aria' => 'Introduction',
        'num' => '00',
        'label' => 'Hello, I’m Emanuele',
        'text' => implode("\n", [
            'By day I write backends for online gaming,',
            'where every millisecond counts.',
            'For my clients I design websites and apps',
            'that load <mark>in a flash</mark>,',
            'get found <u>on Google</u>',
            'and stay easy to update.',
        ]),
    ],

    'stack' => [
        'num' => '04',
        'label' => 'Stack',
        'title' => 'My <mark>stack</mark>',
        'aside' => 'The tools I use every day. Grab one and throw it: they bounce, squash and roll.',
        'link' => '',
        'shake' => 'Shuffle',
        'maskAlt' => 'The graffiti mouth',
        'groups' => [
            'lang' => 'Languages',
            'fw' => 'Frameworks and CMS',
            'data' => 'Data',
            'infra' => 'Infrastructure',
        ],
        'balls' => [
            ['t' => 'Node.js', 's' => 8.2, 'c' => 'lang', 'd' => 'Languages · APIs, services and tooling'],
            ['t' => 'TypeScript', 's' => 9, 'c' => 'lang', 'd' => 'Languages · safe types, front and back'],
            ['t' => 'Go', 's' => 6.6, 'c' => 'lang', 'd' => 'Languages · fast, concurrent services'],
            ['t' => 'PHP', 's' => 7, 'c' => 'lang', 'd' => 'Languages · WordPress and Laravel'],
            ['t' => 'WordPress', 's' => 9.2, 'c' => 'fw', 'd' => 'Frameworks and CMS · custom themes'],
            ['t' => 'Astro', 's' => 7.2, 'c' => 'fw', 'd' => 'Frameworks and CMS · very fast static sites'],
            ['t' => 'GSAP', 's' => 7, 'c' => 'fw', 'd' => 'Frameworks and CMS · animation and interaction'],
            ['t' => 'Flutter', 's' => 8, 'c' => 'fw', 'd' => 'Frameworks and CMS · apps for iOS and Android'],
            ['t' => 'MySQL', 's' => 7.6, 'c' => 'data', 'd' => 'Data · relational databases'],
            ['t' => 'PostgreSQL', 's' => 9.6, 'c' => 'data', 'd' => 'Data · geographic too, with PostGIS', 'tool' => 'PostgreSQL + PostGIS'],
            ['t' => 'Redis', 's' => 7, 'c' => 'data', 'd' => 'Data · caches and queues'],
            ['t' => 'Docker', 's' => 8.2, 'c' => 'infra', 'd' => 'Infrastructure · the same environment everywhere'],
            ['t' => 'AWS', 's' => 7, 'c' => 'infra', 'd' => 'Infrastructure · cloud and deployment'],
            ['t' => 'Linux', 'c' => 'infra', 'ball' => false],
            ['t' => 'The grin', 's' => 9, 'c' => 'mask', 'd' => 'I don’t use this one, but it’s always around', 'mask' => true],
        ],
    ],

    'toolset' => [
        'num' => '02',
        'label' => 'Tools',
        'title' => 'What I work with',
        'aside' => '',
        'link' => 'Play with the stack',
    ],

    'about' => [
        'aria' => 'Bio',
        'alt' => fn (array $who): string => "Black and white portrait of {$who['name']}",
        'name' => fn (array $who): string => $who['name'],
        'place' => fn (array $who): string => "{$who['city']}, IT",
        'lead' => 'I like work done well, even where nobody sees it: in the code, in the speed, in how a website gets found.',
        'text' => [
            'By day I work as a software engineer, mostly on the backend: APIs, databases, services that have to carry a lot of traffic without stopping. That’s where I learnt to care about the things you usually notice only when they break.',
            'As a freelancer I bring the same method to websites for businesses and professionals: custom design, lean WordPress that’s easy to update, technical SEO done with care. In my spare time I build software products, like Cloudground, a panel for managing servers, and Skeda, a platform for personal trainers.',
            'I’m finishing my degree in Computer Engineering. Everything else I learn the way I always have: by building.',
        ],
        'facts' => [
            ['num' => '1', 'text' => 'person for design, code and going live'],
            ['num' => '13', 'text' => 'technologies in my stack, from the database to the browser'],
            ['num' => '100%', 'text' => 'of the code, domain and logins in your name'],
            ['num' => (string) ((int) wp_date('Y') - 2018), 'text' => 'years spent writing code'],
        ],
    ],
];
