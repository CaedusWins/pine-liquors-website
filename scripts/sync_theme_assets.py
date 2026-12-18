"""Copy the prototype's front-end files into the WordPress theme.

The prototype (prototype/) is where the design is iterated; the theme
(theme/) is what ships on WordPress. They share one stylesheet, one script
and the same images, so rather than maintaining two copies by hand:

    python scripts/sync_theme_assets.py          # copy prototype -> theme
    python scripts/sync_theme_assets.py --check  # CI: fail if out of sync

Mapping (theme paths are relative to theme/):
    prototype/styles.css        -> site.css   (style.css is WP's header file)
    prototype/script.js         -> site.js
    prototype/assets/web/*      -> assets/web/*
    the icons, share image and the JPG fallbacks used by <img> -> assets/
"""
import filecmp
import re
import shutil
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
PROTO = ROOT / "prototype"
THEME = ROOT / "theme"

# JPGs referenced as <img> fallbacks (WebP copies live in assets/web/).
FALLBACK_JPGS = [
    "whiskey-wall-jim-beam.jpg",
    "vodka-gondola.jpg",
    "gin-shelf.jpg",
    "sake-soju-aisle.jpg",
    "storefront-wide.jpg",
    "og-image.jpg",
]
ICONS = ["icon.svg", "icon-180.png", "icon-192.png", "icon-512.png"]


def pairs():
    yield PROTO / "styles.css", THEME / "site.css"
    yield PROTO / "script.js", THEME / "site.js"
    for name in ICONS:
        yield PROTO / name, THEME / "assets" / name
    for name in FALLBACK_JPGS:
        yield PROTO / "assets" / name, THEME / "assets" / name
    for src in sorted((PROTO / "assets" / "web").glob("*.webp")):
        yield src, THEME / "assets" / "web" / src.name


def inline_gate_scripts_match() -> bool:
    """The pre-paint age-gate script is inlined in two places (it has to run
    before first paint, so it can't be a shared file). Compare them."""
    pattern = re.compile(r"\(function \(\) \{\s*// KEEP IN SYNC.*?\}\)\(\);", re.S)
    found = []
    for path in (PROTO / "index.html", THEME / "inc" / "head.php"):
        m = pattern.search(path.read_text(encoding="utf-8"))
        if not m:
            print(f"age-gate script not found in {path.relative_to(ROOT).as_posix()}")
            return False
        found.append(re.sub(r"\s+", " ", m.group(0)))
    if found[0] != found[1]:
        print("age-gate <head> script differs between prototype/index.html and theme/inc/head.php")
        return False
    return True


def main(check: bool) -> int:
    if not inline_gate_scripts_match():
        return 1
    stale = []
    expected = set()
    for src, dst in pairs():
        expected.add(dst)
        if not src.exists():
            print(f"missing source: {src.relative_to(ROOT)}")
            return 2
        if dst.exists() and filecmp.cmp(src, dst, shallow=False):
            continue
        stale.append(dst)
        if not check:
            dst.parent.mkdir(parents=True, exist_ok=True)
            shutil.copyfile(src, dst)

    # WebP files in the theme that no longer exist in the prototype.
    extra = [p for p in (THEME / "assets" / "web").glob("*.webp") if p not in expected]
    if not check:
        for p in extra:
            p.unlink()

    rel = lambda p: p.relative_to(ROOT).as_posix()
    if check:
        if stale or extra:
            print("theme/ is out of sync with prototype/ — run: python scripts/sync_theme_assets.py")
            for p in stale:
                print("  differs/missing:", rel(p))
            for p in extra:
                print("  no longer in prototype:", rel(p))
            return 1
        print(f"theme/ in sync with prototype/ ({len(expected)} files)")
        return 0

    print(f"copied {len(stale)} file(s), removed {len(extra)}; {len(expected)} tracked")
    return 0


if __name__ == "__main__":
    sys.exit(main("--check" in sys.argv[1:]))
