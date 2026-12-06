#!/usr/bin/env bash
#
# Compare ZeroSix with the newest upstream Pterodactyl release.
#
# The panel history is linear: it does not share ancestry with pterodactyl/panel,
# so an upstream release is applied as a patch instead of a merge. A merge would
# attach the upstream commits (and every one of their authors) to the default
# branch again, which is exactly what the linear history keeps out.
#
# The tag in scripts/upstream/last-sync is the base the panel was last synced
# with; the theme layer lives in files upstream never touches, so those are
# filtered out of the diff.
#
# Usage: scripts/upstream/sync.sh [--patch FILE] [--update]
#   --patch FILE  write the upstream changes to FILE, to apply with git apply
#   --update      record the newest tag as the synced base once it is applied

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

PATCH=""
UPDATE=0

while [ $# -gt 0 ]; do
    case "$1" in
        --patch)
            PATCH=${2:?--patch needs a file}
            shift 2
            ;;
        --update)
            UPDATE=1
            shift
            ;;
        *)
            echo "Unknown option: $1" >&2
            exit 1
            ;;
    esac
done

git fetch --tags "$REMOTE" "+refs/heads/release/*:refs/remotes/$REMOTE/release/*"

BASE=$(cat "$RECORD")
LATEST=$(git tag --list 'release/v*' --sort=-v:refname | head -n 1)

if [ -z "$LATEST" ]; then
    echo "No release tag was fetched from $REMOTE" >&2
    exit 1
fi

if [ "$BASE" = "$LATEST" ]; then
    echo "The panel is already synced with $LATEST"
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

    if [ -n "$PATCH" ]; then
        git diff "$BASE..$LATEST" -- . "${THEME_PATHS[@]}" > "$PATCH"
        echo "Wrote $PATCH; apply it with: git apply --3way $PATCH"
    else
        echo "Write the changes and apply them with:"
        echo "  scripts/upstream/sync.sh --patch /tmp/upstream.patch"
        echo "  git apply --3way /tmp/upstream.patch"
    fi

    echo "Then follow CONTRIBUTING.md: bump config/app.php and theme.json, rebuild the assets."
fi

if [ "$UPDATE" -eq 1 ]; then
    echo "$LATEST" > "$RECORD"
    echo "Recorded $LATEST in scripts/upstream/last-sync"
fi
