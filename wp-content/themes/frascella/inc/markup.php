<?php

/**
 * The pieces of markup the design repeats on every page: the site's pages and menus, the
 * mark, the arrows, links and buttons, a section's heading, the breadcrumb, a screenshot.
 * Each prints the design system's own classes (components/bundle.css), so a part written
 * with these looks like the artboard it comes from.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/* The site's pages and menus ---------------------------------------------------------- */

/**
 * A page of the site by its path (`contatti`, `servizi/siti-web-taranto`): its address
 * when it exists and is published, the address it will have otherwise — a link to a page
 * not written yet is a 404 the crawl after launch finds, not a silent `#`.
 *
 * The path is the default language's: the page is then followed into the reader's
 * language (Polylang), so `contatti` is /en/contact/ on an English page.
 */
function frascella_page(string $path): ?WP_Post
{
    $page = get_page_by_path($path);
    if ($page instanceof WP_Post && function_exists('pll_get_post')) {
        $translated = (int) (pll_get_post($page->ID) ?: 0);
        $page = $translated > 0 ? (get_post($translated) ?: $page) : $page;
    }

    return $page instanceof WP_Post ? $page : null;
}

function frascella_page_url(string $path): string
{
    $page = frascella_page($path);
    if ($page instanceof WP_Post && $page->post_status === 'publish') {
        return (string) get_permalink($page);
    }

    return home_url('/' . trim($path, '/') . '/');
}

/** The contact page: every «Parliamo», «Scrivimi» and «Chiedi un preventivo» leads there. */
function frascella_contact_url(): string
{
    return frascella_page_url('contatti');
}

/**
 * A menu's links (Appearance → Menus), flat, each with whether it is this page or one
 * above it.
 *
 * The design draws every menu in its own markup (a pill nav, a numbered sheet, footer
 * columns), so the items are read and printed here rather than through wp_nav_menu().
 * With no menu at that location yet, the design's own pages by their paths.
 *
 * @return list<array{label: string, url: string, current: bool}>
 */
function frascella_menu(string $location): array
{
    $links = [];
    $menus = get_nav_menu_locations();
    $items = isset($menus[$location]) ? wp_get_nav_menu_items((int) $menus[$location]) : false;
    if (is_array($items) && $items !== []) {
        foreach ($items as $item) {
            if ((int) $item->menu_item_parent === 0) {
                $links[] = ['label' => (string) $item->title, 'url' => (string) $item->url, 'object' => (int) $item->object_id];
            }
        }
    } else {
        $defaults = [
            'primary' => ['lavori' => 'Lavori', 'servizi' => 'Servizi', 'blog' => 'Blog', 'chi-sono' => 'Chi sono'],
            'services' => ['servizi/siti-web-taranto' => 'Siti web a Taranto'],
        ];
        foreach ($defaults[$location] ?? [] as $path => $label) {
            $page = get_page_by_path($path);
            $links[] = ['label' => $label, 'url' => frascella_page_url($path), 'object' => $page instanceof WP_Post ? $page->ID : 0];
        }
    }

    return array_map(static fn (array $link): array => [
        'label' => $link['label'],
        'url' => $link['url'],
        'current' => frascella_is_current($link['url'], $link['object']),
    ], $links);
}

/**
 * Whether a link is this page, or a page this one sits under: Servizi is current on a
 * service's landing page, Lavori on a case study, Blog on an article.
 */
function frascella_is_current(string $url, int $object = 0): bool
{
    if ($url === '' || is_front_page() || is_404()) {
        return false;
    }
    $root = untrailingslashit(home_url('/'));
    $there = untrailingslashit((string) strtok($url, '?#'));
    if ($there === $root) {
        return false;
    }
    $here = untrailingslashit(home_url('/' . ltrim((string) ($GLOBALS['wp']->request ?? ''), '/')));
    if ($here === $there || str_starts_with($here . '/', $there . '/')) {
        return true;
    }
    // The posts page: every article and category archive belongs to it.
    $blog = (int) get_option('page_for_posts');
    if ($object > 0 && $object === $blog && (is_singular('post') || is_category() || is_home())) {
        return true;
    }

    // A case study belongs to Lavori, whatever its address.
    return $object > 0 && is_singular('progetto') && $object === (int) (frascella_page('lavori')->ID ?? 0);
}

/* Pieces of markup the design repeats ------------------------------------------------- */

/**
 * The EF monogram: the mark alone, never with a name next to it (design: Logos).
 *
 * @param string $on 'bone' (Ink mark, Ultramarine dot: the header), 'ink' (Bone mark,
 *                   Ultramarine Light dot: the footer)
 */
function frascella_mark(string $on = 'bone'): string
{
    [$body, $dot] = $on === 'ink'
        ? [frascella_color('bone'), frascella_color('ultramarineLight')]
        : [frascella_color('ink'), frascella_color('ultramarine')];

    return '<svg viewBox="0 0 269.41 330.22" aria-hidden="true" focusable="false">'
        . '<polygon fill="' . esc_attr($dot) . '" points="206.325988 288.939725 238.880399 297.662639 230.157476 330.217021 197.603065 321.494106"></polygon>'
        . '<path fill="' . esc_attr($body) . '" d="M185.726921,40.2743058 C230.945107,58.7099815 262.658974,100.157139 268.630749,148.622532 L232.494756,138.939766 C227.901083,121.796586 218.875848,106.164296 206.325988,93.6144472 L188.024769,161.91586 L269.410291,183.72281 L260.687369,216.277191 L179.301846,194.469905 L148.771617,308.409734 L116.217543,299.686819 Z"></path>'
        . '<path fill="' . esc_attr($body) . '" d="M39.5062422,0 L153.446176,30.5302014 L131.639206,111.915649 L99.0847949,103.192735 L112.169179,54.3613311 L63.3377307,41.2772961 L41.530424,122.662744 L122.916283,144.470031 L114.193361,177.024075 L34.1734701,155.583136 C30.1197141,198.422886 53.6246238,239.134652 92.752065,257.043893 L83.936797,289.942715 C21.0263992,264.294002 -12.9688008,195.840253 4.61488847,130.216852 Z"></path>'
        . '</svg>';
}

/**
 * The design's only icons: arrows, 1.6 px round strokes in the colour of the words around
 * them. North-east for external links and the main actions, east for internal links, north
 * for «Torna su».
 */
function frascella_arrow(string $dir = 'ne'): string
{
    $d = match ($dir) {
        'e' => 'M2 6h8M6.5 2.5 10 6l-3.5 3.5',
        'n' => 'M6 10.5v-9M2.5 5 6 1.5 9.5 5',
        default => 'M2.5 9.5 9.5 2.5M4 2.5h5.5V8',
    };

    return '<svg viewBox="0 0 12 12" aria-hidden="true" focusable="false"><path d="' . $d . '"></path></svg>';
}

/** Whether an address leaves the site. */
function frascella_is_external(string $url): bool
{
    $host = (string) wp_parse_url($url, PHP_URL_HOST);

    return $host !== '' && $host !== (string) wp_parse_url(home_url(), PHP_URL_HOST);
}

/** `target` and `rel` for an address that leaves the site; nothing for one that stays. */
function frascella_target(string $url): string
{
    return frascella_is_external($url) ? ' target="_blank" rel="noopener"' : '';
}

/**
 * The scribble link: the label with an underline that draws on hover, and an arrow
 * (design: Button › Link). An address off the site opens in a new tab, with `noopener`.
 *
 * @param array{arrow?: string, class?: string} $o
 */
function frascella_link(string $label, string $url, array $o = []): string
{
    if ($label === '' || $url === '') {
        return '';
    }
    $arrow = $o['arrow'] ?? (frascella_is_external($url) ? 'ne' : 'e');

    return sprintf(
        '<a class="fd-link%s" href="%s"%s><span class="fd-scrib">%s%s</span>%s</a>',
        isset($o['class']) ? ' ' . esc_attr($o['class']) : '',
        esc_url($url),
        frascella_target($url),
        frascella_html($label),
        frascella_doodle('under', '', true),
        $arrow === '' ? '' : ' ' . frascella_arrow($arrow),
    );
}

/**
 * A pill button: the Ultramarine primary, `big` in heroes and page heads, `light` on Ink
 * and Ultramarine, `ghost` for a secondary on Bone; `magnet` on the one primary per view.
 * A pill always means «press me» (design: Button).
 *
 * @param array{big?: bool, light?: bool, ghost?: bool, magnet?: bool, arrow?: string} $o
 */
function frascella_button(string $label, string $url, array $o = []): string
{
    if ($label === '' || $url === '') {
        return '';
    }
    $class = 'fd-btn'
        . (!empty($o['light']) ? ' fd-btn--light' : '')
        . (!empty($o['ghost']) ? ' fd-btn--ghost' : '')
        . (!empty($o['big']) ? ' fd-btn--big' : '')
        . (($o['magnet'] ?? true) ? ' fd-magnet' : '');
    $arrow = $o['arrow'] ?? 'ne';

    return sprintf(
        '<a class="%s" href="%s"%s>%s%s</a>',
        $class,
        esc_url($url),
        frascella_target($url),
        frascella_e(frascella_plain($label)),
        $arrow === '' ? '' : ' ' . frascella_arrow($arrow),
    );
}

/**
 * A section's heading: the mono number and label, the title with its one doodled word,
 * and the aside on the site's right axis with an optional link (design: Sections, `fd-sh`).
 * Without an aside or a link the heading spans the row (`fd-sh--solo`).
 *
 * @param array{num?: string, label?: string, title?: string, aside?: string, link?: string, url?: string, id?: string, tag?: string, mono?: string, arrow?: string} $h
 */
function frascella_section_head(array $h): string
{
    $title = trim((string) ($h['title'] ?? ''));
    if ($title === '') {
        return '';
    }
    $num = trim((string) ($h['num'] ?? ''));
    $label = trim((string) ($h['label'] ?? ''));
    $aside = trim((string) ($h['aside'] ?? ''));
    $mono = trim((string) ($h['mono'] ?? ''));
    // The aside's link points north-east, as on the Home's sections (design: «Tutti i lavori ↗»).
    $link = frascella_link((string) ($h['link'] ?? ''), (string) ($h['url'] ?? ''), ['arrow' => (string) ($h['arrow'] ?? 'ne')]);
    $tag = in_array($h['tag'] ?? 'h2', ['h1', 'h2', 'h3'], true) ? (string) ($h['tag'] ?? 'h2') : 'h2';
    $solo = $aside === '' && $link === '' && $mono === '';

    $out = '<div class="fd-sh' . ($solo ? ' fd-sh--solo' : '') . '"><div>';
    if ($num !== '' || $label !== '') {
        $out .= '<p class="fd-sh-k">' . ($num !== '' ? '<b>' . frascella_e($num) . '</b>' : '') . ($label !== '' ? '<span class="fd-mono">' . frascella_e($label) . '</span>' : '') . '</p>';
    }
    $out .= sprintf('<%1$s class="fd-h fd-sh-title"%2$s>%3$s</%1$s>', $tag, !empty($h['id']) ? ' id="' . esc_attr((string) $h['id']) . '"' : '', frascella_words($title));
    $out .= '</div>';
    if (!$solo) {
        $out .= '<div class="fd-sh-aside">'
            . ($aside !== '' ? frascella_html($aside) : '')
            . ($mono !== '' ? '<span class="fd-mono">' . frascella_e($mono) . '</span>' : '')
            . $link . '</div>';
    }

    return $out . '</div>';
}

/** An id for a heading, unique on the page: what its section's `aria-labelledby` names. */
function frascella_id(string $base): string
{
    static $seen = [];
    $base = sanitize_title(frascella_plain($base)) ?: 'sezione';
    $seen[$base] = ($seen[$base] ?? 0) + 1;

    return $seen[$base] === 1 ? 'h-' . $base : 'h-' . $base . '-' . $seen[$base];
}

/**
 * The breadcrumb of this page, from its place in the site: Home, the pages above it, this
 * one. The same trail becomes the page's `BreadcrumbList` (inc/schema.php), so the two
 * cannot disagree.
 *
 * @return list<array{label: string, url: string, hidden?: bool}>
 */
function frascella_trail(): array
{
    static $trail = null;
    if ($trail !== null) {
        return $trail;
    }
    $trail = [['label' => frascella_s('crumbs.home'), 'url' => home_url('/')]];
    if (is_front_page()) {
        return $trail;
    }
    $blog = (int) get_option('page_for_posts');
    if (is_singular('post') || is_category() || is_home()) {
        if ($blog > 0) {
            $trail[] = ['label' => get_the_title($blog), 'url' => (string) get_permalink($blog)];
        }
        if (is_singular('post')) {
            $cat = get_the_category();
            if ($cat !== []) {
                $trail[] = ['label' => $cat[0]->name, 'url' => (string) get_category_link($cat[0])];
            }
            // The article closes the trail for search engines (BreadcrumbList); the printed
            // breadcrumb stops at its category, as the artboard does (frascella_crumbs()).
            $trail[] = ['label' => frascella_plain(get_the_title()), 'url' => (string) get_permalink(), 'hidden' => true];
        } elseif (is_category()) {
            $trail[] = ['label' => single_cat_title('', false), 'url' => (string) get_category_link(get_queried_object_id())];
        }

        return $trail;
    }
    if (is_singular('progetto')) {
        $works = frascella_page('lavori');
        if ($works instanceof WP_Post) {
            $trail[] = ['label' => get_the_title($works), 'url' => (string) get_permalink($works)];
        }
    }
    if (is_singular()) {
        // A page's short name where it has one: «Siti web su misura» under Servizi, while
        // its H1 says the whole phrase with the place.
        $short = static fn (int $id): string => trim((string) get_post_meta($id, '_frascella_short', true)) ?: get_the_title($id);
        foreach (array_reverse(get_post_ancestors((int) get_queried_object_id())) as $parent) {
            $trail[] = ['label' => $short((int) $parent), 'url' => (string) get_permalink($parent)];
        }
        $trail[] = ['label' => (string) apply_filters('frascella_crumb_label', $short((int) get_queried_object_id())), 'url' => (string) get_permalink()];
    } elseif (is_404()) {
        $trail[] = ['label' => frascella_s('notFound.crumb'), 'url' => ''];
    }

    return $trail;
}

/** The breadcrumb, printed: links, `/` separators, the last one the current page. */
function frascella_crumbs(): string
{
    $all = frascella_trail();
    $trail = array_values(array_filter($all, static fn (array $step): bool => empty($step['hidden'])));
    if (count($trail) < 2) {
        return '';
    }
    $out = [];
    $last = count($trail) - 1;
    // The last step is this page — unless the page itself is left out (an article ends on
    // its category, which is then plain text but not «the current page»).
    $here = count($all) === count($trail) ? ' aria-current="page"' : '';
    foreach ($trail as $i => $step) {
        $out[] = $i === $last
            ? '<span' . $here . '>' . frascella_e($step['label']) . '</span>'
            : '<a href="' . esc_url($step['url']) . '">' . frascella_e($step['label']) . '</a>';
    }

    return '<nav class="fd-crumbs" aria-label="' . esc_attr(frascella_s('crumbs.label')) . '">' . implode('<span aria-hidden="true">/</span>', $out) . '</nav>';
}

/**
 * A screenshot in a browser frame, or the design's visible placeholder when there is no
 * picture yet: `[ Screenshot del sito ]` stays on the page until there is one, never an
 * invented image (design: ProjectCard).
 *
 * @param array{bar?: string, bare?: bool, size?: string, alt?: string, eager?: bool, sizes?: string} $o
 */
function frascella_shot(int $image, string $placeholder, array $o = []): string
{
    $bar = (string) ($o['bar'] ?? '');
    $out = '<div class="fd-shot' . (!empty($o['bare']) ? ' fd-shot--bare' : '') . '">';
    if ($bar !== '' && empty($o['bare'])) {
        $out .= '<div class="fd-shot-bar"><i></i><i></i><i></i><span>' . frascella_e($bar) . '</span></div>';
    }
    if ($image > 0 && wp_attachment_is_image($image)) {
        $attrs = [
            'class' => 'fd-shot-img',
            'loading' => !empty($o['eager']) ? 'eager' : 'lazy',
            'sizes' => (string) ($o['sizes'] ?? '(max-width: 960px) 100vw, 50vw'),
        ];
        if (isset($o['alt'])) {
            $attrs['alt'] = (string) $o['alt'];
        }
        if (!empty($o['eager'])) {
            $attrs['fetchpriority'] = 'high';
        }
        $out .= wp_get_attachment_image($image, (string) ($o['size'] ?? 'large'), false, $attrs);
    } else {
        $out .= '<div class="fd-shot-ph"><span>' . frascella_e($placeholder) . '</span></div>';
    }

    return $out . '</div>';
}

/** One of the theme's own pictures (assets/img), by file name. */
function frascella_img(string $file): string
{
    return FRASCELLA_THEME_URI . '/assets/img/' . ltrim($file, '/');
}

/**
 * Whether the Ultramarine band closes this page: every page but the one holding the
 * contact form, which says so while it renders (`$GLOBALS['frascella_no_cta']`), and the
 * pages that are nobody's document.
 */
function frascella_wants_cta(): bool
{
    return empty($GLOBALS['frascella_no_cta']) && !is_404() && !is_search();
}

/**
 * A setting of a widget, or the part's default when the part runs without one (the
 * theme's own template, Elementor off).
 */
function frascella_arg(array $args, string $key, mixed $default = ''): mixed
{
    return array_key_exists($key, $args) && $args[$key] !== '' && $args[$key] !== null ? $args[$key] : $default;
}

/**
 * A repeater's rows, or the tree's list when the widget has none yet: each row keeps only
 * the keys the part reads, as strings.
 *
 * @param list<string> $keys
 * @return list<array<string, string>>
 */
function frascella_rows(array $args, string $key, string $tree, array $keys): array
{
    $rows = isset($args[$key]) && is_array($args[$key]) && $args[$key] !== [] ? $args[$key] : (array) frascella_t($tree, []);
    $out = [];
    foreach ($rows as $row) {
        if (!is_array($row)) {
            continue;
        }
        $clean = [];
        foreach ($keys as $k) {
            $value = $row[$k] ?? '';
            $clean[$k] = is_array($value) ? (string) ($value['url'] ?? $value['id'] ?? '') : (string) $value;
        }
        if (implode('', $clean) !== '') {
            $out[] = $clean;
        }
    }

    return $out;
}

/** An address from a widget's URL field (`['url' => …]`) or a template's plain string. */
function frascella_url_arg(array $args, string $key): string
{
    $value = $args[$key] ?? '';

    return is_array($value) ? (string) ($value['url'] ?? '') : (string) $value;
}

/**
 * A widget's section heading, from its `h_*` settings (the plugin's
 * frascella_heading_controls()), each falling back to the tree under `$tree` (`works` →
 * works.num, works.label, works.title, works.aside, works.link) when the field is empty;
 * the link's address falls back to `$url`.
 */
function frascella_widget_head(array $args, string $tree = '', string $url = ''): string
{
    $get = static fn (string $key): string => (string) frascella_arg($args, 'h_' . $key, $tree !== '' ? frascella_s($tree . '.' . $key) : '');
    $title = $get('title');

    return frascella_section_head([
        'num' => $get('num'),
        'label' => $get('label'),
        'title' => $title,
        'aside' => $get('aside'),
        'link' => $get('link'),
        'url' => frascella_url_arg($args, 'h_url') ?: $url,
        'id' => frascella_id($title),
    ]);
}

/**
 * A table's rows with their column names: each body cell gets `data-label`, the text of
 * its column's header cell, which the design's phone layout shows above the value (rows
 * stacked, ds/bundle.css «phone-stacked tables»). A table without a header row is left
 * as it is: it keeps scrolling sideways in its wrapper.
 */
function frascella_table_labels(string $inner): string
{
    if (!preg_match('#<thead\b.*?</thead>#s', $inner, $head) || !preg_match_all('#<th\b[^>]*>(.*?)</th>#s', $head[0], $th)) {
        return $inner;
    }
    $columns = array_map(static fn (string $cell): string => trim(wp_strip_all_tags($cell)), $th[1]);

    return (string) preg_replace_callback('#<tbody\b.*?</tbody>#s', static fn (array $body): string => (string) preg_replace_callback(
        '#<tr\b.*?</tr>#s',
        static function (array $row) use ($columns): string {
            $i = 0;

            return (string) preg_replace_callback(
                '#<t([dh])\b(?![^>]*\bdata-label=)#',
                static function (array $cell) use ($columns, &$i): string {
                    $label = $columns[$i++] ?? '';

                    return $label === '' ? $cell[0] : '<t' . $cell[1] . ' data-label="' . esc_attr($label) . '"';
                },
                $row[0],
            );
        },
        $body[0],
    ), $inner);
}
