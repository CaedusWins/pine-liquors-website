# Pine Liquors & Spirits — Website

Website for Pine Liquors & Spirits, a liquor store in Pine, Colorado. Production target: a custom WordPress theme, hosted on AWS.

## Status

- **WordPress theme (`theme/`) — complete (v1.0.0).** It's the full one-page site: mobile menu, live open/closed status, age gate, and SEO/social tags. Store details (hours, phone, address, rating, reviews, category text) are editable in **Appearance → Customize → Store details**. Tested on WordPress 6 / PHP 8.2 in Docker.
- **Prototype (`prototype/`)** — the static version of the same design, live at **https://caeduswins.github.io/pine-liquors-website/** (auto-deployed from `main`). Still the fastest place to iterate on the design.
- **Not done:** hosting and domain. Those need an account and payment from the owner. **See [`docs/LAUNCH.md`](docs/LAUNCH.md)** for the step-by-step launch checklist.

The project history, decisions and open items are in [`PROJECT_CONTEXT.md`](PROJECT_CONTEXT.md).

## What's here

- `prototype/` — static HTML/CSS/JS version. No build step; serve the folder with any static server (e.g. `python -m http.server --directory prototype`).
- `theme/` — the WordPress theme. `site.css`, `site.js` and `assets/` are **copies** of the prototype's files. Edit the prototype, then run `python scripts/sync_theme_assets.py`. Don't edit those three directly.
- `scripts/` — `make-image-variants.ps1` (WebP sizes, icons, share image; needs ImageMagick), `sync_theme_assets.py` (prototype → theme), `build_theme_zip.py` (makes `dist/pine-liquors-theme.zip` for upload).
- `dev/` — Docker Compose for a local WordPress at http://localhost:8080 with the theme mounted.
- `docs/LAUNCH.md` — how to put the site live.

WordPress core, plugins and uploads are not tracked here; they live on the server.

## CI (`.github/workflows/ci.yml`)

On every push and PR to `main`:

- `lint` — `html-validate` on the prototype's HTML, `stylelint` on its CSS.
- `php-lint` — `php -l` on every theme PHP file.
- `theme-sync` — fails if `theme/` copies have drifted from `prototype/`.
- `deploy-prototype` — on `main` only, after the above pass: publishes `prototype/` to GitHub Pages.

Run the lint locally with `npm ci && npm run lint`.

## Workflow

Short-lived branch → PR → CI green → check it in a browser → merge. See "QA process" in `PROJECT_CONTEXT.md`.
