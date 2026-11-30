<?php
/**
 * radio, checkboxes and choice: the design's chips (`.fd-chips` of `.fd-chip`), pressed =
 * Ultramarine, tilted −2°.
 *
 * The design draws them as `button[aria-pressed]` toggled by a script. Here each chip is a
 * real checkbox (several answers) or radio (one), kept in the page and only drawn over: the
 * box is taken out of sight but not out of the flow of focus, and the chip beside it shows
 * its state (`:checked + .fd-chip`, wp-contact.css). So Tab, Space and the arrow keys,
 * screen readers and a submit without JavaScript all work as with any group.
 *
 * Overrides Agenda's templates/fields/choice.php @version 0.7.0 for the form `contatti`.
 * Kept: the fieldset and its legend, `aria-describedby`, the names (`[]` for several), the
 * values, `checked`, `required` on a required radio, `aria-invalid`,
 * `data-agenda-condition` on an option, an option's description and note. Changed: the
 * classes; no option image (a chip is a word); `autofocus` on the first option of a
 * refused group.
 *
 * @var Agenda_View $agenda
 * @var array       $field
 */

defined('ABSPATH') || exit;

$agenda_key = (string) $field['key'];
$agenda_multi = agenda_field_is_multiple($field);
$agenda_focus = $agenda->first_error_key() === $agenda_key;
?>
<fieldset class="fd-chips-group"
    <?php if ($agenda->describedby($field) !== '') : ?>aria-describedby="<?= esc_attr($agenda->describedby($field)) ?>"<?php endif; ?>>
    <legend class="fd-label"><?= esc_html($agenda->label($field)) ?></legend>
    <div class="fd-chips">
        <?php foreach ($agenda->options($field) as $agenda_i => $agenda_option) : ?>
            <label class="fd-chip-opt" <?php if ($agenda_option['condition']) : ?>data-agenda-condition="<?= esc_attr($agenda->condition_attr($agenda_option['condition'])) ?>"<?php endif; ?>>
                <input class="fd-chip-input" type="<?= $agenda_multi ? 'checkbox' : 'radio' ?>"
                    name="<?= esc_attr($agenda_key . ($agenda_multi ? '[]' : '')) ?>"
                    value="<?= esc_attr($agenda_option['key']) ?>"
                    <?php checked($agenda->is_checked($field, $agenda_option['key'])); ?>
                    <?= !empty($field['required']) && !$agenda_multi ? 'required' : '' ?>
                    <?= $agenda_focus && $agenda_i === 0 ? 'autofocus' : '' ?>
                    <?php if ($agenda->error($agenda_key) !== '') : ?>aria-invalid="true"<?php endif; ?> />
                <span class="fd-chip"><?= esc_html($agenda_option['label']) ?><?php if ($agenda_option['description'] !== '') : ?> <small><?= esc_html($agenda_option['description']) ?></small><?php endif; ?><?php if ($agenda_option['note'] !== '') : ?> <small><?= esc_html($agenda_option['note']) ?></small><?php endif; ?></span>
            </label>
        <?php endforeach; ?>
    </div>
    <?php require __DIR__ . '/_notes.php'; ?>
</fieldset>
