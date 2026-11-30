<?php

/**
 * English (British spelling): the Italian tree with every area translated.
 *
 * en/ mirrors it/ file by file and key by key, so a word added to it/ has its place here
 * too. The parts are merged like it.php's, then replace the Italian tree's top-level keys:
 * a whole area missing from en/ falls back to Italian instead of printing nothing, but an
 * area that is here must repeat every key of its Italian twin (array_replace is shallow).
 *
 * The register is the Italian one: first person, warm, concrete, a touch of self-irony;
 * no superlatives, no exclamation marks in headings. Placeholders stay in [square
 * brackets], translated, never filled with a guess.
 */

declare(strict_types=1);

// The Italian tree already loaded this request when there is one (the selector and the
// head read both), else the file.
$base = function_exists('frascella_tree') ? frascella_tree('it') : require __DIR__ . '/it.php';
$tree = [
    'htmlLang' => 'en-GB',
    'ogLocale' => 'en_GB',
    'endonym' => 'English',
];
foreach (glob(__DIR__ . '/en/*.php') ?: [] as $file) {
    $part = require $file;
    if (is_array($part)) {
        $tree = array_merge($tree, $part);
    }
}

return array_replace($base, $tree);
