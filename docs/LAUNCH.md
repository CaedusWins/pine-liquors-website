# Launching the real site (WordPress)

The theme in `theme/` is finished and tested against WordPress 6 on PHP 8.2.
What's left needs accounts and decisions only the owner can make: a
hosting account, a domain, and money. This is the checklist, in order.

## 1. Pick hosting (decision)

The original plan is **AWS**. Two ways to do it, simplest first:

| | **Lightsail WordPress** (recommended) | **EC2 + install it yourself** |
|---|---|---|
| Setup | One click: "WordPress" blueprint | Launch a server, install a web server, PHP, MySQL, WordPress |
| HTTPS | Built-in helper (`sudo /opt/bitnami/bncert-tool`) | Install Certbot yourself |
| Price | Fixed monthly plan (check current Lightsail pricing; the smallest plan is plenty for a one-store site) | Instance + storage + data, varies |
| Upkeep | Low | You patch the OS and PHP |

A one-page store site gets little traffic, so the smallest Lightsail plan
is enough. Managed WordPress hosts (WP Engine, SiteGround, Kinsta, etc.)
also work. The theme is ordinary WordPress, so nothing is AWS-specific.

## 2. Domain

- Buy or locate the domain (e.g. `pineliquors.com`, whatever is available).
- Point it at the server: in Lightsail, attach a **static IP**, then add
  an `A` record for `@` and `www` at the domain registrar (or use
  Lightsail DNS).
- Turn on HTTPS (Lightsail: run `bncert-tool` and follow the prompts).

## 3. Install the theme

1. Build the zip: `python scripts/build_theme_zip.py` creates
   `dist/pine-liquors-theme.zip` (about 11 MB).
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose
   the zip, then **Activate**.
   - If the upload is refused for size ("exceeds the maximum upload
     size"), either raise `upload_max_filesize` / `post_max_size` in PHP
     settings, or copy the unzipped `pine-liquors` folder into
     `wp-content/themes/` over SFTP.

## 4. Settings (5 minutes in wp-admin)

- **Settings → General**: Site Title `Pine Liquors & Spirits`, Timezone
  `Denver`.
- **Settings → Permalinks**: "Post name".
- **Settings → Reading**: leave as is. The theme's homepage shows either
  way. Tick "Discourage search engines" only while testing; **untick it at
  launch**.
- **Appearance → Customize → Store details**: check the hours, phone,
  address and rating. The defaults are the confirmed Google Business
  Profile details. Check **Closed all day on**: it starts with Christmas
  and New Year's Day (`12-25, 01-01`); add any other holidays the store closes. Paste the store's real Google reviews link into
  *Rating & reviews → Link to the Google reviews*.
- **Appearance → Customize → Site Identity → Site Icon**: optional. The
  theme already ships a pine-tree icon.

## 5. After launch

- **Google Business Profile**: set the website field to the new domain.
- **GitHub Pages prototype**: once the real site is live, either take the
  Pages site down (repo Settings → Pages) or add
  `<meta name="robots" content="noindex">` to `prototype/index.html`, so
  Google doesn't index two copies of the site. Also update the absolute
  `og:url` / `og:image` / JSON-LD URLs in the prototype if it stays up.
- **Updates and backups**: keep WordPress core and plugins updated, and
  turn on automatic snapshots (Lightsail → Snapshots → Automatic) so a bad
  update can be rolled back.
- **Recommended plugins** (optional): an SEO plugin isn't required. The
  theme already outputs the description, social preview and LocalBusiness
  data, and steps aside automatically if Yoast, Rank Math, AIOSEO or The
  SEO Framework is installed.

## 6. Smoke-test the live site

The automated browser tests can run against the real site. They only read
pages and click the age gate; they change nothing. In PowerShell, from the
repo folder:

```powershell
$env:WP_URL = "https://your-domain.com/"; npm run test:e2e:wp
```

Everything should pass. The "inner pages" test is skipped if the site has no
`/about/` page.

## Updating the design later

1. Change `prototype/` (the fast way to iterate) and preview it with
   `npm run serve` at http://127.0.0.1:8420.
2. `npm run sync` copies the CSS, JS and images into `theme/` (CI fails if
   you forget).
3. `npm run check` runs lint, the sync check and the browser tests.
4. PR → merge → `npm run build:theme` → upload the new zip (WordPress
   offers "Replace current with uploaded").

## Local testing

`dev/docker-compose.yml` runs WordPress on http://localhost:8080 with the
theme mounted live. See the comments at the top of that file.
