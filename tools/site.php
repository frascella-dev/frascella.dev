<?php

/**
 * The frascella.dev site, from the design «Emanuele Frascella • Brand Identity» (page «Sito
 * web») and its design system: the facts, the pages and their layouts, the menus, the
 * projects, the blog's categories, the questions (Chiaro) and the contact form (Agenda).
 *
 *   bin/wp eval-file /var/www/html/tools/site.php [rebuild] [demo]
 *
 * Idempotent: what is already there is left alone; the pages are laid out again only with
 * `rebuild`. Each kind of content is a file in tools/site/, in name order.
 *
 * The blog ships empty: the owner writes its articles. `demo` adds the design's article
 * and five placeholders (tools/site/50-blog.php), marked `_frascella_demo`, for the tests
 * (tests/e2e/run.mjs adds them, runs every suite and deletes them again).
 */

if (!defined('ABSPATH')) {
    exit(1);
}

$rebuild = in_array('rebuild', (array) ($args ?? []), true);
$demo = in_array('demo', (array) ($args ?? []), true);

/** A page by path, created when missing. */
function frascella_seed_page(string $title, string $slug, int $parent = 0, string $excerpt = ''): int
{
    $path = $parent > 0 ? get_page_uri($parent) . '/' . $slug : $slug;
    $page = get_page_by_path($path);
    if ($page instanceof WP_Post) {
        return $page->ID;
    }

    return (int) wp_insert_post([
        'post_type' => 'page',
        'post_status' => 'publish',
        'post_title' => $title,
        'post_name' => $slug,
        'post_parent' => $parent,
        'post_excerpt' => $excerpt,
    ]);
}

/**
 * A page's Elementor layout: each section one top-level container (transparent: the
 * plugin's assets/elementor.css), holding the widgets given.
 *
 * @param list<array{0: string, 1: array<string, mixed>}|array{container: array<string, mixed>, widgets: list<array{0: string, 1: array<string, mixed>}>}> $sections
 */
function frascella_seed_layout(int $id, array $sections, bool $rebuild): void
{
    if ($id <= 0 || (!$rebuild && get_post_meta($id, '_elementor_edit_mode', true) === 'builder')) {
        return;
    }
    $uid = static fn (): string => substr(md5(uniqid('', true)), 0, 7);
    // A repeater's rows each need Elementor's own `_id`: its stylesheet generator reads it
    // for every row and warns on every page view without it.
    $rows = static function (array $settings) use ($uid): array {
        foreach ($settings as $key => $value) {
            if (is_array($value) && array_is_list($value) && $value !== [] && is_array($value[0])) {
                $settings[$key] = array_map(static fn (array $row): array => $row + ['_id' => $uid()], $value);
            }
        }

        return $settings;
    };
    $widget = static fn (string $type, array $settings): array => [
        'id' => $uid(),
        'elType' => 'widget',
        // Elementor's own widgets are named `el:heading`, `el:text-editor`; the plugin's by key.
        'widgetType' => str_starts_with($type, 'el:') ? substr($type, 3) : 'frascella-' . $type,
        'settings' => $rows($settings),
        'elements' => [],
    ];
    $data = [];
    foreach ($sections as $section) {
        if (isset($section['widgets'])) {
            $data[] = [
                'id' => $uid(),
                'elType' => 'container',
                'settings' => array_merge(['content_width' => 'full'], (array) ($section['container'] ?? [])),
                'elements' => array_map(static fn (array $w): array => $widget($w[0], $w[1]), $section['widgets']),
            ];
        } else {
            $data[] = [
                'id' => $uid(),
                'elType' => 'container',
                'settings' => ['content_width' => 'full'],
                'elements' => [$widget($section[0], $section[1])],
            ];
        }
    }
    update_post_meta($id, '_elementor_edit_mode', 'builder');
    update_post_meta($id, '_elementor_template_type', 'wp-page');
    update_post_meta($id, '_wp_page_template', 'default');
    update_post_meta($id, '_elementor_data', wp_slash((string) wp_json_encode($data)));
    if (defined('ELEMENTOR_VERSION')) {
        update_post_meta($id, '_elementor_version', ELEMENTOR_VERSION);
    }
    // Elementor regenerates its CSS for the page on the next visit.
    delete_post_meta($id, '_elementor_css');
}

foreach (glob(__DIR__ . '/site/*.php') ?: [] as $file) {
    require $file;
}

if (class_exists('\Elementor\Plugin')) {
    \Elementor\Plugin::$instance->files_manager->clear_cache();
}
flush_rewrite_rules();
WP_CLI::success('frascella.dev: done.');
