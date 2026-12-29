# Pine Liquors & Spirits — Project Context

Handoff/resume document for this project. If a session is lost, paste this
file into a new chat (or just reopen this repo — see `CLAUDE.md`) to pick
up where things left off. Kept up to date as work progresses; treat it as
the source of truth over memory of "what we did."

**Emergency resume checklist:** (1) read this whole file, (2) run
`git log --oneline -10` and `git status` to confirm the repo matches what's
described below, (3) check the live prototype URL still renders, (4) check
the Open items list for what's next. That's sufficient — nothing else is
required to pick this project back up cold.

**Known gotcha — local Claude Code session history is keyed by folder
path.** This repo was renamed from `web-dev-exploration` to
`pine-liquors-website` (see Repo layout below). Claude Code's local session
transcripts (`~/.claude/projects/<folder-path>/*.jsonl` on this machine) are
filed per exact folder path, so any session run before that rename is not
retrievable under the current path — as of 2026-08-25 only 2 transcripts
exist locally, both from after the rename. **This file is the only durable
record of anything decided before that point** — raw chat history is not a
fallback for pre-rename decisions the way it is for post-rename ones.

Last updated: 2026-12-29 — **pre-launch check** (theme v1.1.2). Looking at
the pages, not just the tests, turned up layout faults, now fixed; see
"Pre-launch check" under Direction. `docs/LAUNCH.md` now compares hosts at
current prices and recommends **Cloudflare Pages with the static site** over
WordPress. That is a recommendation; the owner hasn't chosen yet.

Previously: 2026-12-28 — **holiday closures are finished, merged and
live.** Christmas Day and New Year's Day show as closed every year
(confirmed by the user 2026-12-21; theme v1.1.1; see "Holiday closures"
under Direction). Shipped in PR #7 (Christmas, 2026-12-21) and PR #8 (New
Year's, 2026-12-22, merge commit `2f6e5f2`). After the second deploy the
browser suite passed against the live site (68 passed, 7 skipped as not
applicable). The user chose on 2026-12-28 to leave the holiday setup as it
is.

**Where things stand:** the site and theme are complete, with no open PRs or
issues other than the pre-launch check's. What's left is the launch: hosting
and a domain (Open items #5–#7).

Previously: 2026-12-18 — **product complete; only hosting remains.**
Cleanup + modernization pass: automated end-to-end browser tests
(Playwright, `tests/e2e/`) run in CI against both the static site and a
throwaway WordPress; stylesheet reorganized with design tokens; unused
photos moved to `photos/`; two bugs fixed (see "Cleanup & e2e tests" under
Direction). Before that: age gate made fail-safe (works without
script.js), after the **WordPress theme v1.0.0** was built and tested (see
"WordPress theme" under Direction; launch steps in `docs/LAUNCH.md`).
Earlier the same day: prototype final polish (hours read from the page,
map badge moved, 404 page, CI actions bumped to v5. Before that, 2026-12-17:
mobile + SEO + accessibility pass on branch
`feat/mobile-seo-polish` — see "Mobile / SEO / accessibility pass" under
Direction below, and the new Open items #6–#9.)

Previously: 2026-09-09 (second photo batch — 20 new store photos shot,
renamed, deduped; four wired in: a hero background image, a real
craft-beer cooler for the Beer tile, a new "A serious selection" photo
band, and the storefront in the Location section. Then a "fluff" pass:
a shared warm color-grade + vignette/scrim treatment over every photo
so partially-stocked shelves read as atmosphere rather than gaps.
Branch `photos/warm-interior-framework` → PR #1. See Open items #2.)

**Resolved 2026-09-07 — business name confirmed.** The "Long's Liquor"
road sign is old signage from before a rebrand; **"Pine Liquors &
Spirits" is the current, correct name**, confirmed by the user. Physical
signage just hasn't caught up yet. Per the user, `road-sign-longs-liquor.jpg`
is deliberately excluded from site use for now (shows the outdated name)
— kept in `photos/` as a reference photo only, not wired into
any page. Revisit if/when the physical sign is updated.

## The business

Pine Liquors & Spirits, a liquor store in Pine, Colorado. We (the user's
team) manage its Google Business Profile, which is where the following
confirmed details came from:

- **Address:** 67348 US Hwy 285, Pine, CO 80470
- **Phone:** (303) 838-4278
- **Rating:** 4.1★, 27 Google reviews (checked 2026-12-29)
- **Hours:** **confirmed** — 11:00 AM – 7:30 PM, all 7 days of the week
  (same hours every day). Live in `prototype/index.html` as of
  2026-08-25.
- **Reviews in use:** "Great customer service and extremely friendly
  staff!" — M. (5★); "Good selection, and has mostly everything you need
  from a liquor aspect." — Google review (3★)
- **Featured products:** Wine and Spirits categories now name real
  carried brands — Hennessy, Grey Goose, and local wine from Aspen Peak
  Cellars (confirmed 2026-09-02). Beer and Mixers are still generic;
  more brands welcome whenever provided.
- The user has a local OneNote with further notes not yet shared here.

## Direction / decisions made

- **Stack:** static HTML/CSS/JS prototype first, then a WordPress theme
  (`theme/`, built 2026-12-18; hosting still to be set up). Static-first
  was chosen specifically to iterate on layout/branding faster than
  fighting a full WordPress environment.
- **Branding:** modern/upscale (dark background + gold accents), chosen
  over a rustic/mountain-town direction. Fraunces (serif, Google Fonts)
  for display headings, system sans-serif stack for body text.
- **Content sections:** hero, age-verification gate, shop-by-category,
  hours & location (with embedded map), reviews, footer with a
  responsible-drinking note — the "everything" option was chosen over a
  minimal set.
- **Design patterns borrowed from research** (East London Liquor Co. and
  similar independent wine/spirits shops): one strong filled CTA plus a
  minimal text-link CTA rather than multiple buttons; underline-on-hover
  nav; category tiles as photo-ready cards (currently color-coded
  gradient placeholders, swap in real product photography later);
  editorial pull-quote styling for reviews.
- **Current visual treatment (as of the Aug 23 redesign, two commits,
  `3e3134d` then `d8cfcef`)** — layered on top of the section list below,
  not a change to it:
  - Hero: asymmetric split layout — large fluid-type headline (italic
    accent word) on the left, a glassmorphic "quick info" panel (rating,
    live-status dot, hours, address, phone, directions CTA) on the
    right, over a gold/wine/pine radial mesh glow. Headline renders as a
    masked, staggered line reveal rather than a plain fade-in. A giant
    translucent "PINE" wordmark bleeds behind the content for scale.
  - Shop-by-category: bento grid (one large feature tile + three
    regular) with hover-reveal "Explore →" affordance; cards get a
    subtle mouse-driven 3D tilt.
  - Reviews: two-column layout — big-number rating summary beside
    stacked review cards, with a large translucent quote-mark watermark
    behind the section; the 4.1 figure animates as a count-up when it
    scrolls into view.
  - Location: floating glass "Open now" badge over the embedded map.
  - Interaction/motion layer: frosted, shrinking sticky header on
    scroll; scroll-reveal fade+rise via IntersectionObserver; a
    cursor-tracked spotlight glow over the hero; magnetic CTA buttons
    that shift toward the cursor; themed scrollbar; subtle film-grain
    texture over the dark background. Buttons are pill-shaped with a
    gradient fill/soft glow.
  - **Accessibility guardrail:** every cursor-driven or motion effect
    (spotlight, tilt, magnetic buttons, scroll-reveal, count-up) is
    gated behind `(hover: hover)` and/or `prefers-reduced-motion` checks
    in both CSS and JS — touch devices and reduced-motion users get the
    static/instant version. Preserve this gating in any future changes
    to these effects.
- **Mobile / SEO / accessibility pass (2026-12-17).** Phones were the
  weak spot: the nav was simply `display: none` ≤800px with no
  replacement. What changed, and the decisions behind it:
  - **Mobile nav:** hamburger `.nav-toggle` (aria-expanded/controls) opens
    the nav as a drop-down panel ≤800px; closes on link tap, Escape,
    outside tap, or resizing to desktop. Header Call button hides on
    phones (the action bar has it). Without JS the links just wrap under
    the wordmark.
  - **Phone action bar:** fixed bottom `.action-bar` (Call / Directions /
    live status → #location), ≤800px only, respects iOS safe-area
    (`viewport-fit=cover`). Footer has extra bottom padding so nothing is
    covered. Hidden while the menu or age gate is open.
  - **Live open/closed status:** `getStoreStatus()` in `script.js`
    computes status in `America/Denver` regardless of visitor timezone
    (Open now / Closing soon in the last 30 min / Closed · opens 11 AM
    today|tomorrow). Anything with `[data-status]`, `[data-status-text]`,
    `[data-status-short]` is updated every minute. The HTML fallback text
    is the neutral "Open daily · 11 AM – 7:30 PM" — the old hard-coded
    "Open now" was wrong every evening. Since 2026-12-18 the script reads
    the hours from `<body data-hours-open="11:00" data-hours-close="19:30">`
    (24-hour) and formats the labels itself, so the WordPress theme can
    fill them from its settings. **In the prototype, if hours change,
    update those two attributes, the JSON-LD in `<head>`, and the visible
    text.** The map's "Open now" badge sits top-right so it doesn't cover
    Google's place card (top-left of the embed).
  - `prototype/404.html` — self-contained branded "page not found"
    (inline CSS/icon, absolute link home) because GitHub Pages serves it
    for missing paths at any depth. Linted alongside `index.html`.
  - **Age gate:** now remembered for 30 days (`localStorage` key
    `pl-age-ok`, timestamp). A tiny inline `<head>` script adds
    `.age-pending` to `<html>` before first paint, so returning visitors
    never see a flash of it. The site is no longer `hidden` behind it —
    it's `inert` while the gate is up, so no-JS visitors and crawlers
    get the content. Gate is a proper `role="dialog"` with focus on Yes.
    **Fail-safe (2026-12-18):** the inline `<head>` script now owns the
    whole gate (Yes/No clicks, `inert`, focus), so the gate can never trap
    a visitor if `script.js` fails to load. It fires `pl:age-ok` and
    `script.js` starts the site on that. If `script.js` never ran by
    `window.load`, the head script drops `html.js` so nothing stays hidden
    waiting for an animation. The script is inlined in two places
    (`prototype/index.html`, `theme/inc/head.php`) and marked
    `KEEP IN SYNC`; `sync_theme_assets.py --check` (CI) fails if they
    differ. (Found in a smoke test: the desktop app's browser pane blocks
    scripts on `file://` pages, which left the gate unclickable.)
  - **Progressive enhancement:** `.reveal` and the hero line animation
    only hide content under `html.js`, and rating numbers ship as the
    real "4.1" (count-up resets to 0 only when motion is allowed — it
    previously ignored `prefers-reduced-motion`). Start-up code lives at
    the **end** of `script.js` on purpose: calling `initSite()` before
    the `const`s are declared threw a TDZ error for returning visitors.
  - **Category cards are no longer links.** They were `href="#"` dead
    links (tap → jump to top). Now `<article>`s without the "Explore →"
    hover label, plus a "Looking for something specific? Call us" line
    under the grid. Turn them back into links if/when category pages
    exist.
  - **Images:** every photo the page uses has WebP copies at 800/1200/
    1920px in `prototype/assets/web/`, made by
    `scripts/make-image-variants.ps1` (ImageMagick). `<img>`s use
    `<picture>` + `srcset` with the JPG as fallback; CSS backgrounds use
    a `--img` custom property swapped to smaller files in the ≤800px
    block. Phones now pull ~90 KB per photo instead of ~550 KB. **Swap
    convention still holds — replace the JPG, then re-run the script.**
  - **SEO / sharing:** meta description, `theme-color`, Open Graph +
    Twitter card (`assets/og-image.jpg`, 1200×630 crop of the interior
    shot), `LiquorStore` JSON-LD with address, phone, hours. No
    `aggregateRating` in the JSON-LD on purpose — marking up Google's
    reviews on your own site is against Google's structured-data rules.
    Absolute URLs point at the GitHub Pages prototype for now.
  - **App icon:** gold pine-tree mark (`icon.svg`, PNGs at 180/192/512
    generated by the same script), `site.webmanifest` so "Add to Home
    Screen" gets a proper icon/name.
  - **Accessibility:** skip link, `<main>` landmark, `:focus-visible`
    rings, star ratings have `role="img"` + labels, emoji icons are
    `aria-hidden`, reviews are `<blockquote>`s, hours row uses `<th>`.
  - `.claude/launch.json` serves `prototype/` on port 8420 for Claude's
    browser preview (`python -m http.server`).
- **WordPress theme (2026-12-18, v1.0.0).** Classic PHP theme (not a
  block theme). Classic is simpler for a fixed one-page design, and the
  owner edits store facts in the Customizer rather than building pages.
  - **One source of truth for the design:** the prototype. The theme's
    `site.css` / `site.js` / `assets/` are byte-for-byte copies made by
    `scripts/sync_theme_assets.py`; CI's `theme-sync` job fails on drift.
    `style.css` is WordPress's required header file plus a few
    WordPress-only styles (inner pages, posts, 404, admin bar offset).
  - **Editable store details:** `inc/store.php` holds defaults (the
    confirmed GBP facts) and `pine_liquors_store( $key )`; every template
    reads through it. Customizer panel *Store details* has 3 sections /
    23 settings (22 at v1.0.0): hours (24-hour HH:MM, validated; invalid input keeps
    the old value), phone, address, rating (clamped 0–5), review count,
    Google reviews link, two featured reviews, hero line, four category
    blurbs, meta description. Hours flow to the body `data-hours-*`
    attributes (live status), the hours table, footer and JSON-LD.
    Clearing a field falls back to its default; it doesn't blank it.
  - **SEO:** front-page `<title>` "Pine Liquors & Spirits — Liquor Store
    in Pine, Colorado", meta description, canonical, OG/Twitter tags and
    LiquorStore JSON-LD are printed by `inc/head.php`. The meta/OG part
    switches off automatically if Yoast, Rank Math, AIOSEO or The SEO
    Framework is active (JSON-LD stays). Emoji polyfill removed.
  - **Menu:** if a WordPress menu is assigned to "Main menu" it's used
    (top level only); otherwise the section links, which point at
    `home/#section` from inner pages.
  - **Templates:** `front-page.php` (the one-pager, markup mirrors
    `prototype/index.html`), `singular.php` (pages/posts),
    `index.php` (news/search/archives), `404.php`.
  - **Tested (Docker, WordPress 6 / PHP 8.2, WP_DEBUG on):** home, an inner
    page, search, feed and 404 render with zero PHP notices; all theme
    assets 200; no console errors; phone and desktop layout match the
    prototype; changing hours/phone/text via theme mods updates every spot
    (including JSON-LD and tel: links); sanitizers unit-checked; the
    Customizer panel builds (3 sections, 22 settings). Not yet tested: a
    real host's upload limit for the ~11 MB zip (see LAUNCH.md for the
    workaround).
- **Cleanup & e2e tests (2026-12-18).**
  - **Browser tests:** Playwright, `tests/e2e/*.spec.js`, 50+ checks on
    three browser projects: desktop Chrome 1280px, Pixel 7 (Android
    Chrome) and iPhone 14 (WebKit, Safari's engine).
    - Covered: the age gate (first visit, Yes remembered, No, and the gate
      still working when the main script fails to load); the live status at
      frozen Colorado times, including a visitor in Tokyo; the phone menu
      and action bar; desktop nav; no console errors, broken images or
      horizontal overflow; title, description, OG and JSON-LD; the branded
      404; axe-core WCAG 2.1 AA checks on the page and the gate.
    - One suite, two targets: `playwright.config.js` (static site, served
      by `scripts/serve.js`) and `playwright.wordpress.config.js` (WordPress
      at `WP_URL`, default `http://localhost:8080/`). CI runs both, and the
      Pages deploy waits on them. The WordPress job starts
      `dev/docker-compose.yml` with random throwaway passwords.
    - The same command smoke-tests the live site after launch
      (`docs/LAUNCH.md` §6).
  - **Bugs the tests found (fixed):**
    - After tapping "No" on the age gate, the buttons stayed visible
      (`display:flex` overrode `hidden`). A global `[hidden]` rule fixes it.
    - The phone link inside the "Looking for something specific?" sentence
      was marked only by colour (WCAG 1.4.1). Links in running text
      (`p > a:where(:not([class]))`) are now underlined.
    - The meta description was 171 characters; it's now under 160 in both
      targets.
  - **Stylesheet:** a contents list at the top; numbered sections in page
    order; colour tokens (`--on-gold`, `--open`, `--closed`, `--alert`,
    `--gold-gradient`, `--header-offset`) instead of repeated hex values;
    `color-scheme: dark`; `text-wrap: balance` on headings and `pretty` on
    paragraphs; `svh` for the ambiance band. Same look; only the two fixes
    above change visibly.
  - **Script:** the live status also refreshes when a backgrounded phone
    tab comes back into view.
  - **Repo:**
    - 18 unused store photos (about 9 MB) moved from `prototype/assets/` to
      `photos/`, so they're no longer published.
    - `.editorconfig` added (tabs for PHP, per WordPress standards).
    - `package.json` is now `"type": "module"`, with one `npm run` script
      per task (`serve`, `sync`, `check`, `build:theme`, ...).
    - `npm audit` is clean; all advisories were in dev-only lint tooling.
    - CI concurrency is now per branch (it used to be one group shared with
      Pages, so runs could cancel each other); the deploy has its own lock.
- **Holiday closures (2026-12-21, theme v1.1.0; New Year's added in v1.1.1).** `<body data-closed-dates>`
  lists whole days the store is closed: `12-25` repeats every year,
  `2027-01-02` is that one day. The live status then reads "Closed today ·
  opens 11 AM tomorrow", and the evening before it skips to the next open
  day. In WordPress it's a Customizer field (Hours & contact → "Closed all
  day on"); invalid dates are dropped on save.
  - **Set to `12-25, 01-01`** (Christmas and New Year's Day, confirmed by
    the user 2026-12-21). Closing on Christmas is the store's choice, not
    the law: Colorado's ban on Christmas Day sales was repealed
    (SB24-231, in effect from December 25, 2024). Other
    holidays are unconfirmed, so none are listed. Unlike other Customizer
    fields, clearing this one means "no closures", not "back to default".
  - Dates rather than named holidays: no holiday-calendar code to maintain.
    A moving holiday (Thanksgiving) is entered each year as a full date.
  - Not covered: shortened hours on a holiday, and the static "Open daily"
    text, which stays as is. Closures aren't in the JSON-LD either; set
    holiday hours in the Google Business Profile as well.
- **Pre-launch check (2026-12-29, theme v1.1.2).** Fixed in both targets:
  - Above 800px the Wine card's name and text were pushed out of the card
    (photo at `height: 100%`). Cards are now flex columns, and a test checks
    that all card text is inside its card.
  - The last category card spans two columns, so the grid has no empty cell.
  - The Wine photo is zoomed in on the wine shelves; it mostly showed a
    Fireball whisky display. A real wine-only photo would be better.
  - Descenders in the hero headline were clipped by the line-reveal mask.
  - The "Come on in" band lines up with the other sections and has a darker
    backing behind its text. axe doesn't measure contrast over photos, so
    look at such text yourself.
  - The storefront crop now includes the OPEN sign its caption mentions.
  - The static site's copyright year follows the Colorado date (script);
    WordPress uses `wp_date`, so it no longer turns over early in UTC.
  - `404.html` links to `/`, and to the subfolder only on `github.io`, so it
    works on the real domain.
  - **Get Directions led to Golden Pine Chinese**, which shares the address.
    Directions and the map now ask for the store by name plus address, and a
    test keeps it that way. "Read more on Google" opens the store's exact
    listing (`maps?cid=9533997674279434704`).
  - `docs/screenshots/` holds the before/after images.
- **Repo visibility is public.** It started private; GitHub Pages does
  not work on private repos on the free GitHub plan, so — after
  confirming with the user — the repo was made public specifically to
  enable a live preview link. This was a deliberate, explicit tradeoff,
  not a default.

## Repo layout

Local path: `c:\Development\pine-liquors-website` (git repo root; renamed
from the original `web-dev-exploration` scaffold folder).
GitHub: **https://github.com/CaedusWins/pine-liquors-website** (public,
owned by GitHub user `CaedusWins`).
Branches: `main` plus short-lived PR branches (deleted after merge) —
see the QA process below.

```
prototype/        static HTML/CSS/JS mockup — no build step, no runtime deps
  index.html
  styles.css
  script.js
  site.webmanifest, icon.svg, icon-*.png   home-screen / favicon icons
  assets/web/     WebP size variants (generated — see scripts/)
scripts/make-image-variants.ps1   regenerates assets/web/, og-image, icons
  404.html        self-contained "page not found" for GitHub Pages
theme/             WordPress theme "Pine Liquors & Spirits" v1.1.2
  style.css        WP theme header + WordPress-only styles (pages, posts, 404)
  functions.php    setup, enqueue, homepage <title>, body hours attributes
  inc/store.php    store-detail defaults, pine_liquors_store() getter, helpers
  inc/customizer.php   Appearance → Customize → Store details (23 settings)
  inc/head.php     age-gate pre-paint script, meta/OG tags, JSON-LD, icons
  inc/navigation.php   main menu (WP menu if assigned, else section links)
  header.php / footer.php / front-page.php / singular.php / index.php / 404.php
  site.css, site.js, assets/   COPIES of prototype files — never edit here
  screenshot.png   theme preview shown in wp-admin
scripts/sync_theme_assets.py   prototype → theme copy; --check used by CI
                   (also checks the inline age-gate script matches)
scripts/build_theme_zip.py     makes dist/pine-liquors-theme.zip (gitignored)
scripts/serve.js   zero-dependency static server (npm run serve, e2e tests)
tests/e2e/         Playwright browser tests; helpers.js has shared setup
playwright.config.js / playwright.wordpress.config.js   the two test targets
photos/            unused store photos, kept but not published (README inside)
.editorconfig      shared formatting rules
dev/docker-compose.yml + setup.sh   local WordPress on :8080 (dev/.env is
                   gitignored, holds throwaway local passwords; see .env.example)
docs/LAUNCH.md     hosting comparison and go-live checklist
docs/screenshots/  before/after images for the pre-launch PR
.github/workflows/ci.yml   CI: lint, php-lint, theme-sync, e2e-static,
                   e2e-wordpress, deploy-prototype
package.json       dev-only lint tooling (html-validate, stylelint) — NOT
                   a dependency of the shipped site
.htmlvalidate.json / .stylelintrc.json   lint configs
.vscode/settings.json   LOCAL ONLY (gitignored) — points php.validate.executablePath
                   at the locally-installed PHP; machine-specific, not shared
```

## CI/CD (GitHub Actions, `.github/workflows/ci.yml`)

Runs on every push/PR to `main`:

1. **`lint`** — `html-validate` on `prototype/index.html`, `stylelint`
   (stylelint-config-recommended — deliberately *not* -standard, which
   fights the BEM class naming used throughout) on `prototype/*.css`.
2. **`php-lint`** — `php -l` over every `.php` file under `theme/`
   (including `theme/inc/`).
3. **`theme-sync`** — `python scripts/sync_theme_assets.py --check`: fails
   if `theme/site.css`, `site.js` or `assets/` differ from the prototype.
4. **`e2e-static`** — `npm run test:e2e`: Playwright tests against the
   static site (desktop Chrome, Android Chrome, iPhone WebKit).
5. **`e2e-wordpress`** — starts `dev/docker-compose.yml` with random
   passwords, runs `dev/setup.sh`, then `npm run test:e2e:wp`. On failure
   the HTML report is uploaded as an artifact (kept 14 days).
6. **`deploy-prototype`** — gated on all five jobs above passing (main
   only, its own `pages` concurrency lock); publishes `prototype/` to
   GitHub Pages. Actions are on `checkout@v5` / `setup-node@v5` /
   `setup-python@v6` / `upload-artifact@v5` (Node 24).

**Live prototype URL (auto-updates on every push to `main`):**
**https://caeduswins.github.io/pine-liquors-website/**

## Local machine setup (relevant if resuming on this same machine)

- **GitHub CLI (`gh`)** installed via winget, authenticated as
  `CaedusWins`. Binary: `C:\Program Files\GitHub CLI\gh.exe` (not always
  on PATH in fresh shells — invoke by full path if `gh` isn't found).
- **PHP 8.2** installed via winget for local editor diagnostics (CI uses
  the same version). Binary:
  `C:\Users\Caedu\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.2_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe`,
  wired into the gitignored `.vscode/settings.json`.
- **Node.js** (v22.x) available for the lint tooling; `npm ci && npm run
  lint` reproduces the CI lint step locally.
- A separate VS Code window for this repo may be running with
  `--disable-workspace-trust` (session-scoped workaround for Workspace
  Trust/Restricted Mode limiting extensions on a freshly opened folder;
  doesn't touch global settings).

## Unrelated but worth knowing

`c:\Development\Wulfram_Development\wulfram3\` is a **completely separate**
git repo (own GitHub remote `CaedusWins/wulfram3`, own branches) for a
different project. No connection to this repo — mentioned only because
it's easy to confuse the two in a shared VS Code/terminal environment.

## QA process (established 2026-09-07 — follow this, don't push straight to main)

Before this date, changes went straight to `main` and were verified against
the *live* site after the fact — lint catches syntax errors, not "does this
look right in a browser." That's not good enough now that this is a real
business's site. Process going forward:

1. **Always, before any push:** run `npm run check` locally (lint, theme
   sync check and the browser tests; all must pass). If the theme changed,
   also run `npm run test:e2e:wp` against the local Docker WordPress. Then
   actually look at the change in a real browser (`npm run serve` →
   http://127.0.0.1:8420). Don't rely on lint alone; it
   doesn't catch layout/visual regressions.
2. **Trivial, single-line content-only fixes** (a typo, a price, a phone
   digit — no CSS/structural/image change) may still go straight to `main`
   after step 1 passes. Low risk, and this is a solo-dev pre-launch project.
3. **Anything else** (CSS, HTML structure, images, multiple files): work on
   a short-lived branch (`git checkout -b fix/<short-name>`), push it, and
   open a PR into `main`. CI already runs `lint` + `php-lint` automatically
   on pull requests (`.github/workflows/ci.yml`, `pull_request` trigger) —
   no workflow changes were needed, that machinery just wasn't being used.
   `deploy-prototype` only runs `if: github.ref == 'refs/heads/main'`, so
   nothing goes live until the PR is actually merged. Merge only once CI is
   green **and** step 1's local visual check passed. Delete the branch after
   merging.

   For the merge itself (used for PRs #7 and #8):
   - Check a fresh clone of the exact commit: every referenced file is in
     git with the same upper/lower case (GitHub Pages is case-sensitive,
     Windows isn't), the JSON-LD parses, and the page works at 320, 375,
     768, 900 and 1280 px, on a first visit, on a return visit and without
     JavaScript.
   - Merge only the commit CI passed:
     `gh pr merge <n> --merge --match-head-commit <full sha>`. On a PR,
     `deploy-prototype` shows as skipped; that's expected.
   - After the deploy (PR #8 took just under 3 minutes), confirm the live
     page changed and run the browser suite against the live URL.
4. **If something still slips through:** `git revert <commit>` + push is the
   fast undo — GitHub Pages redeploys automatically within ~30–60s of the
   next push to `main`. Fast recovery is a safety net, not a substitute for
   steps 1–3.

## Working-style notes for whoever (or whichever session) picks this up

- Decisions that change public exposure or connect new external services
  (making the repo public, enabling Pages, connecting a new hosting
  provider) should still be confirmed explicitly — don't assume the
  precedent set once extends automatically to the next such decision.
- Real data (address/phone/hours/reviews) should come from the team's
  Google Business Profile, not be invented.

## Open items / TODO

1. ~~Confirm real weekly opening hours.~~ **Done 2026-08-25** — 11:00 AM –
   7:30 PM, all 7 days.
2. ~~Real product photography.~~ **Done 2026-09-07**, then refined the
   same day (warm-interior pass). The images actually wired into the
   page were also renamed to role-based names at the user's request, so
   a later swap is just "drop a better JPG on the same filename." The
   descriptive originals (`wine-liqueur-shelf.jpg` etc.) no longer
   exist under those names — `git log --follow` traces them. Current
   category-tile images (set in `prototype/styles.css`, `.card__image--*`):
   - Wine (feature): `assets/category-wine.jpg` (was
     `wine-liqueur-shelf.jpg`) — warm, stocked wine + liqueur shelves
     under the log-beam ceiling.
   - Spirits: `assets/category-spirits.jpg` (was
     `premium-spirits-shelf-hennessy.jpg`) — the full spirits wall.
   - Beer: `assets/category-beer.jpg` — **replaced 2026-09-09.** The old
     "snack corner / back room" placeholder was overwritten (same
     filename, per the swap convention) with a real craft-beer cooler
     shot from the second photo batch: Loveland Aleworks IPAs, Twisted
     Tea, Voodoo Ranger. `background-position` is `center 32%` to favour
     the upper cans. Full-res backup:
     `assets/originals/cooler-craft-beer.jpg`.
   - Mixers: `assets/category-mixers.jpg` (was `cooler-drinks-closeup.jpg`).

   **Dropped for looking unwelcoming:** `wine-beer-fridge.jpg` (half the
   frame is a bare, empty cooler) and `walk-in-cooler-beer-cases-2.jpg`
   (stained diamond-plate floor, half-empty wire racks). Both are in
   `photos/` under their original names.

   **New "ambiance" band:** a full-bleed interior section (`.ambiance`
   in CSS, markup between `#shop` and `#location` in `index.html`) using
   `assets/interior-ambiance.jpg` (was `liquor-aisle-fireball-display.jpg`)
   — the best single "this is our store" wide shot (log ceiling, warm
   light, Fireball tower, whiskey wall). `background-position` is nudged
   to `28% 38%` to favour the aisle and keep the cluttered sticky-note
   counter toward the edge.

   Also removed the stale "Placeholder categories — swap in real
   featured products/brands when ready" note under the Shop grid; the
   categories now name real brands and use real photos.

   Still-unused photos from the first batch, now in `photos/`:
   `storefront-exterior.jpg`, `checkout-counter-shooters.jpg`,
   `walk-in-cooler-beer-cases-1.jpg`, `liquor-wall-vodka-office.jpg`,
   `whiskey-wall-cigarettes-office.jpg` (best views of the hand-painted
   Western mural, but all have office chair / monitor / license
   paperwork clutter in frame — worth asking the owner for a clean
   re-shoot of the mural wall). The 2026-09-02 marketing photos
   (Hennessy bar-shot, Aspen Peak Cellars bottle) were removed from the
   repo entirely. `road-sign-longs-liquor.jpg` is deliberately excluded
   from site use (old name/signage — see the note near the top of this
   file).

   **Second photo batch (2026-09-09).** The owner sent 20 more phone
   photos (Google-default `20260909_HHMMSS.jpg` names — no meaning,
   safe to discard). Process followed the first-batch pattern: full-res
   auto-oriented copies into the gitignored `assets/originals/`,
   ~1920px / ~500 KB web copies committed in `assets/` under
   descriptive kebab-case names. **No exact (hash) duplicates** were
   found, in the batch or against existing assets. Three near-duplicate
   burst shots were dropped at the user's call: a second mid-distance
   storefront frame, a shot with a bystander's arm in frame, and a
   half-empty domestic-beer cooler. 17 kept.

   Wired into the page this pass (all on branch
   `photos/warm-interior-framework`):
   - **Hero background** — `assets/spirits-aisle-wide.jpg` behind a
     strong left-to-right dark gradient (`.hero__photo` in CSS, new
     `<div>` first child of `.hero`). The hero had no photography before
     this — it was a CSS radial-glow mesh only; the ghost "PINE"
     wordmark (`.hero__wordmark-bg`) still exists but is now barely
     visible over the photo (candidate to remove). Mobile gets a more
     vertical, slightly lighter gradient via the `max-width: 800px`
     block so the stacked text stays legible.
   - **Beer tile** — see the `category-beer.jpg` note above.
   - **New "A serious selection" band** — `id="selection"`, a `.section`
     between `#shop` and `.ambiance` in `index.html`. Four `<figure>`
     tiles (`.selection__grid` / `.selection__item`) with real `<img>`
     (alt text, `loading="lazy"`), a caption in a bottom gradient, and a
     subtle hover zoom gated behind `prefers-reduced-motion`. Tiles use
     a fixed `height: clamp(300px, 30vw, 400px)` with
     `object-fit: cover` — an earlier `aspect-ratio` approach was
     abandoned because headless-Chrome preview rendering of
     `aspect-ratio` + `height:100%` child was unreliable; the clamp is
     deterministic. Images: `whiskey-wall-jim-beam.jpg`,
     `vodka-gondola.jpg`, `gin-shelf.jpg`, `sake-soju-aisle.jpg`.
     4-across desktop → 2×2 at ≤960px.
   - **Storefront in Location** — `assets/storefront-wide.jpg` as a
     full-width `<figure class="location__storefront">` (grid-column
     `1 / -1`) after the map inside `.location`, captioned "look for the
     red siding and the neon OPEN sign." Fixed `height: 340px` (220px on
     mobile).
   - **Nav** gained a "Selection" link between Shop and Location.

   **"Fluff" pass (same commit series).** The store is only
   partially stocked in places (empty shelf sections in several
   photos). Rather than retouch product in — which would misrepresent
   the actual store — every photo now gets a shared cinematic
   treatment so gaps read as shadow/atmosphere:
   - Warm colour-grade via CSS `filter: contrast(~1.08)
     saturate(~1.12) brightness(~0.94)` on `.selection__item img`,
     `.hero__photo`, and `.location__storefront img`.
   - Edge/bottom vignette + scrim via `::before`/`::after` overlays on
     `.card__image`, `.selection__item`, plus extra gradient layers on
     `.hero__photo` and `.ambiance` (radial darken from the top-centre,
     stronger bottom fade). Values were dialled back once after the
     first attempt left the small category tiles too dark — keep them
     subtle.
   - `.hero__photo` also gains a bottom `linear-gradient(... var(--bg))`
     fade so the hero melts into the Shop section.
   - Reframing to crop empty shelf out of view: Beer tile
     `background-position` `center 32%` → `center 20%`; the Gin
     selection tile (`.selection__item:nth-child(3) img`)
     `object-position: center 26%`.
   - `.selection__item` tiles get editorial index numerals
     (`01`–`04`, gold, top-left) via a CSS counter (`counter-reset:
     sel` on the grid) — purely decorative "this is designed" signal.
   - `.card__icon` / `.card__arrow` got `position: relative; z-index: 1`
     so they sit above the new `.card__image::before` overlay; the icon
     also gained a `drop-shadow`.

   Committed-but-unused from the second batch (now in
   `photos/`, descriptive names): `boxed-wine-endcap.jpg`,
   `cooler-singles-and-soda.jpg`, `cooler-wine-and-sodas.jpg`,
   `gin-endcap.jpg`, `interior-entry-mural.jpg`,
   `interior-mural-cooler-wall.jpg`, `liqueur-aisle-depth.jpg`,
   `sake-soju-aisle-tall.jpg`, `storefront-open-sign.jpg`,
   `vodka-wall.jpg`. `interior-entry-mural.jpg` and
   `interior-mural-cooler-wall.jpg` are the cleanest mural/interior
   shots yet and could replace or supplement `interior-ambiance.jpg` in
   the ambiance band.
3. ~~Specific featured products/brands.~~ **Done 2026-09-07** — Wine,
   Spirits, and Beer tiles all name real carried brands (Hennessy, Grey
   Goose, Jameson, Elijah Craig, Aspen Peak Cellars, Colorado Native,
   New Belgium Voodoo Ranger, Coors Banquet). Mixers stays generic by
   nature of the category; revisit only if a specific mixer brand
   becomes worth naming.
4. Fold in notes from the user's OneNote once shared.
5. ~~Port the design into `theme/`.~~ **Done 2026-12-18** (theme v1.0.0).
   **Still open: hosting + domain** — the owner's choice of host, an
   account and a domain. Options, prices and steps in `docs/LAUNCH.md`
   (recommends Cloudflare Pages; Lightsail or SiteGround for WordPress).
6. **When the real domain exists:** update the absolute URLs in
   `og:url`, `og:image` and the JSON-LD `url`/`image` in
   `prototype/index.html`, add a `<link rel="canonical">`, and decide
   whether the GitHub Pages prototype should get `noindex` so it doesn't
   compete with the real site in Google.
7. ~~Link "Read more on Google" to the store's exact Google listing.~~
   **Done 2026-12-29.** Still to do by the owner: the Google listing's cover
   photo shows a restaurant dining room, not the store.
8. Category cards are plain (non-link) cards until category pages or a
   product list exist — see the mobile pass notes.
9. Partly done: the e2e tests now run in WebKit (Safari's engine) with
   iPhone emulation as well as Android Chrome emulation. A check on a
   physical iPhone and Android phone is still worth five minutes at
   launch.
10. ~~Holiday closures.~~ **Done 2026-12-22**, live with Christmas and New
    Year's Day. Left as is by the user (2026-12-28). Thanksgiving is
    unconfirmed, so it shows as a normal open day; if the store closes, add
    that year's date (2027: `2027-11-25`) to `data-closed-dates` on `<body>`
    in the prototype, and to the theme default in `theme/inc/store.php`.
