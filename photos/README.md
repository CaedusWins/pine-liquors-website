# Photo library

Store photos that the site doesn't currently use. They're kept here, outside
`prototype/`, so they're not published with the site.

To use one:
1. Move it into `prototype/assets/`.
2. Add its name to the `$photos` list in `scripts/make-image-variants.ps1`
   and run that script. It writes WebP copies at 800, 1200 and 1920 px to
   `prototype/assets/web/`.
3. Reference it with a `<picture>`, like the existing photos in
   `prototype/index.html`.
4. Run `python scripts/sync_theme_assets.py` so the WordPress theme gets it
   too.

Full-resolution originals are kept locally in `prototype/assets/originals/`,
which is gitignored.
