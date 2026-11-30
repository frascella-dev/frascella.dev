<?php

/**
 * The helpers the templates call.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** Escaped text. The one way words reach the page. */
function frascella_e(mixed $value): string
{
    return esc_html((string) $value);
}

/**
 * Words from the tree that may hold `<em>`, `<strong>`, `<br>` or a link — never a
 * visitor's input, which goes through frascella_e().
 */
function frascella_html(string $value): string
{
    return wp_kses($value, ['em' => [], 'strong' => [], 'br' => [], 'mark' => [], 'u' => [], 'a' => ['href' => true]]);
}

/**
 * Words from the tree or a widget's field, with their marks drawn: `<mark>` circled, `<u>`
 * underlined, `■` the square stop (inc/doodles.php).
 *
 * @param string $when how the doodles arrive: 'load', 'draw' (on scroll) or '' (on hover)
 */
function frascella_words(string $value, string $when = 'draw', bool $small = false): string
{
    return frascella_doodle_marks(frascella_html($value), $when, $small);
}

/** The words with their marks taken out: for an attribute, a title tag, structured data. */
function frascella_plain(string $value): string
{
    return trim(wp_strip_all_tags(str_replace('■', '', $value)));
}

/**
 * Whether Elementor Pro's Theme Builder printed a location (header, footer, single,
 * archive). The theme's own markup runs when it did not.
 */
function frascella_location(string $location): bool
{
    return function_exists('elementor_theme_do_location') && elementor_theme_do_location($location);
}

/** Whether this document was laid out in the builder: Elementor's own flag, not "has content". */
function frascella_page_is_built(?int $id = null): bool
{
    $id ??= (int) get_the_ID();

    return $id > 0 && get_post_meta($id, '_elementor_edit_mode', true) === 'builder';
}

/**
 * The body of a page, from wherever it is: the Theme Builder's document for this kind of
 * page, then the builder's layout for this one page, then the theme's own template part.
 *
 * The third is what runs with no Elementor at all, and it is the same part the plugin's
 * widget prints — so the three are the same page, and the markup exists once.
 */
function frascella_document(string $location, string $part, array $args = []): void
{
    if (frascella_location($location)) {
        return;
    }
    if (frascella_page_is_built()) {
        the_content();

        return;
    }
    get_template_part("template-parts/$part", null, $args);
}

/** The home page, in this reader's language. */
function frascella_home_url(): string
{
    return function_exists('pll_home_url') ? (string) pll_home_url() : home_url('/');
}

/**
 * The privacy notice, in this reader's language: WordPress's privacy page and its
 * Polylang translation. A plain `/privacy/` would send every language to the default one.
 */
function frascella_privacy_url(): string
{
    $id = (int) get_option('wp_page_for_privacy_policy');
    if ($id > 0 && function_exists('pll_get_post')) {
        $id = (int) (pll_get_post($id) ?: $id);
    }

    return $id > 0 && get_post_status($id) === 'publish' ? (string) get_permalink($id) : '';
}
