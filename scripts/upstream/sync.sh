#!/usr/bin/env bash
#
# Compare ZeroSix with the newest upstream Pterodactyl release.
#
# The theme layer lives in files upstream never touches, so those are filtered out
# and what remains is the panel base that has to be merged by hand. The tag in
# scripts/upstream/last-sync is the base the panel was last synced with.
#
# Usage: scripts/upstream/sync.sh [--update]
#   --update  record the newest tag as the synced base once the merge is done

set -euo pipefail

REMOTE=${REMOTE:-pterodactyl}
HERE=$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)
RECORD="$HERE/last-sync"

# Everything the theme owns; a diff that only touches these paths needs no sync.
THEME_PATHS=(
    ":(exclude).github"
    ":(exclude)changes"
    ":(exclude)point.md"
    ":(exclude)README.md"
    ":(exclude)NOTICE.md"
    ":(exclude)scripts"
    ":(exclude)tests"
    ":(exclude)theme.json"
    ":(exclude)config/theme.php"
    ":(exclude)app/Extensions/Themes"
    ":(exclude)resources/scripts/theme"
    ":(exclude)resources/scripts/assets"
    ":(exclude)resources/views/layouts/theme.blade.php"
    ":(exclude)resources/views/layouts/admin/theme.blade.php"
)

git fetch --tags "$REMOTE" "+refs/heads/release/*:refs/remotes/$REMOTE/release/*"

BASE=$(cat "$RECORD")
LATEST=$(git tag --list 'release/v*' --sort=-v:refname | head -n 1)

if [ -z "$LATEST" ]; then
    echo "No release tag was fetched from $REMOTE" >&2
    exit 1
fi

if [ "$BASE" = "$LATEST" ]; then
    echo "The panel base is already synced with $LATEST"
    exit 0
fi

echo "Panel base: $BASE"
echo "Newest upstream: $LATEST"
echo

if git diff --quiet "$BASE..$LATEST" -- . "${THEME_PATHS[@]}"; then
    echo "Upstream only changed theme owned paths, no base sync is needed"
else
    git diff --stat "$BASE..$LATEST" -- . "${THEME_PATHS[@]}"
    echo
    echo "Merge the new base with:"
    echo "  git merge $LATEST"
    echo "Then follow CONTRIBUTING.md: bump config/app.php and theme.json, rebuild the assets."
fi

if [ "${1:-}" = "--update" ]; then
    echo "$LATEST" > "$RECORD"
    echo "Recorded $LATEST in scripts/upstream/last-sync"
fi
