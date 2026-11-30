<picture>
  <source media="(prefers-color-scheme: dark)" srcset=".github/assets/banner-dark.png">
  <img alt="frascella.dev: siti web e app su misura. Emanuele Frascella, software engineer in Taranto; WordPress, Elementor, Polylang" src=".github/assets/banner-light.png">
</picture>

# frascella.dev

The website of Emanuele Frascella, software engineer in Taranto: siti web e app su misura. On
WordPress with Elementor and Polylang (Italian and English), built from
[Bottega](https://github.com/frascella-dev/bottega); the look is the design system
«frascella.dev · Design System» (v5 «Mosso»), its CSS used as it is
(`assets/src/css/ds/bundle.css`).

| | |
|---|---|
| `wp-content/themes/frascella` | **The look.** Templates, CSS and motion (built with Vite), the words per language in `inc/content/`. |
| `wp-content/plugins/frascella` | **The rest.** The facts (Settings → frascella.dev), the Elementor widgets, the dynamic tags, the Kit, the e2e tests. |
| `wp-content/mu-plugins/local-mail.php` | Locally, no email leaves: everything goes to Mailpit. |
| `tools/site.php`, `tools/site/` | The site's content on a fresh install: facts, pages and their layouts, projects, articles, questions, the contact form. |
| `design/` | The sources of the icons, the sharing cards (one per page and language) and this README's banner. |
| `docs/guidelines/` | How the site is built, and why. |
| `.claude/` | The Claude Code skills and agents for working on it. |

## Local site

```sh
ELEMENTOR_PRO_ZIP=~/Downloads/elementor-pro.zip bin/setup   # → http://localhost:8120 (admin / admin), mail → :8145
bin/wp <command>                             # WP-CLI
cd wp-content/themes/frascella && npm run build   # after CSS or TypeScript changes
cd wp-content/plugins/frascella && npm test       # widgets, editor, SEO, contact form, accessibility
node bin/export-assets.mjs                        # icons, banners and sharing cards, from design/ (--cards: the cards only)
```

## Release

See [`docs/guidelines/10-release-and-deploy.md`](docs/guidelines/10-release-and-deploy.md):
1. the version in three places;
2. `CHANGELOG.md`;
3. `bin/build-zips`;
4. a GitHub release;
5. install on production with WP-CLI.

## Two rules

- **`/privacy` says what the code does.** When what the site collects changes, that page
  changes in the same release.
- **No invented facts about the business.**
