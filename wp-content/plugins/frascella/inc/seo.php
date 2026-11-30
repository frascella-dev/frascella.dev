<?php

/**
 * What a page says to search engines, typed per page: its title phrase and its
 * description, plus, on a service's landing page, the service and the place it serves.
 *
 * Data, so it lives in the plugin (a change of theme keeps it); the theme reads it in its
 * head (inc/head.php) and its structured data (inc/schema.php). Empty fields are absent:
 * the title falls back to the page's own, the description to its excerpt.
 *
 *   _frascella_seo_title    the phrase before «| frascella.dev» («Siti web su misura a Taranto»)
 *   _frascella_description  the meta description, 120–160 characters
 *   _frascella_service      on a landing page: the service it offers («Sviluppo di siti web»)
 *   _frascella_area         … and where («Taranto»; a region: «Puglia»)
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** @return array<string, array{label: string, rows: int, types: list<string>}> */
function frascella_seo_fields(): array
{
    return [
        '_frascella_seo_title' => ['label' => __('Title in search results (before «| frascella.dev»)', 'frascella'), 'rows' => 1, 'types' => ['page', 'post', 'progetto']],
        '_frascella_description' => ['label' => __('Description in search results (120–160 characters; empty: the excerpt)', 'frascella'), 'rows' => 3, 'types' => ['page', 'post', 'progetto']],
        '_frascella_service' => ['label' => __('Service this page offers (landing pages only, e.g. «Sviluppo di siti web»)', 'frascella'), 'rows' => 1, 'types' => ['page']],
        '_frascella_area' => ['label' => __('Where it is offered (a city or a region, e.g. «Taranto», «Puglia»)', 'frascella'), 'rows' => 1, 'types' => ['page']],
    ];
}

add_action('init', static function (): void {
    foreach (frascella_seo_fields() as $key => $field) {
        foreach ($field['types'] as $type) {
            register_post_meta($type, $key, [
                'type' => 'string',
                'single' => true,
                // In the REST API with what it is for: the block editor, the panel and an
                // assistant through Concierge's MCP tools (content_update → meta) write it.
                'show_in_rest' => ['schema' => ['type' => 'string', 'description' => $field['label']]],
                'sanitize_callback' => 'sanitize_text_field',
                'auth_callback' => static fn (bool $allowed, string $metaKey, int $id): bool => current_user_can('edit_post', $id),
            ]);
        }
    }
});

add_action('add_meta_boxes', static function (string $type): void {
    if (!in_array($type, ['page', 'post', 'progetto'], true)) {
        return;
    }
    add_meta_box('frascella-seo', __('Search engines', 'frascella'), static function (WP_Post $post): void {
        wp_nonce_field('frascella_seo', 'frascella_seo_nonce');
        foreach (frascella_seo_fields() as $key => $field) {
            if (!in_array($post->post_type, $field['types'], true)) {
                continue;
            }
            $value = (string) get_post_meta($post->ID, $key, true);
            printf('<p><label for="%1$s"><strong>%2$s</strong></label><br />', esc_attr($key), esc_html($field['label']));
            if ($field['rows'] > 1) {
                printf('<textarea class="widefat" rows="%3$d" id="%1$s" name="%1$s">%2$s</textarea></p>', esc_attr($key), esc_textarea($value), $field['rows']);
            } else {
                printf('<input class="widefat" type="text" id="%1$s" name="%1$s" value="%2$s" /></p>', esc_attr($key), esc_attr($value));
            }
        }
    }, $type, 'normal', 'low');
});

add_action('save_post', static function (int $id, WP_Post $post): void {
    if (!isset($_POST['frascella_seo_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['frascella_seo_nonce'])), 'frascella_seo')) {
        return;
    }
    if (wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_post', $id)) {
        return;
    }
    foreach (frascella_seo_fields() as $key => $field) {
        if (!in_array($post->post_type, $field['types'], true) || !isset($_POST[$key])) {
            continue;
        }
        $value = sanitize_text_field(wp_unslash((string) $_POST[$key]));
        $value === '' ? delete_post_meta($id, $key) : update_post_meta($id, $key, $value);
    }
}, 10, 2);
