<?php

/**
 * The works area: the projects as the templates print them (template-parts/works.php,
 * single-progetto.php, template-parts/project/*.php).
 *
 * The projects are the plugin's (frascella_project()); with the plugin off there are none,
 * and the parts print nothing rather than an error.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * The projects to show, read and dressed with what every layout needs: the words for an
 * empty field, where the item leads, what its screenshot says while there is none.
 *
 * @return list<array<string, mixed>>
 */
function frascella_works(int $count = 0): array
{
    if (!function_exists('frascella_projects') || !function_exists('frascella_project')) {
        return [];
    }

    return array_map('frascella_work', frascella_projects($count));
}

/** @return array<string, mixed> One project (frascella_project()) with its link and labels. */
function frascella_work(int|WP_Post $post): array
{
    $p = frascella_project($post);
    $p['status_label'] = $p['status_label'] !== '' ? $p['status_label'] : frascella_s('works.status.' . $p['status']);
    // Where it leads: the case study, else the live site, else nowhere yet.
    $p['to'] = $p['case'] ? 'case' : ($p['site'] !== '' ? 'site' : '');
    $p['href'] = match ($p['to']) {
        'case' => $p['link'],
        'site' => $p['site'],
        default => '',
    };
    $p['bar'] = $p['bar'] !== '' ? $p['bar'] : ($p['host'] !== '' ? $p['host'] : mb_strtolower($p['name']));
    if ($p['shot'] === '') {
        $kind = (string) ($p['kinds'][0]['slug'] ?? '');
        $p['shot'] = frascella_s('works.shot.' . $kind, frascella_s('works.shot.default'));
    }

    return $p;
}

/**
 * A case study's cover (design: SiteProgetto): its browser frame with the wide picture of
 * the home, or the featured image when there is none.
 *
 * - **Art direction.** The frame is 16:7 on a screen and 4:3 on a phone (bundle.css), so a
 *   cover of its own is swapped for the featured image (the cards' 4:3 shot) under 640px,
 *   instead of cropping a wide picture to its middle.
 * - **The loop.** With a video, a silent loop lies over the picture, starts only while on
 *   screen (lib/loops.ts) and never under reduced motion or Save-Data, nor on a phone: the
 *   picture stays the page's image (its LCP, its alt, what is indexed); the loop is
 *   decoration, hidden from assistive technology.
 */
function frascella_work_cover(array $p): string
{
    $image = (int) ($p['image'] ?? 0);
    $cover = (int) ($p['cover'] ?? 0) ?: $image;
    $html = frascella_shot($cover, frascella_s('project.cover'), ['bar' => (string) ($p['bar'] ?? ''), 'eager' => true, 'size' => 'full', 'sizes' => '(max-width: 1440px) 100vw, 1440px']);
    if ($cover !== $image && $image > 0 && wp_attachment_is_image($image)) {
        $phone = '<source media="(max-width: 640px)" srcset="' . esc_attr((string) wp_get_attachment_image_srcset($image, 'full')) . '" sizes="100vw" />';
        $html = (string) preg_replace('/<img\b[^>]*>/', '<picture>' . $phone . '$0</picture>', $html, 1);
    }
    $sources = '';
    foreach ((array) ($p['video'] ?? []) as $video) {
        $url = (string) wp_get_attachment_url((int) $video);
        $type = (string) get_post_mime_type((int) $video);
        if ($url !== '' && str_starts_with($type, 'video/')) {
            $sources .= '<source src="' . esc_url($url) . '" type="' . esc_attr($type) . '" />';
        }
    }
    if ($sources !== '' && wp_attachment_is_image($cover)) {
        // The poster is the size a screen of average density picks from the picture's
        // srcset, so it is usually the same download, not a second one.
        $poster = (string) (wp_get_attachment_image_url($cover, '1536x1536') ?: wp_get_attachment_image_url($cover, 'full'));
        $loop = '<video class="fd-shot-loop" muted loop playsinline disablepictureinpicture preload="none" poster="' . esc_url($poster) . '" aria-hidden="true" tabindex="-1" data-fd-loop>' . $sources . '</video>';
        $html = substr_replace($html, $loop, (int) strrpos($html, '</div>'), 0);
    }

    return $html;
}

/**
 * The kinds the listed projects belong to, in the order they first appear, with how many
 * projects each has: the Lavori filters and their counts.
 *
 * @param list<array<string, mixed>> $works
 * @return list<array{slug: string, name: string, count: int}>
 */
function frascella_works_kinds(array $works): array
{
    $kinds = [];
    foreach ($works as $work) {
        foreach ((array) $work['kinds'] as $kind) {
            $kinds[$kind['slug']] ??= ['slug' => (string) $kind['slug'], 'name' => (string) $kind['name'], 'count' => 0];
            $kinds[$kind['slug']]['count']++;
        }
    }

    return array_values($kinds);
}

/** The project after this one in the list, the first after the last; null when it is alone. */
function frascella_works_next(int $id): ?array
{
    $works = frascella_works();
    if (count($works) < 2) {
        return null;
    }
    foreach ($works as $i => $work) {
        if ((int) $work['id'] === $id) {
            return $works[($i + 1) % count($works)];
        }
    }

    return $works[0];
}

/** The Lavori page: where every «Tutti i lavori» leads, and where a card with no case study points. */
function frascella_works_url(): string
{
    return frascella_page_url('lavori');
}

/**
 * A project with no case study is a card, not a page: its address leads to Lavori, and it
 * stays out of the index and the sitemap (the same list, inc/head.php and inc/sitemap.php).
 */
add_filter('frascella_noindex_ids', static function (array $ids): array {
    if (!function_exists('frascella_projects') || !function_exists('frascella_project')) {
        return $ids;
    }
    // Every language at once (`lang` empty): the sitemap index counts each language's
    // projects while the page is in one, and a twin left in would list an empty sitemap.
    $all = get_posts(['post_type' => 'progetto', 'post_status' => 'publish', 'numberposts' => -1, 'lang' => '']);
    foreach ($all as $post) {
        if (!frascella_project($post)['case']) {
            $ids[] = (int) $post->ID;
        }
    }

    return $ids;
});

add_action('template_redirect', static function (): void {
    if (!is_singular('progetto') || is_preview() || !function_exists('frascella_project')) {
        return;
    }
    if (!frascella_project((int) get_queried_object_id())['case']) {
        wp_safe_redirect(frascella_works_url(), 302);
        exit;
    }
});
