<?php

/**
 * The contact area: the Contatti page (template-parts/contact.php, the Agenda form drawn in
 * agenda/forms/contatti/) and the privacy notice it links to — with every page of text drawn
 * like it (template-parts/page-body.php).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * The confirmation's address ends on the form's card (`#contatti`, the id done.php prints):
 * after the redirect the page opens on «Messaggio ricevuto», not on the page head above it,
 * with or without a script (a browser keeps the fragment of the address it is sent to).
 *
 * Only the confirmation's: a refusal answers at the step's own address, where the first
 * refused field (or the status) carries `autofocus` — and browsers skip autofocus on a page
 * whose address points at an element, so a fragment there would cost the focus.
 */
add_filter('agenda_step_url', static function (string $url, array $form, string $step): string {
    $key = (string) ($form['form_key'] ?? '');
    $done = defined('AGENDA_DONE') && $step === AGENDA_DONE;

    return $url === '' || $key !== 'contatti' || !$done || str_contains($url, '#') ? $url : $url . '#' . $key;
}, 10, 3);

/**
 * The confirmation is nobody's document: Agenda already says `noindex` for it, and the
 * theme's head is told too, so it prints no alternates for a page that is not indexed.
 */
add_filter('frascella_noindex', static function (bool $noindex): bool {
    return $noindex || (function_exists('agenda_current_step') && defined('AGENDA_DONE') && agenda_current_step() === AGENDA_DONE);
});

if (!function_exists('frascella_cookie_url')) {
    /**
     * The footer's «Cookie» link: the notice's own cookie section (tools/privacy.html,
     * `id="cookie"`). The site has no banner to reopen, so the list is the place.
     */
    function frascella_cookie_url(): string
    {
        $privacy = frascella_privacy_url();

        return $privacy === '' ? '' : $privacy . '#cookie';
    }
}

/* Pages of text ------------------------------------------------------------------------------ */

/**
 * A page not built in Elementor — the notice, and any page of text after it — reads as an
 * article (template-parts/page-body.php), so it gets the article's bundle: the table of
 * contents that follows the reading, and the progress bar where CSS cannot drive it.
 */
add_filter('frascella_entry', static function (string $entry): string {
    return $entry === '' && is_page() && !frascella_page_is_built((int) get_queried_object_id()) ? 'article' : $entry;
});

/**
 * A page of text, dressed for the reading layout, from whatever HTML it was written in: the
 * notice in every language (tools/privacy*.html) or a page typed in WordPress. Only the
 * markup changes, never a word — the notice must keep saying what the code does:
 * - the date line it opens with (`<p class="fd-note">`) moves to the page head;
 * - every H2 gets an id (its own, else one from its words) and a line in the table of contents;
 * - a table becomes the design's, in a focusable wrapper named after its caption or its
 *   section, each body cell labelled with its column so a phone can stack the rows;
 * - a list whose items open with a bold term («Dove:») reads as definitions (`.fd-defs`);
 * - a [placeholder] still to fill stays visible, marked (`.fd-todo`).
 *
 * @return array{html: string, toc: list<array{id: string, label: string}>, note: string}
 */
function frascella_text_body(): array
{
    $html = str_replace(']]>', ']]&gt;', (string) apply_filters('the_content', get_the_content()));

    $note = '';
    if (preg_match('#^\s*<p class="fd-note">(.*?)</p>\s*#s', $html, $m)) {
        // A meta line has no full stop: the words stay, the period goes.
        $note = rtrim(trim($m[1]), '.');
        $html = substr($html, strlen($m[0]));
    }

    // Ids the text already gives itself (`#cookie`, the footer's link) are never handed out again.
    preg_match_all('#\sid="([^"]+)"#', $html, $ids);
    $seen = array_fill_keys($ids[1], true);
    $toc = [];
    $out = '';
    // One section per H2, so a table knows the heading it sits under.
    foreach (preg_split('#(?=<h2\b)#', $html) ?: [] as $part) {
        $section = '';
        $part = (string) preg_replace_callback('#^<h2\b([^>]*)>(.*?)</h2>#s', static function (array $m) use (&$seen, &$toc, &$section): string {
            $section = trim(wp_strip_all_tags($m[2]));
            $attrs = $m[1];
            if (preg_match('#\sid="([^"]+)"#', $attrs, $own)) {
                $id = $own[1];
            } else {
                $base = sanitize_title(html_entity_decode($section, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ?: 'sezione';
                for ($id = $base, $n = 2; isset($seen[$id]); $n++) {
                    $id = "$base-$n";
                }
                $seen[$id] = true;
                $attrs = ' id="' . esc_attr($id) . '"' . $attrs;
            }
            $toc[] = ['id' => $id, 'label' => $section];

            return '<h2' . $attrs . '>' . $m[2] . '</h2>';
        }, $part, 1);
        $out .= frascella_text_tables($part, $section);
    }

    // A list of «Term: what it means» items, at least two of them.
    $out = (string) preg_replace_callback('#<ul>(.*?)</ul>#s', static function (array $m): string {
        return preg_match_all('#<li>\s*<strong>[^<]*:\s*</strong>#', $m[1]) >= 2 ? '<ul class="fd-defs">' . $m[1] . '</ul>' : $m[0];
    }, $out);

    // Placeholders in the text only: not inside a tag, nor in code.
    $parts = preg_split('#(<pre\b.*?</pre>|<code\b.*?</code>|<[^>]+>)#s', $out, -1, PREG_SPLIT_DELIM_CAPTURE) ?: [$out];
    foreach ($parts as $i => $text) {
        if ($i % 2 === 0) {
            $parts[$i] = (string) preg_replace('#\[([^\[\]<>]*\p{L}[^\[\]<>]*)\]#u', '<span class="fd-todo">[$1]</span>', $text);
        }
    }

    return ['html' => implode('', $parts), 'toc' => $toc, 'note' => $note];
}

/**
 * The tables of one section as the design's (`.fd-table` in `.fd-table-wrap`). The wrapper
 * scrolls sideways when it must, so it can take the focus and says what it holds; each body
 * cell carries its column's name (`data-label`), which a phone shows above it.
 */
function frascella_text_tables(string $html, string $section): string
{
    return (string) preg_replace_callback(
        '#(<div class="fd-table-wrap"[^>]*>\s*)?<table\b[^>]*>(.*?)</table>(?(1)\s*</div>)#s',
        static function (array $m) use ($section): string {
            $inner = $m[2];
            $caption = preg_match('#<caption[^>]*>(.*?)</caption>#s', $inner, $c) ? trim(wp_strip_all_tags($c[1])) : '';
            $columns = preg_match('#<thead\b.*?</thead>#s', $inner, $head) && preg_match_all('#<th\b[^>]*>(.*?)</th>#s', $head[0], $th)
                ? array_map(static fn (string $cell): string => trim(wp_strip_all_tags($cell)), $th[1])
                : [];
            if ($columns !== []) {
                $inner = (string) preg_replace_callback('#<tbody\b.*?</tbody>#s', static fn (array $body): string => (string) preg_replace_callback(
                    '#<tr\b.*?</tr>#s',
                    static function (array $row) use ($columns): string {
                        $i = 0;

                        return (string) preg_replace_callback(
                            '#<t([dh])\b(?![^>]*\bdata-label=)#',
                            static function (array $cell) use ($columns, &$i): string {
                                $label = $columns[$i++] ?? '';

                                return $label === '' ? $cell[0] : '<t' . $cell[1] . ' data-label="' . esc_attr($label) . '"';
                            },
                            $row[0],
                        );
                    },
                    $body[0],
                ), $inner);
            }

            return sprintf(
                '<div class="fd-table-wrap" role="region" tabindex="0" aria-label="%s"><table class="fd-table">%s</table></div>',
                esc_attr($caption !== '' ? $caption : ($section !== '' ? $section : frascella_s('page.table'))),
                $inner,
            );
        },
        $html,
    );
}
