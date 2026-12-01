<?php

/**
 * The blog (design: SiteBlog, SiteArticolo): its categories. The articles are the owner's
 * to write, so the site ships with none (the blog shows its empty state, the Home leaves
 * its blog section out).
 *
 * Only with `demo` (the tests, tests/e2e/run.mjs): the design's article — «WordPress o sito
 * su misura?», in block markup, every element the article's artboard shows — and the five
 * more the design lists, published as placeholders («[Articolo da scrivere]»). A
 * placeholder is out of the index and the sitemap (`_frascella_placeholder`,
 * inc/area-blog.php). Every one is marked `_frascella_demo`, and so is its English copy
 * (70-english.php), so the tests can delete them all.
 *
 * The article's words are the design's, verbatim, but for «La terza via»: the site is
 * built with WordPress, Elementor and a theme of its own, so the section names the theme
 * and its tokens.json, never a block theme, theme.json or «senza page builder».
 *
 * Created once; with `rebuild` (and `demo`) the written article's text is set again.
 */

defined('ABSPATH') || exit;

/*
 * The categories, in the order of the chips, each with its description: the sentence under
 * the category page's title and its meta description (120–160 characters). Written once,
 * when a category has none: the owner's own wording, typed later, is kept.
 */
$cats = [];
$categories = [
    'wordpress' => ['WordPress', 'WordPress nella pratica: quando conviene sceglierlo, come tenerlo sicuro e aggiornato, cosa fare quando PHP arriva a fine supporto o un plugin ha una falla.'],
    'prestazioni' => ['Prestazioni', 'Perché un sito è lento e come si rende più veloce: immagini, cache, hosting e Core Web Vitals, con le correzioni che contano per chi lo visita.'],
    'seo' => ['SEO', "Farsi trovare su Google, soprattutto da chi cerca in zona: SEO locale, Search Console, aggiornamenti di Google e come leggere i dati prima di cambiare qualcosa."],
    'backend' => ['Backend', "Quello che sta dietro un sito o un'app: server, API, database e container, con le scelte che faccio nei progetti piccoli e il motivo di ciascuna."],
    'sviluppo-web' => ['Sviluppo web', "Come nasce un sito o un'app su misura: costi, tempi, accessibilità, obblighi di legge e cosa chiedere a chi lo costruisce prima di firmare un preventivo."],
];
foreach ($categories as $slug => [$name, $description]) {
    $term = get_term_by('slug', $slug, 'category');
    if ($term instanceof WP_Term) {
        $cats[$slug] = (int) $term->term_id;
        if (trim($term->description) === '') {
            wp_update_term($cats[$slug], 'category', ['description' => $description]);
        }
    } else {
        $made = wp_insert_term($name, 'category', ['slug' => $slug, 'description' => $description]);
        $cats[$slug] = is_array($made) ? (int) $made['term_id'] : 0;
    }
    if ($cats[$slug] > 0 && function_exists('pll_set_term_language')) {
        pll_set_term_language($cats[$slug], 'it');
    }
}

if (empty($demo)) {
    return;
}

/* Block markup, as the block editor saves it (so the editor opens it without a warning). */
$p = static fn (string $html): string => "<!-- wp:paragraph -->\n<p>{$html}</p>\n<!-- /wp:paragraph -->";
// An H2 with its anchor and, as the block's name, its short line in the table of contents.
$h2 = static fn (string $id, string $text, string $short): string => '<!-- wp:heading ' . wp_json_encode(['metadata' => ['name' => $short]], JSON_UNESCAPED_UNICODE) . " -->\n<h2 class=\"wp-block-heading\" id=\"{$id}\">{$text}</h2>\n<!-- /wp:heading -->";
$list = static function (array $items, bool $ordered = false): string {
    $tag = $ordered ? 'ol' : 'ul';
    $li = array_map(static fn (string $item): string => "<!-- wp:list-item -->\n<li>{$item}</li>\n<!-- /wp:list-item -->", $items);

    return '<!-- wp:list' . ($ordered ? ' {"ordered":true}' : '') . " -->\n<{$tag} class=\"wp-block-list\">" . implode("\n\n", $li) . "</{$tag}>\n<!-- /wp:list -->";
};
$quote = static fn (string $text): string => "<!-- wp:quote -->\n<blockquote class=\"wp-block-quote\">" . $p($text) . "</blockquote>\n<!-- /wp:quote -->";
$table = static function (array $head, array $rows): string {
    $cells = static fn (array $row, string $tag): string => '<tr>' . implode('', array_map(static fn (string $c): string => "<{$tag}>{$c}</{$tag}>", $row)) . '</tr>';

    return "<!-- wp:table {\"hasFixedLayout\":false} -->\n<figure class=\"wp-block-table\"><table><thead>" . $cells($head, 'th') . '</thead><tbody>'
        . implode('', array_map(static fn (array $row): string => $cells($row, 'td'), $rows)) . "</tbody></table></figure>\n<!-- /wp:table -->";
};
// A code block, its name the label on Ink; escaped as the block escapes (only & and <).
$code = static fn (string $name, string $text): string => '<!-- wp:code ' . wp_json_encode(['metadata' => ['name' => $name]], JSON_UNESCAPED_UNICODE) . " -->\n<pre class=\"wp-block-code\"><code>" . str_replace(['&', '<'], ['&amp;', '&lt;'], $text) . "</code></pre>\n<!-- /wp:code -->";
// A group in the «Callout» style, its name the label.
$callout = static fn (string $name, string $text): string => '<!-- wp:group ' . wp_json_encode(['metadata' => ['name' => $name], 'className' => 'is-style-callout'], JSON_UNESCAPED_UNICODE) . " -->\n<div class=\"wp-block-group is-style-callout\">" . $p($text) . "</div>\n<!-- /wp:group -->";

// An honest excerpt of the theme's own tokens.json (wp-content/themes/frascella).
$tokens = <<<'JSON'
{
  "colors": {
    "ink": { "value": "#12150f", "label": "Ink — text" },
    "ultramarine": { "value": "#2b36e8", "label": "Ultramarine — the accent" },
    …
  },
  "fonts": {
    "sans": { "family": "Archivo", … },
    "mono": { "family": "Geist Mono", … }
  },
  "vars": { "space-4": "16px", "radius-md": "22px", … },
  "kit": { "colors": { "primary": "ink", "accent": "ultramarine", … } }
}
JSON;

$written = implode("\n\n", [
    $h2('a-domanda', 'La domanda giusta non è “quale tecnologia”', 'La domanda giusta'),
    $p('Quando un cliente mi chiede se fare il sito con WordPress o “programmato da zero”, di solito sta cercando di capire un’altra cosa: <strong>quanto spenderà, quanto sarà libero di cambiarlo e quanto durerà</strong>. La tecnologia viene dopo.'),
    $p('Entrambe le strade possono dare un sito veloce, bello e ben posizionato su Google. Cambiano i costi nel tempo, chi può mettere le mani sui contenuti e quanto è facile aggiungere funzioni domani.'),
    $h2('a-wordpress', 'Quando WordPress è la scelta giusta', 'Quando scegliere WordPress'),
    $p('WordPress fa girare una fetta enorme del web per un motivo semplice: chiunque può aggiornare testi, immagini e articoli da un pannello che conosce già. È la scelta giusta quando:'),
    $list([
        'pubblichi spesso contenuti, come notizie, articoli o nuovi lavori;',
        'vuoi essere autonomo sulle modifiche, senza chiamarmi per una virgola;',
        'ti servono funzioni standard come blog, moduli o un piccolo negozio, che esistono già e sono collaudate.',
    ]),
    $p('Il rischio non è WordPress in sé, ma come viene usato: temi da migliaia di opzioni, page builder pesanti e venti plugin per fare cose che bastavano poche righe di codice.'),
    $h2('a-misura', 'Quando conviene un sito su misura', 'Quando conviene il su misura'),
    $p('Un sito scritto su misura, statico o con un framework moderno, ha senso quando i contenuti cambiano poco e conta soprattutto l’esperienza: animazioni particolari, interazioni, prestazioni estreme. È anche la strada giusta quando il sito è in realtà <strong>un’applicazione</strong>: prenotazioni con regole complesse, aree riservate, integrazioni con gestionali.'),
    $quote('Non scelgo la tecnologia che preferisco io: scelgo quella che ti costerà meno fra tre anni.'),
    $h2('a-confronto', 'Il confronto, voce per voce', 'Il confronto, voce per voce'),
    $table(['Voce', 'WordPress su misura', 'Sito scritto da zero'], [
        ['Aggiornare i contenuti', 'Da solo, dal pannello', 'Serve lo sviluppatore, o un CMS esterno'],
        ['Costo iniziale', 'Medio', 'Medio-alto'],
        ['Manutenzione', 'Aggiornamenti periodici necessari', 'Minima se statico'],
        ['Prestazioni', 'Ottime, se il tema è leggero', 'Ottime'],
        ['Funzioni future', 'Plugin collaudati o codice su misura', 'Tutto da sviluppare'],
    ]),
    $h2('a-terza', 'La terza via: WordPress con un tema su misura', 'La terza via'),
    $p('Nella maggior parte dei casi propongo una via di mezzo: <strong>WordPress, ma con un tema scritto da me</strong>. Il cliente ha il pannello che conosce, io controllo ogni riga di codice che arriva al browser. Colori, caratteri e spaziature stanno in un unico file, <code>tokens.json</code>, che l’editor legge: così ti propone solo le scelte coerenti con il tuo marchio.'),
    $code('tokens.json · estratto', $tokens),
    $p('Il risultato è un sito che si aggiorna come un WordPress qualsiasi, ma che si carica come un sito statico. È lo stesso approccio con cui ho costruito questo sito.'),
    $h2('a-decido', 'Come decido con i miei clienti', 'Come decido con i clienti'),
    $p('Prima di scegliere faccio sempre tre domande:'),
    $list([
        '<strong>Chi aggiornerà il sito, e quanto spesso?</strong> Se la risposta è “tu, ogni settimana”, WordPress parte avvantaggiato.',
        '<strong>Il sito deve solo informare, o deve fare qualcosa?</strong> Più logica serve, più conviene il codice su misura.',
        '<strong>Quanto vuoi spendere ogni anno, non solo oggi?</strong> Hosting, aggiornamenti e modifiche contano quanto il preventivo iniziale.',
    ], true),
    $callout('In breve', 'Contenuti che cambiano spesso: WordPress con tema su misura. Esperienza particolare o vera applicazione: codice su misura. Nel dubbio, parliamone: in mezz’ora capiamo quale strada ti fa spendere meno.'),
]);

$todo = $p('[Articolo da scrivere]');

// Newest first, as the design's grid: the written article leads.
$articles = [
    ['wordpress-o-sito-su-misura', 'wordpress', 'WordPress o sito su misura? Come scegliere senza sprecare budget', 'Le tre domande che faccio a ogni cliente prima di scegliere, e cosa cambia nel tempo per costi, velocità e libertà.', $written],
    ['perche-il-sito-e-lento', 'prestazioni', 'Perché il tuo sito è lento (e come si sistema)', 'Immagini enormi, plugin di troppo, hosting sbagliato: i colpevoli più comuni e le correzioni che funzionano davvero.', $todo],
    ['seo-locale-taranto', 'seo', 'SEO locale a Taranto: le basi che quasi nessuno cura', 'Scheda Google, dati strutturati, pagine per zona: come farsi trovare da chi cerca proprio qui.', $todo],
    ['core-web-vitals', 'prestazioni', 'Core Web Vitals spiegati senza gergo', 'Cosa misurano LCP, INP e CLS, perché a Google importano e come leggerli nel tuo sito.', $todo],
    ['docker-piccoli-progetti', 'backend', 'Docker per piccoli progetti: quando ha senso', 'Container per un sito vetrina? A volte sì, a volte è solo complessità in più. Ecco come decido.', $todo],
    ['quanto-costa-un-sito-web', 'sviluppo-web', 'Quanto costa un sito web: le voci da conoscere', 'Progetto, sviluppo, contenuti, hosting, manutenzione: cosa c’è dietro un preventivo, voce per voce.', $todo],
];

// The block markup goes in as written here: WP-CLI runs as nobody, and nobody's content
// would go through kses.
kses_remove_filters();
foreach ($articles as $i => [$slug, $cat, $title, $excerpt, $content]) {
    $placeholder = $content === $todo;
    $data = [
        'post_type' => 'post',
        'post_status' => 'publish',
        'post_title' => $title,
        'post_name' => $slug,
        'post_excerpt' => $excerpt,
        'post_content' => $content,
        'post_category' => [$cats[$cat]],
        'comment_status' => 'closed',
        'ping_status' => 'closed',
    ];
    $post = get_page_by_path($slug, OBJECT, 'post');
    if ($post instanceof WP_Post) {
        $id = (int) $post->ID;
        if (!empty($rebuild) && !$placeholder) {
            wp_update_post(wp_slash(['ID' => $id] + $data));
        }
    } else {
        $id = (int) wp_insert_post(wp_slash($data + ['post_date' => wp_date('Y-m-d H:i:s', time() - $i * DAY_IN_SECONDS)]));
        // Marked once, when created: whoever writes it later unticks the box, and a second
        // run must not tick it again.
        if ($id > 0 && $placeholder) {
            update_post_meta($id, '_frascella_placeholder', '1');
        }
        if ($id > 0) {
            update_post_meta($id, '_frascella_demo', '1');
        }
    }
    if ($id > 0 && function_exists('pll_set_post_language')) {
        pll_set_post_language($id, 'it');
    }
}
kses_init();

// The written article: the words its title underlines.
$main = get_page_by_path('wordpress-o-sito-su-misura', OBJECT, 'post');
if ($main instanceof WP_Post) {
    update_post_meta($main->ID, '_frascella_scrib', 'sprecare budget');
}
