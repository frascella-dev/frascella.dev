<?php
/**
 * One question, drawn by the theme (design: FAQ): a native `<details>` — the condensed
 * question in its `<summary>` (the round plus that turns into an Ultramarine × is the
 * stylesheet's), the answer in a `<div>` — whose id is the answer's address (#slug).
 * Replaces the plugin's templates/item.php and keeps its data-chiaro-* hooks.
 *
 * The first question is open where the page asks for it (`open` => 'first' in the
 * arguments given to chiaro_render(): the service pages; design: FAQ).
 *
 * Follows Chiaro's templates/item.php @version 1.0.0.
 *
 * @version 1.0.0
 * @var array $item
 * @var array $view
 */

defined('ABSPATH') || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template locals.
$first = $view['groups'][0]['questions'][0]['id'] ?? null;
$open = ($view['args']['open'] ?? '') === 'first' && $item['id'] === $first;
?>
<details id="<?php echo esc_attr($item['anchor']); ?>" data-chiaro-item data-chiaro-text="<?php echo esc_attr($item['fold']); ?>"<?php echo $open ? ' open' : ''; ?>>
	<summary><?php echo esc_html($item['question']); ?></summary>
	<div>
		<?php echo wp_kses_post(wpautop($item['answer'])); ?>
		<?php if ($item['agenda']) : ?>
			<p><?php echo frascella_link((string) $item['agenda']['label'], (string) $item['agenda']['url']); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts. ?></p>
		<?php endif; ?>
		<?php if ($view['votes']) : ?>
			<?php /* Shown by Chiaro's script, which the theme leaves off: without it there is nothing to press. */ ?>
			<div data-chiaro-vote="<?php echo esc_attr($item['uid']); ?>" hidden>
				<span><?php esc_html_e('Was this helpful?', 'chiaro'); ?></span>
				<button type="button" data-chiaro-helpful="1"><?php esc_html_e('Yes', 'chiaro'); ?></button>
				<button type="button" data-chiaro-helpful="0"><?php esc_html_e('No', 'chiaro'); ?></button>
				<span data-chiaro-thanks role="status"></span>
			</div>
		<?php endif; ?>
	</div>
</details>
