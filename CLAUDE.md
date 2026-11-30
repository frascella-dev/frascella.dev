# frascella.dev

A WordPress site built from [Bottega](https://github.com/frascella-dev/bottega):
- a **theme that draws** (`wp-content/themes/frascella`);
- a **plugin that remembers and composes** (`wp-content/plugins/frascella`);
- **Elementor** for the pages, **Polylang** for the languages (Italian, English);
- the look is the design system «frascella.dev · Design System» (v5 «Mosso»).

## Project

- **Business:** Emanuele Frascella, software engineer, freelance, Taranto (Puglia). P.IVA
  03462650734. Siti web e app su misura for local businesses and professionals; products of his
  own (CloudGround, Skeda as co-founder). He builds client sites with WordPress **and Elementor**
  (Bottega): the site never claims «senza page builder».
- **Languages:** it (default, on the root) and en (British English, under /en/, English slugs:
  /en/work/, /en/services/websites-taranto/…). The words are `inc/content/it/` and `en/`, key for
  key; the English pages, projects, article and questions are copied from the Italian ones by
  `tools/site/70-english.php` (a word it does not know is a warning, never a guess), the menus
  by `99-english-menus.php`;
  the form speaks both in tools/agenda/contatti.json; the notice is tools/privacy-en.html.
  The header's «IT · EN» selector leads to the same page in the other language
- **Domain:** frascella.dev, live since 2026-11-30 (www and http redirect to it). The code is
  on `main`; the old static site (Astro) is in the history, last at 8544d25
- **Production:** a CloudGround VPS at OVHcloud, deployed with the `release-deploy` skill.
  The site is `~/current` for the SSH user (WP-CLI runs there); `wp-config.php` and
  `uploads` are in `~/shared`. Upload with `scp` (`-r` for a folder) to `~/tmp/deploy`,
  chmod 700, deleted afterwards: the shell is sandboxed and `tar` cannot write. The content
  is laid out by `tools/site.php` (`wp eval-file`). Touch nothing else on CloudGround; never
  passwords here
- **Plugins it runs with:** Elementor, Elementor Pro (Theme Builder optional), Polylang,
  Agenda (the contact form), Chiaro (the questions), Concierge (the MCP server: an assistant
  writes projects and case studies, `inc/concierge.php`); Postino in production only, for the
  site's outgoing mail through the owner's SMTP (no newsletter)
- **The admin panel:** frascella.dev → Lavori (the projects: order, words per language, case
  study facts, pictures, loop) and Dati (the business's facts). A React app in the plugin
  (`src/` → `build/`), with the same UI as the workspace's plugins; any new admin screen too
- **The site's email address:** info@frascella.dev, the only public one: the privacy notice
  and the Reply-To of every email to the people who write. Never printed on the pages (the
  design: contact only through the form). New requests go to the inbox typed in Agenda's own
  settings on the site (the owner's personal address, set only there); `inc/agenda.php`
  keeps it out of every Reply-To. The owner's personal address is never published, in the
  site or in this repository
- **Laws that apply:** GDPR + Italian Codice Privacy, Garante cookie guidelines 2021 (no
  analytics, no third-party fonts or scripts)
- **Register of the words:** the design's: first person, warm, concrete, a touch of
  self-irony; Italian, «tu»; no superlatives, no exclamation marks in headings, no emoji;
  missing material is a visible `[placeholder]`, never an invented number, client or result
- **Design:** canvas «Emanuele Frascella • Brand Identity» (claude.ai artifact
  MFqS15DnyHNuqgyQ7q82ur, page «Sito web») and «frascella.dev · Design System» (artifact
  GtbVQtwii9fx3UUFsymiNZ). The system's CSS is `assets/src/css/ds/bundle.css`, verbatim:
  WordPress adjustments go in `wp*.css`, never in it
- **SEO goal:** software and web development in Taranto and in Puglia: one H1 with the page's
  phrase, «Phrase | frascella.dev» titles (`_frascella_seo_title`), landing pages per service
  and place (`_frascella_service`, `_frascella_area` → `Service` structured data)

## How to work here

- **Answer in the user's language.** Code, comments and docs are in English. The site's
  words are in its languages.
- **Read the guidelines before changing something of their kind:**
  - [principles](docs/guidelines/01-principles.md)
  - [plugin](docs/guidelines/02-plugin.md)
  - [theme](docs/guidelines/03-theme.md)
  - [Elementor](docs/guidelines/04-elementor.md)
  - [words and languages](docs/guidelines/05-words-and-languages.md)
  - [SEO](docs/guidelines/06-seo.md)
  - [accessibility](docs/guidelines/07-accessibility.md)
  - [privacy](docs/guidelines/08-privacy.md)
  - [testing](docs/guidelines/09-testing.md)
  - [release and deploy](docs/guidelines/10-release-and-deploy.md)
  - [code style](docs/guidelines/11-code-style.md)
- **Use the skills in `.claude/skills/`** for the usual jobs:
  - `bottega-new-project`
  - `elementor-section`
  - `elementor-widget`
  - `site-words`
  - `theme-builder-languages`
  - `plugin-in-theme`
  - `seo-head`
  - `privacy-notice`
  - `verify`
  - `release-deploy`

## The rules that are never bent

1. **Native first.** Words and pictures are Elementor's own widgets with the theme's
   classes. A plugin widget exists only where there is data or behaviour.
2. **No invented facts** about the business, and no invented reviews, numbers or claims.
3. **`/privacy` says what the code does**, and changes in the same release as the code.
4. **No real email from a development machine.** Everything goes to Mailpit, and tests use
   `@example.com` only. **On production nothing is ever submitted to test it**: checks
   there are read-only.
5. **Never print, upload or commit personal data or credentials.** Extract only what a task
   needs, delete it afterwards, and report a leaked password instead of using it.
6. **Verify before saying it works.** Run the tests, take screenshots and look at them,
   and report failures with their output.
7. **Outward-facing or hard-to-undo actions** (deploy, push, deleting data, sending) are
   confirmed with the user, unless they already said to go ahead for that action.

## Local site

```sh
bin/setup                                   # first run → http://localhost:8120 (admin / admin), mail → :8145
bin/wp <command>                            # WP-CLI
cd wp-content/themes/frascella && npm run build  # after CSS / TS changes
cd wp-content/plugins/frascella && npm test      # e2e: widgets, editor, languages, a11y
MSYS_NO_PATHCONV=1 node tests/e2e/shots.mjs      # (in the plugin) screenshots to compare with the artboards
node bin/export-assets.mjs                  # icons, banners and sharing cards, from design/ (--cards: the cards only)
node design/illustrations/build.mjs         # the illustrations (CTA, empty blog, states), drawn by code
```
