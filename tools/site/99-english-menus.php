<?php

/**
 * The English menus, one per position (Polylang's «nav_menus»): the Italian menu's items,
 * each sent to its English page, the typed titles through 70-english.php's dictionary.
 *
 * Last of all, so the English pages any part creates (70-english.php, the service pages'
 * own English part) are there to link to. Kept in step with the Italian menu: when the
 * items it should have differ from the ones it has (an Italian item added, a page
 * translated since), it is filled again. An item whose page has no English copy is left out.
 */

defined('ABSPATH') || exit;

if (!function_exists('pll_get_post') || !PLL()->model->get_language('en')) {
    return;
}

// 70-english.php's translator (the same run); without it, the typed titles stay as they are.
$menu_en = isset($en) && is_callable($en) ? $en : static fn (string $text): string => $text;
$menu_url = isset($en_url) && is_callable($en_url) ? $en_url : static fn (string $url): string => $url;

$locations = (array) get_theme_mod('nav_menu_locations', []);
$options = (array) get_option('polylang', []);
$theme = get_stylesheet();
foreach (['primary' => 'Main', 'services' => 'Services'] as $location => $name) {
    $from = (int) ($options['nav_menus'][$theme][$location]['it'] ?? $locations[$location] ?? 0);
    if ($from <= 0) {
        continue;
    }
    $want = [];
    foreach (wp_get_nav_menu_items($from) ?: [] as $item) {
        $object = $item->type === 'post_type' ? (int) (pll_get_post((int) $item->object_id, 'en') ?: 0) : (int) $item->object_id;
        if ($item->type === 'post_type' && $object <= 0) {
            continue;
        }
        // A typed title is translated; an empty one is the English page's own.
        $own = (string) get_post_field('post_title', (int) $item->ID);
        $want[] = [
            'menu-item-object-id' => $object,
            'menu-item-object' => (string) $item->object,
            'menu-item-type' => (string) $item->type,
            'menu-item-title' => $own !== '' ? $menu_en($own, "menu {$location}") : '',
            'menu-item-url' => $item->type === 'custom' ? $menu_url((string) $item->url) : '',
        ];
    }

    $menu = wp_get_nav_menu_object($name);
    $id = $menu ? (int) $menu->term_id : (int) wp_create_nav_menu($name);
    $have = array_map(static fn (WP_Post $item): array => [
        'menu-item-object-id' => (int) $item->object_id,
        'menu-item-object' => (string) $item->object,
        'menu-item-type' => (string) $item->type,
        'menu-item-title' => (string) get_post_field('post_title', (int) $item->ID),
        'menu-item-url' => $item->type === 'custom' ? (string) $item->url : '',
    ], wp_get_nav_menu_items($id) ?: []);
    if ($have !== $want) {
        foreach (wp_get_nav_menu_items($id) ?: [] as $item) {
            wp_delete_post((int) $item->ID, true);
        }
        foreach ($want as $position => $item) {
            wp_update_nav_menu_item($id, 0, $item + ['menu-item-position' => $position + 1, 'menu-item-status' => 'publish']);
        }
        WP_CLI::log("✓ English menu «{$name}»");
    }
    $options['nav_menus'][$theme][$location] = ['it' => $from, 'en' => $id];
}
update_option('polylang', $options);
