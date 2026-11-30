<?php

/**
 * The blog, in English (it/blog.php): the posts page and its categories, the article
 * around its text, and the latest articles on another page.
 */

declare(strict_types=1);

return [
    'blog' => [
        'title' => 'Notes from the <u>trade</u>',
        'lede' => 'Practical guides on websites, WordPress, speed and local SEO. Written for the people who have to decide, not only for those who code.',
        'list' => 'Articles',
        'filters' => 'Categories',
        'all' => 'All',

        // Nothing published yet: the posts page, a category, the end of the only article.
        'none' => [
            'label' => 'No articles yet',
            'title' => 'The first note is in <u>draft</u>',
            'text' => 'I’m rereading it for the third time. Practical guides on websites, WordPress, speed and local SEO are on their way; in the meantime, have a look at what I’ve built, or send me a question: it might become the first article.',
            'works' => 'See my work',
            'ask' => 'Ask me a question',
            'all' => 'All articles',
            'category' => [
                'title' => 'I haven’t <u>written</u> about this yet',
                'text' => 'It’s on the list of topics. If you have a question about exactly this, send it to me: it might become the category’s first article.',
            ],
            'related' => [
                'title' => 'The next article is in <u>draft</u>',
                'text' => 'For now this is the only one. In the meantime, you can see what I’ve built.',
            ],
        ],

        'featured' => 'Featured',
        'minutes' => '%d min',
        'reading' => '%d min read',
        'noMinutes' => '[min]',
        'noReading' => '[min] read',
        'noDate' => '[date]',
        'noPublished' => '[publication date]',
        'read' => 'Read',
        'cover' => '[ Cover image ]',
        'coverArticle' => '[ The article’s cover image ]',

        'article' => 'Article',
        'toc' => 'Contents',
        'tocLabel' => 'In this article',
        'table' => 'Table',
        'faq' => 'Frequently asked questions',
        'author' => [
            'section' => 'Author',
            'label' => 'Written by',
            'bio' => 'Software engineer in Taranto. I design and build websites, custom WordPress and platforms, from the design to the server.',
            'about' => 'About me',
            'linkedin' => 'LinkedIn',
        ],
        'related' => [
            'label' => 'Keep reading',
            'title' => 'Related articles',
            'link' => 'All articles',
        ],

        'widget' => [
            'num' => '03',
            'label' => 'Blog',
            'title' => 'From the <u>blog</u>',
            'aside' => 'Notes on fast websites, WordPress, SEO and backends, written for the people who have to decide.',
            'link' => 'All articles',
        ],

        'pages' => 'Article pages',
        'prev' => 'Newer',
        'next' => 'Older',
    ],
];
