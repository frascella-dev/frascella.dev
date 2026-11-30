<?php
/**
 * One of the design's drawn scenes (design: Illustration), inline: each line is a marker
 * shape under a mask the stylesheet draws as the scene enters the screen (`.fd-ill.fd-draw`),
 * which an <img> could not do. The file is the same one the artboards show as an image,
 * complete as it is; decorative, so hidden from assistive technology.
 *
 * $args:
 *   name   the scene, assets/img/ill-<name>.svg («parliamone», «blog-vuoto»)
 *
 * Each scene's mask ids carry its own prefix, so two scenes on one page never share one.
 */

defined('ABSPATH') || exit;

$name = sanitize_key((string) (($args ?? [])['name'] ?? ''));
$file = $name !== '' ? get_theme_file_path('assets/img/ill-' . $name . '.svg') : '';
if ($file === '' || !is_readable($file)) {
    return;
}

// A theme file, drawn by the design's generator: printed as it is.
echo file_get_contents($file); // phpcs:ignore WordPress.Security.EscapeOutput, WordPress.WP.AlternativeFunctions
