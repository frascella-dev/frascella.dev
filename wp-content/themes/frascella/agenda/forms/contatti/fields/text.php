<?php
/**
 * text, email, tel, number, url, date, time: the design's underlined field (`.fd-label` over
 * `.fd-input`).
 *
 * Overrides Agenda's templates/fields/text.php @version 0.2.0 for the form `contatti`. Kept:
 * the name, the id, the value, the rules as attributes, `required`, `aria-invalid`,
 * `aria-describedby`. Changed: the classes; no «(optional)» after the label (every one-line
 * field here is required; an optional one says so in its own label); `autofocus` on the
 * first refused field, so the reader lands on what to fix without a script
 * (docs/guidelines/07-accessibility.md, Forms).
 *
 * @var Agenda_View $agenda
 * @var array       $field
 */

defined('ABSPATH') || exit;

$agenda_key = (string) $field['key'];
$agenda_type = ['text' => 'text', 'email' => 'email', 'tel' => 'tel', 'number' => 'number', 'url' => 'url', 'date' => 'date', 'time' => 'time'][$field['type']] ?? 'text';
$agenda_rules = (array) ($field['rules'] ?? []);
$agenda_min = $agenda_rules['min'] ?? (isset($agenda_rules['date_min']) ? agenda_relative_date((string) $agenda_rules['date_min']) : null);
$agenda_max = $agenda_rules['max'] ?? (isset($agenda_rules['date_max']) ? agenda_relative_date((string) $agenda_rules['date_max']) : null);
$agenda_value = $agenda->value($agenda_key);
?>
<label class="fd-label" for="<?= esc_attr($agenda->id($field)) ?>"><?= esc_html($agenda->label($field)) ?></label>
<input class="fd-input" type="<?= esc_attr($agenda_type) ?>"
    id="<?= esc_attr($agenda->id($field)) ?>"
    name="<?= esc_attr($agenda_key) ?>"
    value="<?= esc_attr(is_array($agenda_value) ? '' : (string) $agenda_value) ?>"
    <?php if ($agenda->placeholder($field) !== '') : ?>placeholder="<?= esc_attr($agenda->placeholder($field)) ?>"<?php endif; ?>
    <?php if (!empty($field['autocomplete'])) : ?>autocomplete="<?= esc_attr((string) $field['autocomplete']) ?>"<?php endif; ?>
    <?php if (isset($agenda_rules['max_length'])) : ?>maxlength="<?= (int) $agenda_rules['max_length'] ?>"<?php endif; ?>
    <?php if (isset($agenda_rules['min_length'])) : ?>minlength="<?= (int) $agenda_rules['min_length'] ?>"<?php endif; ?>
    <?php if ($agenda_min !== null) : ?>min="<?= esc_attr((string) $agenda_min) ?>"<?php endif; ?>
    <?php if ($agenda_max !== null) : ?>max="<?= esc_attr((string) $agenda_max) ?>"<?php endif; ?>
    <?= !empty($field['required']) ? 'required' : '' ?>
    <?= $agenda->first_error_key() === $agenda_key ? 'autofocus' : '' ?>
    <?php if ($agenda->error($agenda_key) !== '') : ?>aria-invalid="true"<?php endif; ?>
    <?php if ($agenda->describedby($field) !== '') : ?>aria-describedby="<?= esc_attr($agenda->describedby($field)) ?>"<?php endif; ?> />
<?php require __DIR__ . '/_notes.php'; ?>
