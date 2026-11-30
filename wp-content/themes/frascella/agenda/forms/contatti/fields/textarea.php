<?php
/**
 * The message: the design's underlined field, taller (`textarea.fd-input`).
 *
 * Overrides Agenda's templates/fields/textarea.php @version 0.2.0 for the form `contatti`.
 * Kept: the name, the id, the rows, the rules as attributes, `required`, `aria-invalid`,
 * `aria-describedby`. Changed: the classes, no «(optional)», `autofocus` on the first
 * refused field (as text.php).
 *
 * @var Agenda_View $agenda
 * @var array       $field
 */

defined('ABSPATH') || exit;

$agenda_key = (string) $field['key'];
$agenda_rules = (array) ($field['rules'] ?? []);
?>
<label class="fd-label" for="<?= esc_attr($agenda->id($field)) ?>"><?= esc_html($agenda->label($field)) ?></label>
<textarea class="fd-input" id="<?= esc_attr($agenda->id($field)) ?>" name="<?= esc_attr($agenda_key) ?>" rows="<?= (int) ($field['rows'] ?? 6) ?>"
    <?php if ($agenda->placeholder($field) !== '') : ?>placeholder="<?= esc_attr($agenda->placeholder($field)) ?>"<?php endif; ?>
    <?php if (isset($agenda_rules['max_length'])) : ?>maxlength="<?= (int) $agenda_rules['max_length'] ?>"<?php endif; ?>
    <?php if (isset($agenda_rules['min_length'])) : ?>minlength="<?= (int) $agenda_rules['min_length'] ?>"<?php endif; ?>
    <?= !empty($field['required']) ? 'required' : '' ?>
    <?= $agenda->first_error_key() === $agenda_key ? 'autofocus' : '' ?>
    <?php if ($agenda->error($agenda_key) !== '') : ?>aria-invalid="true"<?php endif; ?>
    <?php if ($agenda->describedby($field) !== '') : ?>aria-describedby="<?= esc_attr($agenda->describedby($field)) ?>"<?php endif; ?>><?= esc_textarea((string) $agenda->value($agenda_key)) ?></textarea>
<?php require __DIR__ . '/_notes.php'; ?>
