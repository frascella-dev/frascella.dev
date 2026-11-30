<?php
/**
 * Chiaro's questions, drawn by the theme (design: FAQ): one `.fd-faq` per group, a
 * `<details>` per question (chiaro/item.php). Replaces the plugin's templates/list.php and
 * keeps its `$view` and its data-chiaro-* hooks, so Chiaro's script would still find them
 * if it were turned back on. The search and the visitors' form stay the plugin's own
 * templates, printed only where something asks for them — the theme's FAQ part
 * (template-parts/faq.php) turns both off.
 *
 * Group names are printed only when there is more than one to tell apart: a page's
 * questions are one group, under the section's own heading.
 *
 * Follows Chiaro's templates/list.php @version 1.1.0.
 *
 * @version 1.1.0
 * @var array $view
 */

defined('ABSPATH') || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedVariableFound -- template locals.
$named = array_values(array_filter($view['groups'], static fn (array $g): bool => $g['name'] !== ''));
$titled = count($named) > 1;
?>
<div id="<?php echo esc_attr($view['id']); ?>" data-chiaro data-chiaro-lang="<?php echo esc_attr($view['lang']); ?>">
	<?php if ($view['heading'] !== '') : ?>
		<h2 class="fd-h fd-h-3"><?php echo esc_html($view['heading']); ?></h2>
	<?php endif; ?>

	<?php if ($view['search']['enabled']) : ?>
		<?php echo chiaro_template('search', ['view' => $view]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the template escapes. ?>
	<?php endif; ?>

	<?php foreach ($view['groups'] as $g) : ?>
		<div<?php echo $g['anchor'] !== '' ? ' id="' . esc_attr($g['anchor']) . '"' : ''; ?> data-chiaro-group>
			<?php if ($titled && $g['name'] !== '') : ?>
				<h3 class="fd-label"><?php echo esc_html($g['name']); ?></h3>
			<?php endif; ?>
			<div class="fd-faq">
				<?php foreach ($g['questions'] as $item) : ?>
					<?php echo chiaro_render_item($item, $view); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the template escapes. ?>
				<?php endforeach; ?>
			</div>
		</div>
	<?php endforeach; ?>

	<div data-chiaro-none<?php echo $view['count'] > 0 ? ' hidden' : ''; ?>>
		<p><?php echo esc_html($view['labels']['none']); ?>
		<?php if ($view['ask']['enabled']) : ?>
			<a href="<?php echo esc_url($view['ask']['url']); ?>"><?php echo esc_html($view['labels']['ask_link']); ?></a>
		<?php endif; ?>
		</p>
	</div>

	<?php if ($view['ask']['inline']) : ?>
		<?php echo chiaro_render_ask(['lang' => $view['lang'], 'heading' => $view['ask']['heading']]); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the template escapes. ?>
	<?php elseif ($view['ask']['enabled']) : ?>
		<p><a href="<?php echo esc_url($view['ask']['url']); ?>"><?php echo esc_html($view['labels']['more']); ?></a></p>
	<?php endif; ?>
</div>
