<?php
/**
 * The help and the refusal under a field, shared by the field templates here. Their ids are
 * the ones Agenda's describedby() names, so the field reads them out.
 *
 * Overrides Agenda's templates/fields/_notes.php (a shared part, no @version) for the form
 * `contatti`: the same ids, the theme's classes (wp-contact.css).
 *
 * @var Agenda_View $agenda
 * @var array       $field
 */

defined('ABSPATH') || exit;
?>
<?php if ($agenda->help($field) !== '') : ?>
    <p class="fd-field-help" id="<?= esc_attr($agenda->id($field, 'help')) ?>"><?= $agenda->help($field) /* kses'd by Agenda */ ?></p>
<?php endif; ?>
<?php if ($agenda->error((string) $field['key']) !== '') : ?>
    <p class="fd-field-error" id="<?= esc_attr($agenda->id($field, 'error')) ?>"><?= esc_html($agenda->error((string) $field['key'])) ?></p>
<?php endif; ?>
