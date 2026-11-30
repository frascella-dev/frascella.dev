<?php

/**
 * The home area (design: SiteHome, SiteChiSono): the list of tools the stack playground and
 * the toolset both draw from.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

/** The kinds of tool, in the order of the legend and of the toolset's columns. */
const FRASCELLA_STACK_KINDS = ['lang', 'fw', 'data', 'infra'];

/**
 * Every tool of the stack (stack.balls in the theme's words), cleaned: its name, the
 * ball's size in em, its kind, what it is for, whether it is the grin, whether it is a
 * ball at all, and its name in the toolset.
 *
 * @return list<array{t: string, s: float, c: string, d: string, mask: bool, ball: bool, tool: string}>
 */
function frascella_stack_tools(): array
{
    $tools = [];
    foreach ((array) frascella_t('stack.balls', []) as $row) {
        if (!is_array($row) || trim((string) ($row['t'] ?? '')) === '') {
            continue;
        }
        $name = trim((string) $row['t']);
        $tools[] = [
            't' => $name,
            's' => max(3.0, (float) ($row['s'] ?? 7)),
            'c' => (string) ($row['c'] ?? ''),
            'd' => (string) ($row['d'] ?? ''),
            'mask' => !empty($row['mask']),
            'ball' => ($row['ball'] ?? true) !== false,
            'tool' => trim((string) ($row['tool'] ?? '')) ?: $name,
        ];
    }

    return $tools;
}

/**
 * The toolset's columns: each kind with its tools, the grin left out (it is no tool).
 *
 * @return array<string, list<string>> kind => names
 */
function frascella_stack_by_kind(): array
{
    $kinds = array_fill_keys(FRASCELLA_STACK_KINDS, []);
    foreach (frascella_stack_tools() as $tool) {
        if (!$tool['mask'] && isset($kinds[$tool['c']])) {
            $kinds[$tool['c']][] = $tool['tool'];
        }
    }

    return array_filter($kinds);
}

/**
 * A widget's section heading, as frascella_widget_head() prints it, together with the id
 * of its title — what the section's `aria-labelledby` names.
 *
 * @return array{0: string, 1: string} the heading's markup, the title's id ('' without a title)
 */
function frascella_home_head(array $args, string $tree, string $url = ''): array
{
    $get = static fn (string $key): string => (string) frascella_arg($args, 'h_' . $key, frascella_s($tree . '.' . $key));
    $title = $get('title');
    $id = $title !== '' ? frascella_id($title) : '';
    $h = [
        'num' => $get('num'),
        'label' => $get('label'),
        'title' => $title,
        'aside' => $get('aside'),
        'link' => $get('link'),
        'url' => frascella_url_arg($args, 'h_url') ?: $url,
        'id' => $id,
    ];

    return [frascella_section_head($h), $id];
}

/** A size in em for an inline style, whatever the locale's decimal point. */
function frascella_em(float $size): string
{
    return rtrim(rtrim(number_format($size, 2, '.', ''), '0'), '.') . 'em';
}
