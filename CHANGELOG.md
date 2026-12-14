# Changelog

What changed for the people who run frascella.dev. Up to 1.1.0 the site was a WordPress
theme and plugin released together; from 2.0.0 it is a static Astro site on GitHub Pages.

## [3.5.3] — 2026-12-14

- **The contact form stops the bots that wrote to it** (the same name asking the price in a
  different language every time): with Agenda 1.4.0 a message sent without anyone typing,
  clicking or touching the form waits in Agenda → Requests → Spam and no email arrives. A
  person without JavaScript still sees «Messaggio ricevuto»; the message is in Spam.
- **The form, a little stricter**: at least 5 seconds to fill it in (was 2), 15 minutes before
  the same address can write again (was 2), and a page left open for more than 48 hours asks
  to press «Invia il messaggio» again, with the answers kept.
- **The privacy notice** (Italian and English) says what the script on the form does and what
  is kept among the spam. On production: `tools/site.php` writes the form and the notice again.
- **With it**: Agenda 1.4.0; the other plugins as in 3.5.2. The theme and the plugin only
  change their version.

## [3.5.2] — 2026-12-14

- **The panel's fields on Banco 0.3.0**: Lavori's menus («Stato del progetto», «Fondo della
  card in Home») open Banco's own list instead of the browser's, by mouse and by keyboard;
  «Nuovo progetto» is Banco's dialog; an empty list says so in one line, aligned with the table.
- **With it**: Agenda 1.3.4, Chiaro 1.3.1, Concierge 1.2.3, Postino 0.6.2, Firma 1.2.3, Visite
  0.1.1; QR Redirect from its pull request's branch.

## [3.5.1] — 2026-12-06

- **Phones**: the panel (Lavori, Dati) and the plugins' admin pages no longer get wider than the
  screen: tables scroll inside their card, sections wrap (Banco 0.2.1).
- **With it**: Agenda 1.3.1, Chiaro 1.2.1, Concierge 1.2.1, Postino 0.6.1, Firma 1.2.1, QR Redirect
  1.0.0 from its pull request's branch.

## [3.5.0] — 2026-12-06

- **The panel on Banco.** frascella.dev → Lavori and Dati are drawn by Banco, the UI kit the
  workspace's plugins share (`@frascella-dev/banco-wp-ui-kit` 0.2.0), instead of a copy of it
  kept in the plugin: the same screens, with the kit's fixes (WordPress's menu stays in place
  on long pages, clearer field borders, the main button in the site's colour).
- **The plugins it runs with, on Banco too:** Agenda 1.3.0, Chiaro 1.2.0, Concierge 1.2.0,
  Postino 0.6.0, Firma 1.2.0; QR Redirect 1.0.0 from its pull request's branch. Nothing changes
  in what visitors see.
- The theme only changes its version: theme and plugin share one number.

## [3.4.0] — 2026-12-01

- **No Elementor script on a public page.** Elementor's and Elementor Pro's frontend scripts
  (about 90 KB, and jQuery with them) run widgets this site does not use: tabs, carousels,
  popups, sticky and motion effects. A public page now loads only the theme's script;
  Elementor's editor preview keeps them all. A page that one day needs them: return true
  from `frascella_elementor_scripts`.
- **The name under the Home's hero fits its column at load.** It was fitted from letters
  that could still report the widths of an earlier size, and came out up to 20% wider than
  its column (clipped) until the window was resized; Elementor's script had hidden it by
  firing a resize. The letters are now measured on a hidden copy of the word.
- **Categories introduce themselves.** Each category has a description, in Italian and in
  English: the sentence under its title and its meta description (tools/site/; written only
  where a category has none).
- **The Servizi page names what it offers.** Its H1 is «Siti web, app e backend: cosa posso
  fare per te» («Websites, apps and backends: what I can do for you») and its search title
  «Sviluppo siti web e app a Taranto» («Website and app development in Taranto»), 49 and 54
  characters with the brand, instead of 74 and 79.

## [3.3.0] — 2026-12-01

- **A lighter `<head>`.** Before the first paint a page now waits for three stylesheets
  instead of eight, and for no script:
  - Polylang's two switcher stylesheets are gone: the header draws its own switcher;
  - Elementor's per-page stylesheets (the kit's, each page's) and the plugin's corrections
    to Elementor (`assets/elementor.css`, under 4 KB) are printed in the page. Elementor's
    «CSS print method» is now always «internal», decided by the plugin;
  - jQuery and jQuery Migrate load at the end of the page, with Elementor's scripts, the
    only ones that use them;
  - the text's font (Archivo) is preloaded with the stylesheets instead of found after them.
- **The doodles' paths written once.** Each marker circle and underline drew its own 4–6 KB
  of path; the paths are now in one sprite at the end of the page and every doodle draws
  them with `<use>`. The Home goes from about 126 KB of inline SVG to 56 KB (24 KB of it the
  sprite). Where no page prints the sprite (a fragment Elementor's editor asks for, the
  standalone error pages) a doodle still carries its own paths.
- **Categories describe themselves.** A category with no description of its own says, in its
  language, «Gli articoli su Backend del blog di frascella.dev…» (for the Backend category) instead of repeating the
  Home's.
- **English pages show English alt text.** A picture in an article's text whose alt is the
  Italian one (as the translation copies it) is shown with its English alt on the English
  page, when the picture has one.
- **«Realizzazione siti web».** The main service page (/servizi/siti-web-taranto/) is titled
  «Realizzazione siti web a Taranto» in search results, its description and first sentence
  say it, and its `Service` is «Realizzazione di siti web su misura» (tools/site/).

## [3.2.0] — 2026-11-30

- **Pictures in WebP.** Every size WordPress makes from a PNG or JPEG upload is WebP at
  quality 80, the `-scaled` copy of a big picture (the file the site shows) too; the
  original stays as uploaded. Only where the server's image editor writes WebP (GD or
  Imagick: both do, locally and in production). Pictures uploaded before are converted with
  `wp media regenerate <ids> --skip-delete`, which keeps the old files for the links that
  still name them.
- **An article shares with its cover.** `og:image` and the new `twitter:image` are the
  article's featured image, with its alt text in the page's language, instead of the site's
  card; an article with no cover shares the blog's card in its language.
- **Only the cover loads first.** On an article the cover is the one picture with
  `fetchpriority="high"`; the pictures in the text load lazily, with no priority.
- **Short titles for search results.** An article's (or a page's) SEO title,
  `_frascella_seo_title`, is registered like a project's (schema, permission on that post)
  and written by an assistant through Concierge; its instructions now ask for one of at most
  44 characters on every article. A long title with no SEO title now goes without
  « | frascella.dev», which Google would cut anyway.
- **The projects' screenshots say what they show.** The cards on the Home and in Lavori print
  the picture's alt text in the page's language instead of an empty one. The panel edits
  each picture's alt text in Italian and English (Lavori → a project → Immagini e video, and
  the gallery), and a new Concierge tool, `media_alt_languages`, writes it in every language
  (Concierge's own media_update writes only the Italian).

## [3.1.1] — 2026-11-30

- **No more made-up pages for a tag or a month.** /tag/<word>/ and /2026/11/ answered with a
  plain list WordPress makes up: no heading, the home's description, open to the index. The
  blog is sorted by category and nothing links to a tag or a month, so they now lead to the
  blog in their language for good (301), as author archives already did. A tag stays a word
  an article carries.
- **Articles out in the same second keep one order.** An article and its translation, or a
  batch, published together swapped places from one request to the next (on the Home's
  latest three too), and could show on two pages of the blog or on none: the newer id now
  comes first among them.

## [3.1.0] — 2026-11-30

- **A panel of its own: frascella.dev → Lavori and Dati.** In the admin menu, with the same
  look as Agenda, Chiaro, Postino and Sevenink. Lavori lists the projects in the site's
  order (drag a row, or use the arrows) and opens each one on its own page: what every
  language shares (status, address, year, stack, kinds, the card's ground), each language's
  words, the case study's facts (client, role, «In una riga», what was done, the results,
  the gallery), the pictures and the loop, the search engine lines. An English name makes
  the English translation. Dati is the business's facts, once Settings → frascella.dev
  (that address now leads here). The project's editor keeps the case study's text, with a
  box that leads to the panel instead of the old list of fields.
- **An assistant can write the projects through Concierge (MCP).** The project's fields are
  registered in the REST API, so Concierge's tools (content_create, content_update,
  translation_create, media_upload) create and edit a project and its case study; the
  instructions every MCP client receives, and a project read with content_get, explain each
  field and its format.
- **A field that is the same in every language follows by itself.** Status, address, year,
  stack, cover, loop and ground, changed on one language, change on the other — from the
  panel, from Concierge or from WP-CLI.
- **The plugin's zip carries the built panel** (`build/`, from `src/` with
  `@wordpress/scripts`); `bin/setup` and `bin/build-zips` build it. A new suite,
  `npm run test:panel`, checks the panel and the MCP writes.

## [3.0.6] — 2026-11-30

- **The article cards leave no empty slot.** The design's grid made as many 360px columns
  as fit: four on a wide screen, where the Home's three latest articles left the fourth
  slot empty, and a last row that was not full left the rest of it bare. Now there are at
  most three columns, and the cards of a last row that is not full share the whole row
  (on a tablet the Home shows two cards and the third across). A new suite,
  `npm run test:grid`, checks it at 1000, 1440 and 1728px.
- **The pressed category chip's count is readable.** The number beside «Tutti» (or the
  category being read) was at 70% on Ultramarine, 3.8:1: now in full, over 4.5:1.

## [3.0.5] — 2026-11-30

- **A code block without a name no longer has an empty band above the code.** The design
  leaves 44px at the top for the block's label («tokens.json · estratto»); a block not
  renamed in List View has no label, and now has 24px above as below.

## [3.0.4] — 2026-11-30

- **The SVG icon is valid again.** Its source (`design/icon.svg`, `design/icon-square.svg`) had
  «» in Latin-1 inside a comment, so `favicon.svg` was not valid UTF-8 and no browser could
  draw it: a browser that prefers the SVG icon, or a panel that lists the site's icon,
  showed a broken image. The SEO tests now read every icon the head names.

## [3.0.3] — 2026-11-30

- **A page that is not there has no canonical** (nor `og:url`): the 404 says only noindex.
- **The manifest is `manifest.json`**, served as JSON by any server (the `.webmanifest`
  extension went out as `application/octet-stream`).
- **A first install keeps the projects' shared fields.** Linking a new English project made
  Polylang copy its empty address, status, year, stack, cover and loop onto the Italian one;
  the seed now keeps them in both languages.

## [3.0.2] — 2026-11-30

- **Shorter descriptions** for the home pages (Italian and English), within the length a
  search result shows.
- **The WordPress landing page leads to the works** («Guarda i lavori», /lavori/) until the
  Sevenink case study is written, instead of a link that redirected.

## [3.0.1] — 2026-11-30

- **New requests go to the inbox typed in Agenda's settings**, which may be a private one;
  the people who write only ever see the public address (info@frascella.dev) as the
  Reply-To of an email to them.
- **Postino's newsletter is off in code.** Postino is only the site's mail server; with its
  newsletter on (its default) it opened a public subscribe route that collects email
  addresses, which the site does not have and the privacy notice does not name.

## [3.0.0] — 2026-11-30

The site, rebuilt on WordPress from the design «Emanuele Frascella • Brand Identity» and its
design system «frascella.dev · Design System» (v5 «Mosso»): multi-page and SEO-first.

- **Pages:** Home, Lavori (+ a case study per project), Servizi (+ the landing page «Siti web su
  misura a Taranto», the model for one per service and place), Blog (+ articles, written in the
  block editor), Chi sono, Contatti. Each has one H1 with the phrase people search for, a title
  «Phrase | frascella.dev», a description, and structured data: the person, a
  ProfessionalService serving Taranto, Puglia and Italy, the breadcrumb, and what the page is
  (a Service, a BlogPosting, a CreativeWork, a profile, a contact page, the questions).
- **The look:** Bone and Sand, Ink, one Ultramarine accent; Archivo (variable, width axis) and
  Geist Mono, served by the site; the EF monogram alone; marker doodles that draw themselves;
  the portrait in WebGL, the kinetic surname, the stack as a box of balls to throw; a custom
  cursor and magnetic buttons. Everything at rest under reduced motion.
- **Contact through the form** (Agenda), no email address or phone number on the pages;
  questions from Chiaro.
- **Built from Bottega:** the `frascella` theme (draws) and plugin (projects, widgets, SEO
  fields, the facts), Elementor and Polylang (Italian, and English under /en/).
- **Design v5, from the owner's review:** highlight lines draw once as they come into view
  (never undrawn on the way back up), circles larger and under the words; the hero without
  caption or «Muovimi»; service titles no longer widen on hover; a taller footer with the mark
  above the claim, no watermark.
- **From the owner's second review:** CloudGround and Skeda named by the owner's role
  («Fondatore», «Cofondatore»), «prodotti software» instead of «prodotti miei»; Skeda's card
  leads to skeda.fit; the blog ships empty, for the owner to write (the design's article is
  now a test fixture); the years of writing code counted from 2018 («8+»); the privacy
  notice names OVHcloud for hosting and Zimbra mail, and 14 days for the access logs; the phone menu's button
  is the icon alone and its sheet has no services; article tables stack on a phone; the
  custom cursor grows by its size, so its ring stays sharp; the 403's hand redrawn as a hand (one outline, knuckles, the thumb folded across with its nail, the wrist in the cuff).
- **Fixed:** on a first install the blog's categories answered 404 (the seed set the category
  base after WordPress had read it).
- **GitHub Pages is off:** the old static site is no longer published from this repository.

## [2.0.0] — 2026-10-11

The site, rebuilt as a static Astro site and published on GitHub Pages.

- **No server.** The pages are built once and served by GitHub Pages: no WordPress, no
  database, no plugins to update. The look, the words, the 3D desk and the icons are the same.
- **Email instead of the form.** The contact poster ends with the address; there is no
  contact form and no Agenda any more.
- **No statistics.** The Analytics tracker and its consent banner are gone: the site sets no
  cookie and stores nothing in the browser.
- **Privacy notice, short.** What the site does not collect, what GitHub Pages logs (the
  visitor's IP address, for security), and what happens to an email.
- **The record is silent.** The turntable still turns and its arm still moves; the vinyl
  crackle and the header's «audio on / off» are gone.
- **An owl on the desk.** A small owl, in the router's colours, sits between the plant and the
  router: touched (or with its switch on Tab) it flies out of the frame and back, turns in the
  air and lands on its spot, never touching anything on the desk. Nothing moves under reduced
  motion.
- **A fourth project: CloudGround**, after seveninktattoo.it: the hosting control panel for
  Ubuntu (Go, Vue), public on GitHub, with its site at cloudground.it. On the desk its home page
  shows on the laptop's screen like the others'.
- **Checks.** `npm test` checks every page in a browser, in both languages, on a desktop and a
  phone: script errors, failed requests, other hosts, cookies, axe, the desk in WebGL, the
  owl's flight measured against everything on the desk.

## [1.1.0] — 2026-10-01

- **Portfolio is only the projects.** The "Impostazioni" tab is gone: the name, the VAT
  number, the place, the contacts and the profiles were settings nobody needed. What visitors
  read is typed where they read it, in Elementor: the footer's lines are its fields, and so
  are the GitHub and LinkedIn addresses (empty, no link). The page titles and the search
  engines' data read who the site belongs to from the theme (`inc/content/who.php`).
- **Footer fields take `{year}`**, so a typed "© {year} …" stays current.
- **Contact requests** are emailed to the address set in Agenda, or to the site's admin email.
- The Elementor dynamic tags ("Fact", "Contact link") are gone with the settings.

**Install:** `frascella-plugin-1.1.0.zip` and `frascella-theme-1.1.0.zip`. **Data:** on first
load the plugin deletes the old settings (`frascella_facts`) and the `frascella_manage`
capability; then `tools/site.php` types the profiles into the footer, in each language.
**Tested with** the same versions as 1.0.0.

## [1.0.2] — 2026-10-01

- **The site's icons.** The EF monogram as favicon (`.ico` and SVG), Apple touch icon and web
  app manifest (192, 512 and maskable), shipped with the theme. On deploy, `favicon.ico` and
  `apple-touch-icon.png` are also copied to the web root, which browsers ask for directly.
- **Privacy notice, ready for the statistics banner.** The notice now reads from the live
  tracker whether the consent banner is published, and describes the cookies only then. Checked
  against the Analytics code: it now says that only the totals remain after the 13 months, that
  withdrawing consent applies from then on, and that a form event records which form was sent.

**Install:** `frascella-plugin-1.0.2.zip` and `frascella-theme-1.0.2.zip` (no data changes),
then `tools/site.php rebuild` for the notice. **Tested with** the same versions as 1.0.0.

## [1.0.1] — 2026-10-01

- **Privacy notice: the logs as the server keeps them.** The site's access and error logs are
  kept 7 days, as the OVHcloud server (CloudPanel) is set; the web server's own error log, which
  can contain an IP address, up to 14 days. The notice said 14 days for everything.
- **Repository.** The previous site's code is gone, and the project is worked on `main` only.

**Install:** `frascella-plugin-1.0.1.zip` and `frascella-theme-1.0.1.zip` (no data changes from
1.0.0). **Tested with** the same versions as 1.0.0.

## [1.0.0] — 2026-10-01

The site, rebuilt on WordPress: the first release of the `frascella` theme and plugin.

- **The home page is the "manifesto".** A dark sheet with the big words cut out of it, and a
  3D desk at night behind it, visible through the letters. Sections: opening, the desk,
  services (platforms, apps, integrations), three projects shown on the laptop's screen,
  about, contact, and a colophon footer.
- **The desk can be touched.** In "la scrivania" the lamp, the turntable, the mug, the
  tablet (you can draw on it), the phone and the plant respond to a click. Keyboard users
  reach the same objects with the switches that appear on Tab. The record plays a vinyl
  crackle; "audio on / off" in the header stops it.
- **Loads the words first.** Text and layout are on screen before the 3D scene; the desk
  fades in through the letters when it is ready, and still pictures take its place where
  WebGL is missing.
- **Italian and English.** Italian on `/`, English on `/en/`, written separately. The
  phone's menu opens as an animated overlay.
- **Portfolio in the admin.** A "Portfolio" section, built like the other plugins:
  - **Progetti:** the projects shown on the home page, one tab per language, drag to
    reorder, drafts;
  - **Impostazioni:** the business's facts (name, VAT number, city, email, profiles).

  The projects moved from posts to their own table; the upgrade copies them on first load.
- **Contact through Agenda.** The form is Agenda's, drawn by the theme; requests go to the
  email set in Portfolio → Impostazioni.
- **Visit statistics with the owner's Analytics.** The "Analytics for WordPress" plugin
  loads the tracker from analytics.frascella.dev; the privacy notice describes exactly what
  it counts.
- **Privacy notice** in both languages, written from the code: the contact form, the
  statistics, the cookies, the hosting (OVHcloud, Strasbourg) and the 14-day access-log
  retention.

**Install:** `frascella-plugin-1.0.0.zip` and `frascella-theme-1.0.0.zip`.
**Tested with:** WordPress 7.1.2, Elementor 4.3.2, Elementor Pro 4.2.3, Polylang 3.8.10,
Agenda 1.2.0, Analytics for WordPress 1.0.0.

**Before deploying:** check the server's log rotation against the privacy notice (see
`docs/guidelines/10-release-and-deploy.md`, "The server").
