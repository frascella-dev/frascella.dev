<?php

/**
 * What WordPress prints and this site does not.
 *
 * The rule: a feature the site does not have should not be advertised in its head. Each
 * removal says why; remove a line here when the site gains the feature.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

// The canonical is inc/head.php's: WordPress answers from the query, not the address.
remove_action('wp_head', 'rel_canonical');

// The generator tag names the version: useful only to someone scanning for an unpatched one.
remove_action('wp_head', 'wp_generator');
// Elementor prints its own (version and features), unless its setting says not to.
add_filter('pre_option_elementor_meta_generator_tag', static fn (): string => '1');

// Shortlinks, adjacent-post links, RSD and WLW: more addresses for pages that already have one.
remove_action('wp_head', 'wp_shortlink_wp_head');
remove_action('template_redirect', 'wp_shortlink_header', 11);
remove_action('wp_head', 'adjacent_posts_rel_link_wp_head', 10);
remove_action('wp_head', 'rsd_link');
remove_action('wp_head', 'wlwmanifest_link');

// Emoji: a stylesheet and a script to replace characters every current system draws.
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('admin_print_scripts', 'print_emoji_detection_script');
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('admin_print_styles', 'print_emoji_styles');
add_filter('emoji_svg_url', '__return_false');

// The block editor's front-end styles: this is not a block theme, and no public page
// renders a block. They would be a second set of resets under a stylesheet that already
// declares everything.
add_action('wp_enqueue_scripts', static function (): void {
    wp_dequeue_style('wp-block-library');
    wp_dequeue_style('wp-block-library-theme');
    wp_dequeue_style('global-styles');
    wp_dequeue_style('classic-theme-styles');
    // Polylang's switcher styles: the header draws its own switcher from pll_the_languages
    // (raw), so these are two render-blocking requests for markup no page prints.
    wp_dequeue_style('pll-language-switcher');
    wp_dequeue_style('pll-navigation-language-switcher');
}, 100);

/*
 * jQuery at the end of the page, with the scripts that use it (Elementor's, all printed
 * there). In the head it blocks the first paint for nothing above the fold. WordPress puts
 * it back in the head by itself if a head script ever depends on it. Not in Elementor's
 * editor preview, which loads its own way.
 */
add_action('wp_enqueue_scripts', static function (): void {
    if (is_admin() || is_customize_preview() || isset($_GET['elementor-preview'])) { // phpcs:ignore WordPress.Security.NonceVerification
        return;
    }
    foreach (['jquery', 'jquery-core', 'jquery-migrate'] as $handle) {
        wp_scripts()->add_data($handle, 'group', 1);
    }
}, 100);

/*
 * Author archives: a site with one author has no list of authors to show, and
 * /author/admin/ would only tell a scanner the login name. Sent home, permanently.
 */
add_action('template_redirect', static function (): void {
    if (is_author()) {
        wp_safe_redirect(home_url('/'), 301);
        exit;
    }
});

/*
 * Tag and date archives: the blog is sorted by category (its chips), and nothing on the site
 * links to a tag or a month. Left alone they are pages WordPress makes up — no heading, the
 * home's description, in the index. Sent to the blog in their language, permanently; a tag
 * stays a word an article carries. Their feeds are left as they are.
 */
add_action('template_redirect', static function (): void {
    if ((is_tag() || is_date()) && !is_feed()) {
        wp_safe_redirect(function_exists('frascella_blog_url') ? frascella_blog_url() : home_url('/'), 301);
        exit;
    }
});
