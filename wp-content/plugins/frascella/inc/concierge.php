<?php

/**
 * Concierge (the MCP server): what an AI assistant must know to write a project here.
 *
 * Concierge's tools already create and edit any post type in the REST API, and accept a
 * plugin's private field when it is registered with `show_in_rest` (inc/progetti.php,
 * inc/seo.php): so a project is written with its ordinary tools — content_create,
 * content_update, media_upload, translation_create. What they cannot know is this site's
 * shape: which field is what, in which format, and that the text turns a card into a case
 * study. That goes into the instructions every MCP client receives, and into a project
 * read with content_get.
 *
 * Only filters: with Concierge off, nothing here runs.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

add_filter('concierge_instructions', static function (string $text): string {
    $lines = [
        '',
        'Projects on this site (post type "progetto": the Lavori page, the cards on the Home, the case studies):',
        '- A project is a card. It becomes a case study (its own page, /lavori/<slug>/, in search results) only when its content is not empty: the content is the case study\'s text, in block markup. Leave it empty for a card that links to the live site.',
        '- title: the project\'s name. excerpt: the sentence under it (<u>a word</u> underlines it). featured_image: the card\'s screenshot. terms {"tipologia": [...]}: its kind (Siti web, Prodotti, App). menu_order: its place in the lists, the same in every language.',
        '- Its other facts are fields "_frascella_<name>" in meta. content_get with include ["meta"] shows them, and "frascella_fields" explains each one: its format, and whether it is the same in every language. Lists are one item per line; results are "value | label"; gallery lines are an attachment id (or a [ placeholder ]), optionally after "address in the bar |"; cover is an attachment id; video is attachment ids separated by commas, WebM first. Upload pictures and videos with media_upload first.',
        '- Write the Italian project first (language "it"), then translation_create for "en" with its English title, excerpt, slug and content, then content_update its text fields in English. The fields that are the same in every language (status, url, year, stack, cover, video, ground) follow by themselves.',
        '- _frascella_seo_title is the phrase before "| frascella.dev"; _frascella_description is 120 to 160 characters.',
        '- Never invent a client, a number or a result: a missing one is a visible [placeholder].',
        '- The person can also do all of this in the admin, frascella.dev → Lavori.',
        '',
        'Articles (post type "post") and pages:',
        '- Search results show "<_frascella_seo_title> | frascella.dev", cut at about 60 characters: give every article a _frascella_seo_title of at most 44 characters, the words people search for first (without it the full title is used, and a long one is cut). _frascella_description: 120 to 160 characters.',
        '- An article\'s featured image is its cover and the picture it shares with (LinkedIn, WhatsApp): a landscape picture at least 1200 wide. Pictures in the text load after it.',
        '- Every picture needs its alt text in every language: media_alt_languages writes them all (media_update only the Italian). The English page of an article shows the English alt of the same picture.',
    ];

    return $text . "\n" . implode("\n", $lines);
});

/**
 * A project read with content_get: every field of the project, with what it is for and
 * its format, so an assistant writes it right the first time.
 *
 * @param array<string, mixed> $out
 * @param list<string>         $include
 * @return array<string, mixed>
 */
add_filter('concierge_post_full', static function (array $out, WP_Post $post, array $include = []): array {
    if ($post->post_type !== 'progetto' || !function_exists('frascella_project_fields')) {
        return $out;
    }
    $fields = [];
    foreach (frascella_project_fields() as $name => $field) {
        $fields['_frascella_' . $name] = [
            'help' => frascella_project_field_help($name),
            'same_in_every_language' => !empty($field['sync']),
        ];
    }
    $out['frascella_fields'] = $fields;
    $out['frascella_case_study'] = trim(wp_strip_all_tags((string) $post->post_content)) !== '';

    return $out;
}, 10, 3);

/**
 * One tool of this site's own: an image's alt text in every language. Concierge's
 * media_update writes the media library's alt, the main language's; the others are this
 * plugin's fields on the picture (inc/media.php), which Concierge's tools do not reach.
 */
add_filter('concierge_tools', static function (array $tools): array {
    if (!class_exists('\Concierge\Abilities\Tool') || !function_exists('frascella_set_attachment_alt')) {
        return $tools;
    }
    $languages = array_values(array_unique([frascella_media_main_language(), ...frascella_media_languages()]));
    $tool = \Concierge\Abilities\Tool::define('media', 'media-alt-languages', [
        'label' => 'Alt text in every language',
        'description' => sprintf(
            'Sets a picture\'s alt text in each language of this site (%s): {"id": 12, "alt": {"%s": "…"}}. What the picture shows, for someone who cannot see it. media_update writes only the main language (%s); this writes any. An empty text removes that language\'s.',
            implode(', ', $languages),
            implode('": "…", "', $languages),
            frascella_media_main_language()
        ),
        'scope' => 'media:write',
        'idempotent' => true,
        'capability' => 'upload_files',
        'input' => [
            'id' => ['type' => 'integer', 'minimum' => 1, 'description' => 'The picture\'s media id.'],
            'alt' => ['type' => 'object', 'description' => 'Language code → alt text.', 'additionalProperties' => ['type' => 'string']],
        ],
        'required' => ['id', 'alt'],
        'execute' => static function (array $in): array|WP_Error {
            $id = (int) $in['id'];
            if (!wp_attachment_is_image($id)) {
                return new WP_Error('not_an_image', 'There is no picture with that id.', ['status' => 404]);
            }
            if (!current_user_can('edit_post', $id)) {
                return new WP_Error('forbidden', 'Your account cannot change this picture.', ['status' => 403]);
            }
            $skipped = [];
            foreach ((array) $in['alt'] as $lang => $alt) {
                if (!frascella_set_attachment_alt($id, sanitize_key((string) $lang), (string) $alt)) {
                    $skipped[] = (string) $lang;
                }
            }

            return array_filter(['id' => $id, 'alt' => frascella_attachment_alts($id), 'unknown_languages' => $skipped]);
        },
    ]);
    $tools[$tool->ability] = $tool;

    return $tools;
});
