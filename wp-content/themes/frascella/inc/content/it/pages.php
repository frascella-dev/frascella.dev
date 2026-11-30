<?php

/**
 * The pages of text (design: SitePrivacy, on Article and PageHead): the privacy notice, the
 * cookie list, legal notes — any page not built in Elementor (template-parts/page-body.php).
 * Their own words are the page's text; these are only the ones the layout adds around it.
 */

declare(strict_types=1);

return [
    'page' => [
        // The mono label above the title, as an article's category.
        'kicker' => 'Info legali',

        // The table of contents beside the text: its name for screen readers, its label.
        'toc' => 'Indice',
        'tocLabel' => 'In questa pagina',

        // The date in the head, when the text does not open with its own («Aggiornata il …»).
        'updated' => 'Aggiornata il %s',

        // A table's name for screen readers when it has no caption and no heading above it.
        'table' => 'Tabella',
    ],
];
