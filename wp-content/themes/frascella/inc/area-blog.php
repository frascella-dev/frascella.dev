<?php

/**
 * The blog: what its pages need beyond the parts (design: SiteBlog, SiteArticolo, PostCard,
 * Article).
 *
 * Articles are written in the block editor, not in Elementor: a text is words, and the
 * block editor is where WordPress keeps words. Its blocks are dressed here as the design's
 * prose, without a stylesheet of their own: a table becomes `.fd-table`, a group in the
 * «Callout» style `.fd-callout`, a code block gets its `.fd-pre-label`, every H2 an id for
 * the table of contents.
 *
 * **A block's name is its label.** The block editor lets any block be renamed (List View
 * → Rename). That name, stored with the block, is what the design shows beside it: a
 * heading's short line in the table of contents («La domanda giusta» for a long H2), a
 * code block's label («tokens.json · estratto»), a callout's label («In breve»). Nothing
 * custom to learn in the editor, and nothing lost when the theme changes.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/* Articles ----------------------------------------------------------------------------- */

/** The posts page: «Tutti gli articoli», the first chip, the breadcrumb's «Blog». */
function frascella_blog_url(): string
{
    $blog = (int) get_option('page_for_posts');

    return $blog > 0 ? (string) get_permalink($blog) : frascella_page_url('blog');
}

/**
 * Whether an article is not written yet: published so the grid shows what is coming, but
 * nobody's document until it is written — out of the index and the sitemap, and its date
 * and reading time stay in brackets.
 */
function frascella_is_placeholder(int $id): bool
{
    return get_post_meta($id, '_frascella_placeholder', true) !== '';
}

/** @return list<int> the articles not written yet */
function frascella_placeholder_ids(): array
{
    static $ids = null;
    $ids ??= array_map('intval', get_posts([
        'post_type' => 'post',
        'post_status' => 'any',
        'meta_key' => '_frascella_placeholder', // phpcs:ignore WordPress.DB.SlowDBQuery -- a handful of posts, once per request.
        'fields' => 'ids',
        'posts_per_page' => -1,
        'no_found_rows' => true,
        'lang' => '',
    ]));

    return $ids;
}

/** The article's category: the design shows one, the first WordPress gives. */
function frascella_post_category(int $id): ?WP_Term
{
    $cats = get_the_category($id);

    return $cats !== [] ? $cats[0] : null;
}

/** Minutes to read an article, at 200 words a minute. */
function frascella_reading_minutes(int $id): int
{
    $text = wp_strip_all_tags(strip_shortcodes((string) get_post_field('post_content', $id)));
    $words = count(preg_split('/\s+/u', trim($text), -1, PREG_SPLIT_NO_EMPTY) ?: []);

    return max(1, (int) round($words / 200));
}

/** «7 min» on a card, «7 min di lettura» in full; brackets for an article not written yet. */
function frascella_reading_time(int $id, bool $long = false): string
{
    if (frascella_is_placeholder($id)) {
        return frascella_s($long ? 'blog.noReading' : 'blog.noMinutes');
    }

    return sprintf(frascella_s($long ? 'blog.reading' : 'blog.minutes'), frascella_reading_minutes($id));
}

/** The date as a `<time>`, or the bracket placeholder of an article not written yet. */
function frascella_post_date(int $id, bool $long = false): string
{
    if (frascella_is_placeholder($id)) {
        return frascella_e(frascella_s($long ? 'blog.noPublished' : 'blog.noDate'));
    }

    return '<time datetime="' . esc_attr((string) get_the_date('c', $id)) . '">' . frascella_e(get_the_date('', $id)) . '</time>';
}

/**
 * The title with its doodled words: the words named in the article's `_frascella_scrib`
 * («sprecare budget») underlined, drawn after load as every page title is.
 */
function frascella_post_title(int $id): string
{
    $title = esc_html(get_the_title($id));
    $scrib = trim((string) get_post_meta($id, '_frascella_scrib', true));
    if ($scrib !== '') {
        foreach ([esc_html($scrib), esc_html(wptexturize($scrib))] as $words) {
            $pos = mb_stripos($title, $words);
            if ($pos !== false) {
                return mb_substr($title, 0, $pos) . '<u>' . mb_substr($title, $pos, mb_strlen($words)) . '</u>' . mb_substr($title, $pos + mb_strlen($words));
            }
        }
    }

    return $title;
}

/**
 * The newest articles, the one shown left out (a widget on another page, the related ones).
 *
 * @param array<string, mixed> $query more WP_Query arguments
 * @return list<WP_Post>
 */
function frascella_posts(int $count, array $query = []): array
{
    return array_values(get_posts($query + [
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => max(1, $count),
        // Two articles out in the same second (a translation, a batch) keep one order.
        'orderby' => ['date' => 'DESC', 'ID' => 'DESC'],
        'ignore_sticky_posts' => true,
        'no_found_rows' => true,
        'post__not_in' => is_singular('post') ? [(int) get_queried_object_id()] : [],
    ]));
}

/*
 * The posts page and a category in one order, newest first, the later id first among
 * articles out in the same second: without it MySQL may order such twins differently on
 * each request, and an article can show on two pages of the list or on none.
 */
add_action('pre_get_posts', static function (WP_Query $query): void {
    if (!is_admin() && $query->is_main_query() && ($query->is_home() || $query->is_category()) && !$query->get('orderby')) {
        $query->set('orderby', ['date' => 'DESC', 'ID' => 'DESC']);
    }
});

/**
 * Two articles to read next: the same category first, then the newest, so an article alone
 * in its category still ends with somewhere to go.
 *
 * @return list<WP_Post>
 */
function frascella_related_posts(int $id, int $count = 2): array
{
    $cat = frascella_post_category($id);
    $posts = $cat ? frascella_posts($count, ['cat' => $cat->term_id]) : [];
    if (count($posts) < $count) {
        $posts = array_merge($posts, frascella_posts($count - count($posts), [
            'post__not_in' => array_merge([$id], wp_list_pluck($posts, 'ID')),
        ]));
    }

    return array_slice($posts, 0, $count);
}

/**
 * The category chips (design: SiteBlog, `.fd-filters`): on the design they filter the grid
 * in place; here each is the category's archive — a real address a search engine can
 * index and a reader can share. «Tutti» is the posts page; the page being read is pressed
 * (`aria-current`). Counts are the published articles.
 */
function frascella_blog_filters(): string
{
    $terms = get_terms(['taxonomy' => 'category', 'hide_empty' => true, 'orderby' => 'term_id']);
    if (!is_array($terms) || $terms === []) {
        return '';
    }
    $current = is_category() ? (int) get_queried_object_id() : 0;
    $chip = static fn (string $label, string $url, int $count, bool $on): string => sprintf(
        '<a class="fd-chip" href="%s"%s>%s<span class="fd-chip-n">%d</span></a>',
        esc_url($url),
        $on ? ' aria-current="page"' : '',
        frascella_e($label),
        $count,
    );
    // The articles of this language only: wp_count_posts() counts every language, and a
    // secondary query is narrowed only when asked.
    $all = (new WP_Query(array_filter([
        'post_type' => 'post',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'fields' => 'ids',
        'lang' => function_exists('pll_current_language') ? (string) pll_current_language() : '',
    ])))->found_posts;
    $out = $chip(frascella_s('blog.all'), frascella_blog_url(), (int) $all, $current === 0);
    foreach ($terms as $term) {
        $out .= $chip($term->name, (string) get_term_link($term), (int) $term->count, $current === (int) $term->term_id);
    }

    return '<nav class="fd-filters" aria-label="' . esc_attr(frascella_s('blog.filters')) . '">' . $out . '</nav>';
}

/* The article's text -------------------------------------------------------------------- */

/**
 * The article's text, rendered, and its table of contents: the H2s the text holds, each
 * with the id the render gave it. One render serves both, so the two cannot disagree.
 *
 * @return array{html: string, toc: list<array{id: string, label: string}>}
 */
function frascella_article_body(): array
{
    $GLOBALS['frascella_article'] = ['toc' => [], 'seen' => []];
    $html = str_replace(']]>', ']]&gt;', (string) apply_filters('the_content', get_the_content()));
    $toc = $GLOBALS['frascella_article']['toc'];
    unset($GLOBALS['frascella_article']);

    return ['html' => $html, 'toc' => $toc];
}

/** The block's name in List View (Rename), the label the design shows beside it. */
function frascella_block_name(array $block): string
{
    return trim((string) ($block['attrs']['metadata']['name'] ?? ''));
}

/**
 * An H2 with an id (its «HTML anchor», else one from its words), noted for the table of
 * contents with its short name when it was given one.
 */
function frascella_blog_heading(string $html, array $block): string
{
    if ((int) ($block['attrs']['level'] ?? 2) !== 2 || !preg_match('#<h2\b([^>]*)>(.*?)</h2>#s', $html, $m)) {
        return $html;
    }
    $text = trim(wp_strip_all_tags($m[2]));
    if (preg_match('/(?:^|\s)id="([^"]+)"/', $m[1], $own)) {
        $id = $own[1];
    } else {
        $id = sanitize_title($text) ?: 'sezione';
        if (isset($GLOBALS['frascella_article'])) {
            $seen = &$GLOBALS['frascella_article']['seen'];
            $seen[$id] = ($seen[$id] ?? 0) + 1;
            $id = $seen[$id] === 1 ? $id : $id . '-' . $seen[$id];
        }
        $html = (string) preg_replace('#<h2\b#', '<h2 id="' . esc_attr($id) . '"', $html, 1);
    }
    if (isset($GLOBALS['frascella_article'])) {
        $GLOBALS['frascella_article']['toc'][] = ['id' => $id, 'label' => frascella_block_name($block) ?: $text];
    }

    return $html;
}

/**
 * A table as the design's (`.fd-table` in `.fd-table-wrap`): the block's own classes and
 * colours dropped. Each body cell carries its column's name (`data-label`), so on a phone
 * the rows stack and every value says what it is, as on the privacy page (a three-column
 * comparison does not fit 360 px). The wrapper still scrolls sideways when a table has no
 * header row, so it can take the focus and says what it holds — a keyboard can scroll it.
 */
function frascella_blog_table(string $html): string
{
    if (!preg_match('#<table\b[^>]*>(.*?)</table>#s', $html, $table)) {
        return $html;
    }
    $caption = preg_match('#<figcaption[^>]*>(.*?)</figcaption>#s', $html, $c) ? trim($c[1]) : '';

    return sprintf(
        '<div class="fd-table-wrap" role="region" tabindex="0" aria-label="%s"><table class="fd-table">%s%s</table></div>',
        esc_attr($caption !== '' ? wp_strip_all_tags($caption) : frascella_s('blog.table')),
        $caption !== '' ? '<caption>' . $caption . '</caption>' : '',
        frascella_table_labels($table[1]),
    );
}

/** A group in the «Callout» style as the design's `.fd-callout`, its name as the label. */
function frascella_blog_callout(string $html, array $block): string
{
    if (!str_contains((string) ($block['attrs']['className'] ?? ''), 'is-style-callout')) {
        return $html;
    }
    $name = frascella_block_name($block);

    return (string) preg_replace_callback(
        '#^(\s*<div\b[^>]*?class=")([^"]*)("[^>]*>)#',
        static fn (array $m): string => $m[1] . 'fd-callout ' . $m[2] . $m[3] . ($name !== '' ? '<span class="fd-label">' . frascella_e($name) . '</span>' : ''),
        $html,
        1,
    );
}

/**
 * A code block on Ink, its name as the `.fd-pre-label` («tokens.json · estratto»). JSON is
 * tinted as the design's excerpt is: keys in Sand (`.s`), values in light Ultramarine
 * (`.k`). It can scroll sideways, so it can take the focus.
 */
function frascella_blog_code(string $html, array $block): string
{
    $name = frascella_block_name($block);
    $json = str_contains(strtolower($name . ' ' . (string) ($block['attrs']['className'] ?? '')), 'json');
    if ($json) {
        $html = (string) preg_replace_callback('#(<code[^>]*>)(.*?)(</code>)#s', static function (array $m): string {
            $code = (string) preg_replace_callback(
                // Not the digits of an entity (`&#8230;`): only a number standing alone.
                '/("(?:[^"\\\\\n]|\\\\.)*")(\s*:)?|\b(true|false|null)\b|((?<![#&\w])-?\d+(?:\.\d+)?\b)/',
                static fn (array $t): string => isset($t[2]) && $t[2] !== ''
                    ? '<span class="s">' . $t[1] . '</span>' . $t[2]
                    : '<span class="k">' . $t[0] . '</span>',
                $m[2],
            );

            return $m[1] . $code . $m[3];
        }, $html, 1);
    }

    return (string) preg_replace_callback(
        '#<pre\b([^>]*)>#',
        static fn (array $m): string => '<pre' . $m[1] . ' tabindex="0">'
            . ($name !== '' ? '<span class="fd-pre-label">' . frascella_e($name) . '</span>' : ''),
        $html,
        1,
    );
}

add_filter('render_block', static function (string $html, array $block): string {
    return match ($block['blockName'] ?? '') {
        'core/heading' => frascella_blog_heading($html, $block),
        'core/table' => frascella_blog_table($html),
        'core/group' => frascella_blog_callout($html, $block),
        'core/code' => frascella_blog_code($html, $block),
        default => $html,
    };
}, 10, 2);

// The «Callout» style on a group: the box on Sand with its label (design: Article).
add_action('init', static function (): void {
    register_block_style('core/group', ['name' => 'callout', 'label' => __('Callout', 'frascella')]);
});

/* Search engines ------------------------------------------------------------------------ */

// An article not written yet is nobody's document: out of the index and of the sitemap.
add_filter('frascella_noindex_ids', static fn (array $ids): array => array_merge($ids, frascella_placeholder_ids()));

/**
 * The categories whose every article is still to be written: an archive of placeholders
 * is no page to send a reader to from a search.
 *
 * @return list<int>
 */
function frascella_empty_categories(): array
{
    static $empty = null;
    if ($empty !== null) {
        return $empty;
    }
    $empty = [];
    $terms = get_terms(['taxonomy' => 'category', 'hide_empty' => true, 'fields' => 'ids']);
    foreach (is_array($terms) ? $terms : [] as $term) {
        $written = get_posts([
            'post_type' => 'post',
            'cat' => (int) $term,
            'post__not_in' => frascella_placeholder_ids(),
            'fields' => 'ids',
            'posts_per_page' => 1,
            'no_found_rows' => true,
        ]);
        if ($written === []) {
            $empty[] = (int) $term;
        }
    }

    return $empty;
}

add_filter('frascella_noindex', static fn (bool $no): bool => $no || (is_category() && in_array((int) get_queried_object_id(), frascella_empty_categories(), true)));

// The category archives are pages of the site (real links from the chips): in the sitemap,
// but for the ones holding only placeholders.
add_filter('frascella_sitemap_taxonomies', static function (array $taxonomies): array {
    $category = get_taxonomy('category');
    if ($category instanceof WP_Taxonomy) {
        $taxonomies['category'] = $category;
    }

    return $taxonomies;
});
add_filter('wp_sitemaps_taxonomies_query_args', static function (array $args, string $taxonomy): array {
    if ($taxonomy === 'category') {
        $args['exclude'] = array_merge((array) ($args['exclude'] ?? []), frascella_empty_categories());
    }

    return $args;
}, 10, 2);

/* The article's settings ---------------------------------------------------------------- */

/*
 * Three things the block editor has no field for: the words of the title the doodle
 * underlines, the group of questions (Chiaro) that closes the article, and whether the
 * article is still a placeholder.
 */
