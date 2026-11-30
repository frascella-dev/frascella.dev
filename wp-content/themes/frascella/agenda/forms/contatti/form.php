<?php
/**
 * The contact form, drawn by the theme (design: Field, `.fd-form-card` > `form.fd-form`).
 *
 * Overrides Agenda's templates/form.php @version 0.2.0 for the form `contatti`. Kept: the
 * action, the enctype, `novalidate`, `data-agenda` / `data-agenda-form`, every hidden input
 * (form, step, the signed time trap, the honeypot: hidden_inputs()), the status as an
 * alert, the step count of a form with more than one step. Changed:
 * - the card's id, the form's key, which the confirmation's address ends with
 *   (inc/area-contact.php);
 * - a refusal without a field to point at (too many sends, the same address twice) puts
 *   the focus on the status itself, so the reader lands on it without a script; with
 *   refused fields the first of them has the focus (fields/*.php);
 * - no `data-agenda-gate`: a button kept disabled until every field is right never says
 *   what is wrong. The server's refusals show instead, under each field;
 * - the buttons are handed to the step (step.php), which sets them in the form's last row
 *   beside the privacy box, as the design does.
 *
 * It posts and redirects without a script: Agenda's own is off (inc/setup.php), and the
 * theme has none for it.
 *
 * @var Agenda_View $agenda
 */

defined('ABSPATH') || exit;

$agenda_labels = (array) ($agenda->schema()['labels'] ?? []);
$agenda_button = $agenda->is_last()
    ? $agenda->text($agenda_labels['submit'] ?? __('Send request', 'agenda'))
    : $agenda->text($agenda_labels['next'] ?? __('Continue', 'agenda'));

ob_start();
if ($agenda->back_url() !== '') {
    echo frascella_link($agenda->text($agenda_labels['back'] ?? __('Back', 'agenda')), $agenda->back_url(), ['arrow' => '']);
}
?>
<button type="submit" class="fd-btn fd-btn--big fd-magnet"><?= esc_html($agenda_button) ?> <?= frascella_arrow('ne') ?></button>
<?php
$agenda_nav = (string) ob_get_clean();
?>
<div class="fd-form-card" id="<?= esc_attr($agenda->form_key()) ?>" data-agenda="<?= esc_attr($agenda->form_key()) ?>">
    <form class="fd-form" method="post" action="<?= esc_url($agenda->action_url()) ?>" enctype="<?= esc_attr($agenda->enctype()) ?>" novalidate data-agenda-form>
        <?= $agenda->hidden_inputs() /* Agenda's own, built from escaped parts */ ?>

        <?php if ($agenda->total() > 1) : ?>
            <p class="fd-label">
                <?php /* translators: 1: current step, 2: number of steps. */ ?>
                <?= esc_html(sprintf(__('Step %1$d of %2$d', 'agenda'), $agenda->index(), $agenda->total())) ?>
            </p>
        <?php endif; ?>

        <?php if ($agenda->status_message() !== '') : ?>
            <p class="fd-form-status is-<?= esc_attr($agenda->status()) ?>" role="alert"<?= $agenda->first_error_key() === '' ? ' tabindex="-1" autofocus' : '' ?>><?= esc_html($agenda->status_message()) ?></p>
        <?php endif; ?>

        <?php $agenda->render('step', ['agenda_nav' => $agenda_nav]); ?>
    </form>
</div>
