<?php

/**
 * The projects: a post type, its fields and its kinds (design: SiteLavori, SiteProgetto,
 * ProjectCard).
 *
 * Data, so it lives in the plugin: a change of theme keeps every project. The theme reads
 * it through frascella_project() and draws it (template-parts/works.php, single-progetto.php).
 *
 * - **Singles at `/lavori/<slug>/`, no archive.** `/lavori/` is a page, laid out in
 *   Elementor with the `works` widget, so its words and its order are the editor's.
 * - **A project is a case study only when it has a text.** With none it is a card that
 *   links out to the site, or says it is on its way: the theme keeps such a single out of
 *   the index (inc/area-works.php).
 * - **Fields in post meta**, sanitised by kind, a text that is a list one item per line;
 *   edited in the panel (frascella.dev → Lavori) and, registered in the REST API, by an
 *   assistant through Concierge (inc/concierge.php).
 * - **Kinds (`tipologia`)** are the filters of the Lavori page: Siti web, Prodotti, App.
 *   They have no page of their own (`public => false`): a list of three projects is not a
 *   document anybody searches for.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * The fields, by name; each is stored as `_frascella_<name>`.
 *
 *   type   text · url · area (a sentence) · lines (one item per line) · choice (one of
 *          `options`, the first is the default)
 *   sync   true when the value is the same in every language (Polylang copies it)
 *
 * @return array<string, array{label: string, type: string, sync?: bool, options?: list<string>, help?: string}>
 */
function frascella_project_fields(): array
{
    return [
        'kind' => ['label' => __('One line under the name («Sito web e SEO locale — Sevenink Tattoo Studio, Taranto»)', 'frascella'), 'type' => 'text'],
        'status' => ['label' => __('Status', 'frascella'), 'type' => 'choice', 'options' => ['online', 'wip'], 'sync' => true, 'help' => __('online: the pulsing dot · wip: the empty one.', 'frascella')],
        'status_label' => ['label' => __('Status, as it reads («Online», «In sviluppo», «In lavorazione»; empty: the site’s word for the status)', 'frascella'), 'type' => 'text'],
        'url' => ['label' => __('Address of the live site or product', 'frascella'), 'type' => 'url', 'sync' => true],
        'tags' => ['label' => __('Tags, separated by commas («Design, Sviluppo, SEO locale»)', 'frascella'), 'type' => 'text'],
        'client' => ['label' => __('Client («Sevenink Tattoo Studio, Taranto»)', 'frascella'), 'type' => 'text'],
        'year' => ['label' => __('Year', 'frascella'), 'type' => 'text', 'sync' => true],
        'role' => ['label' => __('Role («Design, sviluppo, SEO tecnico»)', 'frascella'), 'type' => 'text'],
        'stack' => ['label' => __('Stack («WordPress · Elementor»)', 'frascella'), 'type' => 'text', 'sync' => true],
        'callout' => ['label' => __('«In una riga»: the project in one sentence, beside the text', 'frascella'), 'type' => 'area'],
        'done' => ['label' => __('What I did: one item per line (each gets a check)', 'frascella'), 'type' => 'lines'],
        'results' => ['label' => __('Results: one per line, «value | label» («[+00%] | clic da Google, primi tre mesi»)', 'frascella'), 'type' => 'lines', 'help' => __('A value still in [square brackets] is a placeholder: the page says the data is still to come.', 'frascella')],
        'gallery' => ['label' => __('Gallery: one picture per line, an attachment ID or a [ placeholder ], optionally after «address in the bar |»', 'frascella'), 'type' => 'lines', 'help' => __('A line without an address is drawn without the browser bar (a phone).', 'frascella')],
        'cover' => ['label' => __('Cover of the case study: an attachment ID (empty: the featured image)', 'frascella'), 'type' => 'text', 'sync' => true, 'help' => __('A wide picture of the home (16:7, the frame on a screen); on a phone the featured image takes its place.', 'frascella')],
        'video' => ['label' => __('Loop on the cover: video attachment IDs, separated by commas (WebM first, then MP4)', 'frascella'), 'type' => 'text', 'sync' => true, 'help' => __('Silent, a few seconds, at the cover’s shape: it plays only while on screen, never with reduced motion or Save-Data; the cover is its poster.', 'frascella')],
        'ground' => ['label' => __('Card on the Home: ground', 'frascella'), 'type' => 'choice', 'options' => ['', 'sand', 'ink', 'ultra'], 'sync' => true, 'help' => __('Empty: by order (Sand, Ink, Ultramarine).', 'frascella')],
        'bar' => ['label' => __('Address in the screenshot’s bar (empty: the site’s domain, or the name)', 'frascella'), 'type' => 'text'],
        'shot' => ['label' => __('While there is no featured image: what it will show («[ Fotogramma del video ]»)', 'frascella'), 'type' => 'text'],
        'coming' => ['label' => __('With no case study yet: the note in its place (empty: «Progetto in arrivo»)', 'frascella'), 'type' => 'text'],
    ];
}

/** A field's value, cleaned for its kind. */
function frascella_project_sanitize(string $name, mixed $value): string
{
    $field = frascella_project_fields()[$name] ?? ['type' => 'text'];
    $value = is_scalar($value) ? (string) $value : '';

    switch ($field['type']) {
        case 'url':
            return esc_url_raw(trim($value), ['http', 'https']);
        case 'choice':
            $options = $field['options'] ?? [''];

            return in_array($value, $options, true) ? $value : (string) $options[0];
        case 'area':
            return sanitize_textarea_field($value);
        case 'lines':
            $lines = array_map('trim', explode("\n", sanitize_textarea_field($value)));

            return implode("\n", array_values(array_filter($lines, static fn (string $l): bool => $l !== '')));
        default:
            $value = sanitize_text_field($value);
            if ($name === 'tags') {
                $value = implode(', ', array_values(array_filter(array_map('trim', explode(',', $value)), static fn (string $t): bool => $t !== '')));
            }

            return $value;
    }
}

add_action('init', static function (): void {
    register_post_type('progetto', [
        'labels' => [
            'name' => __('Projects', 'frascella'),
            'singular_name' => __('Project', 'frascella'),
            'add_new_item' => __('Add project', 'frascella'),
            'edit_item' => __('Edit project', 'frascella'),
            'all_items' => __('All projects', 'frascella'),
            'menu_name' => __('Projects', 'frascella'),
        ],
        'public' => true,
        // /lavori/ is a page (its words and layout are the editor's), so no archive here.
        'has_archive' => false,
        'rewrite' => ['slug' => 'lavori', 'with_front' => false],
        // In the panel's menu (frascella.dev → Lavori), not one of its own.
        'show_in_menu' => false,
        'show_in_rest' => true,
        // The order of the cards and of the grid: Page Attributes → Order.
        'supports' => ['title', 'editor', 'excerpt', 'thumbnail', 'page-attributes'],
    ]);

    register_taxonomy('tipologia', ['progetto'], [
        'labels' => [
            'name' => __('Kinds', 'frascella'),
            'singular_name' => __('Kind', 'frascella'),
            'add_new_item' => __('Add kind', 'frascella'),
        ],
        'public' => false,
        'show_ui' => true,
        'show_in_rest' => true,
        'show_admin_column' => true,
        'hierarchical' => true,
        'rewrite' => false,
    ]);

    foreach (frascella_project_fields() as $name => $field) {
        $schema = ['type' => 'string', 'description' => frascella_project_field_help($name)];
        if ($field['type'] === 'choice') {
            $schema['enum'] = $field['options'] ?? [''];
        }
        register_post_meta('progetto', '_frascella_' . $name, [
            'type' => 'string',
            'single' => true,
            // In the REST API, so the panel, Concierge's MCP tools (which accept a plugin's
            // private field only when it is registered this way) and the block editor can
            // read and write it, for whoever may edit that project.
            'show_in_rest' => ['schema' => $schema],
            // Every write is cleaned: the panel's, an MCP tool's and a seed's alike.
            'sanitize_callback' => static fn (mixed $value): string => frascella_project_sanitize($name, $value),
            'auth_callback' => static fn (bool $allowed, string $key, int $id): bool => current_user_can('edit_post', $id),
        ]);
    }
});

/** A field explained in one sentence: its label, its format and what it is for. */
function frascella_project_field_help(string $name): string
{
    $field = frascella_project_fields()[$name] ?? null;
    if ($field === null) {
        return '';
    }
    $help = $field['label'] . (empty($field['help']) ? '' : ' ' . $field['help']);
    if ($field['type'] === 'choice') {
        $help .= ' ' . sprintf(__('One of: %s.', 'frascella'), implode(', ', array_map(static fn (string $o): string => $o === '' ? '(empty)' : $o, $field['options'] ?? [''])));
    }
    if (!empty($field['sync'])) {
        $help .= ' ' . __('The same in every language: a change is copied to the translations.', 'frascella');
    }

    return $help;
}

/** @return list<string> the meta keys whose value is the same in every language */
function frascella_project_sync_keys(): array
{
    $keys = [];
    foreach (frascella_project_fields() as $name => $field) {
        if (!empty($field['sync'])) {
            $keys[] = '_frascella_' . $name;
        }
    }

    return $keys;
}

/**
 * A field that is the same in every language (an address, a year, the cover), changed on
 * one project, changes on its translations too — however it was written: the panel, an
 * MCP tool, WP-CLI. Polylang's own synchronisation of custom fields stays off: it would
 * reach every post type, and this is the projects' rule only.
 */
function frascella_project_sync_meta(int $id, string $key): void
{
    static $running = false;
    if ($running || get_post_type($id) !== 'progetto' || !in_array($key, frascella_project_sync_keys(), true) || !function_exists('pll_get_post_translations')) {
        return;
    }
    $running = true;
    $exists = metadata_exists('post', $id, $key);
    $value = (string) get_post_meta($id, $key, true);
    foreach (array_map('intval', (array) pll_get_post_translations($id)) as $other) {
        if ($other === $id || $other <= 0) {
            continue;
        }
        if (!$exists) {
            delete_post_meta($other, $key);
        } elseif ((string) get_post_meta($other, $key, true) !== $value || !metadata_exists('post', $other, $key)) {
            update_post_meta($other, $key, wp_slash($value));
        }
    }
    $running = false;
}
foreach (['added_post_meta', 'updated_post_meta', 'deleted_post_meta'] as $frascella_hook) {
    add_action($frascella_hook, static function (mixed $metaId, int $id, string $key): void {
        frascella_project_sync_meta($id, $key);
    }, 10, 3);
}
unset($frascella_hook);

add_filter('frascella_translatable_post_types', static fn (array $types): array => [...$types, 'progetto']);
add_filter('frascella_translatable_taxonomies', static fn (array $taxonomies): array => [...$taxonomies, 'tipologia']);

/**
 * A new translation starts from the original's fields; when Polylang keeps translations in
 * sync, only the fields that are the same in every language (an address, a year) follow.
 */
add_filter('pll_copy_post_metas', static function (array $keys, bool $sync, int $from): array {
    if (get_post_type($from) !== 'progetto') {
        return $keys;
    }
    foreach (frascella_project_fields() as $name => $field) {
        if (!$sync || !empty($field['sync'])) {
            $keys[] = '_frascella_' . $name;
        }
    }

    return array_values(array_unique($keys));
}, 10, 3);

/*
 * The project's fields are edited in the panel (frascella.dev → Lavori, inc/admin-app.php)
 * or by an assistant through Concierge: the block editor keeps the case study's text, the
 * excerpt, the picture and the kinds, and a box that leads to the rest.
 */
add_action('add_meta_boxes_progetto', static function (): void {
    add_meta_box('frascella-project', __('Project', 'frascella'), static function (WP_Post $post): void {
        $main = function_exists('frascella_project_main') ? frascella_project_main((int) $post->ID) : (int) $post->ID;
        printf(
            '<p>%1$s</p><p><a class="button" href="%2$s">%3$s</a></p>',
            esc_html__('The text here is the case study: with none, the project is a card only. Its other facts (client, year, results, gallery, cover, video…) and its place in the lists are in the panel.', 'frascella'),
            esc_url(admin_url('admin.php?page=frascella#progetto-' . $main)),
            esc_html__('Open in frascella.dev → Lavori', 'frascella')
        );
    }, 'progetto', 'side', 'high');
});

/**
 * A project, read: its fields parsed into what a template prints. Empty fields are empty
 * strings or lists; the theme decides what an empty one says.
 *
 * @return array{id: int, name: string, link: string, case: bool, excerpt: string, image: int, site: string, host: string,
 *               status: string, status_label: string, kind: string, tags: list<string>, client: string, year: string,
 *               role: string, stack: string, callout: string, done: list<string>, results: list<array{value: string, label: string}>,
 *               gallery: list<array{bar: string, image: int, placeholder: string}>, cover: int, video: list<int>, ground: string, bar: string, shot: string,
 *               coming: string, kinds: list<array{slug: string, name: string}>}
 */
function frascella_project(int|WP_Post $post): array
{
    $post = get_post($post);
    $id = $post instanceof WP_Post ? (int) $post->ID : 0;
    $meta = static fn (string $name): string => $id > 0 ? trim((string) get_post_meta($id, '_frascella_' . $name, true)) : '';
    $lines = static fn (string $name): array => array_values(array_filter(array_map('trim', explode("\n", $meta($name))), static fn (string $l): bool => $l !== ''));

    $results = [];
    foreach ($lines('results') as $line) {
        [$value, $label] = array_map('trim', explode('|', $line, 2)) + ['', ''];
        $results[] = ['value' => $value, 'label' => $label];
    }
    $gallery = [];
    foreach ($lines('gallery') as $line) {
        [$bar, $what] = str_contains($line, '|') ? array_map('trim', explode('|', $line, 2)) : ['', $line];
        $image = ctype_digit($what) ? (int) $what : 0;
        $gallery[] = ['bar' => $bar, 'image' => $image, 'placeholder' => $image > 0 ? '' : $what];
    }
    $kinds = [];
    $terms = $id > 0 ? get_the_terms($id, 'tipologia') : false;
    foreach (is_array($terms) ? $terms : [] as $term) {
        $kinds[] = ['slug' => (string) $term->slug, 'name' => (string) $term->name];
    }
    $site = $meta('url');
    $status = $meta('status');
    $tags = $meta('tags');

    return [
        'id' => $id,
        'name' => $post instanceof WP_Post ? (string) get_the_title($post) : '',
        'link' => $id > 0 ? (string) get_permalink($id) : '',
        // A case study is a project with something to read.
        'case' => $post instanceof WP_Post && trim(wp_strip_all_tags((string) $post->post_content)) !== '',
        'excerpt' => $post instanceof WP_Post ? trim((string) $post->post_excerpt) : '',
        'image' => $id > 0 ? (int) get_post_thumbnail_id($id) : 0,
        'site' => $site,
        'host' => $site !== '' ? (string) preg_replace('/^www\./', '', (string) wp_parse_url($site, PHP_URL_HOST)) : '',
        'status' => in_array($status, ['online', 'wip'], true) ? $status : 'online',
        'status_label' => $meta('status_label'),
        'kind' => $meta('kind'),
        'tags' => $tags === '' ? [] : array_map('trim', explode(',', $tags)),
        'client' => $meta('client'),
        'year' => $meta('year'),
        'role' => $meta('role'),
        'stack' => $meta('stack'),
        'callout' => $meta('callout'),
        'done' => $lines('done'),
        'results' => $results,
        'gallery' => $gallery,
        'cover' => ctype_digit($meta('cover')) ? (int) $meta('cover') : 0,
        'video' => array_values(array_filter(array_map('intval', explode(',', $meta('video'))))),
        'ground' => $meta('ground'),
        'bar' => $meta('bar'),
        'shot' => $meta('shot'),
        'coming' => $meta('coming'),
        'kinds' => $kinds,
    ];
}

/**
 * The projects in their order (Page Attributes → Order), in the reader's language.
 *
 * @return list<WP_Post>
 */
function frascella_projects(int $count = 0): array
{
    $args = [
        'post_type' => 'progetto',
        'post_status' => 'publish',
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'numberposts' => $count > 0 ? $count : -1,
        'suppress_filters' => false,
    ];
    // Polylang filters by the page's language on the front end; in Elementor's editor the
    // request is an admin one, so the language is the document's.
    if (function_exists('pll_current_language') && function_exists('frascella_elementor_locale') && is_admin()) {
        $lang = frascella_elementor_locale();
        if ($lang !== '') {
            $args['lang'] = $lang;
        }
    }

    return array_values(array_filter(get_posts($args), static fn ($p): bool => $p instanceof WP_Post));
}
