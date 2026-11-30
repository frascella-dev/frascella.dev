<?php

/**
 * The blog on another page: its newest articles (the Home's «Dal blog»).
 *
 * The posts page, the categories and the article itself are the theme's templates
 * (home.php, category.php, single.php): articles are written in the block editor, and
 * the cards there are the same part this widget prints (template-parts/post-card.php).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

return [
    'posts' => [
        'title' => __('Latest articles', 'frascella'),
        'icon' => 'eicon-posts-grid',
        'part' => 'posts',
        'entry' => 'site',
        'keywords' => ['blog', 'posts', 'articles', 'news', 'latest'],
        'controls' => frascella_heading_controls() + [
            'count' => ['label' => __('How many articles', 'frascella'), 'type' => 'number', 'min' => 1, 'max' => 12, 'step' => 1, 'default' => 3],
        ],
    ],
];
