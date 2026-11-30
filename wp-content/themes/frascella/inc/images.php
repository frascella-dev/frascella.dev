<?php
/**
 * The pictures WordPress makes, and how an article's pictures load.
 *
 * - **WebP, quality 80.** Every size WordPress makes from a PNG or JPEG upload is written as
 *   WebP: the thumbnails and, for a picture over the size limit, its `-scaled` copy, which is
 *   the file the site then shows. The original stays as it was uploaded. Only where the
 *   server's image editor (GD or Imagick) can write WebP; otherwise nothing changes.
 * - **One picture with high priority on an article: its cover.** WordPress marks the first
 *   large picture of a text `fetchpriority="high"` and leaves it eager; on an article the
 *   cover above the text is what loads first (single.php), so the pictures in the text load
 *   lazily, without a priority of their own.
 */

defined('ABSPATH') || exit;

/** Whether the image editor WordPress would pick can write WebP (asked once). */
function frascella_webp_supported(): bool
{
    static $supported = null;
    static $asking = false;
    if ($supported !== null) {
        return $supported;
    }
    // Choosing an editor asks for the output format, which asks this again: say no meanwhile.
    if ($asking) {
        return false;
    }
    $asking = true;
    $supported = wp_image_editor_supports(['mime_type' => 'image/webp']);
    $asking = false;

    return $supported;
}

add_filter('image_editor_output_format', static function (array $formats): array {
    if (frascella_webp_supported()) {
        $formats['image/png'] = 'image/webp';
        $formats['image/jpeg'] = 'image/webp';
    }

    return $formats;
});

add_filter('wp_editor_set_quality', static fn (int $quality, string $mime = ''): int => $mime === 'image/webp' ? 80 : $quality, 10, 2);

/* An article's text: lazy pictures, no priority (the cover has it). */
add_filter('wp_content_img_tag', static function (string $image, string $context = ''): string {
    if ($context !== 'the_content' || !is_singular('post')) {
        return $image;
    }
    $image = (string) preg_replace('/\s+fetchpriority=(["\'])[^"\']*\1/i', '', $image);
    if (preg_match('/\sloading=(["\'])[^"\']*\1/i', $image)) {
        return (string) preg_replace('/\sloading=(["\'])[^"\']*\1/i', ' loading="lazy"', $image, 1);
    }

    return (string) preg_replace('/^<img\b/i', '<img loading="lazy"', $image, 1);
}, 20, 2);
