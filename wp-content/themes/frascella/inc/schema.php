<?php

/**
 * Structured data: one JSON-LD graph per page, built from the facts in Settings →
 * frascella.dev and from what the page itself shows (design: Pages and SEO).
 *
 * Every page: the person (Emanuele Frascella), the business (a ProfessionalService that
 * serves Taranto, Puglia and the rest of Italy), the website, the page and its breadcrumb.
 * Then what the page is: a profile (Chi sono), a contact page, a collection (Lavori, the
 * blog), a service offered somewhere (a landing page), an article, a case study. The
 * questions of a page (FAQPage) are printed by the part that shows them.
 *
 * Three rules.
 * - **Nothing declared to machines that the page does not show.** A fact in the graph is
 *   one a person can read on the site; an empty fact is an absent key, never "".
 * - **No ratings of your own.** Self-published `Review` / `AggregateRating` is treated as
 *   self-serving by search engines.
 * - **JSON_HEX_TAG** is load-bearing: it turns every `<` into `<`, so a string holding
 *   `</script>` cannot close the block early.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * The site's own address, the same in every language: what the graph's identifiers hang
 * from. home_url() will not do — Polylang rewrites it per language, and the business would
 * be a different node in each.
 */
function frascella_schema_root(): string
{
    return trailingslashit((string) get_option('home'));
}

/** A list without its empty values, so an unknown fact is an absent key. */
function frascella_schema_clean(array $node): array
{
    return array_filter($node, static fn ($v): bool => $v !== '' && $v !== null && $v !== []);
}

/** @return list<string> the profiles the footer shows */
function frascella_schema_same_as(): array
{
    $who = frascella_who();

    return array_values(array_filter([$who['linkedin'], $who['github']]));
}

/** @return array<string, mixed> */
function frascella_schema_person(): array
{
    $who = frascella_who();

    return frascella_schema_clean([
        '@type' => 'Person',
        '@id' => frascella_schema_root() . '#person',
        'name' => $who['name'],
        'jobTitle' => $who['role'],
        'url' => home_url('/'),
        'image' => frascella_img('ritratto-bn.webp'),
        'sameAs' => frascella_schema_same_as(),
        'address' => frascella_schema_clean([
            '@type' => 'PostalAddress',
            'addressLocality' => $who['city'],
            'addressRegion' => $who['region'],
            'addressCountry' => (function_exists('frascella_facts') ? (string) (frascella_facts()['country'] ?? '') : '') ?: 'IT',
        ]),
        'worksFor' => ['@id' => frascella_schema_root() . '#business'],
    ]);
}

/**
 * The business: the most specific type it is, a ProfessionalService, with the places it
 * serves — the city it is in, its region, and the rest of the country, which the pages
 * state («lavoro volentieri anche da remoto in tutta Italia»).
 *
 * @return array<string, mixed>
 */
function frascella_schema_business(): array
{
    $who = frascella_who();
    $areas = [];
    if ($who['city'] !== '') {
        $areas[] = ['@type' => 'City', 'name' => $who['city']];
    }
    if ($who['region'] !== '') {
        $areas[] = ['@type' => 'AdministrativeArea', 'name' => $who['region']];
    }
    $areas[] = ['@type' => 'Country', 'name' => frascella_s('meta.country', 'Italia')];

    return frascella_schema_clean([
        '@type' => (string) apply_filters('frascella_schema_type', 'ProfessionalService'),
        '@id' => frascella_schema_root() . '#business',
        'name' => frascella_s('meta.brand', 'frascella.dev'),
        'alternateName' => $who['name'],
        'description' => frascella_s('meta.description'),
        'url' => home_url('/'),
        'image' => frascella_img('og.png'),
        'logo' => frascella_img('icons/icon-512.png'),
        'founder' => ['@id' => frascella_schema_root() . '#person'],
        'vatID' => $who['vat'],
        'address' => frascella_schema_clean([
            '@type' => 'PostalAddress',
            'addressLocality' => $who['city'],
            'addressRegion' => $who['region'],
            'addressCountry' => 'IT',
        ]),
        'areaServed' => $areas,
        'sameAs' => frascella_schema_same_as(),
    ]);
}

/** @return array<string, mixed> the breadcrumb, the same trail the page prints */
function frascella_schema_breadcrumb(): array
{
    $items = [];
    foreach (frascella_trail() as $i => $step) {
        $items[] = frascella_schema_clean([
            '@type' => 'ListItem',
            'position' => $i + 1,
            'name' => $step['label'],
            'item' => $step['url'],
        ]);
    }

    return ['@type' => 'BreadcrumbList', '@id' => frascella_canonical() . '#breadcrumb', 'itemListElement' => $items];
}

/** What kind of page this is, for its WebPage node. */
function frascella_schema_page_type(): string
{
    if (is_front_page()) {
        return 'WebPage';
    }
    if (is_home() || is_category()) {
        return 'CollectionPage';
    }
    if (is_singular('page')) {
        // Known by the default language's slug: /en/about/ is a profile as /chi-sono/ is.
        $id = (int) get_queried_object_id();
        if (function_exists('pll_get_post') && function_exists('pll_default_language')) {
            $id = (int) (pll_get_post($id, (string) pll_default_language('slug')) ?: $id);
        }
        $slug = (string) get_post_field('post_name', $id);

        return match ($slug) {
            'chi-sono' => 'ProfilePage',
            'contatti' => 'ContactPage',
            'lavori' => 'CollectionPage',
            default => 'WebPage',
        };
    }

    return 'WebPage';
}

/** @return list<array<string, mixed>> */
function frascella_schema_graph(): array
{
    $root = frascella_schema_root();
    $graph = [frascella_schema_person(), frascella_schema_business()];
    $graph[] = [
        '@type' => 'WebSite',
        '@id' => $root . '#website',
        'url' => home_url('/'),
        'name' => frascella_s('meta.brand', 'frascella.dev'),
        'inLanguage' => frascella_html_lang(),
        'publisher' => ['@id' => $root . '#person'],
    ];

    $canonical = frascella_canonical();
    $page = frascella_schema_clean([
        '@type' => frascella_schema_page_type(),
        '@id' => $canonical . '#webpage',
        'url' => $canonical,
        'name' => wp_get_document_title(),
        'description' => frascella_description(),
        'inLanguage' => frascella_html_lang(),
        'isPartOf' => ['@id' => $root . '#website'],
        'breadcrumb' => is_front_page() ? null : ['@id' => $canonical . '#breadcrumb'],
        'about' => is_front_page() ? ['@id' => $root . '#business'] : null,
        'mainEntity' => frascella_schema_page_type() === 'ProfilePage' ? ['@id' => $root . '#person'] : null,
    ]);
    $graph[] = $page;
    if (!is_front_page()) {
        $graph[] = frascella_schema_breadcrumb();
    }

    $id = is_singular() ? (int) get_queried_object_id() : 0;

    // A service offered somewhere: the landing pages («Siti web su misura a Taranto»).
    $service = $id > 0 ? trim((string) get_post_meta($id, '_frascella_service', true)) : '';
    if ($service !== '') {
        $area = trim((string) get_post_meta($id, '_frascella_area', true));
        $graph[] = frascella_schema_clean([
            '@type' => 'Service',
            '@id' => $canonical . '#service',
            'name' => frascella_title_phrase() ?: get_the_title($id),
            'serviceType' => $service,
            'description' => frascella_description(),
            'provider' => ['@id' => $root . '#business'],
            'areaServed' => $area !== '' ? ['@type' => in_array($area, ['Puglia', 'Basilicata', 'Calabria', 'Campania'], true) ? 'AdministrativeArea' : 'City', 'name' => $area] : null,
            'url' => $canonical,
        ]);
    }

    // An article of the blog.
    if (is_singular('post')) {
        $image = has_post_thumbnail($id) ? (string) get_the_post_thumbnail_url($id, 'full') : '';
        $graph[] = frascella_schema_clean([
            '@type' => 'BlogPosting',
            '@id' => $canonical . '#article',
            'headline' => frascella_plain(get_the_title($id)),
            'description' => frascella_description(),
            'datePublished' => get_post_time('c', true, $id),
            'dateModified' => get_post_modified_time('c', true, $id),
            'author' => ['@id' => $root . '#person'],
            'publisher' => ['@id' => $root . '#person'],
            'image' => $image,
            'articleSection' => ($cat = get_the_category($id)) ? $cat[0]->name : '',
            'inLanguage' => frascella_html_lang(),
            'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
        ]);
    }

    // A case study: the work, who made it and for whom.
    if (is_singular('progetto')) {
        $client = trim((string) get_post_meta($id, '_frascella_client', true));
        $graph[] = frascella_schema_clean([
            '@type' => 'CreativeWork',
            '@id' => $canonical . '#work',
            'name' => frascella_plain(get_the_title($id)),
            'description' => frascella_description(),
            'creator' => ['@id' => $root . '#person'],
            'url' => (string) get_post_meta($id, '_frascella_url', true) ?: $canonical,
            'image' => has_post_thumbnail($id) ? (string) get_the_post_thumbnail_url($id, 'full') : '',
            'sourceOrganization' => $client !== '' ? ['@type' => 'Organization', 'name' => $client] : null,
            'mainEntityOfPage' => ['@id' => $canonical . '#webpage'],
        ]);
    }

    return (array) apply_filters('frascella_schema_graph', $graph);
}

add_action('wp_head', static function (): void {
    if (frascella_is_noindex()) {
        return;
    }
    $json = wp_json_encode(
        ['@context' => 'https://schema.org', '@graph' => frascella_schema_graph()],
        JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG,
    );
    if (is_string($json)) {
        echo '<script type="application/ld+json">' . $json . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON_HEX_TAG, see above.
    }
}, 8);
