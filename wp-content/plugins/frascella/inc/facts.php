<?php

/**
 * The business's facts: name, role, place, VAT number, the profiles.
 *
 * One option, read on every request, edited in the panel (frascella.dev → Dati,
 * inc/admin-app.php). They are what the dynamic tags print inside native widgets, what
 * `{name}` and the other placeholders stand for in the site's sentences, what the footer
 * shows and what the structured data declares — so a changed address changes everywhere
 * at once, and is never typed into a page.
 *
 * **Never invent a fact.** An empty field is an absent fact: the footer leaves the line
 * out and the structured data leaves the key out.
 *
 * Settings → frascella.dev, the old screen, now leads to the panel.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

const FRASCELLA_OPTION_FACTS = 'frascella_facts';

/** @return array<string, string> key => label */
function frascella_fact_fields(): array
{
    return [
        'name' => __('Name', 'frascella'),
        'role' => __('Role (as the site prints it: «Software engineer»)', 'frascella'),
        'city' => __('City', 'frascella'),
        'region' => __('Region', 'frascella'),
        'country' => __('Country (two letters)', 'frascella'),
        'vat' => __('VAT number', 'frascella'),
        // Never printed on the pages (the design: contact goes through the form); the
        // privacy notice names it as the data controller's address.
        'email' => __('Email (privacy notice only)', 'frascella'),
        'linkedin' => __('LinkedIn profile (address)', 'frascella'),
        'github' => __('GitHub profile (address)', 'frascella'),
    ];
}

/** @return array<string, string> the facts, every key present (empty when unknown) */
function frascella_facts(): array
{
    $stored = get_option(FRASCELLA_OPTION_FACTS, []);
    $stored = is_array($stored) ? $stored : [];
    $out = [];
    foreach (array_keys(frascella_fact_fields()) as $key) {
        $out[$key] = trim((string) ($stored[$key] ?? ''));
    }
    if ($out['name'] === '') {
        $out['name'] = wp_specialchars_decode((string) get_bloginfo('name'), ENT_QUOTES);
    }

    return $out;
}

/**
 * The facts as they are kept: every field trimmed, an email that is not one and a profile
 * that is not an https address saved empty, never "fixed".
 *
 * @param array<mixed> $input
 * @return array<string, string>
 */
function frascella_facts_sanitize(array $input): array
{
    $out = [];
    foreach (array_keys(frascella_fact_fields()) as $key) {
        $value = sanitize_text_field((string) ($input[$key] ?? ''));
        $out[$key] = match ($key) {
            'email' => is_email($value) ? $value : '',
            'country' => strtoupper(substr($value, 0, 2)),
            'linkedin', 'github' => esc_url_raw($value, ['https']),
            default => $value,
        };
    }

    return $out;
}

// Written anywhere (the panel, WP-CLI, `update_option`), the option is cleaned the same way.
add_filter('sanitize_option_' . FRASCELLA_OPTION_FACTS, static fn ($value): array => frascella_facts_sanitize(is_array($value) ? $value : []));
