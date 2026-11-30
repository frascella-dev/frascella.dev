<?php
/**
 * The fields of the step, laid out as the design's form (component Field).
 *
 * Overrides Agenda's templates/step.php @version 0.2.0 for the form `contatti`. Kept: every
 * field printed, the `hidden` of a field an earlier step's answer hides, `data-agenda-step`,
 * `data-agenda-field`, `data-agenda-condition`, `has-error`. Changed:
 * - no fieldset and legend around the step: the page's H1 already names it, and every
 *   group inside (the chips) is a fieldset of its own. Its wrapper takes no box
 *   (`display: contents`), so each field is a row of the form's grid;
 * - one-line fields next to each other share a row (`.fd-form-row`: name and email);
 * - the consent boxes that close the step share the last row with the buttons
 *   (`.fd-form-foot`), which form.php hands over as `$agenda_nav`.
 *
 * @var Agenda_View $agenda
 * @var string      $agenda_nav the buttons, from form.php
 */

defined('ABSPATH') || exit;

$agenda_visible = array_map(static fn (array $f): string => (string) $f['key'], $agenda->fields());
$agenda_here = array_map(static fn (array $f): string => (string) $f['key'], $agenda->all_fields());
$agenda_fields = $agenda->all_fields();

// The consent boxes at the end of the step go to the foot, beside the buttons.
$agenda_foot = [];
while ($agenda_fields !== [] && (string) end($agenda_fields)['type'] === 'consent') {
    array_unshift($agenda_foot, array_pop($agenda_fields));
}

// One-line fields in a run share a row: a list of rows, each a list of fields.
$agenda_rows = [];
foreach ($agenda_fields as $agenda_field) {
    $agenda_short = in_array((string) $agenda_field['type'], ['text', 'email', 'tel', 'number', 'url', 'date', 'time'], true);
    $agenda_prev = $agenda_rows === [] ? null : $agenda_rows[array_key_last($agenda_rows)];
    if ($agenda_short && $agenda_prev !== null && $agenda_prev['short']) {
        $agenda_rows[array_key_last($agenda_rows)]['fields'][] = $agenda_field;
    } else {
        $agenda_rows[] = ['short' => $agenda_short, 'fields' => [$agenda_field]];
    }
}

/** One field in its wrapper, with Agenda's hooks. */
$agenda_print = static function (array $field) use ($agenda, $agenda_visible, $agenda_here): void {
    $key = (string) $field['key'];
    $shown = in_array($key, $agenda_visible, true)
        || array_intersect(agenda_condition_fields($field['condition'] ?? null), $agenda_here);
    ?>
    <div class="fd-field fd-field--<?= esc_attr((string) $field['type']) ?><?= $agenda->error($key) !== '' ? ' has-error' : '' ?>"
        data-agenda-field="<?= esc_attr($key) ?>"
        <?php if (!empty($field['condition'])) : ?>data-agenda-condition="<?= esc_attr($agenda->condition_attr($field['condition'])) ?>"<?php endif; ?>
        <?= $shown ? '' : 'hidden' ?>>
        <?php $agenda->render_field($field); ?>
    </div>
    <?php
};
?>
<div class="fd-form-step" data-agenda-step="<?= esc_attr($agenda->step_key()) ?>">
    <?php foreach ($agenda_rows as $agenda_row) : ?>
        <?php if (count($agenda_row['fields']) > 1) : ?>
            <div class="fd-form-row">
                <?php array_map($agenda_print, $agenda_row['fields']); ?>
            </div>
        <?php else : ?>
            <?php $agenda_print($agenda_row['fields'][0]); ?>
        <?php endif; ?>
    <?php endforeach; ?>

    <div class="fd-form-foot">
        <?php array_map($agenda_print, $agenda_foot); ?>
        <?= (string) ($agenda_nav ?? '') /* escaped by form.php */ ?>
    </div>
</div>
