<?php

/**
 * The services area: what its parts share (template-parts/services, steps, cards, checks,
 * price, faq).
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/**
 * A widget's section heading and the id of its title, for the section's
 * `aria-labelledby`. frascella_widget_head() names the title itself and does not say
 * how; read it back rather than build the heading a second way.
 *
 * @return array{0: string, 1: string} the heading's markup ('' without a title), its id
 */
function frascella_services_head(array $args, string $tree, string $url = ''): array
{
    $head = frascella_widget_head($args, $tree, $url);

    return [$head, preg_match('/<h[1-3][^>]*\sid="([^"]+)"/', $head, $m) ? $m[1] : ''];
}

/**
 * The `<section>` opening for a part: labelled by its heading, or by a name when it has
 * none (the cards on Servizi sit right under the page's H1).
 */
function frascella_services_section(string $class, string $id, string $name, string $extra = ''): string
{
    return '<section class="' . esc_attr($class) . '"' . $extra
        . ($id !== '' ? ' aria-labelledby="' . esc_attr($id) . '"' : ' aria-label="' . esc_attr(frascella_plain($name)) . '"')
        . '>';
}

/**
 * The services: the widget's rows, or the tree's four. A row's address is a page's path
 * in the tree (`servizi/siti-web-taranto`) and a full address from Elementor; both come
 * out as an address, or '' while the service has no page of its own.
 *
 * @return list<array{title: string, text: string, card_text: string, tags: string, url: string, link: string}>
 */
function frascella_services_items(array $args = []): array
{
    $rows = frascella_rows($args, 'items', 'services.items', ['title', 'text', 'card_text', 'tags', 'url', 'link']);
    foreach ($rows as &$row) {
        $url = trim($row['url']);
        if ($url !== '' && !preg_match('#^([a-z][a-z0-9+.-]*:|/|\#)#i', $url)) {
            $url = frascella_page_url($url);
        }
        $row['url'] = $url;
    }
    unset($row);

    /** @var list<array{title: string, text: string, card_text: string, tags: string, url: string, link: string}> $rows */
    return $rows;
}

/**
 * A service's tags, typed as one line: «Design, SEO tecnico, Core Web Vitals» (a middle
 * dot separates them too, as the design writes them).
 *
 * @return list<string>
 */
function frascella_services_tags(string $tags): array
{
    return array_values(array_filter(array_map('trim', preg_split('/\s*[,·]\s*/u', $tags) ?: [])));
}

/** Whether Elementor is drawing this part in its editor, where an empty part stays visible. */
function frascella_services_editing(): bool
{
    if (!class_exists('\Elementor\Plugin') || !isset(\Elementor\Plugin::$instance)) {
        return false;
    }
    $elementor = \Elementor\Plugin::$instance;

    return (isset($elementor->editor) && $elementor->editor->is_edit_mode())
        || (isset($elementor->preview) && $elementor->preview->is_preview_mode());
}
