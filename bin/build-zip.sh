#!/usr/bin/env bash
#
# Build the WordPress.org release zip: dist/brightfold-<version>.zip.
# Copies the theme minus everything in .distignore, lints every PHP file,
# checks the style.css and functions.php versions agree, then zips.
#
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SLUG="brightfold"
cd "$ROOT"

VERSION="$(sed -n 's/^Version: *//p' style.css | tr -d '[:space:]')"
CONST_VERSION="$(sed -n "s/.*define( 'BRIGHTFOLD_VERSION', '\([^']*\)' ).*/\1/p" functions.php)"

if [ -z "$VERSION" ] || [ "$VERSION" != "$CONST_VERSION" ]; then
    echo "Version mismatch: style.css='$VERSION' functions.php='$CONST_VERSION'" >&2
    exit 1
fi

if ! grep -q "^Stable tag: *$VERSION" readme.txt 2>/dev/null; then
    echo "readme.txt Stable tag does not match $VERSION (or readme.txt is missing)" >&2
    exit 1
fi

if [ ! -f screenshot.png ] && [ ! -f screenshot.jpg ]; then
    echo "No screenshot.png / screenshot.jpg found" >&2
    exit 1
fi

BUILD="$ROOT/dist/build"
rm -rf "$BUILD"
mkdir -p "$BUILD/$SLUG"

rsync -a --exclude-from="$ROOT/.distignore" "$ROOT/" "$BUILD/$SLUG/"

find "$BUILD/$SLUG" -name '*.php' -print0 | while IFS= read -r -d '' file; do
    php -l "$file" > /dev/null || { echo "PHP lint failed: $file" >&2; exit 1; }
done

HIDDEN="$(find "$BUILD/$SLUG" -name '.*' -not -name '.' | head -1)"
if [ -n "$HIDDEN" ]; then
    echo "Hidden file would ship: $HIDDEN" >&2
    exit 1
fi

ZIP="$ROOT/dist/$SLUG-$VERSION.zip"
rm -f "$ZIP"
( cd "$BUILD" && zip -rqX "$ZIP" "$SLUG" )
rm -rf "$BUILD"

echo "Built $ZIP"
unzip -l "$ZIP" | tail -1
