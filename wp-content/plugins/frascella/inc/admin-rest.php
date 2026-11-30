<?php

/**
 * `frascella/v1/admin`: the API behind the frascella.dev panel (inc/admin-app.php). Every
 * route declares its capability — `manage_options` for the business's facts, `edit_posts`
 * for the projects, and `edit_post` on the project a route touches — and `wp.apiFetch`
 * sends the nonce.
 *
 *   GET/POST   facts                    the business's facts (inc/facts.php)
 *   GET        projects                 one page of projects in the main language, in their
 *                                       order: ?search (name), page, per_page
 *   POST       projects                 a new project, a draft in the main language: {title}
 *   GET        projects/{id}            one project: what every language shares, and each
 *                                       language's words
 *   PATCH      projects/{id}            the same shape, only the keys that changed; a language
 *                                       with a name and no translation yet gets one; `alts`,
 *                                       {picture id: {language: text}}, the pictures' alt text
 *   DELETE     projects/{id}            to the trash, in every language
 *   POST       projects/{id}/place      {position}: its place in the lists (1 is first), in
 *                                       every language; only the projects that moved are written
 *
 * A project's fields are the ones registered in inc/progetti.php, written through
 * update_post_meta, so they are cleaned there and the fields shared by every language follow
 * to the translations by themselves (frascella_project_sync_meta()).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

add_action('rest_api_init', static function (): void {
    $ns = 'frascella/v1';
    $manage = static fn (): bool => current_user_can('manage_options');
    $edit = static fn (): bool => current_user_can('edit_posts');
    $editOne = static fn (WP_REST_Request $req): bool => current_user_can('edit_post', (int) $req['id']);

    register_rest_route($ns, '/admin/facts', [
        ['methods' => 'GET', 'callback' => 'frascella_rest_facts', 'permission_callback' => $manage],
        ['methods' => 'POST', 'callback' => 'frascella_rest_facts_save', 'permission_callback' => $manage],
    ]);
    register_rest_route($ns, '/admin/projects', [
        ['methods' => 'GET', 'callback' => 'frascella_rest_projects', 'permission_callback' => $edit],
        ['methods' => 'POST', 'callback' => 'frascella_rest_project_create', 'permission_callback' => static fn (): bool => current_user_can(get_post_type_object('progetto')?->cap->create_posts ?? 'edit_posts')],
    ]);
    register_rest_route($ns, '/admin/projects/(?P<id>\d+)', [
        ['methods' => 'GET', 'callback' => 'frascella_rest_project_get', 'permission_callback' => $editOne],
        ['methods' => 'PATCH', 'callback' => 'frascella_rest_project_patch', 'permission_callback' => $editOne],
        ['methods' => 'DELETE', 'callback' => 'frascella_rest_project_delete', 'permission_callback' => static fn (WP_REST_Request $req): bool => current_user_can('delete_post', (int) $req['id'])],
    ]);
    register_rest_route($ns, '/admin/projects/(?P<id>\d+)/place', [
        'methods' => 'POST',
        'callback' => 'frascella_rest_project_place',
        'permission_callback' => $editOne,
    ]);
});

function frascella_rest_error(string $message, int $status = 400): WP_REST_Response
{
    return new WP_REST_Response(['message' => $message], $status);
}

/** The languages the site speaks, the main one first. @return list<string> */
function frascella_admin_languages(): array
{
    if (!function_exists('pll_languages_list') || !function_exists('pll_default_language')) {
        return ['it'];
    }
    $main = (string) pll_default_language('slug');
    $list = array_values(array_map('strval', (array) pll_languages_list(['fields' => 'slug'])));
    usort($list, static fn (string $a, string $b): int => ($b === $main) <=> ($a === $main));

    return $list ?: ['it'];
}

/** A title or a term's name as typed, not as HTML (`&amp;` back to `&`). */
function frascella_admin_plain(string $text): string
{
    return html_entity_decode($text, ENT_QUOTES | ENT_HTML5, 'UTF-8');
}

/** An attachment as the panel shows it: a picture's thumbnail, a video's file name. */
function frascella_rest_media(int $id): ?array
{
    if ($id <= 0 || get_post_type($id) !== 'attachment') {
        return null;
    }
    $mime = (string) get_post_mime_type($id);
    $image = wp_attachment_is_image($id) ? wp_get_attachment_image_src($id, 'medium') : false;
    $meta = wp_get_attachment_metadata($id);

    return [
        'id' => $id,
        'url' => $image ? (string) $image[0] : (string) wp_get_attachment_url($id),
        'mime' => $mime,
        'name' => wp_basename((string) get_attached_file($id)),
        'width' => (int) ($meta['width'] ?? 0),
        'height' => (int) ($meta['height'] ?? 0),
        // A picture's alt text in every language (inc/media.php); a video has none.
        'alt' => $image && function_exists('frascella_attachment_alts') ? frascella_attachment_alts($id) : null,
    ];
}

/* The facts ----------------------------------------------------------------------------- */

function frascella_rest_facts(): WP_REST_Response
{
    $stored = get_option(FRASCELLA_OPTION_FACTS, []);
    $stored = is_array($stored) ? $stored : [];
    $facts = [];
    foreach (array_keys(frascella_fact_fields()) as $key) {
        $facts[$key] = (string) ($stored[$key] ?? '');
    }

    return new WP_REST_Response([
        'facts' => $facts,
        'site' => wp_specialchars_decode((string) get_bloginfo('name'), ENT_QUOTES),
    ]);
}

function frascella_rest_facts_save(WP_REST_Request $req): WP_REST_Response
{
    $in = (array) $req->get_json_params();
    if (!isset($in['facts']) || !is_array($in['facts'])) {
        return frascella_rest_error(__('Nothing to save.', 'frascella'));
    }
    update_option(FRASCELLA_OPTION_FACTS, frascella_facts_sanitize($in['facts']));

    return frascella_rest_facts();
}

/* The projects ------------------------------------------------------------------------ */

/** @return array<string, int> each language's post of a project, the given one included */
function frascella_project_posts(int $id): array
{
    $posts = function_exists('pll_get_post_translations') ? array_map('intval', (array) pll_get_post_translations($id)) : [];
    $lang = function_exists('pll_get_post_language') ? (string) pll_get_post_language($id) : '';
    if ($posts === []) {
        $posts[$lang !== '' ? $lang : frascella_admin_languages()[0]] = $id;
    }

    return array_filter($posts, static fn (int $p): bool => $p > 0 && get_post_type($p) === 'progetto');
}

/** A project's post in the main language: the one the panel lists and addresses. */
function frascella_project_main(int $id): int
{
    $main = frascella_admin_languages()[0];

    return frascella_project_posts($id)[$main] ?? $id;
}

/**
 * The projects in the main language, in their order (the order of the lists on the site).
 *
 * @return list<int>
 */
function frascella_project_order(): array
{
    $args = [
        'post_type' => 'progetto',
        'post_status' => ['publish', 'draft', 'pending', 'future', 'private'],
        'orderby' => ['menu_order' => 'ASC', 'date' => 'DESC'],
        'numberposts' => -1,
        'fields' => 'ids',
        'suppress_filters' => false,
    ];
    if (function_exists('pll_default_language')) {
        $args['lang'] = (string) pll_default_language('slug');
    }

    return array_map('intval', get_posts($args));
}

/** @return list<array{id: int, names: array<string, string>}> the kinds, each with its name in every language */
function frascella_rest_kinds(): array
{
    $main = frascella_admin_languages()[0];
    $terms = get_terms(['taxonomy' => 'tipologia', 'hide_empty' => false, 'lang' => function_exists('pll_default_language') ? $main : '']);
    $out = [];
    foreach (is_array($terms) ? $terms : [] as $term) {
        $names = [];
        foreach (frascella_admin_languages() as $lang) {
            $other = function_exists('pll_get_term') ? (int) pll_get_term($term->term_id, $lang) : ($lang === $main ? $term->term_id : 0);
            $names[$lang] = $other > 0 ? frascella_admin_plain((string) get_term_field('name', $other, 'tipologia')) : '';
        }
        $out[] = ['id' => (int) $term->term_id, 'names' => $names];
    }

    return $out;
}

/** A project as a row of the list. */
function frascella_rest_project_row(int $id, int $position): array
{
    $post = get_post($id);
    $p = frascella_project($id);
    $languages = [];
    foreach (frascella_admin_languages() as $lang) {
        $one = frascella_project_posts($id)[$lang] ?? 0;
        $languages[$lang] = $one > 0 ? ['id' => $one, 'status' => (string) get_post_status($one), 'case' => frascella_project($one)['case']] : null;
    }

    return [
        'id' => $id,
        'title' => frascella_admin_plain((string) get_the_title($id)),
        'status' => (string) $post?->post_status,
        'position' => $position,
        'kind' => $p['kind'],
        'image' => frascella_rest_media($p['image']),
        'case' => $p['case'],
        'site' => $p['site'],
        'live' => $p['status'],
        'languages' => $languages,
        'link' => $post?->post_status === 'publish' ? (string) get_permalink($id) : '',
    ];
}

function frascella_rest_projects(WP_REST_Request $req): WP_REST_Response
{
    $order = frascella_project_order();
    $search = trim(sanitize_text_field((string) $req->get_param('search')));
    $rows = [];
    foreach ($order as $i => $id) {
        if ($search === '' || mb_stripos(frascella_admin_plain((string) get_the_title($id)), $search) !== false) {
            $rows[] = [$id, $i + 1];
        }
    }
    $perPage = max(1, min(100, (int) ($req->get_param('per_page') ?: 50)));
    $pages = max(1, (int) ceil(count($rows) / $perPage));
    $page = max(1, min($pages, (int) ($req->get_param('page') ?: 1)));

    return new WP_REST_Response([
        'items' => array_map(static fn (array $r): array => frascella_rest_project_row($r[0], $r[1]), array_slice($rows, ($page - 1) * $perPage, $perPage)),
        'total' => count($rows),
        'all' => count($order),
        'page' => $page,
        'pages' => $pages,
        'languages' => frascella_admin_languages(),
    ]);
}

/** The words of one language's post: its own fields, and its search engine lines. */
function frascella_rest_project_words(int $id): array
{
    $post = get_post($id);
    $p = frascella_project($id);
    $fields = [];
    foreach (frascella_project_fields() as $name => $field) {
        if (empty($field['sync'])) {
            $fields[$name] = (string) get_post_meta($id, '_frascella_' . $name, true);
        }
    }
    // The lists as the panel edits them: one row per item.
    $fields['done'] = $p['done'];
    $fields['results'] = $p['results'];
    $fields['gallery'] = array_map(static fn (array $g): array => ['bar' => $g['bar'], 'image' => frascella_rest_media($g['image']), 'placeholder' => $g['placeholder']], $p['gallery']);

    return [
        'id' => $id,
        'title' => frascella_admin_plain((string) $post?->post_title),
        'excerpt' => (string) $post?->post_excerpt,
        'slug' => (string) $post?->post_name,
        'status' => (string) $post?->post_status,
        'case' => $p['case'],
        'words' => count(preg_split('/\s+/u', trim(wp_strip_all_tags((string) $post?->post_content)), -1, PREG_SPLIT_NO_EMPTY) ?: []),
        'link' => (string) get_permalink($id),
        'edit' => (string) get_edit_post_link($id, 'raw'),
        'fields' => $fields,
        'seo' => [
            'title' => (string) get_post_meta($id, '_frascella_seo_title', true),
            'description' => (string) get_post_meta($id, '_frascella_description', true),
        ],
    ];
}

function frascella_rest_project(int $id): array
{
    $posts = frascella_project_posts($id);
    $p = frascella_project($id);
    $shared = [];
    foreach (frascella_project_fields() as $name => $field) {
        if (!empty($field['sync']) && !in_array($name, ['cover', 'video'], true)) {
            $shared[$name] = (string) get_post_meta($id, '_frascella_' . $name, true);
        }
    }
    $languages = [];
    foreach (frascella_admin_languages() as $lang) {
        $languages[$lang] = isset($posts[$lang]) ? frascella_rest_project_words($posts[$lang]) : null;
    }
    $kinds = wp_get_object_terms($id, 'tipologia', ['fields' => 'ids']);
    $order = frascella_project_order();
    $at = array_search($id, $order, true);

    return [
        'id' => $id,
        'status' => (string) get_post_status($id),
        'position' => $at === false ? 0 : $at + 1,
        'total' => count($order),
        'image' => frascella_rest_media($p['image']),
        'cover' => frascella_rest_media($p['cover']),
        'video' => array_values(array_filter(array_map('frascella_rest_media', $p['video']))),
        'shared' => $shared,
        'kinds' => is_array($kinds) ? array_map('intval', $kinds) : [],
        'languages' => $languages,
    ];
}

function frascella_rest_project_get(WP_REST_Request $req): WP_REST_Response
{
    $id = (int) $req['id'];
    if (get_post_type($id) !== 'progetto') {
        return frascella_rest_error(__('Project not found.', 'frascella'), 404);
    }
    $id = frascella_project_main($id);

    return new WP_REST_Response([
        'project' => frascella_rest_project($id),
        'languages' => frascella_admin_languages(),
        'kinds' => frascella_rest_kinds(),
        'kindsUrl' => admin_url('edit-tags.php?taxonomy=tipologia&post_type=progetto'),
    ]);
}

function frascella_rest_project_create(WP_REST_Request $req): WP_REST_Response
{
    $in = (array) $req->get_json_params();
    $title = sanitize_text_field((string) ($in['title'] ?? ''));
    if ($title === '') {
        return frascella_rest_error(__('A project needs a name.', 'frascella'));
    }
    $order = frascella_project_order();
    $last = $order === [] ? 0 : (int) get_post_field('menu_order', end($order));
    $id = wp_insert_post(['post_type' => 'progetto', 'post_status' => 'draft', 'post_title' => $title, 'menu_order' => $last + 1], true);
    if (is_wp_error($id)) {
        return frascella_rest_error($id->get_error_message(), 500);
    }
    if (function_exists('pll_set_post_language')) {
        pll_set_post_language($id, frascella_admin_languages()[0]);
    }

    return new WP_REST_Response(frascella_rest_project_row($id, count($order) + 1), 201);
}

/** A project's post in another language, a draft linked to it, with what every language shares. */
function frascella_project_translation(int $main, string $lang, string $title): int
{
    if (!function_exists('pll_set_post_language') || !function_exists('pll_save_post_translations')) {
        return 0;
    }
    $source = get_post($main);
    if (!$source instanceof WP_Post) {
        return 0;
    }
    $id = wp_insert_post([
        'post_type' => 'progetto',
        'post_status' => 'draft',
        'post_title' => $title,
        'menu_order' => (int) $source->menu_order,
    ], true);
    if (is_wp_error($id)) {
        return 0;
    }
    pll_set_post_language($id, $lang);
    pll_save_post_translations(frascella_project_posts($main) + [$lang => $id]);
    foreach (frascella_project_sync_keys() as $key) {
        if (metadata_exists('post', $main, $key)) {
            update_post_meta($id, $key, wp_slash((string) get_post_meta($main, $key, true)));
        }
    }
    $thumb = (int) get_post_thumbnail_id($main);
    if ($thumb > 0) {
        set_post_thumbnail($id, $thumb);
    }
    frascella_project_set_kinds($id, array_map('intval', (array) wp_get_object_terms($main, 'tipologia', ['fields' => 'ids'])));

    return (int) $id;
}

/** The kinds, given in the main language: each post gets them in its own language. @param list<int> $kinds */
function frascella_project_set_kinds(int $id, array $kinds): void
{
    $lang = function_exists('pll_get_post_language') ? (string) pll_get_post_language($id) : '';
    $terms = [];
    foreach ($kinds as $kind) {
        $term = $lang !== '' && function_exists('pll_get_term') ? (int) pll_get_term($kind, $lang) : $kind;
        if ($term > 0 && get_term($term, 'tipologia') instanceof WP_Term) {
            $terms[] = $term;
        }
    }
    wp_set_object_terms($id, $terms, 'tipologia');
}

/** One field's value from the panel, in the shape the field stores. */
function frascella_project_field_value(string $name, mixed $value): string
{
    return match ($name) {
        'done' => implode("\n", array_map(static fn ($l): string => trim((string) $l), is_array($value) ? $value : [])),
        'results' => implode("\n", array_map(
            static fn ($r): string => trim(str_replace('|', '/', (string) ($r['value'] ?? ''))) . ' | ' . trim((string) ($r['label'] ?? '')),
            array_filter(is_array($value) ? $value : [], static fn ($r): bool => is_array($r) && trim((string) ($r['value'] ?? '') . ($r['label'] ?? '')) !== '')
        )),
        'gallery' => implode("\n", array_filter(array_map(static function ($g): string {
            if (!is_array($g)) {
                return '';
            }
            $image = (int) ($g['image'] ?? 0);
            $image = $image > 0 && wp_attachment_is_image($image) ? $image : 0;
            $what = $image > 0 ? (string) $image : trim(str_replace('|', '/', (string) ($g['placeholder'] ?? '')));
            $bar = trim(str_replace('|', '/', (string) ($g['bar'] ?? '')));

            return $what === '' ? '' : ($bar !== '' ? "$bar | $what" : $what);
        }, is_array($value) ? $value : []))),
        default => is_scalar($value) ? (string) $value : '',
    };
}

/** A field written, or taken away when it is empty. */
function frascella_project_write(int $id, string $key, string $value): void
{
    if ($value === '') {
        delete_post_meta($id, $key);
    } else {
        update_post_meta($id, $key, wp_slash($value));
    }
}

function frascella_rest_project_patch(WP_REST_Request $req): WP_REST_Response
{
    $id = (int) $req['id'];
    if (get_post_type($id) !== 'progetto') {
        return frascella_rest_error(__('Project not found.', 'frascella'), 404);
    }
    $id = frascella_project_main($id);
    $in = (array) $req->get_json_params();
    $fields = frascella_project_fields();

    // What every language shares: the fields, the pictures, the kinds, the status.
    foreach ((array) ($in['shared'] ?? []) as $name => $value) {
        if (isset($fields[$name]) && !empty($fields[$name]['sync'])) {
            frascella_project_write($id, '_frascella_' . $name, frascella_project_sanitize($name, $value));
        }
    }
    if (array_key_exists('cover', $in)) {
        $cover = (int) $in['cover'];
        frascella_project_write($id, '_frascella_cover', $cover > 0 && wp_attachment_is_image($cover) ? (string) $cover : '');
    }
    if (array_key_exists('video', $in)) {
        $videos = array_values(array_filter(array_map('intval', (array) $in['video']), static fn (int $v): bool => $v > 0 && str_starts_with((string) get_post_mime_type($v), 'video/')));
        frascella_project_write($id, '_frascella_video', implode(',', $videos));
    }
    $posts = frascella_project_posts($id);

    // Each language's words. A language with a name and no post yet gets its translation.
    foreach ((array) ($in['languages'] ?? []) as $lang => $words) {
        $lang = sanitize_key((string) $lang);
        if (!in_array($lang, frascella_admin_languages(), true) || !is_array($words)) {
            continue;
        }
        $target = $posts[$lang] ?? 0;
        $title = sanitize_text_field((string) ($words['title'] ?? ''));
        if ($target === 0) {
            if ($title === '') {
                continue;
            }
            $target = frascella_project_translation($id, $lang, $title);
            if ($target === 0) {
                continue;
            }
            $posts[$lang] = $target;
        }
        if (!current_user_can('edit_post', $target)) {
            continue;
        }
        $update = ['ID' => $target];
        if ($title !== '') {
            $update['post_title'] = $title;
        }
        if (array_key_exists('excerpt', $words)) {
            // The excerpt may underline a word: <u> and nothing else.
            $update['post_excerpt'] = trim(wp_kses((string) $words['excerpt'], ['u' => []]));
        }
        if (array_key_exists('slug', $words) && trim((string) $words['slug']) !== '') {
            $update['post_name'] = sanitize_title((string) $words['slug']);
        }
        if (count($update) > 1) {
            wp_update_post(wp_slash($update));
        }
        foreach ((array) ($words['fields'] ?? []) as $name => $value) {
            if (isset($fields[$name]) && empty($fields[$name]['sync'])) {
                frascella_project_write($target, '_frascella_' . $name, frascella_project_sanitize($name, frascella_project_field_value($name, $value)));
            }
        }
        foreach (['title' => '_frascella_seo_title', 'description' => '_frascella_description'] as $field => $key) {
            if (isset($words['seo']) && is_array($words['seo']) && array_key_exists($field, $words['seo'])) {
                frascella_project_write($target, $key, sanitize_text_field((string) $words['seo'][$field]));
            }
        }
    }

    // The pictures' alt text, per language: on the picture, so the same everywhere it shows.
    foreach ((array) ($in['alts'] ?? []) as $picture => $alts) {
        $picture = (int) $picture;
        if ($picture > 0 && is_array($alts) && wp_attachment_is_image($picture) && current_user_can('edit_post', $picture)) {
            foreach ($alts as $lang => $alt) {
                frascella_set_attachment_alt($picture, sanitize_key((string) $lang), (string) $alt);
            }
        }
    }

    // Shared by every post of the project, the new translations included.
    if (array_key_exists('image', $in)) {
        $image = (int) $in['image'];
        foreach ($posts as $one) {
            $image > 0 && wp_attachment_is_image($image) ? set_post_thumbnail($one, $image) : delete_post_thumbnail($one);
        }
    }
    if (isset($in['kinds']) && is_array($in['kinds'])) {
        foreach ($posts as $one) {
            frascella_project_set_kinds($one, array_map('intval', $in['kinds']));
        }
    }
    if (isset($in['status']) && in_array($in['status'], ['publish', 'draft'], true)) {
        foreach ($posts as $one) {
            if (get_post_status($one) !== $in['status'] && current_user_can($in['status'] === 'publish' ? 'publish_post' : 'edit_post', $one)) {
                wp_update_post(['ID' => $one, 'post_status' => (string) $in['status']]);
            }
        }
    }

    return new WP_REST_Response(frascella_rest_project($id));
}

function frascella_rest_project_delete(WP_REST_Request $req): WP_REST_Response
{
    $id = (int) $req['id'];
    if (get_post_type($id) !== 'progetto') {
        return frascella_rest_error(__('Project not found.', 'frascella'), 404);
    }
    foreach (frascella_project_posts($id) as $one) {
        if (current_user_can('delete_post', $one)) {
            wp_trash_post($one);
        }
    }

    return new WP_REST_Response(['deleted' => true]);
}

/**
 * A project to a new place in the lists. The order is `menu_order`, 1 to n in the main
 * language and the same on every translation; only the projects whose place changed are
 * written.
 */
function frascella_rest_project_place(WP_REST_Request $req): WP_REST_Response
{
    $id = (int) $req['id'];
    if (get_post_type($id) !== 'progetto') {
        return frascella_rest_error(__('Project not found.', 'frascella'), 404);
    }
    $id = frascella_project_main($id);
    $order = frascella_project_order();
    $from = array_search($id, $order, true);
    if ($from === false) {
        return frascella_rest_error(__('Project not found.', 'frascella'), 404);
    }
    $to = max(1, min(count($order), (int) $req->get_param('position'))) - 1;
    array_splice($order, $from, 1);
    array_splice($order, $to, 0, [$id]);
    foreach ($order as $i => $one) {
        if ((int) get_post_field('menu_order', $one) === $i + 1) {
            continue;
        }
        foreach (frascella_project_posts($one) as $post) {
            if (current_user_can('edit_post', $post)) {
                wp_update_post(['ID' => $post, 'menu_order' => $i + 1]);
            }
        }
    }

    return new WP_REST_Response(['position' => $to + 1, 'total' => count($order)]);
}
