<?php

/**
 * The pages that show a state instead of a document (design: States): what the site says
 * when there is nothing to show, or nothing it may show — in its own shell, header and
 * footer, with a drawn scene and four ways out, never WordPress's grey box.
 *
 *   404                         404.php → template-parts/not-found.php
 *   401, 403                    «Eh, volevi»            ┐ wp_die() on the front end, through
 *   410, an expired WP link     «Questo link non vale»  │ the `wp_die_handler` filter below,
 *   429                         «Piano, un attimo»      │ with the status it was given
 *   anything else (500)         «Qualcosa si è inceppato» ┘
 *   Agenda's private link that opens nothing, or tried too often: agenda/manage.php
 *   a page with a password: its form, in the same frame (template_redirect below)
 *
 * Every state keeps its status code, is noindex and has no closing band. Maintenance and a
 * database that does not answer happen while WordPress is away: standalone/state.php,
 * behind the drop-ins wp-content/maintenance.php and wp-content/db-error.php.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * The states: each one's scene (assets/img/ill-<scene>.svg) and where its words are.
 *
 * @return array<string, array{scene: string, words: string}>
 */
function frascella_states(): array
{
    return [
        'notfound' => ['scene' => '404', 'words' => 'notFound'],
        'forbidden' => ['scene' => '403', 'words' => 'states.forbidden'],
        'gone' => ['scene' => '410', 'words' => 'states.gone'],
        'limited' => ['scene' => '403', 'words' => 'states.limited'],
        'error' => ['scene' => '500', 'words' => 'states.error'],
        // The door and the rope, without the finger: whoever has the password is welcome.
        'locked' => ['scene' => 'riservato', 'words' => 'states.locked'],
    ];
}

/**
 * The state this request shows, once one is set (kind, status, detail, tab); null on a
 * page that is a document. The 404 sets none: WordPress already knows it (is_404()).
 *
 * @param array{kind: string, status: int, detail: string, tab: string}|null $set
 * @return array{kind: string, status: int, detail: string, tab: string}|null
 */
function frascella_state(?array $set = null): ?array
{
    static $state = null;
    if ($set !== null) {
        $state = $set;
    }

    return $state;
}

/** Which state a status (and WordPress's message) is. */
function frascella_state_kind(int $status, string $message = ''): string
{
    // WordPress's expired nonce answers 403, but what the reader holds is a stale link,
    // not a closed door.
    $expired = wp_strip_all_tags(__('The link you followed has expired.')); // phpcs:ignore WordPress.WP.I18n.MissingArgDomain -- WordPress's own sentence, to recognise it.
    if ($message !== '' && $expired !== '' && str_contains($message, $expired)) {
        return 'gone';
    }

    return match ($status) {
        404 => 'notfound',
        401, 403 => 'forbidden',
        410 => 'gone',
        429 => 'limited',
        default => 'error',
    };
}

/**
 * A state as the whole page: its status, the header, the state, the footer. The caller
 * exits after it.
 *
 * @param string $detail WordPress's own message, shown small under an error
 */
function frascella_state_page(string $kind, int $status, string $detail = ''): void
{
    $states = frascella_states();
    $kind = isset($states[$kind]) ? $kind : 'error';
    $words = $states[$kind]['words'];
    frascella_state([
        'kind' => $kind,
        'status' => $status,
        'detail' => $detail,
        'tab' => frascella_plain(frascella_s("$words.tab") ?: frascella_s("$words.crumb")),
    ]);
    // Nobody's document: no «Parliamone» band (the ways out are the way on).
    $GLOBALS['frascella_no_cta'] = true;
    if (!headers_sent()) {
        status_header($status);
        nocache_headers();
        header('Content-Type: text/html; charset=' . get_option('blog_charset'));
        header('X-Robots-Tag: noindex, nofollow');
    }

    get_header();
    echo '<main id="contenuto">';
    get_template_part('template-parts/state', null, ['kind' => $kind]);
    echo '</main>';
    get_footer();
}

add_filter('frascella_noindex', static fn (bool $noindex): bool => $noindex || frascella_state() !== null);

// The tab says the state: «Eh, volevi. | frascella.dev», «Pagina non trovata | …».
add_filter('document_title_parts', static function (array $parts): array {
    $state = frascella_state();
    $tab = $state !== null ? $state['tab'] : (is_404() ? frascella_s('notFound.crumb') : '');
    // The whole set: on the front page's address (a wp_die() there) WordPress would give
    // the tagline instead of the brand.
    return $tab !== '' ? ['title' => $tab, 'site' => frascella_s('meta.brand', (string) get_bloginfo('name'))] : $parts;
}, 20);

/**
 * Whether a wp_die() is one the site draws: a page someone is reading, on the front end.
 * The dashboard, the login screen, AJAX, REST, XML-RPC, feeds, cron and WP-CLI keep
 * WordPress's own answers (whoever called them reads them as such); so does a stop that
 * comes after the page has started printing, where a second document cannot begin.
 */
function frascella_state_takes_over(): bool
{
    return !is_admin()
        && !wp_doing_ajax()
        && !wp_doing_cron()
        && !wp_is_json_request()
        && !wp_is_xml_request()
        && !(defined('REST_REQUEST') && REST_REQUEST)
        && !(defined('XMLRPC_REQUEST') && XMLRPC_REQUEST)
        && !(defined('WP_CLI') && WP_CLI)
        && !(isset($GLOBALS['wp_query']) && is_feed())
        && ($GLOBALS['pagenow'] ?? '') !== 'wp-login.php'
        && !headers_sent();
}

add_filter('wp_die_handler', static fn ($handler) => frascella_state_takes_over() ? 'frascella_die' : $handler);

/**
 * wp_die(), drawn: the message's status picks the state; the message itself is shown only
 * under a generic error, where it is the one useful line (a 403's «Sorry, you are not
 * allowed…» is what the title already says, better).
 *
 * @param string|WP_Error $message
 * @param string|int      $title
 * @param array|int       $args
 */
function frascella_die($message, $title = '', $args = []): void
{
    static $busy = false;
    $args = is_array($args) ? $args : ['response' => (int) $args];
    if ($busy || headers_sent()) {
        // A stop inside the state itself: WordPress's box, rather than a loop.
        _default_wp_die_handler($message, $title, $args);

        return;
    }
    $busy = true;

    $status = (int) ($args['response'] ?? 0);
    $text = '';
    if (is_wp_error($message)) {
        $data = $message->get_error_data();
        if ($status === 0 && is_array($data) && isset($data['status'])) {
            $status = (int) $data['status'];
        }
        $text = $message->get_error_message();
    } elseif (is_scalar($message)) {
        $text = (string) $message;
    }
    $status = $status >= 400 && $status < 600 ? $status : 500;
    $text = trim(preg_replace('/\s+/', ' ', wp_strip_all_tags($text)) ?? '');
    $kind = frascella_state_kind($status, $text);

    frascella_state_page($kind, $status, $kind === 'error' ? $text : '');
    if ($args['exit'] ?? true) {
        exit;
    }
}

/*
 * A page with a password: the state's frame with the form, instead of the page without its
 * content (an Elementor page would lose its H1 with it). Noindex, like every state.
 */
add_action('template_redirect', static function (): void {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- which view this is; nothing is changed.
    if (!is_singular() || !post_password_required() || isset($_GET['elementor-preview'])) {
        return;
    }
    frascella_state_page('locked', 200);
    exit;
}, 20);

/*
 * Local only: any state on demand, for the tests and the screenshots.
 *   ?frascella_state=403        (401, 404, 410, 429, 500…) a real wp_die() with that status
 *   ?frascella_state=locked     the password form
 *   ?frascella_state=maintenance, =database   the standalone pages (503)
 */
add_action('template_redirect', static function (): void {
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- a local test switch; nothing is changed.
    if (wp_get_environment_type() !== 'local' || !isset($_GET['frascella_state'])) {
        return;
    }
    // phpcs:ignore WordPress.Security.NonceVerification.Recommended -- as above.
    $which = sanitize_key(wp_unslash((string) $_GET['frascella_state']));
    if (in_array($which, ['maintenance', 'database'], true)) {
        $frascella_standalone = $which;
        require FRASCELLA_THEME_DIR . '/standalone/state.php';
        exit;
    }
    if ($which === 'locked') {
        frascella_state_page('locked', 200);
        exit;
    }
    $code = (int) $which;
    wp_die(esc_html(sprintf('Forced %d, for the tests (local only).', $code)), '', ['response' => $code >= 400 && $code < 600 ? $code : 500]);
}, 1);
