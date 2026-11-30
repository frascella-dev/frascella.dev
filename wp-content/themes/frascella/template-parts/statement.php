<?php
/**
 * One long sentence in big type (design: SiteHome › «Ciao, sono Emanuele»): an optional
 * mono number and label above it, then the sentence, phrase by phrase — each phrase inks
 * in from grey as it scrolls into view (the stylesheet's scroll timeline, `.fd-ph`).
 *
 * $args (the widget's settings):
 *   num, label  the mono kicker above it; both empty: none
 *   text        one phrase per line; <mark> circles a word and <u> underlines it, drawn
 *               as the sentence scrolls in. A line starting with `~` is plain, already
 *               inked (Lavori: only «chi deve trovarti,» inks in). Empty: the Home's
 *               sentence (statement.text)
 */

defined('ABSPATH') || exit;

$args = (array) ($args ?? []);
$num = trim((string) frascella_arg($args, 'num'));
$label = trim((string) frascella_arg($args, 'label'));
$text = (string) frascella_arg($args, 'text', frascella_s('statement.text'));
$phrases = array_values(array_filter(array_map('trim', preg_split('/\R/u', frascella_text_fill($text)) ?: []), static fn (string $p): bool => $p !== ''));
if ($phrases === []) {
    return;
}
?>
<section class="fd-sec" aria-label="<?= esc_attr(frascella_s('statement.aria')) ?>">
    <div class="fd-wrap">
        <?php if ($num !== '' || $label !== '') : ?>
            <p class="fd-sh-k"><?= $num !== '' ? '<b>' . frascella_e($num) . '</b>' : '' ?><?= $label !== '' ? '<span class="fd-mono">' . frascella_e($label) . '</span>' : '' ?></p>
        <?php endif; ?>
        <p class="fd-statement"><?= implode(' ', array_map(static fn (string $p): string => str_starts_with($p, '~') ? frascella_words(ltrim(substr($p, 1)), 'draw') : '<span class="fd-ph">' . frascella_words($p, 'draw') . '</span>', $phrases)) ?></p>
    </div>
</section>
