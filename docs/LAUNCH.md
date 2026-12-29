# Launching the site

The site is finished and tested in two forms with the same design: the
static site (`prototype/`) and the WordPress theme (`theme/`). What's left
needs accounts, a domain and money, which only the owner can set up.

## 1. Pick hosting (decision)

Prices checked 2026-12-29, in US dollars. A domain is extra with every
option except SiteGround: about $11 a year for a `.com`
([Cloudflare $11.17, Porkbun $11.81, both the same at renewal](https://costgoat.com/compare/domains/com)).

| | **Cloudflare Pages** (recommended) | **AWS Lightsail** | **SiteGround StartUp** |
|---|---|---|---|
| What it runs | The static site | The WordPress theme | The WordPress theme |
| Hosting price | [$0; static requests are free and unlimited](https://developers.cloudflare.com/pages/functions/pricing/) | [$7/month for 1 GB of memory](https://aws.amazon.com/lightsail/pricing) ($5 for 512 MB, which is tight for WordPress), plus backups at $0.05 per GB a month | [$2.99/month for the first year, prepaid, then $17.99/month](https://www.siteground.com/features/wordpress-hosting.htm) |
| First year with domain | About $11 | About $95 plus backups | About $36 (domain included) |
| Later years | About $11 | About $95 plus backups | About $216 plus the domain renewal |
| Changing hours or text | Edit the repo and merge; it goes live by itself | A form in wp-admin | A form in wp-admin |
| Upkeep | None | You update the server and WordPress | They run the server; you keep WordPress updated |

**Recommendation: Cloudflare Pages.** This is one page that changes a few
times a year, so there is little for WordPress to do, and nothing to patch
or back up. Choose Lightsail or SiteGround instead if someone at the store
needs to edit the site without going through this repo. The theme stays
ready, so moving to WordPress later is still possible.

GitHub Pages, where the preview lives, isn't an option for the real site:
GitHub [doesn't allow it as free hosting for an online business](https://docs.github.com/en/pages/getting-started-with-github-pages/github-pages-limits).

## 2. Confirm the business facts

- [ ] Open 11:00 AM – 7:30 PM every day (Google shows the same hours, and
      closed on New Year's Day).
- [ ] Closed on Christmas and New Year's Day only. Thanksgiving currently
      shows as a normal open day.
- [x] Rating and review count match Google: 4.1 and 27 on 2026-12-29. Check
      again on launch day.
- [ ] The brands named on the category cards are still carried.
- [x] "Read more on Google" opens the store's own Google listing.
- [ ] Google's listing leads with a photo of a restaurant dining room. Replace
      the cover photo in the Google Business Profile, for example with the
      storefront photo.
- [ ] The 3-star review is one of the two featured. Keep it, or pick another.

## 3. Launch on Cloudflare Pages (recommended)

**Only the owner can do these:**

1. Create a free account at https://dash.cloudflare.com/sign-up and turn on
   two-factor sign-in.
2. Buy the domain in that account under **Domain Registration**. Buying it
   there means the DNS is already in the right place. If the domain is bought
   or owned elsewhere, add it to Cloudflare and change its nameservers to the
   two Cloudflare gives you.
3. Go to **Workers & Pages → Create application**, continue to **Pages**, and
   choose **Import an existing Git repository**. Allow access to
   `pine-liquors-website` only.
4. Settings: production branch `main`, build command blank, build output
   directory `prototype`. Select **Save and Deploy**. (Cloudflare suggests its
   newer Workers Builds for new projects; Pages is the simpler fit here.)
5. In the new project, open **Custom domains → Set up a custom domain** and
   add the domain. Repeat for the `www` version.
6. Google Business Profile: set the website to the new address, and set
   holiday hours there too.

**Then, in this repo (Claude can do these once the domain is known):**

- [ ] Change `og:url`, `og:image` and the structured-data `url` and `image` in
      `prototype/index.html` to the domain, and add a canonical link.
- [ ] Take down the GitHub Pages preview so Google doesn't see two copies:
      remove the `deploy-prototype` job. The owner turns Pages off in the
      repo's Settings → Pages.
- [ ] Run the browser tests against the live address (section 6), and open it
      on a real iPhone and Android phone. Check that the Google map loads.

## 4. Launch on WordPress instead

**Lightsail** ([AWS's guide](https://docs.aws.amazon.com/lightsail/latest/userguide/amazon-lightsail-tutorial-launching-and-configuring-wordpress.html)):

1. **Create instance** → Linux/Unix → the **WordPress** blueprint with
   **Lightsail** as the provider → the $7 plan.
2. On the instance's **Connect** tab, choose **Set up your website**. It walks
   through the domain, DNS, a static IP and a free HTTPS certificate.
3. **Retrieve default password**, then sign in at `/wp-admin` as `user`.
4. Turn on automatic snapshots.

**SiteGround:** buy StartUp, claim the included domain, and install WordPress
from their setup wizard.

### Install the theme

1. Build the zip: `python scripts/build_theme_zip.py` creates
   `dist/pine-liquors-theme.zip` (about 11 MB).
2. In WordPress: **Appearance → Themes → Add New → Upload Theme**, choose
   the zip, then **Activate**.
   - If the upload is refused for size ("exceeds the maximum upload
     size"), either raise `upload_max_filesize` / `post_max_size` in PHP
     settings, or copy the unzipped `pine-liquors` folder into
     `wp-content/themes/` over SFTP.

### Settings (5 minutes in wp-admin)

- **Settings → General**: Site Title `Pine Liquors & Spirits`, Timezone
  `Denver`.
- **Settings → Permalinks**: "Post name".
- **Settings → Reading**: leave as is. The theme's homepage shows either
  way. Tick "Discourage search engines" only while testing; **untick it at
  launch**.
- **Appearance → Customize → Store details**: check the hours, phone,
  address and rating. The defaults are the confirmed Google Business
  Profile details. Check **Closed all day on**: it starts with Christmas
  and New Year's Day (`12-25, 01-01`); add any other holidays the store closes.
- **Posts and Pages**: delete the "Hello world!" post and "Sample Page" that
  WordPress adds, so Google doesn't list them.
- **Appearance → Customize → Site Identity → Site Icon**: optional. The
  theme already ships a pine-tree icon.

## 5. After a WordPress launch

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
`/about/` page. The copyright-year test is also skipped
with this command.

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
