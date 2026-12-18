"""Package theme/ as dist/pine-liquors-theme.zip for upload to WordPress.

    python scripts/build_theme_zip.py

Upload in WordPress: Appearance -> Themes -> Add New -> Upload Theme.
Checks the theme is in sync with the prototype first (same check as CI).
"""
import subprocess
import sys
import zipfile
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
THEME = ROOT / "theme"
OUT = ROOT / "dist" / "pine-liquors-theme.zip"

sync = subprocess.run([sys.executable, str(ROOT / "scripts" / "sync_theme_assets.py"), "--check"])
if sync.returncode:
    sys.exit("Theme is out of sync with prototype/ — run scripts/sync_theme_assets.py first.")

OUT.parent.mkdir(exist_ok=True)
count = 0
with zipfile.ZipFile(OUT, "w", zipfile.ZIP_DEFLATED) as zf:
    for path in sorted(THEME.rglob("*")):
        if path.is_file() and path.name not in {".DS_Store", "Thumbs.db"}:
            # WordPress expects a single top-level folder named after the theme.
            zf.write(path, Path("pine-liquors") / path.relative_to(THEME))
            count += 1
print(f"wrote {OUT.relative_to(ROOT)} ({count} files, {OUT.stat().st_size / 1e6:.1f} MB)")
