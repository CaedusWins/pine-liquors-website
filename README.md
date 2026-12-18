# Pine Liquors & Spirits — Website

Website for Pine Liquors & Spirits, a liquor store in Pine, Colorado: a custom WordPress theme, plus a static version of the same design.

## Status

**The product is complete. What's left is hosting: an account, a domain and payment, which only the owner can set up.** The go-live checklist is in [`docs/LAUNCH.md`](docs/LAUNCH.md).

- **WordPress theme (`theme/`):** the full one-page site, including:
  - mobile menu and bottom Call/Directions bar;
  - live open/closed status and the 21+ age gate;
  - SEO and social-sharing tags.

  Store details are editable in **Appearance → Customize → Store details**.
- **Static site (`prototype/`):** the same design, and the single source of the CSS, JS and images. It's live at **https://caeduswins.github.io/pine-liquors-website/** and redeployed automatically from `main`.
- **Tested end to end:** 50+ automated browser tests run against both versions on desktop Chrome, Android Chrome and iPhone Safari (WebKit), including automated WCAG 2.1 AA accessibility checks.

Project history, decisions and open items: [`PROJECT_CONTEXT.md`](PROJECT_CONTEXT.md).

## Quick start

Requires Node 20+ and Python 3.

```powershell
npm ci
npx playwright install chromium webkit   # first time only: test browsers
npm run serve                            # static site at http://127.0.0.1:8420
npm run check                            # lint + theme sync check + browser tests
```

| Command | What it does |
|---|---|
| `npm run serve` | Preview the static site locally |
| `npm run lint` | Validate HTML and CSS |
| `npm run sync` | Copy the prototype's CSS, JS and images into the theme |
| `npm run sync:check` | Fail if the theme's copies are out of date (CI runs this) |
| `npm run test:e2e` | Browser tests against the static site |
| `npm run test:e2e:wp` | The same tests against WordPress (local Docker, or `WP_URL`) |
| `npm run check` | Everything above that CI runs, except the WordPress tests |
| `npm run build:theme` | Build `dist/pine-liquors-theme.zip` to upload to WordPress |

**Local WordPress** (needs Docker): see the comments at the top of [`dev/docker-compose.yml`](dev/docker-compose.yml). The site runs at http://localhost:8080 with the theme mounted live.

## Repository layout

```
prototype/       static site — the design's source of truth (HTML, CSS, JS, images)
theme/           WordPress theme; site.css, site.js and assets/ are synced copies
tests/e2e/       Playwright browser tests (age gate, status, nav, health, a11y)
scripts/         serve.js, sync_theme_assets.py, build_theme_zip.py, make-image-variants.ps1
dev/             Docker Compose WordPress for local testing
photos/          store photos not used on the site yet (not published)
docs/LAUNCH.md   hosting, domain and install checklist
```

WordPress core, plugins and uploads are not tracked here; they live on the server.

## CI (`.github/workflows/ci.yml`)

Every push and PR to `main` runs these jobs:

| Job | What it does |
|---|---|
| `lint` | Validates the HTML and CSS |
| `php-lint` | Syntax-checks every theme PHP file |
| `theme-sync` | Fails if the theme's copies have drifted from the static site |
| `e2e-static` | Runs the browser tests against the static site |
| `e2e-wordpress` | Starts a throwaway WordPress with the theme and runs the same tests |
| `deploy-prototype` | On `main`, after everything above passes, publishes `prototype/` to GitHub Pages |

## Workflow

Short-lived branch → PR → CI green → look at it in a browser → merge. See "QA process" in `PROJECT_CONTEXT.md`.
