<?php
/**
 * The privacy box: the design's `.fd-check`, and the sentence Agenda records in its consent
 * log word for word. The sentence is the form's (Agenda's schema), never reworded here.
 *
 * Overrides Agenda's templates/fields/consent.php @version 0.7.0 for the form `contatti`.
 * Kept: the label around the box and the sentence, the name, the id, value 1, `checked`,
 * `required`, `aria-invalid`, `aria-describedby`, the text through Agenda's html(). A click
 * on the link inside the sentence follows the link and leaves the box alone (a label does
 * not act on clicks that land on a link). Changed: the classes, `autofocus` when it is the
 * first refused field.
 *
 * @var Agenda_View $agenda
 * @var array       $field
 */

defined('ABSPATH') || exit;

$agenda_key = (string) $field['key'];
?>
<label class="fd-check" for="<?= esc_attr($agenda->id($field)) ?>">
    <input type="checkbox" id="<?= esc_attr($agenda->id($field)) ?>" name="<?= esc_attr($agenda_key) ?>" value="1"
        <?php checked((string) $agenda->value($agenda_key), '1'); ?>
        <?= !empty($field['required']) ? 'required' : '' ?>
        <?= $agenda->first_error_key() === $agenda_key ? 'autofocus' : '' ?>
        <?php if ($agenda->error($agenda_key) !== '') : ?>aria-invalid="true"<?php endif; ?>
        <?php if ($agenda->describedby($field) !== '') : ?>aria-describedby="<?= esc_attr($agenda->describedby($field)) ?>"<?php endif; ?> />
    <span><?= $agenda->html($field['text'] ?? $field['label'] ?? '') /* kses'd by Agenda */ ?></span>
</label>
<?php require __DIR__ . '/_notes.php'; ?>
