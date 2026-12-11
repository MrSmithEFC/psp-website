#!/usr/bin/env bash
# Builds the two upload zips for the host in the project's uploads folder:
#   psp-website-FULL-latest.zip     the whole site, at the latest version
#   psp-website-CHANGES-latest.zip  only the files changed since the last time this ran
# The last version handed over is remembered in uploads/.last-version (a git commit).
# Usage: scripts/make-uploads.sh [base-commit]   (base-commit overrides .last-version once)
set -euo pipefail
cd "$(dirname "$0")/.."
OUT=/mnt/project-files/psp-website/uploads
mkdir -p "$OUT"
HEAD=$(git rev-parse HEAD)
BASE=${1:-$(cat "$OUT/.last-version" 2>/dev/null || true)}

# Mr Smith's rule (5 Dec 2026): before replacing, move the previous files into
# uploads/Archive with the date and version in the name. Only this site's own
# three files are touched; other zips in uploads (sample sites) are left alone.
ARCH="$OUT/Archive"; mkdir -p "$ARCH"
PREV=$(cat "$OUT/.last-version" 2>/dev/null | cut -c1-7)
STAMP=$(date '+%Y-%m-%d_%H%M')
for f in psp-website-FULL-latest.zip psp-website-CHANGES-latest.zip WHAT-CHANGED.txt; do
  [ -f "$OUT/$f" ] && mv "$OUT/$f" "$ARCH/${STAMP}_${PREV:-old}_${f/-latest/}"
done
echo "ARCHIVED_STAMP=${STAMP}_${PREV:-old}" > "$OUT/.last-archive"

rm -f "$OUT/psp-website-FULL-latest.zip"
git archive --format=zip -o "$OUT/psp-website-FULL-latest.zip" HEAD

rm -f "$OUT/psp-website-CHANGES-latest.zip"
{
  echo "PSP website upload, $(date '+%-d %B %Y %H:%M') (version ${HEAD:0:7})"
  echo
  if [ -z "$BASE" ]; then
    echo "No earlier version recorded, so the changes zip is the whole site."
    git archive --format=zip -o "$OUT/psp-website-CHANGES-latest.zip" HEAD
  else
    echo "Changes since version ${BASE:0:7}:"
    # Changed or added files that belong in the upload (export-ignore files are skipped)
    mapfile -t FILES < <(git diff --name-only --diff-filter=ACMR "$BASE" HEAD -- . ':!README.md' ':!router.php' ':!scripts' ':!.gitattributes')
    if [ ${#FILES[@]} -eq 0 ]; then
      echo "  (no website files changed)"
    else
      git archive --format=zip -o "$OUT/psp-website-CHANGES-latest.zip" HEAD -- "${FILES[@]}"
      printf '  %s\n' "${FILES[@]}"
    fi
    DELETED=$(git diff --name-only --diff-filter=D "$BASE" HEAD -- . ':!README.md' ':!router.php' ':!scripts')
    if [ -n "$DELETED" ]; then
      echo
      echo "No longer used (safe to leave on the host, or delete in File Manager):"
      echo "$DELETED" | sed 's/^/  /'
    fi
  fi
} | tee "$OUT/WHAT-CHANGED.txt"
echo "$HEAD" > "$OUT/.last-version"
