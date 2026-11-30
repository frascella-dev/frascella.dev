<?php

/**
 * The article's own data: the Chiaro group whose questions close it, and whether it is
 * written yet (a placeholder is shown in the grid and kept out of search engines). Data,
 * so it lives in the plugin; the theme reads it (inc/area-blog.php).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** @return array<string, string> meta key => label */
function frascella_article_fields(): array
{
    return [
        '_frascella_scrib' => __('Words of the title to underline (exactly as in the title, e.g. «sprecare budget»)', 'frascella'),
        '_frascella_faq' => __('Questions at the end (a Chiaro group)', 'frascella'),
        '_frascella_placeholder' => __('Not written yet: shown in the grid, kept out of search engines', 'frascella'),
    ];
}

add_action('init', static function (): void {
    foreach (array_keys(frascella_article_fields()) as $key) {
        register_post_meta('post', $key, [
            'type' => 'string',
            'single' => true,
            'show_in_rest' => true,
            'sanitize_callback' => 'sanitize_text_field',
            'auth_callback' => static fn (): bool => current_user_can('edit_posts'),
        ]);
    }
});

add_action('add_meta_boxes_post', static function (): void {
    add_meta_box('frascella-article', __('Article', 'frascella'), static function (WP_Post $post): void {
        wp_nonce_field('frascella_article', 'frascella_article_nonce');
        $fields = frascella_article_fields();
        $value = static fn (string $key): string => (string) get_post_meta($post->ID, $key, true);

        printf('<p><label for="_frascella_scrib"><strong>%s</strong></label><br /><input class="widefat" type="text" id="_frascella_scrib" name="_frascella_scrib" value="%s" /></p>', esc_html($fields['_frascella_scrib']), esc_attr($value('_frascella_scrib')));

        $groups = function_exists('chiaro_groups') ? chiaro_groups() : [];
        printf('<p><label for="_frascella_faq"><strong>%s</strong></label><br />', esc_html($fields['_frascella_faq']));
        if ($groups !== []) {
            echo '<select class="widefat" id="_frascella_faq" name="_frascella_faq"><option value="">—</option>';
            foreach ($groups as $group) {
                $name = function_exists('chiaro_group_name') ? chiaro_group_name($group) : $group['slug'];
                printf('<option value="%1$s"%2$s>%3$s</option>', esc_attr($group['slug']), selected($value('_frascella_faq'), $group['slug'], false), esc_html($name . ' (' . $group['slug'] . ')'));
            }
            echo '</select></p>';
        } else {
            printf('<input class="widefat" type="text" id="_frascella_faq" name="_frascella_faq" value="%s" /></p>', esc_attr($value('_frascella_faq')));
        }

        printf('<p><label><input type="checkbox" name="_frascella_placeholder" value="1"%s /> %s</label></p>', checked($value('_frascella_placeholder') !== '', true, false), esc_html($fields['_frascella_placeholder']));
    }, 'post', 'side', 'default');
});

add_action('save_post_post', static function (int $id): void {
    if (!isset($_POST['frascella_article_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash((string) $_POST['frascella_article_nonce'])), 'frascella_article')) {
        return;
    }
    if (wp_is_post_autosave($id) || wp_is_post_revision($id) || !current_user_can('edit_post', $id)) {
        return;
    }
    foreach (array_keys(frascella_article_fields()) as $key) {
        $value = isset($_POST[$key]) ? sanitize_text_field(wp_unslash((string) $_POST[$key])) : '';
        $value === '' ? delete_post_meta($id, $key) : update_post_meta($id, $key, $value);
    }
});
