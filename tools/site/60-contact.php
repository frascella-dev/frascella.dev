<?php

/**
 * The contact area: Agenda's form `contatti`, the Contatti page around it, and the privacy
 * notice the form links to.
 *
 * - The form (tools/agenda/contatti.json) is published again only while it is still what
 *   this script last published: once the owner edits it in Agenda's builder, it is his.
 *   Publishing the same schema twice makes no new version.
 * - Who is told of a new request is not set here: the plugin sends it to the facts' email
 *   (wp-content/plugins/frascella/inc/agenda.php).
 * - The notice (tools/privacy.html) is written from what the code does
 *   (.claude/skills/privacy-notice): its numbers are read from the published form, so the
 *   two cannot disagree. It is written again while the page still holds what this script
 *   last wrote, or with `rebuild`; a notice edited in WordPress is left alone.
 */

defined('ABSPATH') || exit;

$pages = (array) ($GLOBALS['frascella_seed_pages'] ?? []);
$contatti = (int) ($pages['contatti'] ?? 0);
$privacy = (int) ($pages['privacy'] ?? 0);

/* The form ------------------------------------------------------------------------------------ */

if (!function_exists('agenda_import_form') && is_file(WP_PLUGIN_DIR . '/agenda/agenda.php')) {
    $activated = activate_plugin('agenda/agenda.php');
    WP_CLI::log(is_wp_error($activated) ? '! Agenda: ' . $activated->get_error_message() : '✓ Agenda active');
}

$form = null;
if (function_exists('agenda_import_form') && $contatti > 0) {
    $schema = (array) json_decode((string) file_get_contents(dirname(__DIR__) . '/agenda/contatti.json'), true);
    $form = agenda_get_form((string) $schema['key']);
    $ours = (string) get_option('frascella_contact_form', '');
    $current = $form ? (string) wp_json_encode($form['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : '';
    if (!$form || $current === $ours) {
        $done = agenda_import_form($schema, ['page_id' => $contatti, 'status' => 'active']);
        if (is_wp_error($done)) {
            WP_CLI::warning('contact form: ' . implode(' ', $done->get_error_messages()));
        } else {
            $form = agenda_get_form((int) $done);
            $published = (string) wp_json_encode($form['schema'], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            update_option('frascella_contact_form', $published, false);
            WP_CLI::log($published === $current ? '· contact form already published' : "✓ contact form (version {$form['version']})");
        }
    } else {
        WP_CLI::log('· contact form edited in Agenda: left alone');
    }
} elseif (!function_exists('agenda_import_form')) {
    WP_CLI::warning('Agenda is not installed: the Contatti page has no form.');
}

/* The Contatti page ------------------------------------------------------------------------- */

frascella_seed_layout($contatti, [
    ['page-head', [
        'title' => 'Scrivimi due <u>righe</u>',
        'lede' => 'Raccontami il progetto: ti rispondo entro un giorno lavorativo con qualche domanda precisa e, se ci siamo, con una proposta chiara.',
    ]],
    ['contact', []],
], $rebuild);

/* The privacy notice ------------------------------------------------------------------------ */

if ($privacy > 0) {
    // The page head's title: the doodled word every page head has.
    if (get_post_meta($privacy, '_frascella_title', true) === '') {
        update_post_meta($privacy, '_frascella_title', 'Informativa <u>privacy</u>');
    }

    // The form's own numbers, as published; Agenda's defaults when it is not there.
    $settings = function_exists('agenda_option') ? (array) agenda_option() : [];
    $published = (array) ($form['schema'] ?? []);
    $retention = (int) ($published['retention']['days'] ?? $settings['retention_days'] ?? 365);
    $filled = strtr((string) file_get_contents(dirname(__DIR__) . '/privacy.html'), [
        '{{updated}}' => mb_strtolower(wp_date('j F Y')),
        '{{retention}}' => $retention > 0 ? sprintf('%d giorni', $retention) : 'fino alla cancellazione da parte del titolare',
        '{{cooldown}}' => (string) (int) ($published['spam']['contact_cooldown_minutes'] ?? 15),
        '{{per_hour}}' => (string) (int) ($published['spam']['rate']['per_hour'] ?? 5),
        '{{draft_hours}}' => (string) (int) ($published['draft']['ttl_hours'] ?? $settings['draft_hours'] ?? 24),
        '{{pll_cookie}}' => defined('PLL_COOKIE') ? (string) PLL_COOKIE : 'pll_language',
    ]);
    // What the running plugins do, for the blocks that depend on it.
    $copy = false;
    foreach (function_exists('agenda_get_notifications') ? agenda_get_notifications('request_created') : [] as $n) {
        $copy = $copy || ((string) $n['recipient'] === 'customer' && !empty($n['active']));
    }
    $flags = [
        // Polylang remembers the language in a cookie unless PLL_COOKIE is false.
        'pll' => function_exists('pll_current_language') && (!defined('PLL_COOKIE') || PLL_COOKIE !== false),
        'copy' => $copy,
    ];
    $filled = (string) preg_replace_callback(
        '#<!--if:(!?)(\w+)-->(.*?)<!--/if-->#s',
        static fn (array $m): string => (bool) ($flags[$m[2]] ?? false) !== ($m[1] === '!') ? $m[3] : '',
        $filled,
    );
    // Only the body: the comment at the top of the file is for whoever edits it.
    $filled = trim((string) preg_replace('/^\s*<!--.*?-->\s*/s', '', $filled));
    $filled = (string) preg_replace("/\n{3,}/", "\n\n", $filled);

    $page = get_post($privacy);
    $written = (string) get_option('frascella_privacy_written', '');
    $now = $page instanceof WP_Post ? trim((string) $page->post_content) : '';
    $same = static fn (string $a, string $b): bool => preg_replace('/<p class="fd-note">.*?<\/p>/', '', $a) === preg_replace('/<p class="fd-note">.*?<\/p>/', '', $b);
    if ($now !== '' && $same($now, $filled)) {
        WP_CLI::log('· privacy notice up to date');
    } elseif ($rebuild || $now === '' || $now === $written) {
        wp_update_post(['ID' => $privacy, 'post_content' => $filled]);
        // What WordPress stored (its filters may tidy the markup), to recognise it next time.
        update_option('frascella_privacy_written', trim((string) get_post_field('post_content', $privacy)), false);
        WP_CLI::log('✓ privacy notice written from tools/privacy.html');
    } else {
        WP_CLI::log('· privacy notice edited in WordPress: left alone (rebuild writes it again)');
    }
}
