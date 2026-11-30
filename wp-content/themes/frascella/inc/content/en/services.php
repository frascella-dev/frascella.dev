<?php

/**
 * The services area, in English (it/services.php): the four services, the process, what a
 * website includes, who it is for, the price, the heading of the questions (the questions
 * are Chiaro's, translated in tools/site/70-english.php).
 *
 * `url` is the Italian page's path: frascella_page_url() finds the page by it and follows
 * it into the reader's language, so the English row leads to the English page.
 */

declare(strict_types=1);

return [
    'services' => [
        'num' => '02',
        'label' => 'Services',
        'title' => 'What I <mark>do</mark>',
        'aside' => 'From a showcase website to a custom platform. One person for design, code and going live.',
        'link' => 'All services',
        'more' => 'Explore the service',
        'soon' => 'Dedicated page coming soon',
        'items' => [
            [
                'title' => 'Custom websites',
                'text' => 'Showcase sites, landing pages and portfolios designed from scratch: fast, accessible, easy to find.',
                'card_text' => 'Showcase sites, landing pages and portfolios designed from scratch: fast, accessible, built to be found on Google.<br><strong>Landing pages from €500, websites from €1,200</strong>',
                'tags' => 'Design, Technical SEO, Core Web Vitals',
                'url' => 'servizi/siti-web-taranto',
            ],
            [
                'title' => 'WordPress, done well',
                'text' => 'Custom themes and a few well-chosen plugins: you edit the content, the site stays light.',
                'card_text' => 'Custom themes and a few well-chosen plugins: you update the text and images, the site stays light and secure.<br><strong>Websites from €1,500, online shops from €2,500</strong>',
                'tags' => 'Custom theme, Elementor, WooCommerce',
                'url' => 'servizi/wordpress-taranto',
            ],
            [
                'title' => 'Web apps and platforms',
                'text' => 'Management tools, members’ areas, bookings and SaaS, all the way to mobile apps in Flutter.',
                'card_text' => 'Management tools, members’ areas, bookings and SaaS. If you need it, the iOS and Android app too, in Flutter.<br><strong>Priced per project, usually €4,000–15,000</strong>',
                'tags' => 'Node.js, PostgreSQL, Flutter',
                'url' => 'servizi/web-app-puglia',
            ],
            [
                'title' => 'Backend and cloud',
                'text' => 'APIs in Node.js and Go, databases, Docker and AWS, with backups and monitoring.',
                'card_text' => 'APIs in Node.js and Go, databases, Docker and AWS. With backups, monitoring and a plan for when something goes wrong.<br><strong>By the day, €300–350</strong>',
                'tags' => 'APIs, Docker, AWS',
                'url' => 'servizi/backend-cloud-puglia',
            ],
        ],
    ],

    'steps' => [
        'num' => '01',
        'label' => 'Method',
        'title' => 'How I <u>work</u>',
        'items' => [
            ['title' => 'Listen', 'text' => 'A half-hour call: goals, audience, examples you like. I come back with precise questions, not a price list.'],
            ['title' => 'Plan', 'text' => 'Page structure, keywords and first screens. We decide together before I write a line of code.'],
            ['title' => 'Build', 'text' => 'I build the site in a test environment you can open whenever you like. Every week you see where we are.'],
            ['title' => 'Live', 'text' => 'Going live, Search Console, speed measurements and a short guide to managing the content on your own.'],
        ],
    ],

    'checks' => [
        'num' => '01',
        'label' => 'What’s included',
        'title' => 'Everything you need, <u>nothing more</u>',
        'items' => [
            ['text' => 'Custom design, no bought templates'],
            ['text' => 'A mobile version as carefully made as the desktop one'],
            ['text' => 'Copy organised around what your customers search for'],
            ['text' => 'Technical SEO: titles, structured data, sitemap'],
            ['text' => 'Google Business Profile and Search Console connected'],
            ['text' => 'Measured speed: Core Web Vitals in the green'],
            ['text' => 'Contact form and GDPR-compliant privacy notice'],
            ['text' => 'A dashboard to update text and images'],
            ['text' => 'A management guide and a month of support'],
            ['text' => 'The code and logins are yours, always'],
        ],
    ],

    'cards' => [
        'num' => '02',
        'label' => 'Who it’s for',
        'title' => 'Who it’s made for',
        'items' => [
            ['title' => 'Local businesses', 'text' => 'Shops, restaurants, studios and workshops that want to be found by people searching nearby, not only by those who already know them.'],
            ['title' => 'Professionals', 'text' => 'Lawyers, doctors, consultants, tattoo artists: a website that explains what you do and brings the right enquiries, not just visits.'],
            ['title' => 'Anyone with an old website', 'text' => 'Slow, impossible to update or full of useless plugins: it gets rebuilt, keeping what already works on Google.'],
        ],
    ],

    'price' => [
        'num' => '03',
        'label' => 'Price',
        'title' => 'What it costs',
        'text' => [
            'A 4–6 page website, with a custom design, technical SEO and measured speed, starts from €1,200 and goes up to €2,500. The final quote depends on how many pages you need, who writes the copy and any extra features, such as bookings or more languages.',
            'Only need one page? A landing page with a custom design and a contact form costs between €500 and €800. If you’d rather update the website yourself every week, or sell online, have a look at <a href="/en/services/wordpress-taranto/">WordPress and e-commerce</a>.',
            'I always send an itemised quote: you know what you pay for, what’s included and what any maintenance costs after delivery.',
        ],
        'name' => 'Custom website, 4–6 pages',
        'amount' => 'From €1,200',
        'note' => 'A one-page landing page: €500–800. Payment in two instalments: half on confirmation, half at launch.',
        'button' => 'Ask for a quote',
    ],

    'faq' => [
        'num' => '',
        'label' => 'Questions',
        'title' => 'Frequently asked questions',
        'empty' => 'No published questions in this Chiaro group.',
    ],
];
