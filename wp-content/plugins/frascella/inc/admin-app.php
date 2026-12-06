<?php

/**
 * The panel.
 *
 *   frascella.dev
 *     Lavori   the projects: their order, every language's words, the case study's facts,
 *              the pictures and the loop
 *     Dati     the business's facts (inc/facts.php), once Settings → frascella.dev
 *
 * Each item is a WordPress page holding the same React app (`build/admin.js`, source in
 * `src/`), told which view to show by `data-view` — the same shape and the same look as
 * Agenda, Chiaro, Postino and Sevenink. Its data is `frascella/v1/admin` (inc/admin-rest.php).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** @return array<string, array{0: string, 1: string, 2: string}> page slug => [view, capability, label] */
function frascella_admin_views(): array
{
    return [
        'frascella' => ['lavori', 'edit_posts', __('Lavori', 'frascella')],
        'frascella-dati' => ['dati', 'manage_options', __('Dati', 'frascella')],
    ];
}

add_action('admin_menu', static function (): void {
    $render = static function (): void {
        $page = sanitize_key(wp_unslash((string) ($_GET['page'] ?? ''))); // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which menu page is open; nothing is changed.
        printf('<div class="wrap banco-wrap frs-wrap"><div id="frs-app" data-view="%s"></div></div>', esc_attr(frascella_admin_views()[$page][0] ?? 'lavori'));
    };
    $svg = (string) file_get_contents(FRASCELLA_DIR . 'assets/menu-icon.svg'); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- our own icon.
    $hooks = [add_menu_page(__('frascella.dev', 'frascella'), __('frascella.dev', 'frascella'), 'edit_posts', 'frascella', $render, 'data:image/svg+xml;base64,' . base64_encode($svg), 3)];
    foreach (frascella_admin_views() as $slug => [$view, $cap, $label]) {
        $hooks[] = add_submenu_page('frascella', $label, $label, $cap, $slug, $render);
    }
    foreach (array_filter($hooks) as $hook) {
        add_action("load-$hook", 'frascella_admin_assets');
    }
});

// The old addresses, to the panel: Settings → frascella.dev, and the list of projects. On
// `admin_menu`, because WordPress refuses an unknown page before `admin_init` runs.
add_action('admin_menu', static function (): void {
    global $pagenow;
    $page = isset($_GET['page']) ? sanitize_key(wp_unslash((string) $_GET['page'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a redirect, nothing is changed.
    if ($pagenow === 'options-general.php' && $page === 'frascella') {
        wp_safe_redirect(admin_url('admin.php?page=frascella-dati'));
        exit;
    }
    $type = isset($_GET['post_type']) ? sanitize_key(wp_unslash((string) $_GET['post_type'])) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- as above.
    if ($pagenow === 'edit.php' && $type === 'progetto') {
        wp_safe_redirect(admin_url('admin.php?page=frascella'));
        exit;
    }
}, 0);

// A project's editor and the kinds belong to Lavori in the menu.
add_filter('parent_file', static function (string $parent): string {
    $screen = get_current_screen();

    return $screen && ($screen->post_type === 'progetto' || $screen->taxonomy === 'tipologia') ? 'frascella' : $parent;
});
add_filter('submenu_file', static function (?string $file): ?string {
    $screen = get_current_screen();

    return $screen && ($screen->post_type === 'progetto' || $screen->taxonomy === 'tipologia') ? 'frascella' : $file;
});

function frascella_admin_assets(): void
{
    add_action('admin_enqueue_scripts', static function (): void {
        $asset = FRASCELLA_DIR . 'build/admin.asset.php';
        if (!is_file($asset)) {
            return;
        }
        $meta = require $asset;
        wp_enqueue_script('frascella-admin', FRASCELLA_URL . 'build/admin.js', $meta['dependencies'], $meta['version'], true);
        wp_enqueue_style('frascella-admin', FRASCELLA_URL . 'build/admin.css', ['wp-components'], $meta['version']);
        wp_enqueue_media();

        $pages = [];
        foreach (frascella_admin_views() as $slug => [$view, $cap]) {
            if (current_user_can($cap)) {
                $pages[$view] = admin_url("admin.php?page=$slug");
            }
        }
        wp_add_inline_script('frascella-admin', 'window.frsAdmin = ' . wp_json_encode([
            'site' => wp_specialchars_decode((string) get_bloginfo('name'), ENT_QUOTES),
            'pages' => $pages,
            'icon' => FRASCELLA_URL . 'assets/icon.svg',
            'home' => home_url('/'),
            'languages' => frascella_admin_languages(),
            'concierge' => defined('CONCIERGE_VERSION') || class_exists('Concierge\\Plugin'),
        ]) . ';', 'before');
    });
    add_filter('admin_body_class', static fn (string $classes): string => "$classes banco-screen frs-screen");
}
