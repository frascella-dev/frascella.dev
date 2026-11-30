<?php
/**
 * The confirmation, in the form's card (design: Field, sent state): the original graffiti
 * grin, «Messaggio ricevuto» with its word circled, the sentence, and the ghost button to
 * write again.
 *
 * Overrides Agenda's templates/done.php @version 0.2.0 for the form `contatti`. Kept:
 * `data-agenda`, `data-agenda-done`, the title and the text from the form's schema. Changed:
 * - the card's id, as form.php, so the confirmation's address opens on it;
 * - the word the schema sets in `<em>` is the one circled (the theme's doodle), so the
 *   owner picks it in Agenda's builder, where the words are;
 * - `role="status"`, as the design;
 * - no summary of the answers: the design shows none, and the email to the owner lists
 *   them. «Scrivi un altro messaggio» is a link to the form's first step, so it works
 *   without a script.
 *
 * @var Agenda_View $agenda
 */

defined('ABSPATH') || exit;

$agenda_title = str_replace(['<em>', '</em>'], ['<mark>', '</mark>'], $agenda->done_title());
?>
<div class="fd-form-card" id="<?= esc_attr($agenda->form_key()) ?>" data-agenda="<?= esc_attr($agenda->form_key()) ?>" data-agenda-done>
    <div class="fd-sent" role="status">
        <img src="<?= esc_url(frascella_img('grin-original-ultramarine.svg')) ?>" alt="" width="160" height="80" decoding="async">
        <h2 class="fd-h fd-h-4"><?= frascella_doodle_marks($agenda_title, 'load') /* kses'd by Agenda */ ?></h2>
        <p class="fd-lede"><?= $agenda->done_body() /* kses'd by Agenda */ ?></p>
        <?= frascella_button(frascella_s('contact.again'), $agenda->first_url(), ['ghost' => true, 'magnet' => false, 'arrow' => '']) ?>
    </div>
</div>
