<?php

/**
 * Italian: the site's only language, and so the complete tree.
 *
 * The words are the design's («Emanuele Frascella • Brand Identity», page «Sito web», and
 * the brand book of «frascella.dev · Design System»): first person, warm, concrete, a touch
 * of self-irony; no superlatives, no exclamation marks in headings, no emoji. What only the
 * owner can say stays in [square brackets], visible, rather than a plausible guess.
 *
 * The tree is split by area of the site, one file each in it/ (each returns its own
 * top-level keys): the shell here, then it/home.php, it/pages.php, … in name order.
 *
 * Marks the theme draws (inc/doodles.php): <mark>word</mark> is circled, <u>word</u> is
 * underlined, ■ is the square stop that closes a headline.
 *
 * Closures take the facts (`frascella_who()`) and interpolate with braces: `{$who['name']}`.
 */

declare(strict_types=1);

$tree = [
    'htmlLang' => 'it-IT',
    'ogLocale' => 'it_IT',
    'endonym' => 'Italiano',
];
foreach (glob(__DIR__ . '/it/*.php') ?: [] as $file) {
    $part = require $file;
    if (is_array($part)) {
        $tree = array_merge($tree, $part);
    }
}

return $tree;
