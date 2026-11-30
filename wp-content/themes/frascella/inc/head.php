<?php

/**
 * The `<head>`: title, description, canonical, languages, sharing card, robots, and the
 * boot script that tells the stylesheet what kind of page load this is.
 *
 * Hook priorities, so the order is readable in one place:
 *   0  referrer policy (before anything that makes a request)
 *   2  description, canonical, hreflang, Open Graph
 *   6  modulepreload (inc/assets.php)
 *   8  JSON-LD (inc/schema.php)
 *   99 the boot script
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * The pages a crawler is asked to leave alone.
 *
 * Said through `wp_robots`, WordPress's own mechanism, which every plugin with an opinion
 * about robots also reads — a hand-written `<meta name="robots">` beside it would be two
 * tags disagreeing. A page someone's link opens (a receipt, a private page, a confirmation)
 * says nothing without that someone, and adds itself through the `frascella_noindex` filter.
 */
function frascella_is_noindex(): bool
{
    if (is_404() || is_search()) {
        return true;
    }
    // The same list the sitemap leaves out (inc/sitemap.php): the two move together.
    if (is_singular() && in_array((int) get_queried_object_id(), array_map('intval', (array) apply_filters('frascella_noindex_ids', [])), true)) {
        return true;
    }

    return (bool) apply_filters('frascella_noindex', false);
}

add_filter('wp_robots', static fn (array $robots): array => frascella_is_noindex() ? wp_robots_no_robots($robots) : $robots);

/**
 * The title: the front page's own sentence (the tree's `meta.title`), and «Phrase |
 * frascella.dev» everywhere else (design: Pages and SEO).
 *
 * The phrase is the page's SEO title when one is set (Settings in the SEO box of the
 * plugin: `_frascella_seo_title`), else the page's own title. It is what people search
 * for, so it leads; the brand closes.
 */
function frascella_title_phrase(): string
{
    if (is_singular()) {
        $own = trim((string) get_post_meta((int) get_queried_object_id(), '_frascella_seo_title', true));
        if ($own !== '') {
            return $own;
        }
    }
    if (is_home()) {
        $blog = (int) get_option('page_for_posts');
        $own = $blog > 0 ? trim((string) get_post_meta($blog, '_frascella_seo_title', true)) : '';
        if ($own !== '') {
            return $own;
        }
    }
    if (is_category()) {
        return sprintf('%s — %s', single_cat_title('', false), frascella_s('meta.categoryTitle', 'articoli'));
    }

    return '';
}

add_filter('document_title_parts', static function (array $parts): array {
    if (is_front_page()) {
        return ['title' => frascella_s('meta.title')];
    }
    $phrase = frascella_title_phrase();
    if ($phrase !== '') {
        $parts['title'] = $phrase;
    }
    // Page two of a list says so, or two pages would share one title.
    $paged = max(1, (int) get_query_var('paged'));
    unset($parts['page'], $parts['tagline']);
    if ($paged > 1) {
        $parts['title'] .= ' · ' . sprintf(frascella_s('meta.page', 'pagina %d'), $paged);
    }
    $parts['site'] = frascella_s('meta.brand', 'frascella.dev');
    // A page's own title, with no shorter SEO title, may be long: Google cuts at about 60
    // characters, and would cut it before the brand. Then the title goes alone.
    $typed = is_singular() && trim((string) get_post_meta((int) get_queried_object_id(), '_frascella_seo_title', true)) !== '';
    if (!$typed && !is_front_page() && mb_strlen($parts['title'] . ' | ' . $parts['site']) > 60) {
        unset($parts['site']);
    }

    return $parts;
});
add_filter('document_title_separator', static fn (): string => '|');

/**
 * This page's description: one a page states for itself (`frascella_description`), then its
 * excerpt, then the site's own sentence in this language.
 */
function frascella_description(): string
{
    $own = (string) apply_filters('frascella_description', '');
    if ($own !== '') {
        return $own;
    }
    $id = is_home() ? (int) get_option('page_for_posts') : (is_singular() ? (int) get_queried_object_id() : 0);
    $typed = $id > 0 ? trim((string) get_post_meta($id, '_frascella_description', true)) : '';
    if ($typed !== '') {
        return $typed;
    }
    if (is_home() && $id > 0 && has_excerpt($id)) {
        return trim(wp_strip_all_tags((string) get_the_excerpt($id)));
    }
    if (is_category()) {
        $text = trim(wp_strip_all_tags((string) category_description()));

        // Its own description, else a sentence of its own: never the home's.
        return $text !== '' ? $text : sprintf(frascella_s('meta.categoryDescription', '%s'), single_cat_title('', false));
    }
    if (is_singular() && !is_front_page()) {
        $excerpt = trim(wp_strip_all_tags((string) get_the_excerpt()));
        if ($excerpt !== '') {
            return $excerpt;
        }
    }

    return frascella_s('meta.description');
}

/**
 * The canonical. WordPress's own (removed in inc/cleanup.php) answers from the query, not
 * from the address; a page that wants another canonical says so through
 * `frascella_canonical_url`.
 */
function frascella_canonical(): string
{
    $own = apply_filters('frascella_canonical_url', null);
    if (is_string($own) && $own !== '') {
        return $own;
    }
    if (is_front_page()) {
        return function_exists('pll_home_url') ? (string) pll_home_url() : home_url('/');
    }
    if (is_singular()) {
        return (string) get_permalink();
    }
    $page = max(1, (int) get_query_var('paged'));
    if ($page > 1) {
        // Page two's canonical is page two: a paged list is not a pile of duplicates of its
        // first page.
        return (string) get_pagenum_link($page, false);
    }

    return home_url(add_query_arg([], $GLOBALS['wp']->request ? '/' . $GLOBALS['wp']->request . '/' : '/'));
}

/*
 * Polylang prints hreflang links of its own: a second set beside the theme's, with no
 * x-default on inner pages and printed on noindex pages too. The theme's set is the one.
 */
add_filter('pll_rel_hreflang_attributes', '__return_empty_array');

/**
 * The languages of this page, from Polylang: the switcher and the head read the same
 * list, so they cannot disagree about which languages exist.
 *
 * @return list<array{locale: string, hreflang: string, url: string, endonym: string, current: bool}>
 */
function frascella_alternates(): array
{
    if (!function_exists('pll_the_languages')) {
        return [];
    }
    $languages = pll_the_languages(['raw' => 1, 'hide_if_no_translation' => 0]);
    if (!is_array($languages)) {
        return [];
    }
    $out = [];
    foreach ($languages as $language) {
        $slug = (string) ($language['slug'] ?? '');
        $url = (string) ($language['url'] ?? '');
        if ($slug === '' || $url === '') {
            continue;
        }
        // A language's first page is its root, `/` and `/en/`, not the permalink of the page
        // that holds it. pll_home_url() and not home_url(): on an English page Polylang
        // rewrites home_url() to `/en/`, and every alternate would point there.
        if (is_front_page() && function_exists('pll_home_url')) {
            $url = (string) pll_home_url($slug);
        }
        $tree = frascella_tree($slug);
        $out[] = [
            'locale' => $slug,
            // The language alone (`it`, `en`): the English pages are for English readers
            // anywhere, not for one country's.
            'hreflang' => $slug,
            'endonym' => (string) ($tree['endonym'] ?? strtoupper($slug)),
            'ogLocale' => (string) ($tree['ogLocale'] ?? ''),
            'url' => $url,
            'current' => !empty($language['current_lang']),
            // Polylang answers a page with no translation with that language's home: right
            // for the selector, wrong for hreflang, which names only the same page.
            'translated' => !empty($language['current_lang']) || empty($language['no_translation']) || is_front_page(),
        ];
    }

    return $out;
}

/**
 * The referrer policy, stated by the page, when a filter asks for one.
 *
 * A lesson from a real site: a server sending `Referrer-Policy: same-origin` makes Firefox
 * and Safari send a cross-site beacon (an analytics service's, for one) with `Origin:
 * null`, and a service that accepts events only from registered domains refuses it. A
 * `<meta name="referrer">` replaces the header's policy for the document; return
 * 'strict-origin-when-cross-origin' (the browsers' default) from `frascella_referrer_policy`
 * when the site loads such a service. Never on a page whose address carries a token.
 */
add_action('wp_head', static function (): void {
    $policy = (string) apply_filters('frascella_referrer_policy', '');
    if ($policy !== '') {
        printf('<meta name="referrer" content="%s" />' . "\n", esc_attr($policy));
    }
}, 0);

add_action('wp_head', static function (): void {
    $title = wp_get_document_title();
    $description = frascella_description();
    $canonical = frascella_canonical();

    printf('<meta name="description" content="%s" />' . "\n", esc_attr($description));
    // A page that is not there has no canonical address.
    if (!is_404()) {
        printf('<link rel="canonical" href="%s" />' . "\n", esc_url($canonical));
    }

    $alternates = array_values(array_filter(frascella_alternates(), static fn (array $link): bool => $link['translated']));
    if (!frascella_is_noindex() && count($alternates) > 1) {
        foreach ($alternates as $link) {
            printf('<link rel="alternate" hreflang="%s" href="%s" />' . "\n", esc_attr($link['hreflang']), esc_url($link['url']));
        }
        // x-default is the default language's address, taken from the set: a page's
        // address can be a different word in each language.
        $default = $alternates[0];
        $root = function_exists('pll_default_language') ? (string) pll_default_language('slug') : '';
        foreach ($alternates as $link) {
            if ($link['locale'] === $root) {
                $default = $link;
            }
        }
        printf('<link rel="alternate" hreflang="x-default" href="%s" />' . "\n", esc_url($default['url']));
    }

    printf('<meta property="og:title" content="%s" />' . "\n", esc_attr($title));
    printf('<meta property="og:description" content="%s" />' . "\n", esc_attr($description));
    printf('<meta property="og:type" content="%s" />' . "\n", is_singular('post') ? 'article' : 'website');
    if (!is_404()) {
        printf('<meta property="og:url" content="%s" />' . "\n", esc_url($canonical));
    }
    printf('<meta property="og:site_name" content="%s" />' . "\n", esc_attr(frascella_who()['name']));
    printf('<meta property="og:locale" content="%s" />' . "\n", esc_attr((string) (frascella_tree()['ogLocale'] ?? 'it_IT')));
    foreach ($alternates as $link) {
        if (!$link['current'] && $link['ogLocale'] !== '') {
            printf('<meta property="og:locale:alternate" content="%s" />' . "\n", esc_attr($link['ogLocale']));
        }
    }
    $image = frascella_og_image();
    if ($image !== null) {
        printf('<meta property="og:image" content="%s" />' . "\n", esc_url($image['url']));
        printf('<meta property="og:image:width" content="%d" />' . "\n", $image['width']);
        printf('<meta property="og:image:height" content="%d" />' . "\n", $image['height']);
        if (($image['type'] ?? '') !== '') {
            printf('<meta property="og:image:type" content="%s" />' . "\n", esc_attr($image['type']));
        }
        if ($image['alt'] !== '') {
            printf('<meta property="og:image:alt" content="%s" />' . "\n", esc_attr($image['alt']));
        }
        echo '<meta name="twitter:card" content="summary_large_image" />' . "\n";
        printf('<meta name="twitter:image" content="%s" />' . "\n", esc_url($image['url']));
        if ($image['alt'] !== '') {
            printf('<meta name="twitter:image:alt" content="%s" />' . "\n", esc_attr($image['alt']));
        }
    }
}, 2);

/**
 * The sharing card, this page's and in its language:
 * 1. an article's featured image, its cover (the size the site shows): the picture made for
 *    that article, so each one shares with its own;
 * 2. the card drawn for this page, assets/img/og/<key>.png (bin/export-assets.mjs, from
 *    design/og.html): its H1 on the brand, a project's screenshot in a browser window —
 *    a project's featured image is a 4:3 screenshot, which a scraper would crop;
 * 3. for an article with no cover, the blog's card in its language;
 * 4. the language's site card (`site-<lang>`): a page with no card of its own (a category)
 *    still shares in its own language;
 * 5. assets/img/og.png, the Italian site card, before the first export.
 *
 * Cards are drawn on a development machine (Node and a browser, which a server does not
 * have) and ship with the theme. Every URL carries its file's time, because scrapers cache
 * a card by its URL for days: a stable address is a card nobody sees change.
 *
 * @return array{url: string, width: int, height: int, alt: string}|null
 */
function frascella_og_image(): ?array
{
    $id = is_singular() ? (int) get_queried_object_id() : (is_home() ? (int) get_option('page_for_posts') : 0);
    if ($id > 0 && is_singular('post') && has_post_thumbnail($id)) {
        $own = frascella_og_attachment((int) get_post_thumbnail_id($id));
        if ($own !== null) {
            return $own;
        }
    }
    $keys = $id > 0 && !is_front_page() ? [frascella_og_key($id)] : [];
    // An article with no cover and no card of its own shares as the blog, in its language.
    $blog = is_singular('post') ? (int) get_option('page_for_posts') : 0;
    if ($blog > 0) {
        $keys[] = frascella_og_key($blog);
    }
    $keys[] = 'site-' . frascella_locale();
    foreach ($keys as $key) {
        $file = FRASCELLA_THEME_DIR . "/assets/img/og/$key.png";
        if (is_file($file)) {
            return [
                'url' => add_query_arg('v', (string) filemtime($file), frascella_img("og/$key.png")),
                'width' => 1200,
                'height' => 630,
                'alt' => (string) (frascella_og_cards()[$key] ?? ''),
            ];
        }
    }
    $file = FRASCELLA_THEME_DIR . '/assets/img/og.png';

    return is_file($file) ? ['url' => add_query_arg('v', (string) filemtime($file), frascella_img('og.png')), 'width' => 1200, 'height' => 630, 'alt' => ''] : null;
}

/**
 * A picture as the sharing image: the file the site shows (`full`, the `-scaled` WebP of a
 * big upload), its size, its type and its alt text in the page's language. Every URL carries
 * the file's time, so a regenerated file is a new address to a scraper's cache.
 *
 * @return array{url: string, width: int, height: int, alt: string, type: string}|null
 */
function frascella_og_attachment(int $attachment): ?array
{
    $src = $attachment > 0 && wp_attachment_is_image($attachment) ? wp_get_attachment_image_src($attachment, 'full') : false;
    if (!is_array($src) || (int) $src[1] < 1 || (int) $src[2] < 1) {
        return null;
    }
    $type = (string) (wp_check_filetype((string) wp_parse_url((string) $src[0], PHP_URL_PATH))['type'] ?: get_post_mime_type($attachment));
    $file = (string) get_attached_file($attachment);
    $time = is_file($file) ? (int) filemtime($file) : (int) get_post_modified_time('U', true, $attachment);

    return [
        'url' => add_query_arg('v', (string) $time, (string) $src[0]),
        'width' => (int) $src[1],
        'height' => (int) $src[2],
        'alt' => function_exists('frascella_attachment_alt') ? frascella_attachment_alt($attachment) : trim((string) get_post_meta($attachment, '_wp_attachment_image_alt', true)),
        'type' => $type,
    ];
}

/**
 * A page's card, by name: its address (`servizi-siti-web-taranto`,
 * `en-services-websites-taranto`), which is the same on every install where ids are not;
 * a language's front page is that language's site card (`site-it`, `site-en`).
 */
function frascella_og_key(int $post): string
{
    $lang = function_exists('pll_get_post_language') ? (string) pll_get_post_language($post, 'slug') : '';
    $front = (int) get_option('page_on_front');
    $fronts = $front > 0 && function_exists('pll_get_post_translations') ? array_map('intval', (array) pll_get_post_translations($front)) : [$front];
    if ($front > 0 && in_array($post, $fronts, true)) {
        return 'site-' . ($lang !== '' ? $lang : FRASCELLA_CONTENT_DEFAULT);
    }
    $path = trim((string) wp_parse_url((string) get_permalink($post), PHP_URL_PATH), '/');

    return sanitize_title(str_replace('/', '-', $path));
}

/**
 * What each card says, for its `og:image:alt` (assets/img/og/cards.json, written with the
 * cards: the words are the ones drawn).
 *
 * @return array<string, string>
 */
function frascella_og_cards(): array
{
    static $cards = null;
    if ($cards === null) {
        $file = FRASCELLA_THEME_DIR . '/assets/img/og/cards.json';
        $cards = is_file($file) ? json_decode((string) file_get_contents($file), true) : [];
        $cards = is_array($cards) ? $cards : [];
    }

    return $cards;
}

/**
 * `wp frascella og-cards`: the cards bin/export-assets.mjs draws, as JSON — the list is
 * the site's, not the script's, so a new landing page, project or article needs only the
 * export run again. Each language's front page; every page and article an index holds; every
 * project (noindex until its case study is written, but shared before that); not an article
 * with a featured image, which shares with it.
 *
 * Its words are the site's: the H1 is read from the page itself by the export (with its
 * doodled word); `title` here is for a page that does not answer (a project with no case
 * study yet redirects to the list).
 */
if (defined('WP_CLI') && WP_CLI) {
    WP_CLI::add_command('frascella og-cards', static function (): void {
        $who = frascella_who();
        $noindex = array_map('intval', (array) apply_filters('frascella_noindex_ids', []));
        $translated = static function (int $post, string $lang): int {
            $out = $post > 0 && function_exists('pll_get_post') ? (int) (pll_get_post($post, $lang) ?: 0) : 0;

            return $out > 0 ? $out : $post;
        };
        $blog = (int) get_option('page_for_posts');
        $works = get_page_by_path('lavori');
        $text = static fn (string $html): string => html_entity_decode(frascella_plain($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $cards = [];
        $posts = get_posts(['post_type' => ['page', 'post', 'progetto'], 'post_status' => 'publish', 'numberposts' => -1, 'lang' => '', 'orderby' => 'ID', 'order' => 'ASC']);
        foreach ($posts as $post) {
            $id = (int) $post->ID;
            $type = (string) $post->post_type;
            if ($type !== 'progetto' && in_array($id, $noindex, true)) {
                continue;
            }
            if ($type === 'post' && has_post_thumbnail($id) && frascella_og_attachment((int) get_post_thumbnail_id($id)) !== null) {
                continue;
            }
            $lang = function_exists('pll_get_post_language') ? (string) pll_get_post_language($id, 'slug') : '';
            $lang = $lang !== '' ? $lang : FRASCELLA_CONTENT_DEFAULT;
            $key = frascella_og_key($id);
            $url = (string) get_permalink($id);
            $brand = (string) (frascella_tree($lang)['meta']['brand'] ?? 'frascella.dev');
            $site = str_starts_with($key, 'site-');
            $parent = (int) $post->post_parent;
            $section = match (true) {
                $site => '',
                $type === 'post' => $blog > 0 ? get_the_title($translated($blog, $lang)) : '',
                $type === 'progetto' => $works instanceof WP_Post ? get_the_title($translated((int) $works->ID, $lang)) : '',
                // A landing page is one of its parent's (Servizi); a first-level page is itself.
                $parent > 0 => get_the_title($parent),
                default => get_the_title($id),
            };
            $project = $type === 'progetto' && function_exists('frascella_project') ? frascella_project($id) : [];
            $seo = trim((string) get_post_meta($id, '_frascella_seo_title', true));
            $path = trim((string) wp_parse_url($url, PHP_URL_PATH), '/');
            $cards[] = [
                'key' => $key,
                'lang' => $lang,
                'kind' => $site ? 'site' : match ($type) {
                    'post' => 'post',
                    'progetto' => 'project',
                    default => trim((string) get_post_meta($id, '_frascella_service', true)) !== '' ? 'service' : 'page',
                },
                'url' => $url,
                'title' => $text($seo !== '' && $type !== 'progetto' ? $seo : get_the_title($id)),
                // The kind of page, as the breadcrumb names it (Servizi, Blog, Lavori).
                'section' => $text((string) $section),
                'byline' => implode(' · ', array_filter([$who['name'], $who['role']])),
                'place' => trim($who['city'] . ', ' . $who['region'], ', '),
                // The address as people would type it: the brand, not this install's host.
                'address' => $path === '' ? $brand : $brand . '/' . $path,
                'image' => !empty($project['image']) ? (string) wp_get_attachment_image_url((int) $project['image'], 'large') : '',
                'bar' => (string) ($project['host'] ?? ''),
            ];
        }
        WP_CLI::line((string) wp_json_encode($cards, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
    });
}

/**
 * The boot script: blocking on purpose, and tiny.
 *
 * The stylesheet holds back what the reveal layer brings in only under `html.motion`, so
 * this has to land before the first paint or the page flashes its static self and jumps.
 * With no JavaScript, or with reduced motion, `motion` is never set and nothing is held
 * back.
 *
 * In Elementor's preview the page is being written, not read: `editing` instead, and
 * nothing held back — Elementor draws and redraws sections after the page has loaded, and
 * a reveal that already ran would leave them invisible in the editor.
 */
function frascella_boot_script(): string
{
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which view this is; nothing is changed.
    if (isset($_GET['elementor-preview'])) {
        return '(function(){document.documentElement.classList.add("js","editing");})();';
    }

    return '(function(){var d=document.documentElement;d.classList.add("js");'
        . 'if(!matchMedia("(prefers-reduced-motion: reduce)").matches){d.classList.add("motion");}})();';
}

add_action('wp_head', static function (): void {
    wp_print_inline_script_tag(frascella_boot_script());
}, 99);

/**
 * The site's icons, shipped with the theme (assets/img/icons, exported from design/ by
 * bin/export-assets.mjs): the EF mark on Bone. WordPress's own site icon stays unset, so
 * there is one set of icons and it is this one. On deploy, favicon.ico is also copied to
 * the web root, where browsers ask for it without reading the page.
 */
add_action('wp_head', static function (): void {
    $dir = FRASCELLA_THEME_URI . '/assets/img/icons/';
    printf('<link rel="icon" href="%s" sizes="48x48" />' . "\n", esc_url($dir . 'favicon.ico'));
    printf('<link rel="icon" href="%s" type="image/svg+xml" />' . "\n", esc_url($dir . 'favicon.svg'));
    printf('<link rel="apple-touch-icon" href="%s" />' . "\n", esc_url($dir . 'apple-touch-icon.png'));
    // .json, not .webmanifest: a server that does not know the newer extension sends it as
    // application/octet-stream; every server knows .json.
    printf('<link rel="manifest" href="%s" />' . "\n", esc_url($dir . 'manifest.json'));
    echo '<meta name="theme-color" content="' . esc_attr(frascella_color('bone')) . '" />' . "\n";
}, 3);
