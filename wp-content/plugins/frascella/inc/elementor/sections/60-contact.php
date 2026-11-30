<?php

/**
 * The contact page: the form, what happens after sending, LinkedIn and GitHub (design:
 * SiteContatti). A widget because the form is another plugin's behaviour (Agenda's
 * `contatti`) and the channels are the business's facts.
 *
 * The form's own words (labels, refusals, the confirmation) are Agenda's, changed in its
 * builder: the consent sentence is recorded word for word, so it has one home.
 */

declare(strict_types=1);

defined('ABSPATH') || exit;

return [
    'contact' => [
        'title' => __('Contact form', 'frascella'),
        'icon' => 'eicon-form-horizontal',
        'part' => 'contact',
        'entry' => 'site',
        'keywords' => ['contact', 'form', 'agenda', 'linkedin', 'github', 'contatti'],
        'note' => __('The form is Agenda’s «contatti»: its fields, messages and confirmation are changed in Agenda → Forms. LinkedIn and GitHub come from Settings → frascella.dev. Each field below starts from the site’s words; empty, it says them.', 'frascella'),
        'texts' => [
            'contact.label' => [__('Section’s name for screen readers', 'frascella'), 't'],
            'contact.next' => [__('Steps: label («Cosa succede dopo»)', 'frascella'), 't'],
            'contact.steps.0.title' => [__('Step 1: title', 'frascella'), 'h'],
            'contact.steps.0.text' => [__('Step 1: text', 'frascella'), 'a'],
            'contact.steps.1.title' => [__('Step 2: title', 'frascella'), 'h'],
            'contact.steps.1.text' => [__('Step 2: text', 'frascella'), 'a'],
            'contact.steps.2.title' => [__('Step 3: title', 'frascella'), 'h'],
            'contact.steps.2.text' => [__('Step 3: text', 'frascella'), 'a'],
            'contact.social' => [__('Channels: label («Mi trovi anche qui»)', 'frascella'), 't'],
            'contact.again' => [__('After sending: the button to write again', 'frascella'), 't'],
        ],
    ],
];
