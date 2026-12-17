# Regenerates the responsive / WebP image variants the prototype serves.
#
# The page references assets/web/<name>-<width>.webp (800, 1200, 1920 wide)
# for every photo it uses, with the plain assets/<name>.jpg as the fallback.
# Swapping a photo is still "drop a better JPG on the same filename" — then
# re-run this script so the WebP copies match:
#
#   powershell -ExecutionPolicy Bypass -File scripts/make-image-variants.ps1
#
# Requires ImageMagick 7 (`magick` on PATH).

$ErrorActionPreference = 'Stop'
$root   = Split-Path -Parent $PSScriptRoot
$assets = Join-Path $root 'prototype\assets'
$out    = Join-Path $assets 'web'
New-Item -ItemType Directory -Force $out | Out-Null

# Every photo the page actually uses. Keep in sync with index.html / styles.css.
$photos = @(
  'spirits-aisle-wide',      # hero background
  'category-wine', 'category-spirits', 'category-beer', 'category-mixers',
  'whiskey-wall-jim-beam', 'vodka-gondola', 'gin-shelf', 'sake-soju-aisle',
  'interior-ambiance',       # ambiance band
  'storefront-wide'          # location section
)
$widths = 800, 1200, 1920

foreach ($name in $photos) {
  $src = Join-Path $assets "$name.jpg"
  foreach ($w in $widths) {
    $dst = Join-Path $out "$name-$w.webp"
    # '>' only shrinks, never upscales; strip drops EXIF/GPS metadata.
    magick $src -auto-orient -resize "${w}x${w}>" -strip -quality 72 $dst
  }
}

# Social share preview (Open Graph / iMessage / Facebook): 1200x630 crop.
magick (Join-Path $assets 'interior-ambiance.jpg') -auto-orient -resize '1200x630^' `
  -gravity center -extent 1200x630 -strip -quality 80 (Join-Path $assets 'og-image.jpg')

# App / home-screen icons from the SVG mark.
$icon = Join-Path $root 'prototype\icon.svg'
foreach ($s in 180, 192, 512) {
  magick -background none -density 600 $icon -resize "${s}x${s}" (Join-Path $root "prototype\icon-$s.png")
}

Get-ChildItem $out | Measure-Object Length -Sum |
  ForEach-Object { 'Wrote {0} WebP files, {1:N0} KB total' -f $_.Count, ($_.Sum / 1KB) }
